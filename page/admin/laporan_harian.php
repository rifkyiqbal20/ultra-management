<style>
/* STYLE STANDAR */
@keyframes slideDown { from { max-height: 0; opacity: 0; transform: translateY(-10px); } to { max-height: 100px; opacity: 1; transform: translateY(0); } }
@keyframes slideUp { from { max-height: 100px; opacity: 1; transform: translateY(0); } to { max-height: 0; opacity: 0; transform: translateY(-10px); } }
.alert-enter { animation: slideDown 0.3s ease-out forwards; }
.alert-exit { animation: slideUp 0.3s ease-out forwards; }

.select2-container--default .select2-selection--single { height: 42px; border: 1px solid #cbd5e1; border-radius: 0.5rem; padding: 0.5rem 1rem; display: flex; align-items: center; }
.select2-container--default .select2-selection--single .select2-selection__rendered { line-height: 26px; padding-left: 0; color: #1e293b; }
.select2-container--default .select2-selection--single .select2-selection__arrow { height: 40px; right: 10px; }
.select2-container--default.select2-container--focus .select2-selection--single { border-color: #0ea5e9; outline: none; box-shadow: 0 0 0 2px rgba(14, 165, 233, 0.2); }
.select2-dropdown { border: 1px solid #cbd5e1; border-radius: 0.5rem; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); }
.select2-container { width: 100% !important; }

/* Custom Scrollbar Modal */
.modal-scroll::-webkit-scrollbar { width: 8px; height: 8px; }
.modal-scroll::-webkit-scrollbar-track { background: #f1f5f9; }
.modal-scroll::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
.modal-scroll::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
</style>

<div id="alertContainer" class="fixed top-4 right-4 z-50 w-full max-w-md"></div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
  <div class="bg-white rounded-lg shadow-sm p-6">
    <div class="flex items-center justify-between">
      <div><p class="text-slate-600 text-sm mb-2">Total Laporan</p><p id="totalCount" class="text-3xl font-bold text-slate-800">0</p></div>
      <div class="w-12 h-12 bg-sky-600 rounded-lg flex items-center justify-center"><svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg></div>
    </div>
  </div>
  <div class="bg-white rounded-lg shadow-sm p-6">
    <div class="flex items-center justify-between">
      <div><p class="text-slate-600 text-sm mb-2">Total Omset</p><p id="totalOmset" class="text-2xl font-bold text-slate-800">Rp 0</p></div>
      <div class="w-12 h-12 bg-green-500 rounded-lg flex items-center justify-center"><svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
    </div>
  </div>
  <div class="bg-white rounded-lg shadow-sm p-6">
    <div class="flex items-center justify-between">
      <div><p class="text-slate-600 text-sm mb-2">Total Voucher</p><p id="totalVoucher" class="text-3xl font-bold text-slate-800">0</p></div>
      <div class="w-12 h-12 bg-amber-500 rounded-lg flex items-center justify-center"><svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg></div>
    </div>
  </div>
  <div class="bg-white rounded-lg shadow-sm p-6">
    <div class="flex items-center justify-between">
      <div><p class="text-slate-600 text-sm mb-2">Laporan Terbaru</p><p id="latestReport" class="text-lg font-bold text-slate-800 truncate">-</p></div>
      <div class="w-12 h-12 bg-purple-500 rounded-lg flex items-center justify-center"><svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
    </div>
  </div>
</div>

<div class="bg-white rounded-lg shadow-sm p-6 mb-6">
  <h2 class="text-xl font-bold text-slate-800 mb-4">Filter Data</h2>
  <div class="flex flex-col lg:flex-row gap-4 items-end">
    <div class="flex-1 w-full"><label class="block mb-2 font-medium text-slate-800 text-sm">Filter Outlet</label> <select id="quickFilterOutlet" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-sky-500 text-slate-800"><option value="">Semua Outlet</option></select></div>
    <div class="flex-1 w-full"><label class="block mb-2 font-medium text-slate-800 text-sm">Filter Karyawan</label> <select id="quickFilterKaryawan" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-sky-500 text-slate-800"><option value="">Semua Karyawan</option></select></div>
    <div class="flex-1 w-full"><label class="block mb-2 font-medium text-slate-800 text-sm">Rentang Tanggal</label><div class="relative"><input type="text" id="quickFilterTanggalRange" placeholder="Pilih rentang tanggal" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-sky-500 text-slate-800"><svg class="w-5 h-5 absolute right-3 top-2.5 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg></div></div>
    <div class="flex gap-2"><button id="applyQuickFilterBtn" class="px-6 py-2 bg-sky-600 hover:bg-sky-700 text-white rounded-lg font-medium">Filter</button> <button id="resetQuickFilterBtn" class="px-6 py-2 bg-slate-200 hover:bg-slate-300 text-slate-800 rounded-lg font-medium">Reset</button></div>
  </div>
</div>

<div class="bg-white rounded-lg shadow-sm p-6">
  <div class="mb-4"><h2 class="text-2xl font-bold text-slate-800">Daftar Laporan Harian</h2></div>
  <div class="flex flex-col lg:flex-row gap-4 items-start lg:items-center justify-between mb-6">
    <div class="flex flex-wrap gap-2">
      <button id="addBtn" class="px-4 py-2 bg-sky-600 hover:bg-sky-700 text-white rounded-lg font-medium flex items-center gap-2"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg> Tambah Laporan</button>
      <button id="exportBtn" class="px-4 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg font-medium flex items-center gap-2"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg> Export</button>
    </div>
    <div class="w-full lg:w-96"><div class="relative"><input type="text" id="searchInput" placeholder="Cari laporan..." class="w-full pl-10 pr-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-sky-500 text-slate-800"><svg class="w-5 h-5 absolute left-3 top-2.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg></div></div>
  </div>

  <div id="emptyState" class="text-center py-16 hidden">
    <svg class="w-24 h-24 mx-auto mb-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
    <h3 class="text-xl font-semibold text-slate-800 mb-2">Belum Ada Data</h3>
    <button id="addFirstBtn" class="px-6 py-3 bg-sky-600 hover:bg-sky-700 text-white rounded-lg font-medium">Tambah Laporan</button>
  </div>
  <div id="noResultsState" class="text-center py-16 hidden">
    <svg class="w-24 h-24 mx-auto mb-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
    <h3 class="text-xl font-semibold text-slate-800 mb-2">Data Tidak Ditemukan</h3>
    <button id="clearFiltersBtn" class="px-6 py-3 bg-sky-600 hover:bg-sky-700 text-white rounded-lg font-medium">Reset Filter &amp; Pencarian</button>
  </div>

  <div id="tableContainer" class="overflow-x-auto">
    <table class="w-full min-w-full">
      <thead>
        <tr class="border-b-2 border-slate-200">
          <th class="text-center py-3 px-4 w-16">No</th>
          <th class="text-left py-3 px-4 cursor-pointer hover:bg-slate-50" data-sort="tanggal_laporan">Tanggal</th>
          <th class="text-left py-3 px-4 cursor-pointer hover:bg-slate-50" data-sort="nama_karyawan">Karyawan</th>
          <th class="text-left py-3 px-4 cursor-pointer hover:bg-slate-50" data-sort="nama_outlet">Outlet</th>
          <th class="text-right py-3 px-4 cursor-pointer hover:bg-slate-50" data-sort="jml_voucher">Voucher</th>
          <th class="text-right py-3 px-4 cursor-pointer hover:bg-slate-50" data-sort="omset_bruto">Omset Bruto</th>
          <th class="text-center py-3 px-4">Ket/Status</th>
          <th class="text-center py-3 px-4">Aksi</th>
        </tr>
      </thead>
      <tbody id="tableBody"></tbody>
    </table>
  </div>
  <div id="paginationContainer" class="flex items-center justify-between mt-6 hidden">
    <p id="paginationInfo" class="text-slate-600 text-sm"></p>
    <div id="paginationButtons" class="flex gap-2"></div>
  </div>
</div>

<div id="modalAddBulk" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden backdrop-blur-sm">
  <div class="bg-white rounded-2xl shadow-2xl w-[95%] h-[90vh] flex flex-col mx-auto">
    <div class="bg-gradient-to-r from-sky-600 to-sky-700 px-6 py-4 rounded-t-2xl flex justify-between items-center shrink-0">
      <h2 class="text-2xl font-bold text-white">Input Laporan Harian (Massal)</h2>
      <div class="flex gap-4">
          <div><label class="text-white text-xs block mb-1">Tanggal</label><input type="date" id="bulkDate" class="px-3 py-1 rounded text-sm text-slate-800" onchange="renderBulkTable()"></div>
          <div><label class="text-white text-xs block mb-1">Penanggung Jawab</label><select id="bulkPJ" class="px-3 py-1 rounded text-sm w-48 text-slate-800"></select></div>
      </div>
    </div>
    <form id="bulkForm" class="flex-1 overflow-hidden flex flex-col">
      <div class="flex-1 overflow-auto modal-scroll p-4">
        <table class="w-full min-w-[1200px] border-collapse text-sm">
          <thead class="bg-slate-100 sticky top-0 z-10 shadow-sm">
            <tr>
              <th class="p-3 border border-slate-300 w-10 text-center">Status</th>
              <th class="p-3 border border-slate-300 text-left w-48">Karyawan</th>
              <th class="p-3 border border-slate-300 text-left w-48">Outlet</th>
              <th class="p-3 border border-slate-300 text-center w-24">Voucher</th>
              <th class="p-3 border border-slate-300 text-center w-32">Status Absen <span class="text-red-500">*</span></th>
              <th class="p-3 border border-slate-300 text-right w-40">Omset</th>
              <th class="p-3 border border-slate-300 text-right w-32">Pot. Wajib</th>
              <th class="p-3 border border-slate-300 text-right w-32">Set. Sukarela</th>
              <th class="p-3 border border-slate-300 text-left w-48">Catatan (Opsional)</th>
            </tr>
          </thead>
          <tbody id="bulkTableBody"></tbody>
        </table>
        <div id="bulkEmptyMsg" class="text-center py-12 text-slate-500 italic">Silakan pilih Tanggal Laporan terlebih dahulu untuk menampilkan list karyawan.</div>
      </div>
      <div class="p-4 border-t border-slate-200 bg-slate-50 flex justify-between items-center shrink-0 rounded-b-2xl">
        <div class="text-xs text-slate-500 font-medium ml-2"><span class="font-bold text-sky-600">Info:</span> Baris Hijau = Sudah Diinput (Locked). Silakan isi baris Putih.</div>
        <div class="flex gap-3">
            <button type="button" onclick="closeModalAdd()" class="px-6 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 rounded-lg font-semibold">Batal</button>
            <button type="submit" class="px-6 py-2 bg-sky-600 hover:bg-sky-700 text-white rounded-lg font-semibold flex items-center gap-2">Simpan Semua</button>
        </div>
      </div>
    </form>
  </div>
</div>

<div id="modalEditSingle" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden backdrop-blur-sm">
  <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl mx-4 overflow-y-auto max-h-[90vh]">
    <div class="bg-gradient-to-r from-amber-500 to-amber-600 px-6 py-5 rounded-t-2xl flex items-center gap-3">
        <div class="w-10 h-10 bg-white bg-opacity-20 rounded-lg flex items-center justify-center"><svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg></div>
        <h2 class="text-2xl font-bold text-white">Edit Laporan Harian</h2>
    </div>
    <form id="editForm" class="px-6 py-6 space-y-4">
        <input type="hidden" id="edit_id_laporan"><input type="hidden" id="edit_id_karyawan">
        <div class="grid grid-cols-2 gap-4 bg-slate-50 p-4 rounded-xl border border-slate-200">
            <div><label class="text-xs text-slate-500 font-bold">KARYAWAN</label><input type="text" id="edit_nama_karyawan" readonly class="w-full bg-transparent font-semibold text-slate-800 focus:outline-none"></div>
            <div><label class="text-xs text-slate-500 font-bold">OUTLET</label><select id="edit_outlet" class="w-full bg-transparent border-none p-0 font-semibold text-slate-800 focus:ring-0"></select></div>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div><label class="block mb-2 font-semibold text-sm">Tanggal</label><input type="date" id="edit_tanggal" class="w-full border-slate-300 rounded-xl px-4 py-2 focus:ring-sky-500"></div>
            <div><label class="block mb-2 font-semibold text-sm">Voucher</label><input type="number" id="edit_voucher" class="w-full border-slate-300 rounded-xl px-4 py-2 font-bold text-sky-700 focus:ring-sky-500"></div>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div><label class="block mb-2 font-semibold text-sm">Omset Bruto</label><input type="text" id="edit_omset" readonly class="w-full bg-slate-100 border-slate-300 rounded-xl px-4 py-2 font-bold text-green-700"></div>
            <div><label class="block mb-2 font-semibold text-sm">Status Absen</label><select id="edit_status_absen" class="w-full border-slate-300 rounded-xl px-4 py-2 focus:ring-sky-500"><option value="">- Pilih -</option><option value="Mens">Mens</option><option value="Lct">Lct</option><option value="Off">Off</option><option value="Skt">Skt</option><option value="PK">PK</option><option value="Resign">Resign</option></select></div>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div><label class="block mb-2 font-semibold text-sm">Pot. Wajib</label><input type="text" id="edit_wajib" class="w-full border-slate-300 rounded-xl px-4 py-2 focus:ring-sky-500" onkeyup="formatRupiah(this)"><div id="edit_err_wajib" class="hidden text-xs text-red-600 font-bold mt-1">Maks: Rp 0</div></div>
            <div><label class="block mb-2 font-semibold text-sm">Set. Sukarela</label><input type="text" id="edit_sukarela" class="w-full border-slate-300 rounded-xl px-4 py-2 focus:ring-sky-500" onkeyup="formatRupiah(this)"></div>
        </div>
        <div><label class="block mb-2 font-semibold text-sm">Catatan</label><textarea id="edit_keterangan" rows="2" class="w-full border-slate-300 rounded-xl px-4 py-2 focus:ring-sky-500"></textarea></div>
        <div><label class="block mb-2 font-semibold text-sm">Penanggung Jawab</label><select id="edit_pj" class="w-full border-slate-300 rounded-xl px-4 py-2 focus:ring-sky-500"></select></div>
        <div class="flex justify-end gap-3 pt-4 border-t mt-4">
            <button type="button" onclick="closeModalEdit()" class="px-6 py-2 bg-slate-100 hover:bg-slate-200 rounded-xl font-semibold">Batal</button>
            <button type="submit" id="btnUpdateEdit" class="px-6 py-2 bg-amber-500 hover:bg-amber-600 text-white rounded-xl font-semibold">Update Data</button>
        </div>
    </form>
  </div>
</div>

<div id="confirmModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden backdrop-blur-sm">
  <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md mx-4 overflow-hidden">
    <div class="bg-gradient-to-r from-red-500 to-red-600 px-6 py-5">
      <div class="flex items-center gap-3"><h3 id="confirmTitle" class="text-xl font-bold text-white">Konfirmasi</h3></div>
    </div>
    <div class="px-6 py-6"><p id="confirmMessage" class="text-slate-700 text-base leading-relaxed"></p></div>
    <div class="flex justify-end gap-3 px-6 pb-6">
        <button id="confirmCancelBtn" class="px-6 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl font-semibold transition-all">Batal</button> 
        <button id="confirmActionBtn" class="px-6 py-3 bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white rounded-xl font-semibold transition-all">Hapus</button>
    </div>
  </div>
</div>

<script>
// ============================================
// 1. GLOBAL VARS & HELPERS
// ============================================
let reports=[], filteredReports=[], karyawanList=[], karyawanBulk=[], outletList=[], userPJ=[], currentUser=null;
const itemsPerPage=10; let currentPage=1; let searchQuery=""; let activeFilters={outlet:"", karyawan:"", tanggalMulai:"", tanggalAkhir:""};
let sortField="tanggal_laporan"; let sortDirection="desc"; let confirmCallback=null;
const HARGA_VOUCHER=150000; const ABSEN_OPTIONS=["Mens","Lct","Off","Skt","PK","Resign"];

function formatCurrency(v){return "Rp "+parseFloat(v).toLocaleString("id-ID");}
function formatNumber(v){return parseInt(v).toLocaleString("id-ID");}
function formatRupiah(el){el.value=formatNumber(parseMoney(el.value));}
function parseMoney(v){return parseInt(v.replace(/\./g,""))||0;}
function formatDate(s){return new Date(s).toLocaleDateString("id-ID",{day:'numeric',month:'short',year:'numeric'});}
function showToast(m,t="success"){let c=document.getElementById("alertContainer");if(!c){c=document.createElement("div");c.id="alertContainer";c.className="fixed top-5 right-5 z-[100] flex flex-col gap-3 w-full max-w-sm pointer-events-none";document.body.appendChild(c);}const id=`alert-${Date.now()}`;const bg=t==="success"?"bg-green-50":"bg-red-50";const tx=t==="success"?"text-green-800":"text-red-800";const el=document.createElement("div");el.id=id;el.className=`${bg} ${tx} border-l-4 p-4 rounded shadow-lg pointer-events-auto alert-enter`;el.innerHTML=`<p class="font-medium">${m}</p>`;c.appendChild(el);setTimeout(()=>{const e=document.getElementById(id);if(e){e.classList.remove('alert-enter');e.classList.add('alert-exit');setTimeout(()=>e.remove(),300);}},3000);}
function showConfirmModal(t,m,c){document.getElementById("confirmTitle").textContent=t;document.getElementById("confirmMessage").innerHTML=m;confirmCallback=c;document.getElementById("confirmModal").classList.remove("hidden");}
function closeConfirmModal(){document.getElementById("confirmModal").classList.add("hidden");confirmCallback=null;}

// ============================================
// 2. MAIN LOGIC (INIT)
// ============================================
function init() {
    console.log("🚀 Laporan Harian V3...");
    fetchOptions().then(()=>fetchReports());
    initializePlugins(); attachEventListeners();
}

async function fetchOptions() {
    try {
        const res=await fetch('api/transaksi/laporan/get_options.php');
        const data=await res.json();
        karyawanList=data.karyawan_aktif;
        karyawanBulk=data.karyawan_bulk;
        outletList=data.outlet; userPJ=data.users_pj; currentUser=data.current_user;
        populateDropdowns();
    } catch(e) { console.error(e); }
}

async function fetchReports() {
    try {
        const res=await fetch('api/transaksi/laporan/read.php');
        const data=await res.json();
        reports=data; applyFiltersAndSort(); renderTable(); updateSummary();
    } catch(e) { console.error(e); }
}

// ============================================
// 3. LISTENERS & FILTERS
// ============================================
function populateDropdowns() {
    const oHTML='<option value="">Semua Outlet</option>'+outletList.map(o=>`<option value="${o.id_outlet}">${o.nama_outlet}</option>`).join('');
    document.getElementById("quickFilterOutlet").innerHTML=oHTML;
    const kHTML='<option value="">Semua Karyawan</option>'+karyawanList.map(k=>`<option value="${k.id_karyawan}">${k.nama_panggung}</option>`).join('');
    document.getElementById("quickFilterKaryawan").innerHTML=kHTML;
}

function initializePlugins() {
    $("#quickFilterOutlet").select2({placeholder:"Semua Outlet",allowClear:true});
    $("#quickFilterKaryawan").select2({placeholder:"Semua Karyawan",allowClear:true});
    $("#quickFilterTanggalRange").daterangepicker({autoUpdateInput:false,locale:{cancelLabel:"Clear",format:"DD MMM YYYY"}});
    $("#quickFilterTanggalRange").on("apply.daterangepicker",function(ev,picker){
        $(this).val(picker.startDate.format("DD MMM YYYY")+" - "+picker.endDate.format("DD MMM YYYY"));
        activeFilters.tanggalMulai=picker.startDate.format("YYYY-MM-DD"); activeFilters.tanggalAkhir=picker.endDate.format("YYYY-MM-DD"); applyQuickFilter();
    });
    $("#quickFilterTanggalRange").on("cancel.daterangepicker",function(){$(this).val("");activeFilters.tanggalMulai="";activeFilters.tanggalAkhir="";applyQuickFilter();});
}

function attachEventListeners() {
    document.getElementById("searchInput").addEventListener("input",(e)=>{searchQuery=e.target.value;currentPage=1;applyFiltersAndSort();renderTable();});
    document.getElementById("addBtn").addEventListener("click",openModalAdd);
    if(document.getElementById("addFirstBtn")) document.getElementById("addFirstBtn").addEventListener("click",openModalAdd);
    document.getElementById("bulkForm").addEventListener("submit",handleBulkSubmit);
    document.getElementById("editForm").addEventListener("submit",handleEditSubmit);
    
    // Edit Validation Listeners
    const editV=document.getElementById("edit_voucher"); const editW=document.getElementById("edit_wajib");
    editV.addEventListener("input",function(){
        let val=parseInt(this.value)||0;
        document.getElementById("edit_omset").value=formatNumber(val*HARGA_VOUCHER);
        const s=document.getElementById("edit_status_absen");
        if(val>0){s.value="";s.disabled=true;}else{s.disabled=false;}
        validateEditWajib();
    });
    editW.addEventListener("keyup",validateEditWajib);

    document.getElementById("confirmCancelBtn").addEventListener("click",closeConfirmModal);
    document.getElementById("confirmActionBtn").addEventListener("click",function(){if(confirmCallback)confirmCallback();closeConfirmModal();});
    document.getElementById("applyQuickFilterBtn").addEventListener("click",applyQuickFilter);
    document.getElementById("resetQuickFilterBtn").addEventListener("click",resetQuickFilter);
    if(document.getElementById("clearFiltersBtn")) document.getElementById("clearFiltersBtn").addEventListener("click",resetQuickFilter);
    document.querySelectorAll("th[data-sort]").forEach(th=>th.addEventListener("click",handleSort));
}

// ============================================
// 4. BULK & EDIT LOGIC
// ============================================
function openModalAdd() {
    document.getElementById("bulkDate").value = "";
    document.getElementById("bulkTableBody").innerHTML = "";
    document.getElementById("bulkEmptyMsg").classList.remove("hidden"); // Msg: Pilih tanggal dulu

    // Setup PJ (Lock/Unlock)
    const pjSel = document.getElementById("bulkPJ");
    if(currentUser.level === 'Owner') {
        pjSel.innerHTML = userPJ.map(u => `<option value="${u.username}">${u.username}</option>`).join('');
        pjSel.disabled = false; pjSel.classList.remove("bg-slate-100", "cursor-not-allowed");
    } else {
        pjSel.innerHTML = `<option value="${currentUser.username}">${currentUser.username}</option>`;
        pjSel.disabled = true; pjSel.classList.add("bg-slate-100", "cursor-not-allowed");
    }
    document.getElementById("modalAddBulk").classList.remove("hidden");
}

// FUNGSI RENDER TABEL BULK (UPDATE: TAMPILKAN DATA EXISTING)
async function renderBulkTable() {
    const selectedDate = document.getElementById("bulkDate").value;
    const tbody = document.getElementById("bulkTableBody");
    const msg = document.getElementById("bulkEmptyMsg");

    tbody.innerHTML = "";
    
    if(!selectedDate) {
        msg.classList.remove("hidden");
        return;
    }
    msg.classList.add("hidden");

    // 1. Ambil Data Lengkap dari API
    let existingData = {}; // Ubah jadi Object
    try {
        const res = await fetch(`api/transaksi/laporan/check_daily.php?tanggal=${selectedDate}`);
        existingData = await res.json();
    } catch(e) { console.error("Gagal ambil data daily:", e); }

    // 2. Filter Karyawan (Sesuai Join Date)
    const eligibleEmployees = karyawanBulk.filter(emp => {
        if(emp.tanggal_bergabung > selectedDate) return false;
        if(emp.tanggal_resign && emp.tanggal_resign < selectedDate) return false;
        return true;
    });

    // 3. Render Baris
    eligibleEmployees.forEach((emp, i) => {
        // Cek apakah karyawan ini sudah ada datanya di Object existingData
        const savedRow = existingData[emp.id_karyawan]; 
        const isLocked = !!savedRow; // True jika ada data

        // Tentukan Nilai (Value) untuk Input
        // Jika Locked -> Pakai data database. Jika Tidak -> Pakai Default
        const valOutlet = isLocked ? savedRow.id_outlet : emp.id_outlet;
        const valVoucher = isLocked ? savedRow.jml_voucher : 0;
        const valAbsen = isLocked ? savedRow.status_absen : "";
        const valOmset = isLocked ? formatCurrency(savedRow.omset_bruto) : 0; // Format tampilan
        const valWajib = isLocked ? formatRupiahVal(savedRow.potongan_simpanan_wajib) : 0;
        const valSukarela = isLocked ? formatRupiahVal(savedRow.setoran_simpanan_sukarela) : 0;
        const valKet = isLocked ? savedRow.keterangan : "";

        // Style
        const disabledAttr = isLocked ? 'disabled' : '';
        // Ubah background input disabled agar lebih terbaca (putih tapi teks abu tua)
        const disabledClass = isLocked ? 'bg-slate-100 text-slate-600 font-medium' : ''; 
        const bgClass = isLocked ? 'bg-green-50' : 'hover:bg-slate-50';
        
        // Badge Penanggung Jawab jika locked
        let badge = `<span class="text-sm text-slate-600">${i+1}</span>`;
        if(isLocked) {
            badge = `
            <div class="flex flex-col items-center gap-1">
                <span class="text-[10px] font-bold text-green-700 bg-white border border-green-200 px-2 py-0.5 rounded shadow-sm">SUDAH INPUT</span>
                <span class="text-[9px] text-slate-500">Oleh: ${savedRow.penanggung_jawab || '-'}</span>
            </div>`;
        }

        // Generate Options Outlet
        let outOpts = outletList.map(o => `<option value="${o.id_outlet}" ${o.id_outlet == valOutlet ? 'selected' : ''}>${o.nama_outlet}</option>`).join('');
        
        // Generate Options Absen
        let absOpts = `<option value="">- Absen -</option>` + ABSEN_OPTIONS.map(a => `<option value="${a}" ${a == valAbsen ? 'selected' : ''}>${a}</option>`).join('');

        const tr = document.createElement("tr");
        tr.className = `${bgClass} border-b border-slate-200 transition-colors`;
        
        tr.innerHTML = `
            <td class="p-2 text-center border-r align-middle">${badge}</td>
            <td class="p-2 border-r text-sm text-slate-600 align-middle">
                <span class="font-bold text-slate-800">${emp.nama_panggung}</span>
                <input type="hidden" name="id_karyawan[]" value="${emp.id_karyawan}" ${disabledAttr}>
            </td>
            <td class="p-1 border-r align-middle">
                <select name="id_outlet[]" class="w-full text-sm border-slate-300 rounded p-1 text-slate-700 disabled:border-none ${disabledClass}" ${disabledAttr}>${outOpts}</select>
            </td>
            <td class="p-1 border-r align-middle">
                <input type="number" name="jml_voucher[]" min="0" value="${valVoucher}" class="w-full text-center font-bold text-sky-700 border-slate-300 rounded p-1 inp-voucher disabled:border-none ${disabledClass}" data-idx="${i}" ${disabledAttr}>
            </td>
            <td class="p-1 border-r align-middle">
                <select name="status_absen[]" class="w-full text-sm border-slate-300 rounded p-1 inp-absen text-slate-700 disabled:border-none ${disabledClass}" data-idx="${i}" ${disabledAttr}>${absOpts}</select>
            </td>
            <td class="p-1 border-r bg-slate-50 align-middle">
                <input type="text" name="omset[]" readonly value="${valOmset}" class="w-full text-right bg-transparent border-none font-medium inp-omset text-slate-600" data-idx="${i}">
            </td>
            <td class="p-1 border-r align-middle">
                <input type="text" name="wajib[]" value="${valWajib}" class="w-full text-right border-slate-300 rounded p-1 text-slate-700 inp-wajib disabled:border-none ${disabledClass}" data-idx="${i}" onkeyup="formatRupiah(this)" ${disabledAttr}>
                <div class="text-[10px] text-red-600 font-bold mt-1 hidden err-wajib" data-idx="${i}">Max: Rp 0</div>
            </td>
            <td class="p-1 border-r align-middle">
                <input type="text" name="sukarela[]" value="${valSukarela}" class="w-full text-right border-slate-300 rounded p-1 text-slate-700 disabled:border-none ${disabledClass}" onkeyup="formatRupiah(this)" ${disabledAttr}>
            </td>
            <td class="p-1 border-r align-middle">
                <input type="text" name="keterangan[]" value="${valKet}" placeholder="..." class="w-full text-sm border-slate-300 rounded p-1 text-slate-700 disabled:border-none ${disabledClass}" ${disabledAttr}>
            </td>
        `;
        tbody.appendChild(tr);
    });

    attachBulkListeners();
}

// Helper kecil untuk format rupiah di value input (tanpa Rp)
function formatRupiahVal(val) {
    if(!val) return 0;
    return parseInt(val).toLocaleString("id-ID");
}

function attachBulkListeners() {
    document.querySelectorAll(".inp-voucher").forEach(inp => {
        inp.addEventListener("input", function() {
            const idx = this.dataset.idx;
            const val = parseInt(this.value) || 0;
            const omsetEl = document.querySelector(`.inp-omset[data-idx="${idx}"]`);
            const absenEl = document.querySelector(`.inp-absen[data-idx="${idx}"]`);
            omsetEl.value = formatNumber(val * HARGA_VOUCHER);
            if(val > 0) { absenEl.value = ""; absenEl.disabled = true; absenEl.classList.add("bg-slate-100","text-slate-400"); }
            else { absenEl.disabled = false; absenEl.classList.remove("bg-slate-100","text-slate-400"); }
            validateWajib(idx);
        });
    });
    document.querySelectorAll(".inp-wajib").forEach(inp => {
        inp.addEventListener("keyup", function() { validateWajib(this.dataset.idx); });
    });
}

function validateWajib(idx) {
    const omsetVal = parseMoney(document.querySelector(`.inp-omset[data-idx="${idx}"]`).value);
    const wajibInput = document.querySelector(`.inp-wajib[data-idx="${idx}"]`);
    const wajibVal = parseMoney(wajibInput.value);
    const errEl = document.querySelector(`.err-wajib[data-idx="${idx}"]`);
    const maxVal = omsetVal * 0.8;
    if(wajibVal > maxVal) {
        wajibInput.classList.add('border-red-500','text-red-600'); wajibInput.classList.remove('border-slate-300');
        errEl.textContent = `Max: ${formatNumber(maxVal)}`; errEl.classList.remove('hidden');
    } else {
        wajibInput.classList.remove('border-red-500','text-red-600'); wajibInput.classList.add('border-slate-300');
        errEl.classList.add('hidden');
    }
}

// ============================================
// REVISI LOGIKA SIMPAN (PARTIAL SAVE / CICIL)
// ============================================
async function handleBulkSubmit(e) {
    e.preventDefault();
    const date = document.getElementById("bulkDate").value;
    const pj = document.getElementById("bulkPJ").value;
    
    if(!date) return showToast("Pilih Tanggal!", "error");
    
    const rows = document.querySelectorAll("#bulkTableBody tr");
    let payload = []; 
    let errorMsg = "";

    rows.forEach((row, i) => {
        // 1. Skip Baris yang Terkunci (Sudah Diinput Admin Lain)
        const isLocked = row.querySelector('input[name="id_karyawan[]"]').disabled;
        if(isLocked) return;

        // Ambil Value
        const voucher = parseInt(row.querySelector('input[name="jml_voucher[]"]').value) || 0;
        const absenSelect = row.querySelector('select[name="status_absen[]"]');
        const absen = absenSelect.value;
        
        const wajibInput = row.querySelector('input[name="wajib[]"]');
        const wajib = parseMoney(wajibInput.value);
        const omset = parseMoney(row.querySelector('input[name="omset[]"]').value);
        
        // ---------------------------------------------------------
        // PERUBAHAN UTAMA DI SINI (LOGIKA CICIL INPUT)
        // ---------------------------------------------------------
        
        // Case A: Baris Kosong Melompong (Voucher 0 & Status Kosong)
        // -> SKIP SAJA (Jangan dianggap error, biarkan admin 2 yang isi nanti)
        if (voucher === 0 && absen === "") {
            // Hapus merah jika ada sisa validasi sebelumnya
            absenSelect.classList.remove("border-red-500");
            return; 
        }

        // Case B: Validasi Data Aneh (Misal: Voucher ada tapi Status Kosong)
        // Ini tetap harus dicegah
        /* (Opsional: Sebenarnya di UI sudah otomatis set 'Hadir' kalau voucher > 0, 
           tapi untuk keamanan ganda boleh dicek) */
        
        // Case C: Validasi Potongan Wajib (Max 80%)
        if (wajib > omset * 0.8) {
            errorMsg = `Baris ${i+1}: Potongan Wajib melebihi 80% Omset!`;
            wajibInput.classList.add("border-red-500");
        } else {
            wajibInput.classList.remove("border-red-500");
        }

        // Case D: Data Valid -> Masukkan ke Payload untuk Disimpan
        payload.push({
            id_karyawan: row.querySelector('input[name="id_karyawan[]"]').value,
            id_outlet: row.querySelector('select[name="id_outlet[]"]').value,
            tanggal_laporan: date,
            jml_voucher: voucher,
            omset_bruto: omset,
            potongan_simpanan_wajib: wajib,
            setoran_simpanan_sukarela: parseMoney(row.querySelector('input[name="sukarela[]"]').value),
            status_absen: (voucher > 0 && absen === "") ? 'Hadir' : absen, // Auto Hadir jika voucher > 0 tapi lupa pilih
            keterangan: row.querySelector('input[name="keterangan[]"]').value,
            penanggung_jawab: pj
        });
    });

    // Cek Hasil Akhir
    if (errorMsg) return showToast(errorMsg, "error");
    
    // Jika tidak ada satupun data yang diisi (Admin cuma buka modal lalu klik simpan kosong)
    if (payload.length === 0) return showToast("Tidak ada data baru yang diisi!", "info");

    // Kirim ke Server
    try {
        const res = await fetch('api/transaksi/laporan/create.php', { 
            method: 'POST', 
            body: JSON.stringify({data: payload}) 
        });
        const result = await res.json();
        
        if(result.status === 'success') { 
            showToast(`Berhasil menyimpan ${payload.length} data laporan!`, "success"); 
            closeModalAdd(); 
            fetchReports(); 
        } else { 
            showToast(result.message, "error"); 
        }
    } catch(err) { 
        showToast("Gagal menghubungi server", "error"); 
    }
}

function validateEditWajib() {
    const omset=parseMoney(document.getElementById("edit_omset").value);
    const inp=document.getElementById("edit_wajib");
    const val=parseMoney(inp.value);
    const err=document.getElementById("edit_err_wajib");
    const btn=document.getElementById("btnUpdateEdit");
    if(val>omset*0.8){
        inp.classList.add("border-red-500"); err.textContent=`Max: ${formatNumber(omset*0.8)}`; err.classList.remove("hidden"); btn.disabled=true;
    }else{
        inp.classList.remove("border-red-500"); err.classList.add("hidden"); btn.disabled=false;
    }
}
function closeModalAdd() { document.getElementById("modalAddBulk").classList.add("hidden"); }
function closeModalEdit() { document.getElementById("modalEditSingle").classList.add("hidden"); }
function editReport(id) {
    const r=reports.find(x=>x.id_laporan===id); if(!r)return;
    document.getElementById("edit_id_laporan").value=r.id_laporan;
    document.getElementById("edit_id_karyawan").value=r.id_karyawan;
    document.getElementById("edit_nama_karyawan").value=r.nama_karyawan;
    document.getElementById("edit_tanggal").value=r.tanggal_laporan;
    document.getElementById("edit_outlet").innerHTML=outletList.map(o=>`<option value="${o.id_outlet}">${o.nama_outlet}</option>`).join('');
    document.getElementById("edit_outlet").value=r.id_outlet;
    document.getElementById("edit_voucher").value=r.jml_voucher;
    document.getElementById("edit_omset").value=formatNumber(r.omset_bruto);
    document.getElementById("edit_status_absen").value=r.status_absen||"";
    document.getElementById("edit_wajib").value=formatNumber(r.potongan_simpanan_wajib);
    document.getElementById("edit_sukarela").value=formatNumber(r.setoran_simpanan_sukarela);
    document.getElementById("edit_keterangan").value=r.keterangan||"";
    
    const pjSel = document.getElementById("edit_pj");
    if(currentUser.level === 'Owner') {
        pjSel.innerHTML = userPJ.map(u => `<option value="${u.username}">${u.username}</option>`).join('');
        pjSel.value = r.penanggung_jawab; pjSel.disabled = false;
    } else {
        pjSel.innerHTML = `<option value="${r.penanggung_jawab}">${r.penanggung_jawab}</option>`;
        pjSel.disabled = true;
    }
    document.getElementById("modalEditSingle").classList.remove("hidden");
}
async function handleEditSubmit(e) {
    e.preventDefault();
    const payload = {
        id_laporan: document.getElementById("edit_id_laporan").value,
        id_karyawan: document.getElementById("edit_id_karyawan").value,
        id_outlet: document.getElementById("edit_outlet").value,
        tanggal_laporan: document.getElementById("edit_tanggal").value,
        jml_voucher: parseInt(document.getElementById("edit_voucher").value),
        omset_bruto: parseMoney(document.getElementById("edit_omset").value),
        potongan_simpanan_wajib: parseMoney(document.getElementById("edit_wajib").value),
        setoran_simpanan_sukarela: parseMoney(document.getElementById("edit_sukarela").value),
        status_absen: document.getElementById("edit_status_absen").value,
        keterangan: document.getElementById("edit_keterangan").value,
        penanggung_jawab: document.getElementById("edit_pj").value
    };
    try {
        const res = await fetch('api/transaksi/laporan/update.php', { method:'POST', body: JSON.stringify(payload) });
        const result = await res.json();
        if(result.status === 'success') { showToast("Data diupdate!", "success"); closeModalEdit(); fetchReports(); } 
        else { showToast(result.message, "error"); }
    } catch(err) { showToast("Error Server", "error"); }
}
function deleteReport(id) {
    showConfirmModal("Konfirmasi Hapus", "Yakin hapus?", async () => {
        try {
            const res = await fetch('api/transaksi/laporan/delete.php', { method:'POST', body: JSON.stringify({id_laporan: id})});
            const result = await res.json();
            if(result.status==='success') { showToast("Terhapus!", "success"); fetchReports(); } else showToast(result.message, "error");
        } catch(e) { showToast("Error Server", "error"); }
    });
}

function updateSummary(){document.getElementById("totalCount").textContent=reports.length;document.getElementById("totalOmset").textContent=formatCurrency(reports.reduce((a,b)=>a+parseFloat(b.omset_bruto),0));document.getElementById("totalVoucher").textContent=formatNumber(reports.reduce((a,b)=>a+parseInt(b.jml_voucher),0));}
function applyQuickFilter(){activeFilters.outlet=$("#quickFilterOutlet").val();activeFilters.karyawan=$("#quickFilterKaryawan").val();currentPage=1;applyFiltersAndSort();renderTable();if(activeFilters.outlet||activeFilters.karyawan||activeFilters.tanggalMulai)showToast("Filter diterapkan!");}
function resetQuickFilter(){activeFilters={outlet:"",karyawan:"",tanggalMulai:"",tanggalAkhir:""};$("#quickFilterOutlet").val(null).trigger("change");$("#quickFilterKaryawan").val(null).trigger("change");$("#quickFilterTanggalRange").val("");searchQuery="";document.getElementById("searchInput").value="";currentPage=1;applyFiltersAndSort();renderTable();showToast("Filter direset","info");}
function applyFiltersAndSort(){filteredReports=reports.filter(r=>{if(searchQuery){const q=searchQuery.toLowerCase();if(!r.nama_karyawan.toLowerCase().includes(q)&&!r.nama_outlet.toLowerCase().includes(q))return false;}if(activeFilters.outlet&&r.id_outlet!==activeFilters.outlet)return false;if(activeFilters.karyawan&&r.id_karyawan!==activeFilters.karyawan)return false;if(activeFilters.tanggalMulai){const d=new Date(r.tanggal_laporan).setHours(0,0,0,0);if(d<new Date(activeFilters.tanggalMulai)||d>new Date(activeFilters.tanggalAkhir))return false;}return true;});filteredReports.sort((a,b)=>{let vA=a[sortField],vB=b[sortField];if(sortField==='tanggal_laporan')return sortDirection==='asc'?new Date(vA)-new Date(vB):new Date(vB)-new Date(vA);if(['jml_voucher','omset_bruto'].includes(sortField))return sortDirection==='asc'?parseFloat(vA)-parseFloat(vB):parseFloat(vB)-parseFloat(vA);return sortDirection==='asc'?(vA>vB?1:-1):(vA<vB?1:-1);});}
function handleSort(e){const th=e.target.closest('th');if(!th||!th.dataset.sort)return;const f=th.dataset.sort;if(sortField===f)sortDirection=sortDirection==='asc'?'desc':'asc';else{sortField=f;sortDirection='asc';}applyFiltersAndSort();renderTable();}
window.changePage=(p)=>{currentPage=p;renderTable();};

// REVISI PAGINATION MAX 5 TOMBOL
function renderTable() {
    const tbody = document.getElementById("tableBody");
    const start = (currentPage-1)*itemsPerPage;
    const paginated = filteredReports.slice(start, start+itemsPerPage);
    if(paginated.length===0) { document.getElementById("emptyState").classList.remove("hidden"); document.getElementById("tableContainer").classList.add("hidden"); document.getElementById("noResultsState").classList.add("hidden"); }
    else {
        document.getElementById("emptyState").classList.add("hidden"); document.getElementById("tableContainer").classList.remove("hidden");
        tbody.innerHTML = paginated.map((r, i) => `
            <tr class="border-b hover:bg-slate-50">
                <td class="text-center py-3 text-slate-600 text-sm">${start+i+1}</td>
                <td class="py-3 px-4 text-slate-800 text-sm font-semibold">${formatDate(r.tanggal_laporan)}</td>
                <td class="py-3 px-4 text-slate-800 text-sm"><div class="font-medium">${r.nama_karyawan}</div><div class="text-xs text-slate-500">${r.id_karyawan}</div></td>
                <td class="py-3 px-4 text-slate-800 text-sm"><div class="font-medium">${r.nama_outlet}</div></td>
                <td class="text-right py-3 px-4 text-slate-800 text-sm font-semibold">${formatNumber(r.jml_voucher)}</td>
                <td class="text-right py-3 px-4 text-green-600 text-sm font-bold">${formatCurrency(r.omset_bruto)}</td>
                <td class="text-center py-3 px-4 text-slate-800 text-sm">${r.jml_voucher>0 ? '<span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded font-bold">Hadir</span>' : `<span class="px-2 py-1 bg-red-100 text-red-800 text-xs rounded font-bold">${r.status_absen || '-'}</span>`}</td>
                <td class="text-center py-3 px-4"><div class="flex justify-center gap-2"><button onclick="editReport('${r.id_laporan}')" class="p-2 bg-sky-100 hover:bg-sky-200 text-sky-600 rounded-lg"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg></button><button onclick="deleteReport('${r.id_laporan}')" class="p-2 bg-red-100 hover:bg-red-200 text-red-600 rounded-lg"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg></button></div></td>
            </tr>
        `).join("");
        renderPagination();
    }
}

function renderPagination() {
    const totalPages = Math.ceil(filteredReports.length / itemsPerPage);
    const container = document.getElementById("paginationContainer");
    const btnContainer = document.getElementById("paginationButtons");
    if(totalPages <= 1) { container.classList.add("hidden"); return; }
    container.classList.remove("hidden");
    document.getElementById("paginationInfo").textContent = `Menampilkan page ${currentPage} dari ${totalPages}`;
    
    let html = '';
    let start = Math.max(1, currentPage - 2);
    let end = Math.min(totalPages, currentPage + 2);
    if(currentPage <= 3) end = Math.min(5, totalPages);
    if(currentPage >= totalPages - 2) start = Math.max(1, totalPages - 4);

    if(start > 1) html += `<button onclick="changePage(1)" class="px-3 py-1 rounded bg-slate-200 mx-1">1</button><span class="mx-1">...</span>`;
    for(let i=start; i<=end; i++) html += `<button onclick="changePage(${i})" class="px-3 py-1 rounded ${i===currentPage?'bg-sky-600 text-white':'bg-slate-200 hover:bg-slate-300'} mx-1">${i}</button>`;
    if(end < totalPages) html += `<span class="mx-1">...</span><button onclick="changePage(${totalPages})" class="px-3 py-1 rounded bg-slate-200 mx-1">${totalPages}</button>`;
    
    btnContainer.innerHTML = html;
}

document.addEventListener("DOMContentLoaded", init);
</script>