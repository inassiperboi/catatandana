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
        Schema::table('user_permissions', function (Blueprint $table) {
            if (!Schema::hasColumn('user_permissions', 'can_access_loans')) {
                $table->boolean('can_access_loans')->default(true)->after('pt_perbulan_company_ids');
            }
            if (!Schema::hasColumn('user_permissions', 'can_access_saham')) {
                $table->boolean('can_access_saham')->default(true)->after('can_access_loans');
            }
            if (!Schema::hasColumn('user_permissions', 'can_manage_users')) {
                $table->boolean('can_manage_users')->default(false)->after('can_manage_master');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_permissions', function (Blueprint $table) {
            if (Schema::hasColumn('user_permissions', 'can_access_loans')) {
                $table->dropColumn('can_access_loans');
            }
            if (Schema::hasColumn('user_permissions', 'can_access_saham')) {
                $table->dropColumn('can_access_saham');
            }
            if (Schema::hasColumn('user_permissions', 'can_manage_users')) {
                $table->dropColumn('can_manage_users');
            }
        });
    }
};
