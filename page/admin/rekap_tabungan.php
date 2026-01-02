<style>
/* STYLE CSS */
@keyframes slideDown { from { max-height: 0; opacity: 0; transform: translateY(-10px); } to { max-height: 100px; opacity: 1; transform: translateY(0); } }
@keyframes slideUp { from { max-height: 100px; opacity: 1; transform: translateY(0); } to { max-height: 0; opacity: 0; transform: translateY(-10px); } }
.alert-enter { animation: slideDown 0.3s ease-out forwards; }
.alert-exit { animation: slideUp 0.3s ease-out forwards; }
.select2-container { width: 100% !important; }
.modal-scroll::-webkit-scrollbar { width: 8px; height: 8px; }
.modal-scroll::-webkit-scrollbar-track { background: #f1f5f9; }
.modal-scroll::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
</style>

<div id="alertContainer" class="fixed top-4 right-4 z-50 w-full max-w-md"></div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
  <div class="bg-white rounded-lg shadow-sm p-6">
    <div class="flex items-center justify-between">
      <div><p class="text-slate-600 text-sm mb-2">Total Karyawan</p><p id="totalCount" class="text-3xl font-bold text-slate-800">0</p></div>
      <div class="w-12 h-12 bg-purple-600 rounded-lg flex items-center justify-center"><svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg></div>
    </div>
  </div>
  <div class="bg-white rounded-lg shadow-sm p-6">
    <div class="flex items-center justify-between">
      <div><p class="text-slate-600 text-sm mb-2">Total Saldo (Hutang)</p><p id="totalSaldo" class="text-2xl font-bold text-emerald-600">Rp 0</p></div>
      <div class="w-12 h-12 bg-green-500 rounded-lg flex items-center justify-center"><svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg></div>
    </div>
  </div>
  <div class="bg-white rounded-lg shadow-sm p-6">
    <div class="flex items-center justify-between">
      <div><p class="text-slate-600 text-sm mb-2">Rata-rata Saldo</p><p id="avgSaldo" class="text-2xl font-bold text-slate-800">Rp 0</p></div>
      <div class="w-12 h-12 bg-sky-500 rounded-lg flex items-center justify-center"><svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" /></svg></div>
    </div>
  </div>
  <div class="bg-white rounded-lg shadow-sm p-6">
    <div class="flex items-center justify-between">
      <div><p class="text-slate-600 text-sm mb-2">Total Diambil</p><p id="totalDiambil" class="text-2xl font-bold text-red-600">Rp 0</p></div>
      <div class="w-12 h-12 bg-orange-500 rounded-lg flex items-center justify-center"><svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg></div>
    </div>
  </div>
</div>

<div class="bg-white rounded-lg shadow-sm p-6 mb-6">
  <h2 class="text-xl font-bold text-slate-800 mb-4">Cari Karyawan</h2>
  <div class="flex flex-col lg:flex-row gap-4 items-end">
    <div class="flex-1 w-full"><label for="searchInput" class="block mb-2 font-medium text-slate-800 text-sm">Nama Karyawan</label> <input type="text" id="searchInput" placeholder="Ketik nama karyawan..." class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 text-slate-800"></div>
    <div class="flex gap-2"><button id="applySearchBtn" class="px-6 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg font-medium transition-colors whitespace-nowrap">Cari</button> <button id="resetSearchBtn" class="px-6 py-2 bg-slate-200 hover:bg-slate-300 text-slate-800 rounded-lg font-medium transition-colors whitespace-nowrap">Reset</button></div>
  </div>
</div>

<div class="bg-white rounded-lg shadow-sm p-6">
  <div class="mb-4 flex items-center justify-between">
    <h2 class="text-2xl font-bold text-slate-800">Daftar Tabungan Karyawan</h2>
    <button id="exportBtn" onclick="exportData()" class="px-6 py-3 bg-green-600 hover:bg-green-700 text-white rounded-lg font-semibold transition-all flex items-center gap-2 shadow-sm hover:shadow-md"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg> Export CSV </button>
  </div>
  <div id="emptyState" class="text-center py-16 hidden">
    <svg class="w-24 h-24 mx-auto mb-4 text-slate-400" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" /></svg>
    <h3 class="text-xl font-semibold text-slate-800 mb-2">Belum Ada Data</h3>
  </div>
  <div id="noResultsState" class="text-center py-16 hidden">
    <svg class="w-24 h-24 mx-auto mb-4 text-slate-400" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
    <h3 class="text-xl font-semibold text-slate-800 mb-2">Data Tidak Ditemukan</h3>
    <button id="clearFiltersBtn" class="px-6 py-3 bg-purple-600 hover:bg-purple-700 text-white rounded-lg font-medium">Reset Pencarian</button>
  </div>
  <div id="cardsContainer" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"></div>
  <div id="paginationContainer" class="flex items-center justify-between mt-6 hidden">
    <p id="paginationInfo" class="text-slate-600 text-sm"></p>
    <div id="paginationButtons" class="flex gap-2"></div>
  </div>
</div>

<div id="modalTarik" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden backdrop-blur-sm">
  <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md mx-4 overflow-hidden">
    <div class="bg-gradient-to-r from-orange-500 to-red-500 px-6 py-4 flex justify-between items-center">
        <h3 class="text-xl font-bold text-white">Penarikan Tabungan</h3>
        <button onclick="closeModal()" class="text-white hover:bg-white/20 rounded p-1"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
    </div>
    <form id="formTarik" class="p-6 space-y-4">
        <input type="hidden" id="tarik_id_karyawan">
        <div class="bg-orange-50 p-4 rounded-lg border border-orange-100">
            <p class="text-xs text-orange-600 font-bold uppercase mb-1">Nama Staff</p>
            <p class="text-lg font-bold text-slate-800" id="tarik_nama">-</p>
            <div class="flex justify-between items-end mt-2">
                <span class="text-xs text-slate-500">Saldo Tersedia:</span>
                <span class="text-2xl font-mono font-bold text-green-600" id="tarik_saldo_display">Rp 0</span>
            </div>
            <input type="hidden" id="tarik_saldo_asli">
        </div>
        <div><label class="block text-sm font-medium text-slate-700 mb-1">Nominal</label><input type="text" id="tarik_nominal" class="w-full px-4 py-2 border border-slate-300 rounded-lg font-bold text-slate-800" placeholder="0" onkeyup="formatRupiah(this)"></div>
        <div><label class="block text-sm font-medium text-slate-700 mb-1">Tanggal</label><input type="date" id="tarik_tanggal" class="w-full px-4 py-2 border border-slate-300 rounded-lg"></div>
        <div><label class="block text-sm font-medium text-slate-700 mb-1">Keterangan</label><textarea id="tarik_keterangan" rows="2" class="w-full px-4 py-2 border border-slate-300 rounded-lg"></textarea></div>
        <div class="pt-2 flex gap-3">
            <button type="button" onclick="closeModal()" class="flex-1 px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg font-semibold">Batal</button>
            <button type="submit" class="flex-1 px-4 py-2 bg-orange-600 hover:bg-orange-700 text-white rounded-lg font-semibold">Simpan</button>
        </div>
    </form>
  </div>
</div>

<div id="modalHistory" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden backdrop-blur-sm">
  <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl mx-4 flex flex-col max-h-[85vh]">
    <div class="bg-gradient-to-r from-purple-600 to-purple-700 px-6 py-4 rounded-t-2xl flex justify-between items-center shrink-0">
        <div><h3 class="text-xl font-bold text-white">Riwayat Tabungan</h3><p class="text-purple-200 text-xs" id="hist_nama">Nama Karyawan</p></div>
        <button onclick="document.getElementById('modalHistory').classList.add('hidden')" class="text-white hover:bg-white/20 rounded p-1"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
    </div>
    <div class="p-0 overflow-y-auto modal-scroll flex-1">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600 sticky top-0 shadow-sm">
                <tr><th class="px-6 py-3">Tanggal</th><th class="px-6 py-3">Jenis</th><th class="px-6 py-3">Keterangan</th><th class="px-6 py-3 text-right">Nominal</th><th class="px-6 py-3 text-center">Aksi</th></tr>
            </thead>
            <tbody id="tableHistoryBody" class="divide-y divide-slate-100"></tbody>
        </table>
    </div>
    <div class="p-4 border-t bg-slate-50 shrink-0 text-right"><button onclick="document.getElementById('modalHistory').classList.add('hidden')" class="px-6 py-2 bg-slate-200 hover:bg-slate-300 rounded-lg font-semibold text-slate-700">Tutup</button></div>
  </div>
</div>

<div id="printAreaReceipt" class="hidden">
    <div style="font-family: sans-serif; padding: 40px; border: 1px solid #000; max-width: 800px; margin: 0 auto;">
        <div style="text-align: center; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 20px;">
            <h1 style="margin: 0; font-size: 24px; text-transform: uppercase;">Ultra Group</h1>
            <p style="margin: 5px 0 0; font-size: 14px;">Bukti Serah Terima Tabungan</p>
        </div>
        <table style="width: 100%; margin-bottom: 20px;">
            <tr><td style="width: 150px;">Tanggal</td><td>: <span id="r_tanggal"></span></td></tr>
            <tr><td>Nama Penerima</td><td>: <span id="r_nama" style="font-weight: bold; text-transform: uppercase;"></span></td></tr>
            <tr><td>ID Karyawan</td><td>: <span id="r_id"></span></td></tr>
        </table>
        <div style="background: #f0f0f0; padding: 15px; font-weight: bold; font-size: 18px; margin-bottom: 20px; border: 1px dashed #999;">
            Nominal: <span id="r_nominal"></span>
        </div>
        <p style="margin-bottom: 40px;">Keterangan: <br><span id="r_ket" style="font-style: italic;"></span></p>
        <table style="width: 100%; text-align: center; margin-top: 50px;">
            <tr>
                <td style="width: 50%;">
                    <p style="margin-bottom: 60px;">Yang Menyerahkan (Admin),</p>
                    <p style="font-weight: bold; text-decoration: underline;">( ........................... )</p>
                </td>
                <td style="width: 50%;">
                    <p style="margin-bottom: 60px;">Penerima,</p>
                    <p style="font-weight: bold; text-decoration: underline;" id="r_ttd_nama"></p>
                </td>
            </tr>
        </table>
    </div>
</div>

<script>
// ============================================
// LOGIC SCRIPT
// ============================================
let tabunganData=[], filteredTabungan=[], currentPage=1; const itemsPerPage=9; let searchQuery="";

function init() {
  console.log("🚀 Rekap Tabungan Started...");
  const dateInput = document.getElementById("tarik_tanggal");
  if(dateInput) dateInput.value = new Date().toISOString().split('T')[0];
  fetchTabunganData();
  attachEventListeners();
}

async function fetchTabunganData() {
    try {
        const response = await fetch(`api/transaksi/tabungan/read.php`);
        const result = await response.json();
        if (result.status === 'error') throw new Error(result.message);
        tabunganData = result.data;
        applySearch(); updateSummary();
    } catch (error) { console.error("Error:", error); showToast("Gagal memuat data", "error"); }
}

function attachEventListeners() {
  document.getElementById("searchInput").addEventListener("input", (e) => { searchQuery = e.target.value; currentPage=1; applySearch(); });
  document.getElementById("applySearchBtn").addEventListener("click", () => { applySearch(); showToast("Pencarian diterapkan"); });
  document.getElementById("resetSearchBtn").addEventListener("click", resetSearch);
  document.getElementById("clearFiltersBtn").addEventListener("click", resetSearch);
  document.getElementById("formTarik").addEventListener("submit", handleTarikSubmit);
}

function resetSearch() {
  searchQuery = ""; document.getElementById("searchInput").value = ""; applySearch(); showToast("Pencarian direset", "info");
}

function applySearch() {
    if (searchQuery) {
        const query = searchQuery.toLowerCase();
        filteredTabungan = tabunganData.filter(item => (item.nama_karyawan||"").toLowerCase().includes(query) || (item.id_karyawan||"").toLowerCase().includes(query));
    } else { filteredTabungan = [...tabunganData]; }
    filteredTabungan.sort((a, b) => b.saldo_tabungan - a.saldo_tabungan);
    renderCards();
}

function renderCards() {
  const container = document.getElementById("cardsContainer");
  const empty = document.getElementById("emptyState");
  const noResults = document.getElementById("noResultsState");
  const pagination = document.getElementById("paginationContainer");

  container.classList.add("hidden"); empty.classList.add("hidden"); noResults.classList.add("hidden"); pagination.classList.add("hidden");

  if (tabunganData.length === 0) { empty.classList.remove("hidden"); return; }
  if (filteredTabungan.length === 0) { noResults.classList.remove("hidden"); return; }

  container.classList.remove("hidden"); pagination.classList.remove("hidden");
  const totalPages = Math.ceil(filteredTabungan.length / itemsPerPage);
  const start = (currentPage - 1) * itemsPerPage;
  const currentData = filteredTabungan.slice(start, start + itemsPerPage);

  container.innerHTML = currentData.map(item => {
    const isResign = item.status === 'Resign';
    const bgHeader = isResign ? 'from-slate-500 to-slate-600' : 'from-purple-600 to-purple-700';
    const badge = isResign ? `<span class="bg-red-500 text-white text-[10px] px-2 py-0.5 rounded uppercase font-bold">Resign</span>` : `<span class="bg-emerald-400 text-white text-[10px] px-2 py-0.5 rounded uppercase font-bold">Aktif</span>`;

    return `
    <div class="bg-white border border-slate-200 rounded-xl shadow-sm hover:shadow-lg transition-all flex flex-col group overflow-hidden">
        <div class="bg-gradient-to-r ${bgHeader} px-5 py-4 relative">
            <div class="flex justify-between items-start relative z-10">
                <div>
                    <div class="flex items-center gap-2 mb-1"><p class="text-purple-100 text-xs font-medium">Karyawan</p>${badge}</div>
                    <p class="text-white text-lg font-bold truncate max-w-[150px]" title="${item.nama_karyawan}">${item.nama_karyawan}</p>
                    <p class="text-purple-100 text-xs mt-1 font-mono">${item.id_karyawan}</p>
                </div>
            </div>
        </div>
        <div class="p-5 flex-1 flex flex-col">
            <div class="grid grid-cols-2 gap-4 mb-4 text-sm">
                <div><p class="text-slate-400 text-xs">Total Masuk</p><p class="text-slate-700 font-semibold">${formatCurrency(item.total_masuk)}</p></div>
                <div class="text-right"><p class="text-slate-400 text-xs">Total Keluar</p><p class="text-red-500 font-semibold">-${formatCurrency(item.total_keluar)}</p></div>
            </div>
            <div class="bg-green-50 border border-green-200 rounded-xl p-3 w-full text-center mt-auto">
                <p class="text-green-600 text-xs font-medium mb-1">Sisa Saldo</p>
                <p class="text-green-700 font-bold text-2xl">${formatCurrency(item.saldo_tabungan)}</p>
            </div>
        </div>
        <div class="bg-slate-50 px-5 py-3 border-t border-slate-100 flex justify-between items-center gap-2">
            <button onclick="openHistory('${item.id_karyawan}', '${item.nama_karyawan}')" class="text-xs font-bold text-slate-500 hover:text-purple-600 flex items-center gap-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg> Riwayat</button>
            <button onclick="openModalTarik('${item.id_karyawan}')" class="text-xs font-bold text-orange-600 hover:text-orange-700 bg-orange-100 hover:bg-orange-200 px-3 py-1.5 rounded transition-colors flex items-center gap-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg> Tarik</button>
        </div>
    </div>`;
  }).join("");
  renderPagination(totalPages);
}

function renderPagination(totalPages) {
  const buttons = document.getElementById("paginationButtons");
  let html = '';
  for(let i=1; i<=totalPages; i++) {
      let active = (i === currentPage) ? 'bg-purple-600 text-white' : 'bg-slate-200 text-slate-800';
      html += `<button onclick="changePage(${i})" class="px-3 py-1 rounded ${active} mx-1">${i}</button>`;
  }
  buttons.innerHTML = html;
}
function changePage(p) { currentPage = p; renderCards(); window.scrollTo(0,0); }

// ============================================
// FITUR BARU: HISTORY & PRINT
// ============================================
async function openHistory(id, nama) {
    document.getElementById("hist_nama").textContent = nama;
    const tbody = document.getElementById("tableHistoryBody");
    tbody.innerHTML = '<tr><td colspan="5" class="text-center py-4 text-slate-400">Memuat data...</td></tr>';
    document.getElementById("modalHistory").classList.remove("hidden");

    try {
        const res = await fetch(`api/transaksi/tabungan/read_history.php?id_karyawan=${id}`);
        const json = await res.json();
        
        if(json.data.length === 0) {
            tbody.innerHTML = '<tr><td colspan="5" class="text-center py-4 text-slate-400">Belum ada riwayat transaksi.</td></tr>';
            return;
        }

        tbody.innerHTML = json.data.map(h => {
            const isMasuk = h.jenis === 'Masuk';
            const color = isMasuk ? 'text-emerald-600' : 'text-red-600';
            const bgBadge = isMasuk ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700';
            const sign = isMasuk ? '+' : '-';
            
            // Tombol Cetak hanya untuk 'Keluar'
            const btnPrint = (!isMasuk) 
                ? `<button onclick="printReceipt('${id}', '${nama}', '${h.tanggal}', '${h.nominal}', '${h.keterangan}')" class="text-xs bg-slate-100 hover:bg-slate-200 text-slate-600 px-2 py-1 rounded border border-slate-300 flex items-center gap-1 mx-auto"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg> Cetak</button>` 
                : '-';

            return `
            <tr class="border-b border-slate-50 hover:bg-slate-50">
                <td class="px-6 py-3 text-slate-600 font-mono text-xs">${formatDate(h.tanggal)}</td>
                <td class="px-6 py-3"><span class="${bgBadge} px-2 py-1 rounded text-[10px] font-bold uppercase">${h.jenis}</span></td>
                <td class="px-6 py-3 text-slate-600 italic text-xs truncate max-w-[200px]" title="${h.keterangan}">${h.keterangan || '-'}</td>
                <td class="px-6 py-3 text-right font-mono font-bold ${color}">${sign} ${formatCurrency(h.nominal)}</td>
                <td class="px-6 py-3 text-center">${btnPrint}</td>
            </tr>`;
        }).join("");
    } catch(e) { console.error(e); tbody.innerHTML = '<tr><td colspan="5" class="text-center text-red-500">Gagal memuat data</td></tr>'; }
}

function printReceipt(id, nama, tgl, nominal, ket) {
    // Isi Template Cetak
    document.getElementById("r_tanggal").textContent = formatDate(tgl);
    document.getElementById("r_nama").textContent = nama;
    document.getElementById("r_id").textContent = id;
    document.getElementById("r_nominal").textContent = formatCurrency(nominal);
    document.getElementById("r_ket").textContent = ket;
    document.getElementById("r_ttd_nama").textContent = `( ${nama} )`;

    // Print
    const content = document.getElementById("printAreaReceipt").innerHTML;
    const win = window.open('', '', 'height=600,width=800');
    win.document.write('<html><head><title>Cetak Kwitansi</title></head><body>');
    win.document.write(content);
    win.document.write('</body></html>');
    win.document.close();
    win.print();
}

// ... (Fungsi Modal Tarik, Submit Tarik, Utils, dll SAMA SEPERTI SEBELUMNYA) ...
// UTILS
function openModalTarik(id) {
    const item = tabunganData.find(x => x.id_karyawan === id); if(!item) return;
    document.getElementById("tarik_id_karyawan").value = item.id_karyawan;
    document.getElementById("tarik_nama").textContent = item.nama_karyawan;
    document.getElementById("tarik_saldo_display").textContent = formatCurrency(item.saldo_tabungan);
    document.getElementById("tarik_saldo_asli").value = item.saldo_tabungan;
    document.getElementById("tarik_nominal").value = ""; document.getElementById("tarik_keterangan").value = "";
    document.getElementById("modalTarik").classList.remove("hidden");
}
function closeModal() { document.getElementById("modalTarik").classList.add("hidden"); }
async function handleTarikSubmit(e) {
    e.preventDefault();
    const id = document.getElementById("tarik_id_karyawan").value;
    const nominal = parseMoney(document.getElementById("tarik_nominal").value);
    const saldo = parseFloat(document.getElementById("tarik_saldo_asli").value);
    const tanggal = document.getElementById("tarik_tanggal").value;
    const ket = document.getElementById("tarik_keterangan").value;
    if(nominal <= 0) return showToast("Nominal tidak valid", "error");
    if(nominal > saldo) return showToast("Saldo tidak mencukupi!", "error");
    if(!confirm(`Yakin tarik Rp ${formatNumber(nominal)}?`)) return;
    try {
        const res = await fetch('api/transaksi/tabungan/create.php', { method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify({ id_karyawan: id, tanggal_penarikan: tanggal, nominal: nominal, keterangan: ket }) });
        const json = await res.json();
        if(json.status === 'success') { showToast("Penarikan berhasil!", "success"); closeModal(); fetchTabunganData(); } else { showToast(json.message, "error"); }
    } catch(err) { showToast("Error koneksi", "error"); }
}
function updateSummary() {
  const totalSaldo = filteredTabungan.reduce((sum, item) => sum + item.saldo_tabungan, 0);
  const totalKeluarAll = filteredTabungan.reduce((sum, item) => sum + item.total_keluar, 0);
  const activeCount = filteredTabungan.length;
  document.getElementById("totalCount").textContent = activeCount;
  document.getElementById("totalSaldo").textContent = formatCurrency(totalSaldo);
  const avg = activeCount > 0 ? totalSaldo / activeCount : 0;
  document.getElementById("avgSaldo").textContent = formatCurrency(avg);
  document.getElementById("totalDiambil").textContent = formatCurrency(totalKeluarAll);
}
function formatCurrency(v) { return "Rp " + parseFloat(v).toLocaleString("id-ID"); }
function formatNumber(v) { return parseInt(v).toLocaleString("id-ID"); }
function formatRupiah(el) { el.value = formatNumber(parseMoney(el.value)); }
function parseMoney(v) { return parseInt(v.replace(/\./g, "")) || 0; }
function formatDate(s) { if(!s) return "-"; return new Date(s).toLocaleDateString("id-ID", {day:'numeric', month:'short', year:'numeric'}); }
function showToast(m, t = "success") {
  let c = document.getElementById("alertContainer"); if (!c) { c = document.createElement("div"); c.id = "alertContainer"; c.className = "fixed top-5 right-5 z-[100] flex flex-col gap-3 w-full max-w-sm pointer-events-none"; document.body.appendChild(c); }
  const id = `alert-${Date.now()}`; const bg = t === "success" ? "bg-green-50" : "bg-red-50"; const tx = t === "success" ? "text-green-800" : "text-red-800";
  const el = document.createElement("div"); el.id = id; el.className = `${bg} ${tx} border-l-4 p-4 rounded shadow-lg pointer-events-auto`; el.innerHTML = `<p class="font-medium text-sm">${m}</p>`; c.appendChild(el); setTimeout(() => el.remove(), 3000);
}
function exportData() {
    if (filteredTabungan.length === 0) { showToast("Tidak ada data", "error"); return; }
    let csv = "ID,Nama,Jabatan,Status,Masuk,Keluar,Saldo\n";
    filteredTabungan.forEach(r => { csv += `"${r.id_karyawan}","${r.nama_karyawan}","${r.jabatan}","${r.status}",${r.total_masuk},${r.total_keluar},${r.saldo_tabungan}\n`; });
    const link = document.createElement("a"); link.href = encodeURI("data:text/csv;charset=utf-8," + csv); link.download = "rekap_tabungan.csv"; link.click();
}

document.addEventListener("DOMContentLoaded", init);
</script>