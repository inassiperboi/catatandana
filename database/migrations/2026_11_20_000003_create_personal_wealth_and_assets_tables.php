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
        // 1. Personal Properties (Tanah & Bangunan / Rumah / Ruko / NOP PBB)
        Schema::create('personal_properties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profile_id')->nullable()->constrained('personal_profiles')->onDelete('cascade');
            $table->string('owner_name'); // e.g. "Wiwien Indarto", "Endang Hartanti"
            $table->string('property_name'); // e.g. "RUMAH GRAHA FAMILI SS-23, SBY"
            $table->string('nop')->nullable(); // Nomor Objek Pajak PBB (e.g. "357802100200308490")
            $table->decimal('njopkp', 18, 2)->default(0); // Nilai NJOP
            $table->decimal('land_area', 10, 2)->default(0); // Luas Tanah (m2)
            $table->decimal('building_area', 10, 2)->default(0); // Luas Bangunan (m2)
            $table->integer('acquisition_year')->nullable();
            $table->decimal('acquisition_cost', 18, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 2. Personal Vehicles (Kendaraan Pribadi / Mobil / Motor)
        Schema::create('personal_vehicles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profile_id')->nullable()->constrained('personal_profiles')->onDelete('cascade');
            $table->string('user_name'); // Pengguna (e.g. "Endang Hartanti", "Wiwien Indarto")
            $table->string('owner_name'); // Atas Nama STNK/BPKB
            $table->string('nik')->nullable();
            $table->string('plate_number'); // No. Polisi (e.g. "L33NZO", "H1624WF")
            $table->string('engine_number')->nullable(); // No. Mesin
            $table->date('valid_until')->nullable(); // Masa Berlaku
            $table->string('valid_until_text')->nullable(); // e.g. "01 Oktober 2029"
            $table->integer('acquisition_year')->nullable();
            $table->decimal('acquisition_cost', 18, 2)->default(0);
            $table->decimal('pkb_amount', 18, 2)->default(0); // Pajak Kendaraan Bermotor
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 3. Personal CV Capitals & Prive (Perubahan Modal, Bagi Hasil, & Prive Pribadi di CV)
        Schema::create('personal_cv_capitals', function (Blueprint $table) {
            $table->id();
            $table->integer('year'); // e.g. 2024, 2025
            $table->string('cv_name'); // e.g. "CV. TRANS MEGA KASIH"
            $table->string('owner_name'); // e.g. "WIWIEN INDARTO", "ENDANG HARTANTI"
            $table->decimal('ownership_percentage', 8, 4)->default(0);
            $table->decimal('opening_capital', 18, 2)->default(0); // Saldo Awal Modal
            $table->decimal('capital_addition', 18, 2)->default(0); // Penambahan Modal
            $table->decimal('income_share', 18, 2)->default(0); // Pendapatan Bagi Hasil
            $table->decimal('capital_return', 18, 2)->default(0); // Pengembalian Modal
            $table->decimal('prive', 18, 2)->default(0); // Prive (Penarikan Pribadi)
            $table->decimal('closing_capital', 18, 2)->default(0); // Saldo Akhir Modal
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personal_cv_capitals');
        Schema::dropIfExists('personal_vehicles');
        Schema::dropIfExists('personal_properties');
    }
};
