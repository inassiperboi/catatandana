<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Loans / Pinjaman & Piutang (ATS & ELI Models)
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->string('code')->nullable(); // e.g. "ATS-5M", "ELI-OP"
            $table->string('borrower_name'); // e.g. "PT. Armada Tambang Sentosa", "PT. Evezo Lintas Indonesia"
            $table->string('lender_name')->nullable(); // e.g. "Wiwien Indarto", "Endang Hartanti"
            $table->string('loan_type')->default('ats_fixed'); // 'ats_fixed', 'eli_accrual', 'general'
            $table->decimal('principal_amount', 18, 2); // Plafon pinjaman awal
            $table->decimal('annual_rate', 8, 4)->default(0.0610); // 6.1% per tahun (ELI model)
            $table->decimal('monthly_rate_p', 8, 4)->default(0.0050); // 0.5% per bulan Bunga P (ATS model)
            $table->decimal('monthly_rate_np', 8, 4)->default(0.0100); // 1.0% per bulan Bunga NP (ATS model)
            $table->decimal('pph23_rate', 8, 4)->default(0.1500); // 15% tarif PPh 23
            $table->date('start_date');
            $table->date('due_date')->nullable();
            $table->integer('tenor_months')->default(0);
            $table->integer('day_count_basis')->default(360); // 360 atau 365 hari
            $table->decimal('current_outstanding', 18, 2)->default(0);
            $table->string('target_account')->nullable(); // Rekening penampung / bunga
            $table->string('status')->default('aktif'); // 'aktif', 'lunas'
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 2. Loan Installments (Cicilan Terjadwal / Realisasi Pembayaran Pokok & Bunga)
        Schema::create('loan_installments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loan_id')->constrained('loans')->onDelete('cascade');
            $table->integer('installment_no')->default(0); // 0 = Saldo Awal / Pencairan, 1..N = cicilan
            $table->date('due_date')->nullable();
            $table->date('payment_date')->nullable();
            $table->integer('days_elapsed')->default(0); // Selisih hari dari transaksi pokok sebelumnya
            $table->decimal('principal_amount', 18, 2)->default(0); // Pokok dibayar
            $table->decimal('interest_p', 18, 2)->default(0); // Bunga P (ATS) atau Bunga Gross (ELI)
            $table->decimal('pph23_amount', 18, 2)->default(0); // Potongan PPh 23 (-15%)
            $table->decimal('installment_p', 18, 2)->default(0); // Cicilan P = Pokok + Bunga P - PPh 23
            $table->decimal('interest_np', 18, 2)->default(0); // Bunga NP (ATS)
            $table->decimal('total_installment', 18, 2)->default(0); // Total Cicilan
            $table->decimal('net_interest', 18, 2)->default(0); // Setoran Bunga Bersih = Bunga - PPh 23 (ELI)
            $table->decimal('outstanding_balance', 18, 2)->default(0); // Sisa Hutang Pokok setelah cicilan
            $table->string('from_account')->nullable(); // Rekening asal ("Dari")
            $table->string('to_account')->nullable(); // Rekening tujuan / penampung ("Ke")
            $table->date('check_date')->nullable();
            $table->string('check_bank')->nullable();
            $table->string('check_number')->nullable();
            $table->string('account_np')->nullable();
            $table->string('bupot_number')->nullable(); // Nomor Bukti Potong PPh 23
            $table->date('bupot_date')->nullable(); // Tanggal Bukti Potong PPh 23
            $table->string('status')->default('paid'); // 'paid', 'scheduled', 'pending'
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 3. Company Shareholders (Struktur Kepemilikan Saham & Modal)
        Schema::create('company_shareholders', function (Blueprint $table) {
            $table->id();
            $table->string('company_name');
            $table->string('shareholder_name');
            $table->string('position')->nullable(); // e.g. "KOMISARIS", "DIREKTUR", "DIREKTUR UTAMA"
            $table->decimal('ownership_percentage', 8, 4)->default(0); // e.g. 0.8 = 80%
            $table->decimal('authorized_capital', 18, 2)->default(0); // Modal Dasar
            $table->decimal('paid_up_capital', 18, 2)->default(0); // Modal Ditempatkan / Disetor
            $table->decimal('shares_count', 14, 2)->default(0); // Lembar Saham
            $table->decimal('receivable_amount', 18, 2)->default(0); // Piutang Pemegang Saham
            $table->decimal('pending_deed_capital', 18, 2)->default(0); // Modal Belum Diaktekan
            $table->decimal('total_investment', 18, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 4. Portfolios (Deposito, Obligasi, Asuransi, Saham)
        Schema::create('portfolios', function (Blueprint $table) {
            $table->id();
            $table->string('portfolio_type'); // 'deposito', 'obligasi', 'asuransi', 'saham'
            $table->string('bank_name');
            $table->string('owner_name');
            $table->string('product_name');
            $table->string('account_or_cert_no')->nullable();
            $table->string('currency', 5)->default('IDR');
            $table->decimal('rate', 18, 4)->default(0);
            $table->decimal('units', 18, 4)->default(0);
            $table->decimal('nominal_value', 18, 2)->default(0);
            $table->date('maturity_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('portfolios');
        Schema::dropIfExists('company_shareholders');
        Schema::dropIfExists('loan_installments');
        Schema::dropIfExists('loans');
    }
};
