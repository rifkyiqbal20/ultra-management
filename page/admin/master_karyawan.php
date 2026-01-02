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
</style>

<div id="alertContainer" class="fixed top-4 right-4 z-50 w-full max-w-md"><!-- Alerts will be inserted here -->
</div><!-- Main Container -->
<!-- Summary Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
  <div class="bg-white rounded-lg shadow-sm p-6">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-slate-600 text-sm mb-2">Total Karyawan</p>
        <p id="totalCount" class="text-3xl font-bold text-slate-800">0</p>
      </div>
      <div class="w-12 h-12 bg-emerald-600 rounded-lg flex items-center justify-center">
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
        <p class="text-slate-600 text-sm mb-2">Karyawan Aktif</p>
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
        <p class="text-slate-600 text-sm mb-2">Karyawan Resign</p>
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
        <p class="text-slate-600 text-sm mb-2">Karyawan Terbaru</p>
        <p id="latestEmployee" class="text-lg font-bold text-slate-800 truncate">-</p>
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
    <div class="flex-1 w-full"><label for="quickFilterJabatan"
        class="block mb-2 font-medium text-slate-800 text-sm">Filter Jabatan</label> <select id="quickFilterJabatan"
        class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 text-slate-800">
        <option value="">Semua Jabatan</option>
        <option value="Owner">Owner</option>
        <option value="Admin">Admin</option>
        <option value="Staff">Staff</option>
      </select>
    </div>
    <div class="flex-1 w-full"><label for="quickFilterStatus"
        class="block mb-2 font-medium text-slate-800 text-sm">Filter Status</label> <select id="quickFilterStatus"
        class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 text-slate-800">
        <option value="">Semua Status</option>
        <option value="Aktif">Aktif</option>
        <option value="Resign">Resign</option>
      </select>
    </div>
    <div class="flex-1 w-full"><label for="quickFilterTanggalRange"
        class="block mb-2 font-medium text-slate-800 text-sm">Rentang Tanggal Bergabung</label>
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
</div><!-- Main Content Card -->
<div class="bg-white rounded-lg shadow-sm p-6"><!-- Table Title -->
  <div class="mb-4">
    <h2 class="text-2xl font-bold text-slate-800">Daftar Karyawan</h2>
  </div><!-- Action Buttons and Search -->
  <div class="flex flex-col lg:flex-row gap-4 items-start lg:items-center justify-between mb-6">
    <div class="flex flex-wrap gap-2"><button id="addBtn"
        class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-medium transition-colors flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewbox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg> Tambah Karyawan </button> <button id="exportBtn"
        class="px-4 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg font-medium transition-colors flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewbox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
        </svg> Export </button>
    </div><!-- Search -->
    <div class="w-full lg:w-96">
      <div class="relative"><input type="text" id="searchInput" placeholder="Cari karyawan..."
          class="w-full pl-10 pr-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 text-slate-800">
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
    <p class="text-slate-600 mb-6">Mulai tambahkan karyawan pertama Anda</p><button id="addFirstBtn"
      class="px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-medium"> Tambah Karyawan
    </button>
  </div><!-- No Results State -->
  <div id="noResultsState" class="text-center py-16 hidden">
    <svg class="w-24 h-24 mx-auto mb-4 text-slate-400" fill="none" stroke="currentColor" viewbox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
    </svg>
    <h3 class="text-xl font-semibold text-slate-800 mb-2">Data Tidak Ditemukan</h3>
    <p class="text-slate-600 mb-6">Tidak ada karyawan yang sesuai dengan filter atau pencarian Anda</p><button
      id="clearFiltersBtn" class="px-6 py-3 bg-purple-600 hover:bg-purple-700 text-white rounded-lg font-medium">
      Reset Filter &amp; Pencarian </button>
  </div><!-- Table -->
  <div id="tableContainer" class="overflow-x-auto">
    <table class="w-full min-w-full">
      <thead>
        <tr class="border-b-2 border-slate-200">
          <th class="text-center py-3 px-4 text-slate-800 font-semibold w-16">No</th>
          <th class="text-left py-3 px-4 text-slate-800 font-semibold cursor-pointer hover:bg-slate-50"
            data-sort="id_karyawan">
            <div class="flex items-center gap-2">
              ID Karyawan
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" />
              </svg>
            </div>
          </th>
          <th class="text-left py-3 px-4 text-slate-800 font-semibold cursor-pointer hover:bg-slate-50"
            data-sort="nama_lengkap_ktp">
            <div class="flex items-center gap-2">
              Nama Lengkap
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" />
              </svg>
            </div>
          </th>
          <th class="text-left py-3 px-4 text-slate-800 font-semibold">Nama Panggung</th>
          <th class="text-left py-3 px-4 text-slate-800 font-semibold cursor-pointer hover:bg-slate-50"
            data-sort="jabatan">
            <div class="flex items-center gap-2">
              Jabatan
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" />
              </svg>
            </div>
          </th>
          <th class="text-left py-3 px-4 text-slate-800 font-semibold cursor-pointer hover:bg-slate-50">
              Outlet
          </th>
          <th class="text-left py-3 px-4 text-slate-800 font-semibold cursor-pointer hover:bg-slate-50"
            data-sort="status_karyawan">
            <div class="flex items-center gap-2">
              Status
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" />
              </svg>
            </div>
          </th>
          <th class="text-left py-3 px-4 text-slate-800 font-semibold cursor-pointer hover:bg-slate-50"
            data-sort="tanggal_bergabung">
            <div class="flex items-center gap-2">
              Tanggal Bergabung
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
  <div class="bg-white rounded-2xl shadow-2xl w-full max-w-4xl mx-4 max-h-[90vh] overflow-y-auto">
    <div class="bg-gradient-to-r from-emerald-600 to-emerald-700 px-6 py-5 rounded-t-2xl">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 bg-white bg-opacity-20 rounded-lg flex items-center justify-center">
          <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewbox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
          </svg>
        </div>
        <h2 id="modalTitle" class="text-2xl font-bold text-white">Tambah Karyawan Baru</h2>
      </div>
    </div>
    <form id="employeeForm" class="px-6 py-6">
      <div class="space-y-5"><!-- ID Karyawan (Auto-generated, Read-only) -->
        <div><label for="id_karyawan" class="block mb-2 font-semibold text-slate-700 text-sm">ID Karyawan</label>
          <input type="text" id="id_karyawan" readonly placeholder="Otomatis dibuat oleh sistem"
            class="w-full px-4 py-3 border-2 border-slate-200 rounded-xl bg-slate-50 text-slate-500 cursor-not-allowed">
        </div><!-- Grid 2 Kolom untuk Data Personal -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5"><!-- Nama Lengkap KTP -->
          <div><label for="nama_lengkap_ktp" class="block mb-2 font-semibold text-slate-700 text-sm">Nama Lengkap
              (KTP) *</label> <input type="text" id="nama_lengkap_ktp" required placeholder="Sesuai KTP"
              class="w-full px-4 py-3 border-2 border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent text-slate-800">
          </div><!-- Nama Panggung -->
          <div><label for="nama_panggung" class="block mb-2 font-semibold text-slate-700 text-sm">Nama Panggung
              *</label> <input type="text" id="nama_panggung" required placeholder="Nama panggilan"
              class="w-full px-4 py-3 border-2 border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent text-slate-800">
          </div><!-- NIK -->
          <div><label for="nik" class="block mb-2 font-semibold text-slate-700 text-sm">NIK</label> <input type="text"
              id="nik" placeholder="Nomor Induk Kependudukan" maxlength="16"
              class="w-full px-4 py-3 border-2 border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent text-slate-800">
          </div><!-- Tempat Lahir -->
          <div><label for="tempat_lahir" class="block mb-2 font-semibold text-slate-700 text-sm">Tempat Lahir
              *</label> <input type="text" id="tempat_lahir" required placeholder="Kota tempat lahir"
              class="w-full px-4 py-3 border-2 border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent text-slate-800">
          </div><!-- Tanggal Lahir -->
          <div><label for="tanggal_lahir" class="block mb-2 font-semibold text-slate-700 text-sm">Tanggal Lahir
              *</label> <input type="date" id="tanggal_lahir" required
              class="w-full px-4 py-3 border-2 border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent text-slate-800">
          </div><!-- Alamat KTP -->
          <div><label for="alamat_ktp" class="block mb-2 font-semibold text-slate-700 text-sm">Alamat KTP *</label>
            <input type="text" id="alamat_ktp" required placeholder="Sesuai KTP"
              class="w-full px-4 py-3 border-2 border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent text-slate-800">
          </div>
        </div><!-- Domisili -->
        <div><label for="domisili" class="block mb-2 font-semibold text-slate-700 text-sm">Domisili *</label>
          <textarea id="domisili" required rows="2" placeholder="Alamat domisili saat ini"
            class="w-full px-4 py-3 border-2 border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent text-slate-800 resize-none"></textarea>
        </div><!-- Grid 2 Kolom untuk Data Pekerjaan -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5"><!-- Jabatan -->
          <div><label for="jabatan" class="block mb-2 font-semibold text-slate-700 text-sm">Jabatan *</label> <select
              id="jabatan" required
              class="w-full px-4 py-3 border-2 border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent text-slate-800">
              <option value="">Pilih Jabatan</option>
              <option value="Owner">Owner</option>
              <option value="Admin">Admin</option>
              <option value="Staff">Staff</option>
            </select>
          </div>
          <div>
              <label for="outlet" class="block mb-2 font-semibold text-slate-700 text-sm">Penempatan Outlet</label>
              <select id="outlet" class="w-full px-4 py-3 border-2 border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent text-slate-800">
                  <option value="">Pilih Outlet</option>
                  </select>
          </div>
          <!-- Status Karyawan -->
          <div><label for="status_karyawan" class="block mb-2 font-semibold text-slate-700 text-sm">Status Karyawan
              *</label> <select id="status_karyawan" required
              class="w-full px-4 py-3 border-2 border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent text-slate-800">
              <option value="Aktif">Aktif</option>
              <option value="Resign">Resign</option>
            </select>
          </div><!-- Tanggal Bergabung -->
          <div><label for="tanggal_bergabung" class="block mb-2 font-semibold text-slate-700 text-sm">Tanggal
              Bergabung *</label> <input type="date" id="tanggal_bergabung" required
              class="w-full px-4 py-3 border-2 border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent text-slate-800">
          </div><!-- Tanggal Resign -->
          <div><label for="tanggal_resign" class="block mb-2 font-semibold text-slate-700 text-sm">Tanggal
              Resign</label> <input type="date" id="tanggal_resign"
              class="w-full px-4 py-3 border-2 border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent text-slate-800">
          </div><!-- Biaya Admin -->
          <div><label for="biaya_adm" class="block mb-2 font-semibold text-slate-700 text-sm">Biaya Admin</label>
            <input type="number" id="biaya_adm" placeholder="0.00" step="0.01" min="0"
              class="w-full px-4 py-3 border-2 border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent text-slate-800">
          </div><!-- Biaya Salon -->
          <div><label for="biaya_salon" class="block mb-2 font-semibold text-slate-700 text-sm">Biaya Salon</label>
            <input type="number" id="biaya_salon" placeholder="0.00" step="0.01" min="0"
              class="w-full px-4 py-3 border-2 border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent text-slate-800">
          </div>
        </div><!-- Upload Dokumen -->
        <div class="bg-slate-50 border-2 border-slate-200 rounded-xl p-4">
          <h4 class="font-semibold text-slate-700 mb-3 flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewbox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
            </svg> Upload Dokumen Pendukung
          </h4>
          <p class="text-sm text-slate-600 mb-4">Upload file dengan format PDF, JPG, atau PNG (Maks. 5MB per file)</p>
          <div class="space-y-3"><!-- File KTP -->
            <div class="bg-white rounded-lg p-3 border border-slate-200"><label
                class="block text-sm font-medium text-slate-700 mb-2">File KTP</label>
              <div class="flex items-center gap-2"><input type="file" id="file_ktp" accept=".pdf,.jpg,.jpeg,.png"
                  class="hidden" onchange="handleFileUpload(event, 'ktp')"> <button type="button"
                  onclick="document.getElementById('file_ktp').click()"
                  class="px-4 py-2 bg-emerald-100 hover:bg-emerald-200 text-emerald-700 rounded-lg text-sm font-medium transition-colors flex items-center gap-2">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                  </svg> Pilih File </button> <span id="preview_ktp"
                  class="text-sm text-slate-600 flex-1 truncate">Belum ada file</span> <button type="button"
                  id="remove_ktp" onclick="removeFile('ktp')"
                  class="hidden p-2 bg-red-100 hover:bg-red-200 text-red-600 rounded-lg transition-colors">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                  </svg></button>
              </div>
            </div><!-- File KK -->
            <div class="bg-white rounded-lg p-3 border border-slate-200"><label
                class="block text-sm font-medium text-slate-700 mb-2">File KK</label>
              <div class="flex items-center gap-2"><input type="file" id="file_kk" accept=".pdf,.jpg,.jpeg,.png"
                  class="hidden" onchange="handleFileUpload(event, 'kk')"> <button type="button"
                  onclick="document.getElementById('file_kk').click()"
                  class="px-4 py-2 bg-emerald-100 hover:bg-emerald-200 text-emerald-700 rounded-lg text-sm font-medium transition-colors flex items-center gap-2">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                  </svg> Pilih File </button> <span id="preview_kk" class="text-sm text-slate-600 flex-1 truncate">Belum
                  ada file</span> <button type="button" id="remove_kk" onclick="removeFile('kk')"
                  class="hidden p-2 bg-red-100 hover:bg-red-200 text-red-600 rounded-lg transition-colors">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                  </svg></button>
              </div>
            </div><!-- File Foto -->
            <div class="bg-white rounded-lg p-3 border border-slate-200"><label
                class="block text-sm font-medium text-slate-700 mb-2">File Foto</label>
              <div class="flex items-center gap-2"><input type="file" id="file_foto" accept=".jpg,.jpeg,.png"
                  class="hidden" onchange="handleFileUpload(event, 'foto')"> <button type="button"
                  onclick="document.getElementById('file_foto').click()"
                  class="px-4 py-2 bg-emerald-100 hover:bg-emerald-200 text-emerald-700 rounded-lg text-sm font-medium transition-colors flex items-center gap-2">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                  </svg> Pilih File </button> <span id="preview_foto"
                  class="text-sm text-slate-600 flex-1 truncate">Belum ada file</span> <button type="button"
                  id="remove_foto" onclick="removeFile('foto')"
                  class="hidden p-2 bg-red-100 hover:bg-red-200 text-red-600 rounded-lg transition-colors">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                  </svg></button>
              </div>
            </div><!-- File CV -->
            <div class="bg-white rounded-lg p-3 border border-slate-200"><label
                class="block text-sm font-medium text-slate-700 mb-2">File CV</label>
              <div class="flex items-center gap-2"><input type="file" id="file_cv" accept=".pdf,.doc,.docx"
                  class="hidden" onchange="handleFileUpload(event, 'cv')"> <button type="button"
                  onclick="document.getElementById('file_cv').click()"
                  class="px-4 py-2 bg-emerald-100 hover:bg-emerald-200 text-emerald-700 rounded-lg text-sm font-medium transition-colors flex items-center gap-2">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                  </svg> Pilih File </button> <span id="preview_cv" class="text-sm text-slate-600 flex-1 truncate">Belum
                  ada file</span> <button type="button" id="remove_cv" onclick="removeFile('cv')"
                  class="hidden p-2 bg-red-100 hover:bg-red-200 text-red-600 rounded-lg transition-colors">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                  </svg></button>
              </div>
            </div><!-- File Lamaran -->
            <div class="bg-white rounded-lg p-3 border border-slate-200"><label
                class="block text-sm font-medium text-slate-700 mb-2">File Lamaran</label>
              <div class="flex items-center gap-2"><input type="file" id="file_lamaran" accept=".pdf,.doc,.docx"
                  class="hidden" onchange="handleFileUpload(event, 'lamaran')"> <button type="button"
                  onclick="document.getElementById('file_lamaran').click()"
                  class="px-4 py-2 bg-emerald-100 hover:bg-emerald-200 text-emerald-700 rounded-lg text-sm font-medium transition-colors flex items-center gap-2">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                  </svg> Pilih File </button> <span id="preview_lamaran"
                  class="text-sm text-slate-600 flex-1 truncate">Belum ada file</span> <button type="button"
                  id="remove_lamaran" onclick="removeFile('lamaran')"
                  class="hidden p-2 bg-red-100 hover:bg-red-200 text-red-600 rounded-lg transition-colors">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                  </svg></button>
              </div>
            </div>
          </div>
        </div><!-- Informasi Waktu (Hanya tampil saat Edit) -->
        <div id="timestampInfo" class="hidden bg-emerald-50 border-2 border-emerald-200 rounded-xl p-4">
          <h4 class="font-semibold text-emerald-800 mb-3 flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewbox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg> Informasi Waktu
          </h4>
          <div class="grid grid-cols-2 gap-4">
            <div>
              <p class="text-xs text-emerald-600 font-medium mb-1">Dibuat Kapan</p>
              <p id="dibuatKapan" class="text-sm text-emerald-900 font-semibold">-</p>
            </div>
            <div>
              <p class="text-xs text-emerald-600 font-medium mb-1">Dirubah Kapan</p>
              <p id="diubahKapan" class="text-sm text-emerald-900 font-semibold">-</p>
            </div>
          </div>
        </div>
      </div>
      <div class="flex justify-end gap-3 mt-8 pt-6 border-t border-slate-200"><button type="button" id="cancelBtn"
          class="px-6 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl font-semibold transition-all">
          Batal </button> <button type="submit" id="submitBtn"
          class="px-6 py-3 bg-gradient-to-r from-emerald-600 to-emerald-700 hover:from-emerald-700 hover:to-emerald-800 text-white rounded-xl font-semibold transition-all flex items-center gap-2">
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

let employees = [];
let filteredEmployees = [];
let currentPage = 1;
const itemsPerPage = 10;
let searchQuery = "";
let sortField = "nama_panggung"; // Default sort
let sortDirection = "asc";
let editingEmployee = null;
let confirmCallback = null;

let activeFilters = {
  jabatan: "",
  status: "",
  tanggalMulai: "",
  tanggalAkhir: "",
};

let uploadedFiles = {
  ktp: null,
  kk: null,
  foto: null,
  cv: null,
  lamaran: null,
};

// ============================================
// 2. INISIALISASI APLIKASI
// ============================================

function init() {
  console.log("🚀 Memulai aplikasi...");

  // Hapus loadLocal dan loadDummy
  // Langsung fetch dari database
  fetchEmployees();
  fetchOutlets();

  initializePlugins();
  attachEventListeners();
}

// ============================================
// 3. MANAJEMEN DATA (DATABASE)
// ============================================

async function fetchEmployees() {
  // showLoadingSkeleton(); // Aktifkan jika ada skeleton

  try {
    const response = await fetch('api/admin/karyawan/read.php');
    
    if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
    
    const result = await response.json();

    if (result.status === 'error') throw new Error(result.message);

    // Simpan data ke variabel global
    employees = result;
    console.log("✅ Data Karyawan dimuat:", employees.length);

    // Update Tampilan (Sama seperti sebelumnya)
    applyFiltersAndSort();
    renderTable();
    updateSummary();
    
    // Update dropdown filter agar dinamis (opsional, tapi bagus)
    // populateFilterDropdowns(); 
    
  } catch (error) {
    console.error("❌ Error fetching:", error);
    showToast("Gagal memuat data: " + error.message, "error");
  } finally {
    // hideLoadingSkeleton();
  }
}

async function fetchOutlets() {
  try {
    // Panggil API helper yang kita buat di Langkah 2
    const response = await fetch('api/admin/karyawan/option_list.php');
    const result = await response.json();

    if (result.status === 'success') {
      const select = document.getElementById('outlet');
      // Kosongkan opsi lama kecuali yang pertama
      select.innerHTML = '<option value="">Pilih Outlet</option>';
      
      // Loop data dan masukkan ke dropdown
      result.data.forEach(outlet => {
        const option = document.createElement('option');
        option.value = outlet.id_outlet;
        option.textContent = outlet.nama_outlet;
        select.appendChild(option);
      });
    }
  } catch (error) {
    console.error("Gagal memuat outlet:", error);
  }
}

// Hapus fungsi saveToLocalStorage dan loadFromLocalStorage karena sudah database

// ============================================
// 5. INISIALISASI PLUGIN EKSTERNAL (SAMA)
// ============================================
function initializePlugins() {
  $("#quickFilterJabatan").select2({ placeholder: "Semua Jabatan", allowClear: true });
  $("#quickFilterStatus").select2({ placeholder: "Semua Status", allowClear: true, minimumResultsForSearch: -1 });
  $("#jabatan").select2({ dropdownParent: $("#modalBackdrop"), placeholder: "Pilih Jabatan" });
  $("#outlet").select2({ dropdownParent: $("#modalBackdrop"), placeholder: "Pilih Outlet", allowClear: true });
  $("#status_karyawan").select2({ dropdownParent: $("#modalBackdrop"), minimumResultsForSearch: -1 });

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
// 6. EVENT LISTENERS (SAMA)
// ============================================

function attachEventListeners() {
  document.getElementById("searchInput").addEventListener("input", function (e) {
    searchQuery = e.target.value;
    currentPage = 1;
    applyFiltersAndSort();
    renderTable();
  });

  document.getElementById("addBtn").addEventListener("click", () => openModal());
  document.getElementById("addFirstBtn").addEventListener("click", () => openModal()); // Jika ada
  document.getElementById("exportBtn").addEventListener("click", exportData);

  document.getElementById("applyQuickFilterBtn").addEventListener("click", applyQuickFilter);
  document.getElementById("resetQuickFilterBtn").addEventListener("click", resetQuickFilter);
  // document.getElementById("clearFiltersBtn").addEventListener("click", resetQuickFilter);

  document.getElementById("cancelBtn").addEventListener("click", closeModal);
  document.getElementById("modalBackdrop").addEventListener("click", function (e) { if (e.target === this) closeModal(); });

  document.getElementById("employeeForm").addEventListener("submit", handleFormSubmit);

  document.getElementById("confirmCancelBtn").addEventListener("click", closeConfirmModal);
  document.getElementById("confirmActionBtn").addEventListener("click", function () {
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
// 7. FUNGSI FILTER & PENCARIAN (LOGIC SAMA)
// ============================================
function applyQuickFilter() {
  const jabatan = $("#quickFilterJabatan").val();
  const status = $("#quickFilterStatus").val();
  // Tanggal sudah diset event

  activeFilters.jabatan = jabatan || "";
  activeFilters.status = status || "";

  console.log("🔍 Filter:", activeFilters);

  currentPage = 1;
  applyFiltersAndSort();
  renderTable();

  if (activeFilters.jabatan || activeFilters.status || activeFilters.tanggalMulai) {
    showToast("Filter berhasil diterapkan!", "success");
  }
}

function resetQuickFilter() {
  activeFilters = { jabatan: "", status: "", tanggalMulai: "", tanggalAkhir: "" };
  $("#quickFilterJabatan").val(null).trigger("change");
  $("#quickFilterStatus").val(null).trigger("change");
  $("#quickFilterTanggalRange").val("");
  searchQuery = "";
  document.getElementById("searchInput").value = "";

  currentPage = 1;
  applyFiltersAndSort();
  renderTable();
  showToast("Filter berhasil direset!", "success");
}

function applyFiltersAndSort() {
  filteredEmployees = employees.filter((emp) => {
    // Search
    if (searchQuery) {
      const query = searchQuery.toLowerCase();
      const matches =
        (emp.nama_lengkap_ktp || "").toLowerCase().includes(query) ||
        (emp.nama_panggung || "").toLowerCase().includes(query) ||
        (emp.jabatan || "").toLowerCase().includes(query) ||
        (emp.status_karyawan || "").toLowerCase().includes(query) ||
        (emp.id_karyawan || "").toLowerCase().includes(query);
      if (!matches) return false;
    }

    // Filter Jabatan
    if (activeFilters.jabatan && emp.jabatan !== activeFilters.jabatan) return false;

    // Filter Status (Mapping UI -> DB jika perlu, sesuaikan ENUM)
    if (activeFilters.status) {
         // Misal UI Resign, DB Resign. Sesuaikan logika ini.
         let dbStatus = (activeFilters.status === 'Resign') ? 'Resign' : 'Aktif';
         // Cek keduanya biar aman
         if (emp.status_karyawan !== dbStatus && emp.status_karyawan !== activeFilters.status) return false;
    }

    // Filter Tanggal
    if (activeFilters.tanggalMulai && activeFilters.tanggalAkhir) {
      const empDate = new Date(emp.tanggal_bergabung).setHours(0,0,0,0);
      const start = new Date(activeFilters.tanggalMulai).setHours(0,0,0,0);
      const end = new Date(activeFilters.tanggalAkhir).setHours(0,0,0,0);
      if (empDate < start || empDate > end) return false;
    }

    return true;
  });

  // Sorting
  filteredEmployees.sort((a, b) => {
    let valA = a[sortField];
    let valB = b[sortField];

    // Sort Angka/Tanggal vs String
    if (sortField === "tanggal_bergabung" || sortField === "dibuat_kapan") {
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
// 8. FUNGSI RENDER / TAMPILAN (SAMA PERSIS)
// ============================================
function renderTable() {
  const tableBody = document.getElementById("tableBody"); // Pastikan ID di HTML tableBody, bukan employee-table-body
  const emptyState = document.getElementById("emptyState");
  const noResultsState = document.getElementById("noResultsState");
  const tableContainer = document.getElementById("tableContainer");
  const paginationContainer = document.getElementById("paginationContainer");

  emptyState.classList.add("hidden");
  noResultsState.classList.add("hidden");
  tableContainer.classList.add("hidden");
  paginationContainer.classList.add("hidden");

  if (employees.length === 0) {
    emptyState.classList.remove("hidden");
    return;
  }

  if (filteredEmployees.length === 0) {
    noResultsState.classList.remove("hidden");
    return;
  }

  tableContainer.classList.remove("hidden");

  const totalPages = Math.ceil(filteredEmployees.length / itemsPerPage);
  const startIndex = (currentPage - 1) * itemsPerPage;
  const endIndex = startIndex + itemsPerPage;
  const currentEmployees = filteredEmployees.slice(startIndex, endIndex);

  // SESUAIKAN KOLOM DENGAN DESAIN HTML KAMU
  tableBody.innerHTML = currentEmployees.map((emp, index) => `
    <tr class="border-b border-slate-200 hover:bg-slate-50 transition-colors">
      <td class="py-3 px-4 text-center text-slate-600 text-sm">${startIndex + index + 1}</td>
      <td class="py-3 px-4 text-slate-800 text-sm font-medium">${emp.id_karyawan}</td>
      <td class="py-3 px-4 text-slate-800 text-sm font-semibold">${emp.nama_lengkap_ktp}</td>
      <td class="py-3 px-4 text-slate-600 text-sm">${emp.nama_panggung}</td>
      <td class="py-3 px-4 text-slate-800 text-sm">${emp.jabatan}</td>
      <td class="py-3 px-4 text-slate-800 text-sm font-medium text-emerald-600">
        ${emp.nama_outlet ? emp.nama_outlet : '<span class="text-slate-400 italic">- Belum Ada -</span>'}
      </td>
      <td class="py-3 px-4">
        <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold ${
          emp.status_karyawan === "Aktif" ? "bg-green-100 text-green-800" : "bg-red-100 text-red-800"
        }">
          ${emp.status_karyawan}
        </span>
      </td>
      <td class="py-3 px-4 text-slate-600 text-sm">${formatDate(emp.tanggal_bergabung)}</td>
      <td class="py-3 px-4">
        <div class="flex justify-center gap-2">
          <button onclick="editEmployee('${emp.id_karyawan}')" class="p-2 bg-emerald-100 hover:bg-emerald-200 text-emerald-600 rounded-lg transition-colors" title="Edit">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
          </button>
          <button onclick="deleteEmployee('${emp.id_karyawan}')" class="p-2 bg-red-100 hover:bg-red-200 text-red-600 rounded-lg transition-colors" title="Hapus">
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
  info.textContent = `Menampilkan ${Math.min(startIndex + 1, filteredEmployees.length)}-${Math.min(endIndex, filteredEmployees.length)} dari ${filteredEmployees.length} karyawan`;

  let html = `<button onclick="changePage(${currentPage - 1})" ${currentPage === 1 ? "disabled" : ""} class="px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-800 rounded-lg font-medium transition-colors ${currentPage === 1 ? "opacity-50 cursor-not-allowed" : ""}">&laquo;</button>`;
  
  for (let i = 1; i <= totalPages; i++) {
      if (i === 1 || i === totalPages || (i >= currentPage - 1 && i <= currentPage + 1)) {
          html += `<button onclick="changePage(${i})" class="px-4 py-2 rounded-lg font-medium transition-colors ${currentPage === i ? "bg-emerald-600 text-white" : "bg-slate-200 hover:bg-slate-300 text-slate-800"}">${i}</button>`;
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
// 10. FUNGSI UPLOAD FILE (SAMA)
// ============================================
function handleFileUpload(event, fileType) {
  const file = event.target.files[0];
  if (!file) return;

  // Validasi ukuran (5MB)
  const maxSize = 5 * 1024 * 1024; 
  if (file.size > maxSize) {
    showToast("Ukuran file terlalu besar! Maksimal 5MB", "error");
    event.target.value = "";
    return;
  }

  // Validasi tipe
  const allowedTypes = {
    ktp: ["application/pdf", "image/jpeg", "image/jpg", "image/png"],
    kk: ["application/pdf", "image/jpeg", "image/jpg", "image/png"],
    foto: ["image/jpeg", "image/jpg", "image/png"],
    cv: ["application/pdf", "application/msword", "application/vnd.openxmlformats-officedocument.wordprocessingml.document"],
    lamaran: ["application/pdf", "application/msword", "application/vnd.openxmlformats-officedocument.wordprocessingml.document"],
  };

  // (Untuk kesederhanaan, kita skip pengecekan tipe strict di JS, biarkan PHP yang filter)
  // Jika mau ketat, bisa uncomment ini:
  // if (!allowedTypes[fileType].includes(file.type)) { ... }

  // Simpan file object ke variabel global
  uploadedFiles[fileType] = file; 

  // Update preview UI
  const preview = document.getElementById(`preview_${fileType}`);
  const removeBtn = document.getElementById(`remove_${fileType}`);
  preview.textContent = file.name;
  preview.classList.remove("text-slate-600");
  preview.classList.add("text-emerald-700", "font-medium");
  removeBtn.classList.remove("hidden");

  showToast(`File ${fileType.toUpperCase()} dipilih!`, "success");
}

function removeFile(fileType) {
  uploadedFiles[fileType] = null;
  const fileInput = document.getElementById(`file_${fileType}`);
  const preview = document.getElementById(`preview_${fileType}`);
  const removeBtn = document.getElementById(`remove_${fileType}`);

  fileInput.value = "";
  preview.textContent = "Belum ada file";
  preview.classList.remove("text-emerald-700", "font-medium");
  preview.classList.add("text-slate-600");
  removeBtn.classList.add("hidden");
}

window.handleFileUpload = handleFileUpload;
window.removeFile = removeFile;

// ============================================
// 11. FUNGSI MODAL FORM & SUBMIT (DATABASE)
// ============================================

function generateEmployeeId() {
  // Generator ID sederhana berdasarkan data yang ada
  let maxNum = 0;
  employees.forEach((emp) => {
    const match = emp.id_karyawan.match(/EMP-(\d+)/);
    if (match) {
      const num = parseInt(match[1]);
      if (num > maxNum) maxNum = num;
    }
  });
  const newNum = maxNum + 1;
  return `EMP-${String(newNum).padStart(4, "0")}`;
}

function openModal(employee = null) {
  editingEmployee = employee;
  const title = document.getElementById("modalTitle");
  const submitBtn = document.getElementById("submitBtn");
  const timestampInfo = document.getElementById("timestampInfo");

  // Reset files
  resetUploadedFiles();

  if (employee) {
    // EDIT
    title.textContent = "Edit Karyawan";
    submitBtn.innerHTML = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg> Perbarui';

    document.getElementById("id_karyawan").value = employee.id_karyawan;
    document.getElementById("nama_lengkap_ktp").value = employee.nama_lengkap_ktp;
    document.getElementById("nama_panggung").value = employee.nama_panggung;
    document.getElementById("nik").value = employee.nik || "";
    document.getElementById("tempat_lahir").value = employee.tempat_lahir;
    document.getElementById("tanggal_lahir").value = employee.tanggal_lahir;
    document.getElementById("alamat_ktp").value = employee.alamat_ktp;
    document.getElementById("domisili").value = employee.domisili;
    
    $("#jabatan").val(employee.jabatan).trigger("change");
    $("#outlet").val(employee.id_outlet).trigger("change");
    $("#status_karyawan").val(employee.status_karyawan).trigger("change");
    
    document.getElementById("tanggal_bergabung").value = employee.tanggal_bergabung;
    document.getElementById("tanggal_resign").value = employee.tanggal_resign || "";
    document.getElementById("biaya_adm").value = employee.biaya_adm;
    document.getElementById("biaya_salon").value = employee.biaya_salon;

    // Load Existing Files (Hanya nama file untuk preview)
    loadExistingFiles(employee);

    timestampInfo.classList.remove("hidden");
    document.getElementById("dibuatKapan").textContent = formatDateTimeFull(employee.dibuat_kapan);
    document.getElementById("diubahKapan").textContent = formatDateTimeFull(employee.dirubah_kapan);
  } else {
    // ADD
    title.textContent = "Tambah Karyawan Baru";
    submitBtn.innerHTML = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg> Simpan';
    document.getElementById("employeeForm").reset();
    
    const newId = generateEmployeeId();
    document.getElementById("id_karyawan").value = newId;
    
    $("#jabatan").val(null).trigger("change");
    $("#outlet").val(null).trigger("change");
    $("#status_karyawan").val("Aktif").trigger("change");
    timestampInfo.classList.add("hidden");
  }
  document.getElementById("modalBackdrop").classList.remove("hidden");
}

function resetUploadedFiles() {
  const fileTypes = ["ktp", "kk", "foto", "cv", "lamaran"];
  fileTypes.forEach((type) => {
    uploadedFiles[type] = null; // Reset file object
    const fileInput = document.getElementById(`file_${type}`);
    const preview = document.getElementById(`preview_${type}`);
    const removeBtn = document.getElementById(`remove_${type}`);
    if (fileInput) fileInput.value = "";
    if (preview) {
        preview.textContent = "Belum ada file";
        preview.classList.remove("text-emerald-700", "font-medium");
        preview.classList.add("text-slate-600");
    }
    if (removeBtn) removeBtn.classList.add("hidden");
  });
}

function loadExistingFiles(employee) {
    const fileTypes = ["ktp", "kk", "foto", "cv", "lamaran"];
    fileTypes.forEach(type => {
        const fileName = employee[`file_${type}`];
        if(fileName) {
            const preview = document.getElementById(`preview_${type}`);
            if(preview) {
                preview.textContent = fileName;
                preview.classList.remove("text-slate-600");
                preview.classList.add("text-emerald-700", "font-medium");
            }
            // Note: Kita tidak bisa mengisi input file secara programmatic karena security browser
            // Jadi kita hanya update UI previewnya saja.
        }
    });
}

function closeModal() {
  document.getElementById("modalBackdrop").classList.add("hidden");
  document.getElementById("employeeForm").reset();
  resetUploadedFiles();
  editingEmployee = null;
}

// --- SUBMIT KE API ---
async function handleFormSubmit(e) {
  e.preventDefault();

  const formData = new FormData();
  
  // Append Text Data
  formData.append('id_karyawan', document.getElementById("id_karyawan").value);
  formData.append('nama_lengkap', document.getElementById("nama_lengkap_ktp").value.trim());
  formData.append('nama_panggung', document.getElementById("nama_panggung").value.trim());
  formData.append('nik', document.getElementById("nik").value.trim());
  formData.append('tempat_lahir', document.getElementById("tempat_lahir").value.trim());
  formData.append('tanggal_lahir', document.getElementById("tanggal_lahir").value);
  formData.append('alamat_ktp', document.getElementById("alamat_ktp").value.trim());
  formData.append('domisili', document.getElementById("domisili").value.trim());
  formData.append('jabatan', $("#jabatan").val());
  formData.append('id_outlet', $("#outlet").val());
  formData.append('status_karyawan', $("#status_karyawan").val());
  formData.append('tanggal_bergabung', document.getElementById("tanggal_bergabung").value);
  formData.append('tanggal_resign', document.getElementById("tanggal_resign").value);
  formData.append('biaya_adm', document.getElementById("biaya_adm").value || 0);
  formData.append('biaya_salon', document.getElementById("biaya_salon").value || 0);

  // Append Files (Hanya yang diupload baru)
  const fileTypes = ["ktp", "kk", "foto", "cv", "lamaran"];
  fileTypes.forEach(type => {
      if(uploadedFiles[type]) {
          formData.append(`file_${type}`, uploadedFiles[type]);
      }
  });

  let url = editingEmployee ? 'api/admin/karyawan/update.php' : 'api/admin/karyawan/create.php';

  closeModal();

  try {
    const res = await fetch(url, {
        method: 'POST',
        body: formData // FormData otomatis mengatur header
    });
    const result = await res.json();

    if (result.status === 'success') {
       showToast(editingEmployee ? "Data diperbarui!" : "Karyawan ditambahkan!", "success");
       fetchEmployees();
    } else {
       showToast("Gagal: " + result.message, "error");
    }
  } catch (error) {
    console.error(error);
    showToast("Error koneksi server.", "error");
  }
}

// ============================================
// 12. FUNGSI CRUD
// ============================================

function editEmployee(id) {
  const employee = employees.find((e) => e.id_karyawan === id);
  if (employee) openModal(employee);
}

function deleteEmployee(id) {
  const employee = employees.find((e) => e.id_karyawan === id);
  if (!employee) return;

  showConfirmModal(
    "Konfirmasi Hapus",
    `Apakah Anda yakin ingin menghapus karyawan <strong>${employee.nama_lengkap_ktp}</strong>?`,
    async () => {
      try {
          const res = await fetch('api/admin/karyawan/delete.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id_karyawan: id })
          });
          const result = await res.json();

          if (result.status === 'success') {
            showToast("Karyawan berhasil dihapus!", "success");
            fetchEmployees();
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
// 13. FUNGSI EXPORT, CONFIRM MODAL, TOAST, ETC
// ============================================
// (Sama persis seperti script sebelumnya, hanya update nama fungsi export jika perlu)

function exportData() {
  if (employees.length === 0) {
    showToast("Tidak ada data untuk diekspor!", "error");
    return;
  }
  // Logic export CSV sama, hanya mapping field karyawan
  let csvContent = "data:text/csv;charset=utf-8,";
  csvContent += "ID,Nama Lengkap,Panggung,Jabatan,Status,Bergabung\n";
  employees.forEach(function(row) {
      csvContent += `${row.id_karyawan},"${row.nama_lengkap_ktp}","${row.nama_panggung}","${row.jabatan}",${row.status_karyawan},${row.tanggal_bergabung}\n`;
  });
  const encodedUri = encodeURI(csvContent);
  const link = document.createElement("a");
  link.setAttribute("href", encodedUri);
  link.setAttribute("download", "data_karyawan.csv");
  document.body.appendChild(link);
  link.click();
  document.body.removeChild(link);
}

function showConfirmModal(title, message, callback) {
  document.getElementById("confirmTitle").textContent = title;
  document.getElementById("confirmMessage").innerHTML = message;
  confirmCallback = callback;
  document.getElementById("confirmModal").classList.remove("hidden");
}
function closeConfirmModal() {
  document.getElementById("confirmModal").classList.add("hidden");
  confirmCallback = null;
}

function showToast(message, type = "success") {
  let container = document.getElementById("alertContainer");
  if (!container) {
    container = document.createElement("div");
    container.id = "alertContainer";
    container.className = "fixed top-5 right-5 z-50 flex flex-col gap-3 w-full max-w-sm pointer-events-none";
    document.body.appendChild(container);
  }
  
  // ... (Sisa logic toast sama persis dengan master_outlet) ...
  // Agar ringkas saya tidak copy paste ulang CSS classnya karena sama persis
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
  setTimeout(() => {
      const el = document.getElementById(id);
      if(el) { el.classList.add("translate-x-full", "opacity-0"); setTimeout(() => el.remove(), 300); }
  }, 3000);
}

function updateSummary() {
  const activeCount = employees.filter((e) => e.status_karyawan === "Aktif").length;
  const inactiveCount = employees.filter((e) => e.status_karyawan === "Resign" || e.status_karyawan === "Resign").length;
  let latestEmployee = "-";
  if (employees.length > 0) {
    const sorted = [...employees].sort((a, b) => new Date(b.dibuat_kapan) - new Date(a.dibuat_kapan));
    latestEmployee = sorted[0].nama_panggung;
  }
  document.getElementById("totalCount").textContent = employees.length;
  document.getElementById("activeCount").textContent = activeCount;
  document.getElementById("inactiveCount").textContent = inactiveCount;
  document.getElementById("latestEmployee").textContent = latestEmployee;
}

// ============================================
// FUNGSI FORMAT TANGGAL & WAKTU (HELPER)
// ============================================

/**
 * Format tanggal: 15 Jan 2024
 */
function formatDate(dateString) {
  if (!dateString || dateString === '0000-00-00') return "-";
  const date = new Date(dateString);
  // Cek validitas tanggal
  if (isNaN(date.getTime())) return dateString; // Return as-is jika invalid
  
  return date.toLocaleDateString("id-ID", {
    day: "2-digit",
    month: "short",
    year: "numeric",
  });
}

/**
 * Format tanggal & jam lengkap: 15 Januari 2024, 10:30
 */
function formatDateTimeFull(dateString) {
  if (!dateString || dateString === '0000-00-00 00:00:00') return "-";
  const date = new Date(dateString);
  if (isNaN(date.getTime())) return "-";

  return date.toLocaleDateString("id-ID", {
    day: "2-digit",
    month: "long",
    year: "numeric",
    hour: "2-digit",
    minute: "2-digit",
  });
}

/**
 * Memotong teks panjang
 */
function truncate(str, maxLength) {
  if (!str) return "";
  if (str.length <= maxLength) return str;
  return str.substring(0, maxLength) + "...";
}

// Expose Global
window.editEmployee = editEmployee;
window.deleteEmployee = deleteEmployee;
window.changePage = changePage;
window.handleFileUpload = handleFileUpload;
window.removeFile = removeFile;

// START
document.addEventListener("DOMContentLoaded", init);
</script>