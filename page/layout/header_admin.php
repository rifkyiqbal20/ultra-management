<?php
// Pastikan session sudah dimulai di file induk (index.php)
$page = isset($url[1]) ? $url[1] : 'dashboard'; 

// Ambil Level User dari Session
$user_level = $_SESSION['level'] ?? 'Karyawan'; // Default Karyawan jika tidak ada session

// --- LOGIKA HAK AKSES MENU ---
// 1. Master Data (Hanya Owner)
$show_master_menu = ($user_level === 'Owner' || $user_level === 'Super Admin');

// 2. Transaksi Harian (Semua bisa akses: Owner & Admin)
$show_transaksi_menu = true; 

// 3. Keuangan (Semua bisa akses, TAPI Cash Flow dibatasi)
$show_keuangan_menu = true;
$show_cash_flow = ($user_level === 'Owner' || $user_level === 'Super Admin');

// --- LOGIKA ACTIVE STATE ---
$group_master    = ['master_outlet', 'master_karyawan', 'master_user'];
$group_transaksi = ['laporan_harian', 'kasbon'];
$group_gaji      = ['slip_gaji', 'rekap_omset', 'rekap_tabungan', 'cash_flow'];

$show_master_group    = in_array($page, $group_master) ? 'block' : 'hidden';
$show_transaksi_group = in_array($page, $group_transaksi) ? 'block' : 'hidden';
$show_gaji_group      = in_array($page, $group_gaji) ? 'block' : 'hidden';

$arrow_master    = in_array($page, $group_master) ? 'rotate-180' : '';
$arrow_transaksi = in_array($page, $group_transaksi) ? 'rotate-180' : '';
$arrow_gaji      = in_array($page, $group_gaji) ? 'rotate-180' : '';

function setActive($page_name, $current_page) {
    if ($page_name == $current_page) {
        return "bg-blue-50 text-blue-600 font-semibold"; 
    } else {
        return "text-gray-700 hover:bg-blue-50 hover:text-blue-600"; 
    }
}

// --- LOGIKA INISIAL NAMA ---
$nama_lengkap = $_SESSION['nama_karyawan'] ?? 'User System';
$pecah_nama = explode(" ", $nama_lengkap);
$inisial = "";
foreach($pecah_nama as $kata) {
    $inisial .= substr($kata, 0, 1);
}
$inisial = strtoupper(substr($inisial, 0, 2)); 
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ultra Management</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script type="text/javascript" src="https://cdn.jsdelivr.net/jquery/latest/jquery.min.js"></script>
  <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
  <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
  <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css">
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
  <link rel="shortcut icon" href="source/img/icon.png" type="image/x-icon">
  <style> body { box-sizing: border-box; } @view-transition { navigation: auto; } </style>
  <base href="<?= $base_url ?>/"> 
</head>

<body class="h-full w-full bg-gray-50">

<nav id="top-nav" class="fixed top-0 left-0 right-0 bg-white shadow-md z-50">
  <div class="flex items-center justify-between px-4 py-3">
    <div class="flex items-center space-x-4">
      <button id="menu-toggle" class="focus:outline-none focus:ring-2 focus:ring-blue-500 rounded-lg md:hidden">
         <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
      </button>
      <div class="flex items-center gap-3">
          <img src="source/img/icon.png" alt="Logo Ultra Group" class="w-10 h-10 object-contain">
          <h1 id="app-title" class="text-2xl font-bold text-blue-600 hidden md:block">Ultra Management</h1>
      </div>
    </div>

    <div class="flex items-center space-x-4">
      <div class="relative"><button id="user-menu-button"
          class="flex items-center space-x-3 p-2 rounded-lg hover:bg-gray-100 transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500">
          <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-blue-600 rounded-full flex items-center justify-center">
            <span class="text-white font-semibold"><?= $inisial ?></span>
          </div>
          <div class="hidden md:block text-left">
            <p class="text-sm font-semibold text-gray-700"><?= $nama_lengkap ?></p>
            <p class="text-xs text-gray-500"><?= $user_level ?></p>
          </div>
          <svg class="w-4 h-4 text-gray-700 transition-transform duration-200" id="user-menu-arrow" fill="none"
            stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
          </svg>
        </button> 
        <div id="user-dropdown" style="display: none;"
          class="absolute right-0 mt-2 w-56 bg-white rounded-lg shadow-lg border border-gray-200 z-50">
          <div class="py-2">
            <a href="admin/profile" class="flex items-center space-x-3 px-4 py-3 hover:bg-gray-50 transition-colors duration-200">
              <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
              </svg><span class="text-sm font-medium text-gray-700">Edit Profile</span> 
            </a>
            <div class="border-t border-gray-200 my-1"></div>
            <a href="<?= $base_url ?>/api/logout.php" onclick="return confirm('Apakah Anda yakin ingin keluar?');"
              class="flex items-center space-x-3 px-4 py-3 hover:bg-red-50 transition-colors duration-200 text-red-600">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
              </svg><span class="text-sm font-medium">Logout</span> 
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</nav>

<aside id="sidebar" class="fixed left-0 top-0 h-full bg-white shadow-lg transition-all duration-300 ease-in-out z-40 w-64 pt-20 hidden md:block">
  <div class="flex flex-col h-full">
    <nav class="flex-1 px-4 py-2 space-y-2 overflow-y-auto">

      <a href="admin/dashboard" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-all duration-200 group <?= setActive('dashboard', $page) ?>">
         <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
         <span class="font-medium whitespace-nowrap">Dashboard</span> 
      </a> 

      <?php if($show_master_menu): ?>
      <div class="menu-group">
        <button onclick="toggleMenu('menu-master', 'arrow-master')" class="w-full flex items-center justify-between px-4 py-3 rounded-lg text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-all duration-200 group focus:outline-none">
          <div class="flex items-center space-x-3">
             <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4" /></svg>
             <span class="font-medium whitespace-nowrap">Master Data</span>
          </div>
          <svg id="arrow-master" class="w-4 h-4 transition-transform duration-200 <?= $arrow_master ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
        </button>
        <div id="menu-master" class="submenu ml-4 mt-1 space-y-1 <?= $show_master_group ?>">
            <a href="admin/master_outlet" class="flex items-center space-x-3 px-4 py-2 rounded-lg text-sm transition-all duration-200 group <?= setActive('master_outlet', $page) ?>">
               <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
               <span class="whitespace-nowrap">Data Outlet</span> 
            </a> 
            <a href="admin/master_karyawan" class="flex items-center space-x-3 px-4 py-2 rounded-lg text-sm transition-all duration-200 group <?= setActive('master_karyawan', $page) ?>">
               <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
               <span class="whitespace-nowrap">Data Karyawan</span> 
            </a>
             <a href="admin/master_user" class="flex items-center space-x-3 px-4 py-2 rounded-lg text-sm transition-all duration-200 group <?= setActive('master_user', $page) ?>">
               <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
               <span class="whitespace-nowrap">Manajemen User</span> 
            </a>
        </div>
      </div>
      <?php endif; ?>

      <div class="menu-group">
        <button onclick="toggleMenu('menu-transaksi', 'arrow-transaksi')" class="w-full flex items-center justify-between px-4 py-3 rounded-lg text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-all duration-200 group focus:outline-none">
          <div class="flex items-center space-x-3">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" /></svg>
            <span class="font-medium whitespace-nowrap">Transaksi Harian</span>
          </div>
          <svg id="arrow-transaksi" class="w-4 h-4 transition-transform duration-200 <?= $arrow_transaksi ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
        </button>
        <div id="menu-transaksi" class="submenu ml-4 mt-1 space-y-1 <?= $show_transaksi_group ?>">
           <a href="admin/laporan_harian" class="flex items-center space-x-3 px-4 py-2 rounded-lg text-sm transition-all duration-200 group <?= setActive('laporan_harian', $page) ?>">
               <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
               <span class="whitespace-nowrap">Input Laporan</span> 
           </a> 
           <a href="admin/kasbon" class="flex items-center space-x-3 px-4 py-2 rounded-lg text-sm transition-all duration-200 group <?= setActive('kasbon', $page) ?>">
               <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
               <span class="whitespace-nowrap">Data Kasbon</span> 
           </a>
        </div>
      </div>

      <div class="menu-group">
        <button onclick="toggleMenu('menu-gaji', 'arrow-gaji')" class="w-full flex items-center justify-between px-4 py-3 rounded-lg text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-all duration-200 group focus:outline-none">
          <div class="flex items-center space-x-3">
             <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
             <span class="font-medium whitespace-nowrap">Keuangan</span>
          </div>
          <svg id="arrow-gaji" class="w-4 h-4 transition-transform duration-200 <?= $arrow_gaji ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
        </button>
        <div id="menu-gaji" class="submenu ml-4 mt-1 space-y-1 <?= $show_gaji_group ?>">
           <a href="admin/slip_gaji" class="flex items-center space-x-3 px-4 py-2 rounded-lg text-sm transition-all duration-200 group <?= setActive('slip_gaji', $page) ?>">
             <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
             <span class="whitespace-nowrap">Generate Slip</span> 
           </a>
           <a href="admin/rekap_omset" class="flex items-center space-x-3 px-4 py-2 rounded-lg text-sm transition-all duration-200 group <?= setActive('rekap_omset', $page) ?>">
             <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path></svg>
             <span class="whitespace-nowrap">Rekap Omset</span> 
           </a>
           <a href="admin/rekap_tabungan" class="flex items-center space-x-3 px-4 py-2 rounded-lg text-sm transition-all duration-200 group <?= setActive('rekap_tabungan', $page) ?>">
             <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
             <span class="whitespace-nowrap">Rekap Tabungan</span> 
           </a>

           <?php if($show_cash_flow): ?>
           <a href="admin/cash_flow" class="flex items-center space-x-3 px-4 py-2 rounded-lg text-sm transition-all duration-200 group <?= setActive('cash_flow', $page) ?>">
             <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
             <span class="whitespace-nowrap">Cash Flow</span> 
           </a>
           <?php endif; ?>
        </div>
      </div>
      
    </nav>
  </div>
</aside>

<main id="main-content" class="pt-20 mt-4 md:ml-64 transition-all duration-300 min-h-screen p-6">