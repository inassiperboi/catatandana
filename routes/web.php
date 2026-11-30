<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MasterController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\MonthlyDocumentController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\PersonalAssetController;

// Main Web SPA View
Route::get('/', function () {
    return view('app');
});

// API Routes
Route::prefix('api')->group(function () {
    // Auth
    Route::post('/auth/login', [AuthController::class, 'login']);
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    // User Management (Superadmin)
    Route::get('/users', [UserController::class, 'index']);
    Route::post('/users', [UserController::class, 'store']);
    Route::put('/users/{id}', [UserController::class, 'update']);
    Route::put('/users/{id}/permissions', [UserController::class, 'updatePermissions']);
    Route::put('/users/{id}/password', [UserController::class, 'resetPassword']);
    Route::delete('/users/{id}', [UserController::class, 'destroy']);

    // Master Data
    Route::get('/master/all', [MasterController::class, 'all']);
    Route::post('/master/banks', [MasterController::class, 'storeBank']);
    Route::put('/master/banks/{id}', [MasterController::class, 'updateBank']);
    Route::delete('/master/banks/{id}', [MasterController::class, 'destroyBank']);
    Route::post('/master/parties', [MasterController::class, 'storeParty']);
    Route::post('/master/categories', [MasterController::class, 'storeCategory']);
    Route::put('/master/categories/{id}', [MasterController::class, 'updateCategory']);
    Route::delete('/master/categories/{id}', [MasterController::class, 'destroyCategory']);
    Route::post('/master/currencies', [MasterController::class, 'storeCurrency']);
    Route::put('/master/currencies/{code}', [MasterController::class, 'updateCurrency']);
    Route::delete('/master/currencies/{code}', [MasterController::class, 'destroyCurrency']);
    Route::post('/master/companies', [MasterController::class, 'storeCompany']);
    Route::put('/master/companies/{id}', [MasterController::class, 'updateCompany']);
    Route::delete('/master/companies/{id}', [MasterController::class, 'destroyCompany']);
    Route::post('/master/profiles', [MasterController::class, 'storeProfile']);

    // Transactions
    Route::get('/transactions', [TransactionController::class, 'index']);
    Route::post('/transactions', [TransactionController::class, 'store']);
    Route::put('/transactions/{id}', [TransactionController::class, 'update']);
    Route::delete('/transactions/{id}', [TransactionController::class, 'destroy']);

    // Reports & Neraca
    Route::get('/reports/rekening-koran', [ReportController::class, 'rekeningKoran']);
    Route::get('/reports/neraca', [ReportController::class, 'neraca']);
    Route::get('/reports/rekap-pihak', [ReportController::class, 'rekapPihak']);

    // PT Perbulan Documents
    Route::get('/documents', [MonthlyDocumentController::class, 'index']);
    Route::post('/documents/upload', [MonthlyDocumentController::class, 'upload']);
    Route::get('/documents/{id}/download', [MonthlyDocumentController::class, 'download']);
    Route::get('/documents/{id}/view', [MonthlyDocumentController::class, 'view']);
    Route::delete('/documents/{id}', [MonthlyDocumentController::class, 'destroy']);

    // Loans & Installments (ATS & ELI Models, Rekap Piutang)
    Route::get('/loans', [LoanController::class, 'index']);
    Route::post('/loans', [LoanController::class, 'store']);
    Route::get('/loans/{id}', [LoanController::class, 'show']);
    Route::post('/loans/{id}/eli-payment', [LoanController::class, 'addEliPayment']);
    Route::put('/loan-installments/{id}', [LoanController::class, 'updateInstallment']);
    Route::get('/rekap-piutang', [LoanController::class, 'rekapPiutang']);

    // Shareholders (Struktur Kepemilikan Saham & Modal)
    Route::get('/shareholders', [LoanController::class, 'shareholders']);
    Route::post('/shareholders', [LoanController::class, 'storeShareholder']);
    Route::put('/shareholders/{id}', [LoanController::class, 'updateShareholder']);
    Route::delete('/shareholders/{id}', [LoanController::class, 'destroyShareholder']);

    // Monthly Bank Balances Matrix (Jan - Des per rekening & mata uang)
    Route::get('/matrix/monthly-bank', [LoanController::class, 'monthlyBankMatrix']);

    // Personal Assets (Harta Properti, Kendaraan & Modal/Prive CV)
    Route::get('/personal/properties', [PersonalAssetController::class, 'properties']);
    Route::post('/personal/properties', [PersonalAssetController::class, 'storeProperty']);
    Route::put('/personal/properties/{id}', [PersonalAssetController::class, 'updateProperty']);
    Route::delete('/personal/properties/{id}', [PersonalAssetController::class, 'deleteProperty']);

    Route::get('/personal/vehicles', [PersonalAssetController::class, 'vehicles']);
    Route::post('/personal/vehicles', [PersonalAssetController::class, 'storeVehicle']);
    Route::put('/personal/vehicles/{id}', [PersonalAssetController::class, 'updateVehicle']);
    Route::delete('/personal/vehicles/{id}', [PersonalAssetController::class, 'deleteVehicle']);

    Route::get('/personal/cv-capitals', [PersonalAssetController::class, 'cvCapitals']);
    Route::post('/personal/cv-capitals', [PersonalAssetController::class, 'storeCvCapital']);
});
