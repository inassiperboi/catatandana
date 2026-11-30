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
        // 1. User Permissions (Dynamic RBAC)
        Schema::create('user_permissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->boolean('can_access_pribadi')->default(true);
            $table->string('pribadi_profile_ids', 1000)->default('*');
            $table->boolean('can_access_perusahaan')->default(true);
            $table->string('company_ids', 1000)->default('*');
            $table->boolean('can_access_pt_perbulan')->default(true);
            $table->string('pt_perbulan_company_ids', 1000)->default('*');
            $table->boolean('can_manage_master')->default(false);
            $table->boolean('can_edit_transactions')->default(true);
            $table->boolean('can_delete_transactions')->default(false);
            $table->timestamps();
        });

        // 2. Personal Profiles (Pribadi)
        Schema::create('personal_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('nik')->nullable();
            $table->string('phone')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 3. Companies (Induk Holding & Anak Perusahaan)
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->nullable();
            $table->foreignId('parent_id')->nullable()->constrained('companies')->onDelete('set null');
            $table->string('npwp')->nullable();
            $table->text('address')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 4. Bank Accounts (Multi-nasional, Multi-currency)
        Schema::create('bank_accounts', function (Blueprint $table) {
            $table->id();
            $table->string('entity_type'); // 'pribadi' or 'perusahaan'
            $table->foreignId('profile_id')->nullable()->constrained('personal_profiles')->onDelete('cascade');
            $table->foreignId('company_id')->nullable()->constrained('companies')->onDelete('cascade');
            $table->string('bank_name');
            $table->string('account_number');
            $table->string('account_name');
            $table->string('account_category')->default('tabungan'); // 'tabungan', 'deposito', 'kartu_kredit', 'investasi'
            $table->string('currency', 5)->default('IDR');
            $table->decimal('initial_balance', 18, 2)->default(0.00);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 5. Master Currencies
        Schema::create('currencies', function (Blueprint $table) {
            $table->string('code', 5)->primary();
            $table->string('name');
            $table->string('symbol', 10);
            $table->decimal('default_rate', 18, 2)->default(1.00);
            $table->timestamps();
        });

        // 6. Master Parties ("Dari Siapa" & "Untuk Siapa")
        Schema::create('parties', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('role_type')->default('both'); // 'pemberi', 'penerima', 'both'
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 7. Master Categories
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('type')->default('all'); // 'pemasukan', 'pengeluaran', 'all'
            $table->string('color')->default('#3b82f6');
            $table->timestamps();
        });

        // 8. Transactions (Rekening Koran)
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('entity_type'); // 'pribadi' or 'perusahaan'
            $table->foreignId('profile_id')->nullable()->constrained('personal_profiles')->onDelete('cascade');
            $table->foreignId('company_id')->nullable()->constrained('companies')->onDelete('cascade');
            $table->foreignId('bank_account_id')->constrained('bank_accounts')->onDelete('cascade');
            $table->string('date_type')->default('single'); // 'single' or 'range'
            $table->date('trans_date');
            $table->date('trans_date_end')->nullable();
            $table->string('date_display')->nullable(); // e.g. "1-3 Nov 2026"
            $table->string('description');
            $table->string('currency', 5)->default('IDR');
            $table->decimal('nominal', 18, 2);
            $table->decimal('exchange_rate', 18, 4)->default(1.0000); // "kotak kurs diisi kita sendiri"
            $table->decimal('total_idr', 18, 2); // nominal * exchange_rate
            $table->string('mutation_type'); // 'debet' or 'kredit'
            $table->string('from_party_name')->nullable(); // "Dari Siapa"
            $table->string('to_party_name')->nullable(); // "Untuk Siapa" (misal: "Inas", "Nisa")
            $table->string('category_name')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });

        // 9. Monthly Documents (PT Perbulan)
        Schema::create('monthly_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->nullable()->constrained('companies')->onDelete('cascade');
            $table->foreignId('profile_id')->nullable()->constrained('personal_profiles')->onDelete('cascade');
            $table->string('entity_type')->default('perusahaan');
            $table->integer('year');
            $table->integer('month');
            $table->string('title');
            $table->string('category');
            $table->string('original_filename');
            $table->string('stored_filename');
            $table->string('file_path');
            $table->bigInteger('file_size');
            $table->string('mime_type');
            $table->text('notes')->nullable();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('monthly_documents');
        Schema::dropIfExists('transactions');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('parties');
        Schema::dropIfExists('currencies');
        Schema::dropIfExists('bank_accounts');
        Schema::dropIfExists('companies');
        Schema::dropIfExists('personal_profiles');
        Schema::dropIfExists('user_permissions');
    }
};
