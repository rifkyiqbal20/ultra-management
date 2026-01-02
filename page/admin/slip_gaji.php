<style>
/* STYLE ASLI (TIDAK DIUBAH) */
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
.modal-scroll::-webkit-scrollbar { width: 8px; height: 8px; }
.modal-scroll::-webkit-scrollbar-track { background: #f1f5f9; }
.modal-scroll::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
.modal-scroll::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
</style>

<div id="alertContainer" class="fixed top-4 right-4 z-[100] w-full max-w-md"></div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
  <div class="bg-white rounded-lg shadow-sm p-6">
    <div class="flex items-center justify-between">
      <div><p class="text-slate-600 text-sm mb-2">Total Slip Gaji</p><p id="totalCount" class="text-3xl font-bold text-slate-800">0</p></div>
      <div class="w-12 h-12 bg-emerald-600 rounded-lg flex items-center justify-center"><svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg></div>
    </div>
  </div>
  <div class="bg-white rounded-lg shadow-sm p-6">
    <div class="flex items-center justify-between">
      <div><p class="text-slate-600 text-sm mb-2">Total Gaji Kotor</p><p id="totalGajiKotor" class="text-2xl font-bold text-slate-800">Rp 0</p></div>
      <div class="w-12 h-12 bg-blue-500 rounded-lg flex items-center justify-center"><svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
    </div>
  </div>
  <div class="bg-white rounded-lg shadow-sm p-6">
    <div class="flex items-center justify-between">
      <div><p class="text-slate-600 text-sm mb-2">Total Potongan</p><p id="totalPotongan" class="text-2xl font-bold text-slate-800">Rp 0</p></div>
      <div class="w-12 h-12 bg-red-500 rounded-lg flex items-center justify-center"><svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/></svg></div>
    </div>
  </div>
  <div class="bg-white rounded-lg shadow-sm p-6">
    <div class="flex items-center justify-between">
      <div><p class="text-slate-600 text-sm mb-2">Total Gaji Bersih</p><p id="totalGajiBersih" class="text-2xl font-bold text-slate-800">Rp 0</p></div>
      <div class="w-12 h-12 bg-green-500 rounded-lg flex items-center justify-center"><svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
    </div>
  </div>
</div>

<div class="bg-white rounded-lg shadow-sm p-6 mb-6">
  <h2 class="text-xl font-bold text-slate-800 mb-4">Filter Data</h2>
  <div class="flex flex-col lg:flex-row gap-4 items-end">
    <div class="flex-1 w-full"><label class="block mb-2 font-medium text-slate-800 text-sm">Filter Karyawan</label> <select id="quickFilterKaryawan" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 text-slate-800"><option value="">Semua Karyawan</option></select></div>
    <div class="flex-1 w-full"><label class="block mb-2 font-medium text-slate-800 text-sm">Filter Bulan</label> 
      <select id="quickFilterBulan" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 text-slate-800">
        <option value="">Semua Bulan</option><option value="1">Januari</option><option value="2">Februari</option><option value="3">Maret</option><option value="4">April</option><option value="5">Mei</option><option value="6">Juni</option><option value="7">Juli</option><option value="8">Agustus</option><option value="9">September</option><option value="10">Oktober</option><option value="11">November</option><option value="12">Desember</option>
      </select>
    </div>
    <div class="flex-1 w-full"><label class="block mb-2 font-medium text-slate-800 text-sm">Filter Tahun</label> <select id="quickFilterTahun" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 text-slate-800"><option value="">Semua Tahun</option></select></div>
    <div class="flex-1 w-full"><label class="block mb-2 font-medium text-slate-800 text-sm">Rentang Tanggal</label><div class="relative"><input type="text" id="quickFilterTanggalRange" placeholder="Pilih rentang" class="w-full px-4 py-2 border border-slate-300 rounded-lg"><svg class="w-5 h-5 absolute right-3 top-2.5 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg></div></div>
    <div class="flex gap-2"><button id="applyQuickFilterBtn" class="px-6 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-medium">Filter</button> <button id="resetQuickFilterBtn" class="px-6 py-2 bg-slate-200 hover:bg-slate-300 text-slate-800 rounded-lg font-medium">Reset</button></div>
  </div>
</div>

<div class="bg-white rounded-lg shadow-sm p-6">
  <div class="mb-4"><h2 class="text-2xl font-bold text-slate-800">Daftar Slip Gaji Karyawan</h2></div>
  <div class="flex flex-col lg:flex-row gap-4 items-start lg:items-center justify-between mb-6">
    <div class="flex flex-wrap gap-2">
        <button id="addBtn" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-medium flex items-center gap-2"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg> Tambah Slip Gaji</button>
        <button id="exportBtn" class="px-4 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg font-medium flex items-center gap-2"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg> Export</button>
    </div>
    <div class="w-full lg:w-96"><div class="relative"><input type="text" id="searchInput" placeholder="Cari slip..." class="w-full pl-10 pr-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 text-slate-800"><svg class="w-5 h-5 absolute left-3 top-2.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg></div></div>
  </div>

  <div id="emptyState" class="text-center py-16 hidden">
    <svg class="w-24 h-24 mx-auto mb-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
    <h3 class="text-xl font-semibold text-slate-800 mb-2">Belum Ada Data</h3>
    <button id="addFirstBtn" class="px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-medium">Tambah Slip Gaji</button>
  </div>
  <div id="noResultsState" class="text-center py-16 hidden">
    <svg class="w-24 h-24 mx-auto mb-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
    <h3 class="text-xl font-semibold text-slate-800 mb-2">Data Tidak Ditemukan</h3>
    <button id="clearFiltersBtn" class="px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-medium">Reset Filter &amp; Pencarian</button>
  </div>

  <div id="tableContainer" class="overflow-x-auto">
    <table class="w-full min-w-full">
      <thead>
        <tr class="border-b-2 border-slate-200">
          <th class="text-center py-3 px-4 w-16">No</th>
          <th class="text-left py-3 px-4 cursor-pointer hover:bg-slate-50" data-sort="id_slip">ID Slip</th>
          <th class="text-left py-3 px-4 cursor-pointer hover:bg-slate-50" data-sort="nama_karyawan">Karyawan</th>
          <th class="text-center py-3 px-4 cursor-pointer hover:bg-slate-50" data-sort="periode">Periode</th>
          <th class="text-center py-3 px-4 cursor-pointer hover:bg-slate-50" data-sort="tgl_generate">Tgl Generate</th>
          <th class="text-center py-3 px-4">Kehadiran</th>
          <th class="text-right py-3 px-4 cursor-pointer hover:bg-slate-50" data-sort="total_pendapatan_kotor">Gaji Kotor</th>
          <th class="text-right py-3 px-4 cursor-pointer hover:bg-slate-50" data-sort="total_potongan">Potongan</th>
          <th class="text-right py-3 px-4 cursor-pointer hover:bg-slate-50" data-sort="gaji_bersih">Gaji Bersih</th>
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

<div id="modalBackdrop" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden backdrop-blur-sm">
  <div class="bg-white rounded-2xl shadow-2xl w-full max-w-4xl mx-4 max-h-[90vh] overflow-y-auto flex flex-col">
    
    <div class="bg-slate-800 px-6 py-4 rounded-t-2xl flex justify-between items-center sticky top-0 z-10">
        <div><h2 class="text-xl font-bold text-white tracking-wide">GENERATE SLIP GAJI</h2><p class="text-slate-400 text-xs">PT. ULTRA GROUP</p></div>
        <button onclick="closeModal()" class="text-slate-400 hover:text-white"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
    </div>

    <div class="p-6 space-y-6 bg-slate-50">
        <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-200 grid grid-cols-1 md:grid-cols-3 gap-4">
            <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Karyawan</label><select id="id_karyawan" class="w-full border-slate-300 rounded-lg text-sm"></select></div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Bulan</label>
                <select id="periode_bulan" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm">
                    <option value="">Pilih Bulan</option><option value="1">Januari</option><option value="2">Februari</option><option value="3">Maret</option><option value="4">April</option><option value="5">Mei</option><option value="6">Juni</option><option value="7">Juli</option><option value="8">Agustus</option><option value="9">September</option><option value="10">Oktober</option><option value="11">November</option><option value="12">Desember</option>
                </select>
            </div>
            <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Tahun</label><input type="number" id="periode_tahun" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm" value="2025"></div>
            <div class="md:col-span-3 flex justify-end">
                <button type="button" onclick="calculateSalary()" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-semibold shadow-md flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg> Hitung Gaji
                </button>
            </div>
        </div>

        <div id="calculationError" class="hidden bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded shadow-sm">
            <h3 class="font-bold">Gagal Menghitung</h3><p class="text-sm mt-1" id="calculationErrorMsg"></p>
        </div>

        <div id="calculationResult" class="hidden space-y-6">
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-4 py-3 bg-slate-100 border-b border-slate-200 flex justify-between items-center">
                    <h3 class="font-bold text-slate-700 text-sm">LOG VOUCHER HARIAN</h3>
                    <span class="text-xs bg-slate-200 text-slate-600 px-2 py-1 rounded font-mono" id="label_hari_kerja">0 Hari Kerja</span>
                </div>
                <div class="max-h-60 overflow-y-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-slate-50 text-slate-500 sticky top-0">
                            <tr><th class="px-4 py-2 font-medium">Tanggal</th><th class="px-4 py-2 text-center">Voucher</th><th class="px-4 py-2">Keterangan</th><th class="px-4 py-2 text-right">Tabungan</th></tr>
                        </thead>
                        <tbody id="table_log_harian" class="text-slate-700 divide-y divide-slate-100"></tbody>
                    </table>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
                <h3 class="font-bold text-slate-700 text-sm mb-4 border-b pb-2">RINCIAN POTONGAN</h3>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between"><span>Tabungan Wajib</span><span class="font-mono font-medium text-red-600" id="val_pot_tabungan">Rp 0</span></div>
                    <div class="flex justify-between"><span>Biaya Salon</span><span class="font-mono font-medium text-red-600" id="val_pot_salon">Rp 0</span></div>
                    <div class="flex justify-between"><span>Potongan Admin</span><span class="font-mono font-medium text-red-600" id="val_pot_adm">Rp 0</span></div>
                    <div class="flex justify-between bg-red-50 px-2 py-1 rounded hidden" id="row_charge_admin"><span class="text-red-700 font-semibold">Charge Absensi</span><span class="font-mono font-bold text-red-700" id="val_pot_charge">Rp 0</span></div>
                </div>
            </div>

            <div class="space-y-3">
                <div class="border border-rose-200 rounded-lg bg-rose-50 overflow-hidden">
                    <div class="px-4 py-2 flex justify-between items-center"><span class="text-sm font-bold text-rose-700">Kasbon Kesehatan</span><span class="text-sm font-mono font-bold text-rose-700" id="total_kasbon_kesehatan">Rp 0</span></div>
                    <div class="px-4 py-2 bg-white border-t border-rose-100 text-xs" id="list_kasbon_kesehatan"></div>
                </div>
                <div class="border border-purple-200 rounded-lg bg-purple-50 overflow-hidden">
                    <div class="px-4 py-2 flex justify-between items-center"><span class="text-sm font-bold text-purple-700">Kasbon Seragam</span><span class="text-sm font-mono font-bold text-purple-700" id="total_kasbon_seragam">Rp 0</span></div>
                    <div class="px-4 py-2 bg-white border-t border-purple-100 text-xs" id="list_kasbon_seragam"></div>
                </div>
                 <div class="border border-orange-200 rounded-lg bg-orange-50 overflow-hidden">
                    <div class="px-4 py-2 flex justify-between items-center"><span class="text-sm font-bold text-orange-700">Kasbon Lainnya</span><span class="text-sm font-mono font-bold text-orange-700" id="total_kasbon_lainnya">Rp 0</span></div>
                     <div class="px-4 py-2 bg-white border-t border-orange-100 text-xs" id="list_kasbon_lainnya"></div>
                </div>
            </div>

            <div class="bg-slate-800 rounded-xl p-5 text-white shadow-lg">
                <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-4">Ringkasan Pembayaran</h3>
                <div class="flex justify-between text-sm mb-2"><span class="text-slate-300">Total Pendapatan</span><span class="font-mono font-medium text-emerald-400" id="final_gaji_kotor">Rp 0</span></div>
                <div class="flex justify-between text-sm mb-2"><span class="text-slate-300">Total Hari Kerja</span><span class="font-mono" id="final_hari_kerja">0 Hari</span></div>
                <div class="flex justify-between text-sm mb-2"><span class="text-slate-300">Kembalian Sukarela</span><span class="font-mono font-bold text-emerald-400" id="final_kembalian_sukarela">+ Rp 0</span></div>
                <div class="flex justify-between text-sm mb-4 pb-4 border-b border-slate-600"><span class="text-slate-300">Total Potongan</span><span class="font-mono font-medium text-red-400" id="final_total_potongan">Rp 0</span></div>
                <div class="flex justify-between items-center"><span class="text-lg font-bold">Gaji Bersih</span><span class="text-2xl font-bold font-mono text-emerald-400" id="final_gaji_bersih">Rp 0</span></div>
            </div>
        </div> 
    </div>

    <div class="bg-white border-t border-slate-200 px-6 py-4 rounded-b-2xl flex justify-end gap-3 sticky bottom-0 z-10">
        <button type="button" onclick="closeModal()" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl font-semibold transition-all text-sm">Batal</button>
        <button type="button" id="btnSaveSlip" onclick="saveSlipGaji()" class="hidden px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-semibold transition-all flex items-center gap-2 text-sm">Simpan & Finalisasi</button>
    </div>
  </div>
</div>

<div id="modalPreview" class="fixed inset-0 bg-black bg-opacity-75 flex items-center justify-center z-[60] hidden backdrop-blur-sm print:hidden">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-5xl mx-4 flex flex-col max-h-[95vh] overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex justify-between items-center bg-slate-50">
            <h3 class="font-bold text-slate-700 text-lg flex items-center gap-2">Preview Slip Gaji</h3>
            <button onclick="document.getElementById('modalPreview').classList.add('hidden')" class="text-slate-400 hover:text-red-500"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
        </div>
        <div class="flex-1 overflow-y-auto p-8 bg-slate-100 flex justify-center">
          <div id="printableArea" class="bg-white p-10 shadow-lg w-full max-w-4xl border border-slate-200 text-slate-800 h-fit">
              <div class="flex justify-between items-start border-b-2 border-slate-800 pb-6 mb-6">
                  <div><h1 class="text-3xl font-bold tracking-widest text-slate-900">ULTRA GROUP</h1><p class="text-xs uppercase tracking-wide font-bold text-slate-500 mt-1">Slip Gaji Karyawan</p></div>
                  <div class="text-right"><div class="text-sm font-bold text-slate-800" id="prev_periode"></div><div class="text-xs text-slate-500" id="prev_id_slip"></div></div>
              </div>
              <div class="bg-slate-50 rounded-lg p-4 mb-8 border border-slate-200">
                  <div class="grid grid-cols-2 gap-x-12 gap-y-2 text-sm">
                      <div class="flex justify-between"><span class="text-slate-500">Nama</span><span class="font-bold uppercase text-slate-800" id="prev_nama">-</span></div>
                      <div class="flex justify-between"><span class="text-slate-500">ID</span><span class="font-mono font-medium text-slate-800" id="prev_nik">-</span></div>
                      <div class="flex justify-between"><span class="text-slate-500">Jabatan</span><span class="font-medium text-slate-800" id="prev_jabatan">-</span></div>
                      <div class="flex justify-between"><span class="text-slate-500">Kehadiran</span><span class="font-bold text-slate-800"><span id="prev_hadir">0</span> Hari</span></div>
                  </div>
              </div>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                  <div>
                      <h4 class="font-bold text-xs uppercase text-slate-500 border-b-2 border-slate-300 pb-2 mb-3">Rincian Kehadiran & Voucher</h4>
                      <table class="w-full text-xs border-collapse">
                          <thead class="bg-slate-100 text-slate-600"><tr><th class="py-2 px-2 text-left">Tgl</th><th class="py-2 px-2 text-center">Vcr</th><th class="py-2 px-2 text-left">Ket</th><th class="py-2 px-2 text-right">Tabungan</th></tr></thead>
                          <tbody id="prev_table_harian" class="divide-y divide-slate-100 text-slate-700"></tbody>
                      </table>
                  </div>
                  <div class="flex flex-col gap-6">
                      <div><h4 class="font-bold text-xs uppercase text-emerald-700 border-b-2 border-emerald-200 pb-2 mb-3">Rincian Potongan Wajib</h4><div id="prev_container_potongan_wajib" class="space-y-2 text-xs"></div></div>
                      <div><h4 class="font-bold text-xs uppercase text-red-700 border-b-2 border-red-200 pb-2 mb-3">Rincian Lainnya (Kasbon)</h4><div id="prev_container_kasbon_lainnya" class="space-y-2 text-xs"></div></div>
                  </div>
              </div>
              <div class="border-t-2 border-slate-800 pt-4 mb-12">
                  <div class="flex justify-between items-center mb-2"><span class="text-sm font-medium text-slate-600">Total Pendapatan</span><span class="text-sm font-bold text-slate-800" id="prev_gaji_kotor">Rp 0</span></div>
                  <div class="flex justify-between items-center mb-4"><span class="text-sm font-medium text-slate-600">Total Potongan</span><span class="text-sm font-bold text-red-600" id="prev_potongan">- Rp 0</span></div>
                  <div class="flex justify-between items-center bg-emerald-50 p-4 rounded-lg border border-emerald-100"><span class="text-lg font-bold text-emerald-900 uppercase">Gaji Bersih</span><span class="text-2xl font-bold text-emerald-700" id="prev_gaji_bersih">Rp 0</span></div>
              </div>
              <div class="grid grid-cols-2 gap-12 text-center text-xs text-slate-500">
                  <div><p class="mb-20">Penerima,</p><p class="font-bold text-slate-800 border-t border-slate-300 inline-block px-10 pt-2" id="prev_ttd_nama">( ... )</p></div>
                  <div><p class="mb-20">Admin,</p><p class="font-bold text-slate-800 border-t border-slate-300 inline-block px-10 pt-2" id="prev_ttd_admin">( ... )</p></div>
              </div>
              <div class="mt-8 text-center text-[10px] text-slate-300 italic">Generated System: <span id="prev_timestamp"></span></div>
          </div>
        </div>
        <div class="px-6 py-4 border-t border-slate-200 bg-white flex justify-end gap-3">
            <button onclick="document.getElementById('modalPreview').classList.add('hidden')" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg font-semibold text-sm">Tutup</button>
            <button onclick="downloadPDF()" class="px-6 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-lg font-semibold text-sm flex items-center gap-2">Download PDF</button>
        </div>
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
// 1. GLOBAL VARIABLES & UTILS
// ============================================
let slipGajiData = [], filteredSlipGaji = [], karyawanList = [], outletList = [], userPJ = [], currentUser = null;
let currentCalculation = null;
let currentPreviewId = null; // <--- VARIABEL BARU UNTUK FIX DOWNLOAD PDF

const itemsPerPage = 10; let currentPage = 1; let searchQuery = ""; 
let sortField = "tgl_generate"; let sortDirection = "desc"; 
let confirmCallback = null;
let activeFilters = { karyawan: "", bulan: "", tahun: "", tanggalMulai: "", tanggalAkhir: "" };

const HARGA_VOUCHER = 150000;
const ABSEN_OPTIONS = ["Mens", "Lct", "Off", "Skt", "PK", "Resign"];

// Helper Functions
function formatCurrency(v) { return "Rp " + parseFloat(v).toLocaleString("id-ID"); }
function formatNumber(v) { return parseInt(v).toLocaleString("id-ID"); }
function formatRupiah(el) { el.value = formatNumber(parseMoney(el.value)); }
function parseMoney(v) { return parseInt(v.replace(/\./g, "")) || 0; }
function formatDate(s) { if(!s) return "-"; return new Date(s).toLocaleDateString("id-ID", {day:'numeric', month:'short', year:'numeric'}); }

function showToast(msg, type="success") {
    let cont = document.getElementById("alertContainer");
    if(!cont) { cont=document.createElement("div"); cont.id="alertContainer"; cont.className="fixed top-5 right-5 z-[100] flex flex-col gap-3 w-64"; document.body.appendChild(cont); }
    const el = document.createElement("div");
    el.className = `p-4 rounded shadow-lg border-l-4 ${type==='success'?'bg-green-50 border-green-500 text-green-800':'bg-red-50 border-red-500 text-red-800'}`;
    el.innerHTML = msg;
    cont.appendChild(el); setTimeout(()=>el.remove(), 3000);
}

function showConfirmModal(t, m, cb) { 
    document.getElementById("confirmTitle").textContent=t; 
    document.getElementById("confirmMessage").textContent=m; 
    confirmCallback=cb; 
    document.getElementById("confirmModal").classList.remove("hidden"); 
}
function closeConfirmModal() { document.getElementById("confirmModal").classList.add("hidden"); }

// FILTER LOGIC
function applyQuickFilter() {
    activeFilters.karyawan = $("#quickFilterKaryawan").val();
    activeFilters.bulan = document.getElementById("quickFilterBulan").value;
    activeFilters.tahun = document.getElementById("quickFilterTahun").value;
    currentPage = 1; applyFiltersAndSort(); renderTable();
    if(activeFilters.karyawan || activeFilters.bulan || activeFilters.tahun || activeFilters.tanggalMulai) showToast("Filter diterapkan!");
}

function resetQuickFilter() {
    activeFilters = { karyawan: "", bulan: "", tahun: "", tanggalMulai: "", tanggalAkhir: "" };
    $("#quickFilterKaryawan").val(null).trigger("change");
    document.getElementById("quickFilterBulan").value = "";
    document.getElementById("quickFilterTahun").value = "";
    $("#quickFilterTanggalRange").val("");
    searchQuery = ""; document.getElementById("searchInput").value = "";
    currentPage = 1; applyFiltersAndSort(); renderTable(); showToast("Filter direset", "info");
}

function applyFiltersAndSort() {
    filteredSlipGaji = slipGajiData.filter(s => {
        if(searchQuery && !s.nama_karyawan.toLowerCase().includes(searchQuery.toLowerCase())) return false;
        if(activeFilters.karyawan && s.id_karyawan != activeFilters.karyawan) return false;
        if(activeFilters.bulan && s.periode_bulan != activeFilters.bulan) return false;
        if(activeFilters.tahun && s.periode_tahun != activeFilters.tahun) return false;
        if(activeFilters.tanggalMulai) {
            const d = new Date(s.tgl_generate).setHours(0,0,0,0);
            const start = new Date(activeFilters.tanggalMulai).setHours(0,0,0,0);
            const end = new Date(activeFilters.tanggalAkhir).setHours(0,0,0,0);
            if(d < start || d > end) return false;
        }
        return true;
    });
    filteredSlipGaji.sort((a,b) => {
        let valA = a[sortField], valB = b[sortField];
        if(sortField === 'tgl_generate') return sortDirection==='asc' ? new Date(valA)-new Date(valB) : new Date(valB)-new Date(valA);
        if(['total_pendapatan_kotor','total_potongan','gaji_bersih'].includes(sortField)) return sortDirection==='asc' ? parseFloat(valA)-parseFloat(valB) : parseFloat(valB)-parseFloat(valA);
        return sortDirection==='asc' ? (valA>valB?1:-1) : (valA<valB?1:-1);
    });
}

// ============================================
// 2. MAIN LOGIC (INIT & FETCH)
// ============================================
function init() {
  console.log("🚀 Payroll App Started...");
  const today = new Date().toISOString().split("T")[0];
  const bulkDate = document.getElementById("bulkDate");
  if(bulkDate) bulkDate.value = today;
  
  fetchOptions().then(() => fetchSlipGaji());
  initializePlugins();
  attachEventListeners();
}

async function fetchOptions() {
    try {
        const res = await fetch('api/transaksi/laporan/get_options.php'); 
        const data = await res.json();
        karyawanList = data.karyawan_slip || [];
        outletList = data.outlet || [];
        userPJ = data.users_pj || [];
        currentUser = data.current_user;
        populateDropdowns();
    } catch (error) { console.error("Gagal load options:", error); }
}

async function fetchSlipGaji() {
    try {
        const response = await fetch('api/transaksi/gaji/read.php'); 
        const result = await response.json();
        if (result.status === 'error') throw new Error(result.message);
        slipGajiData = result;
        applyFiltersAndSort(); renderTable(); updateSummary();
    } catch (error) { showToast("Gagal memuat data: " + error.message, "error"); }
}

// ============================================
// 3. EVENT LISTENERS
// ============================================
function initializePlugins() {
    $("#id_karyawan").select2({ dropdownParent: $("#modalBackdrop"), placeholder: "Pilih Karyawan" });
    $("#quickFilterKaryawan").select2({ placeholder: "Filter Karyawan", allowClear: true });
    if($("#quickFilterTanggalRange").length) {
        $("#quickFilterTanggalRange").daterangepicker({ autoUpdateInput: false, locale: { cancelLabel: "Clear", format: "DD MMM YYYY" } });
        $("#quickFilterTanggalRange").on('apply.daterangepicker', function(ev, picker) { $(this).val(picker.startDate.format('DD MMM YYYY') + ' - ' + picker.endDate.format('DD MMM YYYY')); activeFilters.tanggalMulai = picker.startDate.format('YYYY-MM-DD'); activeFilters.tanggalAkhir = picker.endDate.format('YYYY-MM-DD'); applyQuickFilter(); });
        $("#quickFilterTanggalRange").on('cancel.daterangepicker', function() { $(this).val(''); activeFilters.tanggalMulai = ''; activeFilters.tanggalAkhir = ''; applyQuickFilter(); });
    }
}

function attachEventListeners() {
    document.getElementById("searchInput").addEventListener("input", (e) => { searchQuery = e.target.value; currentPage=1; applyFiltersAndSort(); renderTable(); });
    document.getElementById("addBtn").addEventListener("click", openModal);
    if(document.getElementById("addFirstBtn")) document.getElementById("addFirstBtn").addEventListener("click", openModal);
    document.getElementById("exportBtn").addEventListener("click", exportData);
    
    document.getElementById("applyQuickFilterBtn").addEventListener("click", applyQuickFilter);
    document.getElementById("resetQuickFilterBtn").addEventListener("click", resetQuickFilter);
    if(document.getElementById("clearFiltersBtn")) document.getElementById("clearFiltersBtn").addEventListener("click", resetQuickFilter);
    
    document.getElementById("confirmCancelBtn").addEventListener("click", closeConfirmModal);
    document.getElementById("confirmActionBtn").addEventListener("click", () => { if(confirmCallback) confirmCallback(); closeConfirmModal(); });
    
    document.querySelectorAll("th[data-sort]").forEach(th => th.addEventListener("click", function() {
        const f = this.dataset.sort; if(sortField===f) sortDirection = sortDirection==='asc'?'desc':'asc'; else { sortField=f; sortDirection='asc'; } applyFiltersAndSort(); renderTable();
    }));
}

function populateDropdowns() {
    const opts = karyawanList.map(k => `<option value="${k.id_karyawan}">${k.nama_panggung} (${k.id_karyawan})</option>`).join("");
    if(document.getElementById("id_karyawan")) document.getElementById("id_karyawan").innerHTML = '<option value="">Pilih Karyawan</option>' + opts;
    if(document.getElementById("quickFilterKaryawan")) document.getElementById("quickFilterKaryawan").innerHTML = '<option value="">Semua Karyawan</option>' + opts;
}

// ============================================
// 4. CALCULATE LOGIC
// ============================================
async function calculateSalary() {
    const idKaryawan = $("#id_karyawan").val();
    const bulan = $("#periode_bulan").val();
    const tahun = $("#periode_tahun").val();
    
    const resultContainer = document.getElementById("calculationResult");
    const btnSave = document.getElementById("btnSaveSlip");
    const errorContainer = document.getElementById("calculationError");
    const errorMsg = document.getElementById("calculationErrorMsg");
    
    resultContainer.classList.add("hidden"); 
    btnSave.classList.add("hidden"); 
    if(errorContainer) errorContainer.classList.add("hidden");

    if(!idKaryawan || !bulan || !tahun) { showToast("Lengkapi data!", "error"); return; }

    try {
        const url = `api/transaksi/gaji/calculate.php?id_karyawan=${idKaryawan}&bulan=${bulan}&tahun=${tahun}`;
        const response = await fetch(url);
        const result = await response.json();

        if(result.status === 'error') {
            errorMsg.textContent = result.message;
            errorContainer.classList.remove("hidden");
            return; 
        }

        currentCalculation = result.data;
        const d = result.data; const k = d.keuangan;

        document.getElementById("label_hari_kerja").textContent = d.statistik.hari_kerja + " Hari Kerja";
        const tbodyLog = document.getElementById("table_log_harian");
        
        tbodyLog.innerHTML = d.list_harian.map((row, index) => {
            let ketHTML = '';
            if (row.is_manual) {
                let opts = `<option value="">- Kosong -</option>` + ABSEN_OPTIONS.map(o => `<option value="${o}" ${row.keterangan===o?'selected':''}>${o}</option>`).join('');
                ketHTML = `<select onchange="updateKet(${index}, this.value)" class="w-full border-slate-300 rounded text-xs py-1">${opts}</select>`;
            } else {
                ketHTML = `<span class="text-slate-700 font-medium">${row.keterangan || '-'}</span>`;
            }
            const bgClass = row.jml_voucher === 0 ? 'bg-slate-50' : 'hover:bg-emerald-50';
            return `
                <tr class="${bgClass} border-b border-slate-100 last:border-0">
                    <td class="px-4 py-2 font-mono text-xs text-slate-600">${formatDate(row.tanggal)}</td>
                    <td class="px-4 py-2 text-center text-xs font-bold ${row.jml_voucher>0?'text-emerald-600':'text-slate-400'}">${row.jml_voucher}</td>
                    <td class="px-4 py-2 text-xs">${ketHTML}</td>
                    <td class="px-4 py-2 text-right text-slate-600 text-xs">${formatCurrency(row.wajib)}</td>
                </tr>`;
        }).join("");

        document.getElementById("val_pot_tabungan").textContent = formatCurrency(k.potongan_wajib);
        document.getElementById("val_pot_salon").textContent = formatCurrency(k.potongan_salon);
        document.getElementById("val_pot_adm").textContent = formatCurrency(k.potongan_adm);
        document.getElementById("val_pot_charge").textContent = formatCurrency(k.potongan_charge);
        if(k.potongan_charge > 0) document.getElementById("row_charge_admin").classList.remove("hidden"); else document.getElementById("row_charge_admin").classList.add("hidden");

        renderKasbon("Kesehatan", d.list_kasbon);
        renderKasbon("Seragam", d.list_kasbon);
        renderKasbon("Lainnya", d.list_kasbon, true);

        document.getElementById("final_gaji_kotor").textContent = formatCurrency(k.gaji_kotor);
        document.getElementById("final_hari_kerja").textContent = d.statistik.hari_kerja + " Hari";
        document.getElementById("final_total_potongan").textContent = "- " + formatCurrency(k.total_potongan);
        document.getElementById("final_kembalian_sukarela").textContent = "+ " + formatCurrency(k.kembalian_sukarela);
        document.getElementById("final_gaji_bersih").textContent = formatCurrency(k.gaji_bersih);

        // Inject Info Pencairan (Jika Resign)
        const oldRowCair = document.getElementById("row_ui_pencairan"); if(oldRowCair) oldRowCair.remove();
        if (k.pencairan_tabungan > 0) {
            const parent = document.getElementById("final_kembalian_sukarela").parentNode; 
            const divCair = document.createElement("div");
            divCair.id = "row_ui_pencairan";
            divCair.className = "flex justify-between items-center mb-2 text-sm bg-emerald-600 text-white px-2 py-1 rounded shadow-sm";
            divCair.innerHTML = `<span>Pencairan Tabungan (Resign)</span><span class="font-mono font-bold">+ ${formatCurrency(k.pencairan_tabungan)}</span>`;
            parent.insertAdjacentElement('afterend', divCair);
        }

        resultContainer.classList.remove("hidden");
        
        if (d.allow_finalize) {
            btnSave.classList.remove("hidden");
            if(errorContainer) errorContainer.classList.add("hidden");
        } else {
            btnSave.classList.add("hidden");
            errorMsg.textContent = d.finalize_message;
            errorContainer.classList.remove("hidden");
        }

    } catch (e) { console.error(e); showToast("Error Sistem: " + e.message, "error"); }
}

function updateKet(index, val) { if(currentCalculation) currentCalculation.list_harian[index].keterangan = val; }

function renderKasbon(target, list, isOther=false) {
    const items = list.filter(k => isOther ? (k.kategori!=='Kesehatan' && k.kategori!=='Seragam') : k.kategori===target);
    const total = items.reduce((s, k) => s + parseFloat(k.nominal), 0);
    const suffix = isOther ? 'lainnya' : target.toLowerCase();
    document.getElementById(`total_kasbon_${suffix}`).textContent = formatCurrency(total);
    const cont = document.getElementById(`list_kasbon_${suffix}`);
    if(items.length===0) cont.innerHTML = '<p class="text-slate-400 italic text-center py-1">Tidak ada data</p>';
    else cont.innerHTML = items.map(k => `<div class="flex justify-between py-1 border-b border-slate-100"><span>${formatDate(k.tanggal_kasbon)} <i class="text-slate-400">(${k.keterangan||'-'})</i></span><span class="font-mono">${formatCurrency(k.nominal)}</span></div>`).join("");
}

async function saveSlipGaji() {
    if(!currentCalculation) return;
    if(!confirm("Yakin simpan slip gaji ini?")) return;

    const payload = {
        id_karyawan: $("#id_karyawan").val(),
        periode_bulan: $("#periode_bulan").val(),
        periode_tahun: $("#periode_tahun").val(),
        tgl_generate: new Date().toISOString().split("T")[0],
        total_kehadiran: currentCalculation.statistik.hari_kerja,
        total_voucher: currentCalculation.keuangan.gaji_kotor, 
        total_pendapatan_kotor: currentCalculation.keuangan.gaji_kotor,
        total_potongan: currentCalculation.keuangan.total_potongan,
        gaji_bersih: currentCalculation.keuangan.gaji_bersih,
        detail_harian: currentCalculation.list_harian,
        detail_potongan: { ...currentCalculation.keuangan, rincian_kasbon: currentCalculation.list_kasbon }
    };

    try {
        const res = await fetch('api/transaksi/gaji/create.php', { method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify(payload) });
        const result = await res.json();
        if(result.status === 'success') { showToast("Slip Gaji tersimpan!", "success"); closeModal(); fetchSlipGaji(); } 
        else { showToast("Gagal: " + result.message, "error"); }
    } catch (e) { showToast("Error koneksi server", "error"); }
}

function openModal() {
  document.getElementById("modalBackdrop").classList.remove("hidden");
  $("#id_karyawan").val("").trigger("change"); $("#periode_bulan").val("").trigger("change");
  document.getElementById("calculationResult").classList.add("hidden");
  document.getElementById("btnSaveSlip").classList.add("hidden");
  const err = document.getElementById("calculationError"); if(err) err.classList.add("hidden");
  currentCalculation = null;
}
function closeModal() { document.getElementById("modalBackdrop").classList.add("hidden"); }

// ============================================
// REVISI PREVIEW SLIP (FIT TO PAGE + TOTAL ROW)
// ============================================
function previewSlip(id) {
    currentPreviewId = id; // Simpan ID untuk download

    const slip = slipGajiData.find(s => s.id_slip === id);
    if(!slip) return;
    
    let k = {}; try { k = JSON.parse(slip.json_detail_potongan); } catch(e){}
    let h = []; try { h = JSON.parse(slip.json_detail_harian); } catch(e){}

    // --- 1. RENDER TABEL HARIAN & HITUNG TOTAL ---
    let htmlHarian = '';
    let sumVoucherQty = 0;
    let sumTabungan = 0;

    if(h && h.length) {
        // A. Loop Baris Data
        htmlHarian = h.map(d => {
            // Akumulasi Total
            sumVoucherQty += parseInt(d.jml_voucher || 0);
            sumTabungan += parseFloat(d.wajib || 0);

            // Render Baris (Dipadatkan: py-0.5 dan text-[9px])
            return `
            <tr class="border-b border-slate-200 text-[9px] hover:bg-slate-50">
                <td class="py-0.5 px-2 font-mono text-slate-500">${formatDate(d.tanggal).substr(0,6)}</td>
                <td class="py-0.5 px-2 text-center font-bold text-slate-700">${d.jml_voucher}</td>
                <td class="py-0.5 px-2 text-slate-500 italic truncate max-w-[100px]">${d.keterangan||'-'}</td>
                <td class="py-0.5 px-2 text-right text-slate-600">${d.wajib>0 ? formatNumber(d.wajib) : '-'}</td>
            </tr>`;
        }).join("");

        // B. Tambahkan Baris TOTAL (Sesuai Request)
        htmlHarian += `
            <tr class="bg-slate-200 font-bold text-[9px] border-t-2 border-slate-400">
                <td class="py-1 px-2 text-left uppercase">Total</td>
                <td class="py-1 px-2 text-center text-slate-800">${formatNumber(sumVoucherQty)}</td>
                <td class="py-1 px-2 text-left text-slate-800">${slip.total_kehadiran} Hari Hadir</td>
                <td class="py-1 px-2 text-right text-slate-800">${formatCurrency(sumTabungan)}</td>
            </tr>
        `;

    } else { 
        htmlHarian = `<tr><td colspan="4" class="text-center italic py-4">Data tidak tersedia</td></tr>`; 
    }

    // --- 2. RENDER RINCIAN POTONGAN (HALAMAN 2) ---
    const renderRow = (l, v, c='text-slate-800') => `<div class="flex justify-between border-b border-slate-100 pb-1"><span class="text-slate-600">${l}</span><span class="font-medium ${c}">${formatCurrency(v)}</span></div>`;
    
    let htmlWajib = '';
    htmlWajib += renderRow("Adm", k.potongan_adm || 0);
    htmlWajib += renderRow("Salon", k.potongan_salon || 0);
    htmlWajib += renderRow("Simpanan Wajib", k.potongan_wajib || 0);
    if(k.potongan_charge > 0) htmlWajib += renderRow("Charge Absensi", k.potongan_charge, 'text-red-600 font-bold');

    let htmlKasbon = '';
    const kasbons = k.rincian_kasbon || [];
    if(kasbons.length) {
        kasbons.forEach(kb => {
            htmlKasbon += `<div class="flex justify-between border-b border-slate-100 pb-1"><span class="text-slate-600">${kb.kategori} (${formatDate(kb.tanggal_kasbon)})</span><span class="font-medium text-slate-800">${formatCurrency(kb.nominal)}</span></div>`;
        });
    } else { htmlKasbon = '<span class="italic text-slate-400">Tidak ada kasbon</span>'; }

    // --- 3. INFO SALDO TABUNGAN ---
    const sAwal = k.info_saldo_awal || 0;
    const sMasuk = k.info_masuk_bulan_ini || 0;
    const sKeluar = (k.info_keluar_bulan_ini || 0) + (k.pencairan_resign || 0);
    const sAkhir = k.info_saldo_akhir || 0;

    // --- 4. KONSTRUKSI HTML FINAL ---
    const content = `
    <div class="page-1 pb-4">
        <div class="flex justify-between items-start border-b-2 border-slate-800 pb-4 mb-4">
            <div><h1 class="text-2xl font-bold tracking-widest text-slate-900">ULTRA GROUP</h1><p class="text-[10px] uppercase tracking-wide font-bold text-slate-500 mt-1">Slip Gaji Karyawan</p></div>
            <div class="text-right"><div class="text-sm font-bold text-slate-800">${slip.periode.toUpperCase()}</div><div class="text-[10px] text-slate-500">ID: ${slip.id_slip}</div></div>
        </div>

        <div class="bg-slate-50 rounded p-3 mb-4 border border-slate-200">
            <div class="grid grid-cols-2 gap-x-8 gap-y-1 text-xs">
                <div class="flex justify-between"><span class="text-slate-500">Nama</span><span class="font-bold uppercase text-slate-800">${slip.nama_karyawan}</span></div>
                <div class="flex justify-between"><span class="text-slate-500">ID</span><span class="font-mono font-medium text-slate-800">${slip.id_karyawan}</span></div>
                <div class="flex justify-between"><span class="text-slate-500">Jabatan</span><span class="font-medium text-slate-800 text-right">${karyawanList.find(x=>x.id_karyawan==slip.id_karyawan)?.jabatan || '-'}</span></div>
            </div>
        </div>

        <div>
            <h4 class="font-bold text-[10px] uppercase text-slate-500 border-b border-slate-300 pb-1 mb-2">Rincian Kehadiran</h4>
            <table class="w-full border-collapse">
                <thead class="bg-slate-100 text-slate-600 text-[9px]">
                    <tr>
                        <th class="py-1 px-2 text-left w-1/6">Tgl</th>
                        <th class="py-1 px-2 text-center w-1/6">Vcr</th>
                        <th class="py-1 px-2 text-left w-2/6">Ket</th>
                        <th class="py-1 px-2 text-right w-2/6">Tabungan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    ${htmlHarian}
                </tbody>
            </table>
        </div>
    </div>

    <div class="html2pdf__page-break"></div>

    <div class="page-2 pt-6 pb-20 min-h-[600px] flex flex-col justify-between">
        <h4 class="font-bold text-xs uppercase text-slate-800 border-b-2 border-slate-800 pb-2 mb-6">Rincian Keuangan</h4>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-6">
            <div><h4 class="font-bold text-[10px] uppercase text-emerald-700 border-b border-emerald-200 pb-1 mb-2">Potongan Wajib</h4><div class="space-y-1 text-[10px]">${htmlWajib}</div></div>
            <div><h4 class="font-bold text-[10px] uppercase text-red-700 border-b border-red-200 pb-1 mb-2">Kasbon Lainnya</h4><div class="space-y-1 text-[10px]">${htmlKasbon}</div></div>
        </div>

        <div class="border-t-2 border-slate-800 pt-4 mb-6">
            <div class="flex justify-between items-center mb-1"><span class="text-xs font-medium text-slate-600">Total Pendapatan</span><span class="text-xs font-bold text-slate-800">${formatCurrency(slip.total_pendapatan_kotor)}</span></div>
            <div class="flex justify-between items-center mb-1"><span class="text-xs font-medium text-slate-600">Total Potongan</span><span class="text-xs font-bold text-red-600">- ${formatCurrency(slip.total_potongan)}</span></div>
            ${k.kembalian_sukarela > 0 ? `<div class="flex justify-between items-center mb-1"><span class="text-xs font-medium text-slate-600">Kembalian Sukarela</span><span class="text-xs font-bold text-emerald-600">+ ${formatCurrency(k.kembalian_sukarela)}</span></div>` : ''}
            ${k.pencairan_resign > 0 ? `<div class="flex justify-between items-center mb-1 border-t border-dashed border-slate-300 pt-1"><span class="text-xs font-bold text-emerald-800 uppercase">Pencairan Tabungan</span><span class="text-xs font-bold text-emerald-800">+ ${formatCurrency(k.pencairan_resign)}</span></div>` : ''}
            
            <div class="flex justify-between items-center bg-emerald-50 p-3 rounded border border-emerald-100 mt-3">
                <span class="text-sm font-bold text-emerald-900 uppercase">Gaji Bersih</span>
                <span class="text-xl font-bold text-emerald-700">${formatCurrency(slip.gaji_bersih)}</span>
            </div>
        </div>

        <div class="mt-4 border border-slate-300 rounded bg-slate-50 p-2 mb-8">
            <h4 class="font-bold text-slate-700 border-b border-slate-300 pb-1 mb-2 text-[10px]">Info Saldo Tabungan Wajib</h4>
            <div class="grid grid-cols-4 gap-2 text-center text-[10px]">
                <div><div class="text-slate-500">Awal</div><div class="font-medium">${formatCurrency(sAwal)}</div></div>
                <div><div class="text-slate-500">Masuk</div><div class="font-medium text-emerald-600">+${formatCurrency(sMasuk)}</div></div>
                <div><div class="text-slate-500">Keluar</div><div class="font-medium text-red-600">-${formatCurrency(sKeluar)}</div></div>
                <div><div class="text-slate-500">Akhir</div><div class="font-bold text-slate-800 border-t border-slate-300 pt-1">${formatCurrency(sAkhir)}</div></div>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-12 text-center text-[10px] text-slate-500 mt-auto">
            <div><p class="mb-12">Penerima,</p><p class="font-bold text-slate-800 border-t border-slate-300 inline-block px-8 pt-1">( ${slip.nama_karyawan} )</p></div>
            <div><p class="mb-12">Admin,</p><p class="font-bold text-slate-800 border-t border-slate-300 inline-block px-8 pt-1">( ${slip.dibuat_oleh} )</p></div>
        </div>
        <div class="mt-4 text-center text-[9px] text-slate-300 italic">Gen: ${new Date().toLocaleString()}</div>
    </div>
    `;

    document.getElementById("printableArea").innerHTML = content;
    document.getElementById("modalPreview").classList.remove("hidden");
}

function downloadPDF() {
    // FIX: Gunakan variabel global currentPreviewId untuk mencari data, BUKAN scraping DOM
    if (!currentPreviewId) return showToast("Error: ID tidak ditemukan", "error");
    
    const slip = slipGajiData.find(s => s.id_slip === currentPreviewId);
    if (!slip) return showToast("Data slip tidak ditemukan", "error");

    const element = document.getElementById('printableArea');
    const opt = { 
        margin: [5, 10, 10, 10], 
        filename: `Slip_${slip.id_slip}_${slip.nama_karyawan}.pdf`, 
        image: { type: 'jpeg', quality: 0.98 }, 
        html2canvas: { scale: 2, useCORS: true }, 
        jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' },
        pagebreak: { mode: ['css', 'legacy'] }
    };
    html2pdf().set(opt).from(element).save();
}

// UTILS & HELPER
function deleteSlipGaji(id) {
    showConfirmModal("Konfirmasi Hapus", "Yakin hapus slip gaji ini? Status kasbon tidak akan kembali.", async () => {
        try {
            await fetch('api/transaksi/gaji/delete.php', { method: 'POST', body: JSON.stringify({ id_slip: id }) });
            showToast("Terhapus", "success"); fetchSlipGaji();
        } catch(e) { showToast("Error", "error"); }
    });
}

function exportData() {
    if(slipGajiData.length===0) return showToast("Tidak ada data", "error");
    let csv = "data:text/csv;charset=utf-8,ID,Karyawan,Periode,Tgl Generate,Hadir,Gaji Kotor,Potongan,Gaji Bersih\n";
    slipGajiData.forEach(s => csv += `${s.id_slip},"${s.nama_karyawan}","${s.periode}",${s.tgl_generate},${s.total_kehadiran},${s.total_pendapatan_kotor},${s.total_potongan},${s.gaji_bersih}\n`);
    const link = document.createElement("a"); link.href = encodeURI(csv); link.download="slip_gaji.csv"; link.click();
}

function updateSummary() {
    document.getElementById("totalCount").textContent = slipGajiData.length;
    document.getElementById("totalGajiBersih").textContent = formatCurrency(slipGajiData.reduce((a,b)=>a+parseFloat(b.gaji_bersih),0));
    document.getElementById("totalGajiKotor").textContent = formatCurrency(slipGajiData.reduce((a,b)=>a+parseFloat(b.total_pendapatan_kotor),0));
    document.getElementById("totalPotongan").textContent = formatCurrency(slipGajiData.reduce((a,b)=>a+parseFloat(b.total_potongan),0));
}

function renderTable() {
    const tbody = document.getElementById("tableBody");
    const start = (currentPage-1)*itemsPerPage;
    const pageData = filteredSlipGaji.slice(start, start+itemsPerPage);
    if(pageData.length === 0) { tbody.innerHTML = `<tr><td colspan="10" class="text-center py-8 text-slate-400">Tidak ada data</td></tr>`; return; }
    tbody.innerHTML = pageData.map((s, i) => `
        <tr class="border-b hover:bg-slate-50">
            <td class="text-center py-3 text-sm">${start+i+1}</td>
            <td class="px-4 py-3 font-medium text-sm">#${s.id_slip}</td>
            <td class="px-4 py-3 font-semibold text-sm">${s.nama_karyawan}</td>
            <td class="text-center px-4 py-3 text-sm"><span class="bg-emerald-100 text-emerald-700 px-2 py-1 rounded text-xs">${s.periode}</span></td>
            <td class="text-center px-4 py-3 text-sm">${formatDate(s.tgl_generate)}</td>
            <td class="text-center px-4 py-3 text-sm">${s.total_kehadiran} Hari</td>
            <td class="text-right px-4 py-3 font-bold text-blue-600 text-sm">${formatCurrency(s.total_pendapatan_kotor)}</td>
            <td class="text-right px-4 py-3 text-red-600 text-sm">${formatCurrency(s.total_potongan)}</td>
            <td class="text-right px-4 py-3 font-bold text-emerald-600 text-sm">${formatCurrency(s.gaji_bersih)}</td>
            <td class="text-center px-4 py-3 flex justify-center gap-2">
                <button onclick="previewSlip('${s.id_slip}')" class="p-2 bg-indigo-100 text-indigo-600 rounded hover:bg-indigo-200"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg></button>
                <button onclick="deleteSlipGaji('${s.id_slip}')" class="p-2 bg-red-100 text-red-600 rounded hover:bg-red-200"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>
            </td>
        </tr>
    `).join("");
    renderPagination();
}

function renderPagination() {
    const totalPages = Math.ceil(filteredSlipGaji.length/itemsPerPage);
    const cont = document.getElementById("paginationContainer");
    if(totalPages<=1) { cont.classList.add("hidden"); return; }
    cont.classList.remove("hidden");
    document.getElementById("paginationInfo").textContent = `Page ${currentPage} of ${totalPages}`;
    let html=''; for(let i=1;i<=totalPages;i++) html+=`<button onclick="changePage(${i})" class="px-3 py-1 rounded ${i===currentPage?'bg-emerald-600 text-white':'bg-slate-200'} mx-1">${i}</button>`;
    document.getElementById("paginationButtons").innerHTML = html;
}
window.changePage = (p) => { currentPage = p; renderTable(); };

document.addEventListener("DOMContentLoaded", init);
</script>