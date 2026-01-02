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

/* Select2 Custom Styles */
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
  border-color: #a855f7;
  outline: none;
  box-shadow: 0 0 0 2px rgba(168, 85, 247, 0.2);
}

.select2-dropdown {
  border: 1px solid #cbd5e1;
  border-radius: 0.5rem;
  box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
}

.select2-container--default
  .select2-results__option--highlighted[aria-selected] {
  background-color: #a855f7;
}

.select2-container--default .select2-search--dropdown .select2-search__field {
  border: 1px solid #cbd5e1;
  border-radius: 0.375rem;
  padding: 0.5rem;
}

.select2-container {
  width: 100% !important;
}
</style > 

<!-- Summary Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
  <div class="bg-white rounded-lg shadow-sm p-6">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-slate-600 text-sm mb-2">Total Outlet</p>
        <p id="totalCount" class="text-3xl font-bold text-slate-800">0</p>
      </div>
      <div class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center">
        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewbox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
        </svg>
      </div>
    </div>
  </div>
  <div class="bg-white rounded-lg shadow-sm p-6">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-slate-600 text-sm mb-2">Outlet Aktif</p>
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
        <p class="text-slate-600 text-sm mb-2">Outlet Nonaktif</p>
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
        <p class="text-slate-600 text-sm mb-2">Outlet Terbaru</p>
        <p id="latestOutlet" class="text-lg font-bold text-slate-800 truncate">-</p>
      </div>
      <div class="w-12 h-12 bg-amber-500 rounded-lg flex items-center justify-center">
        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewbox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
      </div>
    </div>
  </div>
</div>
<!-- Filter Section -->
<div class="bg-white rounded-lg shadow-sm p-6 mb-6">
  <h2 class="text-xl font-bold text-slate-800 mb-4">Filter Data</h2>
  <div class="flex flex-col lg:flex-row gap-4 items-end">
    <div class="flex-1 w-full"><label for="quickFilterKota" class="block mb-2 font-medium text-slate-800 text-sm">Filter
        Kota</label> <select id="quickFilterKota"
        class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 text-slate-800">
        <option value="">Semua Kota</option>
        <optgroup label="DKI Jakarta">
          <option value="Jakarta Pusat">Jakarta Pusat</option>
          <option value="Jakarta Utara">Jakarta Utara</option>
          <option value="Jakarta Barat">Jakarta Barat</option>
          <option value="Jakarta Selatan">Jakarta Selatan</option>
          <option value="Jakarta Timur">Jakarta Timur</option>
        </optgroup>
        <optgroup label="Jawa Barat">
          <option value="Bandung">Bandung</option>
          <option value="Bekasi">Bekasi</option>
          <option value="Bogor">Bogor</option>
          <option value="Depok">Depok</option>
        </optgroup>
      </select>
    </div>
    <div class="flex-1 w-full"><label for="quickFilterStatus"
        class="block mb-2 font-medium text-slate-800 text-sm">Filter Status</label> <select id="quickFilterStatus"
        class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 text-slate-800">
        <option value="">Semua Status</option>
        <option value="Aktif">Aktif</option>
        <option value="Nonaktif">Nonaktif</option>
      </select>
    </div>
    <div class="flex-1 w-full"><label for="quickFilterTanggalRange"
        class="block mb-2 font-medium text-slate-800 text-sm">Rentang Tanggal Dibuat</label>
      <div class="relative"><input type="text" id="quickFilterTanggalRange" placeholder="Pilih rentang tanggal"
          class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 text-slate-800">
        <svg class="w-5 h-5 absolute right-3 top-2.5 text-slate-400 pointer-events-none" fill="none"
          stroke="currentColor" viewbox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
        </svg>
      </div>
    </div>
    <div class="flex gap-2"><button id="applyQuickFilterBtn"
        class="px-6 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg font-medium transition-colors whitespace-nowrap">
        Terapkan Filter </button> <button id="resetQuickFilterBtn"
        class="px-6 py-2 bg-slate-200 hover:bg-slate-300 text-slate-800 rounded-lg font-medium transition-colors whitespace-nowrap">
        Reset </button>
    </div>
  </div>
</div>
<!-- Main Content Card -->
<div class="bg-white rounded-lg shadow-sm p-6">
  <!-- Table Title -->
  <div class="mb-4">
    <h2 class="text-2xl font-bold text-slate-800">Daftar Outlet</h2>
  </div><!-- Action Buttons and Search -->
  <div class="flex flex-col lg:flex-row gap-4 items-start lg:items-center justify-between mb-6">
    <div class="flex flex-wrap gap-2"><button id="addBtn"
        class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewbox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg> Tambah Outlet </button> <button id="exportBtn"
        class="px-4 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg font-medium transition-colors flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewbox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
        </svg> Export </button>
    </div><!-- Search -->
    <div class="w-full lg:w-96">
      <div class="relative"><input type="text" id="searchInput" placeholder="Cari outlet..."
          class="w-full pl-10 pr-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-slate-800">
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
        d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
    </svg>
    <h3 class="text-xl font-semibold text-slate-800 mb-2">Belum Ada Data</h3>
    <p class="text-slate-600 mb-6">Mulai tambahkan outlet pertama Anda</p><button id="addFirstBtn"
      class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium"> Tambah Outlet </button>
  </div><!-- No Results State -->
  <div id="noResultsState" class="text-center py-16 hidden">
    <svg class="w-24 h-24 mx-auto mb-4 text-slate-400" fill="none" stroke="currentColor" viewbox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
    </svg>
    <h3 class="text-xl font-semibold text-slate-800 mb-2">Data Tidak Ditemukan</h3>
    <p class="text-slate-600 mb-6">Tidak ada outlet yang sesuai dengan filter atau pencarian Anda</p><button
      id="clearFiltersBtn" class="px-6 py-3 bg-purple-600 hover:bg-purple-700 text-white rounded-lg font-medium">
      Reset Filter &amp; Pencarian </button>
  </div><!-- Table -->
  <div id="tableContainer" class="overflow-x-auto">
    <table class="w-full min-w-full">
      <thead>
        <tr class="border-b-2 border-slate-200">
          <th class="text-center py-3 px-4 text-slate-800 font-semibold w-16">No</th>
          <th class="text-left py-3 px-4 text-slate-800 font-semibold cursor-pointer hover:bg-slate-50"
            data-sort="id_outlet">
            <div class="flex items-center gap-2">
              ID Outlet
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" />
              </svg>
            </div>
          </th>
          <th class="text-left py-3 px-4 text-slate-800 font-semibold cursor-pointer hover:bg-slate-50"
            data-sort="nama_outlet">
            <div class="flex items-center gap-2">
              Nama Outlet
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" />
              </svg>
            </div>
          </th>
          <th class="text-left py-3 px-4 text-slate-800 font-semibold cursor-pointer hover:bg-slate-50"
            data-sort="kota">
            <div class="flex items-center gap-2">
              Kota
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" />
              </svg>
            </div>
          </th>
          <th class="text-left py-3 px-4 text-slate-800 font-semibold">Alamat</th>
          <th class="text-left py-3 px-4 text-slate-800 font-semibold cursor-pointer hover:bg-slate-50"
            data-sort="status">
            <div class="flex items-center gap-2">
              Status
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" />
              </svg>
            </div>
          </th>
          <th class="text-left py-3 px-4 text-slate-800 font-semibold cursor-pointer hover:bg-slate-50"
            data-sort="dibuat_kapan">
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
<div id="modalBackdrop"
  class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden backdrop-blur-sm">
  <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl mx-4 max-h-[90vh] overflow-y-auto">
    <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-5 rounded-t-2xl">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 bg-white bg-opacity-20 rounded-lg flex items-center justify-center">
          <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewbox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
          </svg>
        </div>
        <h2 id="modalTitle" class="text-2xl font-bold text-white">Tambah Outlet Baru</h2>
      </div>
    </div>
    <form id="outletForm" class="px-6 py-6">
      <div class="space-y-5"><!-- ID Outlet (Auto-generated, Read-only) -->
        <div><label for="id_outlet" class="block mb-2 font-semibold text-slate-700 text-sm">ID Outlet</label> <input
            type="text" id="id_outlet" readonly placeholder="Otomatis dibuat oleh sistem"
            class="w-full px-4 py-3 border-2 border-slate-200 rounded-xl bg-slate-50 text-slate-500 cursor-not-allowed">
        </div><!-- Nama Outlet -->
        <div><label for="nama_outlet" class="block mb-2 font-semibold text-slate-700 text-sm">Nama Outlet *</label>
          <input type="text" id="nama_outlet" required placeholder="Contoh: Outlet Sudirman"
            class="w-full px-4 py-3 border-2 border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-slate-800">
        </div><!-- Kota (Select2) -->
        <div><label for="kota" class="block mb-2 font-semibold text-slate-700 text-sm">Kota *</label> <select id="kota"
            required
            class="w-full px-4 py-3 border-2 border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-slate-800">
            <option value="">Pilih Kota</option>
            <optgroup label="DKI Jakarta">
              <option value="Jakarta Pusat">Jakarta Pusat</option>
              <option value="Jakarta Utara">Jakarta Utara</option>
              <option value="Jakarta Barat">Jakarta Barat</option>
              <option value="Jakarta Selatan">Jakarta Selatan</option>
              <option value="Jakarta Timur">Jakarta Timur</option>
            </optgroup>
            <optgroup label="Jawa Barat">
              <option value="Bandung">Bandung</option>
              <option value="Bekasi">Bekasi</option>
              <option value="Bogor">Bogor</option>
              <option value="Depok">Depok</option>
            </optgroup>
          </select>
        </div><!-- Alamat -->
        <div><label for="alamat" class="block mb-2 font-semibold text-slate-700 text-sm">Alamat *</label> <textarea
            id="alamat" required rows="3" placeholder="Masukkan alamat lengkap outlet"
            class="w-full px-4 py-3 border-2 border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-slate-800 resize-none"></textarea>
        </div><!-- Status -->
        <div><label for="status" class="block mb-2 font-semibold text-slate-700 text-sm">Status *</label> <select
            id="status" required
            class="w-full px-4 py-3 border-2 border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-slate-800">
            <option value="Aktif">Aktif</option>
            <option value="Nonaktif">Nonaktif</option>
          </select>
        </div><!-- Informasi Waktu (Hanya tampil saat Edit) -->
        <div id="timestampInfo" class="hidden bg-blue-50 border-2 border-blue-200 rounded-xl p-4">
          <h4 class="font-semibold text-blue-800 mb-3 flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewbox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg> Informasi Waktu
          </h4>
          <div class="grid grid-cols-2 gap-4">
            <div>
              <p class="text-xs text-blue-600 font-medium mb-1">Dibuat Kapan</p>
              <p id="dibuatKapan" class="text-sm text-blue-900 font-semibold">-</p>
            </div>
            <div>
              <p class="text-xs text-blue-600 font-medium mb-1">Diedit Kapan</p>
              <p id="diubahKapan" class="text-sm text-blue-900 font-semibold">-</p>
            </div>
          </div>
        </div>
      </div>
      <div class="flex justify-end gap-3 mt-8 pt-6 border-t border-slate-200"><button type="button" id="cancelBtn"
          class="px-6 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl font-semibold transition-all">
          Batal </button> <button type="submit" id="submitBtn"
          class="px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white rounded-xl font-semibold transition-all flex items-center gap-2">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewbox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
          </svg> Simpan </button>
      </div>
    </form>
  </div>
</div>
<!-- Confirmation Modal -->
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
        class="px-6 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl font-semibold transition-all">
        Batal </button> <button id="confirmActionBtn"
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
let outlets = []; // Data dari DB
let filteredOutlets = [];
let currentPage = 1;
const itemsPerPage = 10;
let searchQuery = "";
let sortField = "nama_outlet";
let sortDirection = "asc";
let editingOutlet = null;
let confirmCallback = null;
let activeFilters = {
  kota: "",
  status: "",
  tanggalMulai: "",
  tanggalAkhir: "",
};

// ============================================
// 2. INISIALISASI APLIKASI
// ============================================
function init() {
  console.log("🚀 Memulai aplikasi Outlet...");
  initializePlugins();
  attachEventListeners();
  fetchOutlets(); // Load Data Realtime
}

// ============================================
// 3. FETCH DATA (READ)
// ============================================
async function fetchOutlets() {
  // showLoadingSkeleton(); // Nyalakan jika ada skeleton HTML
  try {
    const response = await fetch('api/admin/outlet/read.php');
    
    if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
    
    const result = await response.json();

    if (result.status === 'error') throw new Error(result.message);

    // Simpan ke variabel global
    outlets = result;
    console.log("✅ Data dimuat:", outlets.length);

    // Update Tampilan
    populateCityFilter();
    applyFiltersAndSort();
    updateSummary();
    renderTable()
    
  } catch (error) {
    console.error("❌ Error:", error);
    // Gunakan alert biasa dulu jika toast error, atau toast jika sudah fix
    alert("Gagal memuat data: " + error.message);
  }
}

// ============================================
// 4. FILTER & SORTING
// ============================================
function populateCityFilter() {
    const uniqueCities = [...new Set(outlets.map(o => o.kota))].sort();
    const select = $("#quickFilterKota");
    // Biarkan optgroup statis jika diinginkan, atau kosongkan dulu
    // select.empty().append('<option value="">Semua Kota</option>');
    // uniqueCities.forEach(city => { if(city) select.append(new Option(city, city)); });
}

function applyQuickFilter() {
  activeFilters.kota = $("#quickFilterKota").val() || "";
  activeFilters.status = $("#quickFilterStatus").val() || "";
  
  currentPage = 1;
  applyFiltersAndSort();
  renderTable();
  
  if(activeFilters.kota || activeFilters.status || activeFilters.tanggalMulai) {
      showToast("Filter berhasil diterapkan!", "success");
  }
}

function resetQuickFilter() {
  activeFilters = { kota: "", status: "", tanggalMulai: "", tanggalAkhir: "" };
  
  $("#quickFilterKota").val(null).trigger("change");
  $("#quickFilterStatus").val(null).trigger("change");
  $("#quickFilterTanggalRange").val("");
  
  searchQuery = "";
  document.getElementById("searchInput").value = "";
  
  applyFiltersAndSort();
  renderTable();
  showToast("Filter direset", "info");
}

function applyFiltersAndSort() {
  // FILTER
  filteredOutlets = outlets.filter((outlet) => {
    // Search
    if (searchQuery) {
      const query = searchQuery.toLowerCase();
      const matches = 
        outlet.nama_outlet.toLowerCase().includes(query) ||
        outlet.kota.toLowerCase().includes(query) ||
        outlet.alamat.toLowerCase().includes(query) ||
        outlet.id_outlet.toLowerCase().includes(query);
      if (!matches) return false;
    }

    // Filter Kota
    if (activeFilters.kota && outlet.kota !== activeFilters.kota) return false;

    // Filter Status (Mapping UI 'Nonaktif' ke DB 'Tutup')
    if (activeFilters.status) {
        let dbStatus = (activeFilters.status === 'Nonaktif') ? 'Tutup' : 'Aktif';
        if (outlet.status !== dbStatus && outlet.status !== activeFilters.status) return false;
    }

    // Filter Tanggal
    if (activeFilters.tanggalMulai && activeFilters.tanggalAkhir) {
      const date = new Date(outlet.dibuat_kapan).setHours(0,0,0,0);
      const start = new Date(activeFilters.tanggalMulai).setHours(0,0,0,0);
      const end = new Date(activeFilters.tanggalAkhir).setHours(0,0,0,0);
      if (date < start || date > end) return false;
    }

    return true;
  });

  // SORTING
  filteredOutlets.sort((a, b) => {
    let valA = a[sortField];
    let valB = b[sortField];

    if (sortField === "dibuat_kapan" || sortField === "dirubah_kapan") {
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
// 5. RENDER TABEL
// ============================================
function renderTable() {
  const tableBody = document.getElementById("tableBody");
  const emptyState = document.getElementById("emptyState");
  const noResultsState = document.getElementById("noResultsState");
  const tableContainer = document.getElementById("tableContainer");
  const paginationContainer = document.getElementById("paginationContainer");

  // Reset Visibility
  emptyState.classList.add("hidden");
  noResultsState.classList.add("hidden");
  tableContainer.classList.add("hidden");
  paginationContainer.classList.add("hidden");

  if (outlets.length === 0) {
    emptyState.classList.remove("hidden");
    return;
  }

  if (filteredOutlets.length === 0) {
    noResultsState.classList.remove("hidden");
    return;
  }

  tableContainer.classList.remove("hidden");

  // Pagination Logic
  const totalPages = Math.ceil(filteredOutlets.length / itemsPerPage);
  const startIndex = (currentPage - 1) * itemsPerPage;
  const endIndex = startIndex + itemsPerPage;
  const currentData = filteredOutlets.slice(startIndex, endIndex);

  tableBody.innerHTML = currentData.map((outlet, index) => `
    <tr class="border-b border-slate-200 hover:bg-slate-50 transition-colors">
      <td class="py-3 px-4 text-center text-slate-600 text-sm">${startIndex + index + 1}</td>
      <td class="py-3 px-4 text-slate-800 text-sm font-medium">${outlet.id_outlet}</td>
      <td class="py-3 px-4 text-slate-800 text-sm font-semibold">${outlet.nama_outlet}</td>
      <td class="py-3 px-4 text-slate-800 text-sm">${outlet.kota}</td>
      <td class="py-3 px-4 text-slate-600 text-sm">${truncate(outlet.alamat, 50)}</td>
      <td class="py-3 px-4">
        <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold ${
          outlet.status === "Aktif" ? "bg-green-100 text-green-800" : "bg-red-100 text-red-800"
        }">
          ${outlet.status === 'Aktif' ? 'Aktif' : 'Nonaktif'}
        </span>
      </td>
      <td class="py-3 px-4 text-slate-600 text-sm">${formatDate(outlet.dibuat_kapan)}</td>
      <td class="py-3 px-4">
        <div class="flex justify-center gap-2">
          <button onclick="editOutlet('${outlet.id_outlet}')" class="p-2 bg-blue-100 hover:bg-blue-200 text-blue-600 rounded-lg transition-colors" title="Edit">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
          </button>
          <button onclick="deleteOutlet('${outlet.id_outlet}')" class="p-2 bg-red-100 hover:bg-red-200 text-red-600 rounded-lg transition-colors" title="Hapus">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
          </button>
        </div>
      </td>
    </tr>
  `).join("");

  renderPagination(totalPages, startIndex, endIndex);
}

function renderPagination(totalPages, startIndex, endIndex) {
  const container = document.getElementById("paginationContainer");
  const info = document.getElementById("paginationInfo");
  const buttons = document.getElementById("paginationButtons");

  if (totalPages <= 1) {
    container.classList.add("hidden");
    return;
  }
  container.classList.remove("hidden");
  info.textContent = `Menampilkan ${Math.min(startIndex + 1, filteredOutlets.length)}-${Math.min(endIndex, filteredOutlets.length)} dari ${filteredOutlets.length} outlet`;

  let html = `<button onclick="changePage(${currentPage - 1})" ${currentPage === 1 ? "disabled" : ""} class="px-4 py-2 bg-slate-200 rounded-lg ${currentPage === 1 ? "opacity-50" : "hover:bg-slate-300"}">&laquo;</button>`;
  
  for (let i = 1; i <= totalPages; i++) {
      if (i === 1 || i === totalPages || (i >= currentPage - 1 && i <= currentPage + 1)) {
          html += `<button onclick="changePage(${i})" class="px-4 py-2 rounded-lg ${currentPage === i ? "bg-blue-600 text-white" : "bg-slate-200 hover:bg-slate-300"}">${i}</button>`;
      } else if (i === currentPage - 2 || i === currentPage + 2) {
          html += `<span class="px-2">...</span>`;
      }
  }

  html += `<button onclick="changePage(${currentPage + 1})" ${currentPage === totalPages ? "disabled" : ""} class="px-4 py-2 bg-slate-200 rounded-lg ${currentPage === totalPages ? "opacity-50" : "hover:bg-slate-300"}">&raquo;</button>`;
  buttons.innerHTML = html;
}

function changePage(page) {
    currentPage = page;
    renderTable();
    window.scrollTo({ top: 0, behavior: "smooth" });
}

// ============================================
// 6. EVENT LISTENERS
// ============================================
function attachEventListeners() {
  document.getElementById("searchInput").addEventListener("input", (e) => {
    searchQuery = e.target.value;
    currentPage = 1;
    applyFiltersAndSort();
    renderTable();
  });

  document.getElementById("addBtn").addEventListener("click", () => openModal());
  document.getElementById("addFirstBtn").addEventListener("click", () => openModal());
  document.getElementById("exportBtn").addEventListener("click", exportData);
  
  document.getElementById("applyQuickFilterBtn").addEventListener("click", applyQuickFilter);
  document.getElementById("resetQuickFilterBtn").addEventListener("click", resetQuickFilter);
  document.getElementById("clearFiltersBtn").addEventListener("click", resetQuickFilter);

  document.getElementById("cancelBtn").addEventListener("click", closeModal);
  document.getElementById("modalBackdrop").addEventListener("click", (e) => { if (e.target === e.currentTarget) closeModal(); });
  
  // FORM SUBMIT HANDLER
  document.getElementById("outletForm").addEventListener("submit", handleFormSubmit);

  document.getElementById("confirmCancelBtn").addEventListener("click", closeConfirmModal);
  document.getElementById("confirmActionBtn").addEventListener("click", () => {
      if (confirmCallback) confirmCallback();
      closeConfirmModal();
  });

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
// 7. FUNGSI MODAL & CRUD
// ============================================

function generateOutletId() {
  let max = 0;
  outlets.forEach(o => {
      const match = o.id_outlet.match(/(\d+)/);
      if(match) {
          const num = parseInt(match[0]);
          if(num > max) max = num;
      }
  });
  return `OUT-${String(max + 1).padStart(4, "0")}`;
}

function openModal(outlet = null) {
  editingOutlet = outlet;
  const title = document.getElementById("modalTitle");
  const submitBtn = document.getElementById("submitBtn");
  const timestampInfo = document.getElementById("timestampInfo");

  if (outlet) {
    // Edit
    title.textContent = "Edit Outlet";
    submitBtn.innerHTML = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg> Perbarui';
    
    document.getElementById("id_outlet").value = outlet.id_outlet;
    document.getElementById("nama_outlet").value = outlet.nama_outlet;
    $("#kota").val(outlet.kota).trigger("change");
    document.getElementById("alamat").value = outlet.alamat;
    
    let uiStatus = (outlet.status === 'Tutup') ? 'Nonaktif' : 'Aktif';
    $("#status").val(uiStatus).trigger("change");

    timestampInfo.classList.remove("hidden");
    document.getElementById("dibuatKapan").textContent = formatDateTimeFull(outlet.dibuat_kapan);
    document.getElementById("diubahKapan").textContent = formatDateTimeFull(outlet.dirubah_kapan);
  } else {
    // Add
    title.textContent = "Tambah Outlet Baru";
    submitBtn.innerHTML = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg> Simpan';
    document.getElementById("outletForm").reset();
    document.getElementById("id_outlet").value = generateOutletId();
    $("#kota").val(null).trigger("change");
    $("#status").val("Aktif").trigger("change");
    timestampInfo.classList.add("hidden");
  }
  document.getElementById("modalBackdrop").classList.remove("hidden");
}

function closeModal() {
  document.getElementById("modalBackdrop").classList.add("hidden");
  editingOutlet = null;
}

// --- SUBMIT KE DATABASE ---
async function handleFormSubmit(e) {
  e.preventDefault();

  const id_outlet = document.getElementById("id_outlet").value;
  const nama_outlet = document.getElementById("nama_outlet").value.trim();
  const kota = $("#kota").val();
  const alamat = document.getElementById("alamat").value.trim();
  
  let statusVal = $("#status").val();
  // Mapping UI -> DB
  if(statusVal === 'Nonaktif' || statusVal === 'Nonaktif') statusVal = 'Nonaktif';
  else statusVal = 'Aktif';

  const payload = { id_outlet, nama_outlet, kota, alamat, status: statusVal };
  let url = editingOutlet ? 'api/admin/outlet/update.php' : 'api/admin/outlet/create.php';

  closeModal();

  try {
    const res = await fetch(url, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    });
    
    const result = await res.json();

    if (result.status === 'success') {
       showToast(editingOutlet ? "Outlet diperbarui!" : "Outlet ditambahkan!", "success");
       fetchOutlets();
    } else {
       showToast("Gagal: " + result.message, "error");
    }
  } catch (error) {
    console.error(error);
    showToast("Kesalahan koneksi server.", "error");
  }
}

function editOutlet(id) {
    const outlet = outlets.find(o => o.id_outlet === id);
    if(outlet) openModal(outlet);
}

function deleteOutlet(id) {
  const outlet = outlets.find((o) => o.id_outlet === id);
  if (!outlet) return;

  showConfirmModal(
    "Konfirmasi Hapus",
    `Apakah Anda yakin ingin menghapus outlet <strong>${outlet.nama_outlet}</strong>?`,
    async () => {
      try {
          const res = await fetch('api/admin/outlet/delete.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id_outlet: id })
          });
          const result = await res.json();

          if (result.status === 'success') {
            showToast("Outlet berhasil dihapus!", "success");
            fetchOutlets();
          } else {
            showToast("Gagal menghapus: " + result.message, "error");
          }
      } catch(error) {
          showToast("Error koneksi server.", "error");
      }
    }
  );
}

// ============================================
// 8. PLUGIN & HELPERS
// ============================================
function initializePlugins() {
  $("#quickFilterKota").select2({ placeholder: "Semua Kota", allowClear: true });
  $("#quickFilterStatus").select2({ placeholder: "Semua Status", allowClear: true, minimumResultsForSearch: -1 });
  $("#kota").select2({ dropdownParent: $("#modalBackdrop"), placeholder: "Pilih Kota" });
  $("#status").select2({ dropdownParent: $("#modalBackdrop"), minimumResultsForSearch: -1 });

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

function showConfirmModal(title, msg, callback) {
    document.getElementById("confirmTitle").textContent = title;
    document.getElementById("confirmMessage").innerHTML = msg;
    confirmCallback = callback;
    document.getElementById("confirmModal").classList.remove("hidden");
}
function closeConfirmModal() {
    document.getElementById("confirmModal").classList.add("hidden");
    confirmCallback = null;
}

// --- PERBAIKAN UTAMA (ALERT CONTAINER OTOMATIS) ---
function showToast(message, type = "success") {
  // Cek apakah container sudah ada
  let container = document.getElementById("alertContainer");
  
  // Jika belum ada, buat baru dan tempel ke body (Solusi Error Null)
  if (!container) {
    container = document.createElement("div");
    container.id = "alertContainer";
    // Styling container agar fixed di kanan atas
    container.className = "fixed top-5 right-5 z-50 flex flex-col gap-3 w-full max-w-sm pointer-events-none";
    document.body.appendChild(container);
  }

  const id = `alert-${Date.now()}`;
  const bgColor = type === "success" ? "bg-green-50" : "bg-red-50";
  const borderColor = type === "success" ? "border-green-500" : "border-red-500";
  const textColor = type === "success" ? "text-green-800" : "text-red-800";
  const iconColor = type === "success" ? "text-green-500" : "text-red-500";
  const icon = type === "success"
      ? '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />'
      : '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />';

  const alert = document.createElement("div");
  alert.id = id;
  // pointer-events-auto supaya alertnya bisa diklik
  alert.className = `${bgColor} ${textColor} border-l-4 ${borderColor} rounded-lg shadow-lg overflow-hidden transform transition-all duration-300 translate-x-full opacity-0 pointer-events-auto`;
  
  alert.innerHTML = `
    <div class="flex items-center justify-between p-4">
        <div class="flex items-center gap-3">
            <svg class="w-6 h-6 ${iconColor} flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">${icon}</svg>
            <p class="font-medium text-sm">${message}</p>
        </div>
        <button onclick="document.getElementById('${id}').remove()" class="ml-4 hover:opacity-75">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>`;
  
  container.appendChild(alert);
  
  // Animasi Masuk
  requestAnimationFrame(() => {
    alert.classList.remove("translate-x-full", "opacity-0");
  });

  // Auto Remove
  setTimeout(() => {
    const el = document.getElementById(id);
    if (el) {
        el.classList.add("translate-x-full", "opacity-0");
        setTimeout(() => el.remove(), 300);
    }
  }, 3000);
}

function updateSummary() {
  const activeCount = outlets.filter((o) => o.status === "Aktif").length;
  const inactiveCount = outlets.filter((o) => o.status === "Nonaktif").length; // DB pakai 'Tutup'
  let latestOutlet = "-";
  if (outlets.length > 0) {
    const sorted = [...outlets].sort((a, b) => new Date(b.dibuat_kapan) - new Date(a.dibuat_kapan));
    latestOutlet = sorted[0].nama_outlet;
  }
  document.getElementById("totalCount").textContent = outlets.length;
  document.getElementById("activeCount").textContent = activeCount;
  document.getElementById("inactiveCount").textContent = inactiveCount;
  document.getElementById("latestOutlet").textContent = latestOutlet;
}

function formatDate(dateString) {
  if(!dateString) return "-";
  return new Date(dateString).toLocaleDateString("id-ID", { day: 'numeric', month: 'short', year: 'numeric' });
}

function formatDateTimeFull(dateString) {
  if(!dateString) return "-";
  return new Date(dateString).toLocaleDateString("id-ID", { day: 'numeric', month: 'long', year: 'numeric', hour: '2-digit', minute: '2-digit' });
}

function truncate(str, maxLength) {
  if (str.length <= maxLength) return str;
  return str.substring(0, maxLength) + "...";
}

function exportData() {
    if(outlets.length === 0) { showToast("Tidak ada data", "error"); return; }
    let csvContent = "data:text/csv;charset=utf-8,";
    csvContent += "ID,Nama Outlet,Kota,Alamat,Status,Dibuat\n";
    outlets.forEach(function(row) {
        csvContent += `${row.id_outlet},"${row.nama_outlet}","${row.kota}","${row.alamat}",${row.status},${row.dibuat_kapan}\n`;
    });
    const encodedUri = encodeURI(csvContent);
    const link = document.createElement("a");
    link.setAttribute("href", encodedUri);
    link.setAttribute("download", "data_outlet.csv");
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

// START
document.addEventListener("DOMContentLoaded", init);
</script>