</main>
<footer class="w-full bg-white border-t border-slate-200 py-6 mt-8 no-print">
  <div class="max-w-7xl mx-auto px-4">
    <div class="text-center">
      <p class="text-sm text-slate-600">© <?= date('Y') ?> Jenama Site. All rights reserved.</p>
    </div>
  </div>
</footer>
<script>
// ==========================================
// 1. LOGIC TOGGLE MENU (SESUAI HEADER PHP)
// ==========================================
// Fungsi ini dipanggil oleh onclick="..." di HTML header
function toggleMenu(menuId, arrowId) {
    const menu = document.getElementById(menuId);
    const arrow = document.getElementById(arrowId);
    
    if (menu.classList.contains('hidden')) {
        // Buka Menu
        menu.classList.remove('hidden');
        menu.classList.add('block');
        arrow.classList.add('rotate-180');
    } else {
        // Tutup Menu
        menu.classList.add('hidden');
        menu.classList.remove('block');
        arrow.classList.remove('rotate-180');
    }
}

// ==========================================
// 2. LOGIC SIDEBAR RESPONSIVE (MOBILE/DESKTOP)
// ==========================================
const menuToggle = document.getElementById("menu-toggle"); // Tombol Hamburger
const sidebar = document.getElementById("sidebar");        // Sidebar Kiri
const mainContent = document.getElementById("main-content"); // Konten Kanan

// Cek apakah mode mobile
function isMobile() {
    return window.innerWidth < 768;
}

// Fungsi Buka Sidebar
function openSidebar() {
    sidebar.classList.remove("hidden");
    
    if (isMobile()) {
        // Mobile: Sidebar menimpa konten (Z-index tinggi sudah diatur di CSS Tailwind)
        sidebar.style.transform = "translateX(0)";
    } else {
        // Desktop: Sidebar menggeser konten
        mainContent.style.marginLeft = "256px"; 
    }
}

// Fungsi Tutup Sidebar
function closeSidebar() {
    if (isMobile()) {
        sidebar.classList.add("hidden");
    } else {
        // Desktop: Sidebar tidak perlu ditutup sepenuhnya (opsional), 
        // tapi jika ingin fitur collapse, bisa diatur disini.
        // Untuk saat ini kita biarkan desktop selalu terbuka sesuai desain layout.
    }
}

// Event Listener Tombol Hamburger
if (menuToggle) {
    menuToggle.addEventListener("click", function() {
        if (sidebar.classList.contains("hidden")) {
            openSidebar();
        } else {
            sidebar.classList.add("hidden");
        }
    });
}

// Handle Resize Window
window.addEventListener("resize", function() {
    if (!isMobile()) {
        // Jika layar dibesarkan ke mode Desktop, pastikan sidebar muncul & rapi
        sidebar.classList.remove("hidden");
        sidebar.classList.add("block");
        mainContent.style.marginLeft = "256px";
    } else {
        // Jika layar dikecilkan ke Mobile, sembunyikan sidebar & reset margin
        sidebar.classList.add("hidden");
        sidebar.classList.remove("block");
        mainContent.style.marginLeft = "0";
    }
});

// Jalankan sekali saat load untuk memastikan layout benar
window.dispatchEvent(new Event('resize'));


// ==========================================
// 3. LOGIC USER DROPDOWN (PROFIL DI KANAN ATAS)
// ==========================================
document.addEventListener("DOMContentLoaded", function () {
    const userMenuButton = document.getElementById("user-menu-button");
    const userDropdown = document.getElementById("user-dropdown");
    const userMenuArrow = document.getElementById("user-menu-arrow");

    // Cek dulu apakah elemen ada agar tidak error null
    if (userMenuButton && userDropdown && userMenuArrow) {
        let dropdownOpen = false;

        userMenuButton.addEventListener("click", function (e) {
            e.preventDefault();
            e.stopPropagation();
            dropdownOpen = !dropdownOpen;

            if (dropdownOpen) {
                userDropdown.style.display = "block";
                userMenuArrow.style.transform = "rotate(180deg)";
            } else {
                userDropdown.style.display = "none";
                userMenuArrow.style.transform = "rotate(0deg)";
            }
        });

        // Tutup dropdown jika klik di luar
        document.addEventListener("click", function (e) {
            if (!userMenuButton.contains(e.target) && !userDropdown.contains(e.target)) {
                if (dropdownOpen) {
                    dropdownOpen = false;
                    userDropdown.style.display = "none";
                    userMenuArrow.style.transform = "rotate(0deg)";
                }
            }
        });
    }
});
</script>

</body>
</html>