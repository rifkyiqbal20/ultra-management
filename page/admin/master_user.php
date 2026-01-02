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
  border-color: #8b5cf6;
  outline: none;
  box-shadow: 0 0 0 2px rgba(139, 92, 246, 0.2);
}

.select2-dropdown {
  border: 1px solid #cbd5e1;
  border-radius: 0.5rem;
  box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
}

.select2-container--default
  .select2-results__option--highlighted[aria-selected] {
  background-color: #8b5cf6;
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

<div id="alertContainer" class="fixed top-4 right-4 z-50 w-full max-w-md"><!-- Alerts will be inserted here -->
</div><!-- Main Container -->
<!-- Summary Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
  <div class="bg-white rounded-lg shadow-sm p-6">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-slate-600 text-sm mb-2">Total User</p>
        <p id="totalCount" class="text-3xl font-bold text-slate-800">0</p>
      </div>
      <div class="w-12 h-12 bg-violet-600 rounded-lg flex items-center justify-center">
        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewbox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
        </svg>
      </div>
    </div>
  </div>
  <div class="bg-white rounded-lg shadow-sm p-6">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-slate-600 text-sm mb-2">User Aktif</p>
        <p id="activeCount" class="text-3xl font-bold text-slate-800">0</p>
      </div>
      <div class="w-12 h-12 bg-green-500 rounded-lg flex items-center justify-center">
        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewbox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
        </svg>
      </div>
    </div>
  </div>
  <div class="bg-white rounded-lg shadow-sm p-6">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-slate-600 text-sm mb-2">User Nonaktif</p>
        <p id="inactiveCount" class="text-3xl font-bold text-slate-800">0</p>
      </div>
      <div class="w-12 h-12 bg-red-500 rounded-lg flex items-center justify-center">
        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewbox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
      </div>
    </div>
  </div>
  <div class="bg-white rounded-lg shadow-sm p-6">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-slate-600 text-sm mb-2">User Terbaru</p>
        <p id="latestUser" class="text-lg font-bold text-slate-800 truncate">-</p>
      </div>
      <div class="w-12 h-12 bg-amber-500 rounded-lg flex items-center justify-center">
        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewbox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
      </div>
    </div>
  </div>
</div><!-- Filter Section -->
<div class="bg-white rounded-lg shadow-sm p-6 mb-6">
  <h2 class="text-xl font-bold text-slate-800 mb-4">Filter Data</h2>
  <div class="flex flex-col lg:flex-row gap-4 items-end">
    <div class="flex-1 w-full"><label for="quickFilterLevel"
        class="block mb-2 font-medium text-slate-800 text-sm">Filter Level</label> <select id="quickFilterLevel"
        class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-violet-500 text-slate-800">
        <option value="">Semua Level</option>
        <option value="Super Admin">Super Admin</option>
        <option value="Admin">Admin</option>
        <option value="Manager">Manager</option>
        <option value="Staff">Karyawan</option>
      </select>
    </div>
    <div class="flex-1 w-full"><label for="quickFilterStatus"
        class="block mb-2 font-medium text-slate-800 text-sm">Filter Status</label> <select id="quickFilterStatus"
        class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-violet-500 text-slate-800">
        <option value="">Semua Status</option>
        <option value="1">Aktif</option>
        <option value="0">Nonaktif</option>
      </select>
    </div>
    <div class="flex-1 w-full"><label for="quickFilterTanggalRange"
        class="block mb-2 font-medium text-slate-800 text-sm">Rentang Tanggal Dibuat</label>
      <div class="relative"><input type="text" id="quickFilterTanggalRange" placeholder="Pilih rentang tanggal"
          class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-violet-500 text-slate-800">
        <svg class="w-5 h-5 absolute right-3 top-2.5 text-slate-400 pointer-events-none" fill="none"
          stroke="currentColor" viewbox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
        </svg>
      </div>
    </div>
    <div class="flex gap-2"><button id="applyQuickFilterBtn"
        class="px-6 py-2 bg-violet-600 hover:bg-violet-700 text-white rounded-lg font-medium transition-colors whitespace-nowrap">
        Terapkan Filter </button> <button id="resetQuickFilterBtn"
        class="px-6 py-2 bg-slate-200 hover:bg-slate-300 text-slate-800 rounded-lg font-medium transition-colors whitespace-nowrap">
        Reset </button>
    </div>
  </div>
</div><!-- Main Content Card -->
<div class="bg-white rounded-lg shadow-sm p-6"><!-- Table Title -->
  <div class="mb-4">
    <h2 class="text-2xl font-bold text-slate-800">Daftar User</h2>
  </div><!-- Action Buttons and Search -->
  <div class="flex flex-col lg:flex-row gap-4 items-start lg:items-center justify-between mb-6">
    <div class="flex flex-wrap gap-2"><button id="exportBtn"
        class="px-4 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg font-medium transition-colors flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewbox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
        </svg> Export </button>
    </div><!-- Search -->
    <div class="w-full lg:w-96">
      <div class="relative"><input type="text" id="searchInput" placeholder="Cari user..."
          class="w-full pl-10 pr-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-violet-500 text-slate-800">
        <svg class="w-5 h-5 absolute left-3 top-2.5 text-slate-400" fill="none" stroke="currentColor"
          viewbox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
        </svg>
      </div>
    </div>
  </div><!-- Empty State -->
  <div id="emptyState" class="text-center py-16 hidden">
    <svg class="w-24 h-24 mx-auto mb-4 text-slate-400" fill="none" stroke="currentColor" viewbox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
    </svg>
    <h3 class="text-xl font-semibold text-slate-800 mb-2">Belum Ada Data</h3>
    <p class="text-slate-600 mb-6">Mulai tambahkan user pertama Anda</p><button id="addFirstBtn"
      class="px-6 py-3 bg-violet-600 hover:bg-violet-700 text-white rounded-lg font-medium"> Tambah User </button>
  </div><!-- No Results State -->
  <div id="noResultsState" class="text-center py-16 hidden">
    <svg class="w-24 h-24 mx-auto mb-4 text-slate-400" fill="none" stroke="currentColor" viewbox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
    </svg>
    <h3 class="text-xl font-semibold text-slate-800 mb-2">Data Tidak Ditemukan</h3>
    <p class="text-slate-600 mb-6">Tidak ada user yang sesuai dengan filter atau pencarian Anda</p><button
      id="clearFiltersBtn" class="px-6 py-3 bg-violet-600 hover:bg-violet-700 text-white rounded-lg font-medium">
      Reset Filter &amp; Pencarian </button>
  </div><!-- Table -->
  <div id="tableContainer" class="overflow-x-auto">
    <table class="w-full min-w-full">
      <thead>
        <tr class="border-b-2 border-slate-200">
          <th class="text-center py-3 px-4 text-slate-800 font-semibold w-16">No</th>
          <th class="text-left py-3 px-4 text-slate-800 font-semibold cursor-pointer hover:bg-slate-50"
            data-sort="id_user">
            <div class="flex items-center gap-2">
              ID User
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" />
              </svg>
            </div>
          </th>
          <th class="text-left py-3 px-4 text-slate-800 font-semibold cursor-pointer hover:bg-slate-50"
            data-sort="username">
            <div class="flex items-center gap-2">
              Username
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" />
              </svg>
            </div>
          </th>
          <th class="text-left py-3 px-4 text-slate-800 font-semibold cursor-pointer hover:bg-slate-50"
            data-sort="nama_panggung">
            <div class="flex items-center gap-2">
              Nama Panggung
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" />
              </svg>
            </div>
          </th>
          <th class="text-left py-3 px-4 text-slate-800 font-semibold">ID Karyawan</th>
          <th class="text-left py-3 px-4 text-slate-800 font-semibold cursor-pointer hover:bg-slate-50"
            data-sort="level">
            <div class="flex items-center gap-2">
              Level
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" />
              </svg>
            </div>
          </th>
          <th class="text-left py-3 px-4 text-slate-800 font-semibold cursor-pointer hover:bg-slate-50"
            data-sort="status_aktif">
            <div class="flex items-center gap-2">
              Status
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" />
              </svg>
            </div>
          </th>
          <th class="text-left py-3 px-4 text-slate-800 font-semibold cursor-pointer hover:bg-slate-50"
            data-sort="created_at">
            <div class="flex items-center gap-2">
              Tanggal Dibuat
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" />
              </svg>
            </div>
          </th>
          <th class="text-center py-3 px-4 text-slate-800 font-semibold">Aksi</th>
        </tr>
      </thead>
      <tbody id="tableBody"><!-- Data will be inserted here -->
      </tbody>
    </table>
  </div><!-- Pagination -->
  <div id="paginationContainer" class="flex items-center justify-between mt-6 hidden">
    <p id="paginationInfo" class="text-slate-600 text-sm"></p>
    <div id="paginationButtons" class="flex gap-2"><!-- Pagination buttons will be inserted here -->
    </div>
  </div>
</div>

<!-- Modal Form -->
<div id="modalBackdrop" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden backdrop-blur-sm">
  <div class="bg-white rounded-2xl shadow-2xl w-full max-w-xl mx-4 max-h-[90vh] overflow-y-auto">
    
    <div class="bg-gradient-to-r from-violet-600 to-violet-700 px-6 py-5 rounded-t-2xl">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 bg-white bg-opacity-20 rounded-lg flex items-center justify-center">
          <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
          </svg>
        </div>
        <h2 id="modalTitle" class="text-xl font-bold text-white">Kelola User</h2>
      </div>
    </div>

    <form id="userForm" class="px-6 py-6">
      <input type="hidden" id="user-index">

      <div class="bg-slate-50 rounded-xl p-4 mb-6 border border-slate-200">
         <div class="grid grid-cols-2 gap-4 text-sm">
            <div>
                <p class="text-slate-500 text-xs font-semibold uppercase mb-1">Username</p>
                <p class="text-slate-800 font-bold text-lg" id="display-username">-</p>
            </div>
            <div>
                <p class="text-slate-500 text-xs font-semibold uppercase mb-1">Nama Karyawan</p>
                <p class="text-slate-800 font-medium" id="display-nama">-</p>
            </div>
            <div>
                <p class="text-slate-500 text-xs font-semibold uppercase mb-1">ID Karyawan</p>
                <p class="text-slate-800 font-mono" id="display-id-karyawan">-</p>
            </div>
            <div>
                <p class="text-slate-500 text-xs font-semibold uppercase mb-1">Terdaftar Sejak</p>
                <p class="text-slate-800" id="createdAt">-</p>
            </div>
         </div>
      </div>

      <div class="space-y-6">
        
        <div>
            <label class="block mb-3 font-semibold text-slate-800 text-sm">Hak Akses (Level)</label>
            <div class="grid grid-cols-2 gap-3">
                <label class="cursor-pointer border-2 border-slate-200 rounded-lg p-3 flex items-center gap-3 hover:border-violet-500 hover:bg-violet-50 transition-all">
                    <input type="radio" name="user-level" value="Admin" class="w-4 h-4 text-violet-600 focus:ring-violet-500">
                    <span class="text-sm font-medium text-slate-700">Admin</span>
                </label>
                <label class="cursor-pointer border-2 border-slate-200 rounded-lg p-3 flex items-center gap-3 hover:border-violet-500 hover:bg-violet-50 transition-all">
                    <input type="radio" name="user-level" value="Owner" class="w-4 h-4 text-violet-600 focus:ring-violet-500">
                    <span class="text-sm font-medium text-slate-700">Owner</span>
                </label>
                <label class="cursor-pointer border-2 border-slate-200 rounded-lg p-3 flex items-center gap-3 hover:border-violet-500 hover:bg-violet-50 transition-all">
                    <input type="radio" name="user-level" value="Manager" class="w-4 h-4 text-violet-600 focus:ring-violet-500">
                    <span class="text-sm font-medium text-slate-700">Manager</span>
                </label>
                <label class="cursor-pointer border-2 border-slate-200 rounded-lg p-3 flex items-center gap-3 hover:border-violet-500 hover:bg-violet-50 transition-all">
                    <input type="radio" name="user-level" value="Staff" class="w-4 h-4 text-violet-600 focus:ring-violet-500">
                    <span class="text-sm font-medium text-slate-700">Karyawan</span>
                </label>
            </div>
        </div>

        <div class="pt-4 border-t border-slate-200">
            <div class="flex items-start gap-3">
                <div class="flex h-6 items-center">
                    <input id="reset-password-checkbox" type="checkbox" class="h-5 w-5 rounded border-slate-300 text-violet-600 focus:ring-violet-600">
                </div>
                <div class="text-sm leading-6">
                    <label for="reset-password-checkbox" class="font-medium text-slate-900 cursor-pointer select-none">Reset Password User ini?</label>
                    <p class="text-slate-500">Jika dicentang, password akan diubah menjadi default.</p>
                </div>
            </div>
            
            <div id="password-info" class="hidden mt-3 ml-8 p-3 bg-amber-50 text-amber-800 rounded-lg text-sm border border-amber-200">
                Password baru akan diset menjadi: <strong class="font-mono" id="display-new-password">...</strong>
            </div>
        </div>

      </div>

      <div class="flex justify-end gap-3 mt-8 pt-6 border-t border-slate-200">
        <button type="button" id="cancelBtn" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl font-semibold transition-all text-sm">
            Batal
        </button>
        <button type="submit" id="submitBtn" class="px-5 py-2.5 bg-gradient-to-r from-violet-600 to-violet-700 hover:from-violet-700 hover:to-violet-800 text-white rounded-xl font-semibold transition-all flex items-center gap-2 text-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
               <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            Simpan Perubahan
        </button>
      </div>
    </form>
  </div>
</div>

<script>
// ============================================
// 1. VARIABEL GLOBAL & KONFIGURASI
// ============================================

let users = []; // Data dari DB
let filteredUsers = [];
let currentPage = 1;
const itemsPerPage = 10;
let searchQuery = "";
let sortField = "username";
let sortDirection = "asc";
let editingUser = null; // User yang sedang dikelola
let confirmCallback = null;

let activeFilters = {
  level: "",
  status: "",
  tanggalMulai: "",
  tanggalAkhir: "",
};

// ============================================
// 2. INISIALISASI APLIKASI
// ============================================

function init() {
  console.log("🚀 Memulai aplikasi User Management...");

  // Hapus Data Dummy & LocalStorage
  // Langsung Load Data dari Database
  fetchUsers();

  initializePlugins();
  attachEventListeners();
}

// ============================================
// 3. MANAJEMEN DATA (DATABASE)
// ============================================

async function fetchUsers() {
  // showLoadingSkeleton(); 

  try {
    const response = await fetch('api/admin/user/read.php');
    
    if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
    
    const result = await response.json();

    if (result.status === 'error') throw new Error(result.message);

    // Simpan data ke variabel global
    users = result;
    console.log("✅ Data User dimuat:", users.length);

    // Update Tampilan
    populateLevelFilter(); // Optional: update filter level dinamis
    applyFiltersAndSort();
    updateSummary();
    renderTable()
    
  } catch (error) {
    console.error("❌ Error fetching:", error);
    showToast("Gagal memuat data: " + error.message, "error");
  } finally {
    // hideLoadingSkeleton();
  }
}

function populateLevelFilter() {
    const uniqueLevels = [...new Set(users.map(u => u.level))].sort();
    const filterSelect = $("#quickFilterLevel");
    const currentVal = filterSelect.val();
    
    filterSelect.empty().append('<option value="">Semua Level</option>');
    uniqueLevels.forEach(lvl => {
        if(lvl) filterSelect.append(new Option(lvl, lvl));
    });
    
    if(currentVal) filterSelect.val(currentVal).trigger('change');
}


// ============================================
// 5. INISIALISASI PLUGIN
// ============================================

function initializePlugins() {
  $("#quickFilterLevel").select2({ placeholder: "Semua Level", allowClear: true });
  $("#quickFilterStatus").select2({ placeholder: "Semua Status", allowClear: true, minimumResultsForSearch: -1 });

  // Select di Modal (Kelola User)
  $("#level").select2({ dropdownParent: $("#modalBackdrop"), placeholder: "Pilih Level" });
  $("#status_aktif").select2({ dropdownParent: $("#modalBackdrop"), minimumResultsForSearch: -1 });

  $("#quickFilterTanggalRange").daterangepicker({
    autoUpdateInput: false,
    locale: { cancelLabel: "Clear", applyLabel: "Terapkan", format: "DD MMM YYYY" }
  });

  $("#quickFilterTanggalRange").on("apply.daterangepicker", function (ev, picker) {
    $(this).val(picker.startDate.format("DD MMM YYYY") + " - " + picker.endDate.format("DD MMM YYYY"));
    activeFilters.tanggalMulai = picker.startDate.format("YYYY-MM-DD");
    activeFilters.tanggalAkhir = picker.endDate.format("YYYY-MM-DD");
    applyQuickFilter();
  });

  $("#quickFilterTanggalRange").on("cancel.daterangepicker", function () {
    $(this).val("");
    activeFilters.tanggalMulai = "";
    activeFilters.tanggalAkhir = "";
    applyQuickFilter();
  });
}

// ============================================
// 6. EVENT LISTENERS
// ============================================

function attachEventListeners() {
  document.getElementById("searchInput").addEventListener("input", function (e) {
    searchQuery = e.target.value;
    currentPage = 1;
    applyFiltersAndSort();
    renderTable();
  });

  // HAPUS LISTENER TOMBOL ADD KARENA FITUR DIHILANGKAN
  // document.getElementById("addBtn")... 
  
  document.getElementById("exportBtn").addEventListener("click", exportData);

  document.getElementById("applyQuickFilterBtn").addEventListener("click", applyQuickFilter);
  document.getElementById("resetQuickFilterBtn").addEventListener("click", resetQuickFilter);
  
  document.getElementById("cancelBtn").addEventListener("click", closeModal);
  document.getElementById("modalBackdrop").addEventListener("click", function (e) { if (e.target === this) closeModal(); });

  // Form Submit (Update Only)
  document.getElementById("userForm").addEventListener("submit", handleFormSubmit);

  document.querySelectorAll("th[data-sort]").forEach((th) => {
    th.addEventListener("click", function () {
      const field = this.dataset.sort;
      if (sortField === field) {
        sortDirection = sortDirection === "asc" ? "desc" : "asc";
      } else {
        sortField = field;
        sortDirection = "asc";
      }
      applyFiltersAndSort();
      renderTable();
    });
  });
}

// ============================================
// 7. FILTER & SEARCH
// ============================================

function applyQuickFilter() {
  activeFilters.level = $("#quickFilterLevel").val() || "";
  activeFilters.status = $("#quickFilterStatus").val() || "";
  // Tanggal via daterangepicker event

  currentPage = 1;
  applyFiltersAndSort();
  renderTable();

  if (activeFilters.level || activeFilters.status || activeFilters.tanggalMulai) {
    showToast("Filter berhasil diterapkan!", "success");
  }
}

function resetQuickFilter() {
  activeFilters = { level: "", status: "", tanggalMulai: "", tanggalAkhir: "" };
  $("#quickFilterLevel").val(null).trigger("change");
  $("#quickFilterStatus").val(null).trigger("change");
  $("#quickFilterTanggalRange").val("");
  searchQuery = "";
  document.getElementById("searchInput").value = "";

  currentPage = 1;
  applyFiltersAndSort();
  renderTable();
  showToast("Filter direset", "info");
}

function applyFiltersAndSort() {
  filteredUsers = users.filter((user) => {
    // Search Logic
    if (searchQuery) {
      const query = searchQuery.toLowerCase();
      const matches =
        (user.username || "").toLowerCase().includes(query) ||
        (user.nama_panggung || "").toLowerCase().includes(query) ||
        (user.level || "").toLowerCase().includes(query) ||
        (user.id_karyawan || "").toLowerCase().includes(query) ||
        (user.id_user || "").toLowerCase().includes(query);
      if (!matches) return false;
    }

    // Filter Level
    if (activeFilters.level && user.level !== activeFilters.level) return false;

    // Filter Status (DB 1/0 vs UI 1/0 String)
    if (activeFilters.status) {
      // Pastikan tipe data cocok (string vs int)
      if (String(user.status_aktif) !== String(activeFilters.status)) return false;
    }

    // Filter Tanggal
    if (activeFilters.tanggalMulai && activeFilters.tanggalAkhir) {
      const userDate = new Date(user.created_at).setHours(0,0,0,0);
      const start = new Date(activeFilters.tanggalMulai).setHours(0,0,0,0);
      const end = new Date(activeFilters.tanggalAkhir).setHours(0,0,0,0);
      if (userDate < start || userDate > end) return false;
    }

    return true;
  });

  // Sorting
  filteredUsers.sort((a, b) => {
    let valA = a[sortField];
    let valB = b[sortField];

    if (sortField === "created_at") {
      valA = new Date(valA).getTime();
      valB = new Date(valB).getTime();
    } else {
      valA = String(valA).toLowerCase();
      valB = String(valB).toLowerCase();
    }

    return sortDirection === "asc" ? (valA > valB ? 1 : -1) : (valA < valB ? 1 : -1);
  });
}

// ============================================
// 8. RENDER TABLE
// ============================================

function renderTable() {
  const tableBody = document.getElementById("tableBody"); // Pastikan ID di HTML tableBody
  const emptyState = document.getElementById("emptyState");
  const noResultsState = document.getElementById("noResultsState");
  const tableContainer = document.getElementById("tableContainer");
  const paginationContainer = document.getElementById("paginationContainer");

  emptyState.classList.add("hidden");
  noResultsState.classList.add("hidden");
  tableContainer.classList.add("hidden");
  paginationContainer.classList.add("hidden");

  if (users.length === 0) {
    emptyState.classList.remove("hidden");
    return;
  }

  if (filteredUsers.length === 0) {
    noResultsState.classList.remove("hidden");
    return;
  }

  tableContainer.classList.remove("hidden");

  const totalPages = Math.ceil(filteredUsers.length / itemsPerPage);
  const startIndex = (currentPage - 1) * itemsPerPage;
  const endIndex = startIndex + itemsPerPage;
  const currentUsers = filteredUsers.slice(startIndex, endIndex);

  // RENDER ROW (Sesuai Desain HTML Kamu)
  tableBody.innerHTML = currentUsers.map((user, index) => `
    <tr class="border-b border-slate-200 hover:bg-slate-50 transition-colors">
      <td class="py-3 px-4 text-center text-slate-600 text-sm">${startIndex + index + 1}</td>
      
      <td class="py-3 px-4 text-slate-800 text-sm font-medium">${user.id_user}</td>
      
      <td class="py-3 px-4 text-slate-800 text-sm font-semibold">${user.username}</td>
      
      <td class="py-3 px-4 text-slate-800 text-sm">${user.nama_panggung || '-'}</td>
      
      <td class="py-3 px-4 text-slate-600 text-sm">${user.id_karyawan || "-"}</td>
      
      <td class="py-3 px-4">
        <span class="inline-block px-2 py-1 rounded text-xs font-semibold ${getLevelBadgeColor(user.level)}">
          ${user.level}
        </span>
      </td>
      
      <td class="py-3 px-4">
        <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold ${
          user.status_aktif == 1 ? "bg-green-100 text-green-800" : "bg-red-100 text-red-800"
        }">
          ${user.status_aktif == 1 ? "Aktif" : "Nonaktif"}
        </span>
      </td>
      
      <td class="py-3 px-4 text-slate-600 text-sm">${formatDateTime(user.created_at)}</td>
      
      <td class="py-3 px-4">
        <div class="flex justify-center gap-2">
          <button onclick="manageUser('${user.id_user}')" class="px-3 py-1.5 bg-violet-100 hover:bg-violet-200 text-violet-700 rounded-lg transition-colors flex items-center gap-1" title="Kelola Hak Akses & Password">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
            <span class="text-xs font-medium">Kelola</span>
          </button>
        </div>
      </td>
    </tr>
  `).join("");

  renderPagination(totalPages, startIndex, endIndex);
}

function getLevelBadgeColor(level) {
  const colors = {
    "Super Admin": "bg-red-100 text-red-800",
    "Admin": "bg-blue-100 text-blue-800",
    "Manager": "bg-purple-100 text-purple-800",
    "Staff": "bg-slate-100 text-slate-800",
  };
  return colors[level] || "bg-slate-100 text-slate-800";
}

function renderPagination(totalPages, startIndex, endIndex) {
  // (Logic Pagination Sama Persis)
  const container = document.getElementById("paginationContainer");
  const info = document.getElementById("paginationInfo");
  const buttons = document.getElementById("paginationButtons");

  if (totalPages <= 1) {
    container.classList.add("hidden");
    return;
  }
  container.classList.remove("hidden");
  info.textContent = `Menampilkan ${startIndex + 1}-${Math.min(endIndex, filteredUsers.length)} dari ${filteredUsers.length} users`;

  let html = `<button onclick="changePage(${currentPage - 1})" ${currentPage === 1 ? "disabled" : ""} class="px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-800 rounded-lg font-medium transition-colors ${currentPage === 1 ? "opacity-50 cursor-not-allowed" : ""}">&laquo;</button>`;
  
  for (let i = 1; i <= totalPages; i++) {
      if (i === 1 || i === totalPages || (i >= currentPage - 1 && i <= currentPage + 1)) {
          html += `<button onclick="changePage(${i})" class="px-4 py-2 rounded-lg font-medium transition-colors ${currentPage === i ? "bg-violet-600 text-white" : "bg-slate-200 hover:bg-slate-300 text-slate-800"}">${i}</button>`;
      } else if (i === currentPage - 2 || i === currentPage + 2) {
          html += `<span class="px-2">...</span>`;
      }
  }

  html += `<button onclick="changePage(${currentPage + 1})" ${currentPage === totalPages ? "disabled" : ""} class="px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-800 rounded-lg font-medium transition-colors ${currentPage === totalPages ? "opacity-50 cursor-not-allowed" : ""}">&raquo;</button>`;
  buttons.innerHTML = html;
}

function changePage(page) {
  currentPage = page;
  renderTable();
  window.scrollTo({ top: 0, behavior: "smooth" });
}

// ============================================
// 9. MODAL KELOLA USER
// ============================================

// Fungsi ini dipanggil tombol "Kelola"
function manageUser(id) {
    const user = users.find(u => u.id_user === id);
    if (user) openModal(user);
}

function openModal(user) {
  editingUser = user;
  const title = document.getElementById("modalTitle");
  const submitBtn = document.getElementById("submitBtn");
  const timestampInfo = document.getElementById("timestampInfo");

  // --- MODE KELOLA (EDIT ONLY) ---
  title.textContent = "Kelola Hak Akses & Password";
  submitBtn.innerHTML = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg> Simpan Perubahan';

  // 1. Isi Hidden Input ID (PENTING UNTUK UPDATE)
  const inputIndex = document.getElementById("user-index");
  if (inputIndex) inputIndex.value = user.id_user;

  // 2. Isi Info User (Text Content, bukan Value)
  // Karena di HTML baru elemennya adalah <p>, bukan <input>
  document.getElementById("display-username").textContent = user.username || "-";
  document.getElementById("display-nama").textContent = user.nama_panggung || "-";
  document.getElementById("display-id-karyawan").textContent = user.id_karyawan || "-";
  
  // Tampilkan tanggal dibuat
  document.getElementById("createdAt").textContent = formatDateTime(user.created_at);

  // 3. Info Password Default (Untuk tampilan jika direset)
  const displayPass = document.getElementById("display-new-password");
  if (displayPass) {
      displayPass.textContent = user.id_karyawan || user.username;
  }

  // 4. Set Radio Button (Level)
  // Reset style dulu
  document.querySelectorAll('input[name="user-level"]').forEach((radio) => {
    radio.closest("label").classList.remove("border-violet-500", "bg-violet-50");
    radio.checked = false;
  });

  // Pilih sesuai data user
  const radioToCheck = document.querySelector(`input[name="user-level"][value="${user.level}"]`);
  if (radioToCheck) {
      radioToCheck.checked = true;
      radioToCheck.closest("label").classList.add("border-violet-500", "bg-violet-50");
  }

  // 5. Reset Checkbox Password
  const resetCheckbox = document.getElementById("reset-password-checkbox");
  const passwordInfo = document.getElementById("password-info");
  
  if (resetCheckbox) resetCheckbox.checked = false;
  if (passwordInfo) passwordInfo.classList.add("hidden");

  // Tampilkan Modal
  document.getElementById("modalBackdrop").classList.remove("hidden");
}

function closeModal() {
  document.getElementById("modalBackdrop").classList.add("hidden");
  document.getElementById("userForm").reset();
  editingUser = null;
}

// --- SUBMIT FORM (HANYA UPDATE) ---
async function handleFormSubmit(e) {
  e.preventDefault();

  // 1. Ambil ID User dari Hidden Input
  // (Kita pakai id="user-index" yang kita isi saat openModal)
  const idInput = document.getElementById("user-index");
  if (!idInput || !idInput.value) {
      showToast("Error: ID User tidak ditemukan.", "error");
      return;
  }
  const id_user = idInput.value;

  // 2. Ambil Level dari Radio Button
  const selectedLevel = document.querySelector('input[name="user-level"]:checked');
  if (!selectedLevel) {
    showToast("Silakan pilih hak akses user!", "error");
    return;
  }

  // 3. Ambil Status Checkbox Reset Password
  const resetCheckbox = document.getElementById("reset-password-checkbox");
  const isReset = resetCheckbox ? resetCheckbox.checked : false;

  // 4. Cari data user asli untuk mendapatkan default password (NIK/Username)
  const user = users.find(u => u.id_user == id_user);
  if (!user) {
      showToast("Data user tidak ditemukan di memori.", "error");
      return;
  }

  // 5. Siapkan Data Payload
  const payload = {
      id_user: id_user,
      level: selectedLevel.value,
      // Kirim status aktif lama (karena tidak diubah di modal ini)
      status_aktif: user.status_aktif, 
      
      reset_password: isReset,
      default_password: user.id_karyawan || user.username 
  };

  closeModal();
  // showLoadingSkeleton(); // Aktifkan jika perlu

  try {
      const res = await fetch('api/admin/user/update.php', {
          method: 'POST',
          headers: {'Content-Type': 'application/json'},
          body: JSON.stringify(payload)
      });
      
      const result = await res.json();

      if(result.status === 'success') {
          let msg = "Hak akses berhasil diperbarui!";
          if(isReset) msg += " Password telah direset.";
          
          showToast(msg, "success");
          fetchUsers(); // Refresh tabel
      } else {
          showToast("Gagal: " + result.message, "error");
      }

  } catch(err) {
      console.error(err);
      showToast("Kesalahan koneksi server", "error");
  }
}

// ============================================
// 10. UTILS & HELPERS
// ============================================

function showToast(message, type = "success") {
  let container = document.getElementById("alertContainer");
  if (!container) {
    container = document.createElement("div");
    container.id = "alertContainer";
    container.className = "fixed top-5 right-5 z-50 flex flex-col gap-3 w-full max-w-sm pointer-events-none";
    document.body.appendChild(container);
  }
  
  const id = `alert-${Date.now()}`;
  const bgColor = type === "success" ? "bg-green-50" : "bg-red-50";
  const borderColor = type === "success" ? "border-green-500" : "border-red-500";
  const textColor = type === "success" ? "text-green-800" : "text-red-800";
  const iconColor = type === "success" ? "text-green-500" : "text-red-500";
  
  const alert = document.createElement("div");
  alert.id = id;
  alert.className = `${bgColor} ${textColor} border-l-4 ${borderColor} rounded-lg shadow-lg overflow-hidden transform transition-all duration-300 translate-x-full opacity-0 pointer-events-auto`;
  alert.innerHTML = `<div class="p-4"><p class="font-medium">${message}</p></div>`;
  
  container.appendChild(alert);
  requestAnimationFrame(() => alert.classList.remove("translate-x-full", "opacity-0"));
  setTimeout(() => {
      const el = document.getElementById(id);
      if(el) { el.classList.add("translate-x-full", "opacity-0"); setTimeout(() => el.remove(), 300); }
  }, 3000);
}

function updateSummary() {
  // Hitung statistik dari data real
  const activeCount = users.filter((u) => u.status_aktif == 1).length;
  const inactiveCount = users.filter((u) => u.status_aktif == 0).length;

  let latestUser = "-";
  if (users.length > 0) {
    // Sort by created_at desc
    const sorted = [...users].sort((a, b) => new Date(b.created_at) - new Date(a.created_at));
    latestUser = sorted[0].nama_panggung || sorted[0].username;
  }

  document.getElementById("totalCount").textContent = users.length;
  document.getElementById("activeCount").textContent = activeCount;
  document.getElementById("inactiveCount").textContent = inactiveCount;
  document.getElementById("latestUser").textContent = latestUser;
}

function formatDateTime(dateString) {
  if(!dateString) return "-";
  const date = new Date(dateString);
  return date.toLocaleDateString("id-ID", { day: "2-digit", month: "short", year: "numeric" });
}

function formatDateTimeFull(dateString) {
  if(!dateString) return "-";
  return new Date(dateString).toLocaleDateString("id-ID", { day: "2-digit", month: "long", year: "numeric", hour: "2-digit", minute: "2-digit" });
}

// Export Data
function exportData() {
    if(users.length === 0) { showToast("Tidak ada data", "error"); return; }
    let csvContent = "data:text/csv;charset=utf-8,";
    csvContent += "ID,Username,Nama,Level,Status,Dibuat\n";
    users.forEach(function(row) {
        csvContent += `${row.id_user},"${row.username}","${row.nama_panggung}",${row.level},${row.status_aktif == 1 ? 'Aktif' : 'Nonaktif'},${row.created_at}\n`;
    });
    const encodedUri = encodeURI(csvContent);
    const link = document.createElement("a");
    link.setAttribute("href", encodedUri);
    link.setAttribute("download", "data_users.csv");
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

// Expose Global
window.manageUser = manageUser;
window.changePage = changePage;
window.dismissAlert = (id) => document.getElementById(id)?.remove();

// START
document.addEventListener("DOMContentLoaded", init);
</script>