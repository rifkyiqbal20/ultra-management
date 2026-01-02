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
<div id="alertContainer" class="fixed top-4 right-4 z-50 w-full max-w-md"><!-- Alerts will be inserted here -->
</div><!-- Main Container -->
<!-- Summary Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
  <div class="bg-white rounded-lg shadow-sm p-6">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-slate-600 text-sm mb-2">Total Kasbon</p>
        <p id="totalCount" class="text-3xl font-bold text-slate-800">0</p>
      </div>
      <div class="w-12 h-12 bg-orange-600 rounded-lg flex items-center justify-center">
        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewbox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
        </svg>
      </div>
    </div>
  </div>
  <div class="bg-white rounded-lg shadow-sm p-6">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-slate-600 text-sm mb-2">Total Nominal</p>
        <p id="totalNominal" class="text-2xl font-bold text-slate-800">Rp 0</p>
      </div>
      <div class="w-12 h-12 bg-red-500 rounded-lg flex items-center justify-center">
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
        <p class="text-slate-600 text-sm mb-2">Belum Lunas</p>
        <p id="totalBelumLunas" class="text-3xl font-bold text-slate-800">0</p>
      </div>
      <div class="w-12 h-12 bg-amber-500 rounded-lg flex items-center justify-center">
        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewbox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
      </div>
    </div>
  </div>
  <div class="bg-white rounded-lg shadow-sm p-6">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-slate-600 text-sm mb-2">Sudah Lunas</p>
        <p id="totalLunas" class="text-3xl font-bold text-slate-800">0</p>
      </div>
      <div class="w-12 h-12 bg-green-500 rounded-lg flex items-center justify-center">
        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewbox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
      </div>
    </div>
  </div>
</div><!-- Filter Section -->
<div class="bg-white rounded-lg shadow-sm p-6 mb-6">
  <h2 class="text-xl font-bold text-slate-800 mb-4">Filter Data</h2>
  <div class="flex flex-col lg:flex-row gap-4 items-end">
    <div class="flex-1 w-full"><label for="quickFilterKaryawan"
        class="block mb-2 font-medium text-slate-800 text-sm">Filter Karyawan</label> <select id="quickFilterKaryawan"
        class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 text-slate-800">
        <option value="">Semua Karyawan</option>
      </select>
    </div>
    <div class="flex-1 w-full"><label for="quickFilterKategori"
        class="block mb-2 font-medium text-slate-800 text-sm">Filter Kategori</label> <select id="quickFilterKategori"
        class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 text-slate-800">
        <option value="">Semua Kategori</option>
        <option value="Darurat">Darurat</option>
        <option value="Pribadi">Pribadi</option>
        <option value="Kesehatan">Kesehatan</option>
        <option value="Pendidikan">Pendidikan</option>
        <option value="Lainnya">Lainnya</option>
      </select>
    </div>
    <div class="flex-1 w-full"><label for="quickFilterStatus"
        class="block mb-2 font-medium text-slate-800 text-sm">Filter Status</label> <select id="quickFilterStatus"
        class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 text-slate-800">
        <option value="">Semua Status</option>
        <option value="Belum">Belum Lunas</option>
        <option value="Lunas">Lunas</option>
      </select>
    </div>
    <div class="flex-1 w-full"><label for="quickFilterTanggalRange"
        class="block mb-2 font-medium text-slate-800 text-sm">Rentang Tanggal Kasbon</label>
      <div class="relative"><input type="text" id="quickFilterTanggalRange" placeholder="Pilih rentang tanggal"
          class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 text-slate-800">
        <svg class="w-5 h-5 absolute right-3 top-2.5 text-slate-400 pointer-events-none" fill="none"
          stroke="currentColor" viewbox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
        </svg>
      </div>
    </div>
    <div class="flex gap-2"><button id="applyQuickFilterBtn"
        class="px-6 py-2 bg-orange-600 hover:bg-orange-700 text-white rounded-lg font-medium transition-colors whitespace-nowrap">
        Terapkan Filter </button> <button id="resetQuickFilterBtn"
        class="px-6 py-2 bg-slate-200 hover:bg-slate-300 text-slate-800 rounded-lg font-medium transition-colors whitespace-nowrap">
        Reset </button>
    </div>
  </div>
</div><!-- Main Content Card -->
<div class="bg-white rounded-lg shadow-sm p-6"><!-- Table Title -->
  <div class="mb-4">
    <h2 class="text-2xl font-bold text-slate-800">Daftar Kasbon Karyawan</h2>
  </div><!-- Action Buttons and Search -->
  <div class="flex flex-col lg:flex-row gap-4 items-start lg:items-center justify-between mb-6">
    <div class="flex flex-wrap gap-2"><button id="addBtn"
        class="px-4 py-2 bg-orange-600 hover:bg-orange-700 text-white rounded-lg font-medium transition-colors flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewbox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg> Tambah Kasbon </button> <button id="exportBtn"
        class="px-4 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg font-medium transition-colors flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewbox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
        </svg> Export </button>
    </div><!-- Search -->
    <div class="w-full lg:w-96">
      <div class="relative"><input type="text" id="searchInput" placeholder="Cari kasbon..."
          class="w-full pl-10 pr-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 text-slate-800">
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
        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
    </svg>
    <h3 class="text-xl font-semibold text-slate-800 mb-2">Belum Ada Data</h3>
    <p class="text-slate-600 mb-6">Mulai tambahkan data kasbon pertama Anda</p><button id="addFirstBtn"
      class="px-6 py-3 bg-orange-600 hover:bg-orange-700 text-white rounded-lg font-medium"> Tambah Kasbon </button>
  </div><!-- No Results State -->
  <div id="noResultsState" class="text-center py-16 hidden">
    <svg class="w-24 h-24 mx-auto mb-4 text-slate-400" fill="none" stroke="currentColor" viewbox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
    </svg>
    <h3 class="text-xl font-semibold text-slate-800 mb-2">Data Tidak Ditemukan</h3>
    <p class="text-slate-600 mb-6">Tidak ada kasbon yang sesuai dengan filter atau pencarian Anda</p><button
      id="clearFiltersBtn" class="px-6 py-3 bg-orange-600 hover:bg-orange-700 text-white rounded-lg font-medium">
      Reset Filter &amp; Pencarian </button>
  </div><!-- Table -->
  <div id="tableContainer" class="overflow-x-auto">
    <table class="w-full min-w-full">
      <thead>
        <tr class="border-b-2 border-slate-200">
          <th class="text-center py-3 px-4 text-slate-800 font-semibold w-16">No</th>
          <th class="text-left py-3 px-4 text-slate-800 font-semibold cursor-pointer hover:bg-slate-50"
            data-sort="id_kasbon">
            <div class="flex items-center gap-2">
              ID Kasbon
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" />
              </svg>
            </div>
          </th>
          <th class="text-left py-3 px-4 text-slate-800 font-semibold cursor-pointer hover:bg-slate-50"
            data-sort="tanggal_kasbon">
            <div class="flex items-center gap-2">
              Tanggal
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" />
              </svg>
            </div>
          </th>
          <th class="text-left py-3 px-4 text-slate-800 font-semibold cursor-pointer hover:bg-slate-50"
            data-sort="nama_karyawan">
            <div class="flex items-center gap-2">
              Karyawan
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" />
              </svg>
            </div>
          </th>
          <th class="text-left py-3 px-4 text-slate-800 font-semibold cursor-pointer hover:bg-slate-50"
            data-sort="kategori">
            <div class="flex items-center gap-2">
              Kategori
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" />
              </svg>
            </div>
          </th>
          <th class="text-right py-3 px-4 text-slate-800 font-semibold cursor-pointer hover:bg-slate-50"
            data-sort="nominal">
            <div class="flex items-center gap-2 justify-end">
              Nominal
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" />
              </svg>
            </div>
          </th>
          <th class="text-center py-3 px-4 text-slate-800 font-semibold cursor-pointer hover:bg-slate-50"
            data-sort="status_pelunasan">
            <div class="flex items-center gap-2 justify-center">
              Status
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" />
              </svg>
            </div>
          </th>
          <th class="text-left py-3 px-4 text-slate-800 font-semibold">Keterangan</th>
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
  <div class="bg-white rounded-2xl shadow-2xl w-full max-w-3xl mx-4 max-h-[90vh] overflow-y-auto">
    <div class="bg-gradient-to-r from-orange-600 to-orange-700 px-6 py-5 rounded-t-2xl">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 bg-white bg-opacity-20 rounded-lg flex items-center justify-center">
          <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewbox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
          </svg>
        </div>
        <h2 id="modalTitle" class="text-2xl font-bold text-white">Tambah Kasbon</h2>
      </div>
    </div>
    <form id="kasbonForm" class="px-6 py-6">
      <div class="space-y-5"><!-- ID Kasbon (Auto-generated, Read-only) -->
        <div><label for="id_kasbon" class="block mb-2 font-semibold text-slate-700 text-sm">ID Kasbon</label> <input
            type="text" id="id_kasbon" readonly placeholder="Otomatis dibuat oleh sistem"
            class="w-full px-4 py-3 border-2 border-slate-200 rounded-xl bg-slate-50 text-slate-500 cursor-not-allowed">
        </div><!-- Grid 2 Kolom -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5"><!-- Karyawan -->
          <div><label for="id_karyawan" class="block mb-2 font-semibold text-slate-700 text-sm">Karyawan *</label>
            <select id="id_karyawan" required
              class="w-full px-4 py-3 border-2 border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent text-slate-800">
              <option value="">Pilih Karyawan</option>
            </select>
          </div><!-- Tanggal Kasbon -->
          <div><label for="tanggal_kasbon" class="block mb-2 font-semibold text-slate-700 text-sm">Tanggal Kasbon
              *</label> <input type="date" id="tanggal_kasbon" required
              class="w-full px-4 py-3 border-2 border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent text-slate-800">
          </div><!-- Kategori -->
          <div><label for="kategori" class="block mb-2 font-semibold text-slate-700 text-sm">Kategori *</label> <select
              id="kategori" required
              class="w-full px-4 py-3 border-2 border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent text-slate-800">
              <option value="">Pilih Kategori</option>
              <option value="Darurat">Darurat</option>
              <option value="Pribadi">Pribadi</option>
              <option value="Kesehatan">Kesehatan</option>
              <option value="Pendidikan">Pendidikan</option>
              <option value="Lainnya">Lainnya</option>
            </select>
          </div><!-- Nominal -->
          <div><label for="nominal" class="block mb-2 font-semibold text-slate-700 text-sm">Nominal *</label>
            <div class="relative"><span class="absolute left-4 top-3.5 text-slate-500 font-semibold">Rp</span> <input
                type="text" id="nominal" required placeholder="0"
                class="w-full pl-12 pr-4 py-3 border-2 border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent text-slate-800">
            </div>
            <p id="limit-info" class="text-xs text-slate-500 mt-2 font-medium min-h-[20px] transition-colors"></p>
          </div><!-- Status Pelunasan -->
          <div><label for="status_pelunasan" class="block mb-2 font-semibold text-slate-700 text-sm">Status Pelunasan
              *</label> <select id="status_pelunasan" required
              class="w-full px-4 py-3 border-2 border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent text-slate-800">
              <option value="">Pilih Status</option>
              <option value="Belum">Belum Lunas</option>
              <option value="Lunas">Lunas</option>
            </select>
          </div><!-- Dibuat Oleh (Read-only when editing) -->
          <div><label for="dibuat_oleh" class="block mb-2 font-semibold text-slate-700 text-sm">Dibuat Oleh</label>
            <input type="text" id="dibuat_oleh" readonly placeholder="Otomatis dari user login"
              class="w-full px-4 py-3 border-2 border-slate-200 rounded-xl bg-slate-50 text-slate-500 cursor-not-allowed">
          </div>
        </div><!-- Keterangan (Full Width) -->
        <div><label for="keterangan" class="block mb-2 font-semibold text-slate-700 text-sm">Keterangan</label>
          <textarea id="keterangan" rows="3" placeholder="Catatan tambahan (opsional)"
            class="w-full px-4 py-3 border-2 border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent text-slate-800 resize-none"></textarea>
        </div><!-- Informasi Waktu (Hanya tampil saat Edit) -->
        <div id="timestampInfo" class="hidden bg-orange-50 border-2 border-orange-200 rounded-xl p-4">
          <h4 class="font-semibold text-orange-800 mb-3 flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewbox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg> Informasi Waktu
          </h4>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            <div>
              <p class="text-xs text-orange-600 font-medium mb-1">Dibuat Kapan</p>
              <p id="dibuatKapan" class="text-sm text-orange-900 font-semibold">-</p>
            </div>
            <div>
              <p class="text-xs text-orange-600 font-medium mb-1">Dirubah Kapan</p>
              <p id="dirubahKapan" class="text-sm text-orange-900 font-semibold">-</p>
            </div>
          </div>
        </div>
      </div>
      <div class="flex justify-end gap-3 mt-8 pt-6 border-t border-slate-200"><button type="button" id="cancelBtn"
          class="px-6 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl font-semibold transition-all">
          Batal </button> <button type="submit" id="submitBtn"
          class="px-6 py-3 bg-gradient-to-r from-orange-600 to-orange-700 hover:from-orange-700 hover:to-orange-800 text-white rounded-xl font-semibold transition-all flex items-center gap-2">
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
// 1. VARIABEL GLOBAL
// ============================================
let kasbonData = [];
let filteredKasbon = [];
let currentPage = 1;
const itemsPerPage = 10;
let searchQuery = "";
let sortField = "tanggal_kasbon";
let sortDirection = "desc";
let editingKasbon = null;
let confirmCallback = null;
let currentLimit = 0; // Menyimpan limit aktif dari server

let activeFilters = {
  karyawan: "",
  kategori: "",
  status: "",
  tanggalMulai: "",
  tanggalAkhir: "",
};

// Update Kategori sesuai request
const kategoriList = ["Kesehatan", "Seragam", "Lainnya"];

let karyawanList = [];

// ============================================
// 2. INISIALISASI
// ============================================
function init() {
  console.log("🚀 Memulai aplikasi Kasbon...");
  
  fetchKaryawanList().then(() => {
      fetchKasbon();
  });

  initializePlugins();
  attachEventListeners();
}

// ============================================
// 3. FETCH DATA
// ============================================

async function fetchKaryawanList() {
    try {
        const response = await fetch('api/transaksi/kasbon/get_karyawan.php');
        karyawanList = await response.json();
        populateDropdowns();
    } catch (error) {
        console.error("Gagal load karyawan:", error);
    }
}

async function fetchKasbon() {
    try {
        const response = await fetch('api/transaksi/kasbon/read.php');
        const result = await response.json();

        if (result.status === 'error') throw new Error(result.message);
        
        kasbonData = result;
        console.log("✅ Data Kasbon:", kasbonData.length);
        
        applyFiltersAndSort();
        renderTable();
        updateSummary();

    } catch (error) {
        console.error("Error:", error);
        showToast("Gagal memuat data: " + error.message, "error");
    }
}

// ============================================
// 4. CEK LIMIT (FITUR BARU)
// ============================================
async function checkLimit() {
    const idKaryawan = $("#id_karyawan").val();
    const tanggal = document.getElementById("tanggal_kasbon").value;
    const idKasbon = editingKasbon ? editingKasbon.id_kasbon : "";
    
    const nominalInput = document.getElementById("nominal");
    const limitInfoEl = document.getElementById("limit-helper"); // Pastikan ID di HTML sama, saran saya ubah jadi limit-info seperti di atas
    // Agar aman, kita pakai getElementById yang baru kita buat:
    const infoEl = document.getElementById("limit-info"); 

    const currentNominal = parseCurrencyInput(nominalInput.value);

    // Reset UI jika data belum lengkap
    if (!idKaryawan || !tanggal) {
        if(infoEl) infoEl.textContent = "";
        return;
    }

    try {
        // Panggil API
        const url = `api/transaksi/kasbon/check_limit.php?id_karyawan=${idKaryawan}&tanggal=${tanggal}&id_kasbon=${idKasbon}`;
        const response = await fetch(url);
        
        // Baca JSON
        const data = await response.json();
        
        // Simpan limit global
        currentLimit = parseFloat(data.limit);
        
        // Debug
        console.log("Limit:", currentLimit, "Info:", data.info);

        if (infoEl) {
            // Logic Tampilan: Merah jika lewat, Biru jika aman
            if (currentNominal > currentLimit && currentLimit >= 0) {
                // OVER LIMIT
                infoEl.innerHTML = `<span class="flex items-center gap-1"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg> Melebihi Batas! ${data.info}</span>`;
                infoEl.className = "text-xs text-red-600 mt-2 font-bold transition-colors";
                
                nominalInput.classList.add("border-red-500", "focus:ring-red-500", "text-red-600");
                nominalInput.classList.remove("border-slate-200", "focus:ring-orange-500", "text-slate-800");
            } else {
                // AMAN
                infoEl.innerHTML = `<span class="flex items-center gap-1"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg> ${data.info}</span>`;
                infoEl.className = "text-xs text-blue-600 mt-2 font-medium transition-colors";
                
                nominalInput.classList.remove("border-red-500", "focus:ring-red-500", "text-red-600");
                nominalInput.classList.add("border-slate-200", "focus:ring-orange-500", "text-slate-800");
            }
        }

    } catch (e) {
        console.error("Gagal cek limit:", e);
    }
}

// ============================================
// 5. POPULATE DROPDOWNS
// ============================================
function populateDropdowns() {
  // Karyawan
  const options = karyawanList.map(k => `<option value="${k.id_karyawan}">${k.nama_karyawan}</option>`).join("");
  
  const selectModal = document.getElementById("id_karyawan");
  if(selectModal) selectModal.innerHTML = '<option value="">Pilih Karyawan</option>' + options;

  const selectFilter = document.getElementById("quickFilterKaryawan");
  if(selectFilter) selectFilter.innerHTML = '<option value="">Semua Karyawan</option>' + options;

  // Kategori
  const katOptions = kategoriList.map(k => `<option value="${k}">${k}</option>`).join("");
  
  const filterKat = document.getElementById("quickFilterKategori");
  if(filterKat) filterKat.innerHTML = '<option value="">Semua Kategori</option>' + katOptions;

  const modalKat = document.getElementById("kategori");
  if(modalKat) modalKat.innerHTML = '<option value="">Pilih Kategori</option>' + katOptions;
}

// ============================================
// 6. PLUGIN INIT
// ============================================
function initializePlugins() {
  $("#quickFilterKaryawan").select2({ placeholder: "Semua Karyawan", allowClear: true });
  $("#quickFilterKategori").select2({ placeholder: "Semua Kategori", allowClear: true });
  $("#quickFilterStatus").select2({ placeholder: "Semua Status", allowClear: true, minimumResultsForSearch: -1 });

  $("#id_karyawan").select2({ dropdownParent: $("#modalBackdrop"), placeholder: "Pilih Karyawan" });
  $("#kategori").select2({ dropdownParent: $("#modalBackdrop"), placeholder: "Pilih Kategori" });
  $("#status_pelunasan").select2({ dropdownParent: $("#modalBackdrop"), minimumResultsForSearch: -1 });

  // Event Listener untuk Cek Limit
  $('#id_karyawan').on('select2:select', checkLimit);
  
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

  // Input Nominal Listener
  const nominalInput = document.getElementById("nominal");
  if(nominalInput) {
      nominalInput.addEventListener("input", function (e) {
        let value = e.target.value.replace(/\D/g, "");
        e.target.value = formatCurrencyInput(value);
        
        // Cek limit saat mengetik
        const numVal = parseInt(value) || 0;
        if (numVal > currentLimit && currentLimit > 0) {
             this.classList.add("border-red-500", "text-red-600");
        } else {
             this.classList.remove("border-red-500", "text-red-600");
        }
      });
      // Cek ulang saat selesai mengetik
      nominalInput.addEventListener("blur", checkLimit);
  }
  
  // Input Tanggal Listener
  const dateInput = document.getElementById("tanggal_kasbon");
  if(dateInput) {
      dateInput.value = new Date().toISOString().split("T")[0];
      dateInput.addEventListener("change", checkLimit);
  }
}

// ============================================
// 7. EVENT LISTENERS
// ============================================
function attachEventListeners() {
  document.getElementById("searchInput").addEventListener("input", (e) => {
    searchQuery = e.target.value;
    currentPage = 1;
    applyFiltersAndSort();
    renderTable();
  });

  document.getElementById("addBtn").addEventListener("click", () => openModal());
  if(document.getElementById("addFirstBtn")) document.getElementById("addFirstBtn").addEventListener("click", () => openModal());
  document.getElementById("exportBtn").addEventListener("click", exportData);

  document.getElementById("applyQuickFilterBtn").addEventListener("click", applyQuickFilter);
  document.getElementById("resetQuickFilterBtn").addEventListener("click", resetQuickFilter);
  if(document.getElementById("clearFiltersBtn")) document.getElementById("clearFiltersBtn").addEventListener("click", resetQuickFilter);

  document.getElementById("cancelBtn").addEventListener("click", closeModal);
  document.getElementById("modalBackdrop").addEventListener("click", (e) => { if (e.target === e.currentTarget) closeModal(); });
  
  document.getElementById("kasbonForm").addEventListener("submit", handleFormSubmit);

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
// 8. FILTER & SORT
// ============================================
function applyQuickFilter() {
  const karyawan = $("#quickFilterKaryawan").val();
  const kategori = $("#quickFilterKategori").val(); // Ini skrg select2 juga? atau msh select biasa? aman dua2nya
  const status = $("#quickFilterStatus").val();

  activeFilters.karyawan = karyawan || "";
  activeFilters.kategori = kategori || "";
  activeFilters.status = status || "";

  currentPage = 1;
  applyFiltersAndSort();
  renderTable();

  if (activeFilters.karyawan || activeFilters.kategori || activeFilters.status || activeFilters.tanggalMulai) {
    showToast("Filter berhasil diterapkan!", "success");
  }
}

function resetQuickFilter() {
  activeFilters = { karyawan: "", kategori: "", status: "", tanggalMulai: "", tanggalAkhir: "" };

  $("#quickFilterKaryawan").val(null).trigger("change");
  $("#quickFilterKategori").val("").trigger("change"); // Reset ke default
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
  filteredKasbon = kasbonData.filter((kasbon) => {
    if (searchQuery) {
      const query = searchQuery.toLowerCase();
      const matches =
        (kasbon.id_kasbon || "").toLowerCase().includes(query) ||
        (kasbon.nama_karyawan || "").toLowerCase().includes(query) ||
        (kasbon.kategori || "").toLowerCase().includes(query) ||
        (kasbon.status_pelunasan || "").toLowerCase().includes(query);
      if (!matches) return false;
    }

    if (activeFilters.karyawan && kasbon.id_karyawan !== activeFilters.karyawan) return false;
    if (activeFilters.kategori && kasbon.kategori !== activeFilters.kategori) return false;
    if (activeFilters.status && kasbon.status_pelunasan !== activeFilters.status) return false;

    if (activeFilters.tanggalMulai && activeFilters.tanggalAkhir) {
      const kDate = new Date(kasbon.tanggal_kasbon).setHours(0,0,0,0);
      const start = new Date(activeFilters.tanggalMulai).setHours(0,0,0,0);
      const end = new Date(activeFilters.tanggalAkhir).setHours(0,0,0,0);
      if (kDate < start || kDate > end) return false;
    }

    return true;
  });

  filteredKasbon.sort((a, b) => {
    let valA = a[sortField];
    let valB = b[sortField];

    if (sortField === "tanggal_kasbon" || sortField === "dibuat_kapan") {
      valA = new Date(valA).getTime();
      valB = new Date(valB).getTime();
    } else if (sortField === "nominal") {
      valA = parseFloat(valA) || 0;
      valB = parseFloat(valB) || 0;
    } else {
      valA = String(valA || "").toLowerCase();
      valB = String(valB || "").toLowerCase();
    }

    return sortDirection === "asc" ? (valA > valB ? 1 : -1) : (valA < valB ? 1 : -1);
  });
}

// ============================================
// 9. RENDER TABLE
// ============================================
function renderTable() {
  const tableBody = document.getElementById("tableBody");
  const emptyState = document.getElementById("emptyState");
  const noResultsState = document.getElementById("noResultsState");
  const tableContainer = document.getElementById("tableContainer");
  const paginationContainer = document.getElementById("paginationContainer");

  emptyState.classList.add("hidden");
  noResultsState.classList.add("hidden");
  tableContainer.classList.add("hidden");
  paginationContainer.classList.add("hidden");

  if (kasbonData.length === 0) {
    emptyState.classList.remove("hidden");
    return;
  }

  if (filteredKasbon.length === 0) {
    noResultsState.classList.remove("hidden");
    return;
  }

  tableContainer.classList.remove("hidden");

  const totalPages = Math.ceil(filteredKasbon.length / itemsPerPage);
  const startIndex = (currentPage - 1) * itemsPerPage;
  const endIndex = startIndex + itemsPerPage;
  const currentKasbon = filteredKasbon.slice(startIndex, endIndex);

  tableBody.innerHTML = currentKasbon.map((kasbon, index) => {
      const statusBadge = kasbon.status_pelunasan === "Lunas"
          ? '<span class="inline-block px-3 py-1 text-xs font-semibold text-green-800 bg-green-100 rounded-full">Lunas</span>'
          : '<span class="inline-block px-3 py-1 text-xs font-semibold text-amber-800 bg-amber-100 rounded-full">Belum Lunas</span>';

      return `
        <tr class="border-b border-slate-200 hover:bg-slate-50 transition-colors">
          <td class="py-3 px-4 text-center text-slate-600 text-sm">${startIndex + index + 1}</td>
          <td class="py-3 px-4 text-slate-800 text-sm font-medium">#${kasbon.id_kasbon}</td>
          <td class="py-3 px-4 text-slate-800 text-sm font-semibold">${formatDate(kasbon.tanggal_kasbon)}</td>
          <td class="py-3 px-4 text-slate-800 text-sm">
            <div class="font-medium">${kasbon.nama_karyawan}</div>
          </td>
          <td class="py-3 px-4 text-slate-800 text-sm">
            <span class="inline-block px-2 py-1 text-xs font-medium bg-slate-100 text-slate-700 rounded">${kasbon.kategori}</span>
          </td>
          <td class="py-3 px-4 text-right text-slate-800 text-sm font-bold text-orange-600">${formatCurrency(kasbon.nominal)}</td>
          <td class="py-3 px-4 text-center">${statusBadge}</td>
          <td class="py-3 px-4 text-slate-600 text-sm">${truncate(kasbon.keterangan || "-", 30)}</td>
          <td class="py-3 px-4">
            <div class="flex justify-center gap-2">
              <button onclick="editKasbon('${kasbon.id_kasbon}')" class="p-2 bg-orange-100 hover:bg-orange-200 text-orange-600 rounded-lg transition-colors" title="Edit">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
              </button>
              <button onclick="deleteKasbon('${kasbon.id_kasbon}')" class="p-2 bg-red-100 hover:bg-red-200 text-red-600 rounded-lg transition-colors" title="Hapus">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
              </button>
            </div>
          </td>
        </tr>
      `;
    }).join("");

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
  info.textContent = `Menampilkan ${startIndex + 1}-${Math.min(endIndex, filteredKasbon.length)} dari ${filteredKasbon.length} kasbon`;

  let html = `<button onclick="changePage(${currentPage - 1})" ${currentPage === 1 ? "disabled" : ""} class="px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-800 rounded-lg font-medium transition-colors ${currentPage === 1 ? "opacity-50 cursor-not-allowed" : ""}">&laquo;</button>`;
  
  for (let i = 1; i <= totalPages; i++) {
    if (i === 1 || i === totalPages || (i >= currentPage - 1 && i <= currentPage + 1)) {
        html += `<button onclick="changePage(${i})" class="px-4 py-2 rounded-lg font-medium transition-colors ${currentPage === i ? "bg-orange-600 text-white" : "bg-slate-200 hover:bg-slate-300 text-slate-800"}">${i}</button>`;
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
// 10. MODAL FORM & SUBMIT
// ============================================

function openModal(kasbon = null) {
  editingKasbon = kasbon;
  const title = document.getElementById("modalTitle");
  const submitBtn = document.getElementById("submitBtn");
  const timestampInfo = document.getElementById("timestampInfo");
  const infoEl = document.getElementById("limit-info");
  const nominalInput = document.getElementById("nominal");

  if(infoEl) infoEl.textContent = ""; // Kosongkan teks
  if(nominalInput) {
      nominalInput.classList.remove("border-red-500", "focus:ring-red-500", "text-red-600");
      nominalInput.classList.add("border-slate-200", "focus:ring-orange-500", "text-slate-800");
  }

  if (kasbon) {
    // EDIT
    const isLocked = kasbon.status_pelunasan === "Lunas" || kasbon.status_pelunasan === "Potong Gaji";

    title.textContent = "Edit Kasbon";
    submitBtn.innerHTML = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg> Perbarui';

    document.getElementById("id_kasbon").value = kasbon.id_kasbon;
    $("#id_karyawan").val(kasbon.id_karyawan).trigger("change");
    document.getElementById("tanggal_kasbon").value = kasbon.tanggal_kasbon;
    
    $("#kategori").val(kasbon.kategori).trigger("change");
    
    document.getElementById("nominal").value = formatCurrencyInput(kasbon.nominal);
    $("#status_pelunasan").val(kasbon.status_pelunasan).trigger("change");
    $("#status_pelunasan").prop("disabled", true);
    document.getElementById("keterangan").value = kasbon.keterangan || "";
    document.getElementById("dibuat_oleh").value = kasbon.dibuat_oleh;

    if (isLocked) {
        submitBtn.classList.add("hidden");
    }

    timestampInfo.classList.remove("hidden");
    document.getElementById("dibuatKapan").textContent = formatDateTimeFull(kasbon.dibuat_kapan);
    document.getElementById("dirubahKapan").textContent = formatDateTimeFull(kasbon.dirubah_kapan);
    
    // Cek limit (opsional, hati-hati jika data lama sudah melebihi)
    // checkLimit(); 
    setTimeout(checkLimit, 500);

  } else {
    // ADD
    title.textContent = "Tambah Kasbon";
    submitBtn.innerHTML = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg> Simpan';

    document.getElementById("kasbonForm").reset();
    document.getElementById("id_kasbon").value = "Auto"; 
    document.getElementById("tanggal_kasbon").value = new Date().toISOString().split("T")[0];
    document.getElementById("dibuat_oleh").value = "Admin";

    $("#id_karyawan").val(null).trigger("change");
    $("#kategori").val(null).trigger("change");
    $("#status_pelunasan").val("Belum").trigger("change");
    $("#status_pelunasan").prop("disabled", true);

    timestampInfo.classList.add("hidden");
    currentLimit = 0; 
  }
  document.getElementById("modalBackdrop").classList.remove("hidden");
}

function closeModal() {
  document.getElementById("modalBackdrop").classList.add("hidden");
  editingKasbon = null;
}

// --- SUBMIT KE API ---
// --- SUBMIT KE API (REVISI STATUS PELUNASAN) ---
async function handleFormSubmit(e) {
  e.preventDefault();

  const idKaryawan = $("#id_karyawan").val();
  if (!idKaryawan) {
    showToast("Silakan pilih karyawan!", "error");
    return;
  }
  
  const nominal = parseCurrencyInput(document.getElementById("nominal").value);

  // Validasi Akhir Limit
  if (nominal > currentLimit && currentLimit > 0) {
      showToast(`Gagal: Nominal melebihi batas! Sisa limit: ${formatCurrency(currentLimit)}`, "error");
      return;
  }

  // --- PERBAIKAN DISINI ---
  // Ambil value status dari dropdown
  let rawStatus = $("#status_pelunasan").val();
  
  // Mapping: Jika value 'Belum Lunas', ubah jadi 'Belum' agar sesuai ENUM Database
  let dbStatus = rawStatus;
  if (rawStatus === 'Belum Lunas') {
      dbStatus = 'Belum';
  }
  // ------------------------

  const payload = {
    id_kasbon: document.getElementById("id_kasbon").value === "Auto" ? "" : document.getElementById("id_kasbon").value,
    id_karyawan: idKaryawan,
    tanggal_kasbon: document.getElementById("tanggal_kasbon").value,
    kategori: $("#kategori").val(), 
    nominal: nominal,
    status_pelunasan: dbStatus, // Kirim status yang sudah diperbaiki ('Belum')
    keterangan: document.getElementById("keterangan").value.trim()
  };

  let url = editingKasbon ? 'api/transaksi/kasbon/update.php' : 'api/transaksi/kasbon/create.php';
  
  closeModal();

  try {
    const res = await fetch(url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
    });
    const result = await res.json();

    if (result.status === 'success') {
       showToast(editingKasbon ? "Kasbon diperbarui!" : "Kasbon ditambahkan!", "success");
       fetchKasbon();
    } else {
       showToast("Gagal: " + result.message, "error");
    }
  } catch (error) {
    console.error(error);
    showToast("Kesalahan koneksi server.", "error");
  }
}

// ============================================
// 11. CRUD ACTIONS & UTILS
// ============================================

function editKasbon(id) {
  const kasbon = kasbonData.find((k) => k.id_kasbon == id);
  if (kasbon) openModal(kasbon);
}

function deleteKasbon(id) {
  const kasbon = kasbonData.find((k) => k.id_kasbon == id);
  if (!kasbon) return;

  showConfirmModal(
    "Konfirmasi Hapus",
    `Yakin hapus kasbon <strong>#${id}</strong> (${kasbon.nama_karyawan})?`,
    async () => {
      try {
          const res = await fetch('api/transaksi/kasbon/delete.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id_kasbon: id })
          });
          const result = await res.json();

          if (result.status === 'success') {
            showToast("Kasbon dihapus!", "success");
            fetchKasbon();
          } else {
            showToast("Gagal hapus: " + result.message, "error");
          }
      } catch(error) {
          showToast("Error koneksi server.", "error");
      }
    }
  );
}

function updateSummary() {
  const totalNominal = kasbonData.reduce((sum, k) => sum + parseFloat(k.nominal), 0);
  const totalBelumLunas = kasbonData.filter(k => k.status_pelunasan === "Belum").length;
  const totalLunas = kasbonData.filter(k => k.status_pelunasan === "Lunas").length;

  document.getElementById("totalCount").textContent = kasbonData.length;
  document.getElementById("totalNominal").textContent = formatCurrency(totalNominal);
  document.getElementById("totalBelumLunas").textContent = totalBelumLunas;
  document.getElementById("totalLunas").textContent = totalLunas;
}

// --- ALERT CONTAINER AUTO CREATE ---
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
  const textColor = type === "success" ? "text-green-800" : "text-red-800";
  const borderColor = type === "success" ? "border-green-500" : "border-red-500";
  
  const alert = document.createElement("div");
  alert.id = id;
  alert.className = `${bgColor} ${textColor} border-l-4 ${borderColor} rounded-lg shadow-lg overflow-hidden transform transition-all duration-300 translate-x-full opacity-0 pointer-events-auto`;
  alert.innerHTML = `<div class="p-4"><p class="font-medium">${message}</p></div>`;
  
  container.appendChild(alert);
  requestAnimationFrame(() => alert.classList.remove("translate-x-full", "opacity-0"));
  setTimeout(() => { document.getElementById(id)?.remove(); }, 3000);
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

function formatCurrency(value) { return "Rp " + parseFloat(value).toLocaleString("id-ID"); }
function formatNumber(value) { return parseInt(value).toLocaleString("id-ID"); }
function formatCurrencyInput(value) { if (!value) return ""; return value.toString().replace(/\D/g, "").replace(/\B(?=(\d{3})+(?!\d))/g, "."); }
function parseCurrencyInput(value) { if (!value) return 0; return parseInt(value.replace(/\D/g, "")) || 0; }
function formatDate(str) { if(!str) return "-"; return new Date(str).toLocaleDateString("id-ID", {day:'numeric', month:'short', year:'numeric'}); }
function formatDateTimeFull(str) { if(!str) return "-"; return new Date(str).toLocaleDateString("id-ID", {day:'numeric', month:'long', year:'numeric', hour:'2-digit', minute:'2-digit'}); }
function truncate(str, n) { return (str.length > n) ? str.substr(0, n-1) + '...' : str; }

function exportData() {
    if(kasbonData.length === 0) { showToast("Tidak ada data", "error"); return; }
    let csv = "ID,Tanggal,Karyawan,Kategori,Nominal,Status,Keterangan\n";
    kasbonData.forEach(k => {
        csv += `${k.id_kasbon},${k.tanggal_kasbon},"${k.nama_karyawan}",${k.kategori},${k.nominal},${k.status_pelunasan},"${k.keterangan}"\n`;
    });
    const encodedUri = encodeURI("data:text/csv;charset=utf-8," + csv);
    const link = document.createElement("a");
    link.setAttribute("href", encodedUri);
    link.setAttribute("download", "data_kasbon.csv");
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

// START
document.addEventListener("DOMContentLoaded", init);
</script>