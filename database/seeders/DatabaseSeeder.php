<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\UserPermission;
use App\Models\Currency;
use App\Models\Party;
use App\Models\Category;
use App\Models\PersonalProfile;
use App\Models\Company;
use App\Models\BankAccount;
use App\Models\Transaction;
use App\Models\MonthlyDocument;
use App\Models\Loan;
use App\Models\LoanInstallment;
use App\Models\CompanyShareholder;
use App\Models\Portfolio;
use App\Models\PersonalProperty;
use App\Models\PersonalVehicle;
use App\Models\PersonalCvCapital;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Currencies
        $currencies = [
            ['code' => 'IDR', 'name' => 'Rupiah Indonesia', 'symbol' => 'Rp', 'default_rate' => 1.0],
            ['code' => 'USD', 'name' => 'US Dollar', 'symbol' => '$', 'default_rate' => 15850.0],
            ['code' => 'SGD', 'name' => 'Singapore Dollar', 'symbol' => 'S$', 'default_rate' => 11800.0],
            ['code' => 'CAD', 'name' => 'Canadian Dollar', 'symbol' => 'C$', 'default_rate' => 11500.0],
            ['code' => 'EUR', 'name' => 'Euro', 'symbol' => '€', 'default_rate' => 17200.0],
            ['code' => 'GBP', 'name' => 'British Pound', 'symbol' => '£', 'default_rate' => 20300.0],
            ['code' => 'CNY', 'name' => 'Chinese Yuan', 'symbol' => '¥', 'default_rate' => 2200.0],
            ['code' => 'AUD', 'name' => 'Australian Dollar', 'symbol' => 'A$', 'default_rate' => 10400.0],
            ['code' => 'JPY', 'name' => 'Japanese Yen', 'symbol' => '¥', 'default_rate' => 105.0],
        ];
        foreach ($currencies as $curr) {
            Currency::updateOrCreate(['code' => $curr['code']], $curr);
        }

        // 2. Users (Superadmin & User A)
        $superadmin = User::updateOrCreate(
            ['username' => 'superadmin'],
            [
                'name' => 'Super Administrator',
                'email' => 'superadmin@catatandana.local',
                'password' => 'admin123',
                'role' => 'superadmin',
                'is_active' => true,
            ]
        );

        UserPermission::updateOrCreate(
            ['user_id' => $superadmin->id],
            [
                'can_access_pribadi' => true,
                'pribadi_profile_ids' => '*',
                'can_access_perusahaan' => true,
                'company_ids' => '*',
                'can_access_pt_perbulan' => true,
                'pt_perbulan_company_ids' => '*',
                'can_manage_master' => true,
                'can_edit_transactions' => true,
                'can_delete_transactions' => true,
            ]
        );

        $userA = User::updateOrCreate(
            ['username' => 'user_a'],
            [
                'name' => 'Staff Keuangan (User A)',
                'email' => 'usera@catatandana.local',
                'password' => 'user123',
                'role' => 'user',
                'is_active' => true,
            ]
        );

        UserPermission::updateOrCreate(
            ['user_id' => $userA->id],
            [
                'can_access_pribadi' => true,
                'pribadi_profile_ids' => '*',
                'can_access_perusahaan' => true,
                'company_ids' => '*',
                'can_access_pt_perbulan' => true,
                'pt_perbulan_company_ids' => '*',
                'can_manage_master' => false,
                'can_edit_transactions' => true,
                'can_delete_transactions' => false,
            ]
        );

        // 3. Parties ("Dari Siapa" & "Untuk Siapa")
        $parties = [
            ['name' => 'Inas', 'role_type' => 'penerima', 'notes' => 'Keluarga / Anak (Alokasi Dana)'],
            ['name' => 'Nisa', 'role_type' => 'penerima', 'notes' => 'Keluarga / Karyawan (Gaji)'],
            ['name' => 'Endang Hartanti', 'role_type' => 'both', 'notes' => 'Pemilik Akun Utama'],
            ['name' => 'Wiwien Indarto', 'role_type' => 'both', 'notes' => 'Pemilik Akun Pribadi'],
            ['name' => 'Yeni Suryani', 'role_type' => 'both', 'notes' => 'Relasi / Vendor BI Fast'],
            ['name' => 'Abdullah', 'role_type' => 'both', 'notes' => 'Relasi BI Fast'],
            ['name' => 'Muntiani', 'role_type' => 'both', 'notes' => 'Relasi BI Fast'],
            ['name' => 'Kantor Pusat', 'role_type' => 'both', 'notes' => 'Internal Holding'],
            ['name' => 'Vendor ATK & Logistik', 'role_type' => 'penerima', 'notes' => 'Suplier Usaha'],
            ['name' => 'PLN / Listrik', 'role_type' => 'penerima', 'notes' => 'Utilitas Bulanan'],
            ['name' => 'Bank OCBC', 'role_type' => 'both', 'notes' => 'Institusi Finansial'],
            ['name' => 'Bank Mayapada', 'role_type' => 'both', 'notes' => 'Institusi Finansial'],
            ['name' => 'Bank HSBC', 'role_type' => 'both', 'notes' => 'Institusi Finansial'],
            ['name' => 'Bank SMBC', 'role_type' => 'both', 'notes' => 'Institusi Finansial'],
        ];
        foreach ($parties as $p) {
            Party::updateOrCreate(['name' => $p['name']], $p);
        }

        // 4. Categories
        $categories = [
            ['name' => 'Makan & Konsumsi', 'type' => 'pengeluaran', 'color' => '#ef4444'],
            ['name' => 'Gaji & Honorarium', 'type' => 'pengeluaran', 'color' => '#f97316'],
            ['name' => 'Cicilan & Kredit', 'type' => 'pengeluaran', 'color' => '#eab308'],
            ['name' => 'Kartu Kredit Payment', 'type' => 'pengeluaran', 'color' => '#84cc16'],
            ['name' => 'Operasional Usaha', 'type' => 'pengeluaran', 'color' => '#06b6d4'],
            ['name' => 'Bunga Tabungan / Deposito', 'type' => 'pemasukan', 'color' => '#10b981'],
            ['name' => 'Transfer Masuk', 'type' => 'pemasukan', 'color' => '#3b82f6'],
            ['name' => 'Transfer Keluar (BI Fast)', 'type' => 'pengeluaran', 'color' => '#6366f1'],
            ['name' => 'Pajak & Biaya Administrasi', 'type' => 'pengeluaran', 'color' => '#a855f7'],
            ['name' => 'Bancassurance & Investasi', 'type' => 'all', 'color' => '#ec4899'],
            ['name' => 'Lain-lain', 'type' => 'all', 'color' => '#64748b'],
        ];
        foreach ($categories as $cat) {
            Category::updateOrCreate(['name' => $cat['name']], $cat);
        }

        // 5. Personal Profiles (Matching Images 1, 2, 3, 4)
        $profEndang = PersonalProfile::firstOrCreate(
            ['name' => 'Endang Hartanti'],
            ['nik' => '3578012345670001', 'phone' => '081234567890', 'notes' => 'Profil Pribadi Ibu Endang Hartanti (OCBC, HSBC, SMBC)']
        );

        $profWiwien = PersonalProfile::firstOrCreate(
            ['name' => 'Wiwien Indarto'],
            ['nik' => '3578019876540002', 'phone' => '081398765432', 'notes' => 'Profil Pribadi Wiwien Indarto (Bank Mayapada)']
        );

        // 6. Companies (Holding Induk & Anak Perusahaan)
        $holding = Company::firstOrCreate(
            ['name' => 'PT Surya Nusantara Holding (Induk)'],
            [
                'code' => 'SNH-HOLDING',
                'parent_id' => null,
                'npwp' => '01.234.567.8-012.000',
                'address' => 'Gedung Surya Tower Lt. 18, Jakarta',
                'notes' => 'Perusahaan Induk (Holding)',
            ]
        );

        $child1 = Company::firstOrCreate(
            ['name' => 'PT Surya Agro Makmur (Anak 1)'],
            [
                'code' => 'SAM-AGRO',
                'parent_id' => $holding->id,
                'npwp' => '01.234.567.8-013.000',
                'address' => 'Kawasan Industri Rungkut, Surabaya',
                'notes' => 'Anak Perusahaan Sektor Agribisnis',
            ]
        );

        $child2 = Company::firstOrCreate(
            ['name' => 'PT Surya Logistik Prima (Anak 2)'],
            [
                'code' => 'SLP-LOGISTIK',
                'parent_id' => $holding->id,
                'npwp' => '01.234.567.8-014.000',
                'address' => 'Tanjung Perak, Surabaya',
                'notes' => 'Anak Perusahaan Sektor Logistik & Freight',
            ]
        );

        $child3 = Company::firstOrCreate(
            ['name' => 'PT Surya Digital Teknologi (Anak 3)'],
            [
                'code' => 'SDT-TECH',
                'parent_id' => $holding->id,
                'npwp' => '01.234.567.8-015.000',
                'address' => 'Cyber 2 Tower, Kuningan, Jakarta',
                'notes' => 'Anak Perusahaan Sektor IT & Software',
            ]
        );

        $standalone = Company::firstOrCreate(
            ['name' => 'PT Mitra Mandiri Sejahtera'],
            [
                'code' => 'MMS-STANDALONE',
                'parent_id' => null,
                'npwp' => '02.999.888.7-011.000',
                'address' => 'Jl. Darmo No. 45, Surabaya',
                'notes' => 'Perusahaan Independen Non-Holding',
            ]
        );

        // 7. Bank Accounts (Personal - from uploaded bank statements!)
        $ocbcIDR = BankAccount::firstOrCreate(
            ['account_number' => '556810068917-Tanda360 Plus-S (IDR)'],
            [
                'entity_type' => 'pribadi',
                'profile_id' => $profEndang->id,
                'company_id' => null,
                'bank_name' => 'OCBC NISP',
                'account_name' => 'ENDANG HARTANTI',
                'account_category' => 'tabungan',
                'currency' => 'IDR',
                'initial_balance' => 506199469.15,
                'notes' => 'Cabang Manyar Surabaya - Sesuai Rekening Koran OCBC',
            ]
        );

        $ocbcUSD = BankAccount::firstOrCreate(
            ['account_number' => '556810068917-Tanda360 Plus-S (USD)'],
            [
                'entity_type' => 'pribadi',
                'profile_id' => $profEndang->id,
                'company_id' => null,
                'bank_name' => 'OCBC NISP',
                'account_name' => 'ENDANG HARTANTI',
                'account_category' => 'tabungan',
                'currency' => 'USD',
                'initial_balance' => 3572.32,
                'notes' => 'Cabang Manyar Surabaya Multi-Currency USD',
            ]
        );

        $hsbcIDR = BankAccount::firstOrCreate(
            ['account_number' => '651-04XXXX-808 (IDR)'],
            [
                'entity_type' => 'pribadi',
                'profile_id' => $profEndang->id,
                'company_id' => null,
                'bank_name' => 'HSBC Premier',
                'account_name' => 'ENDANG HARTANTI',
                'account_category' => 'tabungan',
                'currency' => 'IDR',
                'initial_balance' => 26264123.00,
                'notes' => 'HSBC Premier Account Statement IDR',
            ]
        );

        $hsbcUSD = BankAccount::firstOrCreate(
            ['account_number' => '651-04XXXX-800 (USD)'],
            [
                'entity_type' => 'pribadi',
                'profile_id' => $profEndang->id,
                'company_id' => null,
                'bank_name' => 'HSBC Premier',
                'account_name' => 'ENDANG HARTANTI',
                'account_category' => 'tabungan',
                'currency' => 'USD',
                'initial_balance' => 12412.62,
                'notes' => 'HSBC Multi-Currency Account USD',
            ]
        );

        $hsbcKK = BankAccount::firstOrCreate(
            ['account_number' => '5183-XXXX-XXXX-1876 (Mastercard)'],
            [
                'entity_type' => 'pribadi',
                'profile_id' => $profEndang->id,
                'company_id' => null,
                'bank_name' => 'HSBC Premier',
                'account_name' => 'ENDANG HARTANTI',
                'account_category' => 'kartu_kredit',
                'currency' => 'IDR',
                'initial_balance' => -56035900.00,
                'notes' => 'HSBC Premier Mastercard (Kewajiban)',
            ]
        );

        $smbcSaver = BankAccount::firstOrCreate(
            ['account_number' => 'SMBC-SAVINGS-011CEYR2'],
            [
                'entity_type' => 'pribadi',
                'profile_id' => $profEndang->id,
                'company_id' => null,
                'bank_name' => 'SMBC Indonesia',
                'account_name' => 'ENDANG HARTANTI',
                'account_category' => 'tabungan',
                'currency' => 'IDR',
                'initial_balance' => 625418214.75,
                'notes' => 'SMBC Indonesia Maxi Saver',
            ]
        );

        $smbcBanca = BankAccount::firstOrCreate(
            ['account_number' => 'SMBC-BANCA-011CEYR2'],
            [
                'entity_type' => 'pribadi',
                'profile_id' => $profEndang->id,
                'company_id' => null,
                'bank_name' => 'SMBC Bancassurance',
                'account_name' => 'ENDANG HARTANTI',
                'account_category' => 'investasi',
                'currency' => 'IDR',
                'initial_balance' => 2393177802.12,
                'notes' => 'Guardia Prestige Shield SMBC',
            ]
        );

        $mayapada = BankAccount::firstOrCreate(
            ['account_number' => '20910096350 - MY SAVING'],
            [
                'entity_type' => 'pribadi',
                'profile_id' => $profWiwien->id,
                'company_id' => null,
                'bank_name' => 'Bank Mayapada',
                'account_name' => 'WIWIEN INDARTO',
                'account_category' => 'tabungan',
                'currency' => 'IDR',
                'initial_balance' => 98467954.55,
                'notes' => 'Capem Surabaya Darmo Park - Periode Okt 26',
            ]
        );

        // Bank Accounts (Company)
        BankAccount::firstOrCreate(
            ['account_number' => '142-00-9876543-1 (IDR Giro)'],
            [
                'entity_type' => 'perusahaan',
                'profile_id' => null,
                'company_id' => $holding->id,
                'bank_name' => 'Bank Mandiri',
                'account_name' => 'PT SURYA NUSANTARA HOLDING',
                'account_category' => 'tabungan',
                'currency' => 'IDR',
                'initial_balance' => 1250000000.00,
                'notes' => 'Rekening Operasional Holding',
            ]
        );

        BankAccount::firstOrCreate(
            ['account_number' => '010-888-9990 (USD Giro)'],
            [
                'entity_type' => 'perusahaan',
                'profile_id' => null,
                'company_id' => $holding->id,
                'bank_name' => 'Bank BCA',
                'account_name' => 'PT SURYA NUSANTARA HOLDING',
                'account_category' => 'tabungan',
                'currency' => 'USD',
                'initial_balance' => 50000.00,
                'notes' => 'Rekening Valas USD Holding',
            ]
        );

        BankAccount::firstOrCreate(
            ['account_number' => '215-33-44556-2'],
            [
                'entity_type' => 'perusahaan',
                'profile_id' => null,
                'company_id' => $child1->id,
                'bank_name' => 'Bank BCA',
                'account_name' => 'PT SURYA AGRO MAKMUR',
                'account_category' => 'tabungan',
                'currency' => 'IDR',
                'initial_balance' => 640000000.00,
                'notes' => 'Rekening Operasional Pabrik & Kebun',
            ]
        );

        BankAccount::firstOrCreate(
            ['account_number' => '003-992-8812 (SGD)'],
            [
                'entity_type' => 'perusahaan',
                'profile_id' => null,
                'company_id' => $child1->id,
                'bank_name' => 'DBS Singapore',
                'account_name' => 'PT SURYA AGRO MAKMUR',
                'account_category' => 'tabungan',
                'currency' => 'SGD',
                'initial_balance' => 25000.00,
                'notes' => 'Rekening Ekspor Impor Pupuk & Bibit',
            ]
        );

        BankAccount::firstOrCreate(
            ['account_number' => '088-77-66554-3'],
            [
                'entity_type' => 'perusahaan',
                'profile_id' => null,
                'company_id' => $child2->id,
                'bank_name' => 'Bank BNI',
                'account_name' => 'PT SURYA LOGISTIK PRIMA',
                'account_category' => 'tabungan',
                'currency' => 'IDR',
                'initial_balance' => 415000000.00,
                'notes' => 'Rekening Armada Truk & Kontainer',
            ]
        );

        // 8. Sample Transactions (User Sketch + Real Statements)
        if (Transaction::count() === 0) {
            // Sketsa Gambar 5: 1-3 nov | makan | SGD | 1000 | kurs 11800 | total IDR 11.800.000 | untuk: Inas
            Transaction::create([
                'entity_type' => 'pribadi',
                'profile_id' => $profEndang->id,
                'company_id' => null,
                'bank_account_id' => $ocbcIDR->id,
                'date_type' => 'range',
                'trans_date' => '2026-11-01',
                'trans_date_end' => '2026-11-03',
                'date_display' => '1-3 Nov 2026',
                'description' => 'makan bersama keluarga di Singapore',
                'currency' => 'SGD',
                'nominal' => 1000.0,
                'exchange_rate' => 11800.0,
                'total_idr' => 11800000.0,
                'mutation_type' => 'debet',
                'from_party_name' => 'Endang Hartanti',
                'to_party_name' => 'Inas',
                'category_name' => 'Makan & Konsumsi',
                'notes' => 'Contoh sketsa gambar 5: Range 1-3 Nov, SGD 1000 x 11800',
                'created_by' => $superadmin->id,
            ]);

            // User prompt mention: "oh 1 bulan ini untuk inas 1jt untuk makan, nisa 2jt untuk gaji"
            Transaction::create([
                'entity_type' => 'pribadi',
                'profile_id' => $profEndang->id,
                'company_id' => null,
                'bank_account_id' => $ocbcIDR->id,
                'date_type' => 'single',
                'trans_date' => '2026-11-05',
                'date_display' => '05/11/2026',
                'description' => 'Uang makan bulanan Inas',
                'currency' => 'IDR',
                'nominal' => 1000000.0,
                'exchange_rate' => 1.0,
                'total_idr' => 1000000.0,
                'mutation_type' => 'debet',
                'from_party_name' => 'Endang Hartanti',
                'to_party_name' => 'Inas',
                'category_name' => 'Makan & Konsumsi',
                'notes' => 'Untuk Inas 1jt makan',
                'created_by' => $superadmin->id,
            ]);

            Transaction::create([
                'entity_type' => 'pribadi',
                'profile_id' => $profEndang->id,
                'company_id' => null,
                'bank_account_id' => $ocbcIDR->id,
                'date_type' => 'single',
                'trans_date' => '2026-11-05',
                'date_display' => '05/11/2026',
                'description' => 'Gaji bulanan Nisa',
                'currency' => 'IDR',
                'nominal' => 2000000.0,
                'exchange_rate' => 1.0,
                'total_idr' => 2000000.0,
                'mutation_type' => 'debet',
                'from_party_name' => 'Endang Hartanti',
                'to_party_name' => 'Nisa',
                'category_name' => 'Gaji & Honorarium',
                'notes' => 'Untuk Nisa 2jt gaji',
                'created_by' => $superadmin->id,
            ]);

            // Mutasi OCBC dari Foto Gambar 1
            Transaction::create([
                'entity_type' => 'pribadi',
                'profile_id' => $profEndang->id,
                'company_id' => null,
                'bank_account_id' => $ocbcIDR->id,
                'date_type' => 'single',
                'trans_date' => '2026-10-02',
                'date_display' => '02/10/2026',
                'description' => 'Credit Card Payment Card No: KK',
                'currency' => 'IDR',
                'nominal' => 148563217.0,
                'exchange_rate' => 1.0,
                'total_idr' => 148563217.0,
                'mutation_type' => 'debet',
                'from_party_name' => 'Endang Hartanti',
                'to_party_name' => 'Bank OCBC',
                'category_name' => 'Kartu Kredit Payment',
                'notes' => 'Tagihan kartu kredit KK',
                'created_by' => $superadmin->id,
            ]);

            Transaction::create([
                'entity_type' => 'pribadi',
                'profile_id' => $profEndang->id,
                'company_id' => null,
                'bank_account_id' => $ocbcIDR->id,
                'date_type' => 'single',
                'trans_date' => '2026-10-06',
                'date_display' => '06/10/2026',
                'description' => 'OVERBOOKING SI - ENDANG HARTANTI (1000 USD)',
                'currency' => 'USD',
                'nominal' => 1000.0,
                'exchange_rate' => 17914.0,
                'total_idr' => 17914000.0,
                'mutation_type' => 'debet',
                'from_party_name' => 'Endang Hartanti',
                'to_party_name' => 'Endang Hartanti',
                'category_name' => 'Transfer Antar Rekening',
                'notes' => 'Sesuai rekening koran OCBC: 1000 USD @ 17.914',
                'created_by' => $superadmin->id,
            ]);

            Transaction::create([
                'entity_type' => 'pribadi',
                'profile_id' => $profEndang->id,
                'company_id' => null,
                'bank_account_id' => $ocbcIDR->id,
                'date_type' => 'single',
                'trans_date' => '2026-10-06',
                'date_display' => '06/10/2026',
                'description' => 'Transfer Masuk BI Fast - ENDANG HARTANTI',
                'currency' => 'IDR',
                'nominal' => 99973393.0,
                'exchange_rate' => 1.0,
                'total_idr' => 99973393.0,
                'mutation_type' => 'kredit',
                'from_party_name' => 'Yeni Suryani',
                'to_party_name' => 'Endang Hartanti',
                'category_name' => 'Transfer Masuk',
                'notes' => 'Penerimaan dana BI Fast',
                'created_by' => $superadmin->id,
            ]);

            Transaction::create([
                'entity_type' => 'pribadi',
                'profile_id' => $profEndang->id,
                'company_id' => null,
                'bank_account_id' => $ocbcIDR->id,
                'date_type' => 'single',
                'trans_date' => '2026-10-15',
                'date_display' => '15/10/2026',
                'description' => 'Transfer Keluar BI Fast - Berita: ABDULLAH',
                'currency' => 'IDR',
                'nominal' => 1000000.0,
                'exchange_rate' => 1.0,
                'total_idr' => 1000000.0,
                'mutation_type' => 'debet',
                'from_party_name' => 'Endang Hartanti',
                'to_party_name' => 'Abdullah',
                'category_name' => 'Operasional Usaha',
                'notes' => 'BI Fast ke Abdullah',
                'created_by' => $superadmin->id,
            ]);

            Transaction::create([
                'entity_type' => 'pribadi',
                'profile_id' => $profEndang->id,
                'company_id' => null,
                'bank_account_id' => $ocbcIDR->id,
                'date_type' => 'single',
                'trans_date' => '2026-10-16',
                'date_display' => '16/10/2026',
                'description' => 'OVERBOOKING SI (1000 CAD)',
                'currency' => 'CAD',
                'nominal' => 1000.0,
                'exchange_rate' => 12740.0,
                'total_idr' => 12740000.0,
                'mutation_type' => 'debet',
                'from_party_name' => 'Endang Hartanti',
                'to_party_name' => 'Endang Hartanti',
                'category_name' => 'Transfer Antar Rekening',
                'notes' => '1000 CAD @ 12.740',
                'created_by' => $superadmin->id,
            ]);

            // Mutasi Mayapada dari Foto Gambar 2
            Transaction::create([
                'entity_type' => 'pribadi',
                'profile_id' => $profWiwien->id,
                'company_id' => null,
                'bank_account_id' => $mayapada->id,
                'date_type' => 'single',
                'trans_date' => '2026-10-01',
                'date_display' => '01/10/2026',
                'description' => 'BUNGA TABUNGAN',
                'currency' => 'IDR',
                'nominal' => 56370.80,
                'exchange_rate' => 1.0,
                'total_idr' => 56370.80,
                'mutation_type' => 'kredit',
                'from_party_name' => 'Bank Mayapada',
                'to_party_name' => 'Wiwien Indarto',
                'category_name' => 'Bunga Tabungan / Deposito',
                'notes' => 'Bunga tabungan bulanan',
                'created_by' => $superadmin->id,
            ]);

            Transaction::create([
                'entity_type' => 'pribadi',
                'profile_id' => $profWiwien->id,
                'company_id' => null,
                'bank_account_id' => $mayapada->id,
                'date_type' => 'single',
                'trans_date' => '2026-10-01',
                'date_display' => '01/10/2026',
                'description' => 'PAJAK BUNGA TABUNGAN',
                'currency' => 'IDR',
                'nominal' => 11274.16,
                'exchange_rate' => 1.0,
                'total_idr' => 11274.16,
                'mutation_type' => 'debet',
                'from_party_name' => 'Wiwien Indarto',
                'to_party_name' => 'Bank Mayapada',
                'category_name' => 'Pajak & Biaya Administrasi',
                'notes' => 'Pajak bunga 20%',
                'created_by' => $superadmin->id,
            ]);

            Transaction::create([
                'entity_type' => 'pribadi',
                'profile_id' => $profWiwien->id,
                'company_id' => null,
                'bank_account_id' => $mayapada->id,
                'date_type' => 'single',
                'trans_date' => '2026-10-02',
                'date_display' => '02/10/2026',
                'description' => 'TRF KR 023 7293433252 - Cicilan ATS',
                'currency' => 'IDR',
                'nominal' => 6375000.0,
                'exchange_rate' => 1.0,
                'total_idr' => 6375000.0,
                'mutation_type' => 'kredit',
                'from_party_name' => 'Yeni Suryani',
                'to_party_name' => 'Wiwien Indarto',
                'category_name' => 'Cicilan & Kredit',
                'notes' => 'Penerimaan cicilan ATS',
                'created_by' => $superadmin->id,
            ]);

            Transaction::create([
                'entity_type' => 'pribadi',
                'profile_id' => $profWiwien->id,
                'company_id' => null,
                'bank_account_id' => $mayapada->id,
                'date_type' => 'single',
                'trans_date' => '2026-10-20',
                'date_display' => '20/10/2026',
                'description' => 'BUNGA DEPOSITO 20920215262',
                'currency' => 'IDR',
                'nominal' => 13824651.0,
                'exchange_rate' => 1.0,
                'total_idr' => 13824651.0,
                'mutation_type' => 'kredit',
                'from_party_name' => 'Bank Mayapada',
                'to_party_name' => 'Wiwien Indarto',
                'category_name' => 'Bunga Tabungan / Deposito',
                'notes' => 'Bunga deposito cair',
                'created_by' => $superadmin->id,
            ]);
        }

        // 9. Sample Monthly Documents (PT Perbulan)
        $docDir = public_path('uploads/documents');
        if (!file_exists($docDir)) {
            mkdir($docDir, 0777, true);
        }

        $samplePdf = $docDir . '/Rekening_Koran_Okt_2026.pdf';
        if (!file_exists($samplePdf)) {
            $pdfContent = "%PDF-1.4\n1 0 obj << /Type /Catalog /Pages 2 0 R >> endobj\n2 0 obj << /Type /Pages /Kids [3 0 R] /Count 1 >> endobj\n3 0 obj << /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >> endobj\n4 0 obj << /Length 72 >> stream\nBT /F1 24 Tf 100 700 Td (Laporan Rekening Koran - PT Surya Nusantara Holding) Tj ET\nendstream\nendobj\n5 0 obj << /Type /Font /Subtype /Type1 /BaseFont /Helvetica >> endobj\nxref\n0 6\n0000000000 65535 f \n0000000009 00000 n \n0000000058 00000 n \n0000000115 00000 n \n0000000244 00000 n \n0000000367 00000 n \ntrailer << /Size 6 /Root 1 0 R >>\nstartxref\n444\n%%EOF\n";
            file_put_contents($samplePdf, $pdfContent);
        }

        $sampleExcel = $docDir . '/Laporan_Keuangan_Okt_2026.xlsx';
        if (!file_exists($sampleExcel)) {
            file_put_contents($sampleExcel, "Akun,Kategori,Saldo\nKas & Bank,Aktiva Lancar,1250000000\n");
        }

        $sampleImg = $docDir . '/Bukti_Setoran_Pajak_Okt.png';
        if (!file_exists($sampleImg)) {
            // 1x1 transparent png
            file_put_contents($sampleImg, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg=='));
        }

        if (MonthlyDocument::count() === 0) {
            MonthlyDocument::create([
                'company_id' => $holding->id,
                'profile_id' => null,
                'entity_type' => 'perusahaan',
                'year' => 2026,
                'month' => 10,
                'title' => 'Rekening Koran Mandiri Giro Okt 2026',
                'category' => 'Rekening Koran',
                'original_filename' => 'Rekening_Koran_Okt_2026.pdf',
                'stored_filename' => 'Rekening_Koran_Okt_2026.pdf',
                'file_path' => 'uploads/documents/Rekening_Koran_Okt_2026.pdf',
                'file_size' => file_exists($samplePdf) ? filesize($samplePdf) : 627,
                'mime_type' => 'application/pdf',
                'notes' => 'Rekening koran resmi Bank Mandiri periode Oktober 2026',
                'uploaded_by' => $superadmin->id,
            ]);

            MonthlyDocument::create([
                'company_id' => $holding->id,
                'profile_id' => null,
                'entity_type' => 'perusahaan',
                'year' => 2026,
                'month' => 10,
                'title' => 'Laporan Keuangan Bulanan Holding',
                'category' => 'Laporan Keuangan',
                'original_filename' => 'Laporan_Keuangan_Okt_2026.xlsx',
                'stored_filename' => 'Laporan_Keuangan_Okt_2026.xlsx',
                'file_path' => 'uploads/documents/Laporan_Keuangan_Okt_2026.xlsx',
                'file_size' => file_exists($sampleExcel) ? filesize($sampleExcel) : 500,
                'mime_type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'notes' => 'Laporan Neraca & Laba Rugi audited internal',
                'uploaded_by' => $superadmin->id,
            ]);

            MonthlyDocument::create([
                'company_id' => $holding->id,
                'profile_id' => null,
                'entity_type' => 'perusahaan',
                'year' => 2026,
                'month' => 10,
                'title' => 'Bukti Pembayaran Pajak PPh 21 & PPN',
                'category' => 'Laporan Pajak',
                'original_filename' => 'Bukti_Setoran_Pajak_Okt.png',
                'stored_filename' => 'Bukti_Setoran_Pajak_Okt.png',
                'file_path' => 'uploads/documents/Bukti_Setoran_Pajak_Okt.png',
                'file_size' => file_exists($sampleImg) ? filesize($sampleImg) : 500,
                'mime_type' => 'image/png',
                'notes' => 'Bukti NTPN setor pajak e-Billing DJP',
                'uploaded_by' => $superadmin->id,
            ]);
        }

        // 10. Company Shareholders (Struktur Kepemilikan Saham & Modal dari Excel User)
        $shareholdersData = [
            // PT Sarana Logistik Indonesia
            ['company_name' => 'PT. SARANA LOGISTIK INDONESIA', 'shareholder_name' => 'WIWIEN INDARTO', 'position' => 'KOMISARIS', 'ownership_percentage' => 0.80, 'authorized_capital' => 33840000000, 'paid_up_capital' => 8460000000, 'shares_count' => 8460, 'total_investment' => 8460000000],
            ['company_name' => 'PT. SARANA LOGISTIK INDONESIA', 'shareholder_name' => 'ANTONI DAVID', 'position' => 'DIREKTUR UTAMA', 'ownership_percentage' => 0.20, 'authorized_capital' => 8460000000, 'paid_up_capital' => 2115000000, 'shares_count' => 2115, 'total_investment' => 2115000000],
            ['company_name' => 'PT. SARANA LOGISTIK INDONESIA', 'shareholder_name' => 'ENDANG HARTANTI', 'position' => 'DIREKTUR', 'ownership_percentage' => 0.00, 'authorized_capital' => 0, 'paid_up_capital' => 0, 'shares_count' => 0, 'total_investment' => 0],

            // PT Sarana Armada Beton
            ['company_name' => 'PT. SARANA ARMADA BETON', 'shareholder_name' => 'PT. SARANA LOGISTIK INDONESIA', 'position' => 'PEMEGANG SAHAM', 'ownership_percentage' => 0.50, 'authorized_capital' => 500000000, 'paid_up_capital' => 500000000, 'shares_count' => 500, 'total_investment' => 500000000],
            ['company_name' => 'PT. SARANA ARMADA BETON', 'shareholder_name' => 'PT. ARMADA MIX GRUP', 'position' => 'PEMEGANG SAHAM', 'ownership_percentage' => 0.50, 'authorized_capital' => 500000000, 'paid_up_capital' => 500000000, 'shares_count' => 500, 'total_investment' => 500000000],

            // PT Sarana Rajawali Indonesia
            ['company_name' => 'PT. SARANA RAJAWALI INDONESIA', 'shareholder_name' => 'PT. SARANA LOGISTIK INDONESIA', 'position' => 'PEMEGANG SAHAM', 'ownership_percentage' => 0.50, 'authorized_capital' => 500000000, 'paid_up_capital' => 250000000, 'shares_count' => 250, 'total_investment' => 250000000],
            ['company_name' => 'PT. SARANA RAJAWALI INDONESIA', 'shareholder_name' => 'JEFFRY FERDY', 'position' => 'KOMISARIS', 'ownership_percentage' => 0.50, 'authorized_capital' => 500000000, 'paid_up_capital' => 250000000, 'shares_count' => 250, 'total_investment' => 250000000],

            // PT Sarana Tambang Indonesia
            ['company_name' => 'PT. SARANA TAMBANG INDONESIA', 'shareholder_name' => 'PT. SARANA LOGISTIK INDONESIA', 'position' => 'PEMEGANG SAHAM', 'ownership_percentage' => 0.60, 'authorized_capital' => 24000000000, 'paid_up_capital' => 6000000000, 'shares_count' => 6000, 'total_investment' => 6000000000],
            ['company_name' => 'PT. SARANA TAMBANG INDONESIA', 'shareholder_name' => 'MUHAMMAD RAIHAN RAZIN', 'position' => 'DIREKTUR', 'ownership_percentage' => 0.40, 'authorized_capital' => 16000000000, 'paid_up_capital' => 4000000000, 'shares_count' => 4000, 'total_investment' => 4000000000],

            // PT Tirta Sarana Indo Lines
            ['company_name' => 'PT. TIRTA SARANA INDO LINES', 'shareholder_name' => 'WIWIEN INDARTO', 'position' => 'KOMISARIS', 'ownership_percentage' => 0.0444, 'authorized_capital' => 3999999999, 'paid_up_capital' => 999999999, 'shares_count' => 1000, 'receivable_amount' => 11645951705, 'total_investment' => 12645951704],
            ['company_name' => 'PT. TIRTA SARANA INDO LINES', 'shareholder_name' => 'LIE CHANDRA IRAWAN', 'position' => 'DIREKTUR', 'ownership_percentage' => 0.0444, 'authorized_capital' => 3999999999, 'paid_up_capital' => 999999999, 'shares_count' => 1000, 'total_investment' => 999999999],
            ['company_name' => 'PT. TIRTA SARANA INDO LINES', 'shareholder_name' => 'PT. EVEZO MAGNUS INDONESIA', 'position' => 'PEMEGANG SAHAM', 'ownership_percentage' => 0.4556, 'authorized_capital' => 40999999999, 'paid_up_capital' => 10249999999, 'shares_count' => 10250, 'total_investment' => 10249999999],
            ['company_name' => 'PT. TIRTA SARANA INDO LINES', 'shareholder_name' => 'PT. SEJAHTERA TIRTA MAS', 'position' => 'PEMEGANG SAHAM', 'ownership_percentage' => 0.4556, 'authorized_capital' => 40999999999, 'paid_up_capital' => 10249999999, 'shares_count' => 10250, 'total_investment' => 10249999999],

            // PT Evezo Magnus Indonesia
            ['company_name' => 'PT. EVEZO MAGNUS INDONESIA', 'shareholder_name' => 'ENDANG HARTANTI', 'position' => 'DIREKTUR', 'ownership_percentage' => 0.49, 'authorized_capital' => 28028000000, 'paid_up_capital' => 7007000000, 'shares_count' => 7007, 'total_investment' => 7007000000],
            ['company_name' => 'PT. EVEZO MAGNUS INDONESIA', 'shareholder_name' => 'WIWIEN INDARTO', 'position' => 'KOMISARIS', 'ownership_percentage' => 0.50, 'authorized_capital' => 28600000000, 'paid_up_capital' => 7150000000, 'shares_count' => 7150, 'pending_deed_capital' => 3069000000, 'total_investment' => 10219000000],
            ['company_name' => 'PT. EVEZO MAGNUS INDONESIA', 'shareholder_name' => 'WENDY INDARTO', 'position' => 'PEMEGANG SAHAM', 'ownership_percentage' => 0.01, 'authorized_capital' => 572000000, 'paid_up_capital' => 143000000, 'shares_count' => 143, 'total_investment' => 143000000],

            // PT Evezo Lintas Indonesia
            ['company_name' => 'PT. EVEZO LINTAS INDONESIA', 'shareholder_name' => 'ENDANG HARTANTI', 'position' => 'DIREKTUR', 'ownership_percentage' => 0.49, 'authorized_capital' => 13720000000, 'paid_up_capital' => 3430000000, 'shares_count' => 3430, 'receivable_amount' => 7075828350, 'total_investment' => 10505828350],
            ['company_name' => 'PT. EVEZO LINTAS INDONESIA', 'shareholder_name' => 'WIWIEN INDARTO', 'position' => 'KOMISARIS', 'ownership_percentage' => 0.50, 'authorized_capital' => 14000000000, 'paid_up_capital' => 3500000000, 'shares_count' => 3500, 'total_investment' => 3500000000],
            ['company_name' => 'PT. EVEZO LINTAS INDONESIA', 'shareholder_name' => 'WENDY INDARTO', 'position' => 'DIREKTUR UTAMA', 'ownership_percentage' => 0.01, 'authorized_capital' => 280000000, 'paid_up_capital' => 70000000, 'shares_count' => 70, 'total_investment' => 70000000],

            // PT Centercourt Klub Padelindo
            ['company_name' => 'PT. CENTERCOURT KLUB PADELINDO', 'shareholder_name' => 'PT. EVEZO MAGNUS INDONESIA', 'position' => 'PEMEGANG SAHAM', 'ownership_percentage' => 0.10, 'authorized_capital' => 1200000000, 'paid_up_capital' => 600000000, 'shares_count' => 6000, 'receivable_amount' => 1000000000, 'total_investment' => 1600000000],
            ['company_name' => 'PT. CENTERCOURT KLUB PADELINDO', 'shareholder_name' => 'PT. GLOBAL CENTERCOURT SPORTINDO', 'position' => 'PEMEGANG SAHAM', 'ownership_percentage' => 0.90, 'authorized_capital' => 10800000000, 'paid_up_capital' => 5400000000, 'shares_count' => 54000, 'receivable_amount' => 9000000000, 'total_investment' => 14400000000],
        ];

        foreach ($shareholdersData as $sh) {
            CompanyShareholder::create($sh);
        }

        // 11. Loans (Pinjaman / Piutang: Model ATS & Model ELI)
        // A. Model ATS (PT. Armada Tambang Sentosa) - Tabel Cicilan Ditentukan Diawal
        $atsLoan = Loan::create([
            'code' => 'ATS-5M',
            'borrower_name' => 'PT. Armada Tambang Sentosa (BRI)',
            'lender_name' => 'Wiwien Indarto / Endang Hartanti',
            'loan_type' => 'ats_fixed',
            'principal_amount' => 5000000000,
            'monthly_rate_p' => 0.0050, // 0.5%
            'monthly_rate_np' => 0.0100, // 1.0%
            'pph23_rate' => 0.1500, // 15%
            'start_date' => '2026-07-20',
            'due_date' => '2027-11-20',
            'tenor_months' => 16,
            'current_outstanding' => 4800000000,
            'target_account' => 'MYPD WI',
            'status' => 'aktif',
            'notes' => 'ATS tabel cicilan ditentukan diawal. Suku bunga P 0.5%/bln, NP 1.0%/bln, potong PPh 23 15%.',
        ]);

        // Cicilan 0: Saldo Awal / Pencairan
        LoanInstallment::create([
            'loan_id' => $atsLoan->id,
            'installment_no' => 0,
            'due_date' => '2026-07-20',
            'payment_date' => '2026-07-20',
            'principal_amount' => 0,
            'interest_p' => 0,
            'pph23_amount' => 0,
            'installment_p' => 0,
            'interest_np' => 0,
            'total_installment' => 0,
            'outstanding_balance' => 5000000000,
            'to_account' => 'MYPD WI',
            'status' => 'paid',
            'notes' => 'Pencairan plafon Rp 5.000.000.000',
        ]);

        // Bulan 1 (Realisasi)
        LoanInstallment::create([
            'loan_id' => $atsLoan->id,
            'installment_no' => 1,
            'due_date' => '2026-08-20',
            'payment_date' => '2026-08-20',
            'principal_amount' => 200000000,
            'interest_p' => 25000000,
            'pph23_amount' => -3750000,
            'installment_p' => 221250000,
            'interest_np' => 50000000,
            'total_installment' => 271250000,
            'outstanding_balance' => 4800000000,
            'to_account' => 'MYPD WI',
            'account_np' => 'CASH',
            'bupot_number' => '2606N2TED',
            'bupot_date' => '2026-09-23',
            'status' => 'paid',
            'notes' => 'Realisasi bayar pokok 200jt + bunga P via MYPD WI, bunga NP via Cash',
        ]);

        // Bulan 2 (Realisasi)
        LoanInstallment::create([
            'loan_id' => $atsLoan->id,
            'installment_no' => 2,
            'due_date' => '2026-09-20',
            'payment_date' => '2026-09-19',
            'principal_amount' => 0,
            'interest_p' => 24000000,
            'pph23_amount' => -3600000,
            'installment_p' => 20400000,
            'interest_np' => 48000000,
            'total_installment' => 68400000,
            'outstanding_balance' => 4800000000,
            'to_account' => 'MYPD WI',
            'account_np' => 'CASH',
            'bupot_number' => '2606Y93PR',
            'bupot_date' => '2026-10-08',
            'status' => 'paid',
            'notes' => 'Realisasi bunga saja (pokok 0)',
        ]);

        // Bulan 3 (Realisasi)
        LoanInstallment::create([
            'loan_id' => $atsLoan->id,
            'installment_no' => 3,
            'due_date' => '2026-10-20',
            'payment_date' => '2026-10-20',
            'principal_amount' => 0,
            'interest_p' => 24000000,
            'pph23_amount' => -3600000,
            'installment_p' => 20400000,
            'interest_np' => 48000000,
            'total_installment' => 68400000,
            'outstanding_balance' => 4800000000,
            'to_account' => 'MYPD WI',
            'status' => 'paid',
            'notes' => 'Realisasi bunga saja (pokok 0)',
        ]);

        // Bulan 4 s/d 16 (Jadwal Tetap Ditentukan di Awal)
        $outstandingATS = 4800000000;
        $monthlyPokokSchedule = [
            4 => 0,
            5 => 400000000,
            6 => 400000000,
            7 => 400000000,
            8 => 400000000,
            9 => 400000000,
            10 => 400000000,
            11 => 400000000,
            12 => 400000000,
            13 => 400000000,
            14 => 400000000,
            15 => 400000000,
            16 => 400000000,
        ];

        for ($b = 4; $b <= 16; $b++) {
            $due = Carbon::parse('2026-07-20')->addMonths($b)->format('Y-m-d');
            $pokok = $monthlyPokokSchedule[$b];
            $bungaP = round($outstandingATS * 0.005, 2);
            $pph = round($bungaP * 0.15, 2);
            $cicilP = round($pokok + $bungaP - $pph, 2);
            $bungaNP = round($outstandingATS * 0.010, 2);
            $total = round($cicilP + $bungaNP, 2);
            $outstandingATS = max(0, $outstandingATS - $pokok);

            LoanInstallment::create([
                'loan_id' => $atsLoan->id,
                'installment_no' => $b,
                'due_date' => $due,
                'principal_amount' => $pokok,
                'interest_p' => $bungaP,
                'pph23_amount' => -$pph,
                'installment_p' => $cicilP,
                'interest_np' => $bungaNP,
                'total_installment' => $total,
                'outstanding_balance' => $outstandingATS,
                'to_account' => 'MYPD WI',
                'status' => 'scheduled',
            ]);
        }

        // B. Model ATS Paket 2 (Rp 1.5M)
        $ats2 = Loan::create([
            'code' => 'ATS-1.5M',
            'borrower_name' => 'PT. Armada Tambang Sentosa (BRI) - Paket 2',
            'lender_name' => 'Wiwien Indarto / Endang Hartanti',
            'loan_type' => 'ats_fixed',
            'principal_amount' => 1500000000,
            'monthly_rate_p' => 0.0050,
            'monthly_rate_np' => 0.0100,
            'pph23_rate' => 0.1500,
            'start_date' => '2026-08-04',
            'due_date' => '2027-02-04',
            'tenor_months' => 6,
            'current_outstanding' => 1500000000,
            'target_account' => 'MYPD WI',
            'status' => 'aktif',
            'notes' => 'ATS Paket 2 Rp 1.500.000.000',
        ]);
        LoanInstallment::create([
            'loan_id' => $ats2->id,
            'installment_no' => 0,
            'due_date' => '2026-08-04',
            'principal_amount' => 0,
            'outstanding_balance' => 1500000000,
            'status' => 'paid',
        ]);
        LoanInstallment::create([
            'loan_id' => $ats2->id,
            'installment_no' => 1,
            'due_date' => '2026-09-04',
            'payment_date' => '2026-09-04',
            'principal_amount' => 0,
            'interest_p' => 7500000,
            'pph23_amount' => -1125000,
            'installment_p' => 6375000,
            'interest_np' => 15000000,
            'total_installment' => 21375000,
            'outstanding_balance' => 1500000000,
            'to_account' => 'MYPD WI',
            'account_np' => 'CASH TN',
            'bupot_number' => '2606Y93PU',
            'bupot_date' => '2026-10-08',
            'status' => 'paid',
        ]);

        // C. Model ELI (PT. Evezo Lintas Indonesia) - Bunga & PPh Dihitung Setelah Pokok Dibayar
        $eliLoan = Loan::create([
            'code' => 'ELI-OP',
            'borrower_name' => 'PT. Evezo Lintas Indonesia (SMBC)',
            'lender_name' => 'Endang Hartanti / Wiwien Indarto',
            'loan_type' => 'eli_accrual',
            'principal_amount' => 3685009350,
            'annual_rate' => 0.0610, // 6.1% per tahun
            'pph23_rate' => 0.1500, // 15%
            'day_count_basis' => 360,
            'start_date' => '2024-12-02',
            'current_outstanding' => 260009350,
            'target_account' => 'MAYBANK WI',
            'status' => 'aktif',
            'notes' => 'DP 2 BG. Optimus Prime (Kurs BI 11.847 x 311.050 SGD). Bunga 6.1% per tahun dihitung harian saat pokok disetor.',
        ]);

        // Riwayat Pembayaran ELI dari Excel
        $eliInstallments = [
            ['no' => 0, 'tgl' => '2024-12-02', 'pokok' => 0, 'bunga' => 0, 'pph' => 0, 'setor_bunga' => 0, 'out' => 3685009350, 'dari' => 'SMBC EH', 'ke' => 'SMBC PT. ELI', 'notes' => 'Pencairan DP 2 BG. Optimus Prime'],
            ['no' => 1, 'tgl' => '2024-12-11', 'pokok' => 50000000, 'bunga' => 5619639, 'pph' => -842945, 'setor_bunga' => 4776694, 'out' => 3635009350, 'dari' => 'MANDIRI PT. ELI', 'ke' => 'MAYBANK WI', 'days' => 9],
            ['no' => 2, 'tgl' => '2025-02-06', 'pokok' => 200000000, 'bunga' => 40651521, 'pph' => -6097728, 'setor_bunga' => 34553793, 'out' => 3435009350, 'dari' => 'MANDIRI PT. ELI', 'ke' => 'MAYBANK WI', 'days' => 57],
            ['no' => 3, 'tgl' => '2025-03-06', 'pokok' => 250000000, 'bunga' => 54712066, 'pph' => -8206809, 'setor_bunga' => 46505257, 'out' => 3185009350, 'dari' => 'MANDIRI PT. ELI', 'ke' => 'MAYBANK WI', 'days' => 28],
            ['no' => 4, 'tgl' => '2025-04-10', 'pokok' => 150000000, 'bunga' => 69618996, 'pph' => -10442849, 'setor_bunga' => 59176147, 'out' => 3035009350, 'dari' => 'MANDIRI PT. ELI', 'ke' => 'SMBC EH', 'days' => 35],
            ['no' => 5, 'tgl' => '2025-05-08', 'pokok' => 150000000, 'bunga' => 80739679, 'pph' => -12110951, 'setor_bunga' => 68628728, 'out' => 2885009350, 'dari' => 'MANDIRI PT. ELI', 'ke' => 'SMBC EH', 'days' => 28],
            ['no' => 6, 'tgl' => '2025-06-05', 'pokok' => 200000000, 'bunga' => 90437029, 'pph' => -13565554, 'setor_bunga' => 76871475, 'out' => 2685009350, 'dari' => 'MANDIRI PT. ELI', 'ke' => 'SMBC EH', 'days' => 28],
            ['no' => 7, 'tgl' => '2025-07-03', 'pokok' => 200000000, 'bunga' => 96906462, 'pph' => -14535969, 'setor_bunga' => 82370493, 'out' => 2485009350, 'dari' => 'MANDIRI PT. ELI', 'ke' => 'MAYBANK WI', 'days' => 28],
            ['no' => 8, 'tgl' => '2025-09-11', 'pokok' => 600000000, 'bunga' => 119163101, 'pph' => -17874465, 'setor_bunga' => 101288636, 'out' => 1885009350, 'dari' => 'BDI PT. ELI', 'ke' => 'MAYBANK WI', 'days' => 70],
            ['no' => 9, 'tgl' => '2025-10-30', 'pokok' => 600000000, 'bunga' => 106042248, 'pph' => -15906337, 'setor_bunga' => 90135911, 'out' => 1285009350, 'dari' => 'BDI PT. ELI', 'ke' => 'SMBC EH', 'days' => 49],
            ['no' => 10, 'tgl' => '2026-04-09', 'pokok' => 200000000, 'bunga' => 107344684, 'pph' => -16101702, 'setor_bunga' => 91242982, 'out' => 1085009350, 'dari' => 'BDI PT. ELI', 'ke' => 'OCBC EH', 'days' => 161],
            ['no' => 11, 'tgl' => '2026-05-07', 'pokok' => 250000000, 'bunga' => 95785228, 'pph' => -14367784, 'setor_bunga' => 81417444, 'out' => 835009350, 'dari' => 'BDI PT. ELI', 'ke' => 'OCBC EH', 'days' => 28],
            ['no' => 12, 'tgl' => '2026-06-11', 'pokok' => 250000000, 'bunga' => 78667159, 'pph' => -11800073, 'setor_bunga' => 66867086, 'out' => 585009350, 'dari' => 'BDI PT. ELI', 'ke' => 'MAYAPADA WI', 'days' => 35],
            ['no' => 13, 'tgl' => '2026-07-09', 'pokok' => 150000000, 'bunga' => 57889925, 'pph' => -8683488, 'setor_bunga' => 49206437, 'out' => 435009350, 'dari' => 'BDI PT. ELI', 'ke' => 'MANDIRI EH', 'days' => 28],
            ['no' => 14, 'tgl' => '2026-08-06', 'pokok' => 100000000, 'bunga' => 45110470, 'pph' => -6766570, 'setor_bunga' => 38343900, 'out' => 335009350, 'dari' => 'BDI PT. ELI', 'ke' => 'MAYBANK WI', 'days' => 28],
            ['no' => 15, 'tgl' => '2026-11-05', 'pokok' => 75000000, 'bunga' => 39906128, 'pph' => -5985919, 'setor_bunga' => 33920209, 'out' => 260009350, 'dari' => 'BDI PT. ELI', 'ke' => 'MANDIRI EH', 'days' => 91],
        ];

        foreach ($eliInstallments as $ins) {
            LoanInstallment::create([
                'loan_id' => $eliLoan->id,
                'installment_no' => $ins['no'],
                'due_date' => $ins['tgl'],
                'payment_date' => $ins['tgl'],
                'days_elapsed' => $ins['days'] ?? 0,
                'principal_amount' => $ins['pokok'],
                'interest_p' => $ins['bunga'],
                'pph23_amount' => $ins['pph'],
                'net_interest' => $ins['setor_bunga'],
                'total_installment' => $ins['pokok'] + $ins['setor_bunga'],
                'outstanding_balance' => $ins['out'],
                'from_account' => $ins['dari'],
                'to_account' => $ins['ke'],
                'status' => 'paid',
                'notes' => $ins['notes'] ?? null,
            ]);
        }

        // D. Model ELI Mandiri (Rp 3.45M) - Status Lunas
        $eli2 = Loan::create([
            'code' => 'ELI-3.45M',
            'borrower_name' => 'PT. Evezo Lintas Indonesia (MANDIRI 3.45M)',
            'lender_name' => 'Endang Hartanti / Wiwien Indarto',
            'loan_type' => 'eli_accrual',
            'principal_amount' => 3450000000,
            'annual_rate' => 0.0610,
            'pph23_rate' => 0.1500,
            'start_date' => '2024-10-09',
            'current_outstanding' => 0,
            'target_account' => 'MAYBANK WI',
            'status' => 'lunas',
            'notes' => 'Telah lunas dibayar 8 termin. Pokok lunas = tidak ada bunga pokok lagi.',
        ]);

        // E. Pinjaman / Rekap Piutang Lainnya dari Rekap Excel
        $rekapPiutangRows = [
            ['code' => 'P-ROB-5M', 'borrower_name' => 'Robertus Armada (EA MDR 3M + RA BCA 2M)', 'loan_type' => 'general', 'principal_amount' => 5000000000, 'monthly_rate_p' => 0.010833, 'start_date' => '2024-11-21', 'tenor_months' => 25, 'current_outstanding' => 5000000000, 'target_account' => 'BCA EH'],
            ['code' => 'P-OUR-300M', 'borrower_name' => 'Ourground (BCA CV. GSP)', 'loan_type' => 'general', 'principal_amount' => 300000000, 'monthly_rate_p' => 0, 'start_date' => '2024-07-19', 'tenor_months' => 0, 'current_outstanding' => 300000000, 'target_account' => 'MYPD WI'],
            ['code' => 'P-WEN-600M', 'borrower_name' => 'Wendy Indarto (BCA)', 'loan_type' => 'general', 'principal_amount' => 600000000, 'monthly_rate_p' => 0.015, 'start_date' => '2025-12-24', 'tenor_months' => 13, 'current_outstanding' => 600000000, 'target_account' => 'BCA EH'],
            ['code' => 'P-EDU-1M1', 'borrower_name' => 'Eduardus Armada (MDR 1)', 'loan_type' => 'general', 'principal_amount' => 1000000000, 'monthly_rate_p' => 0.02, 'start_date' => '2023-07-06', 'tenor_months' => 24, 'current_outstanding' => 1000000000, 'target_account' => 'BCA EH'],
            ['code' => 'P-EDU-1M2', 'borrower_name' => 'Eduardus Armada (MDR 2)', 'loan_type' => 'general', 'principal_amount' => 1000000000, 'monthly_rate_p' => 0.02, 'start_date' => '2023-07-14', 'tenor_months' => 24, 'current_outstanding' => 1000000000, 'target_account' => 'BCA EH'],
            ['code' => 'P-TSIL-11M', 'borrower_name' => 'PT. Tirta Sarana Indo Lines (Mitra Caraka)', 'loan_type' => 'general', 'principal_amount' => 11645951705, 'monthly_rate_p' => 0.005, 'start_date' => '2022-01-01', 'tenor_months' => 0, 'current_outstanding' => 11645951705, 'target_account' => 'MDR EH'],
        ];

        foreach ($rekapPiutangRows as $rpr) {
            Loan::create(array_merge($rpr, ['status' => 'aktif']));
        }

        // 12. Personal Properties (Harta Tanah & Bangunan Pribadi dari Gambar 1)
        $propertiesData = [
            ['owner_name' => 'Wiwien Indarto', 'property_name' => 'TANAH & BANGUNAN DUKUH KUPANG BARAT 27 SBY', 'nop' => '357802200401602110', 'njopkp' => 757350000, 'land_area' => 241, 'building_area' => 50],
            ['owner_name' => 'Wiwien Indarto', 'property_name' => 'TANAH & BANGUNAN PARAKOMANDO MERAUKE', 'nop' => '820103000401100130', 'njopkp' => 908024000, 'land_area' => 1032, 'building_area' => 240],
            ['owner_name' => 'Wiwien Indarto', 'property_name' => 'RUMAH GRAHA FAMILI SS-23, SS-25 SBY (SS23-25)', 'nop' => '357802100200308490', 'njopkp' => 9916425000, 'land_area' => 891, 'building_area' => 648],
            ['owner_name' => 'Wiwien Indarto', 'property_name' => 'RUMAH DI JL. WR. SUPRATMAN NO.2 SBY', 'nop' => '357808000201200460', 'njopkp' => 5306120000, 'land_area' => 384, 'building_area' => 587],
            ['owner_name' => 'Wiwien Indarto', 'property_name' => 'TANAH DI SAMKAI, NAORI, MERAUKE (KAV 1)', 'nop' => '820103000200616410', 'njopkp' => 206000000, 'land_area' => 2000, 'building_area' => 0],
            ['owner_name' => 'Endang Hartanti', 'property_name' => 'TANAH DI SAMKAI, NAORI, MERAUKE (KAV 2)', 'nop' => '820103000200616420', 'njopkp' => 206000000, 'land_area' => 2000, 'building_area' => 0],
            ['owner_name' => 'Wiwien Indarto', 'property_name' => 'TANAH DI SAMKAI, NAORI, MERAUKE (KAV 3)', 'nop' => '820103000200616440', 'njopkp' => 206000000, 'land_area' => 2000, 'building_area' => 0],
            ['owner_name' => 'Wiwien Indarto', 'property_name' => 'TANAH DI SAMKAI, NAORI, MERAUKE (KAV 4)', 'nop' => '820103000200616450', 'njopkp' => 206000000, 'land_area' => 2000, 'building_area' => 0],
            ['owner_name' => 'Endang Hartanti', 'property_name' => 'TANAH DI SAMKAI, NAORI, MERAUKE (KAV 5)', 'nop' => '820103000200616460', 'njopkp' => 206000000, 'land_area' => 2000, 'building_area' => 0],
            ['owner_name' => 'Wiwien Indarto', 'property_name' => 'TANAH DI NDROREMKAY, BAMPEL, MERAUKE', 'nop' => '820103005100106270', 'njopkp' => 113094000, 'land_area' => 1098, 'building_area' => 0],
            ['owner_name' => 'Wiwien Indarto', 'property_name' => 'TANAH DI IRIAN SERINGGU, MERAUKE', 'nop' => '820103000200616430', 'njopkp' => 94348000, 'land_area' => 916, 'building_area' => 0],
            ['owner_name' => 'Wiwien Indarto', 'property_name' => 'RUMAH NORTHWESTLAKE NF 2/37 SBY', 'nop' => '357819100301903150', 'njopkp' => 696165000, 'land_area' => 72, 'building_area' => 69],
            ['owner_name' => 'Wiwien Indarto', 'property_name' => 'RUKO TANGERANG 16-H JKT', 'nop' => '367573001200500250', 'njopkp' => 2073826800, 'land_area' => 135, 'building_area' => 219],
            ['owner_name' => 'Wiwien Indarto', 'property_name' => 'RUKO TANGERANG 16-I JKT', 'nop' => '367573001200500240', 'njopkp' => 2061141300, 'land_area' => 134, 'building_area' => 219],
            ['owner_name' => 'Wiwien Indarto', 'property_name' => 'TANAH DI JEMBRANA, BALI (KAV 1)', 'nop' => '510102000402300380', 'njopkp' => 14000000, 'land_area' => 500, 'building_area' => 0],
            ['owner_name' => 'Wiwien Indarto', 'property_name' => 'TANAH DI JEMBRANA, BALI (KAV 2)', 'nop' => '510102000405200120', 'njopkp' => 354800000, 'land_area' => 5700, 'building_area' => 0],
            ['owner_name' => 'Wiwien Indarto', 'property_name' => 'RUMAH GRAHA FAMILY U6 SBY', 'nop' => '357802100200308540', 'njopkp' => 5367875000, 'land_area' => 488, 'building_area' => 395],
            ['owner_name' => 'Wiwien Indarto', 'property_name' => 'ARAFURA YOBAR, SAMKAI, MERAUKE', 'nop' => '820103000200700360', 'njopkp' => 98400000, 'land_area' => 1200, 'building_area' => 0],
        ];

        foreach ($propertiesData as $prop) {
            PersonalProperty::create($prop);
        }

        // 13. Personal Vehicles (Harta Kendaraan Pribadi dari Gambar 2)
        $vehiclesData = [
            ['user_name' => 'The Lee Lee', 'owner_name' => 'The Lee Lee', 'nik' => '3578215803550001', 'plate_number' => 'L1328AAX', 'engine_number' => '2GDC111736', 'valid_until_text' => '07 Februari 2027', 'valid_until' => '2027-02-07'],
            ['user_name' => 'Endang Hartanti', 'owner_name' => 'Adelia Petra Julieta', 'nik' => '3578214102740001', 'plate_number' => 'H1624WF', 'engine_number' => '2AZC952733', 'valid_until_text' => '20 April 2026', 'valid_until' => '2026-04-20'],
            ['user_name' => 'Endang Hartanti', 'owner_name' => 'R.I.G Eko Nugroho', 'nik' => '3578214102740001', 'plate_number' => 'DK1980ADR', 'engine_number' => '2ARH653365', 'valid_until_text' => '14 Juni 2026', 'valid_until' => '2026-06-14'],
            ['user_name' => 'Wiwien Indarto', 'owner_name' => 'PT. Bumi Menara Internusa', 'nik' => '3578211408760001', 'plate_number' => 'L1192ZY', 'engine_number' => '8ARW807746', 'valid_until_text' => '30 Juli 2028', 'valid_until' => '2028-07-30'],
            ['user_name' => 'Wiwien Indarto', 'owner_name' => 'PT. Evezo Magnus Indonesia', 'nik' => '3578211408760001', 'plate_number' => 'L33NZO', 'engine_number' => '37537302', 'valid_until_text' => '01 Oktober 2029', 'valid_until' => '2029-10-01'],
            ['user_name' => 'Budy Siswanto', 'owner_name' => 'Faisal S', 'nik' => '3578210812450001', 'plate_number' => 'DD1168LLL', 'engine_number' => '25693030296534', 'valid_until_text' => '06 Oktober 2027', 'valid_until' => '2027-10-06'],
            ['user_name' => 'Endang Hartanti', 'owner_name' => 'Endang Hartanti', 'nik' => '3578214102740001', 'plate_number' => 'L1052BAD', 'engine_number' => 'G4FLNQ136841', 'valid_until_text' => '25 Oktober 2027', 'valid_until' => '2027-10-25'],
        ];

        foreach ($vehiclesData as $veh) {
            PersonalVehicle::create($veh);
        }

        // 14. Personal CV Capitals & Prive (Data Modal, Pendapatan Bagi Hasil, & Prive dari CSV)
        $cvData2025 = [
            ['cv_name' => 'CV. TRANS MEGA KASIH', 'owner_name' => 'WIWIEN INDARTO', 'ownership_percentage' => 0.80, 'opening_capital' => 4, 'income_share' => 920000000, 'capital_return' => 0, 'prive' => 920000000, 'closing_capital' => 4],
            ['cv_name' => 'CV. TRANS MEGA KASIH', 'owner_name' => 'ANTONI DAVID', 'ownership_percentage' => 0.20, 'opening_capital' => 1, 'income_share' => 230000000, 'capital_return' => 0, 'prive' => 230000000, 'closing_capital' => 1],

            ['cv_name' => 'CV. TIRTA MEGAH KARUNIA', 'owner_name' => 'WIWIEN INDARTO', 'ownership_percentage' => 0.80, 'opening_capital' => 4, 'income_share' => 1120000000, 'capital_return' => 0, 'prive' => 1120000000, 'closing_capital' => 4],
            ['cv_name' => 'CV. TIRTA MEGAH KARUNIA', 'owner_name' => 'ANTONI DAVID', 'ownership_percentage' => 0.20, 'opening_capital' => 1, 'income_share' => 280000000, 'capital_return' => 0, 'prive' => 280000000, 'closing_capital' => 1],

            ['cv_name' => 'CV. TUNGGAL MANDIRI KINI', 'owner_name' => 'ENDANG HARTANTI', 'ownership_percentage' => 0.80, 'opening_capital' => 4, 'income_share' => 680000000, 'capital_return' => 0, 'prive' => 680000000, 'closing_capital' => 4],
            ['cv_name' => 'CV. TUNGGAL MANDIRI KINI', 'owner_name' => 'LIEM IE FEI', 'ownership_percentage' => 0.20, 'opening_capital' => 1, 'income_share' => 170000000, 'capital_return' => 0, 'prive' => 170000000, 'closing_capital' => 1],

            ['cv_name' => 'CV. MANDIRI RATU KARUNIA', 'owner_name' => 'ENDANG HARTANTI', 'ownership_percentage' => 0.80, 'opening_capital' => 480000004, 'income_share' => 640000000, 'capital_return' => 480000000, 'prive' => 160000000, 'closing_capital' => 4],
            ['cv_name' => 'CV. MANDIRI RATU KARUNIA', 'owner_name' => 'LIEM IE FEI', 'ownership_percentage' => 0.20, 'opening_capital' => 120000001, 'income_share' => 160000000, 'capital_return' => 120000000, 'prive' => 40000000, 'closing_capital' => 1],

            ['cv_name' => 'CV. TEGUH MAJU KHARISMA', 'owner_name' => 'WIWIEN INDARTO', 'ownership_percentage' => 0.40, 'opening_capital' => 120000004, 'income_share' => 608000000, 'capital_return' => 120000000, 'prive' => 488000000, 'closing_capital' => 4],
            ['cv_name' => 'CV. TEGUH MAJU KHARISMA', 'owner_name' => 'ENDANG HARTANTI', 'ownership_percentage' => 0.40, 'opening_capital' => 120000004, 'income_share' => 608000000, 'capital_return' => 120000000, 'prive' => 488000000, 'closing_capital' => 4],
            ['cv_name' => 'CV. TEGUH MAJU KHARISMA', 'owner_name' => 'LIEM IE FEI', 'ownership_percentage' => 0.20, 'opening_capital' => 60000002, 'income_share' => 304000000, 'capital_return' => 60000000, 'prive' => 244000000, 'closing_capital' => 2],

            ['cv_name' => 'CV. MEGA RUKUN KASIH', 'owner_name' => 'ENDANG HARTANTI', 'ownership_percentage' => 0.80, 'opening_capital' => 8, 'income_share' => 240000000, 'capital_return' => 0, 'prive' => 240000000, 'closing_capital' => 8],
            ['cv_name' => 'CV. MEGA RUKUN KASIH', 'owner_name' => 'ANTONI DAVID', 'ownership_percentage' => 0.10, 'opening_capital' => 1, 'income_share' => 30000000, 'capital_return' => 0, 'prive' => 30000000, 'closing_capital' => 1],
            ['cv_name' => 'CV. MEGA RUKUN KASIH', 'owner_name' => 'LIEM IE FEI', 'ownership_percentage' => 0.10, 'opening_capital' => 1, 'income_share' => 30000000, 'capital_return' => 0, 'prive' => 30000000, 'closing_capital' => 1],

            ['cv_name' => 'CV. MITRA RUKUN KHARISMA', 'owner_name' => 'ENDANG HARTANTI', 'ownership_percentage' => 0.60, 'opening_capital' => 390000003, 'income_share' => 558000000, 'capital_return' => 390000000, 'prive' => 168000000, 'closing_capital' => 3],
            ['cv_name' => 'CV. MITRA RUKUN KHARISMA', 'owner_name' => 'WIWIEN INDARTO', 'ownership_percentage' => 0.20, 'opening_capital' => 130000001, 'income_share' => 186000000, 'capital_return' => 130000000, 'prive' => 56000000, 'closing_capital' => 1],
            ['cv_name' => 'CV. MITRA RUKUN KHARISMA', 'owner_name' => 'LIEM IE FEI', 'ownership_percentage' => 0.20, 'opening_capital' => 130000001, 'income_share' => 186000000, 'capital_return' => 130000000, 'prive' => 56000000, 'closing_capital' => 1],

            ['cv_name' => 'CV. KHARISMA ABADI INDAH', 'owner_name' => 'WIWIEN INDARTO', 'ownership_percentage' => 0.80, 'opening_capital' => 160000008, 'income_share' => 480000000, 'capital_return' => 160000000, 'prive' => 320000000, 'closing_capital' => 8],
            ['cv_name' => 'CV. KHARISMA ABADI INDAH', 'owner_name' => 'ANTONI DAVID', 'ownership_percentage' => 0.10, 'opening_capital' => 20000001, 'income_share' => 60000000, 'capital_return' => 20000000, 'prive' => 40000000, 'closing_capital' => 1],
            ['cv_name' => 'CV. KHARISMA ABADI INDAH', 'owner_name' => 'LIEM IE FEI', 'ownership_percentage' => 0.10, 'opening_capital' => 20000001, 'income_share' => 60000000, 'capital_return' => 20000000, 'prive' => 40000000, 'closing_capital' => 1],

            ['cv_name' => 'CV. KINI ABADI LANCAR', 'owner_name' => 'ENDANG HARTANTI', 'ownership_percentage' => 0.60, 'opening_capital' => 390000006, 'income_share' => 720000000, 'capital_return' => 390000000, 'prive' => 330000000, 'closing_capital' => 6],
            ['cv_name' => 'CV. KINI ABADI LANCAR', 'owner_name' => 'WIWIEN INDARTO', 'ownership_percentage' => 0.20, 'opening_capital' => 130000002, 'income_share' => 240000000, 'capital_return' => 130000000, 'prive' => 110000000, 'closing_capital' => 2],
            ['cv_name' => 'CV. KINI ABADI LANCAR', 'owner_name' => 'ANTONI DAVID', 'ownership_percentage' => 0.20, 'opening_capital' => 130000002, 'income_share' => 240000000, 'capital_return' => 130000000, 'prive' => 110000000, 'closing_capital' => 2],

            ['cv_name' => 'CV. FUNDA ABADI KASIH', 'owner_name' => 'ENDANG HARTANTI', 'ownership_percentage' => 0.80, 'opening_capital' => 680000000, 'income_share' => 960000000, 'capital_return' => 680000000, 'prive' => 280000008, 'closing_capital' => 8],
            ['cv_name' => 'CV. FUNDA ABADI KASIH', 'owner_name' => 'ANTONI DAVID', 'ownership_percentage' => 0.10, 'opening_capital' => 85000000, 'income_share' => 120000000, 'capital_return' => 85000000, 'prive' => 35000001, 'closing_capital' => 1],
            ['cv_name' => 'CV. FUNDA ABADI KASIH', 'owner_name' => 'LIEM IE FEI', 'ownership_percentage' => 0.10, 'opening_capital' => 85000000, 'income_share' => 120000000, 'capital_return' => 85000000, 'prive' => 35000001, 'closing_capital' => 1],
        ];

        foreach ($cvData2025 as $cv) {
            PersonalCvCapital::create(array_merge($cv, ['year' => 2025]));
        }

        // CV Data 2024
        $cvData2024 = [
            ['cv_name' => 'CV. TRANS MEGA KASIH', 'owner_name' => 'WIWIEN INDARTO', 'ownership_percentage' => 0.80, 'opening_capital' => 4, 'income_share' => 160000000, 'capital_addition' => 0, 'capital_return' => 0, 'prive' => 160000000, 'closing_capital' => 4],
            ['cv_name' => 'CV. TRANS MEGA KASIH', 'owner_name' => 'ANTONI DAVID', 'ownership_percentage' => 0.20, 'opening_capital' => 1, 'income_share' => 40000000, 'capital_addition' => 0, 'capital_return' => 0, 'prive' => 40000000, 'closing_capital' => 1],

            ['cv_name' => 'CV. TIRTA MEGAH KARUNIA', 'owner_name' => 'WIWIEN INDARTO', 'ownership_percentage' => 0.80, 'opening_capital' => 2080000004, 'income_share' => 2200000000, 'capital_addition' => 0, 'capital_return' => 2080000000, 'prive' => 120000000, 'closing_capital' => 4],
            ['cv_name' => 'CV. TIRTA MEGAH KARUNIA', 'owner_name' => 'ANTONI DAVID', 'ownership_percentage' => 0.20, 'opening_capital' => 520000001, 'income_share' => 550000000, 'capital_addition' => 0, 'capital_return' => 520000000, 'prive' => 30000000, 'closing_capital' => 1],

            ['cv_name' => 'CV. MANDIRI RATU KARUNIA', 'owner_name' => 'ENDANG HARTANTI', 'ownership_percentage' => 0.80, 'opening_capital' => 4, 'capital_addition' => 480000000, 'income_share' => 0, 'capital_return' => 0, 'prive' => 0, 'closing_capital' => 480000004],
            ['cv_name' => 'CV. MANDIRI RATU KARUNIA', 'owner_name' => 'LIEM IE FEI', 'ownership_percentage' => 0.20, 'opening_capital' => 1, 'capital_addition' => 120000000, 'income_share' => 0, 'capital_return' => 0, 'prive' => 0, 'closing_capital' => 120000001],

            ['cv_name' => 'CV. MITRA RUKUN KHARISMA', 'owner_name' => 'ENDANG HARTANTI', 'ownership_percentage' => 0.60, 'opening_capital' => 3, 'capital_addition' => 390000000, 'income_share' => 0, 'capital_return' => 0, 'prive' => 0, 'closing_capital' => 390000003],
            ['cv_name' => 'CV. MITRA RUKUN KHARISMA', 'owner_name' => 'WIWIEN INDARTO', 'ownership_percentage' => 0.20, 'opening_capital' => 1, 'capital_addition' => 130000000, 'income_share' => 0, 'capital_return' => 0, 'prive' => 0, 'closing_capital' => 130000001],
            ['cv_name' => 'CV. MITRA RUKUN KHARISMA', 'owner_name' => 'LIEM IE FEI', 'ownership_percentage' => 0.20, 'opening_capital' => 1, 'capital_addition' => 130000000, 'income_share' => 0, 'capital_return' => 0, 'prive' => 0, 'closing_capital' => 130000001],

            ['cv_name' => 'CV. KHARISMA ABADI INDAH', 'owner_name' => 'WIWIEN INDARTO', 'ownership_percentage' => 0.80, 'opening_capital' => 8, 'capital_addition' => 160000000, 'income_share' => 0, 'capital_return' => 0, 'prive' => 0, 'closing_capital' => 160000008],
            ['cv_name' => 'CV. KHARISMA ABADI INDAH', 'owner_name' => 'ANTONI DAVID', 'ownership_percentage' => 0.10, 'opening_capital' => 1, 'capital_addition' => 20000000, 'income_share' => 0, 'capital_return' => 0, 'prive' => 0, 'closing_capital' => 20000001],
            ['cv_name' => 'CV. KHARISMA ABADI INDAH', 'owner_name' => 'LIEM IE FEI', 'ownership_percentage' => 0.10, 'opening_capital' => 1, 'capital_addition' => 20000000, 'income_share' => 0, 'capital_return' => 0, 'prive' => 0, 'closing_capital' => 20000001],

            ['cv_name' => 'CV. KINI ABADI LANCAR', 'owner_name' => 'ENDANG HARTANTI', 'ownership_percentage' => 0.60, 'opening_capital' => 6, 'capital_addition' => 660000000, 'income_share' => 270000000, 'capital_return' => 270000000, 'prive' => 0, 'closing_capital' => 390000006],
            ['cv_name' => 'CV. KINI ABADI LANCAR', 'owner_name' => 'WIWIEN INDARTO', 'ownership_percentage' => 0.20, 'opening_capital' => 2, 'capital_addition' => 220000000, 'income_share' => 90000000, 'capital_return' => 90000000, 'prive' => 0, 'closing_capital' => 130000002],
            ['cv_name' => 'CV. KINI ABADI LANCAR', 'owner_name' => 'ANTONI DAVID', 'ownership_percentage' => 0.20, 'opening_capital' => 2, 'capital_addition' => 220000000, 'income_share' => 90000000, 'capital_return' => 90000000, 'prive' => 0, 'closing_capital' => 130000002],

            ['cv_name' => 'CV. FUNDA ABADI KASIH', 'owner_name' => 'ENDANG HARTANTI', 'ownership_percentage' => 0.80, 'opening_capital' => 0, 'capital_addition' => 680000000, 'income_share' => 0, 'capital_return' => 0, 'prive' => 0, 'closing_capital' => 680000000],
            ['cv_name' => 'CV. FUNDA ABADI KASIH', 'owner_name' => 'ANTONI DAVID', 'ownership_percentage' => 0.10, 'opening_capital' => 0, 'capital_addition' => 85000000, 'income_share' => 0, 'capital_return' => 0, 'prive' => 0, 'closing_capital' => 85000000],
            ['cv_name' => 'CV. FUNDA ABADI KASIH', 'owner_name' => 'LIEM IE FEI', 'ownership_percentage' => 0.10, 'opening_capital' => 0, 'capital_addition' => 85000000, 'income_share' => 0, 'capital_return' => 0, 'prive' => 0, 'closing_capital' => 85000000],
        ];

        foreach ($cvData2024 as $cv) {
            PersonalCvCapital::create(array_merge($cv, ['year' => 2024]));
        }
    }
}
