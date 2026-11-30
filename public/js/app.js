/**
 * CatatanDana Frontend Application Logic (Laravel Edition)
 * Rekening Koran, Neraca & Dokumen PT Perbulan
 */

const API_BASE = '/api';

// Global State
let authToken = localStorage.getItem('catatandana_token') || null;
let currentUser = null;
let masterData = {
  currencies: [],
  parties: [],
  categories: [],
  profiles: [],
  companies: [],
  banks: []
};

let currentMainTab = 'pribadi';
let currentPribadiSubTab = 'rekening';
let currentCompanySubTab = 'rekening';
let currentMasterSubTab = 'bank';

let activeProfileId = null;
let activeCompanyId = null;
let companyIsConsolidated = true;
let portfolioChartInstance = null;
let pribadiBalanceChartInstance = null;
let companyBalanceChartInstance = null;
let currentPribadiChartMode = 'balance';

// ==================== INITIALIZATION ====================
document.addEventListener('DOMContentLoaded', async () => {
  if (authToken) {
    const verified = await checkAuthMe();
    if (verified) {
      showAppContainer();
      await loadMasterData();
      initUI();
    } else {
      showLoginView();
    }
  } else {
    showLoginView();
  }

  // Bind Form Login
  const formLogin = document.getElementById('form-login');
  if (formLogin) {
    formLogin.addEventListener('submit', handleLogin);
  }
});

// ==================== AUTHENTICATION ====================
async function checkAuthMe() {
  try {
    const res = await fetch(`${API_BASE}/auth/me`, {
      headers: {
        'Authorization': `Bearer ${authToken}`,
        'Accept': 'application/json'
      }
    });
    if (!res.ok) {
      logout();
      return false;
    }
    const data = await res.json();
    currentUser = data.user;
    updateNavUserInfo();
    return true;
  } catch (err) {
    logout();
    return false;
  }
}

async function handleLogin(e) {
  e.preventDefault();
  const username = document.getElementById('login-username').value.trim();
  const password = document.getElementById('login-password').value;
  const btn = document.getElementById('btn-login-submit');

  btn.disabled = true;
  btn.innerText = 'Memverifikasi...';

  try {
    const res = await fetch(`${API_BASE}/auth/login`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json'
      },
      body: JSON.stringify({ username, password })
    });
    const data = await res.json();

    if (!res.ok) {
      showToast(data.detail || data.message || 'Login gagal', 'error');
      btn.disabled = false;
      btn.innerText = 'Masuk ke Aplikasi';
      return;
    }

    authToken = data.token;
    currentUser = data.user;
    localStorage.setItem('catatandana_token', authToken);

    showToast(`Selamat datang, ${currentUser.name || currentUser.full_name}!`, 'success');
    showAppContainer();
    updateNavUserInfo();
    await loadMasterData();
    initUI();
  } catch (err) {
    showToast('Terjadi kesalahan koneksi ke server', 'error');
  } finally {
    btn.disabled = false;
    btn.innerText = 'Masuk ke Aplikasi';
  }
}

function handleLogout() {
  if (confirm('Apakah Anda yakin ingin keluar?')) {
    logout();
  }
}

function logout() {
  authToken = null;
  currentUser = null;
  localStorage.removeItem('catatandana_token');
  fetch(`${API_BASE}/auth/logout`, { method: 'POST' }).catch(() => {});
  showLoginView();
}

function quickFillLogin(u, p) {
  document.getElementById('login-username').value = u;
  document.getElementById('login-password').value = p;
  document.getElementById('btn-login-submit').click();
}

function showLoginView() {
  document.getElementById('view-login').classList.remove('hidden');
  document.getElementById('app-container').classList.add('hidden');
}

function showAppContainer() {
  document.getElementById('view-login').classList.add('hidden');
  document.getElementById('app-container').classList.remove('hidden');
}

function updateNavUserInfo() {
  if (!currentUser) return;
  document.getElementById('nav-user-name').innerText = currentUser.name || currentUser.full_name || currentUser.username;
  const badge = document.getElementById('nav-user-role-badge');
  badge.innerText = currentUser.role === 'superadmin' ? 'Superadmin (Akses Penuh)' : 'Staff / User';

  const isSuper = currentUser.role === 'superadmin';

  // Permission flags for all 7 main menus:
  const canPribadi = isSuper || (currentUser.can_access_pribadi == true || currentUser.can_access_pribadi == 1);
  const canPerusahaan = isSuper || (currentUser.can_access_perusahaan == true || currentUser.can_access_perusahaan == 1);
  const canPtPerbulan = isSuper || (currentUser.can_access_pt_perbulan == true || currentUser.can_access_pt_perbulan == 1);
  const canLoans = isSuper || (currentUser.can_access_loans == true || currentUser.can_access_loans == 1);
  const canSaham = isSuper || (currentUser.can_access_saham == true || currentUser.can_access_saham == 1);
  const canMaster = isSuper || (currentUser.can_manage_master == true || currentUser.can_manage_master == 1);
  const canUsers = isSuper || (currentUser.can_manage_users == true || currentUser.can_manage_users == 1);

  const pribadiTab = document.getElementById('nav-btn-pribadi');
  const perusahaanTab = document.getElementById('nav-btn-perusahaan');
  const ptTab = document.getElementById('nav-btn-pt-perbulan');
  const loansTab = document.getElementById('nav-btn-loans');
  const sahamTab = document.getElementById('nav-btn-saham');
  const masterTab = document.getElementById('nav-btn-master');
  const usersTab = document.getElementById('nav-btn-users');

  if (pribadiTab) canPribadi ? pribadiTab.classList.remove('hidden') : pribadiTab.classList.add('hidden');
  if (perusahaanTab) canPerusahaan ? perusahaanTab.classList.remove('hidden') : perusahaanTab.classList.add('hidden');
  if (ptTab) canPtPerbulan ? ptTab.classList.remove('hidden') : ptTab.classList.add('hidden');
  if (loansTab) canLoans ? loansTab.classList.remove('hidden') : loansTab.classList.add('hidden');
  if (sahamTab) canSaham ? sahamTab.classList.remove('hidden') : sahamTab.classList.add('hidden');
  if (masterTab) canMaster ? masterTab.classList.remove('hidden') : masterTab.classList.add('hidden');
  if (usersTab) canUsers ? usersTab.classList.remove('hidden') : usersTab.classList.add('hidden');

  // Check if current active tab is allowed. If not, switch to the first allowed tab!
  const allowedTabs = [];
  if (canPribadi) allowedTabs.push('pribadi');
  if (canPerusahaan) allowedTabs.push('perusahaan');
  if (canPtPerbulan) allowedTabs.push('pt-perbulan');
  if (canLoans) allowedTabs.push('loans');
  if (canSaham) allowedTabs.push('saham');
  if (canMaster) allowedTabs.push('master');
  if (canUsers) allowedTabs.push('users');

  if (allowedTabs.length > 0 && !allowedTabs.includes(currentMainTab)) {
    switchMainTab(allowedTabs[0]);
  }
}

// ==================== MASTER DATA ====================
async function loadMasterData() {
  try {
    const res = await fetch(`${API_BASE}/master/all`, {
      headers: {
        'Authorization': `Bearer ${authToken}`,
        'Accept': 'application/json'
      }
    });
    if (!res.ok) return;
    masterData = await res.json();
    populateMasterDropdowns();
  } catch (err) {
    console.error('Failed to load master data', err);
  }
}

function populateMasterDropdowns() {
  // Populate Profiles
  const profileSelect = document.getElementById('pribadi-profile-select');
  if (profileSelect) {
    profileSelect.innerHTML = '';
    masterData.profiles.forEach(p => {
      const opt = document.createElement('option');
      opt.value = p.id;
      opt.innerText = p.name;
      profileSelect.appendChild(opt);
    });
    if (masterData.profiles.length > 0 && !activeProfileId) {
      activeProfileId = masterData.profiles[0].id;
    }
  }

  // Populate Companies
  const companySelect = document.getElementById('company-select');
  const docCompanySelect = document.getElementById('doc-filter-company');
  const uploadDocCompanySelect = document.getElementById('upload-doc-company-id');
  const parentCompanySelect = document.getElementById('new-company-parent-id');

  if (companySelect) {
    companySelect.innerHTML = '';
    masterData.companies.forEach(c => {
      const opt = document.createElement('option');
      opt.value = c.id;
      opt.innerText = `${c.name} ${c.parent_id ? '(Anak PT)' : '(Holding/Induk)'}`;
      companySelect.appendChild(opt);
    });
    if (masterData.companies.length > 0 && !activeCompanyId) {
      activeCompanyId = masterData.companies[0].id;
    }
  }

  if (docCompanySelect) {
    docCompanySelect.innerHTML = '<option value="">Semua Perusahaan</option>';
    masterData.companies.forEach(c => {
      const opt = document.createElement('option');
      opt.value = c.id;
      opt.innerText = c.name;
      docCompanySelect.appendChild(opt);
    });
  }

  if (uploadDocCompanySelect) {
    uploadDocCompanySelect.innerHTML = '';
    masterData.companies.forEach(c => {
      const opt = document.createElement('option');
      opt.value = c.id;
      opt.innerText = c.name;
      uploadDocCompanySelect.appendChild(opt);
    });
  }

  if (parentCompanySelect) {
    parentCompanySelect.innerHTML = '<option value="">-- Tidak Ada (Perusahaan Induk / Mandiri) --</option>';
    masterData.companies.filter(c => !c.parent_id).forEach(c => {
      const opt = document.createElement('option');
      opt.value = c.id;
      opt.innerText = c.name;
      parentCompanySelect.appendChild(opt);
    });
  }

  // Populate Parties Datalist
  const partiesDatalist = document.getElementById('parties-datalist');
  if (partiesDatalist) {
    partiesDatalist.innerHTML = '';
    masterData.parties.forEach(p => {
      const opt = document.createElement('option');
      opt.value = p.name;
      partiesDatalist.appendChild(opt);
    });
  }

  // Populate Currencies in Tx Modal
  const currSelect = document.getElementById('tx-currency');
  const bankCurrSelect = document.getElementById('new-bank-currency');
  if (currSelect) {
    currSelect.innerHTML = '';
    masterData.currencies.forEach(c => {
      const opt = document.createElement('option');
      opt.value = c.code;
      opt.innerText = `${c.code} - ${c.name} (${c.symbol})`;
      currSelect.appendChild(opt);
    });
  }
  if (bankCurrSelect) {
    bankCurrSelect.innerHTML = '';
    masterData.currencies.forEach(c => {
      const opt = document.createElement('option');
      opt.value = c.code;
      opt.innerText = `${c.code} - ${c.name}`;
      bankCurrSelect.appendChild(opt);
    });
  }

  // Populate Categories in Tx Modal
  const catSelect = document.getElementById('tx-category');
  if (catSelect) {
    catSelect.innerHTML = '';
    masterData.categories.forEach(c => {
      const opt = document.createElement('option');
      opt.value = c.name;
      opt.innerText = c.name;
      catSelect.appendChild(opt);
    });
  }

  // Populate Banks in Profile selector modal
  const bankProfSelect = document.getElementById('new-bank-profile-id');
  if (bankProfSelect) {
    bankProfSelect.innerHTML = '';
    masterData.profiles.forEach(p => {
      const opt = document.createElement('option');
      opt.value = p.id;
      opt.innerText = p.name;
      bankProfSelect.appendChild(opt);
    });
  }

  const bankCompSelect = document.getElementById('new-bank-company-id');
  if (bankCompSelect) {
    bankCompSelect.innerHTML = '';
    masterData.companies.forEach(c => {
      const opt = document.createElement('option');
      opt.value = c.id;
      opt.innerText = c.name;
      bankCompSelect.appendChild(opt);
    });
  }

  populatePribadiBankOptions();
}

function formatAccountLabel(b, includeCategory = false) {
  if (!b) return '';
  const num = b.account_number || '';
  const curr = b.currency || 'IDR';
  const hasCurr = num.toUpperCase().includes(`(${curr.toUpperCase()})`);
  const base = hasCurr ? `${b.bank_name} - ${num}` : `${b.bank_name} - ${num} (${curr})`;
  return includeCategory && b.account_category ? `${base} [${b.account_category}]` : base;
}

function populatePribadiBankOptions() {
  const bankSelect = document.getElementById('pribadi-bank-select');
  if (!bankSelect) return;
  const currentVal = bankSelect.value;
  bankSelect.innerHTML = '<option value="">Semua Rekening Bank (Gabungan / ALL)</option>';

  const userBanks = masterData.banks.filter(b => b.entity_type === 'pribadi' && (!activeProfileId || b.profile_id === parseInt(activeProfileId)));
  userBanks.forEach(b => {
    const opt = document.createElement('option');
    opt.value = b.id;
    opt.innerText = formatAccountLabel(b);
    bankSelect.appendChild(opt);
  });
  if (currentVal) bankSelect.value = currentVal;

  populatePribadiBankTabs();
}

function populatePribadiBankTabs() {
  const container = document.getElementById('pribadi-bank-tabs');
  if (!container) return;
  container.innerHTML = '';

  const currentBankId = document.getElementById('pribadi-bank-select')?.value || '';
  const userBanks = masterData.banks.filter(b => b.entity_type === 'pribadi' && (!activeProfileId || b.profile_id === parseInt(activeProfileId)));

  // 1. Tombol Semua Bank (Gabungan / ALL)
  const allBtn = document.createElement('button');
  allBtn.type = 'button';
  allBtn.className = !currentBankId
    ? 'px-3 py-1 rounded-md text-xs font-bold bg-blue-600 text-white shadow-xs transition whitespace-nowrap'
    : 'px-3 py-1 rounded-md text-xs font-medium bg-slate-100/90 hover:bg-slate-200/80 border border-slate-200/80 text-slate-700 transition whitespace-nowrap';
  allBtn.innerText = 'Semua Bank (Gabungan / ALL)';
  allBtn.onclick = () => selectPribadiBank('');
  container.appendChild(allBtn);

  // 2. Tombol Tiap-Tiap Bank Sendiri
  userBanks.forEach(b => {
    const btn = document.createElement('button');
    btn.type = 'button';
    const isActive = currentBankId === String(b.id);
    btn.className = isActive
      ? 'px-3 py-1 rounded-md text-xs font-bold bg-blue-600 text-white shadow-xs transition whitespace-nowrap'
      : 'px-3 py-1 rounded-md text-xs font-medium bg-slate-100/90 hover:bg-slate-200/80 border border-slate-200/80 text-slate-700 transition whitespace-nowrap';
    btn.innerText = formatAccountLabel(b);
    btn.onclick = () => selectPribadiBank(b.id);
    container.appendChild(btn);
  });
}

function selectPribadiBank(bankId) {
  const bankSelect = document.getElementById('pribadi-bank-select');
  if (bankSelect) {
    bankSelect.value = bankId;
  }
  populatePribadiBankTabs();
  loadPribadiRekeningKoran();
}

// ==================== UI NAVIGATION ====================
function initUI() {
  switchMainTab('pribadi');
  loadPribadiData();
}

function switchMainTab(tab) {
  // Permission guard
  if (currentUser && currentUser.role !== 'superadmin') {
    if (tab === 'pribadi' && (currentUser.can_access_pribadi === false || currentUser.can_access_pribadi === 0)) {
      showToast('Anda tidak memiliki hak akses ke Modul Pribadi.', 'error');
      return;
    }
    if (tab === 'perusahaan' && (currentUser.can_access_perusahaan === false || currentUser.can_access_perusahaan === 0)) {
      showToast('Anda tidak memiliki hak akses ke Modul Perusahaan.', 'error');
      return;
    }
    if (tab === 'pt-perbulan' && (currentUser.can_access_pt_perbulan === false || currentUser.can_access_pt_perbulan === 0)) {
      showToast('Anda tidak memiliki hak akses ke Arsip PT Perbulan.', 'error');
      return;
    }
    if (tab === 'users') {
      showToast('Halaman Kelola User hanya dapat diakses oleh Superadmin.', 'error');
      return;
    }
  }

  currentMainTab = tab;
  document.querySelectorAll('.main-nav-tab').forEach(btn => {
    btn.classList.remove('bg-blue-600', 'text-white', 'shadow');
    btn.classList.add('text-slate-300');
  });

  const activeBtn = document.getElementById(`nav-btn-${tab}`);
  if (activeBtn) {
    activeBtn.classList.remove('text-slate-300');
    activeBtn.classList.add('bg-blue-600', 'text-white', 'shadow');
  }

  document.getElementById('section-pribadi').classList.add('hidden');
  document.getElementById('section-perusahaan').classList.add('hidden');
  document.getElementById('section-pt-perbulan').classList.add('hidden');
  document.getElementById('section-master').classList.add('hidden');
  document.getElementById('section-users').classList.add('hidden');
  document.getElementById('section-loans')?.classList.add('hidden');
  document.getElementById('section-saham')?.classList.add('hidden');

  const activeSection = document.getElementById(`section-${tab}`);
  if (activeSection) {
    activeSection.classList.remove('hidden');
  }

  // Scroll to top cleanly on tab switch
  window.scrollTo(0, 0);

  if (tab === 'pribadi') {
    loadPribadiData();
  } else if (tab === 'perusahaan') {
    loadCompanyData();
  } else if (tab === 'pt-perbulan') {
    loadDocuments();
  } else if (tab === 'loans') {
    loadLoansModule();
  } else if (tab === 'saham') {
    loadShareholders();
  } else if (tab === 'master') {
    renderMasterTables();
  } else if (tab === 'users') {
    loadUsersTable();
  }
}

// ==================== 1. MODUL PRIBADI ====================
function onPribadiProfileChange() {
  activeProfileId = document.getElementById('pribadi-profile-select').value;
  populatePribadiBankOptions();
  loadPribadiData();
}

function switchPribadiSubTab(subtab) {
  currentPribadiSubTab = subtab;
  ['rekening', 'neraca', 'property', 'vehicle', 'cv', 'rekap'].forEach(s => {
    const btn = document.getElementById(`pribadi-subtab-${s}`);
    const view = document.getElementById(`pribadi-view-${s}`);
    if (s === subtab) {
      btn?.classList.remove('border-transparent', 'text-slate-500');
      btn?.classList.add('border-blue-600', 'text-blue-600', 'font-bold');
      view?.classList.remove('hidden');
    } else {
      btn?.classList.remove('border-blue-600', 'text-blue-600', 'font-bold');
      btn?.classList.add('border-transparent', 'text-slate-500');
      view?.classList.add('hidden');
    }
  });

  if (subtab === 'rekening') {
    loadPribadiRekeningKoran();
  } else if (subtab === 'neraca') {
    loadPribadiNeraca();
  } else if (subtab === 'property') {
    loadPersonalProperties();
  } else if (subtab === 'vehicle') {
    loadPersonalVehicles();
  } else if (subtab === 'cv') {
    loadPersonalCvCapitals();
  } else if (subtab === 'rekap') {
    loadPribadiRekap();
  }
}

function loadPribadiData() {
  if (currentPribadiSubTab === 'rekening') {
    loadPribadiRekeningKoran();
  } else if (currentPribadiSubTab === 'neraca') {
    loadPribadiNeraca();
  } else if (currentPribadiSubTab === 'property') {
    loadPersonalProperties();
  } else if (currentPribadiSubTab === 'vehicle') {
    loadPersonalVehicles();
  } else if (currentPribadiSubTab === 'cv') {
    loadPersonalCvCapitals();
  } else if (currentPribadiSubTab === 'rekap') {
    loadPribadiRekap();
  }
}

async function loadPribadiRekeningKoran() {
  const profileSelect = document.getElementById('pribadi-profile-select');
  if (profileSelect && profileSelect.value) {
    activeProfileId = profileSelect.value;
  }
  const bankSelect = document.getElementById('pribadi-bank-select');
  const bankId = bankSelect ? bankSelect.value : '';
  const startDate = document.getElementById('pribadi-filter-start').value;
  const endDate = document.getElementById('pribadi-filter-end').value;

  const activeLabel = document.getElementById('pribadi-bank-active-label');
  const detailBanner = document.getElementById('pribadi-bank-detail-banner');

  const tbody = document.getElementById('pribadi-table-body');
  tbody.innerHTML = '<tr><td colspan="12" class="text-center p-8 text-slate-400">Memuat mutasi rekening koran...</td></tr>';

  populatePribadiBankTabs();

  try {
    let url = `${API_BASE}/reports/rekening-koran?entity_type=pribadi`;
    if (bankId) {
      url += `&bank_account_id=${bankId}`;
    } else if (activeProfileId) {
      url += `&profile_id=${activeProfileId}`;
    }
    if (startDate) url += `&start_date=${startDate}`;
    if (endDate) url += `&end_date=${endDate}`;

    const res = await fetch(url, { headers: { 'Authorization': `Bearer ${authToken}`, 'Accept': 'application/json' } });
    const data = await res.json();

    if (bankId && data.bank_account) {
      // TAMPILAN SENDIRI-SENDIRI TIAP BANK (Dedicated Statement)
      const b = data.bank_account;
      if (activeLabel) activeLabel.innerText = `${b.bank_name} - ${b.account_number} (${b.currency})`;
      if (detailBanner) {
        detailBanner.classList.remove('hidden');
        document.getElementById('pribadi-detail-bank-name').innerText = `Rekening Koran: ${b.bank_name} - ${b.account_number}`;
        document.getElementById('pribadi-detail-bank-info').innerText = `Cabang: ${b.branch || '-'} | Kategori: ${b.account_category || 'Tabungan / Giro'}`;
        document.getElementById('pribadi-detail-bank-currency').innerText = b.currency;
      }
      updatePribadiSummaryCards(data.summary, b.currency);
      renderPribadiTransactions(data.transactions, true, b.currency, data.summary);
    } else {
      // TAMPILAN ALL (GABUNGAN SELURUH BANK) - Saldo Awal dihitung dari seluruh bank yang terdaftar
      if (activeLabel) activeLabel.innerText = 'Semua Bank (Gabungan / ALL)';
      if (detailBanner) detailBanner.classList.add('hidden');

      updatePribadiSummaryCards(data.summary, 'IDR');
      renderPribadiTransactions(data.transactions, false, 'IDR', data.summary);
    }
  } catch (err) {
    console.error(err);
    tbody.innerHTML = '<tr><td colspan="12" class="text-center p-8 text-red-500">Gagal memuat data rekening koran</td></tr>';
  }
}

function updatePribadiSummaryCards(s, currency = 'IDR') {
  document.getElementById('pribadi-sum-saldo-awal').innerText = formatMoney(s.saldo_awal, currency);
  document.getElementById('pribadi-sum-debet').innerText = formatMoney(s.total_debet, currency);
  document.getElementById('pribadi-sum-kredit').innerText = formatMoney(s.total_kredit, currency);
  document.getElementById('pribadi-sum-saldo-akhir').innerText = formatMoney(s.saldo_akhir, currency);
  document.getElementById('pribadi-sum-saldo-avg').innerText = formatMoney(s.saldo_rata_rata, currency);
}

function renderPribadiTransactions(txs, isSingleBank, currency = 'IDR', summary = null) {
  const tbody = document.getElementById('pribadi-table-body');
  tbody.innerHTML = '';

  if (!txs || txs.length === 0) {
    tbody.innerHTML = '<tr><td colspan="12" class="text-center p-8 text-slate-400">Belum ada catatan transaksi pada rekening / filter ini.</td></tr>';
    return;
  }

  let running = 0;
  let calcDebet = 0;
  let calcKredit = 0;

  txs.forEach(t => {
    const tr = document.createElement('tr');
    tr.className = 'hover:bg-slate-50 transition border-b border-slate-100 text-xs';

    const isKredit = t.mutation_type === 'kredit';
    const numVal = isSingleBank ? t.nominal : t.total_idr;
    if (isKredit) calcKredit += numVal;
    else calcDebet += numVal;

    const debetVal = isKredit ? '-' : (isSingleBank ? formatNumber(t.nominal) : formatNumber(t.total_idr));
    const kreditVal = isKredit ? (isSingleBank ? formatNumber(t.nominal) : formatNumber(t.total_idr)) : '-';

    if (t.running_balance !== undefined) {
      running = t.running_balance;
    } else {
      if (isKredit) running += numVal;
      else running -= numVal;
    }

    const dateDisp = t.date_display || t.trans_date;
    const bankName = getBankName(t.bank_account_id);

    tr.innerHTML = `
      <td class="font-bold text-slate-900 whitespace-nowrap">${escapeHTML(dateDisp)}</td>
      <td class="whitespace-nowrap"><span class="badge badge-gray font-semibold">${escapeHTML(bankName)}</span></td>
      <td class="font-semibold text-slate-800">
        <span>${escapeHTML(t.description)}</span>
        ${t.notes ? `<span class="text-[10px] text-slate-400 block">${escapeHTML(t.notes)}</span>` : ''}
      </td>
      <td class="whitespace-nowrap"><span class="badge badge-gray">${escapeHTML(t.from_party_name || '-')}</span></td>
      <td class="whitespace-nowrap"><span class="badge badge-blue font-bold">${escapeHTML(t.to_party_name || '-')}</span></td>
      <td class="whitespace-nowrap"><span class="badge badge-purple">${escapeHTML(t.category_name || 'Umum')}</span></td>
      <td class="text-right font-medium whitespace-nowrap">${t.currency} ${formatNumber(t.nominal)}</td>
      <td class="text-right text-blue-700 font-semibold whitespace-nowrap">${formatNumber(t.exchange_rate)}</td>
      <td class="text-right font-bold text-red-600 whitespace-nowrap">${debetVal}</td>
      <td class="text-right font-bold text-emerald-600 whitespace-nowrap">${kreditVal}</td>
      <td class="text-right font-extrabold text-slate-900 whitespace-nowrap">${formatMoney(running, isSingleBank ? currency : 'IDR')}</td>
      <td class="text-center whitespace-nowrap">
        <div class="flex items-center justify-center space-x-1">
          <button onclick="openQuickEditModal(${t.id}, '${escapeQuote(t.description)}', '${escapeQuote(t.from_party_name || '')}', '${escapeQuote(t.to_party_name || '')}', '${escapeQuote(t.notes || '')}')" class="btn btn-secondary btn-xs">Edit</button>
          <button onclick="handleDeleteTransaction(${t.id})" class="btn btn-danger btn-xs">Hapus</button>
        </div>
      </td>
    `;
    tbody.appendChild(tr);
  });
}

function resetPribadiDateFilter() {
  document.getElementById('pribadi-filter-start').value = '';
  document.getElementById('pribadi-filter-end').value = '';
  loadPribadiRekeningKoran();
}

function filterPribadiTable() {
  const q = document.getElementById('pribadi-search-input').value.toLowerCase();
  const rows = document.querySelectorAll('#pribadi-table-body tr');
  rows.forEach(r => {
    const text = r.innerText.toLowerCase();
    if (text.includes(q)) r.style.display = '';
    else r.style.display = 'none';
  });
}

// ==================== NERACA & PORTOFOLIO ====================
async function loadPribadiNeraca() {
  try {
    let url = `${API_BASE}/reports/neraca?entity_type=pribadi`;
    if (activeProfileId) url += `&profile_id=${activeProfileId}`;

    const res = await fetch(url, { headers: { 'Authorization': `Bearer ${authToken}`, 'Accept': 'application/json' } });
    const data = await res.json();

    document.getElementById('pribadi-neraca-networth').innerText = formatIDR(data.net_worth_idr);
    document.getElementById('pribadi-neraca-total-aktiva').innerText = formatIDR(data.total_aktiva_idr);
    document.getElementById('pribadi-neraca-total-kewajiban').innerText = formatIDR(data.total_kewajiban_idr);

    document.getElementById('pribadi-aktiva-subtotal').innerText = formatIDR(data.total_aktiva_idr);
    document.getElementById('pribadi-kewajiban-subtotal').innerText = formatIDR(data.total_kewajiban_idr);

    renderNeracaTables(data.classified_accounts);
    renderPortfolioChart(data.classified_accounts);
    renderPribadiBalanceChart(data.total_aktiva_idr, data.total_kewajiban_idr, data.net_worth_idr);
  } catch (err) {
    console.error(err);
  }
}

function renderNeracaTables(classified) {
  const aktivaTbody = document.getElementById('pribadi-aktiva-table-body');
  const kewajibanTbody = document.getElementById('pribadi-kewajiban-table-body');

  aktivaTbody.innerHTML = '';
  kewajibanTbody.innerHTML = '';

  const aktivaCategories = ['tabungan', 'deposito', 'investasi', 'lainnya'];
  let hasAktiva = false;
  let hasKewajiban = false;

  aktivaCategories.forEach(cat => {
    const items = classified[cat] || [];
    items.forEach(acc => {
      hasAktiva = true;
      const tr = document.createElement('tr');
      tr.className = 'hover:bg-slate-50 border-b border-slate-100 text-xs';
      tr.innerHTML = `
        <td class="p-2.5 font-bold text-slate-800">${escapeHTML(acc.bank_name)} - ${escapeHTML(acc.account_name)}</td>
        <td class="p-2.5 text-slate-500 font-mono">${escapeHTML(acc.account_number)}</td>
        <td class="p-2.5"><span class="badge badge-blue uppercase">${escapeHTML(acc.category)}</span></td>
        <td class="p-2.5 text-right font-medium">${acc.currency} ${formatNumber(acc.current_balance_original)}</td>
        <td class="p-2.5 text-right text-blue-700">${formatNumber(acc.exchange_rate)}</td>
        <td class="p-2.5 text-right font-bold text-emerald-700">${formatIDR(acc.current_balance_idr)}</td>
      `;
      aktivaTbody.appendChild(tr);
    });
  });

  const kkItems = classified['kartu_kredit'] || [];
  kkItems.forEach(acc => {
    hasKewajiban = true;
    const tr = document.createElement('tr');
    tr.className = 'hover:bg-slate-50 border-b border-slate-100 text-xs';
    tr.innerHTML = `
      <td class="p-2.5 font-bold text-slate-800">${escapeHTML(acc.bank_name)} - ${escapeHTML(acc.account_name)}</td>
      <td class="p-2.5 text-slate-500 font-mono">${escapeHTML(acc.account_number)}</td>
      <td class="p-2.5"><span class="badge badge-red uppercase">Kartu Kredit</span></td>
      <td class="p-2.5 text-right font-medium">${acc.currency} ${formatNumber(acc.current_balance_original)}</td>
      <td class="p-2.5 text-right text-blue-700">${formatNumber(acc.exchange_rate)}</td>
      <td class="p-2.5 text-right font-bold text-red-700">${formatIDR(Math.abs(acc.current_balance_idr))}</td>
    `;
    kewajibanTbody.appendChild(tr);
  });

  if (!hasAktiva) aktivaTbody.innerHTML = '<tr><td colspan="6" class="p-4 text-center text-slate-400">Tidak ada akun aktiva</td></tr>';
  if (!hasKewajiban) kewajibanTbody.innerHTML = '<tr><td colspan="6" class="p-4 text-center text-slate-400">Tidak ada kewajiban / hutang</td></tr>';
}

function renderPortfolioChart(classified) {
  const ctx = document.getElementById('pribadi-portfolio-chart');
  if (!ctx) return;

  let tabunganTotal = (classified.tabungan || []).reduce((acc, c) => acc + c.current_balance_idr, 0);
  let depositoTotal = (classified.deposito || []).reduce((acc, c) => acc + c.current_balance_idr, 0);
  let investasiTotal = (classified.investasi || []).reduce((acc, c) => acc + c.current_balance_idr, 0);

  const total = tabunganTotal + depositoTotal + investasiTotal;
  const labels = ['Tabungan & Kas', 'Deposito', 'Bancassurance / Investasi'];
  const data = [tabunganTotal, depositoTotal, investasiTotal];
  const colors = ['#2563eb', '#10b981', '#f59e0b'];

  if (portfolioChartInstance) {
    portfolioChartInstance.destroy();
  }

  const legendContainer = document.getElementById('pribadi-portfolio-legend');
  if (legendContainer) {
    legendContainer.innerHTML = '';
    labels.forEach((label, idx) => {
      const val = data[idx];
      const pct = total > 0 ? ((val / total) * 100).toFixed(1) : 0;
      legendContainer.innerHTML += `
        <div class="flex items-center justify-between p-2 rounded-lg bg-slate-50 border border-slate-100">
          <div class="flex items-center space-x-2">
            <span class="w-3 h-3 rounded-full" style="background-color: ${colors[idx]}"></span>
            <span class="font-semibold text-slate-700">${label}</span>
          </div>
          <div class="text-right">
            <span class="font-bold text-slate-900 block">${formatIDR(val)}</span>
            <span class="text-[10px] text-slate-400 font-semibold">${pct}%</span>
          </div>
        </div>
      `;
    });
  }

  if (typeof Chart !== 'undefined') {
    portfolioChartInstance = new Chart(ctx, {
      type: 'doughnut',
      data: {
        labels: labels,
        datasets: [{
          data: data,
          backgroundColor: colors,
          borderWidth: 2,
          borderColor: '#ffffff'
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false }
        },
        cutout: '65%'
      }
    });
  }
}

function switchPribadiChart(mode) {
  currentPribadiChartMode = mode;
  const balanceBtn = document.getElementById('pribadi-btn-chart-balance');
  const portfolioBtn = document.getElementById('pribadi-btn-chart-portfolio');
  const balanceContainer = document.getElementById('pribadi-chart-balance-container');
  const portfolioContainer = document.getElementById('pribadi-chart-portfolio-container');

  if (mode === 'balance') {
    if (balanceBtn) {
      balanceBtn.className = 'px-3 py-1.5 rounded-lg bg-white text-blue-600 shadow-xs transition-all font-semibold';
    }
    if (portfolioBtn) {
      portfolioBtn.className = 'px-3 py-1.5 rounded-lg text-slate-600 hover:text-slate-900 transition-all font-normal';
    }
    if (balanceContainer) balanceContainer.classList.remove('hidden');
    if (portfolioContainer) portfolioContainer.classList.add('hidden');
    if (pribadiBalanceChartInstance) {
      pribadiBalanceChartInstance.resize();
    }
  } else {
    if (portfolioBtn) {
      portfolioBtn.className = 'px-3 py-1.5 rounded-lg bg-white text-blue-600 shadow-xs transition-all font-semibold';
    }
    if (balanceBtn) {
      balanceBtn.className = 'px-3 py-1.5 rounded-lg text-slate-600 hover:text-slate-900 transition-all font-normal';
    }
    if (balanceContainer) balanceContainer.classList.add('hidden');
    if (portfolioContainer) portfolioContainer.classList.remove('hidden');
    if (portfolioChartInstance) {
      portfolioChartInstance.resize();
    }
  }
}

function renderPribadiBalanceChart(aktiva, kewajiban, netWorth) {
  const ctx = document.getElementById('pribadi-neraca-bar-chart');
  if (!ctx) return;

  const totalAktiva = Number(aktiva) || 0;
  const totalKewajiban = Number(kewajiban) || 0;
  const totalNetWorth = Number(netWorth) || 0;
  const totalPasiva = totalKewajiban + totalNetWorth;
  const diff = Math.abs(totalAktiva - totalPasiva);
  const isBalanced = diff < 100;

  // Update text stats
  const statAktiva = document.getElementById('pribadi-stat-aktiva');
  const statKewajiban = document.getElementById('pribadi-stat-kewajiban');
  const statNetWorth = document.getElementById('pribadi-stat-networth');
  const statPasiva = document.getElementById('pribadi-stat-pasiva');
  if (statAktiva) statAktiva.innerText = formatIDR(totalAktiva);
  if (statKewajiban) statKewajiban.innerText = formatIDR(totalKewajiban);
  if (statNetWorth) statNetWorth.innerText = formatIDR(totalNetWorth);
  if (statPasiva) statPasiva.innerText = formatIDR(totalPasiva);

  // Update Indicator Box
  const box = document.getElementById('pribadi-balance-indicator-box');
  const icon = document.getElementById('pribadi-balance-icon');
  const title = document.getElementById('pribadi-balance-title');
  const badge = document.getElementById('pribadi-balance-badge');
  const desc = document.getElementById('pribadi-balance-desc');
  const diffEl = document.getElementById('pribadi-balance-diff');

  if (box && title && badge && diffEl) {
    if (isBalanced) {
      box.className = 'p-3.5 rounded-xl border bg-emerald-50 border-emerald-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3';
      if (icon) {
        icon.className = 'w-8 h-8 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center flex-shrink-0 font-bold text-sm';
        icon.innerHTML = '✓';
      }
      title.className = 'text-xs sm:text-sm font-bold text-emerald-950';
      title.innerText = 'STATUS: BALANCE (SEIMBANG)';
      badge.className = 'px-2 py-0.5 text-[10px] font-bold rounded-full bg-emerald-200 text-emerald-800';
      badge.innerText = '100% SEIMBANG';
      if (desc) {
        desc.className = 'text-[11px] text-emerald-800/80 mt-0.5';
        desc.innerText = 'Sisi Aktiva (Aset) sama persis dengan Sisi Pasiva (Kewajiban + Ekuitas).';
      }
      diffEl.className = 'font-bold text-emerald-700 font-mono';
      diffEl.innerText = 'Rp 0 (0.00%)';
    } else {
      box.className = 'p-3.5 rounded-xl border bg-rose-50 border-rose-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3';
      if (icon) {
        icon.className = 'w-8 h-8 rounded-full bg-rose-100 text-rose-700 flex items-center justify-center flex-shrink-0 font-bold text-sm';
        icon.innerHTML = '⚠';
      }
      title.className = 'text-xs sm:text-sm font-bold text-rose-950';
      title.innerText = 'STATUS: TIDAK SEIMBANG';
      badge.className = 'px-2 py-0.5 text-[10px] font-bold rounded-full bg-rose-200 text-rose-800';
      badge.innerText = 'ADA SELISIH';
      if (desc) {
        desc.className = 'text-[11px] text-rose-800/80 mt-0.5';
        desc.innerText = 'Terdapat selisih antara Sisi Aktiva dan Sisi Pasiva.';
      }
      diffEl.className = 'font-bold text-rose-700 font-mono';
      diffEl.innerText = formatIDR(diff);
    }
  }

  if (pribadiBalanceChartInstance) {
    pribadiBalanceChartInstance.destroy();
  }

  if (typeof Chart === 'undefined') return;

  pribadiBalanceChartInstance = new Chart(ctx, {
    type: 'bar',
    data: {
      labels: ['Sisi Aktiva (Debit)', 'Sisi Pasiva (Kredit)'],
      datasets: [
        {
          label: 'Aktiva (Aset Kas & Investasi)',
          data: [totalAktiva, 0],
          backgroundColor: '#10b981',
          hoverBackgroundColor: '#059669',
          borderRadius: 8,
          stack: 'neracaStack',
          barPercentage: 0.55,
          categoryPercentage: 0.7
        },
        {
          label: 'Kewajiban (Hutang)',
          data: [0, totalKewajiban],
          backgroundColor: '#f43f5e',
          hoverBackgroundColor: '#e11d48',
          borderRadius: totalNetWorth > 0 ? 0 : 8,
          stack: 'neracaStack',
          barPercentage: 0.55,
          categoryPercentage: 0.7
        },
        {
          label: 'Ekuitas (Net Worth)',
          data: [0, Math.max(0, totalNetWorth)],
          backgroundColor: '#2563eb',
          hoverBackgroundColor: '#1d4ed8',
          borderRadius: { topLeft: 8, topRight: 8, bottomLeft: 0, bottomRight: 0 },
          stack: 'neracaStack',
          barPercentage: 0.55,
          categoryPercentage: 0.7
        }
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      interaction: {
        mode: 'index',
        intersect: false
      },
      plugins: {
        legend: {
          display: false
        },
        tooltip: {
          backgroundColor: 'rgba(15, 23, 42, 0.95)',
          titleFont: { size: 12, weight: 'bold' },
          bodyFont: { size: 11 },
          padding: 10,
          cornerRadius: 8,
          callbacks: {
            label: function(context) {
              const val = context.raw || 0;
              if (val === 0) return null;
              return ` ${context.dataset.label}: ${formatIDR(val)}`;
            },
            footer: function(tooltipItems) {
              if (!tooltipItems || tooltipItems.length === 0) return '';
              const dataIndex = tooltipItems[0].dataIndex;
              if (dataIndex === 0) {
                return `Total Aktiva: ${formatIDR(totalAktiva)}`;
              } else {
                return `Total Pasiva: ${formatIDR(totalPasiva)}\nStatus: ${isBalanced ? 'BALANCE ✓' : 'SELISIH ⚠'}`;
              }
            }
          }
        }
      },
      scales: {
        x: {
          stacked: true,
          grid: { display: false },
          ticks: {
            font: { weight: '600', size: 11 },
            color: '#334155'
          }
        },
        y: {
          stacked: true,
          beginAtZero: true,
          grid: { color: '#f1f5f9' },
          ticks: {
            callback: function(value) {
              if (Math.abs(value) >= 1e9) return 'Rp ' + (value / 1e9).toFixed(1) + ' M';
              if (Math.abs(value) >= 1e6) return 'Rp ' + (value / 1e6).toFixed(0) + ' Jt';
              return 'Rp ' + value.toLocaleString('id-ID');
            },
            font: { size: 10 },
            color: '#64748b'
          }
        }
      }
    }
  });
}

// ==================== REKAP PIHAK ====================
async function loadPribadiRekap() {
  try {
    let url = `${API_BASE}/reports/rekap-pihak?entity_type=pribadi`;
    if (activeProfileId) url += `&profile_id=${activeProfileId}`;

    const res = await fetch(url, { headers: { 'Authorization': `Bearer ${authToken}`, 'Accept': 'application/json' } });
    const data = await res.json();

    const toTbody = document.getElementById('pribadi-rekap-to-body');
    const fromTbody = document.getElementById('pribadi-rekap-from-body');

    toTbody.innerHTML = '';
    fromTbody.innerHTML = '';

    if (!data.to_parties || data.to_parties.length === 0) {
      toTbody.innerHTML = '<tr><td colspan="4" class="p-4 text-center text-slate-400">Belum ada data penerima dana</td></tr>';
    } else {
      data.to_parties.forEach(r => {
        toTbody.innerHTML += `
          <tr class="hover:bg-slate-50">
            <td class="p-2 font-bold text-slate-900">${escapeHTML(r.to_party_name)}</td>
            <td class="p-2"><span class="badge badge-purple">${escapeHTML(r.category_name || 'Umum')}</span></td>
            <td class="p-2 text-center text-slate-500">${r.count}x</td>
            <td class="p-2 text-right font-bold text-red-600">${formatIDR(r.total_idr)}</td>
          </tr>
        `;
      });
    }

    if (!data.from_parties || data.from_parties.length === 0) {
      fromTbody.innerHTML = '<tr><td colspan="4" class="p-4 text-center text-slate-400">Belum ada data sumber dana</td></tr>';
    } else {
      data.from_parties.forEach(r => {
        fromTbody.innerHTML += `
          <tr class="hover:bg-slate-50">
            <td class="p-2 font-bold text-slate-900">${escapeHTML(r.from_party_name)}</td>
            <td class="p-2"><span class="badge badge-blue">${escapeHTML(r.category_name || 'Umum')}</span></td>
            <td class="p-2 text-center text-slate-500">${r.count}x</td>
            <td class="p-2 text-right font-bold text-emerald-600">${formatIDR(r.total_idr)}</td>
          </tr>
        `;
      });
    }
  } catch (err) {
    console.error(err);
  }
}

// ==================== 2. MODUL PERUSAHAAN ====================
function onCompanyChange() {
  activeCompanyId = document.getElementById('company-select').value;
  checkHoldingStatus();
  loadCompanyData();
}

function checkHoldingStatus() {
  const company = masterData.companies.find(c => c.id === parseInt(activeCompanyId));
  const holdingContainer = document.getElementById('holding-mode-container');
  const badge = document.getElementById('company-status-badge');

  if (company && !company.parent_id) {
    holdingContainer.classList.remove('hidden');
    badge.innerText = 'Perusahaan Induk (Holding)';
    badge.className = 'badge badge-purple text-xs';
  } else {
    holdingContainer.classList.add('hidden');
    badge.innerText = 'Anak Perusahaan (Tersinkron ke Induk)';
    badge.className = 'badge badge-blue text-xs';
    companyIsConsolidated = false;
  }
}

function setCompanyConsolidated(isConsolidated) {
  companyIsConsolidated = isConsolidated;
  const btnStandalone = document.getElementById('btn-mode-standalone');
  const btnConsolidated = document.getElementById('btn-mode-consolidated');

  if (isConsolidated) {
    btnConsolidated.className = 'px-3 py-1.5 text-xs font-bold rounded-r-md border border-slate-300 bg-blue-600 text-white';
    btnStandalone.className = 'px-3 py-1.5 text-xs font-medium rounded-l-md border border-slate-300 bg-white text-slate-700 hover:bg-slate-50';
  } else {
    btnStandalone.className = 'px-3 py-1.5 text-xs font-bold rounded-l-md border border-slate-300 bg-blue-600 text-white';
    btnConsolidated.className = 'px-3 py-1.5 text-xs font-medium rounded-r-md border border-l-0 border-slate-300 bg-white text-slate-700 hover:bg-slate-50';
  }
  loadCompanyData();
}

function switchCompanySubTab(subtab) {
  currentCompanySubTab = subtab;
  ['rekening', 'neraca'].forEach(s => {
    const btn = document.getElementById(`company-subtab-${s}`);
    const view = document.getElementById(`company-view-${s}`);
    if (s === subtab) {
      btn.className = 'pb-3 border-b-2 border-indigo-600 text-indigo-600 font-bold flex items-center space-x-2';
      view.classList.remove('hidden');
    } else {
      btn.className = 'pb-3 border-b-2 border-transparent text-slate-500 hover:text-slate-800 font-semibold flex items-center space-x-2';
      view.classList.add('hidden');
    }
  });

  loadCompanyData();
}

async function loadCompanyData() {
  if (!activeCompanyId) return;

  if (currentCompanySubTab === 'rekening') {
    loadCompanyRekeningKoran();
  } else {
    loadCompanyNeraca();
  }
}

async function loadCompanyRekeningKoran() {
  const tbody = document.getElementById('company-table-body');
  tbody.innerHTML = '<tr><td colspan="12" class="text-center p-8 text-slate-400">Memuat mutasi perusahaan...</td></tr>';

  try {
    let url = `${API_BASE}/transactions?entity_type=perusahaan&company_id=${activeCompanyId}&include_subsidiaries=${companyIsConsolidated}`;
    const res = await fetch(url, { headers: { 'Authorization': `Bearer ${authToken}`, 'Accept': 'application/json' } });
    const data = await res.json();

    let sumDebet = 0;
    let sumKredit = 0;
    tbody.innerHTML = '';

    if (!data.transactions || data.transactions.length === 0) {
      tbody.innerHTML = '<tr><td colspan="12" class="text-center p-8 text-slate-400">Belum ada transaksi perusahaan.</td></tr>';
      updateCompanySummaryCards(0, 0, 0, 0);
      return;
    }

    let running = 0;
    data.transactions.forEach(t => {
      const isKredit = t.mutation_type === 'kredit';
      if (isKredit) sumKredit += t.total_idr;
      else sumDebet += t.total_idr;
      running += isKredit ? t.total_idr : -t.total_idr;

      const tr = document.createElement('tr');
      tr.className = 'hover:bg-slate-50 border-b border-slate-100 text-xs';
      tr.innerHTML = `
        <td class="font-bold text-slate-900 whitespace-nowrap">${escapeHTML(t.date_display || t.trans_date)}</td>
        <td class="whitespace-nowrap"><span class="badge badge-purple">${escapeHTML(t.company_name || 'PT')}</span></td>
        <td class="font-semibold text-slate-700 whitespace-nowrap">${escapeHTML(t.bank_name)} (${t.currency})</td>
        <td class="font-medium text-slate-800">
          <span>${escapeHTML(t.description)}</span>
          ${t.notes ? `<span class="text-[10px] text-slate-400 block">${escapeHTML(t.notes)}</span>` : ''}
        </td>
        <td class="whitespace-nowrap"><span class="badge badge-gray">${escapeHTML(t.from_party_name || '-')}</span></td>
        <td class="whitespace-nowrap"><span class="badge badge-blue">${escapeHTML(t.to_party_name || '-')}</span></td>
        <td class="text-right font-medium whitespace-nowrap">${t.currency} ${formatNumber(t.nominal)}</td>
        <td class="text-right text-blue-700 whitespace-nowrap">${formatNumber(t.exchange_rate)}</td>
        <td class="text-right font-bold text-red-600 whitespace-nowrap">${isKredit ? '-' : formatNumber(t.total_idr)}</td>
        <td class="text-right font-bold text-emerald-600 whitespace-nowrap">${isKredit ? formatNumber(t.total_idr) : '-'}</td>
        <td class="text-right font-extrabold text-slate-900 whitespace-nowrap">${formatIDR(running)}</td>
        <td class="text-center whitespace-nowrap">
          <div class="flex items-center justify-center space-x-1">
            <button onclick="openQuickEditModal(${t.id}, '${escapeQuote(t.description)}', '${escapeQuote(t.from_party_name || '')}', '${escapeQuote(t.to_party_name || '')}', '${escapeQuote(t.notes || '')}')" class="btn btn-secondary btn-xs">Edit</button>
            <button onclick="handleDeleteTransaction(${t.id})" class="btn btn-danger btn-xs">Hapus</button>
          </div>
        </td>
      `;
      tbody.appendChild(tr);
    });

    updateCompanySummaryCards(0, sumDebet, sumKredit, sumKredit - sumDebet);
  } catch (err) {
    console.error(err);
  }
}

function updateCompanySummaryCards(awal, debet, kredit, akhir) {
  document.getElementById('company-sum-saldo-awal').innerText = formatIDR(awal);
  document.getElementById('company-sum-debet').innerText = formatIDR(debet);
  document.getElementById('company-sum-kredit').innerText = formatIDR(kredit);
  document.getElementById('company-sum-saldo-akhir').innerText = formatIDR(akhir);
}

async function loadCompanyNeraca() {
  try {
    let url = `${API_BASE}/reports/neraca?entity_type=perusahaan&company_id=${activeCompanyId}&include_subsidiaries=${companyIsConsolidated}`;
    const res = await fetch(url, { headers: { 'Authorization': `Bearer ${authToken}`, 'Accept': 'application/json' } });
    const data = await res.json();

    document.getElementById('company-neraca-networth').innerText = formatIDR(data.net_worth_idr);
    document.getElementById('company-neraca-aktiva').innerText = formatIDR(data.total_aktiva_idr);
    document.getElementById('company-neraca-kewajiban').innerText = formatIDR(data.total_kewajiban_idr);

    const sub = document.getElementById('company-neraca-subtitle');
    if (data.is_consolidated) {
      sub.innerText = `Konsolidasi Induk + ${data.subsidiaries_count} Anak Perusahaan`;
    } else {
      sub.innerText = `Laporan Keuangan Standalone Perusahaan`;
    }

    const container = document.getElementById('company-breakdown-cards');
    container.innerHTML = '';
    const breakdown = data.company_breakdown || {};

    Object.keys(breakdown).forEach(compName => {
      const b = breakdown[compName];
      const card = document.createElement('div');
      card.className = 'p-4 rounded-xl border border-slate-200 bg-slate-50 space-y-2';
      card.innerHTML = `
        <div class="flex items-center justify-between">
          <span class="font-bold text-slate-900 text-xs">${escapeHTML(compName)}</span>
          <span class="badge badge-purple">${b.accounts.length} Akun Bank</span>
        </div>
        <div class="flex justify-between items-center text-xs pt-2 border-t border-slate-200">
          <span class="text-slate-500">Total Kas & Bank:</span>
          <span class="font-bold text-emerald-700">${formatIDR(b.total_aktiva)}</span>
        </div>
      `;
      container.appendChild(card);
    });

    renderCompanyNeracaBalanceChart(data.total_aktiva_idr, data.total_kewajiban_idr, data.net_worth_idr);
  } catch (err) {
    console.error(err);
  }
}

function renderCompanyNeracaBalanceChart(aktiva, kewajiban, netWorth) {
  const ctx = document.getElementById('company-neraca-bar-chart');
  if (!ctx) return;

  const totalAktiva = Number(aktiva) || 0;
  const totalKewajiban = Number(kewajiban) || 0;
  const totalNetWorth = Number(netWorth) || 0;
  const totalPasiva = totalKewajiban + totalNetWorth;
  const diff = Math.abs(totalAktiva - totalPasiva);
  const isBalanced = diff < 100;

  // Update stats
  const statAktiva = document.getElementById('company-stat-aktiva');
  const statKewajiban = document.getElementById('company-stat-kewajiban');
  const statNetWorth = document.getElementById('company-stat-networth');
  const statPasiva = document.getElementById('company-stat-pasiva');
  if (statAktiva) statAktiva.innerText = formatIDR(totalAktiva);
  if (statKewajiban) statKewajiban.innerText = formatIDR(totalKewajiban);
  if (statNetWorth) statNetWorth.innerText = formatIDR(totalNetWorth);
  if (statPasiva) statPasiva.innerText = formatIDR(totalPasiva);

  // Update Indicator Box
  const box = document.getElementById('company-balance-indicator-box');
  const icon = document.getElementById('company-balance-icon');
  const title = document.getElementById('company-balance-title');
  const badge = document.getElementById('company-balance-badge');
  const desc = document.getElementById('company-balance-desc');
  const diffEl = document.getElementById('company-balance-diff');

  if (box && title && badge && diffEl) {
    if (isBalanced) {
      box.className = 'p-3.5 rounded-xl border bg-emerald-50 border-emerald-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3';
      if (icon) {
        icon.className = 'w-8 h-8 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center flex-shrink-0 font-bold text-sm';
        icon.innerHTML = '✓';
      }
      title.className = 'text-xs sm:text-sm font-bold text-emerald-950';
      title.innerText = 'STATUS: BALANCE (SEIMBANG)';
      badge.className = 'px-2 py-0.5 text-[10px] font-bold rounded-full bg-emerald-200 text-emerald-800';
      badge.innerText = '100% SEIMBANG';
      if (desc) {
        desc.className = 'text-[11px] text-emerald-800/80 mt-0.5';
        desc.innerText = 'Sisi Aktiva Kas/Bank sama persis dengan Sisi Pasiva (Kewajiban + Ekuitas PT).';
      }
      diffEl.className = 'font-bold text-emerald-700 font-mono';
      diffEl.innerText = 'Rp 0 (0.00%)';
    } else {
      box.className = 'p-3.5 rounded-xl border bg-rose-50 border-rose-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3';
      if (icon) {
        icon.className = 'w-8 h-8 rounded-full bg-rose-100 text-rose-700 flex items-center justify-center flex-shrink-0 font-bold text-sm';
        icon.innerHTML = '⚠';
      }
      title.className = 'text-xs sm:text-sm font-bold text-rose-950';
      title.innerText = 'STATUS: TIDAK SEIMBANG';
      badge.className = 'px-2 py-0.5 text-[10px] font-bold rounded-full bg-rose-200 text-rose-800';
      badge.innerText = 'ADA SELISIH';
      if (desc) {
        desc.className = 'text-[11px] text-rose-800/80 mt-0.5';
        desc.innerText = 'Terdapat selisih antara Sisi Aktiva dan Sisi Pasiva Perusahaan.';
      }
      diffEl.className = 'font-bold text-rose-700 font-mono';
      diffEl.innerText = formatIDR(diff);
    }
  }

  if (companyBalanceChartInstance) {
    companyBalanceChartInstance.destroy();
  }

  if (typeof Chart === 'undefined') return;

  companyBalanceChartInstance = new Chart(ctx, {
    type: 'bar',
    data: {
      labels: ['Sisi Aktiva (Debit)', 'Sisi Pasiva (Kredit)'],
      datasets: [
        {
          label: 'Aktiva (Kas & Bank)',
          data: [totalAktiva, 0],
          backgroundColor: '#10b981',
          hoverBackgroundColor: '#059669',
          borderRadius: 8,
          stack: 'companyNeracaStack',
          barPercentage: 0.55,
          categoryPercentage: 0.7
        },
        {
          label: 'Kewajiban (Hutang PT)',
          data: [0, totalKewajiban],
          backgroundColor: '#f43f5e',
          hoverBackgroundColor: '#e11d48',
          borderRadius: totalNetWorth > 0 ? 0 : 8,
          stack: 'companyNeracaStack',
          barPercentage: 0.55,
          categoryPercentage: 0.7
        },
        {
          label: 'Ekuitas (Nilai Buku PT)',
          data: [0, Math.max(0, totalNetWorth)],
          backgroundColor: '#4f46e5',
          hoverBackgroundColor: '#4338ca',
          borderRadius: { topLeft: 8, topRight: 8, bottomLeft: 0, bottomRight: 0 },
          stack: 'companyNeracaStack',
          barPercentage: 0.55,
          categoryPercentage: 0.7
        }
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      interaction: {
        mode: 'index',
        intersect: false
      },
      plugins: {
        legend: {
          display: false
        },
        tooltip: {
          backgroundColor: 'rgba(15, 23, 42, 0.95)',
          titleFont: { size: 12, weight: 'bold' },
          bodyFont: { size: 11 },
          padding: 10,
          cornerRadius: 8,
          callbacks: {
            label: function(context) {
              const val = context.raw || 0;
              if (val === 0) return null;
              return ` ${context.dataset.label}: ${formatIDR(val)}`;
            },
            footer: function(tooltipItems) {
              if (!tooltipItems || tooltipItems.length === 0) return '';
              const dataIndex = tooltipItems[0].dataIndex;
              if (dataIndex === 0) {
                return `Total Aktiva PT: ${formatIDR(totalAktiva)}`;
              } else {
                return `Total Pasiva PT: ${formatIDR(totalPasiva)}\nStatus: ${isBalanced ? 'BALANCE ✓' : 'SELISIH ⚠'}`;
              }
            }
          }
        }
      },
      scales: {
        x: {
          stacked: true,
          grid: { display: false },
          ticks: {
            font: { weight: '600', size: 11 },
            color: '#334155'
          }
        },
        y: {
          stacked: true,
          beginAtZero: true,
          grid: { color: '#f1f5f9' },
          ticks: {
            callback: function(value) {
              if (Math.abs(value) >= 1e9) return 'Rp ' + (value / 1e9).toFixed(1) + ' M';
              if (Math.abs(value) >= 1e6) return 'Rp ' + (value / 1e6).toFixed(0) + ' Jt';
              return 'Rp ' + value.toLocaleString('id-ID');
            },
            font: { size: 10 },
            color: '#64748b'
          }
        }
      }
    }
  });
}

// ==================== 3. PT PERBULAN (DOCUMENTS) ====================
async function loadDocuments() {
  const companyId = document.getElementById('doc-filter-company').value;
  const year = document.getElementById('doc-filter-year').value;
  const month = document.getElementById('doc-filter-month').value;
  const category = document.getElementById('doc-filter-category').value;

  const tbody = document.getElementById('doc-table-body');
  tbody.innerHTML = '<tr><td colspan="8" class="text-center p-8 text-slate-400">Memuat arsip berkas PT perbulan...</td></tr>';

  try {
    let url = `${API_BASE}/documents?`;
    if (companyId) url += `company_id=${companyId}&`;
    if (year) url += `year=${year}&`;
    if (month) url += `month=${month}&`;
    if (category) url += `category=${encodeURIComponent(category)}&`;

    const res = await fetch(url, { headers: { 'Authorization': `Bearer ${authToken}`, 'Accept': 'application/json' } });
    const data = await res.json();

    tbody.innerHTML = '';
    if (!data.documents || data.documents.length === 0) {
      tbody.innerHTML = '<tr><td colspan="8" class="text-center p-8 text-slate-400">Tidak ada dokumen pada periode / filter ini.</td></tr>';
      return;
    }

    const monthNames = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

    data.documents.forEach(d => {
      const ext = d.original_filename.split('.').pop().toLowerCase();
      let badgeClass = 'badge-blue';
      if (['pdf'].includes(ext)) badgeClass = 'badge-red';
      else if (['xlsx', 'xls', 'csv'].includes(ext)) badgeClass = 'badge-green';
      else if (['png', 'jpg', 'jpeg'].includes(ext)) badgeClass = 'badge-purple';

      const sizeStr = d.file_size > 1024 * 1024
        ? `${(d.file_size / (1024 * 1024)).toFixed(2)} MB`
        : `${(d.file_size / 1024).toFixed(1)} KB`;

      const tr = document.createElement('tr');
      tr.className = 'hover:bg-slate-50 border-b border-slate-100 text-xs';
      tr.innerHTML = `
        <td class="font-bold text-slate-800 whitespace-nowrap">${monthNames[d.month]} ${d.year}</td>
        <td><span class="badge badge-gray font-semibold">${escapeHTML(d.company_name || 'PT')}</span></td>
        <td><span class="badge badge-purple">${escapeHTML(d.category)}</span></td>
        <td class="font-bold text-slate-900">
          <div>${escapeHTML(d.title)}</div>
          <div class="text-[10px] text-slate-400 font-normal">${escapeHTML(d.original_filename)}</div>
        </td>
        <td><span class="badge ${badgeClass} uppercase font-mono">${ext}</span></td>
        <td class="text-slate-500 font-mono">${sizeStr}</td>
        <td class="text-slate-600">${escapeHTML(d.uploader_name || 'Admin')}</td>
        <td class="text-center whitespace-nowrap">
          <div class="flex items-center justify-center space-x-1">
            <button onclick="openPreviewDocModal(${d.id}, '${escapeQuote(d.title)}', '${ext}')" class="btn btn-secondary btn-sm text-[11px] py-1 px-2.5">
              Lihat
            </button>
            <a href="${API_BASE}/documents/${d.id}/download" target="_blank" class="btn btn-primary btn-sm text-[11px] py-1 px-2.5">
              Unduh
            </a>
            <button onclick="handleDeleteDocument(${d.id})" class="btn btn-danger btn-sm text-[11px] py-1 px-2.5">
              Hapus
            </button>
          </div>
        </td>
      `;
      tbody.appendChild(tr);
    });
  } catch (err) {
    console.error(err);
  }
}

function resetDocFilters() {
  document.getElementById('doc-filter-company').value = '';
  document.getElementById('doc-filter-year').value = '2026';
  document.getElementById('doc-filter-month').value = '';
  document.getElementById('doc-filter-category').value = '';
  loadDocuments();
}

function openModalUploadDocument() {
  document.getElementById('upload-doc-title').value = '';
  document.getElementById('upload-doc-file').value = '';
  document.getElementById('upload-doc-notes').value = '';
  openModal('modal-upload-doc');
}

async function submitUploadDocument(e) {
  e.preventDefault();
  const fileInput = document.getElementById('upload-doc-file');
  if (!fileInput.files || fileInput.files.length === 0) {
    showToast('Pilih file yang ingin diunggah', 'error');
    return;
  }

  const btn = document.getElementById('btn-submit-doc');
  btn.disabled = true;
  btn.innerText = 'Mengunggah file...';

  const formData = new FormData();
  formData.append('file', fileInput.files[0]);
  formData.append('company_id', document.getElementById('upload-doc-company-id').value);
  formData.append('year', document.getElementById('upload-doc-year').value);
  formData.append('month', document.getElementById('upload-doc-month').value);
  formData.append('title', document.getElementById('upload-doc-title').value);
  formData.append('category', document.getElementById('upload-doc-category').value);
  formData.append('notes', document.getElementById('upload-doc-notes').value);

  try {
    const res = await fetch(`${API_BASE}/documents/upload`, {
      method: 'POST',
      headers: {
        'Authorization': `Bearer ${authToken}`,
        'Accept': 'application/json'
      },
      body: formData
    });
    const data = await res.json();
    if (!res.ok) {
      showToast(data.detail || data.message || 'Upload gagal', 'error');
      return;
    }
    showToast('Dokumen berhasil diunggah!', 'success');
    closeModal('modal-upload-doc');
    loadDocuments();
  } catch (err) {
    showToast('Terjadi kesalahan koneksi saat upload', 'error');
  } finally {
    btn.disabled = false;
    btn.innerText = 'Unggah Dokumen';
  }
}

function openPreviewDocModal(docId, title, ext) {
  document.getElementById('preview-doc-title').innerText = `Preview: ${title}`;
  const iframe = document.getElementById('preview-doc-frame');
  const img = document.getElementById('preview-doc-image');
  const fallback = document.getElementById('preview-doc-fallback');
  const dlBtn = document.getElementById('preview-doc-download-btn');

  iframe.classList.add('hidden');
  img.classList.add('hidden');
  fallback.classList.add('hidden');

  dlBtn.href = `${API_BASE}/documents/${docId}/download`;

  if (ext === 'pdf') {
    iframe.src = `${API_BASE}/documents/${docId}/view`;
    iframe.classList.remove('hidden');
  } else if (['png', 'jpg', 'jpeg', 'webp'].includes(ext)) {
    img.src = `${API_BASE}/documents/${docId}/view`;
    img.classList.remove('hidden');
  } else {
    fallback.classList.remove('hidden');
  }

  openModal('modal-preview-doc');
}

async function handleDeleteDocument(docId) {
  if (!confirm('Apakah Anda yakin ingin menghapus dokumen arsip ini?')) return;
  try {
    const res = await fetch(`${API_BASE}/documents/${docId}`, {
      method: 'DELETE',
      headers: { 'Authorization': `Bearer ${authToken}`, 'Accept': 'application/json' }
    });
    if (!res.ok) {
      showToast('Gagal menghapus dokumen', 'error');
      return;
    }
    showToast('Dokumen berhasil dihapus', 'success');
    loadDocuments();
  } catch (err) {
    showToast('Terjadi kesalahan', 'error');
  }
}

// ==================== TRANSACTION MODAL & INPUT (SKETCH) ====================
function openModalTransaction(entityType) {
  document.getElementById('tx-entity-type').value = entityType;
  document.getElementById('tx-id').value = '';
  document.getElementById('form-transaction').reset();

  const title = document.getElementById('modal-tx-title');
  title.innerText = entityType === 'pribadi'
    ? 'Catat Transaksi Rekening Koran Pribadi'
    : 'Catat Transaksi Rekening Koran Perusahaan';

  const bankSelect = document.getElementById('tx-bank-id');
  bankSelect.innerHTML = '';

  const relevantBanks = masterData.banks.filter(b => {
    if (entityType === 'pribadi') {
      return b.entity_type === 'pribadi' && (!activeProfileId || b.profile_id === parseInt(activeProfileId));
    } else {
      return b.entity_type === 'perusahaan' && (!activeCompanyId || b.company_id === parseInt(activeCompanyId));
    }
  });

  relevantBanks.forEach(b => {
    const opt = document.createElement('option');
    opt.value = b.id;
    opt.innerText = formatAccountLabel(b, true);
    opt.dataset.currency = b.currency;
    bankSelect.appendChild(opt);
  });

  const today = new Date().toISOString().split('T')[0];
  document.getElementById('tx-date-start').value = today;
  document.getElementById('tx-date-display').value = '';

  toggleDateRangeMode(false);
  onTxBankChange();
  openModal('modal-transaction');
}

function toggleDateRangeMode(isRange) {
  const endContainer = document.getElementById('tx-date-end-container');
  if (isRange) {
    endContainer.classList.remove('hidden');
  } else {
    endContainer.classList.add('hidden');
    document.getElementById('tx-date-end').value = '';
  }
  updateDateDisplayPreview();
}

function updateDateDisplayPreview() {
  const isRange = document.querySelector('input[name="tx-date-mode"]:checked')?.value === 'range';
  const start = document.getElementById('tx-date-start').value;
  const end = document.getElementById('tx-date-end').value;
  const displayInput = document.getElementById('tx-date-display');

  if (isRange && start && end) {
    displayInput.placeholder = `${formatDateShort(start)} - ${formatDateShort(end)}`;
  } else if (start) {
    displayInput.placeholder = formatDateShort(start);
  }
}

function formatDateShort(dateStr) {
  try {
    const d = new Date(dateStr);
    const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    return `${d.getDate()} ${months[d.getMonth()]} ${d.getFullYear()}`;
  } catch (e) {
    return dateStr;
  }
}

function onTxBankChange() {
  const bankSelect = document.getElementById('tx-bank-id');
  const selectedOpt = bankSelect.options[bankSelect.selectedIndex];
  if (!selectedOpt) return;

  const curr = selectedOpt.dataset.currency || 'IDR';
  document.getElementById('tx-currency').value = curr;
  onTxCurrencyChange();
}

function onTxCurrencyChange() {
  const curr = document.getElementById('tx-currency').value;
  const rateInput = document.getElementById('tx-exchange-rate');

  if (curr === 'IDR') {
    rateInput.value = 1;
    rateInput.readOnly = true;
  } else {
    rateInput.readOnly = false;
    const found = masterData.currencies.find(c => c.code === curr);
    rateInput.value = found ? found.default_rate : 1;
  }
  calculateTxTotalIDR();
}

function calculateTxTotalIDR() {
  const nom = parseFloat(document.getElementById('tx-nominal').value) || 0;
  const rate = parseFloat(document.getElementById('tx-exchange-rate').value) || 1;
  const total = nom * rate;
  document.getElementById('tx-total-idr-display').value = formatIDR(total);
}

async function submitTransaction(e) {
  e.preventDefault();
  const txId = document.getElementById('tx-id').value;
  const entityType = document.getElementById('tx-entity-type').value;
  const bankId = parseInt(document.getElementById('tx-bank-id').value);
  const isRange = document.querySelector('input[name="tx-date-mode"]:checked')?.value === 'range';
  const startDate = document.getElementById('tx-date-start').value;
  const endDate = document.getElementById('tx-date-end').value;
  let dateDisplay = document.getElementById('tx-date-display').value.trim();

  if (!dateDisplay) {
    dateDisplay = isRange && endDate ? `${formatDateShort(startDate)} - ${formatDateShort(endDate)}` : formatDateShort(startDate);
  }

  const payload = {
    entity_type: entityType,
    profile_id: entityType === 'pribadi' ? parseInt(activeProfileId) : null,
    company_id: entityType === 'perusahaan' ? parseInt(activeCompanyId) : null,
    bank_account_id: bankId,
    date_type: isRange ? 'range' : 'single',
    trans_date: startDate,
    trans_date_end: isRange ? endDate : null,
    date_display: dateDisplay,
    description: document.getElementById('tx-description').value.trim(),
    currency: document.getElementById('tx-currency').value,
    nominal: parseFloat(document.getElementById('tx-nominal').value),
    exchange_rate: parseFloat(document.getElementById('tx-exchange-rate').value),
    mutation_type: document.getElementById('tx-mutation-type').value,
    from_party_name: document.getElementById('tx-from-party').value.trim(),
    to_party_name: document.getElementById('tx-to-party').value.trim(),
    category_name: document.getElementById('tx-category').value,
    notes: document.getElementById('tx-notes').value.trim()
  };

  const btn = document.getElementById('btn-save-tx');
  btn.disabled = true;

  try {
    let res;
    if (txId) {
      res = await fetch(`${API_BASE}/transactions/${txId}`, {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json', 'Authorization': `Bearer ${authToken}`, 'Accept': 'application/json' },
        body: JSON.stringify(payload)
      });
    } else {
      res = await fetch(`${API_BASE}/transactions`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Authorization': `Bearer ${authToken}`, 'Accept': 'application/json' },
        body: JSON.stringify(payload)
      });
    }

    const data = await res.json();
    if (!res.ok) {
      showToast(data.detail || data.message || 'Gagal menyimpan transaksi', 'error');
      return;
    }

    showToast('Transaksi berhasil disimpan!', 'success');
    closeModal('modal-transaction');
    await loadMasterData();
    if (entityType === 'pribadi') loadPribadiData();
    else loadCompanyData();
  } catch (err) {
    showToast('Terjadi kesalahan koneksi', 'error');
  } finally {
    btn.disabled = false;
  }
}

// Quick edit description inline modal
function openQuickEditModal(id, desc, from, to, notes) {
  document.getElementById('quick-edit-tx-id').value = id;
  document.getElementById('quick-edit-description').value = desc;
  document.getElementById('quick-edit-from').value = from;
  document.getElementById('quick-edit-to').value = to;
  document.getElementById('quick-edit-notes').value = notes;
  openModal('modal-quick-edit');
}

async function submitQuickEdit(e) {
  e.preventDefault();
  const txId = document.getElementById('quick-edit-tx-id').value;
  const payload = {
    description: document.getElementById('quick-edit-description').value.trim(),
    from_party_name: document.getElementById('quick-edit-from').value.trim(),
    to_party_name: document.getElementById('quick-edit-to').value.trim(),
    notes: document.getElementById('quick-edit-notes').value.trim()
  };

  try {
    const res = await fetch(`${API_BASE}/transactions/${txId}`, {
      method: 'PUT',
      headers: { 'Content-Type': 'application/json', 'Authorization': `Bearer ${authToken}`, 'Accept': 'application/json' },
      body: JSON.stringify(payload)
    });
    if (!res.ok) {
      showToast('Gagal mengubah keterangan', 'error');
      return;
    }
    showToast('Keterangan berhasil diperbarui!', 'success');
    closeModal('modal-quick-edit');
    if (currentMainTab === 'pribadi') loadPribadiData();
    else loadCompanyData();
  } catch (err) {
    showToast('Terjadi kesalahan', 'error');
  }
}

async function handleDeleteTransaction(txId) {
  if (!confirm('Apakah Anda yakin ingin menghapus transaksi ini?')) return;
  try {
    const res = await fetch(`${API_BASE}/transactions/${txId}`, {
      method: 'DELETE',
      headers: { 'Authorization': `Bearer ${authToken}`, 'Accept': 'application/json' }
    });
    if (!res.ok) {
      showToast('Gagal menghapus transaksi', 'error');
      return;
    }
    showToast('Transaksi berhasil dihapus', 'success');
    if (currentMainTab === 'pribadi') loadPribadiData();
    else loadCompanyData();
  } catch (err) {
    showToast('Terjadi kesalahan', 'error');
  }
}

// ==================== 4. DATA MASTER VIEW ====================
function switchMasterSubTab(subtab) {
  currentMasterSubTab = subtab;
  ['bank', 'categories', 'currencies', 'companies'].forEach(s => {
    const btn = document.getElementById(`master-subtab-${s}`);
    const view = document.getElementById(`master-view-${s}`);
    if (s === subtab) {
      if (btn) btn.className = 'pb-3 border-b-2 border-blue-600 text-blue-600 font-bold';
      view?.classList.remove('hidden');
    } else {
      if (btn) btn.className = 'pb-3 border-b-2 border-transparent text-slate-500 hover:text-slate-800 font-semibold';
      view?.classList.add('hidden');
    }
  });
  renderMasterTables();
}

function renderMasterTables() {
  const bankTbody = document.getElementById('master-bank-tbody');
  if (bankTbody) {
    bankTbody.innerHTML = '';
    masterData.banks.forEach(b => {
      bankTbody.innerHTML += `
        <tr class="hover:bg-slate-50 border-b border-slate-100 text-xs">
          <td><span class="badge ${b.entity_type === 'pribadi' ? 'badge-blue' : 'badge-purple'} uppercase">${b.entity_type}</span></td>
          <td class="font-bold text-slate-900">${escapeHTML(b.profile_name || b.company_name || '-')}</td>
          <td class="font-semibold text-slate-800">${escapeHTML(b.bank_name)}</td>
          <td class="font-mono text-slate-600">${escapeHTML(b.account_number)}</td>
          <td>${escapeHTML(b.account_name)}</td>
          <td><span class="badge badge-gray uppercase">${b.account_category}</span></td>
          <td class="font-bold text-blue-700">${b.currency}</td>
          <td class="text-right font-black text-slate-900">${formatNumber(b.initial_balance)}</td>
          <td class="text-center whitespace-nowrap">
            <button onclick="openModalEditBank(${b.id})" class="btn btn-secondary btn-sm text-[11px] py-1 px-2.5 mr-1 font-semibold" title="Edit Akun Bank & Saldo Awal">Edit</button>
            <button onclick="handleDeleteBank(${b.id})" class="btn btn-danger btn-sm text-[11px] py-1 px-2">Hapus</button>
          </td>
        </tr>
      `;
    });
  }

  const catTbody = document.getElementById('master-categories-tbody');
  if (catTbody) {
    catTbody.innerHTML = '';
    masterData.categories.forEach(c => {
      catTbody.innerHTML += `
        <tr class="hover:bg-slate-50 border-b border-slate-100 text-xs">
          <td class="font-bold text-slate-900">${escapeHTML(c.name)}</td>
          <td><span class="badge badge-purple uppercase">${c.type}</span></td>
          <td><span class="inline-block w-4 h-4 rounded" style="background-color: ${c.color}"></span></td>
          <td class="text-center whitespace-nowrap">
            <button onclick="openModalEditCategory(${c.id})" class="btn btn-secondary btn-sm text-[11px] py-1 px-2.5 mr-1 font-semibold" title="Edit Kategori">Edit</button>
            <button onclick="handleDeleteCategory(${c.id}, '${escapeQuote(c.name)}')" class="btn btn-danger btn-sm text-[11px] py-1 px-2 font-semibold">Hapus</button>
          </td>
        </tr>
      `;
    });
  }

  const currTbody = document.getElementById('master-currencies-tbody');
  if (currTbody) {
    currTbody.innerHTML = '';
    masterData.currencies.forEach(c => {
      currTbody.innerHTML += `
        <tr class="hover:bg-slate-50 border-b border-slate-100 text-xs">
          <td class="font-bold text-blue-700 font-mono">${c.code}</td>
          <td class="font-semibold text-slate-900">${escapeHTML(c.name)}</td>
          <td class="font-bold text-slate-600">${c.symbol}</td>
          <td class="text-right font-extrabold text-slate-900">${formatNumber(c.default_rate)}</td>
          <td class="text-center whitespace-nowrap">
            <button onclick="openModalEditCurrency('${escapeQuote(c.code)}')" class="btn btn-secondary btn-sm text-[11px] py-1 px-2.5 mr-1 font-semibold" title="Edit Kurs">Edit</button>
            ${c.code === 'IDR' ? '' : `<button onclick="handleDeleteCurrency('${escapeQuote(c.code)}')" class="btn btn-danger btn-sm text-[11px] py-1 px-2 font-semibold">Hapus</button>`}
          </td>
        </tr>
      `;
    });
  }

  const compTbody = document.getElementById('master-companies-tbody');
  if (compTbody) {
    compTbody.innerHTML = '';
    masterData.companies.forEach(c => {
      compTbody.innerHTML += `
        <tr class="hover:bg-slate-50 border-b border-slate-100 text-xs">
          <td class="font-bold text-slate-900">${escapeHTML(c.name)}</td>
          <td class="font-mono text-slate-500">${escapeHTML(c.code || '-')}</td>
          <td>
            <span class="badge ${c.parent_id ? 'badge-blue' : 'badge-purple'}">
              ${c.parent_id ? 'Anak Perusahaan' : 'Holding (Induk)'}
            </span>
          </td>
          <td class="font-mono text-slate-600">${escapeHTML(c.npwp || '-')}</td>
          <td class="text-slate-500">${escapeHTML(c.address || '-')}</td>
          <td class="text-center whitespace-nowrap">
            <button onclick="openModalEditCompany(${c.id})" class="btn btn-secondary btn-sm text-[11px] py-1 px-2.5 mr-1 font-semibold" title="Edit Perusahaan">Edit</button>
            <button onclick="handleDeleteCompany(${c.id}, '${escapeQuote(c.name)}')" class="btn btn-danger btn-sm text-[11px] py-1 px-2 font-semibold">Hapus</button>
          </td>
        </tr>
      `;
    });
  }
}

function openModalAddBank() {
  document.getElementById('form-add-bank').reset();
  document.getElementById('edit-bank-id').value = '';
  document.getElementById('modal-bank-title').innerText = 'Tambah Akun Bank Baru';
  document.getElementById('btn-save-bank').innerText = 'Simpan Akun Bank';
  toggleBankEntityOwnerFields();
  openModal('modal-add-bank');
}

function openModalEditBank(bankId) {
  const b = masterData.banks.find(x => x.id === bankId);
  if (!b) return;

  document.getElementById('form-add-bank').reset();
  document.getElementById('edit-bank-id').value = b.id;
  document.getElementById('modal-bank-title').innerText = 'Edit Akun Bank & Saldo Awal';
  document.getElementById('btn-save-bank').innerText = 'Perbarui Akun Bank';

  document.getElementById('new-bank-entity-type').value = b.entity_type;
  toggleBankEntityOwnerFields();

  if (b.entity_type === 'pribadi') {
    document.getElementById('new-bank-profile-id').value = b.profile_id || '';
  } else {
    document.getElementById('new-bank-company-id').value = b.company_id || '';
  }

  document.getElementById('new-bank-name').value = b.bank_name || '';
  document.getElementById('new-bank-account-num').value = b.account_number || '';
  document.getElementById('new-bank-account-name').value = b.account_name || '';
  document.getElementById('new-bank-currency').value = b.currency || 'IDR';
  document.getElementById('new-bank-category').value = b.account_category || 'tabungan';
  document.getElementById('new-bank-initial-bal').value = b.initial_balance !== undefined ? b.initial_balance : 0;
  document.getElementById('new-bank-notes').value = b.notes || '';

  openModal('modal-add-bank');
}

function toggleBankEntityOwnerFields() {
  const type = document.getElementById('new-bank-entity-type').value;
  const profContainer = document.getElementById('new-bank-profile-container');
  const compContainer = document.getElementById('new-bank-company-container');
  if (type === 'pribadi') {
    profContainer.classList.remove('hidden');
    compContainer.classList.add('hidden');
  } else {
    profContainer.classList.add('hidden');
    compContainer.classList.remove('hidden');
  }
}

async function submitAddBank(e) {
  e.preventDefault();
  const entityType = document.getElementById('new-bank-entity-type').value;
  const editId = document.getElementById('edit-bank-id').value;
  const isEdit = !!editId;

  const payload = {
    entity_type: entityType,
    profile_id: entityType === 'pribadi' ? parseInt(document.getElementById('new-bank-profile-id').value) : null,
    company_id: entityType === 'perusahaan' ? parseInt(document.getElementById('new-bank-company-id').value) : null,
    bank_name: document.getElementById('new-bank-name').value.trim(),
    account_number: document.getElementById('new-bank-account-num').value.trim(),
    account_name: document.getElementById('new-bank-account-name').value.trim(),
    account_category: document.getElementById('new-bank-category').value,
    currency: document.getElementById('new-bank-currency').value,
    initial_balance: parseFloat(document.getElementById('new-bank-initial-bal').value) || 0,
    notes: document.getElementById('new-bank-notes').value.trim()
  };

  const url = isEdit ? `${API_BASE}/master/banks/${editId}` : `${API_BASE}/master/banks`;
  const method = isEdit ? 'PUT' : 'POST';

  try {
    const res = await fetch(url, {
      method: method,
      headers: { 'Content-Type': 'application/json', 'Authorization': `Bearer ${authToken}`, 'Accept': 'application/json' },
      body: JSON.stringify(payload)
    });
    if (!res.ok) {
      showToast(isEdit ? 'Gagal memperbarui akun bank' : 'Gagal menambah akun bank', 'error');
      return;
    }
    showToast(isEdit ? 'Akun bank dan saldo awal berhasil diperbarui!' : 'Akun bank berhasil ditambahkan!', 'success');
    closeModal('modal-add-bank');
    await loadMasterData();
    renderMasterTables();
    if (currentMainTab === 'pribadi') loadPribadiData();
    else if (currentMainTab === 'perusahaan') loadCompanyData();
  } catch (err) {
    showToast('Terjadi kesalahan', 'error');
  }
}

async function handleDeleteBank(bankId) {
  if (!confirm('Hapus akun bank ini? Seluruh mutasi terkait juga akan terhapus.')) return;
  try {
    const res = await fetch(`${API_BASE}/master/banks/${bankId}`, {
      method: 'DELETE',
      headers: { 'Authorization': `Bearer ${authToken}`, 'Accept': 'application/json' }
    });
    if (!res.ok) {
      showToast('Gagal menghapus akun bank', 'error');
      return;
    }
    showToast('Akun bank berhasil dihapus', 'success');
    await loadMasterData();
    renderMasterTables();
    if (currentMainTab === 'pribadi') loadPribadiData();
    else if (currentMainTab === 'perusahaan') loadCompanyData();
  } catch (err) {
    showToast('Terjadi kesalahan', 'error');
  }
}

// ==================== MASTER: KATEGORI TRANSAKSI ====================
function openModalAddCategory() {
  document.getElementById('form-add-category')?.reset();
  document.getElementById('edit-category-id').value = '';
  document.getElementById('modal-category-title').innerText = 'Tambah Kategori Transaksi';
  document.getElementById('btn-save-category').innerText = 'Simpan Kategori';
  openModal('modal-add-category');
}

function openModalEditCategory(id) {
  const c = masterData.categories.find(x => x.id === id);
  if (!c) return;
  document.getElementById('form-add-category')?.reset();
  document.getElementById('edit-category-id').value = c.id;
  document.getElementById('modal-category-title').innerText = 'Edit Kategori Transaksi';
  document.getElementById('btn-save-category').innerText = 'Perbarui Kategori';
  document.getElementById('new-cat-name').value = c.name || '';
  document.getElementById('new-cat-type').value = c.type || 'all';
  document.getElementById('new-cat-color').value = c.color || '#3b82f6';
  openModal('modal-add-category');
}

async function submitAddCategory(e) {
  e.preventDefault();
  const editId = document.getElementById('edit-category-id').value;
  const isEdit = editId && editId.trim() !== '';
  const payload = {
    name: document.getElementById('new-cat-name').value.trim(),
    type: document.getElementById('new-cat-type').value,
    color: document.getElementById('new-cat-color').value
  };
  const url = isEdit ? `${API_BASE}/master/categories/${editId}` : `${API_BASE}/master/categories`;
  const method = isEdit ? 'PUT' : 'POST';

  try {
    const res = await fetch(url, {
      method: method,
      headers: { 'Content-Type': 'application/json', 'Authorization': `Bearer ${authToken}`, 'Accept': 'application/json' },
      body: JSON.stringify(payload)
    });
    const data = await res.json();
    if (!res.ok) {
      showToast(data.detail || data.message || 'Gagal menyimpan kategori', 'error');
      return;
    }
    showToast(isEdit ? 'Kategori berhasil diperbarui' : 'Kategori berhasil ditambahkan', 'success');
    closeModal('modal-add-category');
    await loadMasterData();
    renderMasterTables();
  } catch (err) {
    showToast('Terjadi kesalahan', 'error');
  }
}

async function handleDeleteCategory(id, name) {
  if (!confirm(`Apakah Anda yakin ingin menghapus kategori "${name}"?`)) return;
  try {
    const res = await fetch(`${API_BASE}/master/categories/${id}`, {
      method: 'DELETE',
      headers: { 'Authorization': `Bearer ${authToken}`, 'Accept': 'application/json' }
    });
    const data = await res.json();
    if (!res.ok) {
      showToast(data.detail || data.message || 'Gagal menghapus kategori', 'error');
      return;
    }
    showToast('Kategori berhasil dihapus', 'success');
    await loadMasterData();
    renderMasterTables();
  } catch (err) {
    showToast('Terjadi kesalahan', 'error');
  }
}

// ==================== MASTER: MATA UANG & KURS ====================
function openModalAddCurrency() {
  document.getElementById('form-add-currency')?.reset();
  document.getElementById('edit-currency-is-edit').value = '0';
  document.getElementById('new-curr-code').readOnly = false;
  document.getElementById('modal-currency-title').innerText = 'Tambah Mata Uang & Kurs';
  document.getElementById('btn-save-currency').innerText = 'Simpan Mata Uang';
  openModal('modal-add-currency');
}

function openModalEditCurrency(code) {
  const c = masterData.currencies.find(x => x.code === code);
  if (!c) return;
  document.getElementById('form-add-currency')?.reset();
  document.getElementById('edit-currency-is-edit').value = '1';
  document.getElementById('new-curr-code').value = c.code;
  document.getElementById('new-curr-code').readOnly = true;
  document.getElementById('modal-currency-title').innerText = `Edit Mata Uang & Kurs (${c.code})`;
  document.getElementById('btn-save-currency').innerText = 'Perbarui Kurs';
  document.getElementById('new-curr-name').value = c.name || '';
  document.getElementById('new-curr-symbol').value = c.symbol || '';
  document.getElementById('new-curr-rate').value = c.default_rate !== undefined ? c.default_rate : 1;
  openModal('modal-add-currency');
}

async function submitAddCurrency(e) {
  e.preventDefault();
  const isEdit = document.getElementById('edit-currency-is-edit').value === '1';
  const code = document.getElementById('new-curr-code').value.trim().toUpperCase();
  const payload = {
    code: code,
    name: document.getElementById('new-curr-name').value.trim(),
    symbol: document.getElementById('new-curr-symbol').value.trim(),
    default_rate: parseFloat(document.getElementById('new-curr-rate').value) || 1
  };
  const url = isEdit ? `${API_BASE}/master/currencies/${code}` : `${API_BASE}/master/currencies`;
  const method = isEdit ? 'PUT' : 'POST';

  try {
    const res = await fetch(url, {
      method: method,
      headers: { 'Content-Type': 'application/json', 'Authorization': `Bearer ${authToken}`, 'Accept': 'application/json' },
      body: JSON.stringify(payload)
    });
    const data = await res.json();
    if (!res.ok) {
      showToast(data.detail || data.message || 'Gagal menyimpan mata uang', 'error');
      return;
    }
    showToast(isEdit ? 'Mata uang & kurs berhasil diperbarui' : 'Mata uang baru berhasil ditambahkan', 'success');
    closeModal('modal-add-currency');
    await loadMasterData();
    renderMasterTables();
  } catch (err) {
    showToast('Terjadi kesalahan', 'error');
  }
}

async function handleDeleteCurrency(code) {
  if (code.toUpperCase() === 'IDR') {
    showToast('Mata uang IDR adalah mata uang dasar dan tidak dapat dihapus', 'error');
    return;
  }
  if (!confirm(`Apakah Anda yakin ingin menghapus mata uang ${code}?`)) return;
  try {
    const res = await fetch(`${API_BASE}/master/currencies/${code}`, {
      method: 'DELETE',
      headers: { 'Authorization': `Bearer ${authToken}`, 'Accept': 'application/json' }
    });
    const data = await res.json();
    if (!res.ok) {
      showToast(data.detail || data.message || 'Gagal menghapus mata uang', 'error');
      return;
    }
    showToast('Mata uang berhasil dihapus', 'success');
    await loadMasterData();
    renderMasterTables();
  } catch (err) {
    showToast('Terjadi kesalahan', 'error');
  }
}

// ==================== MASTER: PERUSAHAAN & ANAK PT ====================
function populateCompanyParentSelect(excludeId = null) {
  const parentCompanySelect = document.getElementById('new-company-parent-id');
  if (!parentCompanySelect) return;
  parentCompanySelect.innerHTML = '<option value="">-- Tidak Ada (Perusahaan Induk / Mandiri) --</option>';
  masterData.companies.filter(c => !c.parent_id && (!excludeId || c.id !== excludeId)).forEach(c => {
    const opt = document.createElement('option');
    opt.value = c.id;
    opt.innerText = c.name;
    parentCompanySelect.appendChild(opt);
  });
}

function openModalAddCompany() {
  document.getElementById('form-add-company')?.reset();
  document.getElementById('edit-company-id').value = '';
  document.getElementById('modal-company-title').innerText = 'Tambah Perusahaan (Induk / Anak PT)';
  document.getElementById('btn-save-company').innerText = 'Simpan Perusahaan';
  populateCompanyParentSelect();
  openModal('modal-add-company');
}

function openModalEditCompany(id) {
  const c = masterData.companies.find(x => x.id === id);
  if (!c) return;
  document.getElementById('form-add-company')?.reset();
  document.getElementById('edit-company-id').value = c.id;
  document.getElementById('modal-company-title').innerText = 'Edit Perusahaan';
  document.getElementById('btn-save-company').innerText = 'Perbarui Perusahaan';
  populateCompanyParentSelect(c.id);
  document.getElementById('new-company-name').value = c.name || '';
  document.getElementById('new-company-code').value = c.code || '';
  document.getElementById('new-company-parent-id').value = c.parent_id || '';
  document.getElementById('new-company-npwp').value = c.npwp || '';
  document.getElementById('new-company-address').value = c.address || '';
  openModal('modal-add-company');
}

async function submitAddCompany(e) {
  e.preventDefault();
  const editId = document.getElementById('edit-company-id').value;
  const isEdit = editId && editId.trim() !== '';
  const parentIdVal = document.getElementById('new-company-parent-id').value;
  const payload = {
    name: document.getElementById('new-company-name').value.trim(),
    code: document.getElementById('new-company-code').value.trim(),
    parent_id: parentIdVal ? parseInt(parentIdVal) : null,
    npwp: document.getElementById('new-company-npwp').value.trim(),
    address: document.getElementById('new-company-address').value.trim()
  };
  const url = isEdit ? `${API_BASE}/master/companies/${editId}` : `${API_BASE}/master/companies`;
  const method = isEdit ? 'PUT' : 'POST';

  try {
    const res = await fetch(url, {
      method: method,
      headers: { 'Content-Type': 'application/json', 'Authorization': `Bearer ${authToken}`, 'Accept': 'application/json' },
      body: JSON.stringify(payload)
    });
    const data = await res.json();
    if (!res.ok) {
      showToast(data.detail || data.message || 'Gagal menyimpan perusahaan', 'error');
      return;
    }
    showToast(isEdit ? 'Perusahaan berhasil diperbarui' : 'Perusahaan berhasil ditambahkan', 'success');
    closeModal('modal-add-company');
    await loadMasterData();
    renderMasterTables();
  } catch (err) {
    showToast('Terjadi kesalahan', 'error');
  }
}

async function handleDeleteCompany(id, name) {
  if (!confirm(`Apakah Anda yakin ingin menghapus perusahaan "${name}"?`)) return;
  try {
    const res = await fetch(`${API_BASE}/master/companies/${id}`, {
      method: 'DELETE',
      headers: { 'Authorization': `Bearer ${authToken}`, 'Accept': 'application/json' }
    });
    const data = await res.json();
    if (!res.ok) {
      showToast(data.detail || data.message || 'Gagal menghapus perusahaan', 'error');
      return;
    }
    showToast('Perusahaan berhasil dihapus', 'success');
    await loadMasterData();
    renderMasterTables();
  } catch (err) {
    showToast('Terjadi kesalahan', 'error');
  }
}

// ==================== 5. KELOLA USER & HAK AKSES (SUPERADMIN) ====================
let cachedUsersList = [];

async function loadUsersTable() {
  const tbody = document.getElementById('users-table-body');
  tbody.innerHTML = '<tr><td colspan="9" class="text-center p-8 text-slate-400">Memuat daftar pengguna...</td></tr>';

  try {
    const res = await fetch(`${API_BASE}/users`, {
      headers: { 'Authorization': `Bearer ${authToken}`, 'Accept': 'application/json' }
    });
    const data = await res.json();
    tbody.innerHTML = '';

    if (!data.users || data.users.length === 0) {
      tbody.innerHTML = '<tr><td colspan="7" class="text-center p-8 text-slate-400">Tidak ada user terdaftar.</td></tr>';
      return;
    }

    cachedUsersList = data.users;

    data.users.forEach(u => {
      const isSuper = u.role === 'superadmin';
      let menuBadges = '';
      if (isSuper) {
        menuBadges = '<span class="badge badge-yellow font-bold text-[10px]">Semua Menu (Superadmin)</span>';
      } else {
        const badges = [];
        if (u.can_access_pribadi) badges.push('<span class="badge badge-blue text-[10px]">Pribadi</span>');
        if (u.can_access_perusahaan) badges.push('<span class="badge badge-purple text-[10px]">Perusahaan</span>');
        if (u.can_access_pt_perbulan) badges.push('<span class="badge badge-yellow text-[10px]">PT Perbulan</span>');
        if (u.can_access_loans) badges.push('<span class="badge badge-green text-[10px]">Cicilan & Piutang</span>');
        if (u.can_access_saham) badges.push('<span class="badge badge-indigo text-[10px]">Saham & Modal</span>');
        if (u.can_manage_master) badges.push('<span class="badge badge-cyan text-[10px]">Data Master</span>');
        if (u.can_manage_users) badges.push('<span class="badge badge-red text-[10px]">Kelola Pengguna</span>');

        if (badges.length === 0) {
          menuBadges = '<span class="text-slate-400 italic text-[11px]">Belum ada menu diizinkan</span>';
        } else {
          menuBadges = `<div class="flex flex-wrap gap-1 max-w-sm">${badges.join('')}</div>`;
        }
      }

      const tr = document.createElement('tr');
      tr.className = 'hover:bg-slate-50 border-b border-slate-100 text-xs';
      tr.innerHTML = `
        <td class="font-bold text-slate-900">${escapeHTML(u.username)}</td>
        <td class="font-medium text-slate-800">${escapeHTML(u.name || u.full_name)}</td>
        <td class="font-mono text-xs text-blue-700 font-semibold bg-slate-50 px-2 py-1 rounded">${escapeHTML(u.password || '-')}</td>
        <td>
          <span class="badge ${isSuper ? 'badge-yellow' : 'badge-blue'} font-bold">
            ${isSuper ? 'Superadmin' : 'User Biasa'}
          </span>
        </td>
        <td>
          <span class="badge ${u.is_active ? 'badge-green' : 'badge-red'}">
            ${u.is_active ? 'Aktif' : 'Nonaktif'}
          </span>
        </td>
        <td>
          ${menuBadges}
        </td>
        <td class="text-center whitespace-nowrap">
          <button onclick="openUserPermissionsModal(${u.id})" class="btn btn-primary btn-sm text-[11px] py-1 px-2.5 mr-1 font-semibold" title="Edit Profil & Hak Akses">
            Edit & Hak Akses
          </button>
          ${currentUser && currentUser.id === u.id ? '' : `<button onclick="handleDeleteUser(${u.id}, '${escapeQuote(u.username)}')" class="btn btn-danger btn-sm text-[11px] py-1 px-2 font-semibold">Hapus</button>`}
        </td>
      `;
      tbody.appendChild(tr);
    });
  } catch (err) {
    console.error(err);
  }
}

function toggleAllUserMenuPerms(check) {
  ['perm-can-pribadi', 'perm-can-perusahaan', 'perm-can-pt-perbulan', 'perm-can-loans', 'perm-can-saham', 'perm-can-master', 'perm-can-users'].forEach(id => {
    const el = document.getElementById(id);
    if (el) el.checked = check;
  });
}

function toggleNewUserMenuPerms(check) {
  ['new-perm-can-pribadi', 'new-perm-can-perusahaan', 'new-perm-can-pt-perbulan', 'new-perm-can-loans', 'new-perm-can-saham', 'new-perm-can-master', 'new-perm-can-users'].forEach(id => {
    const el = document.getElementById(id);
    if (el) el.checked = check;
  });
}

function openModalCreateUser() {
  document.getElementById('form-create-user').reset();
  toggleNewUserMenuPerms(true);
  const masterEl = document.getElementById('new-perm-can-master');
  const usersEl = document.getElementById('new-perm-can-users');
  if (masterEl) masterEl.checked = false;
  if (usersEl) usersEl.checked = false;
  openModal('modal-create-user');
}

async function submitCreateUser(e) {
  e.preventDefault();
  const payload = {
    username: document.getElementById('new-user-username').value.trim(),
    full_name: document.getElementById('new-user-fullname').value.trim(),
    password: document.getElementById('new-user-password').value,
    role: document.getElementById('new-user-role').value,
    can_access_pribadi: document.getElementById('new-perm-can-pribadi')?.checked ?? true,
    can_access_perusahaan: document.getElementById('new-perm-can-perusahaan')?.checked ?? true,
    can_access_pt_perbulan: document.getElementById('new-perm-can-pt-perbulan')?.checked ?? true,
    can_access_loans: document.getElementById('new-perm-can-loans')?.checked ?? true,
    can_access_saham: document.getElementById('new-perm-can-saham')?.checked ?? true,
    can_manage_master: document.getElementById('new-perm-can-master')?.checked ?? false,
    can_manage_users: document.getElementById('new-perm-can-users')?.checked ?? false,
  };

  try {
    const res = await fetch(`${API_BASE}/users`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'Authorization': `Bearer ${authToken}`, 'Accept': 'application/json' },
      body: JSON.stringify(payload)
    });
    const data = await res.json();
    if (!res.ok) {
      showToast(data.detail || data.message || 'Gagal membuat user', 'error');
      return;
    }
    showToast('User berhasil dibuat!', 'success');
    closeModal('modal-create-user');
    loadUsersTable();
  } catch (err) {
    showToast('Terjadi kesalahan', 'error');
  }
}

async function openUserPermissionsModal(userId) {
  let user = cachedUsersList.find(u => u.id === userId);
  if (!user) {
    try {
      const res = await fetch(`${API_BASE}/users`, {
        headers: { 'Authorization': `Bearer ${authToken}`, 'Accept': 'application/json' }
      });
      const data = await res.json();
      cachedUsersList = data.users || [];
      user = cachedUsersList.find(u => u.id === userId);
    } catch (err) {
      showToast('Gagal memuat data pengguna', 'error');
      return;
    }
  }

  if (!user) return;

  document.getElementById('perm-user-id').value = user.id;
  document.getElementById('perm-user-subtitle').innerText = `Edit profil & hak akses: ${user.name || user.full_name} (@${user.username})`;

  document.getElementById('perm-user-username').value = user.username || '';
  document.getElementById('perm-user-fullname').value = user.name || user.full_name || '';
  document.getElementById('perm-user-password').value = '';
  document.getElementById('perm-user-role').value = user.role || 'user';
  document.getElementById('perm-user-status').value = user.is_active ? '1' : '0';

  const isSuper = user.role === 'superadmin';
  document.getElementById('perm-can-pribadi').checked = isSuper || user.can_access_pribadi == true || user.can_access_pribadi == 1;
  document.getElementById('perm-can-perusahaan').checked = isSuper || user.can_access_perusahaan == true || user.can_access_perusahaan == 1;
  document.getElementById('perm-can-pt-perbulan').checked = isSuper || user.can_access_pt_perbulan == true || user.can_access_pt_perbulan == 1;
  document.getElementById('perm-can-loans').checked = isSuper || user.can_access_loans == true || user.can_access_loans == 1;
  document.getElementById('perm-can-saham').checked = isSuper || user.can_access_saham == true || user.can_access_saham == 1;
  document.getElementById('perm-can-master').checked = isSuper || user.can_manage_master == true || user.can_manage_master == 1;
  document.getElementById('perm-can-users').checked = isSuper || user.can_manage_users == true || user.can_manage_users == 1;

  document.getElementById('perm-can-edit').checked = user.can_edit_transactions == true || user.can_edit_transactions == 1;
  document.getElementById('perm-can-delete').checked = user.can_delete_transactions == true || user.can_delete_transactions == 1;

  openModal('modal-user-permissions');
}

async function submitUserPermissions(e) {
  e.preventDefault();
  const userId = document.getElementById('perm-user-id').value;
  const username = document.getElementById('perm-user-username').value.trim();
  const fullName = document.getElementById('perm-user-fullname').value.trim();
  const password = document.getElementById('perm-user-password').value;
  const role = document.getElementById('perm-user-role').value;
  const status = document.getElementById('perm-user-status').value;

  const payload = {
    username: username,
    full_name: fullName,
    name: fullName,
    role: role,
    is_active: status === '1',
    can_access_pribadi: document.getElementById('perm-can-pribadi').checked,
    pribadi_profile_ids: '*',
    can_access_perusahaan: document.getElementById('perm-can-perusahaan').checked,
    company_ids: '*',
    can_access_pt_perbulan: document.getElementById('perm-can-pt-perbulan').checked,
    pt_perbulan_company_ids: '*',
    can_access_loans: document.getElementById('perm-can-loans').checked,
    can_access_saham: document.getElementById('perm-can-saham').checked,
    can_manage_master: document.getElementById('perm-can-master').checked,
    can_manage_users: document.getElementById('perm-can-users').checked,
    can_edit_transactions: document.getElementById('perm-can-edit').checked,
    can_delete_transactions: document.getElementById('perm-can-delete').checked
  };

  if (password && password.trim() !== '') {
    payload.password = password.trim();
  }

  try {
    const res = await fetch(`${API_BASE}/users/${userId}`, {
      method: 'PUT',
      headers: { 'Content-Type': 'application/json', 'Authorization': `Bearer ${authToken}`, 'Accept': 'application/json' },
      body: JSON.stringify(payload)
    });
    const data = await res.json();
    if (!res.ok) {
      showToast(data.detail || data.message || 'Gagal memperbarui data user', 'error');
      return;
    }

    showToast('Data user & hak akses berhasil diperbarui!', 'success');
    closeModal('modal-user-permissions');

    if (currentUser && currentUser.id === parseInt(userId)) {
      currentUser.username = username;
      currentUser.name = fullName;
      currentUser.role = role;
      currentUser.can_access_pribadi = payload.can_access_pribadi;
      currentUser.can_access_perusahaan = payload.can_access_perusahaan;
      currentUser.can_access_pt_perbulan = payload.can_access_pt_perbulan;
      currentUser.can_access_loans = payload.can_access_loans;
      currentUser.can_access_saham = payload.can_access_saham;
      currentUser.can_manage_master = payload.can_manage_master;
      currentUser.can_manage_users = payload.can_manage_users;
      updateNavUserInfo();
    }

    loadUsersTable();
  } catch (err) {
    showToast('Terjadi kesalahan saat memperbarui data', 'error');
  }
}

async function handleDeleteUser(userId, username) {
  if (!confirm(`Apakah Anda yakin ingin menghapus user "${username}"?`)) return;

  try {
    const res = await fetch(`${API_BASE}/users/${userId}`, {
      method: 'DELETE',
      headers: { 'Authorization': `Bearer ${authToken}`, 'Accept': 'application/json' }
    });
    const data = await res.json();
    if (!res.ok) {
      showToast(data.detail || data.message || 'Gagal menghapus user', 'error');
      return;
    }
    showToast('User berhasil dihapus', 'success');
    loadUsersTable();
  } catch (err) {
    showToast('Terjadi kesalahan saat menghapus user', 'error');
  }
}

// ==================== UTILITIES & HELPERS ====================
function openModal(id) {
  const m = document.getElementById(id);
  if (m) m.classList.add('active');
}

function closeModal(id) {
  const m = document.getElementById(id);
  if (m) m.classList.remove('active');
}

function formatIDR(num) {
  if (isNaN(num) || num === null) return 'Rp 0';
  return 'Rp ' + Number(num).toLocaleString('id-ID', { minimumFractionDigits: 0, maximumFractionDigits: 2 });
}

function formatMoney(num, curr = 'IDR') {
  if (isNaN(num) || num === null) return (curr === 'IDR' ? 'Rp 0' : `${curr} 0`);
  const prefix = curr === 'IDR' ? 'Rp ' : `${curr} `;
  return prefix + Number(num).toLocaleString('id-ID', { minimumFractionDigits: 0, maximumFractionDigits: 2 });
}

function getBankName(bankId) {
  if (!masterData || !masterData.banks) return '-';
  const b = masterData.banks.find(x => x.id === bankId);
  return b ? `${b.bank_name} (${b.currency})` : '-';
}

function formatNumber(num) {
  if (isNaN(num) || num === null) return '0';
  return Number(num).toLocaleString('id-ID', { minimumFractionDigits: 0, maximumFractionDigits: 2 });
}

function showToast(msg, type = 'info') {
  const container = document.getElementById('toast-container');
  const toast = document.createElement('div');
  toast.className = `toast toast-${type}`;
  toast.innerHTML = `
    <span>${type === 'success' ? 'Berhasil:' : type === 'error' ? 'Gagal:' : 'Info:'}</span>
    <span>${escapeHTML(msg)}</span>
  `;
  container.appendChild(toast);
  setTimeout(() => {
    toast.style.opacity = '0';
    toast.style.transform = 'translateY(10px)';
    toast.style.transition = 'all 0.3s ease';
    setTimeout(() => toast.remove(), 300);
  }, 3500);
}

function exportTableToCSV(tableId, filename) {
  const table = document.getElementById(tableId);
  if (!table) return;
  let csv = [];
  const rows = table.querySelectorAll('tr');
  rows.forEach(r => {
    let cols = [];
    r.querySelectorAll('th, td').forEach(c => {
      let text = c.innerText.replace(/"/g, '""').replace(/\n/g, ' ').trim();
      cols.push(`"${text}"`);
    });
    csv.push(cols.join(','));
  });
  const csvBlob = new Blob([csv.join('\n')], { type: 'text/csv;charset=utf-8;' });
  const link = document.createElement('a');
  link.href = URL.createObjectURL(csvBlob);
  link.download = filename;
  link.click();
}

function escapeHTML(str) {
  if (!str) return '';
  return String(str)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#039;');
}

function escapeQuote(str) {
  if (!str) return '';
  return String(str).replace(/'/g, "\\'").replace(/"/g, '&quot;');
}


// ==================== 6. MODUL PINJAMAN, CICILAN & BUNGA (ATS & ELI) ====================
let currentLoansSubTab = 'ats';
let allLoansList = [];
let activeAtsLoan = null;
let activeEliLoan = null;

function switchLoansSubTab(subtab) {
  currentLoansSubTab = subtab;
  ['ats', 'eli', 'rekap', 'matrix'].forEach(s => {
    const btn = document.getElementById(`loans-subtab-${s}`);
    const view = document.getElementById(`loans-view-${s}`);
    if (s === subtab) {
      btn?.classList.remove('border-transparent', 'text-slate-500');
      btn?.classList.add('border-blue-600', 'text-blue-600');
      view?.classList.remove('hidden');
    } else {
      btn?.classList.add('border-transparent', 'text-slate-500');
      btn?.classList.remove('border-blue-600', 'text-blue-600');
      view?.classList.add('hidden');
    }
  });

  if (subtab === 'ats') {
    loadAtsLoans();
  } else if (subtab === 'eli') {
    loadEliLoans();
  } else if (subtab === 'rekap') {
    loadRekapPiutang();
  } else if (subtab === 'matrix') {
    loadMonthlyBankMatrix();
  }
}

async function loadLoansModule() {
  switchLoansSubTab(currentLoansSubTab || 'ats');
}

// ----- ATS (Fixed Schedule Model) -----
async function loadAtsLoans() {
  try {
    const res = await fetch(`${API_BASE}/loans?type=ats_fixed`, {
      headers: { 'Authorization': `Bearer ${authToken}`, 'Accept': 'application/json' }
    });
    if (!res.ok) return;
    const json = await res.json();
    const atsLoans = json.data || [];
    allLoansList = atsLoans;

    const select = document.getElementById('ats-loan-select');
    if (!select) return;
    select.innerHTML = '';

    atsLoans.forEach(l => {
      const opt = document.createElement('option');
      opt.value = l.id;
      opt.innerText = `${l.borrower_name} (${formatIDR(l.principal_amount)})`;
      select.appendChild(opt);
    });

    if (atsLoans.length > 0) {
      const targetId = activeAtsLoan ? activeAtsLoan.id : atsLoans[0].id;
      select.value = targetId;
      await fetchAtsLoanDetails(targetId);
    } else {
      document.getElementById('ats-table-body').innerHTML = '<tr><td colspan="15" class="text-center py-6 text-slate-400">Belum ada fasilitas pinjaman skema ATS.</td></tr>';
      document.getElementById('ats-loan-summary-badges').innerHTML = '';
    }
  } catch (err) {
    console.error('Failed to load ATS loans', err);
  }
}

function onAtsLoanChange() {
  const select = document.getElementById('ats-loan-select');
  if (select && select.value) {
    fetchAtsLoanDetails(select.value);
  }
}

async function fetchAtsLoanDetails(loanId) {
  try {
    const res = await fetch(`${API_BASE}/loans/${loanId}`, {
      headers: { 'Authorization': `Bearer ${authToken}`, 'Accept': 'application/json' }
    });
    if (!res.ok) return;
    const json = await res.json();
    activeAtsLoan = json.data;
    renderAtsTable(activeAtsLoan);
  } catch (err) {
    console.error('Failed to fetch ATS loan details', err);
  }
}

function renderAtsTable(loan) {
  const tbody = document.getElementById('ats-table-body');
  const badges = document.getElementById('ats-loan-summary-badges');
  if (!tbody) return;

  badges.innerHTML = `
    <span class="badge badge-blue">Plafon: ${formatIDR(loan.principal_amount)}</span>
    <span class="badge badge-amber font-bold">Outstanding: ${formatIDR(loan.current_outstanding)}</span>
    <span class="badge badge-purple">Bunga P: ${(loan.monthly_rate_p * 100).toFixed(1)}%/bln</span>
    <span class="badge badge-gray">Bunga NP: ${(loan.monthly_rate_np * 100).toFixed(1)}%/bln</span>
    <span class="badge badge-green">Penampung: ${escapeHTML(loan.target_account || '-')}</span>
  `;

  tbody.innerHTML = '';
  const installments = loan.installments || [];

  if (installments.length === 0) {
    tbody.innerHTML = '<tr><td colspan="15" class="text-center py-6 text-slate-400">Tidak ada jadwal cicilan.</td></tr>';
    return;
  }

  installments.forEach(ins => {
    const tr = document.createElement('tr');
    tr.className = ins.installment_no === 0 ? 'bg-slate-50 font-semibold' : 'hover:bg-blue-50/30';

    const bupotDisplay = ins.bupot_number ? `<span class="badge badge-green text-[10px]">${escapeHTML(ins.bupot_number)}</span><br><span class="text-[10px] text-slate-400">${ins.bupot_date || ''}</span>` : '-';
    const checkDisplay = ins.check_number ? `<span class="text-[11px] font-mono">${escapeHTML(ins.check_bank || '')} ${escapeHTML(ins.check_number)}</span><br><span class="text-[10px] text-slate-400">${ins.check_date || ''}</span>` : '-';

    tr.innerHTML = `
      <td class="font-bold text-center">${ins.installment_no === 0 ? '0 (Pencairan)' : ins.installment_no}</td>
      <td class="font-mono text-[11px] whitespace-nowrap">${ins.due_date || '-'}</td>
      <td class="text-right font-mono text-slate-800 whitespace-nowrap">${ins.principal_amount > 0 ? formatIDR(ins.principal_amount) : '-'}</td>
      <td class="text-right font-mono text-indigo-700 whitespace-nowrap">${ins.interest_p > 0 ? formatIDR(ins.interest_p) : '-'}</td>
      <td class="text-right font-mono text-red-600 whitespace-nowrap">${ins.pph23_amount !== 0 ? formatIDR(ins.pph23_amount) : '-'}</td>
      <td class="text-right font-mono text-slate-900 whitespace-nowrap">${ins.installment_p > 0 ? formatIDR(ins.installment_p) : '-'}</td>
      <td class="text-right font-mono text-slate-600 whitespace-nowrap">${ins.interest_np > 0 ? formatIDR(ins.interest_np) : '-'}</td>
      <td class="text-right font-mono font-bold bg-blue-50/50 text-blue-900 whitespace-nowrap">${ins.total_installment > 0 ? formatIDR(ins.total_installment) : '-'}</td>
      <td class="text-right font-mono font-bold bg-amber-50/50 text-amber-900 whitespace-nowrap">${formatIDR(ins.outstanding_balance)}</td>
      <td class="text-[11px] font-semibold text-slate-700 whitespace-nowrap">${escapeHTML(ins.to_account || loan.target_account || '-')}</td>
      <td class="font-mono text-[11px] text-slate-600 whitespace-nowrap">${ins.payment_date || '-'}</td>
      <td class="text-[11px]">${checkDisplay}</td>
      <td class="text-[11px]">${escapeHTML(ins.account_np || '-')}</td>
      <td class="text-[11px]">${bupotDisplay}</td>
      <td class="text-center whitespace-nowrap">
        ${ins.installment_no > 0 ? `<button onclick="openModalEditInstallment(${ins.id})" class="btn btn-secondary btn-xs" title="Edit Realisasi Pembayaran">Edit</button>` : '-'}
      </td>
    `;
    tbody.appendChild(tr);
  });
}

// ----- ELI (Accrual Interest Model) -----
async function loadEliLoans() {
  try {
    const res = await fetch(`${API_BASE}/loans?type=eli_accrual`, {
      headers: { 'Authorization': `Bearer ${authToken}`, 'Accept': 'application/json' }
    });
    if (!res.ok) return;
    const json = await res.json();
    const eliLoans = json.data || [];

    const select = document.getElementById('eli-loan-select');
    if (!select) return;
    select.innerHTML = '';

    eliLoans.forEach(l => {
      const opt = document.createElement('option');
      opt.value = l.id;
      opt.innerText = `${l.borrower_name} (${formatIDR(l.principal_amount)}) - ${l.status === 'lunas' ? 'Lunas' : 'Aktif'}`;
      select.appendChild(opt);
    });

    if (eliLoans.length > 0) {
      const targetId = activeEliLoan ? activeEliLoan.id : eliLoans[0].id;
      select.value = targetId;
      await fetchEliLoanDetails(targetId);
    } else {
      document.getElementById('eli-table-body').innerHTML = '<tr><td colspan="12" class="text-center py-6 text-slate-400">Belum ada fasilitas pinjaman skema ELI.</td></tr>';
      document.getElementById('eli-loan-summary-badges').innerHTML = '';
    }
  } catch (err) {
    console.error('Failed to load ELI loans', err);
  }
}

function onEliLoanChange() {
  const select = document.getElementById('eli-loan-select');
  if (select && select.value) {
    fetchEliLoanDetails(select.value);
  }
}

async function fetchEliLoanDetails(loanId) {
  try {
    const res = await fetch(`${API_BASE}/loans/${loanId}`, {
      headers: { 'Authorization': `Bearer ${authToken}`, 'Accept': 'application/json' }
    });
    if (!res.ok) return;
    const json = await res.json();
    activeEliLoan = json.data;
    renderEliTable(activeEliLoan);
  } catch (err) {
    console.error('Failed to fetch ELI loan details', err);
  }
}

function renderEliTable(loan) {
  const tbody = document.getElementById('eli-table-body');
  const badges = document.getElementById('eli-loan-summary-badges');
  if (!tbody) return;

  const isLunas = loan.status === 'lunas' || loan.current_outstanding <= 0;
  badges.innerHTML = `
    <span class="badge badge-blue">Plafon Awal: ${formatIDR(loan.principal_amount)}</span>
    <span class="badge ${isLunas ? 'badge-green font-bold' : 'badge-amber font-bold'}">
      ${isLunas ? 'Status: LUNAS (Rp 0)' : `Sisa Hutang Pokok: ${formatIDR(loan.current_outstanding)}`}
    </span>
    <span class="badge badge-purple">Suku Bunga: ${(loan.annual_rate * 100).toFixed(2)}% / thn</span>
    <span class="badge badge-red">PPh 23: ${(loan.pph23_rate * 100).toFixed(0)}%</span>
    <span class="badge badge-gray">Penampung: ${escapeHTML(loan.target_account || '-')}</span>
  `;

  tbody.innerHTML = '';
  const installments = loan.installments || [];

  if (installments.length === 0) {
    tbody.innerHTML = '<tr><td colspan="12" class="text-center py-6 text-slate-400">Belum ada catatan pembayaran.</td></tr>';
    return;
  }

  installments.forEach(ins => {
    const tr = document.createElement('tr');
    tr.className = ins.installment_no === 0 ? 'bg-slate-50 font-semibold' : 'hover:bg-blue-50/30';

    tr.innerHTML = `
      <td class="font-bold text-center">${ins.installment_no === 0 ? '0 (Pencairan)' : ins.installment_no}</td>
      <td class="font-mono text-xs">${ins.payment_date || ins.due_date || '-'}</td>
      <td class="text-center font-mono text-xs text-slate-600">${ins.days_elapsed > 0 ? `${ins.days_elapsed} hari` : '-'}</td>
      <td class="text-right font-mono font-bold text-slate-800">${ins.principal_amount > 0 ? formatIDR(ins.principal_amount) : '-'}</td>
      <td class="text-right font-mono text-indigo-700">${ins.interest_p > 0 ? formatIDR(ins.interest_p) : '-'}</td>
      <td class="text-right font-mono text-red-600">${ins.pph23_amount !== 0 ? formatIDR(ins.pph23_amount) : '-'}</td>
      <td class="text-right font-mono font-bold bg-indigo-50/50 text-indigo-900">${ins.net_interest > 0 ? formatIDR(ins.net_interest) : '-'}</td>
      <td class="text-right font-mono font-bold bg-blue-50/50 text-blue-900">${ins.total_installment > 0 ? formatIDR(ins.total_installment) : '-'}</td>
      <td class="text-right font-mono font-bold bg-amber-50/50 text-amber-900">${formatIDR(ins.outstanding_balance)}</td>
      <td class="text-xs font-semibold text-slate-700">${escapeHTML(ins.from_account || '-')}</td>
      <td class="text-xs font-semibold text-slate-700">${escapeHTML(ins.to_account || loan.target_account || '-')}</td>
      <td class="text-xs text-slate-500">${escapeHTML(ins.notes || '-')}</td>
    `;
    tbody.appendChild(tr);
  });
}

// ----- Modal ELI Payment Live Preview -----
function openModalEliPayment() {
  const modal = document.getElementById('modal-eli-payment');
  const loanSelect = document.getElementById('eli-pay-loan-id');
  if (!modal || !loanSelect) return;

  loanSelect.innerHTML = '';
  const eliList = allLoansList.filter(l => l.loan_type === 'eli_accrual');
  eliList.forEach(l => {
    const opt = document.createElement('option');
    opt.value = l.id;
    opt.innerText = `${l.borrower_name} (Sisa Pokok: ${formatIDR(l.current_outstanding)})`;
    loanSelect.appendChild(opt);
  });

  if (activeEliLoan) {
    loanSelect.value = activeEliLoan.id;
  }

  document.getElementById('eli-pay-date').value = new Date().toISOString().split('T')[0];
  document.getElementById('eli-pay-principal').value = '';
  document.getElementById('eli-pay-from-account').value = 'MANDIRI PT. ELI';
  document.getElementById('eli-pay-to-account').value = activeEliLoan?.target_account || 'MAYBANK WI';
  document.getElementById('eli-pay-notes').value = '';

  recalcEliLivePreview();
  openModal('modal-eli-payment');
}

function recalcEliLivePreview() {
  const loanId = document.getElementById('eli-pay-loan-id')?.value;
  const payDateStr = document.getElementById('eli-pay-date')?.value;
  const principalStr = document.getElementById('eli-pay-principal')?.value;

  const targetLoan = (activeEliLoan && activeEliLoan.id == loanId) ? activeEliLoan : allLoansList.find(l => l.id == loanId);
  if (!targetLoan) return;

  const prevOutstanding = targetLoan.current_outstanding || 0;
  const principalPaid = parseFloat(principalStr) || 0;

  // Find last payment date
  let lastDateStr = targetLoan.start_date;
  if (targetLoan.installments && targetLoan.installments.length > 0) {
    const lastIns = targetLoan.installments[targetLoan.installments.length - 1];
    if (lastIns.payment_date) lastDateStr = lastIns.payment_date;
  }

  let days = 0;
  if (payDateStr && lastDateStr) {
    const d1 = new Date(lastDateStr);
    const d2 = new Date(payDateStr);
    const diffTime = d2.getTime() - d1.getTime();
    days = Math.max(0, Math.round(diffTime / (1000 * 3600 * 24)));
  }

  const annualRate = targetLoan.annual_rate || 0.0610; // 6.1%
  const dayBasis = targetLoan.day_count_basis || 360;
  const pphRate = targetLoan.pph23_rate || 0.15;

  let bungaGross = 0;
  let pph23 = 0;
  let netBunga = 0;

  if (prevOutstanding > 0) {
    bungaGross = Math.round(prevOutstanding * annualRate * (days / dayBasis));
    pph23 = Math.round(bungaGross * pphRate);
    netBunga = Math.round(bungaGross - pph23);
  }

  const totalPay = principalPaid + netBunga;
  const newOutstanding = Math.max(0, prevOutstanding - principalPaid);

  document.getElementById('eli-prev-days').innerText = `${days} hari (sejak ${lastDateStr})`;
  document.getElementById('eli-prev-bunga').innerText = formatIDR(bungaGross);
  document.getElementById('eli-prev-pph').innerText = formatIDR(pph23);
  document.getElementById('eli-prev-setor').innerText = formatIDR(netBunga);
  document.getElementById('eli-prev-total').innerText = formatIDR(totalPay);
  document.getElementById('eli-prev-outstanding').innerText = formatIDR(newOutstanding);

  const settledNotice = document.getElementById('eli-prev-settled-info');
  if (newOutstanding <= 0) {
    settledNotice?.classList.remove('hidden');
  } else {
    settledNotice?.classList.add('hidden');
  }
}

async function submitEliPayment(e) {
  e.preventDefault();
  const loanId = document.getElementById('eli-pay-loan-id').value;
  const payload = {
    payment_date: document.getElementById('eli-pay-date').value,
    principal_amount: parseFloat(document.getElementById('eli-pay-principal').value) || 0,
    from_account: document.getElementById('eli-pay-from-account').value,
    to_account: document.getElementById('eli-pay-to-account').value,
    notes: document.getElementById('eli-pay-notes').value,
  };

  try {
    const res = await fetch(`${API_BASE}/loans/${loanId}/eli-payment`, {
      method: 'POST',
      headers: {
        'Authorization': `Bearer ${authToken}`,
        'Content-Type': 'application/json',
        'Accept': 'application/json'
      },
      body: JSON.stringify(payload)
    });

    const json = await res.json();
    if (!res.ok) {
      showToast(json.message || 'Gagal menyimpan pembayaran ELI.', 'error');
      return;
    }

    closeModal('modal-eli-payment');
    showToast('Pembayaran ELI & bunga otomatis berhasil disimpan!', 'success');
    await loadEliLoans();
  } catch (err) {
    console.error('Failed to submit ELI payment', err);
    showToast('Terjadi kesalahan jaringan.', 'error');
  }
}

// ----- Modal New Loan -----
function openModalNewLoan() {
  document.getElementById('form-new-loan')?.reset();
  document.getElementById('new-loan-start-date').value = new Date().toISOString().split('T')[0];
  toggleNewLoanFields();
  openModal('modal-new-loan');
}

function toggleNewLoanFields() {
  const type = document.getElementById('new-loan-type')?.value;
  const atsGroup = document.getElementById('new-loan-ats-group');
  const eliGroup = document.getElementById('new-loan-eli-group');
  const autoScheduleCheck = document.getElementById('new-loan-ats-auto-check');

  if (type === 'ats_fixed') {
    atsGroup?.classList.remove('hidden');
    eliGroup?.classList.add('hidden');
    autoScheduleCheck?.classList.remove('hidden');
  } else if (type === 'eli_accrual') {
    atsGroup?.classList.add('hidden');
    eliGroup?.classList.remove('hidden');
    autoScheduleCheck?.classList.add('hidden');
  } else {
    atsGroup?.classList.add('hidden');
    eliGroup?.classList.add('hidden');
    autoScheduleCheck?.classList.add('hidden');
  }
}

async function submitNewLoan(e) {
  e.preventDefault();
  const type = document.getElementById('new-loan-type').value;
  const principal = parseFloat(document.getElementById('new-loan-principal').value);

  const payload = {
    loan_type: type,
    code: document.getElementById('new-loan-code').value,
    borrower_name: document.getElementById('new-loan-borrower').value,
    lender_name: document.getElementById('new-loan-lender').value,
    principal_amount: principal,
    start_date: document.getElementById('new-loan-start-date').value,
    target_account: document.getElementById('new-loan-lender').value,
    notes: document.getElementById('new-loan-notes').value,
  };

  if (type === 'ats_fixed') {
    payload.monthly_rate_p = parseFloat(document.getElementById('new-loan-rate-p').value) || 0.005;
    payload.monthly_rate_np = parseFloat(document.getElementById('new-loan-rate-np').value) || 0.01;
    payload.tenor_months = parseInt(document.getElementById('new-loan-tenor').value) || 12;
    payload.auto_generate_schedule = document.getElementById('new-loan-auto-schedule').checked;
    payload.monthly_principal = Math.round(principal / payload.tenor_months);
  } else if (type === 'eli_accrual') {
    payload.annual_rate = parseFloat(document.getElementById('new-loan-annual-rate').value) || 0.061;
    payload.pph23_rate = parseFloat(document.getElementById('new-loan-pph23-rate').value) || 0.15;
  }

  try {
    const res = await fetch(`${API_BASE}/loans`, {
      method: 'POST',
      headers: {
        'Authorization': `Bearer ${authToken}`,
        'Content-Type': 'application/json',
        'Accept': 'application/json'
      },
      body: JSON.stringify(payload)
    });

    const json = await res.json();
    if (!res.ok) {
      showToast(json.message || 'Gagal membuat pinjaman.', 'error');
      return;
    }

    closeModal('modal-new-loan');
    showToast('Fasilitas pinjaman baru berhasil dibuat!', 'success');
    if (type === 'ats_fixed') {
      switchLoansSubTab('ats');
    } else {
      switchLoansSubTab('eli');
    }
  } catch (err) {
    console.error('Failed to submit new loan', err);
    showToast('Terjadi kesalahan jaringan.', 'error');
  }
}

// ----- Modal Edit Installment (ATS Realization) -----
function openModalEditInstallment(insId) {
  const ins = activeAtsLoan?.installments?.find(i => i.id == insId);
  if (!ins) return;

  document.getElementById('edit-installment-id').value = ins.id;
  document.getElementById('edit-ins-payment-date').value = ins.payment_date || ins.due_date || '';
  document.getElementById('edit-ins-to-account').value = ins.to_account || activeAtsLoan?.target_account || 'MYPD WI';
  document.getElementById('edit-ins-check-date').value = ins.check_date || '';
  document.getElementById('edit-ins-check-bank').value = ins.check_bank || '';
  document.getElementById('edit-ins-check-number').value = ins.check_number || '';
  document.getElementById('edit-ins-bupot-number').value = ins.bupot_number || '';
  document.getElementById('edit-ins-bupot-date').value = ins.bupot_date || '';
  document.getElementById('edit-ins-notes').value = ins.notes || '';

  openModal('modal-edit-installment');
}

async function submitEditInstallment(e) {
  e.preventDefault();
  const insId = document.getElementById('edit-installment-id').value;
  const payload = {
    payment_date: document.getElementById('edit-ins-payment-date').value || null,
    to_account: document.getElementById('edit-ins-to-account').value,
    check_date: document.getElementById('edit-ins-check-date').value || null,
    check_bank: document.getElementById('edit-ins-check-bank').value || null,
    check_number: document.getElementById('edit-ins-check-number').value || null,
    bupot_number: document.getElementById('edit-ins-bupot-number').value || null,
    bupot_date: document.getElementById('edit-ins-bupot-date').value || null,
    notes: document.getElementById('edit-ins-notes').value || null,
    status: 'paid',
  };

  try {
    const res = await fetch(`${API_BASE}/loan-installments/${insId}`, {
      method: 'PUT',
      headers: {
        'Authorization': `Bearer ${authToken}`,
        'Content-Type': 'application/json',
        'Accept': 'application/json'
      },
      body: JSON.stringify(payload)
    });

    const json = await res.json();
    if (!res.ok) {
      showToast(json.message || 'Gagal mengupdate realisasi cicilan.', 'error');
      return;
    }

    closeModal('modal-edit-installment');
    showToast('Realisasi pembayaran berhasil diperbarui!', 'success');
    if (activeAtsLoan) {
      fetchAtsLoanDetails(activeAtsLoan.id);
    }
  } catch (err) {
    console.error('Failed to update installment', err);
    showToast('Terjadi kesalahan jaringan.', 'error');
  }
}

// ----- Rekap Portofolio Piutang -----
async function loadRekapPiutang() {
  try {
    const res = await fetch(`${API_BASE}/rekap-piutang`, {
      headers: { 'Authorization': `Bearer ${authToken}`, 'Accept': 'application/json' }
    });
    if (!res.ok) return;
    const json = await res.json();
    const rows = json.data || [];
    const summary = json.summary || {};

    const tbody = document.getElementById('rekap-piutang-table-body');
    const summaryContainer = document.getElementById('rekap-piutang-summary');
    if (!tbody) return;

    if (summaryContainer) {
      summaryContainer.innerHTML = `
        <span class="text-xs text-slate-500">Total Plafon: <strong class="text-slate-900">${formatIDR(summary.total_nominal || 0)}</strong></span> &bull; 
        <span class="text-xs text-slate-500">Total Sisa Piutang: <strong class="text-amber-700 font-bold">${formatIDR(summary.total_outstanding || 0)}</strong></span>
      `;
    }

    tbody.innerHTML = '';
    if (rows.length === 0) {
      tbody.innerHTML = '<tr><td colspan="11" class="text-center py-6 text-slate-400">Belum ada portofolio piutang.</td></tr>';
      return;
    }

    rows.forEach((r, idx) => {
      const tr = document.createElement('tr');
      tr.className = 'hover:bg-blue-50/30';
      const isLunas = r.outstanding <= 0 || r.status === 'lunas';

      tr.innerHTML = `
        <td class="text-center text-slate-500">${idx + 1}</td>
        <td class="font-bold text-slate-900">${escapeHTML(r.borrower)}</td>
        <td class="text-right font-mono font-bold text-slate-800">${formatIDR(r.nominal)}</td>
        <td class="font-mono text-xs text-slate-600">${r.start_date || '-'}</td>
        <td class="text-right font-mono text-slate-700">${r.monthly_principal > 0 ? formatIDR(r.monthly_principal) : '-'}</td>
        <td class="text-right font-mono text-indigo-700">${r.rate_per_month > 0 ? `${(r.rate_per_month * 100).toFixed(2)}%` : '-'}</td>
        <td class="text-center text-xs text-slate-600">${r.tenor > 0 ? `${r.tenor} bln` : '-'}</td>
        <td class="font-mono text-xs text-slate-600">${r.due_date || '-'}</td>
        <td class="text-right font-mono font-bold bg-amber-50/50 ${isLunas ? 'text-emerald-700' : 'text-amber-900'}">${formatIDR(r.outstanding)}</td>
        <td class="text-xs font-semibold text-slate-700">${escapeHTML(r.target_account || '-')}</td>
        <td class="text-center">
          <span class="badge ${isLunas ? 'badge-green' : 'badge-blue'}">${isLunas ? 'Lunas' : 'Aktif'}</span>
        </td>
      `;
      tbody.appendChild(tr);
    });
  } catch (err) {
    console.error('Failed to load rekap piutang', err);
  }
}

// ----- Matriks Saldo Bank Bulanan (Jan - Des) -----
async function loadMonthlyBankMatrix() {
  const yearSelect = document.getElementById('matrix-year-select');
  const year = yearSelect ? yearSelect.value : 2026;

  try {
    const res = await fetch(`${API_BASE}/matrix/monthly-bank?year=${year}`, {
      headers: { 'Authorization': `Bearer ${authToken}`, 'Accept': 'application/json' }
    });
    if (!res.ok) return;
    const json = await res.json();
    const data = json.data || [];

    const tbody = document.getElementById('monthly-bank-matrix-tbody');
    if (!tbody) return;
    tbody.innerHTML = '';

    if (data.length === 0) {
      tbody.innerHTML = '<tr><td colspan="18" class="text-center py-6 text-slate-400">Belum ada akun bank tercatat.</td></tr>';
      return;
    }

    data.forEach((acc, idx) => {
      const tr = document.createElement('tr');
      tr.className = 'hover:bg-blue-50/30 text-[11px]';

      let monthlyCols = '';
      for (let m = 1; m <= 12; m++) {
        const val = acc.monthly[m] ? acc.monthly[m].closing_balance : acc.initial_balance;
        monthlyCols += `<td class="text-right font-mono ${val < 0 ? 'text-red-600' : 'text-slate-800'}">${acc.currency === 'IDR' ? formatIDR(val) : `${acc.currency} ${formatNumber(val)}`}</td>`;
      }

      tr.innerHTML = `
        <td class="text-center text-slate-500">${idx + 1}</td>
        <td class="font-bold text-slate-900">${escapeHTML(acc.bank_name)}</td>
        <td class="text-slate-700">${escapeHTML(acc.account_name)}</td>
        <td class="font-mono text-slate-600">${escapeHTML(acc.account_number)}</td>
        <td class="font-bold text-blue-700">${acc.currency}</td>
        <td class="text-right font-mono font-semibold text-slate-600">${acc.currency === 'IDR' ? formatIDR(acc.initial_balance) : `${acc.currency} ${formatNumber(acc.initial_balance)}`}</td>
        ${monthlyCols}
      `;
      tbody.appendChild(tr);
    });
  } catch (err) {
    console.error('Failed to load monthly bank matrix', err);
  }
}

// ==================== 7. STRUKTUR SAHAM & KEPEMILIKAN MODAL ====================
let cachedShareholdersList = [];

async function loadShareholders() {
  const container = document.getElementById('shareholders-container');
  if (!container) return;

  try {
    const res = await fetch(`${API_BASE}/shareholders`, {
      headers: { 'Authorization': `Bearer ${authToken}`, 'Accept': 'application/json' }
    });
    if (!res.ok) return;
    const json = await res.json();
    cachedShareholdersList = json.data || [];
    const grouped = json.grouped || {};

    // Update datalist for companies
    const datalist = document.getElementById('sh-company-list');
    if (datalist) {
      const distinctComps = Array.from(new Set(cachedShareholdersList.map(s => s.company_name).filter(Boolean)));
      datalist.innerHTML = distinctComps.map(c => `<option value="${escapeHTML(c)}">`).join('');
    }

    container.innerHTML = '';

    const companyNames = Object.keys(grouped);
    if (companyNames.length === 0) {
      container.innerHTML = `
        <div class="p-8 text-center text-slate-400 bg-white rounded-xl border border-slate-200 space-y-3">
          <p>Belum ada struktur pemegang saham tersimpan.</p>
          <button onclick="openModalCreateShareholder()" class="btn btn-primary btn-sm mx-auto">
            + Tambah Pemegang Saham Pertama
          </button>
        </div>
      `;
      return;
    }

    companyNames.forEach(compName => {
      const shareholders = grouped[compName] || [];
      const card = document.createElement('div');
      card.className = 'bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden';

      let rowsHTML = '';
      shareholders.forEach(sh => {
        const pctDisplay = (Number(sh.ownership_percentage) <= 1 ? (sh.ownership_percentage * 100) : sh.ownership_percentage).toFixed(1);
        rowsHTML += `
          <tr class="hover:bg-blue-50/20 text-xs">
            <td class="font-bold text-slate-900">${escapeHTML(sh.shareholder_name)}</td>
            <td class="text-slate-600">${escapeHTML(sh.position || '-')}</td>
            <td class="text-center font-bold text-blue-700">${pctDisplay}%</td>
            <td class="text-right font-mono text-slate-700">${sh.authorized_capital > 0 ? formatIDR(sh.authorized_capital) : '-'}</td>
            <td class="text-right font-mono font-semibold text-slate-900">${sh.paid_up_capital > 0 ? formatIDR(sh.paid_up_capital) : '-'}</td>
            <td class="text-center font-mono text-slate-600">${sh.shares_count > 0 ? formatNumber(sh.shares_count) : '-'}</td>
            <td class="text-right font-mono text-amber-700">${sh.receivable_amount > 0 ? formatIDR(sh.receivable_amount) : '-'}</td>
            <td class="text-right font-mono text-indigo-700">${sh.pending_deed_capital > 0 ? formatIDR(sh.pending_deed_capital) : '-'}</td>
            <td class="text-right font-mono font-bold bg-blue-50/50 text-blue-900">${sh.total_investment > 0 ? formatIDR(sh.total_investment) : '-'}</td>
            <td class="text-center whitespace-nowrap">
              <button onclick="openModalEditShareholder(${sh.id})" class="btn btn-secondary btn-sm py-1 px-2.5 mr-1 text-[11px] font-semibold text-blue-600 hover:text-blue-800" title="Edit Data Saham">
                Edit
              </button>
              <button onclick="deleteShareholder(${sh.id}, '${escapeQuote(sh.shareholder_name)}')" class="btn btn-danger btn-sm py-1 px-2 text-[11px] font-semibold" title="Hapus Data">
                Hapus
              </button>
            </td>
          </tr>
        `;
      });

      card.innerHTML = `
        <div class="px-5 py-3.5 bg-slate-50 border-b border-slate-200 flex items-center justify-between flex-wrap gap-2">
          <div class="flex items-center space-x-2">
            <span class="text-sm font-bold text-slate-900">${escapeHTML(compName)}</span>
            <span class="badge badge-gray text-[10px]">${shareholders.length} Pemegang Saham</span>
          </div>
          <button onclick="openModalCreateShareholder('${escapeQuote(compName)}')" class="btn btn-secondary btn-sm text-[11px] py-1 px-2.5 font-semibold text-slate-700">
            + Tambah untuk PT ini
          </button>
        </div>
        <div class="statement-table-wrapper">
          <table class="statement-table">
            <thead>
              <tr class="bg-slate-100 text-[11px]">
                <th>Nama Pemegang Saham</th>
                <th>Jabatan</th>
                <th class="text-center">Persentase (%)</th>
                <th class="text-right">Modal Dasar</th>
                <th class="text-right">Modal Ditempatkan / Disetor</th>
                <th class="text-center">Lembar Saham</th>
                <th class="text-right">Piutang Pemegang Saham</th>
                <th class="text-right">Modal Belum Diaktekan</th>
                <th class="text-right bg-blue-50 font-bold">Total Nilai Kepemilikan</th>
                <th class="text-center">Aksi</th>
              </tr>
            </thead>
            <tbody>
              ${rowsHTML}
            </tbody>
          </table>
        </div>
      `;
      container.appendChild(card);
    });
  } catch (err) {
    console.error('Failed to load shareholders', err);
  }
}

function openModalCreateShareholder(defaultCompany = '') {
  document.getElementById('form-shareholder').reset();
  document.getElementById('sh-id').value = '';
  document.getElementById('modal-shareholder-title').innerText = 'Tambah Data Pemegang Saham';
  document.getElementById('btn-sh-submit').innerText = 'Simpan Pemegang Saham';
  if (defaultCompany) {
    document.getElementById('sh-company-name').value = defaultCompany;
  }
  openModal('modal-shareholder');
}

function openModalEditShareholder(id) {
  const sh = cachedShareholdersList.find(s => s.id === id);
  if (!sh) return;

  document.getElementById('sh-id').value = sh.id;
  document.getElementById('modal-shareholder-title').innerText = `Edit Pemegang Saham: ${sh.shareholder_name}`;
  document.getElementById('btn-sh-submit').innerText = 'Simpan Perubahan';

  document.getElementById('sh-company-name').value = sh.company_name || '';
  document.getElementById('sh-shareholder-name').value = sh.shareholder_name || '';
  document.getElementById('sh-position').value = sh.position || '';
  
  const pct = Number(sh.ownership_percentage) <= 1 ? (sh.ownership_percentage * 100) : sh.ownership_percentage;
  document.getElementById('sh-ownership-pct').value = pct || '';
  document.getElementById('sh-authorized-capital').value = sh.authorized_capital || '';
  document.getElementById('sh-paid-up-capital').value = sh.paid_up_capital || '';
  document.getElementById('sh-shares-count').value = sh.shares_count || '';
  document.getElementById('sh-receivable-amount').value = sh.receivable_amount || '';
  document.getElementById('sh-pending-deed-capital').value = sh.pending_deed_capital || '';
  document.getElementById('sh-total-investment').value = sh.total_investment || '';
  document.getElementById('sh-notes').value = sh.notes || '';

  openModal('modal-shareholder');
}

async function submitShareholder(e) {
  e.preventDefault();
  const id = document.getElementById('sh-id').value;
  const isEdit = Boolean(id);

  const rawPct = parseFloat(document.getElementById('sh-ownership-pct').value) || 0;
  // If user entered 90 (meaning 90%), store as 0.90 if >= 1
  const pct = rawPct > 1 ? (rawPct / 100) : rawPct;

  const paidUp = parseFloat(document.getElementById('sh-paid-up-capital').value) || 0;
  const receivable = parseFloat(document.getElementById('sh-receivable-amount').value) || 0;
  const pendingDeed = parseFloat(document.getElementById('sh-pending-deed-capital').value) || 0;
  let totalInv = parseFloat(document.getElementById('sh-total-investment').value);
  if (isNaN(totalInv) || totalInv === 0) {
    totalInv = paidUp + receivable + pendingDeed;
  }

  const payload = {
    company_name: document.getElementById('sh-company-name').value.trim(),
    shareholder_name: document.getElementById('sh-shareholder-name').value.trim(),
    position: document.getElementById('sh-position').value.trim() || null,
    ownership_percentage: pct,
    authorized_capital: parseFloat(document.getElementById('sh-authorized-capital').value) || 0,
    paid_up_capital: paidUp,
    shares_count: parseFloat(document.getElementById('sh-shares-count').value) || 0,
    receivable_amount: receivable,
    pending_deed_capital: pendingDeed,
    total_investment: totalInv,
    notes: document.getElementById('sh-notes').value.trim() || null,
  };

  const url = isEdit ? `${API_BASE}/shareholders/${id}` : `${API_BASE}/shareholders`;
  const method = isEdit ? 'PUT' : 'POST';

  try {
    const res = await fetch(url, {
      method: method,
      headers: { 'Content-Type': 'application/json', 'Authorization': `Bearer ${authToken}`, 'Accept': 'application/json' },
      body: JSON.stringify(payload)
    });
    const data = await res.json();
    if (!res.ok) {
      showToast(data.detail || data.message || 'Gagal menyimpan data pemegang saham', 'error');
      return;
    }
    showToast(isEdit ? 'Data pemegang saham berhasil diperbarui!' : 'Data pemegang saham berhasil ditambahkan!', 'success');
    closeModal('modal-shareholder');
    loadShareholders();
  } catch (err) {
    showToast('Terjadi kesalahan saat menyimpan data', 'error');
  }
}

async function deleteShareholder(id, name) {
  if (!confirm(`Apakah Anda yakin ingin menghapus data pemegang saham "${name}"?`)) return;

  try {
    const res = await fetch(`${API_BASE}/shareholders/${id}`, {
      method: 'DELETE',
      headers: { 'Authorization': `Bearer ${authToken}`, 'Accept': 'application/json' }
    });
    const data = await res.json();
    if (!res.ok) {
      showToast(data.detail || data.message || 'Gagal menghapus data', 'error');
      return;
    }
    showToast('Data pemegang saham berhasil dihapus!', 'success');
    loadShareholders();
  } catch (err) {
    showToast('Terjadi kesalahan saat menghapus data', 'error');
  }
}


// ==================== 8. HARTA PRIBADI: PROPERTI, KENDARAAN & MODAL CV ====================

// ----- 8A. HARTA PROPERTI (TANAH & BANGUNAN) -----
let cachedPropertiesList = [];

async function loadPersonalProperties() {
  const ownerFilter = document.getElementById('prop-owner-filter')?.value || '';
  const url = `${API_BASE}/personal/properties${ownerFilter ? `?owner=${encodeURIComponent(ownerFilter)}` : ''}`;

  try {
    const res = await fetch(url, {
      headers: { 'Authorization': `Bearer ${authToken}`, 'Accept': 'application/json' }
    });
    if (!res.ok) return;
    const json = await res.json();
    const items = json.data || [];
    const summary = json.summary || {};
    cachedPropertiesList = items;

    document.getElementById('prop-sum-njop').innerText = formatIDR(summary.total_njop || 0);
    document.getElementById('prop-sum-count').innerText = `${summary.count || 0} Unit`;
    document.getElementById('prop-sum-land').innerText = `${formatNumber(summary.total_land_area || 0)} m²`;
    document.getElementById('prop-sum-building').innerText = `${formatNumber(summary.total_building_area || 0)} m²`;

    const tbody = document.getElementById('personal-properties-tbody');
    if (!tbody) return;
    tbody.innerHTML = '';

    if (items.length === 0) {
      tbody.innerHTML = '<tr><td colspan="10" class="text-center py-6 text-slate-400">Belum ada data harta properti.</td></tr>';
      return;
    }

    items.forEach((p, idx) => {
      const tr = document.createElement('tr');
      tr.className = 'hover:bg-blue-50/20';

      tr.innerHTML = `
        <td class="text-center text-slate-500">${idx + 1}</td>
        <td class="font-bold text-slate-900">${escapeHTML(p.property_name)}</td>
        <td class="font-mono text-slate-600 text-xs">${escapeHTML(p.nop || '-')}</td>
        <td class="text-right font-mono font-bold text-blue-700">${formatIDR(p.njopkp)}</td>
        <td class="text-right font-mono text-slate-700">${p.land_area > 0 ? `${formatNumber(p.land_area)} m²` : '-'}</td>
        <td class="text-right font-mono text-slate-700">${p.building_area > 0 ? `${formatNumber(p.building_area)} m²` : '-'}</td>
        <td class="font-semibold text-slate-800">${escapeHTML(p.owner_name)}</td>
        <td class="text-center text-slate-500">${p.acquisition_year || '-'}</td>
        <td class="text-right font-mono text-slate-600">${p.acquisition_cost > 0 ? formatIDR(p.acquisition_cost) : '-'}</td>
        <td class="text-center whitespace-nowrap">
          <button onclick="openModalEditProperty(${p.id})" class="btn btn-secondary btn-sm text-[11px] py-1 px-2.5 mr-1 font-semibold" title="Edit Harta Properti">Edit</button>
          <button onclick="deleteProperty(${p.id})" class="btn btn-danger btn-sm text-[11px] py-1 px-2 font-semibold" title="Hapus Properti">Hapus</button>
        </td>
      `;
      tbody.appendChild(tr);
    });
  } catch (err) {
    console.error('Failed to load personal properties', err);
  }
}

function openModalAddProperty() {
  document.getElementById('form-add-property')?.reset();
  document.getElementById('prop-edit-id').value = '';
  const titleEl = document.getElementById('modal-property-title');
  if (titleEl) titleEl.innerText = 'Tambah Harta Properti (Tanah & Bangunan)';
  const btnEl = document.getElementById('btn-save-property');
  if (btnEl) btnEl.innerText = 'Simpan Properti';
  document.getElementById('prop-owner').value = activeProfileId === '2' ? 'Endang Hartanti' : 'Wiwien Indarto';
  openModal('modal-add-property');
}

function openModalEditProperty(id) {
  const p = cachedPropertiesList.find(x => x.id === id);
  if (!p) return;

  document.getElementById('form-add-property')?.reset();
  document.getElementById('prop-edit-id').value = p.id;
  const titleEl = document.getElementById('modal-property-title');
  if (titleEl) titleEl.innerText = 'Edit Harta Properti (Tanah & Bangunan)';
  const btnEl = document.getElementById('btn-save-property');
  if (btnEl) btnEl.innerText = 'Perbarui Properti';

  document.getElementById('prop-name').value = p.property_name || '';
  document.getElementById('prop-nop').value = p.nop || '';
  document.getElementById('prop-njopkp').value = p.njopkp !== undefined ? p.njopkp : '';
  document.getElementById('prop-land-area').value = p.land_area !== null && p.land_area !== undefined ? p.land_area : '';
  document.getElementById('prop-building-area').value = p.building_area !== null && p.building_area !== undefined ? p.building_area : '';
  document.getElementById('prop-owner').value = p.owner_name || '';
  document.getElementById('prop-acquisition-year').value = p.acquisition_year || '';
  document.getElementById('prop-acquisition-cost').value = p.acquisition_cost || '';
  document.getElementById('prop-notes').value = p.notes || '';

  openModal('modal-add-property');
}

async function submitProperty(e) {
  e.preventDefault();
  const editId = document.getElementById('prop-edit-id').value;
  const isEdit = editId && editId.trim() !== '';

  const payload = {
    property_name: document.getElementById('prop-name').value.trim(),
    nop: document.getElementById('prop-nop').value.trim() || null,
    njopkp: parseFloat(document.getElementById('prop-njopkp').value) || 0,
    land_area: parseFloat(document.getElementById('prop-land-area').value) || 0,
    building_area: parseFloat(document.getElementById('prop-building-area').value) || 0,
    owner_name: document.getElementById('prop-owner').value.trim(),
    acquisition_year: parseInt(document.getElementById('prop-acquisition-year').value) || null,
    acquisition_cost: parseFloat(document.getElementById('prop-acquisition-cost').value) || 0,
    notes: document.getElementById('prop-notes').value.trim() || null,
    profile_id: activeProfileId || null,
  };

  const url = isEdit ? `${API_BASE}/personal/properties/${editId}` : `${API_BASE}/personal/properties`;
  const method = isEdit ? 'PUT' : 'POST';

  try {
    const res = await fetch(url, {
      method: method,
      headers: {
        'Authorization': `Bearer ${authToken}`,
        'Content-Type': 'application/json',
        'Accept': 'application/json'
      },
      body: JSON.stringify(payload)
    });

    const json = await res.json();
    if (!res.ok) {
      showToast(json.message || 'Gagal menyimpan harta properti.', 'error');
      return;
    }

    closeModal('modal-add-property');
    showToast(isEdit ? 'Harta properti berhasil diperbarui!' : 'Harta properti berhasil ditambahkan!', 'success');
    loadPersonalProperties();
  } catch (err) {
    console.error('Failed to submit property', err);
    showToast('Terjadi kesalahan jaringan.', 'error');
  }
}

async function deleteProperty(id) {
  if (!confirm('Yakin ingin menghapus data properti ini?')) return;
  try {
    const res = await fetch(`${API_BASE}/personal/properties/${id}`, {
      method: 'DELETE',
      headers: { 'Authorization': `Bearer ${authToken}`, 'Accept': 'application/json' }
    });
    if (res.ok) {
      showToast('Properti berhasil dihapus.', 'success');
      loadPersonalProperties();
    }
  } catch (err) {
    console.error('Failed to delete property', err);
  }
}

// ----- 8B. KENDARAAN PRIBADI -----
let cachedVehiclesList = [];

async function loadPersonalVehicles() {
  const userFilter = document.getElementById('veh-user-filter')?.value || '';
  const url = `${API_BASE}/personal/vehicles${userFilter ? `?user=${encodeURIComponent(userFilter)}` : ''}`;

  try {
    const res = await fetch(url, {
      headers: { 'Authorization': `Bearer ${authToken}`, 'Accept': 'application/json' }
    });
    if (!res.ok) return;
    const json = await res.json();
    const items = json.data || [];
    const summary = json.summary || {};
    cachedVehiclesList = items;

    const countEl = document.getElementById('veh-sum-count');
    if (countEl) countEl.innerText = `${items.length} Unit`;
    const pkbEl = document.getElementById('veh-sum-pkb');
    if (pkbEl) pkbEl.innerText = summary.total_pkb > 0 ? formatIDR(summary.total_pkb) : 'Rp 0';

    const tbody = document.getElementById('personal-vehicles-tbody');
    if (!tbody) return;
    tbody.innerHTML = '';

    if (items.length === 0) {
      tbody.innerHTML = '<tr><td colspan="11" class="text-center py-6 text-slate-400">Belum ada data kendaraan pribadi.</td></tr>';
      return;
    }

    items.forEach((v, idx) => {
      const tr = document.createElement('tr');
      tr.className = 'hover:bg-blue-50/20';

      tr.innerHTML = `
        <td class="text-center text-slate-500">${idx + 1}</td>
        <td class="font-semibold text-slate-800 text-xs">${escapeHTML(v.valid_until_text || v.valid_until || '-')}</td>
        <td class="font-bold text-slate-900">${escapeHTML(v.user_name)}</td>
        <td class="font-mono text-slate-600 text-xs">${escapeHTML(v.nik || '-')}</td>
        <td class="text-slate-700">${escapeHTML(v.owner_name)}</td>
        <td class="font-mono font-bold text-blue-800 text-xs">${escapeHTML(v.plate_number)}</td>
        <td class="font-mono text-slate-600 text-xs">${escapeHTML(v.engine_number || '-')}</td>
        <td class="text-center text-slate-500">${v.acquisition_year || '-'}</td>
        <td class="text-right font-mono text-slate-600">${v.acquisition_cost > 0 ? formatIDR(v.acquisition_cost) : '-'}</td>
        <td class="text-right font-mono text-slate-600">${v.pkb_amount > 0 ? formatIDR(v.pkb_amount) : 'Rp -'}</td>
        <td class="text-center whitespace-nowrap">
          <button onclick="openModalEditVehicle(${v.id})" class="btn btn-secondary btn-sm text-[11px] py-1 px-2.5 mr-1 font-semibold" title="Edit Kendaraan">Edit</button>
          <button onclick="deleteVehicle(${v.id})" class="btn btn-danger btn-sm text-[11px] py-1 px-2 font-semibold" title="Hapus Kendaraan">Hapus</button>
        </td>
      `;
      tbody.appendChild(tr);
    });
  } catch (err) {
    console.error('Failed to load personal vehicles', err);
  }
}

function openModalAddVehicle() {
  document.getElementById('form-add-vehicle')?.reset();
  document.getElementById('veh-edit-id').value = '';
  const titleEl = document.getElementById('modal-vehicle-title');
  if (titleEl) titleEl.innerText = 'Tambah Kendaraan Pribadi';
  const btnEl = document.getElementById('btn-save-vehicle');
  if (btnEl) btnEl.innerText = 'Simpan Kendaraan';
  document.getElementById('veh-user').value = activeProfileId === '2' ? 'Endang Hartanti' : 'Wiwien Indarto';
  openModal('modal-add-vehicle');
}

function openModalEditVehicle(id) {
  const v = cachedVehiclesList.find(x => x.id === id);
  if (!v) return;

  document.getElementById('form-add-vehicle')?.reset();
  document.getElementById('veh-edit-id').value = v.id;
  const titleEl = document.getElementById('modal-vehicle-title');
  if (titleEl) titleEl.innerText = 'Edit Kendaraan Pribadi';
  const btnEl = document.getElementById('btn-save-vehicle');
  if (btnEl) btnEl.innerText = 'Perbarui Kendaraan';

  document.getElementById('veh-plate').value = v.plate_number || '';
  document.getElementById('veh-valid-until').value = v.valid_until ? v.valid_until.substring(0, 10) : '';
  document.getElementById('veh-user').value = v.user_name || '';
  document.getElementById('veh-nik').value = v.nik || '';
  document.getElementById('veh-owner').value = v.owner_name || '';
  document.getElementById('veh-engine').value = v.engine_number || '';
  document.getElementById('veh-acquisition-year').value = v.acquisition_year || '';
  document.getElementById('veh-pkb').value = v.pkb_amount !== undefined ? v.pkb_amount : '';

  openModal('modal-add-vehicle');
}

async function submitVehicle(e) {
  e.preventDefault();
  const editId = document.getElementById('veh-edit-id').value;
  const isEdit = editId && editId.trim() !== '';

  const validUntilVal = document.getElementById('veh-valid-until').value;

  const payload = {
    plate_number: document.getElementById('veh-plate').value.trim(),
    valid_until: validUntilVal || null,
    valid_until_text: validUntilVal || null,
    user_name: document.getElementById('veh-user').value.trim(),
    nik: document.getElementById('veh-nik').value.trim() || null,
    owner_name: document.getElementById('veh-owner').value.trim(),
    engine_number: document.getElementById('veh-engine').value.trim() || null,
    acquisition_year: parseInt(document.getElementById('veh-acquisition-year').value) || null,
    pkb_amount: parseFloat(document.getElementById('veh-pkb').value) || 0,
    profile_id: activeProfileId || null,
  };

  const url = isEdit ? `${API_BASE}/personal/vehicles/${editId}` : `${API_BASE}/personal/vehicles`;
  const method = isEdit ? 'PUT' : 'POST';

  try {
    const res = await fetch(url, {
      method: method,
      headers: {
        'Authorization': `Bearer ${authToken}`,
        'Content-Type': 'application/json',
        'Accept': 'application/json'
      },
      body: JSON.stringify(payload)
    });

    const json = await res.json();
    if (!res.ok) {
      showToast(json.message || 'Gagal menyimpan kendaraan.', 'error');
      return;
    }

    closeModal('modal-add-vehicle');
    showToast(isEdit ? 'Kendaraan pribadi berhasil diperbarui!' : 'Kendaraan pribadi berhasil ditambahkan!', 'success');
    loadPersonalVehicles();
  } catch (err) {
    console.error('Failed to submit vehicle', err);
    showToast('Terjadi kesalahan jaringan.', 'error');
  }
}

async function deleteVehicle(id) {
  if (!confirm('Yakin ingin menghapus data kendaraan ini?')) return;
  try {
    const res = await fetch(`${API_BASE}/personal/vehicles/${id}`, {
      method: 'DELETE',
      headers: { 'Authorization': `Bearer ${authToken}`, 'Accept': 'application/json' }
    });
    if (res.ok) {
      showToast('Kendaraan berhasil dihapus.', 'success');
      loadPersonalVehicles();
    }
  } catch (err) {
    console.error('Failed to delete vehicle', err);
  }
}

// ----- 8C. MODAL & PRIVE DI CV -----
async function loadPersonalCvCapitals() {
  const yearSelect = document.getElementById('cv-capital-year-select');
  const year = yearSelect ? yearSelect.value : 2025;

  try {
    const res = await fetch(`${API_BASE}/personal/cv-capitals?year=${year}`, {
      headers: { 'Authorization': `Bearer ${authToken}`, 'Accept': 'application/json' }
    });
    if (!res.ok) return;
    const json = await res.json();
    const items = json.data || [];
    const summary = json.summary || {};

    document.getElementById('cv-sum-opening').innerText = formatIDR(summary.total_opening || 0);
    document.getElementById('cv-sum-income').innerText = formatIDR(summary.total_income || 0);
    document.getElementById('cv-sum-return').innerText = formatIDR(summary.total_return || 0);
    document.getElementById('cv-sum-prive').innerText = formatIDR(summary.total_prive || 0);
    document.getElementById('cv-sum-closing').innerText = formatIDR(summary.total_closing || 0);

    const tbody = document.getElementById('personal-cv-capitals-tbody');
    if (!tbody) return;
    tbody.innerHTML = '';

    if (items.length === 0) {
      tbody.innerHTML = '<tr><td colspan="10" class="text-center py-6 text-slate-400">Belum ada catatan modal CV untuk tahun ini.</td></tr>';
      return;
    }

    items.forEach((c, idx) => {
      const tr = document.createElement('tr');
      tr.className = 'hover:bg-blue-50/20';

      tr.innerHTML = `
        <td class="text-center text-slate-500">${idx + 1}</td>
        <td class="font-bold text-slate-900">${escapeHTML(c.cv_name)}</td>
        <td class="font-semibold text-slate-800">${escapeHTML(c.owner_name)}</td>
        <td class="text-center font-bold text-blue-700">${(c.ownership_percentage * 100).toFixed(0)}%</td>
        <td class="text-right font-mono text-slate-700">${formatIDR(c.opening_capital)}</td>
        <td class="text-right font-mono text-slate-700">${c.capital_addition > 0 ? formatIDR(c.capital_addition) : '-'}</td>
        <td class="text-right font-mono text-blue-700 font-semibold">${c.income_share > 0 ? formatIDR(c.income_share) : '-'}</td>
        <td class="text-right font-mono text-amber-700">${c.capital_return > 0 ? formatIDR(c.capital_return) : '-'}</td>
        <td class="text-right font-mono font-bold text-red-700 bg-red-50/50">${c.prive > 0 ? formatIDR(c.prive) : '-'}</td>
        <td class="text-right font-mono font-bold text-emerald-800 bg-emerald-50/50">${formatIDR(c.closing_capital)}</td>
      `;
      tbody.appendChild(tr);
    });
  } catch (err) {
    console.error('Failed to load personal CV capitals', err);
  }
}

function openModalAddCvCapital() {
  document.getElementById('form-add-cv-capital')?.reset();
  document.getElementById('cv-owner').value = activeProfileId === '2' ? 'ENDANG HARTANTI' : 'WIWIEN INDARTO';
  openModal('modal-add-cv-capital');
}

async function submitCvCapital(e) {
  e.preventDefault();
  const payload = {
    year: parseInt(document.getElementById('cv-year').value) || 2025,
    cv_name: document.getElementById('cv-name').value,
    owner_name: document.getElementById('cv-owner').value,
    ownership_percentage: parseFloat(document.getElementById('cv-percentage').value) || 0,
    opening_capital: parseFloat(document.getElementById('cv-opening').value) || 0,
    capital_addition: parseFloat(document.getElementById('cv-addition').value) || 0,
    income_share: parseFloat(document.getElementById('cv-income').value) || 0,
    capital_return: parseFloat(document.getElementById('cv-return').value) || 0,
    prive: parseFloat(document.getElementById('cv-prive').value) || 0,
    closing_capital: parseFloat(document.getElementById('cv-closing').value) || 0,
  };

  try {
    const res = await fetch(`${API_BASE}/personal/cv-capitals`, {
      method: 'POST',
      headers: {
        'Authorization': `Bearer ${authToken}`,
        'Content-Type': 'application/json',
        'Accept': 'application/json'
      },
      body: JSON.stringify(payload)
    });

    const json = await res.json();
    if (!res.ok) {
      showToast(json.message || 'Gagal menyimpan catatan modal CV.', 'error');
      return;
    }

    closeModal('modal-add-cv-capital');
    showToast('Catatan modal & prive CV berhasil disimpan!', 'success');
    loadPersonalCvCapitals();
  } catch (err) {
    console.error('Failed to submit CV capital', err);
    showToast('Terjadi kesalahan jaringan.', 'error');
  }
}
