<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CatatanDana</title>
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Chart.js CDN -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <!-- Custom CSS -->
  <link rel="stylesheet" href="/css/style.css?v={{ time() }}">
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            bankNavy: '#0f172a',
            bankBlue: '#1e40af',
            bankGold: '#b45309',
            bankEmerald: '#047857'
          }
        }
      }
    }
  </script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex flex-col">

  <!-- ==================== TOAST NOTIFICATION CONTAINER ==================== -->
  <div id="toast-container"></div>

  <!-- ==================== LOGIN VIEW ==================== -->
  <div id="view-login" class="flex-1 flex flex-col items-center justify-center p-4 bg-gradient-to-br from-slate-900 via-blue-950 to-slate-900 min-h-screen">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl p-8 border border-slate-100">
      <div class="text-center mb-8">
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">CatatanDana</h1>
        <p class="text-xs text-slate-500 mt-1">Sistem Manajemen Rekening & Keuangan</p>
      </div>

      <form id="form-login" class="space-y-4">
        <div>
          <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Username</label>
          <input type="text" id="login-username" class="form-control" placeholder="Masukkan username" required autocomplete="username">
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Password</label>
          <input type="password" id="login-password" class="form-control" placeholder="Masukkan password" required autocomplete="current-password">
        </div>
        <button type="submit" id="btn-login-submit" class="w-full btn btn-primary py-2.5 rounded-lg font-medium shadow-md shadow-blue-600/20 text-sm">
          Masuk ke Aplikasi
        </button>
      </form>
    </div>

    <!-- Watermark / Footer Login -->
    <div class="mt-6 text-center text-xs text-slate-400 font-medium tracking-wide">
      Made by IT Support 2026
    </div>
  </div>

  <!-- ==================== MAIN APPLICATION CONTAINER ==================== -->
  <div id="app-container" class="hidden flex-1 flex flex-col min-h-screen">
    
    <!-- TOP NAVBAR -->
    <header class="bg-slate-900 text-white shadow-md border-b border-slate-800 sticky top-0 z-40">
      <div class="max-w-[1720px] w-full mx-auto px-3 sm:px-5 lg:px-6">
        <div class="flex items-center justify-between h-16">
          
          <!-- Brand (Tanpa Logo Koin) -->
          <div class="flex items-center space-x-2">
            <span class="font-extrabold text-xl tracking-tight text-white block">CatatanDana</span>
          </div>

          <!-- User Info & Logout -->
          <div class="flex items-center space-x-4">
            <div class="hidden sm:flex flex-col text-right">
              <span id="nav-user-name" class="text-sm font-semibold text-slate-200">Administrator</span>
              <span id="nav-user-role-badge" class="text-[11px] text-blue-400 font-medium">Superadmin</span>
            </div>
            <button onclick="handleLogout()" class="btn btn-secondary btn-sm bg-slate-800 text-slate-300 border-slate-700 hover:bg-slate-700 hover:text-white">
              <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
              </svg>
              Keluar
            </button>
          </div>

        </div>

        <!-- MAIN NAVIGATION TABS (3 Pilihan Utama + Master + Kelola User) -->
        <nav class="flex flex-nowrap overflow-x-auto scrollbar-none space-x-1 sm:space-x-2 border-t border-slate-800/80 pt-1.5 pb-2 text-xs sm:text-sm font-medium -mx-3 px-3 sm:mx-0 sm:px-0">
          <button id="nav-btn-pribadi" onclick="switchMainTab('pribadi')" class="main-nav-tab px-3 py-1.5 sm:px-3.5 sm:py-2 rounded-lg text-slate-300 hover:text-white hover:bg-slate-800 flex items-center space-x-1.5 sm:space-x-2 transition flex-shrink-0 whitespace-nowrap">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
            <span>Pribadi</span>
          </button>

          <button id="nav-btn-perusahaan" onclick="switchMainTab('perusahaan')" class="main-nav-tab px-3 py-1.5 sm:px-3.5 sm:py-2 rounded-lg text-slate-300 hover:text-white hover:bg-slate-800 flex items-center space-x-1.5 sm:space-x-2 transition flex-shrink-0 whitespace-nowrap">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
            </svg>
            <span>Perusahaan</span>
          </button>

          <button id="nav-btn-pt-perbulan" onclick="switchMainTab('pt-perbulan')" class="main-nav-tab px-3 py-1.5 sm:px-3.5 sm:py-2 rounded-lg text-slate-300 hover:text-white hover:bg-slate-800 flex items-center space-x-1.5 sm:space-x-2 transition flex-shrink-0 whitespace-nowrap">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            <span>PT Perbulan</span>
          </button>

          <button id="nav-btn-loans" onclick="switchMainTab('loans')" class="main-nav-tab px-3 py-1.5 sm:px-3.5 sm:py-2 rounded-lg text-slate-300 hover:text-white hover:bg-slate-800 flex items-center space-x-1.5 sm:space-x-2 transition flex-shrink-0 whitespace-nowrap">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>Cicilan & Piutang</span>
          </button>

          <button id="nav-btn-saham" onclick="switchMainTab('saham')" class="main-nav-tab px-3 py-1.5 sm:px-3.5 sm:py-2 rounded-lg text-slate-300 hover:text-white hover:bg-slate-800 flex items-center space-x-1.5 sm:space-x-2 transition flex-shrink-0 whitespace-nowrap">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
            </svg>
            <span>Saham & Modal</span>
          </button>

          <button id="nav-btn-master" onclick="switchMainTab('master')" class="main-nav-tab px-3 py-1.5 sm:px-3.5 sm:py-2 rounded-lg text-slate-300 hover:text-white hover:bg-slate-800 flex items-center space-x-1.5 sm:space-x-2 transition flex-shrink-0 whitespace-nowrap">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <span>Data Master</span>
          </button>

          <button id="nav-btn-users" onclick="switchMainTab('users')" class="main-nav-tab px-3 py-1.5 sm:px-3.5 sm:py-2 rounded-lg text-amber-400 hover:text-amber-300 hover:bg-slate-800 flex items-center space-x-1.5 sm:space-x-2 transition flex-shrink-0 whitespace-nowrap">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
            <span>Kelola Pengguna</span>
          </button>
        </nav>
      </div>
    </header>

    <!-- CONTENT BODY -->
    <main class="flex-1 max-w-[1720px] w-full mx-auto p-3 sm:p-4 lg:p-6 space-y-4">

      <!-- ==================== 1. MODUL PRIBADI ==================== -->
      <section id="section-pribadi" class="space-y-5">
        
        <!-- Header & Profile Selector -->
        <div class="bg-white p-4 sm:p-5 rounded-xl border border-slate-200/80 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
          <div class="flex items-center space-x-3">
            <div class="p-2.5 sm:p-3 bg-blue-50 text-blue-700 rounded-xl flex-shrink-0">
              <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
              </svg>
            </div>
            <div>
              <h2 class="text-base sm:text-lg font-bold text-slate-900">Catatan Dana Pribadi</h2>
              <p class="text-xs text-slate-500">Rekening koran multi-bank valas & neraca aset pribadi</p>
            </div>
          </div>

          <!-- Controls: Select Profile & Select Bank -->
          <div class="flex flex-col sm:flex-row flex-wrap items-stretch sm:items-end gap-2.5 sm:gap-3 w-full md:w-auto">
            <div class="w-full sm:w-auto">
              <label class="block text-[11px] font-semibold text-slate-500 mb-1">Pilih Profil Pribadi:</label>
              <select id="pribadi-profile-select" onchange="onPribadiProfileChange()" class="form-control text-xs font-semibold py-1.5 w-full sm:w-auto sm:min-w-[190px]">
              </select>
            </div>

            <div class="w-full sm:w-auto">
              <label class="block text-[11px] font-semibold text-slate-500 mb-1">Filter Akun Bank:</label>
              <select id="pribadi-bank-select" onchange="loadPribadiData()" class="form-control text-xs py-1.5 w-full sm:w-auto sm:min-w-[220px]">
              </select>
            </div>

            <div class="w-full sm:w-auto">
              <button onclick="openModalTransaction('pribadi')" class="btn btn-primary text-xs shadow-xs w-full sm:w-auto justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                + Catat Transaksi Baru
              </button>
            </div>
          </div>
        </div>

        <!-- Sub Tabs for Pribadi: Rekening Koran | Neraca | Harta Properti | Kendaraan | Modal CV | Rekapitulasi Pihak -->
        <div class="flex border-b border-slate-200 space-x-2 sm:space-x-6 text-xs sm:text-sm font-semibold overflow-x-auto scrollbar-none pb-px -mx-3.5 px-3.5 sm:mx-0 sm:px-0 flex-nowrap">
          <button id="pribadi-subtab-rekening" onclick="switchPribadiSubTab('rekening')" class="pb-2.5 sm:pb-3 border-b-2 border-blue-600 text-blue-600 flex items-center space-x-1.5 flex-shrink-0 whitespace-nowrap">
            <span>Rekening Koran</span>
          </button>
          <button id="pribadi-subtab-neraca" onclick="switchPribadiSubTab('neraca')" class="pb-2.5 sm:pb-3 border-b-2 border-transparent text-slate-500 hover:text-slate-800 flex items-center space-x-1.5 flex-shrink-0 whitespace-nowrap">
            <span>Neraca & Portofolio</span>
          </button>
          <button id="pribadi-subtab-property" onclick="switchPribadiSubTab('property')" class="pb-2.5 sm:pb-3 border-b-2 border-transparent text-slate-500 hover:text-slate-800 flex items-center space-x-1.5 flex-shrink-0 whitespace-nowrap">
            <span>Harta Properti</span>
          </button>
          <button id="pribadi-subtab-vehicle" onclick="switchPribadiSubTab('vehicle')" class="pb-2.5 sm:pb-3 border-b-2 border-transparent text-slate-500 hover:text-slate-800 flex items-center space-x-1.5 flex-shrink-0 whitespace-nowrap">
            <span>Kendaraan Pribadi</span>
          </button>
          <button id="pribadi-subtab-cv" onclick="switchPribadiSubTab('cv')" class="pb-2.5 sm:pb-3 border-b-2 border-transparent text-slate-500 hover:text-slate-800 flex items-center space-x-1.5 flex-shrink-0 whitespace-nowrap">
            <span>Modal & Prive CV</span>
          </button>
          <button id="pribadi-subtab-rekap" onclick="switchPribadiSubTab('rekap')" class="pb-2.5 sm:pb-3 border-b-2 border-transparent text-slate-500 hover:text-slate-800 flex items-center space-x-1.5 flex-shrink-0 whitespace-nowrap">
            <span>Rekap Pihak</span>
          </button>
        </div>

        <!-- SUB VIEW 1: REKENING KORAN PRIBADI -->
        <div id="pribadi-view-rekening" class="space-y-4">
          <!-- BANK SELECTOR TABS / PILLS: TAMPILAN ALL & SENDIRI-SENDIRI TIAP BANK -->
          <div class="bg-white p-3 sm:p-3.5 rounded-xl border border-slate-200/80 shadow-xs space-y-2">
            <div class="flex items-center justify-between text-xs font-semibold text-slate-500">
              <span class="flex items-center space-x-1.5">
                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
                <span>Pilihan Tampilan Rekening Koran:</span>
              </span>
              <span id="pribadi-bank-active-label" class="text-blue-700 font-bold">Semua Bank (Gabungan / ALL)</span>
            </div>
            <!-- Dynamic Buttons: [Semua Bank (ALL)] [OCBC - IDR] [OCBC - USD] [Mayapada - IDR] ... -->
            <div id="pribadi-bank-tabs" class="flex items-center space-x-1.5 overflow-x-auto scrollbar-none py-1">
            </div>
          </div>

          <!-- Single Bank Info Banner (Tampil saat memilih 1 bank tertentu) -->
          <div id="pribadi-bank-detail-banner" class="hidden bg-slate-50 border border-slate-200 rounded-xl p-3.5 text-xs flex flex-wrap items-center justify-between gap-3">
            <div>
              <span id="pribadi-detail-bank-name" class="font-bold text-slate-900 text-sm block"></span>
              <span id="pribadi-detail-bank-info" class="text-slate-500 mt-0.5 block"></span>
            </div>
            <div class="flex items-center space-x-2">
              <span class="text-slate-500 text-[11px]">Mata Uang Rekening:</span>
              <span id="pribadi-detail-bank-currency" class="badge badge-blue font-bold text-xs py-1 px-2.5"></span>
            </div>
          </div>
          <!-- Statement Summary Cards (Matching OCBC & Mayapada!) -->
          <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-2.5 sm:gap-3">
            <div class="stat-card border-l-4 border-l-slate-400">
              <span class="stat-label">Saldo Awal</span>
              <span id="pribadi-sum-saldo-awal" class="stat-value text-slate-700">Rp 0</span>
              <span class="text-[10px] text-slate-400 mt-1">Buka Buku / Periode Awal</span>
            </div>
            <div class="stat-card border-l-4 border-l-red-500">
              <span class="stat-label">Total Debet (Keluar)</span>
              <span id="pribadi-sum-debet" class="stat-value text-red-600">Rp 0</span>
              <span class="text-[10px] text-slate-400 mt-1">Pengeluaran & Transfer Keluar</span>
            </div>
            <div class="stat-card border-l-4 border-l-emerald-500">
              <span class="stat-label">Total Kredit (Masuk)</span>
              <span id="pribadi-sum-kredit" class="stat-value text-emerald-600">Rp 0</span>
              <span class="text-[10px] text-slate-400 mt-1">Pemasukan & Setoran</span>
            </div>
            <div class="stat-card border-l-4 border-l-blue-600 bg-blue-50/30">
              <span class="stat-label">Saldo Akhir</span>
              <span id="pribadi-sum-saldo-akhir" class="stat-value text-blue-800">Rp 0</span>
              <span class="text-[10px] text-blue-500 mt-1">Posisi Saldo Berjalan</span>
            </div>
            <div class="stat-card border-l-4 border-l-purple-500 col-span-2 sm:col-span-1 lg:col-span-1">
              <span class="stat-label">Saldo Rata-Rata</span>
              <span id="pribadi-sum-saldo-avg" class="stat-value text-purple-700">Rp 0</span>
              <span class="text-[10px] text-slate-400 mt-1">Average Statement Balance</span>
            </div>
          </div>

          <!-- Filter & Action Bar -->
          <div class="bg-white p-3.5 sm:p-4 rounded-xl border border-slate-200/80 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2 w-full md:w-auto">
              <span class="text-xs font-semibold text-slate-500">Filter Tanggal:</span>
              <input type="date" id="pribadi-filter-start" class="form-control text-xs py-1 flex-1 sm:flex-none sm:w-36" onchange="loadPribadiRekeningKoran()">
              <span class="text-xs text-slate-400">s/d</span>
              <input type="date" id="pribadi-filter-end" class="form-control text-xs py-1 flex-1 sm:flex-none sm:w-36" onchange="loadPribadiRekeningKoran()">
              <button onclick="resetPribadiDateFilter()" class="btn btn-secondary btn-sm text-xs">Reset Tanggal</button>
            </div>

            <div class="flex items-center space-x-2 w-full md:w-auto">
              <input type="text" id="pribadi-search-input" oninput="filterPribadiTable()" placeholder="Cari keterangan / pihak..." class="form-control text-xs py-1.5 flex-1 md:w-56">
              <button onclick="exportTableToCSV('pribadi-table', 'Rekening_Koran_Pribadi.csv')" class="btn btn-secondary btn-sm text-xs whitespace-nowrap">
                Ekspor CSV
              </button>
            </div>
          </div>

          <!-- Rekening Koran Table -->
          <div class="statement-table-wrapper">
            <div class="overflow-x-auto">
              <table id="pribadi-table" class="statement-table">
                <thead>
                  <tr class="text-[10.5px]">
                    <th class="w-20">Tanggal</th>
                    <th>Bank</th>
                    <th>Keterangan</th>
                    <th>Dari Siapa</th>
                    <th>Untuk Siapa</th>
                    <th>Kategori</th>
                    <th class="text-right">Valas</th>
                    <th class="text-right">Kurs</th>
                    <th class="text-right text-red-600">Debet</th>
                    <th class="text-right text-emerald-600">Kredit</th>
                    <th class="text-right font-bold">Saldo Berjalan</th>
                    <th class="text-center w-20">Aksi</th>
                  </tr>
                </thead>
                <tbody id="pribadi-table-body">
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- SUB VIEW 2: NERACA & PORTOFOLIO PRIBADI -->
        <div id="pribadi-view-neraca" class="hidden space-y-6">
          <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-gradient-to-br from-blue-900 to-indigo-900 text-white p-6 rounded-2xl shadow-lg md:col-span-1 flex flex-col justify-between">
              <div>
                <span class="text-xs uppercase tracking-wider text-blue-200 font-semibold block">Kekayaan Bersih (Net Worth)</span>
                <h3 id="pribadi-neraca-networth" class="text-3xl font-extrabold mt-2 tracking-tight">Rp 0</h3>
                <p class="text-xs text-blue-200/80 mt-1">Total Aktiva Aset dikurangi Kewajiban / Hutang</p>
              </div>

              <div class="mt-8 space-y-3 pt-4 border-t border-blue-800/80">
                <div class="flex justify-between items-center text-sm">
                  <span class="text-blue-200">Total Aktiva (Aset):</span>
                  <span id="pribadi-neraca-total-aktiva" class="font-bold text-emerald-300">Rp 0</span>
                </div>
                <div class="flex justify-between items-center text-sm">
                  <span class="text-blue-200">Total Kewajiban (Hutang):</span>
                  <span id="pribadi-neraca-total-kewajiban" class="font-bold text-red-300">Rp 0</span>
                </div>
              </div>
            </div>

            <!-- Neraca Visualizations (Diagram Batang Cek Balance + Komposisi Aset) -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm md:col-span-2 flex flex-col justify-between space-y-4">
              <!-- Header with Toggle Buttons -->
              <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-slate-100">
                <div>
                  <h4 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                    <span>Visualisasi Keseimbangan Neraca</span>
                  </h4>
                  <p class="text-xs text-slate-500">Diagram batang untuk memvalidasi keseimbangan Aktiva (Debit) vs Pasiva (Kredit)</p>
                </div>
                <div class="inline-flex p-1 bg-slate-100 rounded-xl text-xs font-semibold self-start sm:self-auto">
                  <button type="button" id="pribadi-btn-chart-balance" onclick="switchPribadiChart('balance')" class="px-3 py-1.5 rounded-lg bg-white text-blue-600 shadow-xs transition-all font-semibold">
                    📊 Diagram Batang Neraca
                  </button>
                  <button type="button" id="pribadi-btn-chart-portfolio" onclick="switchPribadiChart('portfolio')" class="px-3 py-1.5 rounded-lg text-slate-600 hover:text-slate-900 transition-all font-normal">
                    🍩 Komposisi Aset
                  </button>
                </div>
              </div>

              <!-- VIEW 1: DIAGRAM BATANG KESEIMBANGAN NERACA (DEFAULT) -->
              <div id="pribadi-chart-balance-container" class="space-y-4">
                <!-- Status Box -->
                <div id="pribadi-balance-indicator-box" class="p-3.5 rounded-xl border bg-emerald-50 border-emerald-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                  <div class="flex items-center space-x-3">
                    <div id="pribadi-balance-icon" class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center flex-shrink-0 font-bold text-sm">
                      ✓
                    </div>
                    <div>
                      <div class="flex items-center gap-2">
                        <span id="pribadi-balance-title" class="text-xs sm:text-sm font-bold text-emerald-950">STATUS: BALANCE (SEIMBANG)</span>
                        <span id="pribadi-balance-badge" class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-emerald-200 text-emerald-800">100% SEIMBANG</span>
                      </div>
                      <p id="pribadi-balance-desc" class="text-[11px] text-emerald-800/80 mt-0.5">Sisi Aktiva (Aset) sama dengan Sisi Pasiva (Kewajiban + Ekuitas).</p>
                    </div>
                  </div>
                  <div class="flex items-center gap-2 text-xs">
                    <div class="px-3 py-1.5 rounded-lg bg-white/80 border border-emerald-200 text-right">
                      <span class="text-slate-400 block text-[9px] uppercase font-semibold">Selisih (Aktiva - Pasiva)</span>
                      <span id="pribadi-balance-diff" class="font-bold text-emerald-700 font-mono">Rp 0 (0.00%)</span>
                    </div>
                  </div>
                </div>

                <!-- Chart Canvas and Quick Breakdown -->
                <div class="grid grid-cols-1 md:grid-cols-12 gap-5 items-center">
                  <div class="md:col-span-7 h-60 relative flex items-center justify-center">
                    <canvas id="pribadi-neraca-bar-chart"></canvas>
                  </div>
                  <div class="md:col-span-5 space-y-2.5 text-xs">
                    <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200/80 space-y-1">
                      <div class="flex items-center justify-between">
                        <span class="flex items-center gap-1.5 font-bold text-slate-800">
                          <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                          Total Sisi Aktiva
                        </span>
                        <span id="pribadi-stat-aktiva" class="font-bold text-emerald-700 font-mono">Rp 0</span>
                      </div>
                      <span class="text-[10px] text-slate-500 block">Kas, Tabungan, Deposito, Investasi</span>
                    </div>

                    <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200/80 space-y-1">
                      <div class="flex items-center justify-between">
                        <span class="flex items-center gap-1.5 font-bold text-slate-800">
                          <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                          Kewajiban (Hutang)
                        </span>
                        <span id="pribadi-stat-kewajiban" class="font-bold text-rose-600 font-mono">Rp 0</span>
                      </div>
                      <div class="flex items-center justify-between pt-1 border-t border-slate-200/60">
                        <span class="flex items-center gap-1.5 font-bold text-slate-800">
                          <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
                          Ekuitas (Net Worth)
                        </span>
                        <span id="pribadi-stat-networth" class="font-bold text-blue-700 font-mono">Rp 0</span>
                      </div>
                      <div class="flex items-center justify-between pt-1 border-t border-slate-200 font-semibold text-slate-700">
                        <span>Total Sisi Pasiva:</span>
                        <span id="pribadi-stat-pasiva" class="font-bold text-slate-900 font-mono">Rp 0</span>
                      </div>
                    </div>

                    <div class="p-2 bg-blue-50/70 border border-blue-100 rounded-lg text-[10.5px] text-blue-900 flex items-start gap-1.5">
                      <span class="text-blue-600 font-bold">ℹ</span>
                      <span><strong>Prinsip Keseimbangan:</strong> Batang Aktiva (Hijau) harus setinggi akumulasi Batang Pasiva (Kewajiban Merah + Ekuitas Biru).</span>
                    </div>
                  </div>
                </div>
              </div>

              <!-- VIEW 2: DOUGHNUT KOMPOSISI ASET (TOGGLEABLE) -->
              <div id="pribadi-chart-portfolio-container" class="hidden grid grid-cols-1 md:grid-cols-2 gap-6 items-center">
                <div class="h-60 relative flex items-center justify-center">
                  <canvas id="pribadi-portfolio-chart"></canvas>
                </div>
                <div id="pribadi-portfolio-legend" class="space-y-3 text-xs">
                </div>
              </div>
            </div>
          </div>

          <!-- Detailed Balance Sheet Table -->
          <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden p-6 space-y-6">
            <h4 class="font-bold text-slate-900 text-base">Rincian Posisi Neraca per Rekening Bank</h4>
            
            <!-- Aktiva Section -->
            <div class="space-y-3">
              <div class="bg-emerald-50 text-emerald-900 px-4 py-2 rounded-lg font-bold text-xs flex justify-between">
                <span>AKTIVA (KAS, TABUNGAN & INVESTASI)</span>
                <span id="pribadi-aktiva-subtotal">Rp 0</span>
              </div>
              <div class="overflow-x-auto">
                <table class="w-full text-xs text-left">
                  <thead class="bg-slate-50 text-slate-500 uppercase font-semibold">
                    <tr>
                      <th class="p-2.5">Nama Bank & Akun</th>
                      <th class="p-2.5">No. Rekening</th>
                      <th class="p-2.5">Kategori</th>
                      <th class="p-2.5 text-right">Saldo Asli (Valas)</th>
                      <th class="p-2.5 text-right">Kurs</th>
                      <th class="p-2.5 text-right">Saldo IDR</th>
                    </tr>
                  </thead>
                  <tbody id="pribadi-aktiva-table-body" class="divide-y divide-slate-100">
                  </tbody>
                </table>
              </div>
            </div>

            <!-- Kewajiban Section -->
            <div class="space-y-3">
              <div class="bg-red-50 text-red-900 px-4 py-2 rounded-lg font-bold text-xs flex justify-between">
                <span>KEWAJIBAN (KARTU KREDIT & PINJAMAN)</span>
                <span id="pribadi-kewajiban-subtotal">Rp 0</span>
              </div>
              <div class="overflow-x-auto">
                <table class="w-full text-xs text-left">
                  <thead class="bg-slate-50 text-slate-500 uppercase font-semibold">
                    <tr>
                      <th class="p-2.5">Nama Bank & Akun</th>
                      <th class="p-2.5">No. Rekening</th>
                      <th class="p-2.5">Kategori</th>
                      <th class="p-2.5 text-right">Saldo Asli (Valas)</th>
                      <th class="p-2.5 text-right">Kurs</th>
                      <th class="p-2.5 text-right">Saldo IDR</th>
                    </tr>
                  </thead>
                  <tbody id="pribadi-kewajiban-table-body" class="divide-y divide-slate-100">
                  </tbody>
                </table>
              </div>
            </div>

          </div>
        </div>

        <!-- SUB VIEW 3: REKAPITULASI PIHAK (UNTUK SIAPA & DARI SIAPA) -->
        <div id="pribadi-view-rekap" class="hidden space-y-6">


          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Rekap Untuk Siapa (Penerima) -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
              <div class="flex items-center justify-between border-b pb-3">
                <h4 class="font-bold text-slate-900 text-sm">Rekapitulasi "UNTUK SIAPA" (Alokasi Dana)</h4>
                <span class="badge badge-red">Pengeluaran</span>
              </div>
              <div class="overflow-x-auto">
                <table class="w-full text-xs text-left">
                  <thead class="bg-slate-50 text-slate-500 font-semibold uppercase">
                    <tr>
                      <th class="p-2">Penerima (Untuk Siapa)</th>
                      <th class="p-2">Kategori</th>
                      <th class="p-2 text-center">Jml Transaksi</th>
                      <th class="p-2 text-right">Total (IDR)</th>
                    </tr>
                  </thead>
                  <tbody id="pribadi-rekap-to-body" class="divide-y divide-slate-100">
                  </tbody>
                </table>
              </div>
            </div>

            <!-- Rekap Dari Siapa (Sumber Dana) -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
              <div class="flex items-center justify-between border-b pb-3">
                <h4 class="font-bold text-slate-900 text-sm">Rekapitulasi "DARI SIAPA" (Sumber Dana)</h4>
                <span class="badge badge-green">Pemasukan</span>
              </div>
              <div class="overflow-x-auto">
                <table class="w-full text-xs text-left">
                  <thead class="bg-slate-50 text-slate-500 font-semibold uppercase">
                    <tr>
                      <th class="p-2">Pengirim (Dari Siapa)</th>
                      <th class="p-2">Kategori</th>
                      <th class="p-2 text-center">Jml Transaksi</th>
                      <th class="p-2 text-right">Total (IDR)</th>
                    </tr>
                  </thead>
                  <tbody id="pribadi-rekap-from-body" class="divide-y divide-slate-100">
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>

        <!-- SUB VIEW 4: HARTA PROPERTI (TANAH & BANGUNAN) -->
        <div id="pribadi-view-property" class="hidden space-y-4">
          <!-- Stat cards -->
          <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 sm:gap-3">
            <div class="stat-card border-l-4 border-l-blue-600">
              <span class="stat-label">Total Nilai NJOPKP</span>
              <span id="prop-sum-njop" class="stat-value text-blue-700">Rp 0</span>
              <span class="text-[10px] text-slate-400 mt-1">Nilai Objek Pajak Seluruh Aset</span>
            </div>
            <div class="stat-card border-l-4 border-l-emerald-600">
              <span class="stat-label">Total Unit Properti</span>
              <span id="prop-sum-count" class="stat-value text-emerald-700">0 Unit</span>
              <span class="text-[10px] text-slate-400 mt-1">Rumah, Ruko, Tanah & Bangunan</span>
            </div>
            <div class="stat-card border-l-4 border-l-amber-600">
              <span class="stat-label">Total Luas Tanah (Bumi)</span>
              <span id="prop-sum-land" class="stat-value text-amber-700">0 m²</span>
              <span class="text-[10px] text-slate-400 mt-1">Akumulasi Luas Bumi</span>
            </div>
            <div class="stat-card border-l-4 border-l-indigo-600">
              <span class="stat-label">Total Luas Bangunan</span>
              <span id="prop-sum-building" class="stat-value text-indigo-700">0 m²</span>
              <span class="text-[10px] text-slate-400 mt-1">Akumulasi Luas Konstruksi</span>
            </div>
          </div>

          <div class="bg-white p-3.5 sm:p-4 rounded-xl border border-slate-200/80 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center space-x-2 w-full sm:w-auto">
              <label class="text-xs font-semibold text-slate-600 whitespace-nowrap">Filter Pemilik:</label>
              <select id="prop-owner-filter" onchange="loadPersonalProperties()" class="form-control text-xs py-1.5 w-full sm:w-auto">
                <option value="">Semua Pemilik (Wiwien & Endang)</option>
                <option value="Wiwien Indarto">Wiwien Indarto</option>
                <option value="Endang Hartanti">Endang Hartanti</option>
              </select>
            </div>
            <button onclick="openModalAddProperty()" class="btn btn-primary text-xs shadow-xs w-full sm:w-auto justify-center">
              + Tambah Properti Baru
            </button>
          </div>

          <div class="statement-table-wrapper">
            <table class="statement-table text-xs">
              <thead>
                <tr class="bg-slate-100 text-[11px]">
                  <th>No</th>
                  <th>Keterangan Harta (Properti / Lokasi)</th>
                  <th>NOP (Nomor Objek Pajak)</th>
                  <th class="text-right">NJOPKP (Rp)</th>
                  <th class="text-right">Luas Tanah (m²)</th>
                  <th class="text-right">Luas Bangunan (m²)</th>
                  <th>Informasi Pemilik</th>
                  <th class="text-center">Tahun</th>
                  <th class="text-right">Nilai Perolehan</th>
                  <th class="text-center">Aksi</th>
                </tr>
              </thead>
              <tbody id="personal-properties-tbody">
              </tbody>
            </table>
          </div>
        </div>

        <!-- SUB VIEW 5: KENDARAAN PRIBADI -->
        <div id="pribadi-view-vehicle" class="hidden space-y-4">
          <!-- Stat cards Kendaraan -->
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 sm:gap-3">
            <div class="stat-card border-l-4 border-l-blue-600">
              <span class="stat-label">Total Unit Kendaraan</span>
              <span id="veh-sum-count" class="stat-value text-blue-700">0 Unit</span>
              <span class="text-[10px] text-slate-400 mt-1">Mobil & Kendaraan Terdata</span>
            </div>
            <div class="stat-card border-l-4 border-l-emerald-600">
              <span class="stat-label">Total Estimasi PKB</span>
              <span id="veh-sum-pkb" class="stat-value text-emerald-700">Rp 0</span>
              <span class="text-[10px] text-slate-400 mt-1">Pajak Kendaraan Bermotor Tahunan</span>
            </div>
            <div class="stat-card border-l-4 border-l-amber-600">
              <span class="stat-label">Status STNK Terdekat</span>
              <span id="veh-sum-nearest" class="stat-value text-amber-700 text-sm">20 April 2026</span>
              <span class="text-[10px] text-slate-400 mt-1">Masa Berlaku Terdekat (H1624WF)</span>
            </div>
          </div>

          <div class="bg-white p-3.5 sm:p-4 rounded-xl border border-slate-200/80 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center space-x-2 w-full sm:w-auto">
              <label class="text-xs font-semibold text-slate-600 whitespace-nowrap">Filter Pengguna:</label>
              <select id="veh-user-filter" onchange="loadPersonalVehicles()" class="form-control text-xs py-1.5 w-full sm:w-auto">
                <option value="">Semua Pengguna</option>
                <option value="Endang Hartanti">Endang Hartanti</option>
                <option value="Wiwien Indarto">Wiwien Indarto</option>
                <option value="The Lee Lee">The Lee Lee</option>
                <option value="Budy Siswanto">Budy Siswanto</option>
              </select>
            </div>
            <button onclick="openModalAddVehicle()" class="btn btn-primary text-xs shadow-xs w-full sm:w-auto justify-center">
              + Tambah Kendaraan Baru
            </button>
          </div>

          <div class="statement-table-wrapper">
            <table class="statement-table text-xs">
              <thead>
                <tr class="bg-slate-100 text-[11px]">
                  <th>No</th>
                  <th>Masa Berlaku</th>
                  <th>Pengguna</th>
                  <th>NIK Pengguna</th>
                  <th>Atas Nama STNK/BPKB</th>
                  <th class="font-bold">No. Polisi</th>
                  <th>No. Mesin</th>
                  <th class="text-center">Tahun</th>
                  <th class="text-right">Nilai Perolehan</th>
                  <th class="text-right">PKB</th>
                  <th class="text-center">Aksi</th>
                </tr>
              </thead>
              <tbody id="personal-vehicles-tbody">
              </tbody>
            </table>
          </div>
        </div>

        <!-- SUB VIEW 6: MODAL & PRIVE DI CV -->
        <div id="pribadi-view-cv" class="hidden space-y-4">
          <div class="bg-white p-3.5 sm:p-4 rounded-xl border border-slate-200/80 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
              <h3 class="font-bold text-slate-900 text-sm">Rekapitulasi Modal, Pendapatan Bagi Hasil & Prive di CV</h3>
              <p class="text-xs text-slate-500">Pencatatan saldo awal, penambahan, pengembalian, bagi hasil dan penarikan prive pribadi di CV</p>
            </div>
            <div class="flex items-center space-x-2 w-full sm:w-auto">
              <label class="text-xs font-semibold text-slate-600 whitespace-nowrap">Pilih Tahun:</label>
              <select id="cv-capital-year-select" onchange="loadPersonalCvCapitals()" class="form-control text-xs py-1.5 w-full sm:w-auto">
                <option value="2025" selected>Tahun 2025</option>
                <option value="2024">Tahun 2024</option>
              </select>
            </div>
          </div>

          <!-- CV Summary Cards -->
          <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-2.5 sm:gap-3 text-xs">
            <div class="stat-card border-l-4 border-l-slate-400">
              <span class="stat-label">Saldo Awal Modal</span>
              <span id="cv-sum-opening" class="stat-value text-slate-700">Rp 0</span>
            </div>
            <div class="stat-card border-l-4 border-l-blue-500">
              <span class="stat-label">Pendapatan Bagi Hasil</span>
              <span id="cv-sum-income" class="stat-value text-blue-700">Rp 0</span>
            </div>
            <div class="stat-card border-l-4 border-l-amber-500">
              <span class="stat-label">Pengembalian Modal</span>
              <span id="cv-sum-return" class="stat-value text-amber-700">Rp 0</span>
            </div>
            <div class="stat-card border-l-4 border-l-red-500">
              <span class="stat-label">Penarikan Prive Pribadi</span>
              <span id="cv-sum-prive" class="stat-value text-red-700 font-bold">Rp 0</span>
            </div>
            <div class="stat-card border-l-4 border-l-emerald-500 col-span-2 sm:col-span-1 lg:col-span-1">
              <span class="stat-label">Saldo Akhir Modal</span>
              <span id="cv-sum-closing" class="stat-value text-emerald-700 font-bold">Rp 0</span>
            </div>
          </div>

          <div class="statement-table-wrapper">
            <table class="statement-table text-xs">
              <thead>
                <tr class="bg-slate-100 text-[11px]">
                  <th>No</th>
                  <th>Nama CV</th>
                  <th>Nama Pemilik</th>
                  <th class="text-center">Presentase</th>
                  <th class="text-right">Saldo Awal Modal</th>
                  <th class="text-right">Penambahan Modal</th>
                  <th class="text-right">Pendapatan Bagi Hasil</th>
                  <th class="text-right">Pengembalian Modal</th>
                  <th class="text-right bg-red-50 text-red-700 font-bold">Prive (Penarikan)</th>
                  <th class="text-right bg-emerald-50 text-emerald-800 font-bold">Saldo Akhir Modal</th>
                </tr>
              </thead>
              <tbody id="personal-cv-capitals-tbody">
              </tbody>
            </table>
          </div>
        </div>

      </section>


      <!-- ==================== 2. MODUL PERUSAHAAN ==================== -->
      <section id="section-perusahaan" class="hidden space-y-5">
        
        <!-- Header & Company Picker + Holding Logic -->
        <div class="bg-white p-4 sm:p-5 rounded-xl border border-slate-200/80 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
          <div class="flex items-center space-x-3">
            <div class="p-2.5 sm:p-3 bg-indigo-50 text-indigo-700 rounded-xl flex-shrink-0">
              <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
              </svg>
            </div>
            <div>
              <div class="flex items-center space-x-2">
                <h2 class="text-base sm:text-lg font-bold text-slate-900">Catatan Dana Perusahaan</h2>
                <span id="company-status-badge" class="badge badge-purple text-[11px]">Perusahaan Induk (Holding)</span>
              </div>
              <p class="text-xs text-slate-500">Struktur Induk (Holding) & Anak Perusahaan dengan Neraca Konsolidasi</p>
            </div>
          </div>

          <!-- Controls: Select Company & Consolidated Switch -->
          <div class="flex flex-col sm:flex-row flex-wrap items-stretch sm:items-end gap-2.5 sm:gap-3 w-full md:w-auto">
            <div class="w-full sm:w-auto">
              <label class="block text-[11px] font-semibold text-slate-500 mb-1">Pilih Perusahaan / PT:</label>
              <select id="company-select" onchange="onCompanyChange()" class="form-control text-xs font-semibold py-1.5 w-full sm:w-auto sm:min-w-[220px]">
              </select>
            </div>

            <!-- Holding Consolidated Mode Switch -->
            <div id="holding-mode-container" class="hidden w-full sm:w-auto">
              <label class="block text-[11px] font-semibold text-slate-500 mb-1">Mode Laporan Induk:</label>
              <div class="inline-flex rounded-md shadow-xs w-full sm:w-auto">
                <button type="button" id="btn-mode-standalone" onclick="setCompanyConsolidated(false)" class="flex-1 sm:flex-none px-3 py-1.5 text-xs font-medium rounded-l-md border border-slate-300 bg-white text-slate-700 hover:bg-slate-50">
                  Standalone
                </button>
                <button type="button" id="btn-mode-consolidated" onclick="setCompanyConsolidated(true)" class="flex-1 sm:flex-none px-3 py-1.5 text-xs font-medium rounded-r-md border border-l-0 border-slate-300 bg-blue-600 text-white">
                  Konsolidasi Anak PT
                </button>
              </div>
            </div>

            <div class="w-full sm:w-auto">
              <button onclick="openModalTransaction('perusahaan')" class="btn btn-primary text-xs shadow-xs w-full sm:w-auto justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                + Transaksi Perusahaan
              </button>
            </div>
          </div>
        </div>

        <!-- Subtabs for Perusahaan -->
        <div class="flex border-b border-slate-200 space-x-2 sm:space-x-6 text-xs sm:text-sm font-semibold overflow-x-auto scrollbar-none pb-px -mx-3.5 px-3.5 sm:mx-0 sm:px-0 flex-nowrap">
          <button id="company-subtab-rekening" onclick="switchCompanySubTab('rekening')" class="pb-2.5 sm:pb-3 border-b-2 border-indigo-600 text-indigo-600 flex items-center space-x-1.5 flex-shrink-0 whitespace-nowrap">
            <span>Rekening Koran</span>
          </button>
          <button id="company-subtab-neraca" onclick="switchCompanySubTab('neraca')" class="pb-2.5 sm:pb-3 border-b-2 border-transparent text-slate-500 hover:text-slate-800 flex items-center space-x-1.5 flex-shrink-0 whitespace-nowrap">
            <span>Neraca Konsolidasi</span>
          </button>
        </div>

        <!-- Perusahaan Rekening Koran Tab -->
        <div id="company-view-rekening" class="space-y-4">
          <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 sm:gap-3">
            <div class="stat-card border-l-4 border-l-slate-400">
              <span class="stat-label">Saldo Awal PT</span>
              <span id="company-sum-saldo-awal" class="stat-value text-slate-700">Rp 0</span>
            </div>
            <div class="stat-card border-l-4 border-l-red-500">
              <span class="stat-label">Total Debet (Keluar)</span>
              <span id="company-sum-debet" class="stat-value text-red-600">Rp 0</span>
            </div>
            <div class="stat-card border-l-4 border-l-emerald-500">
              <span class="stat-label">Total Kredit (Masuk)</span>
              <span id="company-sum-kredit" class="stat-value text-emerald-600">Rp 0</span>
            </div>
            <div class="stat-card border-l-4 border-l-indigo-600 bg-indigo-50/20">
              <span class="stat-label">Saldo Akhir Berjalan</span>
              <span id="company-sum-saldo-akhir" class="stat-value text-indigo-800">Rp 0</span>
            </div>
          </div>

          <div class="statement-table-wrapper">
            <div class="overflow-x-auto">
              <table id="company-table" class="statement-table">
                <thead>
                  <tr class="text-[10.5px]">
                    <th class="w-20">Tanggal</th>
                    <th>Perusahaan / PT</th>
                    <th>Akun Bank</th>
                    <th>Keterangan</th>
                    <th>Dari Siapa</th>
                    <th>Untuk Siapa</th>
                    <th class="text-right">Valas</th>
                    <th class="text-right">Kurs</th>
                    <th class="text-right text-red-600">Debet</th>
                    <th class="text-right text-emerald-600">Kredit</th>
                    <th class="text-right font-bold">Saldo IDR</th>
                    <th class="text-center w-20">Aksi</th>
                  </tr>
                </thead>
                <tbody id="company-table-body">
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- Perusahaan Neraca Tab -->
        <div id="company-view-neraca" class="hidden space-y-6">
          <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-gradient-to-br from-slate-900 to-indigo-950 text-white p-6 rounded-2xl shadow-lg flex flex-col justify-between">
              <div>
                <span class="text-xs uppercase tracking-wider text-indigo-300 font-semibold block">Total Ekuitas / Nilai Buku PT</span>
                <h3 id="company-neraca-networth" class="text-3xl font-extrabold mt-2">Rp 0</h3>
                <p id="company-neraca-subtitle" class="text-xs text-indigo-200 mt-1">Konsolidasi Induk + 3 Anak Perusahaan</p>
              </div>

              <div class="mt-8 space-y-3 pt-4 border-t border-slate-700 text-sm">
                <div class="flex justify-between items-center">
                  <span class="text-slate-400">Total Aktiva Kas/Bank:</span>
                  <span id="company-neraca-aktiva" class="font-bold text-emerald-400">Rp 0</span>
                </div>
                <div class="flex justify-between items-center">
                  <span class="text-slate-400">Total Kewajiban/Hutang:</span>
                  <span id="company-neraca-kewajiban" class="font-bold text-red-400">Rp 0</span>
                </div>
              </div>
            </div>

            <!-- Diagram Batang Neraca Perusahaan (Cek Balance) -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm md:col-span-2 space-y-4">
              <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-slate-100">
                <div>
                  <h4 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                    <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                    <span>Diagram Batang Keseimbangan Neraca PT</span>
                  </h4>
                  <p class="text-xs text-slate-500">Validasi keseimbangan Sisi Aktiva vs Pasiva (Kewajiban + Modal PT)</p>
                </div>
                <span class="badge badge-purple font-semibold text-xs self-start sm:self-auto">Neraca Perusahaan</span>
              </div>

              <!-- Status Box Perusahaan -->
              <div id="company-balance-indicator-box" class="p-3.5 rounded-xl border bg-emerald-50 border-emerald-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center space-x-3">
                  <div id="company-balance-icon" class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center flex-shrink-0 font-bold text-sm">
                    ✓
                  </div>
                  <div>
                    <div class="flex items-center gap-2">
                      <span id="company-balance-title" class="text-xs sm:text-sm font-bold text-emerald-950">STATUS: BALANCE (SEIMBANG)</span>
                      <span id="company-balance-badge" class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-emerald-200 text-emerald-800">100% SEIMBANG</span>
                    </div>
                    <p id="company-balance-desc" class="text-[11px] text-emerald-800/80 mt-0.5">Sisi Aktiva Kas/Bank sama dengan Sisi Pasiva (Kewajiban + Ekuitas PT).</p>
                  </div>
                </div>
                <div class="flex items-center gap-2 text-xs">
                  <div class="px-3 py-1.5 rounded-lg bg-white/80 border border-emerald-200 text-right">
                    <span class="text-slate-400 block text-[9px] uppercase font-semibold">Selisih (Aktiva - Pasiva)</span>
                    <span id="company-balance-diff" class="font-bold text-emerald-700 font-mono">Rp 0 (0.00%)</span>
                  </div>
                </div>
              </div>

              <!-- Chart Canvas & Breakdown -->
              <div class="grid grid-cols-1 md:grid-cols-12 gap-5 items-center">
                <div class="md:col-span-7 h-60 relative flex items-center justify-center">
                  <canvas id="company-neraca-bar-chart"></canvas>
                </div>
                <div class="md:col-span-5 space-y-2.5 text-xs">
                  <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200/80 space-y-1">
                    <div class="flex items-center justify-between">
                      <span class="flex items-center gap-1.5 font-bold text-slate-800">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                        Aktiva Kas & Bank
                      </span>
                      <span id="company-stat-aktiva" class="font-bold text-emerald-700 font-mono">Rp 0</span>
                    </div>
                    <span class="text-[10px] text-slate-500 block">Total seluruh rekening bank entitas PT</span>
                  </div>

                  <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200/80 space-y-1">
                    <div class="flex items-center justify-between">
                      <span class="flex items-center gap-1.5 font-bold text-slate-800">
                        <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                        Kewajiban (Hutang)
                      </span>
                      <span id="company-stat-kewajiban" class="font-bold text-rose-600 font-mono">Rp 0</span>
                    </div>
                    <div class="flex items-center justify-between pt-1 border-t border-slate-200/60">
                      <span class="flex items-center gap-1.5 font-bold text-slate-800">
                        <span class="w-2.5 h-2.5 rounded-full bg-indigo-600"></span>
                        Ekuitas / Nilai Buku
                      </span>
                      <span id="company-stat-networth" class="font-bold text-indigo-700 font-mono">Rp 0</span>
                    </div>
                    <div class="flex items-center justify-between pt-1 border-t border-slate-200 font-semibold text-slate-700">
                      <span>Total Sisi Pasiva:</span>
                      <span id="company-stat-pasiva" class="font-bold text-slate-900 font-mono">Rp 0</span>
                    </div>
                  </div>

                  <div class="p-2 bg-indigo-50/70 border border-indigo-100 rounded-lg text-[10.5px] text-indigo-900 flex items-start gap-1.5">
                    <span class="text-indigo-600 font-bold">ℹ</span>
                    <span><strong>Prinsip Keseimbangan:</strong> Batang Aktiva (Hijau) = Batang Pasiva (Kewajiban Merah + Ekuitas Ungu).</span>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Breakdown per Anak Perusahaan (Konsolidasi) -->
          <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <h4 class="font-bold text-slate-800 text-sm">Kontribusi Aset per Entitas Anak Perusahaan</h4>
            <div id="company-breakdown-cards" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3">
            </div>
          </div>
        </div>

      </section>


      <!-- ==================== 3. MODUL PT PERBULAN (DOCUMENTS) ==================== -->
      <section id="section-pt-perbulan" class="hidden space-y-5">
        
        <!-- Header & Upload CTA -->
        <div class="bg-white p-4 sm:p-5 rounded-xl border border-slate-200/80 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-4">
          <div class="flex items-center space-x-3">
            <div class="p-2.5 sm:p-3 bg-amber-50 text-amber-700 rounded-xl flex-shrink-0">
              <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
              </svg>
            </div>
            <div>
              <h2 class="text-base sm:text-lg font-bold text-slate-900">Arsip PT Perbulan</h2>
              <p class="text-xs text-slate-500">Upload dan kelola dokumen bulanan bebas: PDF, Excel, Word, PNG, JPG</p>
            </div>
          </div>

          <button onclick="openModalUploadDocument()" class="btn btn-primary text-xs shadow-xs w-full sm:w-auto justify-center">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
            </svg>
            + Upload Dokumen Baru
          </button>
        </div>

        <!-- Filter Bar -->
        <div class="bg-white p-3.5 sm:p-4 rounded-xl border border-slate-200/80 shadow-xs flex flex-col sm:flex-row flex-wrap items-stretch sm:items-end justify-between gap-3 text-xs">
          <div class="flex flex-col sm:flex-row flex-wrap items-stretch sm:items-end gap-2.5 sm:gap-3 w-full sm:w-auto">
            <div class="w-full sm:w-auto">
              <label class="block text-[11px] font-semibold text-slate-500 mb-1">Pilih Perusahaan / PT:</label>
              <select id="doc-filter-company" onchange="loadDocuments()" class="form-control text-xs py-1.5 w-full sm:w-auto sm:min-w-[190px]">
                <option value="">Semua Perusahaan</option>
              </select>
            </div>

            <div class="w-full sm:w-auto">
              <label class="block text-[11px] font-semibold text-slate-500 mb-1">Tahun:</label>
              <select id="doc-filter-year" onchange="loadDocuments()" class="form-control text-xs py-1.5 w-full sm:w-28">
                <option value="">Semua Tahun</option>
                <option value="2026" selected>2026</option>
                <option value="2025">2025</option>
                <option value="2024">2024</option>
              </select>
            </div>

            <div class="w-full sm:w-auto">
              <label class="block text-[11px] font-semibold text-slate-500 mb-1">Bulan:</label>
              <select id="doc-filter-month" onchange="loadDocuments()" class="form-control text-xs py-1.5 w-full sm:w-36">
                <option value="">Semua Bulan</option>
                <option value="1">Januari</option>
                <option value="2">Februari</option>
                <option value="3">Maret</option>
                <option value="4">April</option>
                <option value="5">Mei</option>
                <option value="6">Juni</option>
                <option value="7">Juli</option>
                <option value="8">Agustus</option>
                <option value="9">September</option>
                <option value="10">Oktober</option>
                <option value="11">November</option>
                <option value="12">Desember</option>
              </select>
            </div>

            <div class="w-full sm:w-auto">
              <label class="block text-[11px] font-semibold text-slate-500 mb-1">Kategori:</label>
              <select id="doc-filter-category" onchange="loadDocuments()" class="form-control text-xs py-1.5 w-full sm:w-40">
                <option value="">Semua Kategori</option>
                <option value="Rekening Koran">Rekening Koran</option>
                <option value="Laporan Pajak">Laporan Pajak</option>
                <option value="Laporan Keuangan">Laporan Keuangan</option>
                <option value="Bukti Transaksi">Bukti Transaksi</option>
                <option value="Lain-lain">Lain-lain</option>
              </select>
            </div>
          </div>

          <button onclick="resetDocFilters()" class="btn btn-secondary btn-sm w-full sm:w-auto justify-center">Reset Filter</button>
        </div>

        <!-- Documents Table -->
        <div class="statement-table-wrapper">
          <div class="overflow-x-auto">
            <table class="statement-table">
              <thead>
                <tr>
                  <th>Periode</th>
                  <th>Perusahaan / PT</th>
                  <th>Kategori</th>
                  <th>Judul Dokumen</th>
                  <th>Format File</th>
                  <th>Ukuran</th>
                  <th>Diunggah Oleh</th>
                  <th class="text-center">Aksi</th>
                </tr>
              </thead>
              <tbody id="doc-table-body">
              </tbody>
            </table>
          </div>
        </div>

      </section>


      <!-- ==================== 4. DATA MASTER ==================== -->
      <section id="section-master" class="hidden space-y-5">
        <div class="bg-white p-4 sm:p-5 rounded-xl border border-slate-200/80 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-4">
          <div>
            <h2 class="text-base sm:text-lg font-bold text-slate-900">Kelola Data Master</h2>
            <p class="text-xs text-slate-500">Master Akun Bank, Entitas, Kategori, Mata Uang & Kurs, Profil & Perusahaan</p>
          </div>
        </div>

        <!-- Master Tabs -->
        <div class="flex border-b border-slate-200 space-x-2 sm:space-x-6 text-xs sm:text-sm font-semibold overflow-x-auto scrollbar-none pb-px -mx-3.5 px-3.5 sm:mx-0 sm:px-0 flex-nowrap">
          <button id="master-subtab-bank" onclick="switchMasterSubTab('bank')" class="pb-2.5 sm:pb-3 border-b-2 border-blue-600 text-blue-600 flex-shrink-0 whitespace-nowrap">Akun Bank & Saldo Awal</button>
          <button id="master-subtab-categories" onclick="switchMasterSubTab('categories')" class="pb-2.5 sm:pb-3 border-b-2 border-transparent text-slate-500 hover:text-slate-800 flex-shrink-0 whitespace-nowrap">Kategori Transaksi</button>
          <button id="master-subtab-currencies" onclick="switchMasterSubTab('currencies')" class="pb-2.5 sm:pb-3 border-b-2 border-transparent text-slate-500 hover:text-slate-800 flex-shrink-0 whitespace-nowrap">Mata Uang & Kurs</button>
          <button id="master-subtab-companies" onclick="switchMasterSubTab('companies')" class="pb-2.5 sm:pb-3 border-b-2 border-transparent text-slate-500 hover:text-slate-800 flex-shrink-0 whitespace-nowrap">Perusahaan & Anak PT</button>
        </div>

        <!-- Master Bank View -->
        <div id="master-view-bank" class="space-y-4">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
            <p class="text-xs text-slate-500">Kelola akun bank pribadi & perusahaan, serta atur / edit nominal Saldo Awal buka buku.</p>
            <button onclick="openModalAddBank()" class="btn btn-primary text-xs shadow-xs w-full sm:w-auto justify-center">+ Tambah Akun Bank Baru</button>
          </div>
          <div class="statement-table-wrapper">
            <table class="statement-table">
              <thead>
                <tr>
                  <th>Tipe Entitas</th>
                  <th>Pemilik / Perusahaan</th>
                  <th>Nama Bank</th>
                  <th>Nomor Rekening</th>
                  <th>Atas Nama</th>
                  <th>Kategori</th>
                  <th>Valas</th>
                  <th class="text-right">Saldo Awal</th>
                  <th class="text-center">Aksi</th>
                </tr>
              </thead>
              <tbody id="master-bank-tbody">
              </tbody>
            </table>
          </div>
        </div>

        <!-- Master Categories View -->
        <div id="master-view-categories" class="hidden space-y-4">
          <div class="flex justify-start sm:justify-end">
            <button onclick="openModalAddCategory()" class="btn btn-primary text-xs shadow-xs w-full sm:w-auto justify-center">+ Tambah Kategori Baru</button>
          </div>
          <div class="statement-table-wrapper">
            <table class="statement-table">
              <thead>
                <tr>
                  <th>Nama Kategori</th>
                  <th>Tipe Aliran</th>
                  <th>Warna Label</th>
                  <th class="text-center">Aksi</th>
                </tr>
              </thead>
              <tbody id="master-categories-tbody">
              </tbody>
            </table>
          </div>
        </div>

        <!-- Master Currencies View -->
        <div id="master-view-currencies" class="hidden space-y-4">
          <div class="flex justify-start sm:justify-end">
            <button onclick="openModalAddCurrency()" class="btn btn-primary text-xs shadow-xs w-full sm:w-auto justify-center">+ Tambah / Update Kurs</button>
          </div>
          <div class="statement-table-wrapper">
            <table class="statement-table">
              <thead>
                <tr>
                  <th>Kode Valas</th>
                  <th>Nama Mata Uang</th>
                  <th>Simbol</th>
                  <th class="text-right">Kurs Default (IDR)</th>
                  <th class="text-center">Aksi</th>
                </tr>
              </thead>
              <tbody id="master-currencies-tbody">
              </tbody>
            </table>
          </div>
        </div>

        <!-- Master Companies View -->
        <div id="master-view-companies" class="hidden space-y-4">
          <div class="flex justify-start sm:justify-end">
            <button onclick="openModalAddCompany()" class="btn btn-primary text-xs shadow-xs w-full sm:w-auto justify-center">+ Tambah Perusahaan / Anak PT</button>
          </div>
          <div class="statement-table-wrapper">
            <table class="statement-table">
              <thead>
                <tr>
                  <th>Nama Perusahaan</th>
                  <th>Kode</th>
                  <th>Status Struktur</th>
                  <th>NPWP</th>
                  <th>Alamat</th>
                  <th class="text-center">Aksi</th>
                </tr>
              </thead>
              <tbody id="master-companies-tbody">
              </tbody>
            </table>
          </div>
        </div>

      </section>


      <!-- ==================== 5. KELOLA USER & HAK AKSES (SUPERADMIN ONLY) ==================== -->
      <section id="section-users" class="hidden space-y-5">
        <div class="bg-white p-4 sm:p-5 rounded-xl border border-slate-200/80 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-4">
          <div>
            <div class="flex items-center space-x-2">
              <h2 class="text-base sm:text-lg font-bold text-slate-900">Kelola Pengguna & Hak Akses Dinamis</h2>
              <span class="badge badge-yellow text-[11px]">Superadmin</span>
            </div>
            <p class="text-xs text-slate-500 mt-0.5">
              Superadmin dapat mengatur hak akses modul, profil pribadi, dan perusahaan secara dinamis.
            </p>
          </div>

          <button onclick="openModalCreateUser()" class="btn btn-primary text-xs shadow-xs w-full sm:w-auto justify-center">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
            </svg>
            + Tambah User Baru
          </button>
        </div>

        <div class="statement-table-wrapper">
          <table class="statement-table">
            <thead>
              <tr>
                <th>Username</th>
                <th>Nama Lengkap</th>
                <th>Password</th>
                <th>Role</th>
                <th>Status</th>
                <th>Akses Menu Aplikasi (Centang)</th>
                <th class="text-center">Aksi</th>
              </tr>
            </thead>
            <tbody id="users-table-body">
            </tbody>
          </table>
        </div>
      </section>

      <!-- ==================== 6. MODUL PINJAMAN & CICILAN (ATS & ELI) ==================== -->
      <section id="section-loans" class="hidden space-y-5">
        
        <!-- Header -->
        <div class="bg-white p-4 sm:p-5 rounded-xl border border-slate-200/80 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-4">
          <div class="flex items-center space-x-3">
            <div class="p-2.5 sm:p-3 bg-indigo-50 text-indigo-700 rounded-xl flex-shrink-0">
              <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <div>
              <h2 class="text-base sm:text-lg font-bold text-slate-900">Manajemen Cicilan, Bunga & Piutang</h2>
              <p class="text-xs text-slate-500">Kalkulasi Otomatis Skema ATS & ELI (Bunga Berjalan Dihitung Pasca Pelunasan Pokok)</p>
            </div>
          </div>

          <button onclick="openModalNewLoan()" class="btn btn-primary text-xs shadow-xs w-full sm:w-auto justify-center">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            + Buat Fasilitas Pinjaman Baru
          </button>
        </div>

        <!-- Sub Tabs for Loans -->
        <div class="flex border-b border-slate-200 space-x-2 sm:space-x-6 text-xs sm:text-sm font-semibold overflow-x-auto scrollbar-none pb-px -mx-3.5 px-3.5 sm:mx-0 sm:px-0 flex-nowrap">
          <button id="loans-subtab-ats" onclick="switchLoansSubTab('ats')" class="pb-2.5 sm:pb-3 border-b-2 border-blue-600 text-blue-600 flex items-center space-x-1.5 flex-shrink-0 whitespace-nowrap">
            <span>Skema ATS (Jadwal Tetap)</span>
          </button>
          <button id="loans-subtab-eli" onclick="switchLoansSubTab('eli')" class="pb-2.5 sm:pb-3 border-b-2 border-transparent text-slate-500 hover:text-slate-800 flex items-center space-x-1.5 flex-shrink-0 whitespace-nowrap">
            <span>Skema ELI (Bunga Berjalan)</span>
          </button>
          <button id="loans-subtab-rekap" onclick="switchLoansSubTab('rekap')" class="pb-2.5 sm:pb-3 border-b-2 border-transparent text-slate-500 hover:text-slate-800 flex items-center space-x-1.5 flex-shrink-0 whitespace-nowrap">
            <span>Rekap Portofolio Piutang</span>
          </button>
          <button id="loans-subtab-matrix" onclick="switchLoansSubTab('matrix')" class="pb-2.5 sm:pb-3 border-b-2 border-transparent text-slate-500 hover:text-slate-800 flex items-center space-x-1.5 flex-shrink-0 whitespace-nowrap">
            <span>Matriks Saldo Bulanan</span>
          </button>
        </div>

        <!-- VIEW 1: ATS (Fixed Schedule Model) -->
        <div id="loans-view-ats" class="space-y-4">
          <div class="bg-white p-3.5 sm:p-4 rounded-xl border border-slate-200/80 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center space-y-1.5 sm:space-y-0 sm:space-x-3 w-full sm:w-auto">
              <label class="text-xs font-semibold text-slate-600 whitespace-nowrap">Pilih Rekap Pinjaman ATS:</label>
              <select id="ats-loan-select" onchange="onAtsLoanChange()" class="form-control text-xs font-semibold py-1.5 w-full sm:w-auto sm:min-w-[240px]">
              </select>
            </div>
            <div id="ats-loan-summary-badges" class="flex flex-wrap gap-2 text-xs">
            </div>
          </div>

          <!-- ATS Statement Table -->
          <div class="statement-table-wrapper">
            <table class="statement-table">
              <thead>
                <tr class="bg-slate-100 text-[10.5px]">
                  <th class="text-center w-10">Bulan</th>
                  <th>Tgl Jatuh Tempo</th>
                  <th class="text-right">Pokok</th>
                  <th class="text-right">Bunga P (0.5%)</th>
                  <th class="text-right">PPh 23 (-15%)</th>
                  <th class="text-right">Cicilan P</th>
                  <th class="text-right">Bunga NP (1%)</th>
                  <th class="text-right bg-blue-50 font-bold">Total Cicilan</th>
                  <th class="text-right bg-amber-50 font-bold">Outstanding</th>
                  <th>Rekening P</th>
                  <th>Tgl Bayar</th>
                  <th>Cek / Giro</th>
                  <th>Rekening NP</th>
                  <th>Bupot PPh 23</th>
                  <th class="text-center">Aksi</th>
                </tr>
              </thead>
              <tbody id="ats-table-body">
              </tbody>
            </table>
          </div>
        </div>

        <!-- VIEW 2: ELI (Accrual Interest Model) -->
        <div id="loans-view-eli" class="hidden space-y-4">
          <div class="bg-white p-3.5 sm:p-4 rounded-xl border border-slate-200/80 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center space-y-1.5 sm:space-y-0 sm:space-x-3 w-full sm:w-auto">
              <label class="text-xs font-semibold text-slate-600 whitespace-nowrap">Pilih Pinjaman ELI:</label>
              <select id="eli-loan-select" onchange="onEliLoanChange()" class="form-control text-xs font-semibold py-1.5 w-full sm:w-auto sm:min-w-[240px]">
              </select>
            </div>
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 w-full sm:w-auto">
              <div id="eli-loan-summary-badges" class="flex flex-wrap gap-2 text-xs"></div>
              <button onclick="openModalEliPayment()" class="btn btn-primary text-xs shadow-xs w-full sm:w-auto justify-center">
                + Catat Pembayaran Pokok Baru
              </button>
            </div>
          </div>

          <!-- ELI Table -->
          <div class="statement-table-wrapper">
            <table class="statement-table">
              <thead>
                <tr class="bg-slate-100 text-[11px]">
                  <th>Cicilan Ke</th>
                  <th>Tanggal Bayar</th>
                  <th class="text-center">Hari Berjalan</th>
                  <th class="text-right">Pokok Disetor</th>
                  <th class="text-right">Bunga (6.1%/thn)</th>
                  <th class="text-right">PPh 23 (-15%)</th>
                  <th class="text-right bg-indigo-50 font-bold">Setoran Bunga Bersih</th>
                  <th class="text-right bg-blue-50 font-bold">Total Cicilan</th>
                  <th class="text-right bg-amber-50 font-bold">Sisa Pokok (Outstanding)</th>
                  <th>Dari Rekening</th>
                  <th>Ke Rekening</th>
                  <th>Keterangan</th>
                </tr>
              </thead>
              <tbody id="eli-table-body">
              </tbody>
            </table>
          </div>
        </div>

        <!-- VIEW 3: REKAP PORTOFOLIO PIUTANG -->
        <div id="loans-view-rekap" class="hidden space-y-4">
          <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm flex justify-between items-center">
            <div>
              <h3 class="font-bold text-slate-800 text-sm">Daftar Portofolio Piutang / Pinjaman Pihak Terkait</h3>
              <p class="text-xs text-slate-500">Rekapitulasi sisa pokok piutang peminjam, tanggal jatuh tempo, dan bunga per bulan</p>
            </div>
            <div id="rekap-piutang-summary" class="text-right">
            </div>
          </div>

          <div class="statement-table-wrapper">
            <table class="statement-table">
              <thead>
                <tr class="bg-slate-100 text-[11px]">
                  <th>No</th>
                  <th>Nama Peminjam / Entitas</th>
                  <th class="text-right">Nominal Plafon</th>
                  <th>Tanggal Mulai</th>
                  <th class="text-right">Cicilan Pokok</th>
                  <th class="text-right">Bunga / Bln</th>
                  <th class="text-center">Termin</th>
                  <th>Jatuh Tempo</th>
                  <th class="text-right bg-amber-50 font-bold">Sisa Piutang (Outstanding)</th>
                  <th>Rekening Penampung</th>
                  <th class="text-center">Status</th>
                </tr>
              </thead>
              <tbody id="rekap-piutang-table-body">
              </tbody>
            </table>
          </div>
        </div>

        <!-- VIEW 4: MATRIKS SALDO BANK BULANAN (JAN - DES) -->
        <div id="loans-view-matrix" class="hidden space-y-4">
          <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
              <h3 class="font-bold text-slate-800 text-sm">Matriks Saldo Bank Bulanan (Multi-Bank & Multi-Valas)</h3>
              <p class="text-xs text-slate-500">Pergerakan saldo akhir kas, rekening koran, dan valas dari Januari hingga Desember</p>
            </div>
            <div class="flex items-center space-x-2">
              <label class="text-xs font-semibold text-slate-600">Pilih Tahun:</label>
              <select id="matrix-year-select" onchange="loadMonthlyBankMatrix()" class="form-control text-xs py-1">
                <option value="2026" selected>2026</option>
                <option value="2025">2025</option>
                <option value="2024">2024</option>
              </select>
            </div>
          </div>

          <div class="statement-table-wrapper overflow-x-auto">
            <table class="statement-table text-xs">
              <thead>
                <tr class="bg-slate-100 text-[11px]">
                  <th>No</th>
                  <th>Bank</th>
                  <th>Atas Nama / Entitas</th>
                  <th>No. Rekening</th>
                  <th>Valas</th>
                  <th class="text-right">Saldo Awal</th>
                  <th class="text-right">Jan</th>
                  <th class="text-right">Feb</th>
                  <th class="text-right">Mar</th>
                  <th class="text-right">Apr</th>
                  <th class="text-right">Mei</th>
                  <th class="text-right">Jun</th>
                  <th class="text-right">Jul</th>
                  <th class="text-right">Agu</th>
                  <th class="text-right">Sep</th>
                  <th class="text-right">Okt</th>
                  <th class="text-right">Nov</th>
                  <th class="text-right bg-blue-50 font-bold">Des / Terkini</th>
                </tr>
              </thead>
              <tbody id="monthly-bank-matrix-tbody">
              </tbody>
            </table>
          </div>
        </div>

      </section>

      <!-- ==================== 7. STRUKTUR SAHAM & KEPEMILIKAN MODAL ==================== -->
      <section id="section-saham" class="hidden space-y-5">
        <div class="bg-white p-4 sm:p-5 rounded-xl border border-slate-200/80 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-4">
          <div class="flex items-center space-x-3">
            <div class="p-2.5 sm:p-3 bg-emerald-50 text-emerald-700 rounded-xl flex-shrink-0">
              <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
              </svg>
            </div>
            <div>
              <h2 class="text-base sm:text-lg font-bold text-slate-900">Struktur Kepemilikan Saham & Modal Perusahaan</h2>
              <p class="text-xs text-slate-500">Daftar Modal Dasar, Modal Ditempatkan, Lembar Saham, Piutang Pemegang Saham & Modal Belum Diaktekan</p>
            </div>
          </div>

          <button onclick="openModalCreateShareholder()" class="btn btn-primary text-xs shadow-xs w-full sm:w-auto justify-center">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            + Tambah Pemegang Saham
          </button>
        </div>

        <div id="shareholders-container" class="space-y-6">
        </div>
      </section>

    </main>

    <!-- Footer Watermark -->
    <footer class="mt-auto py-3.5 text-center text-xs text-slate-400 border-t border-slate-200/80 bg-white">
      Made by IT Support 2026
    </footer>
  </div>


  <!-- ==================== MODALS ==================== -->

  <!-- 1. MODAL INPUT TRANSAKSI (SESUAI GAMBAR 5 SKETSA USER) -->
    <div id="modal-transaction" class="modal-backdrop">
    <div class="modal-dialog modal-lg">
      <div class="modal-header">
        <h3 id="modal-tx-title" class="font-bold text-slate-900 text-sm">Catat Transaksi Rekening Koran Baru</h3>
        <button onclick="closeModal('modal-transaction')" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
      </div>
      <form id="form-transaction" onsubmit="submitTransaction(event)">
        <div class="modal-body space-y-3.5">
          <input type="hidden" id="tx-entity-type" value="pribadi">
          <input type="hidden" id="tx-id" value="">

          <!-- 1. Akun Bank & Jenis Mutasi -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            <div class="form-group mb-0">
              <label class="form-label">Pilih Akun Bank <span class="text-red-500">*</span></label>
              <select id="tx-bank-id" class="form-control" onchange="onTxBankChange()" required>
              </select>
            </div>
            <div class="form-group mb-0">
              <label class="form-label">Jenis Mutasi Rekening <span class="text-red-500">*</span></label>
              <select id="tx-mutation-type" class="form-control font-bold" required>
                <option value="debet" class="text-red-600 font-semibold">DEBET (Keluar / Pengeluaran)</option>
                <option value="kredit" class="text-emerald-600 font-semibold">KREDIT (Masuk / Penerimaan)</option>
              </select>
            </div>
          </div>

          <!-- 2. NOMINAL TRANSAKSI, MATA UANG, KURS & TOTAL IDR -->
          <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200">
            <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
              <div>
                <label class="form-label">Mata Uang (Curr)</label>
                <select id="tx-currency" class="form-control font-bold bg-white" onchange="onTxCurrencyChange()">
                </select>
              </div>

              <div>
                <label class="form-label font-bold text-slate-900">Nominal Transaksi <span class="text-red-500">*</span></label>
                <input type="number" step="any" id="tx-nominal" class="form-control font-bold text-slate-900 bg-white" placeholder="Contoh: 1000000" required oninput="calculateTxTotalIDR()">
              </div>

              <div>
                <label class="form-label flex items-center justify-between">
                  <span>Kurs ke IDR</span>
                  <span class="text-[10px] text-slate-500 font-normal">Diisi Sendiri</span>
                </label>
                <input type="number" step="any" id="tx-exchange-rate" class="form-control font-bold text-blue-700 bg-white" placeholder="1" value="1" required oninput="calculateTxTotalIDR()">
              </div>

              <div>
                <label class="form-label">Total IDR</label>
                <input type="text" id="tx-total-idr-display" class="form-control font-extrabold text-emerald-700 bg-slate-100" readonly value="Rp 0">
              </div>
            </div>
            <p class="text-[11px] text-slate-500 mt-1">Total IDR = Nominal × Kurs (dicatat otomatis ke Neraca Saldo)</p>
          </div>

          <!-- 3. Tanggal Transaksi (Tunggal vs Rentang) -->
          <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 space-y-2">
            <div class="flex items-center justify-between">
              <span class="text-xs font-semibold text-slate-700">Tanggal Transaksi:</span>
              <div class="flex items-center space-x-3 text-xs">
                <label class="inline-flex items-center cursor-pointer">
                  <input type="radio" name="tx-date-mode" value="single" checked onchange="toggleDateRangeMode(false)" class="mr-1">
                  Tanggal Tunggal
                </label>
                <label class="inline-flex items-center cursor-pointer">
                  <input type="radio" name="tx-date-mode" value="range" onchange="toggleDateRangeMode(true)" class="mr-1">
                  Rentang Tanggal (Range, misal 1-3 Nov)
                </label>
              </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
              <div>
                <label class="form-label">Tanggal Mulai <span class="text-red-500">*</span></label>
                <input type="date" id="tx-date-start" class="form-control" required onchange="updateDateDisplayPreview()">
              </div>
              <div id="tx-date-end-container" class="hidden">
                <label class="form-label">Tanggal Selesai</label>
                <input type="date" id="tx-date-end" class="form-control" onchange="updateDateDisplayPreview()">
              </div>
              <div>
                <label class="form-label">Teks Tampilan Tanggal (Opsional)</label>
                <input type="text" id="tx-date-display" class="form-control" placeholder="Contoh: 1-3 Nov 2026">
              </div>
            </div>
          </div>

          <!-- 4. Deskripsi / Keterangan Transaksi -->
          <div class="form-group mb-0">
            <label class="form-label">Deskripsi / Keterangan Transaksi <span class="text-red-500">*</span></label>
            <input type="text" id="tx-description" class="form-control font-medium" placeholder="Keterangan transaksi (bisa diedit kapan saja walau sudah disimpan)" required>
          </div>

          <!-- 5. Dari Siapa & Untuk Siapa (Murni Ketikan Bebas / Text Input Tanpa Pilihan Datalist) -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            <div class="form-group mb-0">
              <label class="form-label">Dari Siapa (Sumber Dana)</label>
              <input type="text" id="tx-from-party" class="form-control" placeholder="Ketik nama pihak asal / sumber dana...">
            </div>
            <div class="form-group mb-0">
              <label class="form-label">Untuk Siapa (Penerima / Alokasi Dana) <span class="text-red-500">*</span></label>
              <input type="text" id="tx-to-party" class="form-control" placeholder="Ketik nama penerima / peruntukan..." required>
            </div>
          </div>

          <!-- 6. Kategori & Catatan -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            <div class="form-group mb-0">
              <label class="form-label">Kategori Transaksi</label>
              <select id="tx-category" class="form-control">
              </select>
            </div>
            <div class="form-group mb-0">
              <label class="form-label">Catatan Tambahan (Opsional)</label>
              <input type="text" id="tx-notes" class="form-control" placeholder="Nomor referensi, berita transfer, dsb.">
            </div>
          </div>

        </div>
        <div class="modal-footer">
          <button type="button" onclick="closeModal('modal-transaction')" class="btn btn-secondary">Batal</button>
          <button type="submit" id="btn-save-tx" class="btn btn-primary">Simpan Transaksi</button>
        </div>
      </form>
    </div>
  </div>


  <!-- 2. MODAL EDIT KETERANGAN CEPAT (INLINE EDIT SUPPORT) -->
  <div id="modal-quick-edit" class="modal-backdrop">
    <div class="modal-dialog">
      <div class="modal-header">
        <h3 class="font-bold text-slate-900 text-sm">Edit Keterangan & Catatan Transaksi</h3>
        <button onclick="closeModal('modal-quick-edit')" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
      </div>
      <form id="form-quick-edit" onsubmit="submitQuickEdit(event)">
        <div class="modal-body space-y-4">
          <input type="hidden" id="quick-edit-tx-id">
          <div>
            <label class="form-label">Keterangan / Deskripsi Transaksi</label>
            <input type="text" id="quick-edit-description" class="form-control font-medium" required>
          </div>
          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="form-label">Dari Siapa</label>
              <input type="text" id="quick-edit-from" class="form-control">
            </div>
            <div>
              <label class="form-label">Untuk Siapa</label>
              <input type="text" id="quick-edit-to" class="form-control">
            </div>
          </div>
          <div>
            <label class="form-label">Catatan</label>
            <textarea id="quick-edit-notes" class="form-control text-xs" rows="2"></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" onclick="closeModal('modal-quick-edit')" class="btn btn-secondary">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>


  <!-- 3. MODAL UPLOAD DOKUMEN PT PERBULAN -->
  <div id="modal-upload-doc" class="modal-backdrop">
    <div class="modal-dialog">
      <div class="modal-header">
        <h3 class="font-bold text-slate-900 text-sm">Upload Dokumen PT Perbulan</h3>
        <button onclick="closeModal('modal-upload-doc')" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
      </div>
      <form id="form-upload-doc" onsubmit="submitUploadDocument(event)">
        <div class="modal-body space-y-4">
          <div>
            <label class="form-label">Pilih Perusahaan / PT <span class="text-red-500">*</span></label>
            <select id="upload-doc-company-id" class="form-control" required>
            </select>
          </div>

          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="form-label">Tahun <span class="text-red-500">*</span></label>
              <input type="number" id="upload-doc-year" class="form-control font-bold" value="2026" required>
            </div>
            <div>
              <label class="form-label">Bulan <span class="text-red-500">*</span></label>
              <select id="upload-doc-month" class="form-control font-bold" required>
                <option value="1">1 - Januari</option>
                <option value="2">2 - Februari</option>
                <option value="3">3 - Maret</option>
                <option value="4">4 - April</option>
                <option value="5">5 - Mei</option>
                <option value="6">6 - Juni</option>
                <option value="7">7 - Juli</option>
                <option value="8">8 - Agustus</option>
                <option value="9">9 - September</option>
                <option value="10" selected>10 - Oktober</option>
                <option value="11">11 - November</option>
                <option value="12">12 - Desember</option>
              </select>
            </div>
          </div>

          <div>
            <label class="form-label">Judul Dokumen <span class="text-red-500">*</span></label>
            <input type="text" id="upload-doc-title" class="form-control" placeholder="Contoh: Rekening Koran Mandiri Oktober 2026" required>
          </div>

          <div>
            <label class="form-label">Kategori Dokumen</label>
            <select id="upload-doc-category" class="form-control">
              <option value="Rekening Koran">Rekening Koran Bank</option>
              <option value="Laporan Pajak">Laporan Pajak (e-Filing / NTPN)</option>
              <option value="Laporan Keuangan">Laporan Keuangan (Neraca / Laba Rugi)</option>
              <option value="Bukti Transaksi">Bukti Transaksi / Invoice</option>
              <option value="Lain-lain">Lain-lain</option>
            </select>
          </div>

          <div>
            <label class="form-label">Pilih File Dokumen <span class="text-red-500">*</span></label>
            <input type="file" id="upload-doc-file" class="form-control py-2 text-xs" accept=".pdf,.xlsx,.xls,.docx,.doc,.png,.jpg,.jpeg,.webp,.csv" required>
            <span class="form-hint">Format bebas yang didukung: PDF, Excel, Word, PNG, JPG.</span>
          </div>

          <div>
            <label class="form-label">Catatan Tambahan</label>
            <textarea id="upload-doc-notes" class="form-control text-xs" rows="2" placeholder="Catatan status verifikasi atau kelengkapan berkas..."></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" onclick="closeModal('modal-upload-doc')" class="btn btn-secondary">Batal</button>
          <button type="submit" id="btn-submit-doc" class="btn btn-primary">Unggah Dokumen</button>
        </div>
      </form>
    </div>
  </div>


  <!-- 4. MODAL PREVIEW DOKUMEN (INLINE PREVIEW) -->
  <div id="modal-preview-doc" class="modal-backdrop">
    <div class="modal-dialog modal-lg h-[85vh]">
      <div class="modal-header">
        <h3 id="preview-doc-title" class="font-bold text-slate-900 text-sm">Preview Dokumen</h3>
        <button onclick="closeModal('modal-preview-doc')" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
      </div>
      <div class="modal-body p-0 flex-1 bg-slate-100 flex items-center justify-center overflow-hidden">
        <iframe id="preview-doc-frame" class="w-full h-full border-0 hidden"></iframe>
        <img id="preview-doc-image" class="max-w-full max-h-full object-contain hidden p-4" alt="Preview">
        <div id="preview-doc-fallback" class="hidden text-center p-8 space-y-4">
          <p class="text-sm text-slate-600">Dokumen jenis ini tidak dapat dipratinjau langsung di browser (contoh: Word atau Excel).</p>
          <a id="preview-doc-download-btn" href="#" class="btn btn-primary">Unduh File untuk Melihat</a>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" onclick="closeModal('modal-preview-doc')" class="btn btn-secondary">Tutup</button>
      </div>
    </div>
  </div>


  <!-- 5. MODAL ATUR HAK AKSES & EDIT USER (SUPERADMIN DYNAMIC RBAC) -->
  <div id="modal-user-permissions" class="modal-backdrop">
    <div class="modal-dialog modal-lg">
      <div class="modal-header">
        <div>
          <h3 class="font-bold text-slate-900 text-sm">Edit Pengguna & Hak Akses Dinamis</h3>
          <p id="perm-user-subtitle" class="text-xs text-slate-500">Edit profil, password, hak akses modul, dan izin operasional</p>
        </div>
        <button onclick="closeModal('modal-user-permissions')" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
      </div>
      <form id="form-user-permissions" onsubmit="submitUserPermissions(event)">
        <div class="modal-body space-y-4">
          <input type="hidden" id="perm-user-id">

          <!-- Profil Pengguna -->
          <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200 space-y-3">
            <span class="font-bold text-xs text-slate-900 block">Profil & Akun Pengguna:</span>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
              <div>
                <label class="form-label text-[11px] font-semibold text-slate-700">Username <span class="text-red-500">*</span></label>
                <input type="text" id="perm-user-username" class="form-control text-xs font-semibold" required>
              </div>
              <div>
                <label class="form-label text-[11px] font-semibold text-slate-700">Nama Lengkap <span class="text-red-500">*</span></label>
                <input type="text" id="perm-user-fullname" class="form-control text-xs" required>
              </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
              <div>
                <label class="form-label text-[11px] font-semibold text-slate-700">Password Baru</label>
                <input type="text" id="perm-user-password" class="form-control text-xs font-mono" placeholder="Kosongkan jika tetap">
              </div>
              <div>
                <label class="form-label text-[11px] font-semibold text-slate-700">Role / Hak Level</label>
                <select id="perm-user-role" class="form-control text-xs font-medium">
                  <option value="user">User Biasa</option>
                  <option value="superadmin">Superadmin</option>
                </select>
              </div>
              <div>
                <label class="form-label text-[11px] font-semibold text-slate-700">Status Akun</label>
                <select id="perm-user-status" class="form-control text-xs font-medium">
                  <option value="1">Aktif</option>
                  <option value="0">Nonaktif</option>
                </select>
              </div>
            </div>
          </div>

          <!-- Hak Akses Menu Aplikasi (Centang Menu Dinamis) -->
          <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200 space-y-3">
            <div class="flex items-center justify-between">
              <div>
                <span class="font-bold text-xs text-slate-900 block">Hak Akses Menu Navigasi:</span>
                <span class="text-[11px] text-slate-500">Centang menu yang boleh diakses dan dimunculkan untuk user ini</span>
              </div>
              <div class="flex items-center space-x-2">
                <button type="button" onclick="toggleAllUserMenuPerms(true)" class="text-[11px] text-blue-600 hover:underline font-semibold">Pilih Semua</button>
                <span class="text-slate-300">|</span>
                <button type="button" onclick="toggleAllUserMenuPerms(false)" class="text-[11px] text-slate-500 hover:underline">Hapus Semua</button>
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-xs">
              <label class="flex items-center space-x-2.5 p-2 bg-white rounded-lg border border-slate-200 cursor-pointer hover:border-blue-400">
                <input type="checkbox" id="perm-can-pribadi" class="rounded text-blue-600 w-4 h-4">
                <div class="flex flex-col">
                  <span class="font-semibold text-slate-800">1. Menu Pribadi</span>
                  <span class="text-[10px] text-slate-400">Rekening koran, neraca & harta pribadi</span>
                </div>
              </label>

              <label class="flex items-center space-x-2.5 p-2 bg-white rounded-lg border border-slate-200 cursor-pointer hover:border-indigo-400">
                <input type="checkbox" id="perm-can-perusahaan" class="rounded text-indigo-600 w-4 h-4">
                <div class="flex flex-col">
                  <span class="font-semibold text-slate-800">2. Menu Perusahaan</span>
                  <span class="text-[10px] text-slate-400">Rekening koran & neraca PT konsolidasi</span>
                </div>
              </label>

              <label class="flex items-center space-x-2.5 p-2 bg-white rounded-lg border border-slate-200 cursor-pointer hover:border-amber-400">
                <input type="checkbox" id="perm-can-pt-perbulan" class="rounded text-amber-600 w-4 h-4">
                <div class="flex flex-col">
                  <span class="font-semibold text-slate-800">3. Menu PT Perbulan</span>
                  <span class="text-[10px] text-slate-400">Upload & arsip berkas bulanan PT</span>
                </div>
              </label>

              <label class="flex items-center space-x-2.5 p-2 bg-white rounded-lg border border-slate-200 cursor-pointer hover:border-emerald-400">
                <input type="checkbox" id="perm-can-loans" class="rounded text-emerald-600 w-4 h-4">
                <div class="flex flex-col">
                  <span class="font-semibold text-slate-800">4. Menu Cicilan & Piutang</span>
                  <span class="text-[10px] text-slate-400">Skema ATS, ELI & rekap piutang</span>
                </div>
              </label>

              <label class="flex items-center space-x-2.5 p-2 bg-white rounded-lg border border-slate-200 cursor-pointer hover:border-purple-400">
                <input type="checkbox" id="perm-can-saham" class="rounded text-purple-600 w-4 h-4">
                <div class="flex flex-col">
                  <span class="font-semibold text-slate-800">5. Menu Saham & Modal</span>
                  <span class="text-[10px] text-slate-400">Struktur kepemilikan modal & saham PT</span>
                </div>
              </label>

              <label class="flex items-center space-x-2.5 p-2 bg-white rounded-lg border border-slate-200 cursor-pointer hover:border-cyan-400">
                <input type="checkbox" id="perm-can-master" class="rounded text-cyan-600 w-4 h-4">
                <div class="flex flex-col">
                  <span class="font-semibold text-slate-800">6. Menu Data Master</span>
                  <span class="text-[10px] text-slate-400">Akun bank, kategori, kurs & entitas PT</span>
                </div>
              </label>

              <label class="flex items-center space-x-2.5 p-2 bg-white rounded-lg border border-slate-200 cursor-pointer hover:border-rose-400 sm:col-span-2">
                <input type="checkbox" id="perm-can-users" class="rounded text-rose-600 w-4 h-4">
                <div class="flex flex-col">
                  <span class="font-semibold text-slate-800">7. Menu Kelola Pengguna</span>
                  <span class="text-[10px] text-slate-400">Kelola akun, password & hak akses user</span>
                </div>
              </label>
            </div>
          </div>

          <!-- Cakupan Entitas (Opsional) -->
          <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 space-y-2 text-xs">
            <span class="font-bold text-slate-800 block">Cakupan Data Profil / Perusahaan:</span>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <span class="text-slate-500 block mb-1">Cakupan Profil Pribadi:</span>
                <select id="perm-pribadi-ids" class="form-control text-xs">
                  <option value="*">Semua Profil Pribadi</option>
                </select>
              </div>
              <div>
                <span class="text-slate-500 block mb-1">Cakupan Entitas Perusahaan:</span>
                <select id="perm-company-ids" class="form-control text-xs">
                  <option value="*">Semua Perusahaan (Holding & Seluruh Anak PT)</option>
                </select>
              </div>
            </div>
          </div>

          <!-- Operational Permissions: Edit & Hapus Transaksi -->
          <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 space-y-2">
            <span class="font-bold text-xs text-slate-900 block">Izin Operasional Data:</span>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
              <label class="flex items-center space-x-2 cursor-pointer">
                <input type="checkbox" id="perm-can-edit" class="rounded text-blue-600">
                <span>Boleh Edit Keterangan Transaksi</span>
              </label>
              <label class="flex items-center space-x-2 cursor-pointer">
                <input type="checkbox" id="perm-can-delete" class="rounded text-red-600">
                <span class="text-red-700 font-medium">Boleh Hapus Data Transaksi</span>
              </label>
            </div>
          </div>

        </div>
        <div class="modal-footer">
          <button type="button" onclick="closeModal('modal-user-permissions')" class="btn btn-secondary">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan Perubahan Pengguna</button>
        </div>
      </form>
    </div>
  </div>


  <!-- 6. MODAL TAMBAH USER BARU -->
  <div id="modal-create-user" class="modal-backdrop">
    <div class="modal-dialog modal-lg">
      <div class="modal-header">
        <h3 class="font-bold text-slate-900 text-sm">Tambah Pengguna Baru & Atur Menu</h3>
        <button onclick="closeModal('modal-create-user')" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
      </div>
      <form id="form-create-user" onsubmit="submitCreateUser(event)">
        <div class="modal-body space-y-4">
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
            <div>
              <label class="form-label font-semibold">Username <span class="text-red-500">*</span></label>
              <input type="text" id="new-user-username" class="form-control" required placeholder="Contoh: user_a">
            </div>
            <div>
              <label class="form-label font-semibold">Nama Lengkap <span class="text-red-500">*</span></label>
              <input type="text" id="new-user-fullname" class="form-control" required placeholder="Contoh: Staff PT Perbulan">
            </div>
          </div>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
            <div>
              <label class="form-label font-semibold">Password Awal <span class="text-red-500">*</span></label>
              <input type="password" id="new-user-password" class="form-control" required placeholder="Minimal 4 karakter">
            </div>
            <div>
              <label class="form-label font-semibold">Role Pengguna</label>
              <select id="new-user-role" class="form-control">
                <option value="user">User Biasa (Menu Sesuai Centang)</option>
                <option value="superadmin">Superadmin (Akses Penuh Seluruh Menu)</option>
              </select>
            </div>
          </div>

          <!-- Hak Akses Menu Centang untuk User Baru -->
          <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200 space-y-2.5">
            <div class="flex items-center justify-between">
              <div>
                <span class="font-bold text-xs text-slate-900 block">Pilih Menu yang Boleh Diakses:</span>
                <span class="text-[11px] text-slate-500">Centang menu yang ingin dimunculkan untuk user baru ini</span>
              </div>
              <div class="flex items-center space-x-2">
                <button type="button" onclick="toggleNewUserMenuPerms(true)" class="text-[11px] text-blue-600 hover:underline font-semibold">Pilih Semua</button>
                <span class="text-slate-300">|</span>
                <button type="button" onclick="toggleNewUserMenuPerms(false)" class="text-[11px] text-slate-500 hover:underline">Hapus Semua</button>
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
              <label class="flex items-center space-x-2 p-2 bg-white rounded-lg border border-slate-200 cursor-pointer">
                <input type="checkbox" id="new-perm-can-pribadi" class="rounded text-blue-600 w-4 h-4" checked>
                <span class="font-medium text-slate-800">1. Menu Pribadi</span>
              </label>

              <label class="flex items-center space-x-2 p-2 bg-white rounded-lg border border-slate-200 cursor-pointer">
                <input type="checkbox" id="new-perm-can-perusahaan" class="rounded text-indigo-600 w-4 h-4" checked>
                <span class="font-medium text-slate-800">2. Menu Perusahaan</span>
              </label>

              <label class="flex items-center space-x-2 p-2 bg-white rounded-lg border border-slate-200 cursor-pointer">
                <input type="checkbox" id="new-perm-can-pt-perbulan" class="rounded text-amber-600 w-4 h-4" checked>
                <span class="font-medium text-slate-800">3. Menu PT Perbulan</span>
              </label>

              <label class="flex items-center space-x-2 p-2 bg-white rounded-lg border border-slate-200 cursor-pointer">
                <input type="checkbox" id="new-perm-can-loans" class="rounded text-emerald-600 w-4 h-4" checked>
                <span class="font-medium text-slate-800">4. Menu Cicilan & Piutang</span>
              </label>

              <label class="flex items-center space-x-2 p-2 bg-white rounded-lg border border-slate-200 cursor-pointer">
                <input type="checkbox" id="new-perm-can-saham" class="rounded text-purple-600 w-4 h-4" checked>
                <span class="font-medium text-slate-800">5. Menu Saham & Modal</span>
              </label>

              <label class="flex items-center space-x-2 p-2 bg-white rounded-lg border border-slate-200 cursor-pointer">
                <input type="checkbox" id="new-perm-can-master" class="rounded text-cyan-600 w-4 h-4">
                <span class="font-medium text-slate-800">6. Menu Data Master</span>
              </label>

              <label class="flex items-center space-x-2 p-2 bg-white rounded-lg border border-slate-200 cursor-pointer sm:col-span-2">
                <input type="checkbox" id="new-perm-can-users" class="rounded text-rose-600 w-4 h-4">
                <span class="font-medium text-slate-800">7. Menu Kelola Pengguna</span>
              </label>
            </div>
          </div>

        </div>
        <div class="modal-footer">
          <button type="button" onclick="closeModal('modal-create-user')" class="btn btn-secondary">Batal</button>
          <button type="submit" class="btn btn-primary">Buat User</button>
        </div>
      </form>
    </div>
  </div>


  <!-- MODAL SAHAM: TAMBAH / EDIT PEMEGANG SAHAM & STRUKTUR MODAL -->
  <div id="modal-shareholder" class="modal-backdrop">
    <div class="modal-dialog modal-lg">
      <div class="modal-header">
        <h3 id="modal-shareholder-title" class="font-bold text-slate-900 text-sm">Tambah Data Pemegang Saham</h3>
        <button onclick="closeModal('modal-shareholder')" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
      </div>
      <form id="form-shareholder" onsubmit="submitShareholder(event)">
        <input type="hidden" id="sh-id">
        <div class="modal-body space-y-4">
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
            <div>
              <label class="form-label font-semibold">Nama Perusahaan / PT <span class="text-red-500">*</span></label>
              <input type="text" id="sh-company-name" list="sh-company-list" class="form-control" placeholder="Contoh: PT. CENTERCOURT KLUB PADELINDO" required>
              <datalist id="sh-company-list">
              </datalist>
            </div>
            <div>
              <label class="form-label font-semibold">Nama Pemegang Saham <span class="text-red-500">*</span></label>
              <input type="text" id="sh-shareholder-name" class="form-control" placeholder="Contoh: PT. GLOBAL CENTERCOURT SPORTINDO" required>
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
            <div>
              <label class="form-label font-semibold">Jabatan</label>
              <input type="text" id="sh-position" class="form-control" placeholder="Contoh: DIREKTUR UTAMA / PEMEGANG SAHAM">
            </div>
            <div>
              <label class="form-label font-semibold">Persentase Kepemilikan (%) <span class="text-red-500">*</span></label>
              <input type="number" step="0.01" min="0" max="100" id="sh-ownership-pct" class="form-control font-bold text-blue-700" placeholder="Contoh: 90" required>
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
            <div>
              <label class="form-label font-semibold">Modal Dasar (Rp)</label>
              <input type="number" step="1" min="0" id="sh-authorized-capital" class="form-control font-mono" placeholder="0">
            </div>
            <div>
              <label class="form-label font-semibold">Modal Disetor (Rp)</label>
              <input type="number" step="1" min="0" id="sh-paid-up-capital" class="form-control font-mono font-semibold" placeholder="0">
            </div>
            <div>
              <label class="form-label font-semibold">Jumlah Lembar Saham</label>
              <input type="number" step="1" min="0" id="sh-shares-count" class="form-control font-mono" placeholder="0">
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
            <div>
              <label class="form-label font-semibold">Piutang Pemegang Saham (Rp)</label>
              <input type="number" step="1" min="0" id="sh-receivable-amount" class="form-control font-mono text-amber-700" placeholder="0">
            </div>
            <div>
              <label class="form-label font-semibold">Modal Belum Diaktekan (Rp)</label>
              <input type="number" step="1" min="0" id="sh-pending-deed-capital" class="form-control font-mono text-indigo-700" placeholder="0">
            </div>
            <div>
              <label class="form-label font-semibold">Total Nilai Kepemilikan (Rp)</label>
              <input type="number" step="1" min="0" id="sh-total-investment" class="form-control font-mono font-bold text-blue-900 bg-blue-50/50" placeholder="Otomatis jika kosong">
            </div>
          </div>

          <div class="text-xs">
            <label class="form-label font-semibold">Catatan / Keterangan</label>
            <input type="text" id="sh-notes" class="form-control" placeholder="Nomor akta atau keterangan opsional">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" onclick="closeModal('modal-shareholder')" class="btn btn-secondary">Batal</button>
          <button type="submit" id="btn-sh-submit" class="btn btn-primary">Simpan Pemegang Saham</button>
        </div>
      </form>
    </div>
  </div>


  <!-- 7. MODAL MASTER: TAMBAH / EDIT AKUN BANK & SALDO AWAL -->
  <div id="modal-add-bank" class="modal-backdrop">
    <div class="modal-dialog">
      <div class="modal-header">
        <h3 id="modal-bank-title" class="font-bold text-slate-900 text-sm">Tambah Akun Bank Baru</h3>
        <button onclick="closeModal('modal-add-bank')" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
      </div>
      <form id="form-add-bank" onsubmit="submitAddBank(event)">
        <input type="hidden" id="edit-bank-id" value="">
        <div class="modal-body space-y-4">
          <div>
            <label class="form-label">Tipe Entitas Akun <span class="text-red-500">*</span></label>
            <select id="new-bank-entity-type" class="form-control" onchange="toggleBankEntityOwnerFields()" required>
              <option value="pribadi">Pribadi</option>
              <option value="perusahaan">Perusahaan</option>
            </select>
          </div>

          <div id="new-bank-profile-container">
            <label class="form-label">Pemilik Profil Pribadi <span class="text-red-500">*</span></label>
            <select id="new-bank-profile-id" class="form-control">
            </select>
          </div>

          <div id="new-bank-company-container" class="hidden">
            <label class="form-label">Perusahaan / PT Pemilik <span class="text-red-500">*</span></label>
            <select id="new-bank-company-id" class="form-control">
            </select>
          </div>

          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="form-label">Nama Bank (Multi-Nasional) <span class="text-red-500">*</span></label>
              <input type="text" id="new-bank-name" class="form-control" placeholder="OCBC, HSBC, DBS, BCA, dll." required>
            </div>
            <div>
              <label class="form-label">Nomor Rekening <span class="text-red-500">*</span></label>
              <input type="text" id="new-bank-account-num" class="form-control" placeholder="123-456-7890" required>
            </div>
          </div>

          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="form-label">Nama Pemilik di Rekening <span class="text-red-500">*</span></label>
              <input type="text" id="new-bank-account-name" class="form-control" placeholder="ENDANG HARTANTI" required>
            </div>
            <div>
              <label class="form-label">Mata Uang Bawaan</label>
              <select id="new-bank-currency" class="form-control font-bold">
              </select>
            </div>
          </div>

          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="form-label">Kategori Rekening</label>
              <select id="new-bank-category" class="form-control">
                <option value="tabungan">Tabungan (Savings)</option>
                <option value="deposito">Deposito (Time Deposit)</option>
                <option value="kartu_kredit">Kartu Kredit / Pinjaman</option>
                <option value="investasi">Bancassurance / Investasi</option>
              </select>
            </div>
            <div>
              <label class="form-label font-bold text-blue-700">Saldo Awal (Buka Buku) <span class="text-red-500">*</span></label>
              <input type="number" step="any" id="new-bank-initial-bal" class="form-control font-extrabold text-blue-800 bg-blue-50/50 border-blue-200" value="0" required>
            </div>
          </div>

          <div>
            <label class="form-label">Catatan / Cabang</label>
            <input type="text" id="new-bank-notes" class="form-control" placeholder="Cabang Surabaya Manyar / Premier">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" onclick="closeModal('modal-add-bank')" class="btn btn-secondary">Batal</button>
          <button type="submit" id="btn-save-bank" class="btn btn-primary">Simpan Akun Bank</button>
        </div>
      </form>
    </div>
  </div>


  <!-- 9. MODAL MASTER: TAMBAH / EDIT PERUSAHAAN / ANAK PT -->
  <div id="modal-add-company" class="modal-backdrop">
    <div class="modal-dialog">
      <div class="modal-header">
        <h3 id="modal-company-title" class="font-bold text-slate-900 text-sm">Tambah Perusahaan (Induk / Anak PT)</h3>
        <button onclick="closeModal('modal-add-company')" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
      </div>
      <form id="form-add-company" onsubmit="submitAddCompany(event)">
        <input type="hidden" id="edit-company-id">
        <div class="modal-body space-y-4">
          <div>
            <label class="form-label">Nama Perusahaan <span class="text-red-500">*</span></label>
            <input type="text" id="new-company-name" class="form-control" placeholder="PT Surya Nusantara..." required>
          </div>
          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="form-label">Kode Singkatan</label>
              <input type="text" id="new-company-code" class="form-control" placeholder="SNH-HOLDING">
            </div>
            <div>
              <label class="form-label">Perusahaan Induk (Holding)</label>
              <select id="new-company-parent-id" class="form-control">
                <option value="">-- Tidak Ada (Perusahaan Induk / Mandiri) --</option>
              </select>
              <span class="form-hint">Kosongkan jika ini adalah Holding Induk.</span>
            </div>
          </div>
          <div>
            <label class="form-label">NPWP</label>
            <input type="text" id="new-company-npwp" class="form-control" placeholder="01.234.567.8-012.000">
          </div>
          <div>
            <label class="form-label">Alamat Kantor</label>
            <textarea id="new-company-address" class="form-control text-xs" rows="2"></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" onclick="closeModal('modal-add-company')" class="btn btn-secondary">Batal</button>
          <button type="submit" id="btn-save-company" class="btn btn-primary">Simpan Perusahaan</button>
        </div>
      </form>
    </div>
  </div>

  <!-- 9B. MODAL MASTER: TAMBAH / EDIT KATEGORI TRANSAKSI -->
  <div id="modal-add-category" class="modal-backdrop">
    <div class="modal-dialog">
      <div class="modal-header">
        <h3 id="modal-category-title" class="font-bold text-slate-900 text-sm">Tambah Kategori Transaksi</h3>
        <button onclick="closeModal('modal-add-category')" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
      </div>
      <form id="form-add-category" onsubmit="submitAddCategory(event)">
        <input type="hidden" id="edit-category-id">
        <div class="modal-body space-y-4">
          <div>
            <label class="form-label">Nama Kategori <span class="text-red-500">*</span></label>
            <input type="text" id="new-cat-name" class="form-control font-semibold" placeholder="Contoh: Operasional Usaha, Gaji & Honor, Dividen..." required>
          </div>
          <div>
            <label class="form-label">Tipe Aliran Mutasi <span class="text-red-500">*</span></label>
            <select id="new-cat-type" class="form-control">
              <option value="all">Semua (Debet & Kredit)</option>
              <option value="debet">Hanya Debet (Pengeluaran)</option>
              <option value="kredit">Hanya Kredit (Pemasukan)</option>
            </select>
          </div>
          <div>
            <label class="form-label">Warna Label</label>
            <div class="flex items-center space-x-3">
              <input type="color" id="new-cat-color" class="h-9 w-16 p-1 rounded border border-slate-300 cursor-pointer" value="#3b82f6">
              <span class="text-xs text-slate-500">Pilih warna penanda kategori pada tabel</span>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" onclick="closeModal('modal-add-category')" class="btn btn-secondary">Batal</button>
          <button type="submit" id="btn-save-category" class="btn btn-primary">Simpan Kategori</button>
        </div>
      </form>
    </div>
  </div>

  <!-- 9C. MODAL MASTER: TAMBAH / EDIT MATA UANG & KURS -->
  <div id="modal-add-currency" class="modal-backdrop">
    <div class="modal-dialog">
      <div class="modal-header">
        <h3 id="modal-currency-title" class="font-bold text-slate-900 text-sm">Tambah / Update Mata Uang & Kurs</h3>
        <button onclick="closeModal('modal-add-currency')" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
      </div>
      <form id="form-add-currency" onsubmit="submitAddCurrency(event)">
        <input type="hidden" id="edit-currency-is-edit" value="0">
        <div class="modal-body space-y-4">
          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="form-label">Kode Valas <span class="text-red-500">*</span></label>
              <input type="text" id="new-curr-code" class="form-control font-mono font-bold uppercase" placeholder="USD, SGD, EUR..." required maxlength="5">
            </div>
            <div>
              <label class="form-label">Simbol Mata Uang <span class="text-red-500">*</span></label>
              <input type="text" id="new-curr-symbol" class="form-control font-mono" placeholder="$, S$, €, Rp" required>
            </div>
          </div>
          <div>
            <label class="form-label">Nama Mata Uang <span class="text-red-500">*</span></label>
            <input type="text" id="new-curr-name" class="form-control" placeholder="US Dollar, Singapore Dollar..." required>
          </div>
          <div>
            <label class="form-label">Kurs Default ke IDR <span class="text-red-500">*</span></label>
            <input type="number" step="any" id="new-curr-rate" class="form-control font-bold text-blue-700" placeholder="Contoh: 16250" required>
            <span class="text-[11px] text-slate-500 mt-0.5 block">Kurs ini akan digunakan sebagai nilai acuan otomatis saat input transaksi valas.</span>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" onclick="closeModal('modal-add-currency')" class="btn btn-secondary">Batal</button>
          <button type="submit" id="btn-save-currency" class="btn btn-primary">Simpan Mata Uang</button>
        </div>
      </form>
    </div>
  </div>

  <!-- 10. MODAL CATAT PEMBAYARAN POKOK ELI (REALTIME BUNGA & PPH 23) -->
  <div id="modal-eli-payment" class="modal-backdrop">
    <div class="modal-dialog modal-md">
      <div class="modal-header">
        <div>
          <h3 class="text-base font-bold text-slate-900">Catat Pembayaran Pokok & Bunga (Skema ELI)</h3>
          <p class="text-xs text-slate-500">Bunga berjalan (6.1%/thn) dan PPh 23 (15%) dihitung otomatis berdasarkan hari</p>
        </div>
        <button onclick="closeModal('modal-eli-payment')" class="text-slate-400 hover:text-slate-600 text-lg font-bold">&times;</button>
      </div>
      <form id="form-eli-payment" onsubmit="submitEliPayment(event)">
        <div class="modal-body space-y-4">
          <div>
            <label class="form-label">Pinjaman ELI Terkait</label>
            <select id="eli-pay-loan-id" class="form-control font-semibold" onchange="recalcEliLivePreview()">
            </select>
          </div>

          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="form-label">Tanggal Pembayaran</label>
              <input type="date" id="eli-pay-date" class="form-control" required onchange="recalcEliLivePreview()">
            </div>
            <div>
              <label class="form-label">Nominal Pokok Disetor (Rp)</label>
              <input type="number" step="0.01" id="eli-pay-principal" class="form-control font-mono font-bold text-blue-700" placeholder="0" required oninput="recalcEliLivePreview()">
            </div>
          </div>

          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="form-label">Dari Rekening (Asal)</label>
              <input type="text" id="eli-pay-from-account" class="form-control" placeholder="MANDIRI PT. ELI">
            </div>
            <div>
              <label class="form-label">Ke Rekening (Tujuan)</label>
              <input type="text" id="eli-pay-to-account" class="form-control" placeholder="MAYBANK WI">
            </div>
          </div>

          <div>
            <label class="form-label">Catatan / Keterangan</label>
            <input type="text" id="eli-pay-notes" class="form-control" placeholder="Pembayaran termin pokok...">
          </div>

          <!-- Live Calculation Preview Box -->
          <div class="p-3.5 bg-slate-50 border border-slate-200 rounded-xl space-y-2 text-xs">
            <span class="font-bold text-slate-700 block text-[11px] uppercase tracking-wider">Estimasi Kalkulasi Otomatis:</span>
            <div class="grid grid-cols-2 gap-2 text-slate-600">
              <div>Hari Berjalan: <span id="eli-prev-days" class="font-bold text-slate-800">0 hari</span></div>
              <div>Bunga Gross (6.1%): <span id="eli-prev-bunga" class="font-bold text-indigo-700">Rp 0</span></div>
              <div>PPh 23 (-15%): <span id="eli-prev-pph" class="font-bold text-red-600">Rp 0</span></div>
              <div>Setoran Bunga Bersih: <span id="eli-prev-setor" class="font-bold text-emerald-700">Rp 0</span></div>
            </div>
            <div class="pt-2 border-t border-slate-200 flex justify-between font-bold text-slate-900">
              <span>Total Dibayar (Pokok + Bunga):</span>
              <span id="eli-prev-total" class="text-blue-700 font-mono">Rp 0</span>
            </div>
            <div class="flex justify-between text-[11px] text-slate-500">
              <span>Sisa Pokok Setelah Bayar:</span>
              <span id="eli-prev-outstanding" class="font-bold text-amber-700 font-mono">Rp 0</span>
            </div>
            <p id="eli-prev-settled-info" class="text-[11px] text-emerald-700 font-medium hidden">
              Pokok lunas: tidak ada bunga pokok berjalan setelah pelunasan ini.
            </p>
          </div>

        </div>
        <div class="modal-footer">
          <button type="button" onclick="closeModal('modal-eli-payment')" class="btn btn-secondary">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan & Hitung Bunga</button>
        </div>
      </form>
    </div>
  </div>

  <!-- 11. MODAL TAMBAH FASILITAS PINJAMAN BARU -->
  <div id="modal-new-loan" class="modal-backdrop">
    <div class="modal-dialog modal-md">
      <div class="modal-header">
        <div>
          <h3 class="text-base font-bold text-slate-900">Buat Fasilitas Pinjaman / Piutang Baru</h3>
          <p class="text-xs text-slate-500">Pilih skema ATS (Jadwal Terjadwal) atau ELI (Bunga Berjalan Bertahap)</p>
        </div>
        <button onclick="closeModal('modal-new-loan')" class="text-slate-400 hover:text-slate-600 text-lg font-bold">&times;</button>
      </div>
      <form id="form-new-loan" onsubmit="submitNewLoan(event)">
        <div class="modal-body space-y-3">
          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="form-label">Skema Pinjaman</label>
              <select id="new-loan-type" class="form-control font-semibold" onchange="toggleNewLoanFields()">
                <option value="ats_fixed">ATS (Jadwal Cicilan Tetap)</option>
                <option value="eli_accrual">ELI (Bunga Berjalan)</option>
                <option value="general">Pinjaman / Piutang Umum</option>
              </select>
            </div>
            <div>
              <label class="form-label">Kode Singkatan</label>
              <input type="text" id="new-loan-code" class="form-control" placeholder="ATS-5M atau ELI-OP">
            </div>
          </div>

          <div>
            <label class="form-label">Nama Peminjam / Entitas</label>
            <input type="text" id="new-loan-borrower" class="form-control font-semibold" placeholder="PT. Armada Tambang Sentosa" required>
          </div>

          <div>
            <label class="form-label">Pemberi Pinjaman / Rekening Penampung</label>
            <input type="text" id="new-loan-lender" class="form-control" placeholder="Wiwien Indarto / MYPD WI">
          </div>

          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="form-label">Plafon Pinjaman Pokok (Rp)</label>
              <input type="number" step="0.01" id="new-loan-principal" class="form-control font-mono font-bold" placeholder="5000000000" required>
            </div>
            <div>
              <label class="form-label">Tanggal Mulai / Pencairan</label>
              <input type="date" id="new-loan-start-date" class="form-control" required>
            </div>
          </div>

          <!-- ATS Specific Rates -->
          <div id="new-loan-ats-group" class="grid grid-cols-3 gap-2">
            <div>
              <label class="form-label">Bunga P / Bln</label>
              <input type="number" step="0.0001" id="new-loan-rate-p" class="form-control" value="0.005" placeholder="0.005 = 0.5%">
            </div>
            <div>
              <label class="form-label">Bunga NP / Bln</label>
              <input type="number" step="0.0001" id="new-loan-rate-np" class="form-control" value="0.01" placeholder="0.01 = 1%">
            </div>
            <div>
              <label class="form-label">Tenor (Bulan)</label>
              <input type="number" id="new-loan-tenor" class="form-control" value="16">
            </div>
          </div>

          <!-- ELI Specific Rates -->
          <div id="new-loan-eli-group" class="hidden grid grid-cols-2 gap-3">
            <div>
              <label class="form-label">Suku Bunga Per Tahun</label>
              <input type="number" step="0.0001" id="new-loan-annual-rate" class="form-control" value="0.061" placeholder="0.061 = 6.1%">
            </div>
            <div>
              <label class="form-label">Tarif PPh 23</label>
              <input type="number" step="0.01" id="new-loan-pph23-rate" class="form-control" value="0.15" placeholder="0.15 = 15%">
            </div>
          </div>

          <div id="new-loan-ats-auto-check" class="flex items-center space-x-2 pt-1">
            <input type="checkbox" id="new-loan-auto-schedule" class="rounded text-blue-600 focus:ring-blue-500" checked>
            <label for="new-loan-auto-schedule" class="text-xs text-slate-700 font-medium">
              Otomatis buatkan tabel jadwal cicilan bulanan (Bulan 1 s/d N)
            </label>
          </div>

          <div>
            <label class="form-label">Catatan Tambahan</label>
            <textarea id="new-loan-notes" class="form-control text-xs" rows="2"></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" onclick="closeModal('modal-new-loan')" class="btn btn-secondary">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan Pinjaman</button>
        </div>
      </form>
    </div>
  </div>

  <!-- 12. MODAL EDIT REALISASI CICILAN ATS (CEK & BUPOT PPH 23) -->
  <div id="modal-edit-installment" class="modal-backdrop">
    <div class="modal-dialog modal-md">
      <div class="modal-header">
        <div>
          <h3 class="text-base font-bold text-slate-900">Edit Realisasi Cicilan ATS</h3>
          <p class="text-xs text-slate-500">Input tanggal bayar, info cek giro, dan bukti potong PPh 23</p>
        </div>
        <button onclick="closeModal('modal-edit-installment')" class="text-slate-400 hover:text-slate-600 text-lg font-bold">&times;</button>
      </div>
      <form id="form-edit-installment" onsubmit="submitEditInstallment(event)">
        <input type="hidden" id="edit-installment-id">
        <div class="modal-body space-y-3">
          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="form-label">Tanggal Realisasi Bayar</label>
              <input type="date" id="edit-ins-payment-date" class="form-control">
            </div>
            <div>
              <label class="form-label">Rekening Penampung (P)</label>
              <input type="text" id="edit-ins-to-account" class="form-control" placeholder="MYPD WI">
            </div>
          </div>

          <div class="grid grid-cols-3 gap-2">
            <div>
              <label class="form-label">Tanggal Cek</label>
              <input type="date" id="edit-ins-check-date" class="form-control">
            </div>
            <div>
              <label class="form-label">Bank Cek</label>
              <input type="text" id="edit-ins-check-bank" class="form-control" placeholder="BCA / Mandiri">
            </div>
            <div>
              <label class="form-label">Nomor Cek</label>
              <input type="text" id="edit-ins-check-number" class="form-control" placeholder="CK-12345">
            </div>
          </div>

          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="form-label">Nomor Bukti Potong PPh 23</label>
              <input type="text" id="edit-ins-bupot-number" class="form-control font-mono" placeholder="2606N2TED">
            </div>
            <div>
              <label class="form-label">Tanggal Bukti Potong</label>
              <input type="date" id="edit-ins-bupot-date" class="form-control">
            </div>
          </div>

          <div>
            <label class="form-label">Catatan</label>
            <input type="text" id="edit-ins-notes" class="form-control" placeholder="Catatan transfer atau kliring...">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" onclick="closeModal('modal-edit-installment')" class="btn btn-secondary">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>

  <!-- 13. MODAL TAMBAH HARTA PROPERTI -->
  <div id="modal-add-property" class="modal-backdrop">
    <div class="modal-dialog modal-md">
      <div class="modal-header">
        <div>
          <h3 id="modal-property-title" class="text-base font-bold text-slate-900">Tambah Harta Properti (Tanah & Bangunan)</h3>
          <p class="text-xs text-slate-500">Pencatatan aset tanah, rumah, ruko, NOP PBB, dan nilai NJOPKP</p>
        </div>
        <button onclick="closeModal('modal-add-property')" class="text-slate-400 hover:text-slate-600 text-lg font-bold">&times;</button>
      </div>
      <form id="form-add-property" onsubmit="submitProperty(event)">
        <input type="hidden" id="prop-edit-id">
        <div class="modal-body space-y-3">
          <div>
            <label class="form-label">Keterangan Harta (Nama & Lokasi)</label>
            <input type="text" id="prop-name" class="form-control font-semibold" placeholder="RUMAH GRAHA FAMILI SS-23, SBY" required>
          </div>

          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="form-label">NOP (Nomor Objek Pajak)</label>
              <input type="text" id="prop-nop" class="form-control font-mono" placeholder="357802100200308490">
            </div>
            <div>
              <label class="form-label">Nilai NJOPKP (Rp)</label>
              <input type="number" step="0.01" id="prop-njopkp" class="form-control font-mono font-bold text-blue-700" placeholder="9916425000" required>
            </div>
          </div>

          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="form-label">Luas Tanah / Bumi (m²)</label>
              <input type="number" step="0.01" id="prop-land-area" class="form-control font-mono" placeholder="891">
            </div>
            <div>
              <label class="form-label">Luas Bangunan (m²)</label>
              <input type="number" step="0.01" id="prop-building-area" class="form-control font-mono" placeholder="648">
            </div>
          </div>

          <div>
            <label class="form-label">Informasi Pemilik (Atas Nama)</label>
            <input type="text" id="prop-owner" class="form-control font-semibold" placeholder="Wiwien Indarto atau Endang Hartanti" required>
          </div>

          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="form-label">Tahun Perolehan</label>
              <input type="number" id="prop-acquisition-year" class="form-control" placeholder="2018">
            </div>
            <div>
              <label class="form-label">Nilai Perolehan (Rp)</label>
              <input type="number" step="0.01" id="prop-acquisition-cost" class="form-control font-mono" placeholder="0">
            </div>
          </div>

          <div>
            <label class="form-label">Catatan Tambahan</label>
            <input type="text" id="prop-notes" class="form-control text-xs" placeholder="Catatan sertifikat, batas tanah...">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" onclick="closeModal('modal-add-property')" class="btn btn-secondary">Batal</button>
          <button type="submit" id="btn-save-property" class="btn btn-primary">Simpan Properti</button>
        </div>
      </form>
    </div>
  </div>

  <!-- 14. MODAL TAMBAH KENDARAAN PRIBADI -->
  <div id="modal-add-vehicle" class="modal-backdrop">
    <div class="modal-dialog modal-md">
      <div class="modal-header">
        <div>
          <h3 id="modal-vehicle-title" class="text-base font-bold text-slate-900">Tambah Kendaraan Pribadi</h3>
          <p class="text-xs text-slate-500">Pencatatan nomor polisi, nomor mesin, masa berlaku STNK, dan PKB</p>
        </div>
        <button onclick="closeModal('modal-add-vehicle')" class="text-slate-400 hover:text-slate-600 text-lg font-bold">&times;</button>
      </div>
      <form id="form-add-vehicle" onsubmit="submitVehicle(event)">
        <input type="hidden" id="veh-edit-id">
        <div class="modal-body space-y-3">
          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="form-label">Nomor Polisi</label>
              <input type="text" id="veh-plate" class="form-control font-bold uppercase" placeholder="L33NZO" required>
            </div>
            <div>
              <label class="form-label">Masa Berlaku (STNK/Pajak)</label>
              <input type="date" id="veh-valid-until" class="form-control">
            </div>
          </div>

          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="form-label">Pengguna Kendaraan</label>
              <input type="text" id="veh-user" class="form-control" placeholder="Wiwien Indarto / Endang Hartanti" required>
            </div>
            <div>
              <label class="form-label">NIK Pengguna</label>
              <input type="text" id="veh-nik" class="form-control font-mono" placeholder="3578211408760001">
            </div>
          </div>

          <div>
            <label class="form-label">Atas Nama STNK/BPKB</label>
            <input type="text" id="veh-owner" class="form-control" placeholder="PT. Evezo Magnus Indonesia" required>
          </div>

          <div>
            <label class="form-label">Nomor Mesin</label>
            <input type="text" id="veh-engine" class="form-control font-mono" placeholder="37537302">
          </div>

          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="form-label">Tahun Perolehan</label>
              <input type="number" id="veh-acquisition-year" class="form-control" placeholder="2020">
            </div>
            <div>
              <label class="form-label">Pajak Kendaraan (PKB)</label>
              <input type="number" step="0.01" id="veh-pkb" class="form-control font-mono" placeholder="0">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" onclick="closeModal('modal-add-vehicle')" class="btn btn-secondary">Batal</button>
          <button type="submit" id="btn-save-vehicle" class="btn btn-primary">Simpan Kendaraan</button>
        </div>
      </form>
    </div>
  </div>

  <!-- 15. MODAL TAMBAH MODAL / PRIVE CV -->
  <div id="modal-add-cv-capital" class="modal-backdrop">
    <div class="modal-dialog modal-md">
      <div class="modal-header">
        <div>
          <h3 class="text-base font-bold text-slate-900">Catat Modal & Prive di CV</h3>
          <p class="text-xs text-slate-500">Pencatatan pendapatan bagi hasil, penarikan prive, dan saldo modal</p>
        </div>
        <button onclick="closeModal('modal-add-cv-capital')" class="text-slate-400 hover:text-slate-600 text-lg font-bold">&times;</button>
      </div>
      <form id="form-add-cv-capital" onsubmit="submitCvCapital(event)">
        <div class="modal-body space-y-3">
          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="form-label">Tahun Pembukuan</label>
              <input type="number" id="cv-year" class="form-control" value="2025" required>
            </div>
            <div>
              <label class="form-label">Presentase Kepemilikan</label>
              <input type="number" step="0.01" id="cv-percentage" class="form-control" placeholder="0.80 = 80%" required>
            </div>
          </div>

          <div>
            <label class="form-label">Nama CV</label>
            <input type="text" id="cv-name" class="form-control font-semibold" placeholder="CV. TRANS MEGA KASIH" required>
          </div>

          <div>
            <label class="form-label">Nama Pemilik Modal</label>
            <input type="text" id="cv-owner" class="form-control font-semibold" placeholder="WIWIEN INDARTO" required>
          </div>

          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="form-label">Saldo Awal Modal (Rp)</label>
              <input type="number" step="0.01" id="cv-opening" class="form-control font-mono" placeholder="0">
            </div>
            <div>
              <label class="form-label">Penambahan Modal (Rp)</label>
              <input type="number" step="0.01" id="cv-addition" class="form-control font-mono" placeholder="0">
            </div>
          </div>

          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="form-label">Pendapatan Bagi Hasil (Rp)</label>
              <input type="number" step="0.01" id="cv-income" class="form-control font-mono text-blue-700" placeholder="0">
            </div>
            <div>
              <label class="form-label">Pengembalian Modal (Rp)</label>
              <input type="number" step="0.01" id="cv-return" class="form-control font-mono text-amber-700" placeholder="0">
            </div>
          </div>

          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="form-label font-bold text-red-700">Prive (Penarikan Pribadi)</label>
              <input type="number" step="0.01" id="cv-prive" class="form-control font-mono font-bold text-red-700" placeholder="0">
            </div>
            <div>
              <label class="form-label font-bold text-emerald-800">Saldo Akhir Modal (Rp)</label>
              <input type="number" step="0.01" id="cv-closing" class="form-control font-mono font-bold text-emerald-800" placeholder="0">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" onclick="closeModal('modal-add-cv-capital')" class="btn btn-secondary">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan Catatan CV</button>
        </div>
      </form>
    </div>
  </div>


  <!-- JAVASCRIPT APP SCRIPT -->
  <script src="/js/app.js?v={{ time() }}"></script>
</body>
</html>
