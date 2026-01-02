<!doctype html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ultra Management</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
  <link rel="shortcut icon" href="source/img/icon.png" type="image/x-icon">
  <base href="<?= $base_url ?>/"> 
  <style>
    body {
      box-sizing: border-box;
    }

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

    @keyframes fadeIn {
      from {
        opacity: 0;
      }

      to {
        opacity: 1;
      }
    }

    @keyframes slideInUp {
      from {
        opacity: 0;
        transform: translateY(20px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .modal-overlay {
      animation: fadeIn 0.3s ease-out;
    }

    .modal-content {
      animation: slideInUp 0.3s ease-out;
    }

    @media print {
      body {
        background: white !important;
      }

      .no-print {
        display: none !important;
      }

      .print-full-width {
        max-width: 100% !important;
      }
    }
  </style>
  <style>
    @view-transition {
      navigation: auto;
    }
  </style>
</head>

<body class="w-full min-h-full bg-gradient-to-br from-purple-50 via-white to-purple-50"><!-- Alert Container -->
  <div id="alertContainer" class="fixed top-4 right-4 z-50 w-full max-w-md no-print">
    <!-- Alerts will be inserted here -->
  </div><!-- Navigation Bar -->
  <nav class="w-full bg-white shadow-sm border-b border-slate-200 no-print sticky top-0 z-40">
    <div class="max-w-7xl mx-auto px-4 py-3">
      <div class="flex items-center justify-between"><!-- Logo & Brand -->
        <div class="flex items-center gap-3">
          <img src="source/img/icon.png" alt="Logo Ultra Group" class="w-10 h-10 object-contain">
          <h1 id="app-title" class="text-2xl font-bold text-blue-600 hidden md:block">Ultra Management</h1>
        </div><!-- User Profile -->
        <div class="relative"><button onclick="toggleDropdown()"
            class="flex items-center gap-2 px-3 py-2 rounded-lg active:bg-slate-100 transition-all">
            <div class="...">
                <span id="header_initials" class="text-white font-bold text-sm">--</span>
            </div>
            <div class="hidden sm:block text-left">
                <p id="header_nama" class="text-sm font-semibold text-slate-800">Loading...</p>
                <p id="header_id" class="text-xs text-slate-500">...</p>
            </div>
            <svg id="dropdownIcon" class="w-4 h-4 text-slate-600 transition-transform" fill="none" stroke="currentColor"
              viewbox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
          </button> <!-- Dropdown Menu -->
          <div id="dropdownMenu"
            class="hidden absolute right-0 mt-2 w-56 bg-white rounded-lg shadow-lg border border-slate-200 overflow-hidden">
            <div class="px-4 py-3 border-b border-slate-100">
                <p id="dropdown_nama" class="text-sm font-semibold text-slate-800"></p>
                <p id="dropdown_email" class="text-xs text-slate-500"></p>
                <p id="dropdown_id" class="text-xs text-slate-500 mt-1"></p>
            </div>
            <div class="py-2"><button onclick="editProfile()"
                class="w-full px-4 py-2.5 text-left text-sm text-slate-700 active:bg-slate-50 transition-colors flex items-center gap-3">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg> Edit Profile </button> <button onclick="logout()"
                class="w-full px-4 py-2.5 text-left text-sm text-red-600 active:bg-red-50 transition-colors flex items-center gap-3">
                <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg> Logout </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </nav>