<style>
@keyframes slideDown {
  from {
    max-height: 0;
    opacity: 0;
    transform: translateY(-10px);
  }
  to {
    max-height: 100px;
    opacity: 1;
    transform: translateY(0);
  }
}

@keyframes slideUp {
  from {
    max-height: 100px;
    opacity: 1;
    transform: translateY(0);
  }
  to {
    max-height: 0;
    opacity: 0;
    transform: translateY(-10px);
  }
}

.alert-enter {
  animation: slideDown 0.3s ease-out forwards;
}

.alert-exit {
  animation: slideUp 0.3s ease-out forwards;
}

.select2-container--default .select2-selection--single {
  height: 42px;
  border: 1px solid #cbd5e1;
  border-radius: 0.5rem;
  padding: 0.5rem 1rem;
  display: flex;
  align-items: center;
}

.select2-container--default
  .select2-selection--single
  .select2-selection__rendered {
  line-height: 26px;
  padding-left: 0;
  color: #1e293b;
}

.select2-container--default
  .select2-selection--single
  .select2-selection__arrow {
  height: 40px;
  right: 10px;
}

.select2-container--default.select2-container--focus
  .select2-selection--single {
  border-color: #0ea5e9;
  outline: none;
  box-shadow: 0 0 0 2px rgba(14, 165, 233, 0.2);
}

.select2-dropdown {
  border: 1px solid #cbd5e1;
  border-radius: 0.5rem;
  box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
}

.select2-container--default
  .select2-results__option--highlighted[aria-selected] {
  background-color: #0ea5e9;
}

.select2-container--default .select2-search--dropdown .select2-search__field {
  border: 1px solid #cbd5e1;
  border-radius: 0.375rem;
  padding: 0.5rem;
}

.select2-container {
  width: 100% !important;
}
</style>
<!-- Main Container -->
<!-- Summary Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
  <div class="bg-white rounded-lg shadow-sm p-6">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-slate-600 text-sm mb-2">Total Rekap</p>
        <p id="totalCount" class="text-3xl font-bold text-slate-800">0</p>
      </div>
      <div class="w-12 h-12 bg-purple-600 rounded-lg flex items-center justify-center">
        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewbox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
        </svg>
      </div>
    </div>
  </div>
  <div class="bg-white rounded-lg shadow-sm p-6">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-slate-600 text-sm mb-2">Total Omset</p>
        <p id="totalOmset" class="text-2xl font-bold text-slate-800">Rp 0</p>
      </div>
      <div class="w-12 h-12 bg-green-500 rounded-lg flex items-center justify-center">
        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewbox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
      </div>
    </div>
  </div>
  <div class="bg-white rounded-lg shadow-sm p-6">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-slate-600 text-sm mb-2">Rata-rata Omset</p>
        <p id="avgOmset" class="text-2xl font-bold text-slate-800">Rp 0</p>
      </div>
      <div class="w-12 h-12 bg-blue-500 rounded-lg flex items-center justify-center">
        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewbox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
        </svg>
      </div>
    </div>
  </div>
  <div class="bg-white rounded-lg shadow-sm p-6">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-slate-600 text-sm mb-2">Outlet Aktif</p>
        <p id="totalOutlet" class="text-3xl font-bold text-slate-800">0</p>
      </div>
      <div class="w-12 h-12 bg-orange-500 rounded-lg flex items-center justify-center">
        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewbox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
        </svg>
      </div>
    </div>
  </div>
</div><!-- Filter Section -->
<div class="bg-white rounded-lg shadow-sm p-6 mb-6">
  <h2 class="text-xl font-bold text-slate-800 mb-4">Filter Data</h2>
  <div class="flex flex-col lg:flex-row gap-4 items-end">
    <div class="flex-1 w-full"><label for="quickFilterKota" class="block mb-2 font-medium text-slate-800 text-sm">Filter
        Kota</label> <select id="quickFilterKota"
        class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 text-slate-800">
        <option value="">Semua Kota</option>
      </select>
    </div>
    <div class="flex-1 w-full"><label for="dateRangePicker" class="block mb-2 font-medium text-slate-800 text-sm">Filter
        Periode</label> <input type="text" id="dateRangePicker" placeholder="Pilih rentang tanggal"
        class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 text-slate-800"
        readonly>
    </div>
    <div class="flex gap-2"><button id="applyQuickFilterBtn"
        class="px-6 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg font-medium transition-colors whitespace-nowrap">
        Terapkan Filter </button> <button id="resetQuickFilterBtn"
        class="px-6 py-2 bg-slate-200 hover:bg-slate-300 text-slate-800 rounded-lg font-medium transition-colors whitespace-nowrap">
        Reset </button>
    </div>
  </div>
</div><!-- Main Content Card -->
<div class="bg-white rounded-lg shadow-sm p-6"><!-- Table Title & Export Button -->
  <div class="mb-4 flex items-center justify-between">
    <h2 class="text-2xl font-bold text-slate-800">Daftar Laporan Omset</h2><button id="exportBtn" onclick="exportData()"
      class="px-6 py-3 bg-green-600 hover:bg-green-700 text-white rounded-lg font-semibold transition-all flex items-center gap-2 shadow-sm hover:shadow-md">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewbox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
          d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
      </svg> Export CSV </button>
  </div><!-- Empty State -->
  <div id="emptyState" class="text-center py-16 hidden">
    <svg class="w-24 h-24 mx-auto mb-4 text-slate-400" fill="none" stroke="currentColor" viewbox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
        d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
    </svg>
    <h3 class="text-xl font-semibold text-slate-800 mb-2">Belum Ada Data</h3>
    <p class="text-slate-600">Belum ada rekap omset tersedia</p>
  </div><!-- No Results State -->
  <div id="noResultsState" class="text-center py-16 hidden">
    <svg class="w-24 h-24 mx-auto mb-4 text-slate-400" fill="none" stroke="currentColor" viewbox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
    </svg>
    <h3 class="text-xl font-semibold text-slate-800 mb-2">Data Tidak Ditemukan</h3>
    <p class="text-slate-600 mb-6">Tidak ada rekap omset yang sesuai dengan filter atau pencarian Anda</p><button
      id="clearFiltersBtn" class="px-6 py-3 bg-purple-600 hover:bg-purple-700 text-white rounded-lg font-medium">
      Reset Filter &amp; Pencarian </button>
  </div><!-- Cards Grid -->
  <div id="cardsContainer" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <!-- Cards will be inserted here -->
  </div><!-- Pagination -->
  <div id="paginationContainer" class="flex items-center justify-between mt-6 hidden">
    <p id="paginationInfo" class="text-slate-600 text-sm"></p>
    <div id="paginationButtons" class="flex gap-2"><!-- Pagination buttons will be inserted here -->
    </div>
  </div>
</div>
<!-- Modal Detail -->
<div id="modalDetail"
  class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden backdrop-blur-sm">
  <div class="bg-white rounded-2xl shadow-2xl w-full max-w-5xl mx-4 max-h-[90vh] overflow-y-auto">
    <div class="bg-gradient-to-r from-purple-600 to-purple-700 px-6 py-5 rounded-t-2xl">
      <div class="flex items-center justify-between">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 bg-white bg-opacity-20 rounded-lg flex items-center justify-center">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewbox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
            </svg>
          </div>
          <h2 id="modalDetailTitle" class="text-2xl font-bold text-white">Detail Rekap Omset</h2>
        </div><button onclick="closeDetailModal()"
          class="text-white hover:bg-white hover:bg-opacity-20 rounded-lg p-2 transition-colors">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewbox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg></button>
      </div>
    </div>
    <div id="modalDetailContent" class="px-6 py-6"><!-- Detail content will be inserted here -->
    </div>
  </div>
</div><!-- Modal Form -->
<div id="modalBackdrop"
  class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden backdrop-blur-sm">
  <div class="bg-white rounded-2xl shadow-2xl w-full max-w-4xl mx-4 max-h-[90vh] overflow-y-auto">
    <div class="bg-gradient-to-r from-purple-600 to-purple-700 px-6 py-5 rounded-t-2xl">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 bg-white bg-opacity-20 rounded-lg flex items-center justify-center">
          <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewbox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
          </svg>
        </div>
        <h2 id="modalTitle" class="text-2xl font-bold text-white">Tambah Rekap Omset</h2>
      </div>
    </div>
    <form id="omsetForm" class="px-6 py-6">
      <div class="space-y-5"><!-- ID Rekap (Auto-generated, Read-only) -->
        <div><label for="id_rekap" class="block mb-2 font-semibold text-slate-700 text-sm">ID Rekap</label> <input
            type="text" id="id_rekap" readonly placeholder="Otomatis dibuat oleh sistem"
            class="w-full px-4 py-3 border-2 border-slate-200 rounded-xl bg-slate-50 text-slate-500 cursor-not-allowed">
        </div><!-- Grid 2 Kolom -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5"><!-- Outlet -->
          <div><label for="id_outlet" class="block mb-2 font-semibold text-slate-700 text-sm">Outlet *</label> <select
              id="id_outlet" required
              class="w-full px-4 py-3 border-2 border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent text-slate-800">
              <option value="">Pilih Outlet</option>
            </select>
          </div><!-- Total Omset -->
          <div><label for="total_omset" class="block mb-2 font-semibold text-slate-700 text-sm">Total Omset *</label>
            <div class="relative"><span class="absolute left-4 top-3.5 text-slate-500 font-semibold">Rp</span> <input
                type="text" id="total_omset" required placeholder="0"
                class="w-full pl-12 pr-4 py-3 border-2 border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent text-slate-800">
            </div>
          </div><!-- Periode Bulan -->
          <div><label for="periode_bulan" class="block mb-2 font-semibold text-slate-700 text-sm">Periode Bulan
              *</label> <select id="periode_bulan" required
              class="w-full px-4 py-3 border-2 border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent text-slate-800">
              <option value="">Pilih Bulan</option>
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
          </div><!-- Periode Tahun -->
          <div><label for="periode_tahun" class="block mb-2 font-semibold text-slate-700 text-sm">Periode Tahun
              *</label> <input type="number" id="periode_tahun" required min="2020" max="2030" placeholder="2025"
              class="w-full px-4 py-3 border-2 border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent text-slate-800">
          </div>
        </div><!-- Informasi Waktu (Hanya tampil saat Edit) -->
        <div id="timestampInfo" class="hidden bg-purple-50 border-2 border-purple-200 rounded-xl p-4">
          <h4 class="font-semibold text-purple-800 mb-3 flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewbox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg> Informasi Waktu
          </h4>
          <div class="grid grid-cols-1 md:grid-cols-1 gap-3">
            <div>
              <p class="text-xs text-purple-600 font-medium mb-1">Dibuat Kapan</p>
              <p id="dibuatKapan" class="text-sm text-purple-900 font-semibold">-</p>
            </div>
          </div>
        </div>
      </div>
      <div class="flex justify-end gap-3 mt-8 pt-6 border-t border-slate-200"><button type="button" id="cancelBtn"
          class="px-6 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl font-semibold transition-all">
          Batal </button> <button type="submit" id="submitBtn"
          class="px-6 py-3 bg-gradient-to-r from-purple-600 to-purple-700 hover:from-purple-700 hover:to-purple-800 text-white rounded-xl font-semibold transition-all flex items-center gap-2">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewbox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
          </svg> Simpan </button>
      </div>
    </form>
  </div>
</div><!-- Confirmation Modal -->
<div id="confirmModal"
  class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden backdrop-blur-sm">
  <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md mx-4 overflow-hidden">
    <div class="bg-gradient-to-r from-red-500 to-red-600 px-6 py-5">
      <div class="flex items-center gap-3">
        <div class="w-12 h-12 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
          <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewbox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
          </svg>
        </div>
        <h3 id="confirmTitle" class="text-xl font-bold text-white">Konfirmasi</h3>
      </div>
    </div>
    <div class="px-6 py-6">
      <p id="confirmMessage" class="text-slate-700 text-base leading-relaxed"></p>
    </div>
    <div class="flex justify-end gap-3 px-6 pb-6"><button id="confirmCancelBtn"
        class="px-6 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl font-semibold transition-all"> Batal
      </button> <button id="confirmActionBtn"
        class="px-6 py-3 bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white rounded-xl font-semibold transition-all flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewbox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
        </svg> Hapus </button>
    </div>
  </div>
</div>
<script>
// ============================================
// 1. VARIABEL GLOBAL & KONFIGURASI
// ============================================
let omsetData = [];
let filteredOmset = [];
let currentPage = 1;
const itemsPerPage = 9;
let searchQuery = "";

// Default Filter: Awal Bulan ini s.d Hari Ini
let activeFilters = {
  kota: "",
  outlet: "",
  startDate: moment().startOf('month').format('YYYY-MM-DD'),
  endDate: moment().format('YYYY-MM-DD')
};

let outletList = [];
let kotaList = [];

// ============================================
// 2. INISIALISASI
// ============================================
function init() {
  console.log("🚀 Memulai Laporan Omset...");

  // Load Outlet & Kota
  fetchOutletList().then(() => {
      // Load Data Rekap
      fetchOmsetData();
  });

  initializePlugins();
  attachEventListeners();
}

// ============================================
// 3. FETCH DATA (API)
// ============================================

async function fetchOutletList() {
    try {
        const response = await fetch('api/transaksi/rekap/get_outlet.php');
        if (!response.ok) throw new Error("Gagal load outlet");
        outletList = await response.json();
        
        // Ambil kota unik
        kotaList = [...new Set(outletList.map(o => o.kota).filter(k => k))].sort();
        populateDropdowns();
    } catch (error) {
        console.error("Gagal load outlet:", error);
    }
}

async function fetchOmsetData() {
    try {
        const params = new URLSearchParams({
            start_date: activeFilters.startDate,
            end_date: activeFilters.endDate,
            kota: activeFilters.kota,
            id_outlet: activeFilters.outlet
        });

        const response = await fetch(`api/transaksi/rekap/read.php?${params.toString()}`);
        const result = await response.json();

        if (result.status && result.status === 'error') throw new Error(result.message);

        omsetData = result.data || result;
        console.log("✅ Data Rekap dimuat:", omsetData.length);

        // Reset Search
        searchQuery = "";
        if(document.getElementById("searchInput")) document.getElementById("searchInput").value = "";
        
        applySearch();
        renderCards();
        updateSummary();
        
    } catch (error) {
        console.error("Error:", error);
        showToast("Gagal memuat data: " + error.message, "error");
    }
}

// ============================================
// 4. UI & RENDER DROPDOWN
// ============================================
function populateDropdowns() {
    // Perbaikan: ID Select di HTML kamu adalah 'quickFilterOutlet' dan 'quickFilterKota'
    // Tapi di script lama kamu pakai 'id_outlet' (itu untuk modal yang sudah dihapus)
    
    // Dropdown Outlet (Filter)
    const outletOpts = outletList.map(o => `<option value="${o.id_outlet}">${o.nama_outlet}</option>`).join("");
    // Cek apakah elemen ada (di HTML kamu tidak ada select outlet di filter, hanya kota & periode)
    // Jika kamu ingin menambahkan filter outlet, tambahkan <select id="quickFilterOutlet"> di HTML filter
    const filterOutlet = document.getElementById("quickFilterOutlet");
    if(filterOutlet) filterOutlet.innerHTML = '<option value="">Semua Outlet</option>' + outletOpts;

    // Dropdown Kota (Filter)
    const kotaOpts = kotaList.map(k => `<option value="${k}">${k}</option>`).join("");
    const filterKota = document.getElementById("quickFilterKota");
    if(filterKota) filterKota.innerHTML = '<option value="">Semua Kota</option>' + kotaOpts;
}

function initializePlugins() {
  $("#quickFilterKota").select2({ placeholder: "Semua Kota", allowClear: true });
  // $("#quickFilterOutlet").select2({ placeholder: "Semua Outlet", allowClear: true }); // Uncomment jika ada di HTML

  // Date Range Picker Setup
  // Di HTML kamu ID-nya 'dateRangePicker'
  $("#dateRangePicker").daterangepicker({
    startDate: moment().startOf('month'),
    endDate: moment(),
    locale: { cancelLabel: "Bersihkan", applyLabel: "Terapkan", format: "DD/MM/YYYY" }
  });

  // Set Tampilan Awal
  $("#dateRangePicker").val(
      moment().startOf('month').format('DD/MM/YYYY') + " - " + moment().format('DD/MM/YYYY')
  );

  $("#dateRangePicker").on("apply.daterangepicker", function (ev, picker) {
    $(this).val(picker.startDate.format("DD/MM/YYYY") + " - " + picker.endDate.format("DD/MM/YYYY"));
    // Tidak auto-fetch, tunggu tombol Terapkan Filter
  });
  
  $("#dateRangePicker").on("cancel.daterangepicker", function (ev, picker) {
      $(this).val("");
  });
}

// ============================================
// 6. EVENT LISTENERS
// ============================================
function attachEventListeners() {
  // Search (Client Side) - Di HTML kamu tidak ada ID 'searchInput', tapi ada di script lama
  // Jika ingin fitur search, pastikan ada input <input id="searchInput">
  const searchInput = document.getElementById("searchInput");
  if (searchInput) {
      searchInput.addEventListener("input", (e) => {
        searchQuery = e.target.value;
        currentPage = 1;
        applySearch();
        renderCards();
      });
  }

  // Filter Buttons
  const btnApply = document.getElementById("applyQuickFilterBtn");
  if (btnApply) btnApply.addEventListener("click", applyQuickFilter);

  const btnReset = document.getElementById("resetQuickFilterBtn");
  if (btnReset) btnReset.addEventListener("click", resetQuickFilter);
  
  const btnClear = document.getElementById("clearFiltersBtn"); // Tombol di empty state
  if (btnClear) btnClear.addEventListener("click", resetQuickFilter);

  // Export Button
  const btnExport = document.getElementById("exportBtn");
  if (btnExport) btnExport.addEventListener("click", exportData);
  
  // Close Detail Modal
  // document.getElementById("closeDetailBtn")... (logic ini ada di onclick HTML)
}

// ============================================
// 7. LOGIKA FILTER
// ============================================
function applyQuickFilter() {
  const kota = $("#quickFilterKota").val();
  // const outlet = $("#quickFilterOutlet").val(); // Jika ada
  
  // Ambil tanggal dari Daterangepicker object
  const drp = $("#dateRangePicker").data('daterangepicker');
  let start = "", end = "";
  
  // Cek jika input kosong (user clear tanggal)
  if($("#dateRangePicker").val() !== "") {
      start = drp.startDate.format('YYYY-MM-DD');
      end = drp.endDate.format('YYYY-MM-DD');
  }

  // Update State
  activeFilters.kota = kota || "";
  // activeFilters.outlet = outlet || "";
  activeFilters.startDate = start;
  activeFilters.endDate = end;

  // Fetch Data Baru
  currentPage = 1;
  fetchOmsetData(); 
  
  showToast("Filter sedang diterapkan...", "info");
}

function resetQuickFilter() {
  // Reset ke Default
  $("#quickFilterKota").val(null).trigger("change");
  
  const defaultStart = moment().startOf('month');
  const defaultEnd = moment();
  
  const drp = $("#dateRangePicker").data('daterangepicker');
  drp.setStartDate(defaultStart);
  drp.setEndDate(defaultEnd);
  $("#dateRangePicker").val(defaultStart.format('DD/MM/YYYY') + " - " + defaultEnd.format('DD/MM/YYYY'));

  activeFilters = {
      kota: "", 
      outlet: "", 
      startDate: defaultStart.format('YYYY-MM-DD'),
      endDate: defaultEnd.format('YYYY-MM-DD')
  };

  searchQuery = "";
  if(document.getElementById("searchInput")) document.getElementById("searchInput").value = "";

  fetchOmsetData();
  showToast("Filter dikembalikan ke default", "success");
}

function applySearch() {
    if (searchQuery) {
        const query = searchQuery.toLowerCase();
        filteredOmset = omsetData.filter(item => 
            (item.nama_outlet || "").toLowerCase().includes(query) || 
            (item.kota || "").toLowerCase().includes(query)
        );
    } else {
        filteredOmset = [...omsetData];
    }
}

// ============================================
// 8. RENDER CARD
// ============================================
function renderCards() {
  const cardsContainer = document.getElementById("cardsContainer");
  const emptyState = document.getElementById("emptyState");
  const noResultsState = document.getElementById("noResultsState");
  
  cardsContainer.classList.add("hidden");
  emptyState.classList.add("hidden");
  noResultsState.classList.add("hidden");
  document.getElementById("paginationContainer").classList.add("hidden");

  if (omsetData.length === 0 && !searchQuery && !activeFilters.kota) {
      // Ini kondisi jika DB kosong total (jarang terjadi kalau filter tanggal defaultnya ada data)
      emptyState.classList.remove("hidden");
      return;
  }

  if (filteredOmset.length === 0) {
      noResultsState.classList.remove("hidden");
      return;
  }

  cardsContainer.classList.remove("hidden");

  const totalPages = Math.ceil(filteredOmset.length / itemsPerPage);
  const startIndex = (currentPage - 1) * itemsPerPage;
  const endIndex = startIndex + itemsPerPage;
  const currentData = filteredOmset.slice(startIndex, endIndex);

  cardsContainer.innerHTML = currentData.map(item => `
    <div class="bg-white border-2 border-slate-200 rounded-xl shadow-sm hover:shadow-lg transition-all duration-300 overflow-hidden flex flex-col">
        <div class="bg-gradient-to-r from-purple-600 to-purple-700 px-5 py-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-100 text-xs font-medium mb-1">Outlet</p>
                    <p class="text-white text-lg font-bold truncate max-w-[180px]" title="${item.nama_outlet}">${item.nama_outlet}</p>
                    <p class="text-purple-200 text-xs flex items-center gap-1 mt-1">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        ${item.kota || '-'}
                    </p>
                </div>
                <div class="w-10 h-10 bg-white bg-opacity-20 rounded-lg flex items-center justify-center">
                     <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" /></svg>
                </div>
            </div>
        </div>
        
        <div class="p-5 space-y-4 flex-1">
            <div>
                <p class="text-xs text-slate-400 font-medium mb-1">Periode Laporan</p>
                <span class="inline-block px-2 py-1 text-xs font-semibold bg-purple-50 text-purple-700 rounded border border-purple-100">
                    ${item.periode}
                </span>
            </div>
            
            <div class="grid grid-cols-2 gap-3">
                <div class="bg-slate-50 p-3 rounded-lg border border-slate-100">
                    <p class="text-[10px] text-slate-500 uppercase font-bold">Voucher</p>
                    <p class="text-xl font-bold text-slate-700">${item.total_voucher}</p>
                </div>
                <div class="bg-green-50 p-3 rounded-lg border border-green-100">
                    <p class="text-[10px] text-green-600 uppercase font-bold">Omset</p>
                    <p class="text-sm font-bold text-green-700 truncate" title="${formatCurrency(item.total_omset)}">
                        ${formatCurrencySimple(item.total_omset)}
                    </p>
                </div>
            </div>
        </div>

        <div class="px-5 py-3 bg-slate-50 border-t border-slate-200 flex justify-between items-center">
            <span class="text-xs text-slate-500 font-medium">Total Pendapatan</span>
            <span class="text-sm font-bold text-blue-600">${formatCurrency(item.total_omset)}</span>
            </div>
    </div>
  `).join("");

  renderPagination(totalPages, startIndex, endIndex);
}

function renderPagination(totalPages, startIndex, endIndex) {
  const container = document.getElementById("paginationContainer");
  const buttons = document.getElementById("paginationButtons");
  const info = document.getElementById("paginationInfo");
  
  if(totalPages <= 1) {
      container.classList.add("hidden");
  } else {
      container.classList.remove("hidden");
      info.textContent = `Menampilkan ${startIndex + 1}-${Math.min(endIndex, filteredOmset.length)} dari ${filteredOmset.length} data`;
      
      let html = '';
      for(let i=1; i<=totalPages; i++) {
          let activeClass = (i === currentPage) ? 'bg-purple-600 text-white' : 'bg-slate-200 hover:bg-slate-300 text-slate-800';
          html += `<button onclick="changePage(${i})" class="px-4 py-2 rounded-lg font-medium transition-colors ${activeClass}">${i}</button>`;
      }
      buttons.innerHTML = html;
  }
}

function changePage(p) {
    currentPage = p;
    renderCards();
    window.scrollTo({ top: 0, behavior: "smooth" });
}

// ============================================
// 9. UTILS & EXPORT
// ============================================
function updateSummary() {
  const totalOmset = filteredOmset.reduce((sum, item) => sum + parseFloat(item.total_omset), 0);
  const avgOmset = filteredOmset.length > 0 ? totalOmset / filteredOmset.length : 0;
  const activeOutletCount = filteredOmset.filter(o => o.total_voucher > 0).length;

  document.getElementById("totalCount").textContent = filteredOmset.length;
  document.getElementById("totalOmset").textContent = formatCurrency(totalOmset);
  document.getElementById("avgOmset").textContent = formatCurrency(avgOmset);
  document.getElementById("totalOutlet").textContent = activeOutletCount;
}

function formatCurrency(value) { 
    return "Rp " + parseFloat(value).toLocaleString("id-ID"); 
}

function formatCurrencySimple(value) {
    if (value >= 1000000) {
        return "Rp " + (value / 1000000).toFixed(1) + " Jt";
    }
    return "Rp " + parseFloat(value).toLocaleString("id-ID");
}

function exportData() {
    if (filteredOmset.length === 0) { 
        showToast("Tidak ada data untuk diekspor!", "error"); 
        return; 
    }
    let csvContent = "data:text/csv;charset=utf-8,";
    csvContent += "Nama Outlet,Kota,Periode,Total Voucher,Total Omset\n";
    filteredOmset.forEach(function(row) {
        csvContent += `"${row.nama_outlet}","${row.kota}","${row.periode}",${row.total_voucher},${row.total_omset}\n`;
    });
    const encodedUri = encodeURI(csvContent);
    const link = document.createElement("a");
    link.setAttribute("href", encodedUri);
    link.setAttribute("download", "rekap_omset.csv");
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    showToast("Data berhasil diekspor!", "success");
}

function showToast(message, type = "success") {
  let container = document.getElementById("alertContainer");
  if (!container) {
    container = document.createElement("div");
    container.id = "alertContainer";
    container.className = "fixed top-5 right-5 z-[100] flex flex-col gap-3 w-full max-w-sm pointer-events-none";
    document.body.appendChild(container);
  }
  const id = `alert-${Date.now()}`;
  const bgColor = type === "success" ? "bg-green-50" : "bg-red-50";
  const textColor = type === "success" ? "text-green-800" : "text-red-800";
  const borderColor = type === "success" ? "border-green-500" : "border-red-500";
  
  const alert = document.createElement("div");
  alert.id = id;
  alert.className = `${bgColor} ${textColor} border-l-4 p-4 rounded shadow-lg pointer-events-auto`;
  alert.innerHTML = `<p class="font-medium text-sm">${message}</p>`;
  container.appendChild(alert);
  setTimeout(() => alert.remove(), 3000);
}

// Expose Global
window.changePage = changePage;
window.dismissAlert = (id) => document.getElementById(id)?.remove();
window.viewDetail = (id) => alert("Detail transaksi harian (Coming Soon)"); 

// START
document.addEventListener("DOMContentLoaded", init);
</script>