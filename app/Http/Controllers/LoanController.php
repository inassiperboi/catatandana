<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\LoanInstallment;
use App\Models\CompanyShareholder;
use App\Models\BankAccount;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LoanController extends Controller
{
    /**
     * List all loans with summary
     */
    public function index(Request $request)
    {
        $type = $request->query('type');
        $query = Loan::with('installments');

        if ($type && $type !== 'all') {
            $query->where('loan_type', $type);
        }

        $loans = $query->orderBy('id', 'desc')->get();

        $summary = [
            'total_principal' => (float) Loan::sum('principal_amount'),
            'total_outstanding' => (float) Loan::sum('current_outstanding'),
            'count_active' => Loan::where('status', 'aktif')->count(),
            'count_settled' => Loan::where('status', 'lunas')->count(),
        ];

        return response()->json([
            'status' => 'success',
            'data' => $loans,
            'summary' => $summary,
        ]);
    }

    /**
     * Show single loan details with installments
     */
    public function show($id)
    {
        $loan = Loan::with(['installments' => function($q) {
            $q->orderBy('installment_no', 'asc');
        }])->findOrFail($id);

        return response()->json([
            'status' => 'success',
            'data' => $loan,
        ]);
    }

    /**
     * Store new Loan
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'borrower_name' => 'required|string',
            'lender_name' => 'nullable|string',
            'loan_type' => 'required|in:ats_fixed,eli_accrual,general',
            'principal_amount' => 'required|numeric|min:1',
            'annual_rate' => 'nullable|numeric',
            'monthly_rate_p' => 'nullable|numeric',
            'monthly_rate_np' => 'nullable|numeric',
            'pph23_rate' => 'nullable|numeric',
            'start_date' => 'required|date',
            'due_date' => 'nullable|date',
            'tenor_months' => 'nullable|integer',
            'target_account' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $validated['current_outstanding'] = $validated['principal_amount'];
        $validated['status'] = 'aktif';

        $loan = Loan::create($validated);

        // Generate initial installment (Cicilan 0 / Pencairan)
        LoanInstallment::create([
            'loan_id' => $loan->id,
            'installment_no' => 0,
            'due_date' => $loan->start_date,
            'payment_date' => $loan->start_date,
            'principal_amount' => 0,
            'interest_p' => 0,
            'pph23_amount' => 0,
            'installment_p' => 0,
            'interest_np' => 0,
            'total_installment' => 0,
            'net_interest' => 0,
            'outstanding_balance' => $loan->principal_amount,
            'to_account' => $loan->target_account,
            'notes' => 'Saldo Awal / Pencairan Dana Pinjaman',
            'status' => 'paid',
        ]);

        // If ATS and requested auto-schedule, generate monthly schedule
        if ($loan->loan_type === 'ats_fixed' && $request->boolean('auto_generate_schedule') && $loan->tenor_months > 0) {
            $this->generateAtsRows($loan, $request->input('monthly_principal', 0));
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Pinjaman berhasil dibuat.',
            'data' => $loan->load('installments'),
        ], 201);
    }

    /**
     * Helper to auto-generate ATS fixed installment schedule
     */
    private function generateAtsRows(Loan $loan, $monthlyPrincipal = 0)
    {
        $outstanding = $loan->principal_amount;
        $tenor = $loan->tenor_months ?: 12;
        $rateP = $loan->monthly_rate_p ?: 0.005; // 0.5%
        $rateNP = $loan->monthly_rate_np ?: 0.010; // 1%
        $pphRate = $loan->pph23_rate ?: 0.15; // 15%

        $startDate = Carbon::parse($loan->start_date);

        for ($i = 1; $i <= $tenor; $i++) {
            $dueDate = $startDate->copy()->addMonths($i);
            $pokok = $monthlyPrincipal > 0 ? min($monthlyPrincipal, $outstanding) : 0;

            // Bunga P dihitung dari outstanding sebelum pembayaran pokok bulan ini
            $bungaP = round($outstanding * $rateP, 2);
            $pph23 = round($bungaP * $pphRate, 2); // negatif/potongan
            $cicilanP = round($pokok + $bungaP - $pph23, 2);

            // Bunga NP
            $bungaNP = round($outstanding * $rateNP, 2);
            $totalCicilan = round($cicilanP + $bungaNP, 2);

            $outstanding = max(0, round($outstanding - $pokok, 2));

            LoanInstallment::create([
                'loan_id' => $loan->id,
                'installment_no' => $i,
                'due_date' => $dueDate->format('Y-m-d'),
                'payment_date' => null,
                'principal_amount' => $pokok,
                'interest_p' => $bungaP,
                'pph23_amount' => -$pph23,
                'installment_p' => $cicilanP,
                'interest_np' => $bungaNP,
                'total_installment' => $totalCicilan,
                'outstanding_balance' => $outstanding,
                'to_account' => $loan->target_account,
                'status' => 'scheduled',
            ]);
        }

        $loan->update(['current_outstanding' => $outstanding]);
    }

    /**
     * Add ELI Realization / Installment Payment (Calculated After Principal Repayment)
     * ELI formula:
     * - Days elapsed = payment_date - last_payment_date
     * - Bunga = last_outstanding * annual_rate * (days / 360)
     * - PPh 23 = 15% * Bunga
     * - Setoran Bunga = Bunga - PPh 23
     * - New Outstanding = last_outstanding - principal_paid
     * Note on user question:
     * "klo pokok sdh lunas bayar bunganya msh ber bunga gk?"
     * Answer: Pokok yang sudah lunas (outstanding = 0) TIDAK lagi menghasilkan bunga pokok,
     * karena pengali pokoknya sudah 0 (0 * rate * days = 0).
     */
    public function addEliPayment(Request $request, $id)
    {
        $loan = Loan::findOrFail($id);

        $validated = $request->validate([
            'payment_date' => 'required|date',
            'principal_amount' => 'required|numeric|min:0',
            'from_account' => 'nullable|string',
            'to_account' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $lastInstallment = LoanInstallment::where('loan_id', $loan->id)
            ->orderBy('installment_no', 'desc')
            ->first();

        $lastDate = $lastInstallment && $lastInstallment->payment_date
            ? Carbon::parse($lastInstallment->payment_date)
            : Carbon::parse($loan->start_date);

        $currentPaymentDate = Carbon::parse($validated['payment_date']);
        $daysElapsed = max(0, $lastDate->diffInDays($currentPaymentDate));

        $prevOutstanding = $lastInstallment ? (float)$lastInstallment->outstanding_balance : (float)$loan->principal_amount;

        // Hitung bunga berjalan atas sisa pokok sebelumnya
        $annualRate = $loan->annual_rate ?: 0.0610; // 6.1%
        $dayBasis = $loan->day_count_basis ?: 360;
        $pphRate = $loan->pph23_rate ?: 0.15; // 15%

        // Jika sisa pokok sudah 0, tidak ada bunga pokok lagi yang timbul
        if ($prevOutstanding <= 0) {
            $bunga = 0;
            $pph23 = 0;
            $setoranBunga = 0;
        } else {
            $bunga = round($prevOutstanding * $annualRate * ($daysElapsed / $dayBasis), 2);
            $pph23 = round($bunga * $pphRate, 2);
            $setoranBunga = round($bunga - $pph23, 2);
        }

        $principalPaid = (float)$validated['principal_amount'];
        $newOutstanding = max(0, round($prevOutstanding - $principalPaid, 2));

        $nextNo = ($lastInstallment ? $lastInstallment->installment_no : 0) + 1;

        $installment = LoanInstallment::create([
            'loan_id' => $loan->id,
            'installment_no' => $nextNo,
            'due_date' => $validated['payment_date'],
            'payment_date' => $validated['payment_date'],
            'days_elapsed' => $daysElapsed,
            'principal_amount' => $principalPaid,
            'interest_p' => $bunga,
            'pph23_amount' => -$pph23,
            'net_interest' => $setoranBunga,
            'total_installment' => round($principalPaid + $setoranBunga, 2),
            'outstanding_balance' => $newOutstanding,
            'from_account' => $validated['from_account'],
            'to_account' => $validated['to_account'],
            'status' => 'paid',
            'notes' => $validated['notes'],
        ]);

        // Update loan current outstanding & status
        $loan->current_outstanding = $newOutstanding;
        if ($newOutstanding <= 0) {
            $loan->status = 'lunas';
        }
        $loan->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Pembayaran cicilan ELI berhasil dicatat & bunga dihitung otomatis.',
            'data' => [
                'installment' => $installment,
                'loan' => $loan,
                'calculation_explanation' => [
                    'days_elapsed' => $daysElapsed,
                    'formula' => "Outstanding ($prevOutstanding) x Suku Bunga ($annualRate) x ($daysElapsed / $dayBasis) = $bunga",
                    'pph23_deduction' => "15% x $bunga = -$pph23",
                    'net_interest_payout' => "Setoran Bunga = $bunga - $pph23 = $setoranBunga",
                    'new_outstanding' => "Sisa Hutang Pokok = $prevOutstanding - $principalPaid = $newOutstanding",
                    'is_settled' => $newOutstanding <= 0,
                    'settlement_note' => $newOutstanding <= 0 ? 'Pokok telah lunas. Tidak ada lagi bunga berjalan untuk periode selanjutnya.' : 'Masih terdapat sisa hutang pokok berbunga.',
                ]
            ],
        ], 201);
    }

    /**
     * Update installment details (Realisasi cek, bupot, tanggal)
     */
    public function updateInstallment(Request $request, $id)
    {
        $installment = LoanInstallment::findOrFail($id);

        $validated = $request->validate([
            'payment_date' => 'nullable|date',
            'principal_amount' => 'nullable|numeric',
            'interest_p' => 'nullable|numeric',
            'pph23_amount' => 'nullable|numeric',
            'interest_np' => 'nullable|numeric',
            'to_account' => 'nullable|string',
            'check_date' => 'nullable|date',
            'check_bank' => 'nullable|string',
            'check_number' => 'nullable|string',
            'account_np' => 'nullable|string',
            'bupot_number' => 'nullable|string',
            'bupot_date' => 'nullable|date',
            'status' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $installment->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Data cicilan berhasil diperbarui.',
            'data' => $installment,
        ]);
    }

    /**
     * Rekap Piutang / Pinjaman Keseluruhan
     */
    public function rekapPiutang()
    {
        $loans = Loan::orderBy('id', 'asc')->get();

        $rows = $loans->map(function($loan) {
            return [
                'id' => $loan->id,
                'borrower' => $loan->borrower_name,
                'nominal' => (float)$loan->principal_amount,
                'start_date' => $loan->start_date ? $loan->start_date->format('Y-m-d') : null,
                'monthly_principal' => $loan->tenor_months > 0 ? round($loan->principal_amount / $loan->tenor_months, 2) : 0,
                'rate_per_month' => $loan->loan_type === 'ats_fixed' ? (float)$loan->monthly_rate_p : round((float)$loan->annual_rate / 12, 6),
                'tenor' => $loan->tenor_months,
                'due_date' => $loan->due_date ? $loan->due_date->format('Y-m-d') : null,
                'outstanding' => (float)$loan->current_outstanding,
                'target_account' => $loan->target_account,
                'status' => $loan->status,
                'loan_type' => $loan->loan_type,
            ];
        });

        $totalNominal = $loans->sum('principal_amount');
        $totalOutstanding = $loans->sum('current_outstanding');

        return response()->json([
            'status' => 'success',
            'data' => $rows,
            'summary' => [
                'total_nominal' => (float)$totalNominal,
                'total_outstanding' => (float)$totalOutstanding,
            ]
        ]);
    }

    /**
     * Struktur Kepemilikan Modal & Saham (Shareholders)
     */
    public function shareholders(Request $request)
    {
        $companyName = $request->query('company');
        $query = CompanyShareholder::query();

        if ($companyName) {
            $query->where('company_name', 'like', "%{$companyName}%");
        }

        $items = $query->orderBy('company_name')->orderBy('ownership_percentage', 'desc')->get();

        $companiesGrouped = $items->groupBy('company_name');

        return response()->json([
            'status' => 'success',
            'data' => $items,
            'grouped' => $companiesGrouped,
        ]);
    }

    /**
     * Save / Store Shareholder
     */
    public function storeShareholder(Request $request)
    {
        $validated = $request->validate([
            'company_name' => 'required|string',
            'shareholder_name' => 'required|string',
            'position' => 'nullable|string',
            'ownership_percentage' => 'required|numeric',
            'authorized_capital' => 'nullable|numeric',
            'paid_up_capital' => 'nullable|numeric',
            'shares_count' => 'nullable|numeric',
            'receivable_amount' => 'nullable|numeric',
            'pending_deed_capital' => 'nullable|numeric',
            'total_investment' => 'nullable|numeric',
            'notes' => 'nullable|string',
        ]);

        $item = CompanyShareholder::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Data pemegang saham berhasil disimpan.',
            'data' => $item,
        ], 201);
    }

    /**
     * Update Shareholder
     */
    public function updateShareholder(Request $request, $id)
    {
        $item = CompanyShareholder::findOrFail($id);
        $validated = $request->validate([
            'company_name' => 'required|string',
            'shareholder_name' => 'required|string',
            'position' => 'nullable|string',
            'ownership_percentage' => 'required|numeric',
            'authorized_capital' => 'nullable|numeric',
            'paid_up_capital' => 'nullable|numeric',
            'shares_count' => 'nullable|numeric',
            'receivable_amount' => 'nullable|numeric',
            'pending_deed_capital' => 'nullable|numeric',
            'total_investment' => 'nullable|numeric',
            'notes' => 'nullable|string',
        ]);

        $item->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Data pemegang saham berhasil diperbarui.',
            'data' => $item,
        ]);
    }

    /**
     * Delete Shareholder
     */
    public function destroyShareholder(Request $request, $id)
    {
        $item = CompanyShareholder::findOrFail($id);
        $item->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Data pemegang saham berhasil dihapus.',
        ]);
    }

    /**
     * Matriks Saldo Bank Bulanan (Jan - Des) Per Rekening & Per Mata Uang
     */
    public function monthlyBankMatrix(Request $request)
    {
        $year = (int)$request->query('year', Carbon::now()->year);

        $bankAccounts = BankAccount::orderBy('bank_name')->orderBy('account_number')->get();

        $matrix = $bankAccounts->map(function($acc) use ($year) {
            // Hitung mutasi per bulan 1..12
            $months = [];
            $runningBalance = (float)$acc->initial_balance;

            for ($m = 1; $m <= 12; $m++) {
                $monthStr = str_pad($m, 2, '0', STR_PAD_LEFT);
                $startDate = "{$year}-{$monthStr}-01";
                $endDate = Carbon::parse($startDate)->endOfMonth()->format('Y-m-d');

                $debet = Transaction::where('bank_account_id', $acc->id)
                    ->whereBetween('trans_date', [$startDate, $endDate])
                    ->where('mutation_type', 'debet')
                    ->sum('nominal');

                $kredit = Transaction::where('bank_account_id', $acc->id)
                    ->whereBetween('trans_date', [$startDate, $endDate])
                    ->where('mutation_type', 'kredit')
                    ->sum('nominal');

                $runningBalance += ((float)$debet - (float)$kredit);
                $months[$m] = [
                    'debet' => (float)$debet,
                    'kredit' => (float)$kredit,
                    'closing_balance' => round($runningBalance, 2),
                ];
            }

            return [
                'id' => $acc->id,
                'bank_name' => $acc->bank_name,
                'account_number' => $acc->account_number,
                'account_name' => $acc->account_name,
                'currency' => $acc->currency,
                'initial_balance' => (float)$acc->initial_balance,
                'current_balance' => round($runningBalance, 2),
                'monthly' => $months,
            ];
        });

        return response()->json([
            'status' => 'success',
            'year' => $year,
            'data' => $matrix,
        ]);
    }
}
