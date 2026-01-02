<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ultra Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="shortcut icon" href="source/img/icon.png" type="image/x-icon">
    <style>
        body { font-family: 'Inter', sans-serif; }
        
        /* Animasi Fade In untuk Alert */
        .animate-fade-in { animation: fadeIn 0.5s ease-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
        
        /* Transisi Halus */
        .transition-all-300 { transition: all 0.3s ease-in-out; }
    </style>
    <style>
        @view-transition {
            navigation: auto;
        }
    </style>
</head>
<body class="h-screen w-full bg-gray-50">

    <div class="flex h-full w-full">
        
        <div class="hidden lg:flex w-1/2 bg-slate-900 relative flex-col justify-between p-12 text-white overflow-hidden">
            <div class="absolute inset-0 z-0">
                <img src="https://images.unsplash.com/photo-1550751827-4bd374c3f58b?q=80&w=2070&auto=format&fit=crop" 
                     alt="Background" 
                     class="w-full h-full object-cover opacity-60 mix-blend-overlay">
                <div class="absolute inset-0 bg-gradient-to-br from-slate-900/80 via-blue-900/40 to-slate-900/90"></div>
            </div>

            <div class="relative z-10 flex justify-between items-center w-full">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-white rounded-lg flex items-center justify-center text-blue-900 font-bold text-xl">
                    <img src="source/img/icon.png" alt="Logo Ultra Group" class="w-10 h-10 object-contain">
                    </div>
                    <span class="text-xl font-bold tracking-wide">Ultra Management</span>
                </div>
            </div>

            <div class="relative z-10 mb-8">
                <h1 class="text-5xl font-bold leading-tight mb-4">
                    Edit Smarter. Export Faster. <br>
                    Create Anywhere.
                </h1>
                <p class="text-gray-300 text-lg max-w-md mb-8">
                    From quick social media clips to full-length videos, our powerful editor lets you work seamlessly across devices.
                </p>
                <div class="flex gap-2">
                    <div class="w-8 h-1.5 bg-white rounded-full"></div>
                    <div class="w-2 h-1.5 bg-gray-600 rounded-full"></div>
                    <div class="w-2 h-1.5 bg-gray-600 rounded-full"></div>
                </div>
            </div>
        </div>

        <div class="w-full lg:w-1/2 flex items-center justify-center bg-white p-8 transition-colors duration-300">
            <div class="w-full max-w-[480px]"> 
                
                <div class="mb-8">
                    <h2 id="form-title" class="text-3xl font-bold text-slate-900 mb-2">Selamat Datang</h2>
                    <p id="welcome-text" class="text-gray-500">Silakan masuk ke akun Anda</p>
                </div>

                <?php if(isset($_GET['pesan']) && $_GET['pesan'] == 'gagal'): ?>
                <div class="animate-fade-in mb-6 p-4 rounded-xl bg-red-50 border border-red-100 flex items-start gap-3">
                    <div class="shrink-0 text-red-500 mt-0.5">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5">
                            <path fill-rule="evenodd" d="M2.25 12c0-5.385 4.365-9.75 9.75-9.75s9.75 4.365 9.75 9.75-4.365 9.75-9.75 9.75S2.25 17.385 2.25 12zM12 8.25a.75.75 0 01.75.75v3.75a.75.75 0 01-1.5 0V9a.75.75 0 01.75-.75zm0 8.25a.75.75 0 100-1.5.75.75 0 000 1.5z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-red-800">Login Gagal</h3>
                        <p class="text-sm text-red-600 mt-0.5">Username atau password salah. Silakan coba lagi.</p>
                    </div>
                </div>
                <?php endif; ?>

                <div id="success-message" class="hidden mb-6 p-4 bg-blue-50 border border-blue-100 rounded-xl animate-pulse">
                    <div class="flex items-center gap-3 text-blue-700">
                         <svg class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        <span class="font-medium text-sm">Sedang memproses login...</span>
                    </div>
                </div>

                <form id="login-form" action="api/login_process.php" method="POST" class="space-y-5">
                    
                    <div>
                        <label for="username" id="username-label" class="block text-sm font-medium text-slate-900 mb-1">Username</label>
                        <input type="text" id="username" name="username" placeholder="Masukkan username" required
                            class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-slate-900 focus:ring-1 focus:ring-slate-900 outline-none transition placeholder-gray-400 text-slate-900">
                    </div>

                    <div>
                        <label for="password" id="password-label" class="block text-sm font-medium text-slate-900 mb-1">Password</label>
                        <div class="relative">
                            <input type="password" id="password" name="password" placeholder="••••••••" required
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-slate-900 focus:ring-1 focus:ring-slate-900 outline-none transition placeholder-gray-400 text-slate-900">
                            
                            <button type="button" onclick="togglePassword()" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-slate-900 transition focus:outline-none">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <button type="submit" id="login-button" class="w-full bg-slate-950 text-white font-medium py-3.5 rounded-full hover:bg-slate-800 transition shadow-lg shadow-slate-900/20 transform hover:-translate-y-0.5 active:translate-y-0">
                        Masuk
                    </button>
                </form>

            </div>
        </div>
    </div>

    <script>
        // 1. Fungsi Toggle Password
        function togglePassword() {
            const passInput = document.getElementById('password');
            if (passInput.type === "password") {
                passInput.type = "text";
            } else {
                passInput.type = "password";
            }
        }

        // 2. Element SDK Configuration
        const defaultConfig = {
            // Disesuaikan dengan tema default VidPro
            background_color: "#ffffff", 
            surface_color: "#ffffff",
            text_color: "#0f172a", // Slate-900
            primary_action_color: "#020617", // Slate-950 (Black)
            secondary_action_color: "#64748b", // Slate-500
            form_title: "Selamat Datang",
            welcome_text: "Silakan masuk ke akun Anda",
            login_button_text: "Masuk",
            username_label: "Username",
            password_label: "Password",
            font_family: "Inter",
            font_size: 16
        };

        async function onConfigChange(config) {
            const baseFontStack = 'Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif';
            const customFont = config.font_family || defaultConfig.font_family;
            const baseSize = config.font_size || defaultConfig.font_size;

            // Apply styles based on config
            
            // Background Container Kanan
            const rightPanel = document.querySelector('.w-full.lg\\:w-1\\/2');
            if(rightPanel) {
                rightPanel.style.backgroundColor = config.surface_color || defaultConfig.surface_color;
            }

            // Text Elements
            const formTitle = document.getElementById('form-title');
            if(formTitle) {
                formTitle.style.color = config.text_color || defaultConfig.text_color;
                formTitle.textContent = config.form_title || defaultConfig.form_title;
                formTitle.style.fontSize = `${baseSize * 1.875}px`; // Scala 3xl
                formTitle.style.fontFamily = `${customFont}, ${baseFontStack}`;
            }

            const welcomeText = document.getElementById('welcome-text');
            if(welcomeText) {
                welcomeText.style.color = config.secondary_action_color || defaultConfig.secondary_action_color;
                welcomeText.textContent = config.welcome_text || defaultConfig.welcome_text;
                welcomeText.style.fontSize = `${baseSize}px`;
                welcomeText.style.fontFamily = `${customFont}, ${baseFontStack}`;
            }

            // Labels
            const labels = ['username-label', 'password-label'];
            labels.forEach(id => {
                const el = document.getElementById(id);
                if(el) {
                    el.style.color = config.text_color || defaultConfig.text_color;
                    if(id === 'username-label') el.textContent = config.username_label || defaultConfig.username_label;
                    if(id === 'password-label') el.textContent = config.password_label || defaultConfig.password_label;
                    el.style.fontSize = `${baseSize * 0.875}px`; // Scala sm
                    el.style.fontFamily = `${customFont}, ${baseFontStack}`;
                }
            });

            // Button Style
            const loginButton = document.getElementById('login-button');
            if(loginButton) {
                loginButton.style.backgroundColor = config.primary_action_color || defaultConfig.primary_action_color;
                loginButton.textContent = config.login_button_text || defaultConfig.login_button_text;
                loginButton.style.fontSize = `${baseSize}px`;
                loginButton.style.fontFamily = `${customFont}, ${baseFontStack}`;
            }

            // Input Fields Style
            const inputs = document.querySelectorAll('input[type="text"], input[type="password"]');
            inputs.forEach(input => {
                input.style.fontSize = `${baseSize}px`;
                input.style.fontFamily = `${customFont}, ${baseFontStack}`;
            });
        }

        function mapToCapabilities(config) {
            return {
                recolorables: [
                    {
                        get: () => config.surface_color || defaultConfig.surface_color,
                        set: (value) => {
                            config.surface_color = value;
                            if (window.elementSdk) window.elementSdk.setConfig({ surface_color: value });
                        }
                    },
                    {
                        get: () => config.text_color || defaultConfig.text_color,
                        set: (value) => {
                            config.text_color = value;
                            if (window.elementSdk) window.elementSdk.setConfig({ text_color: value });
                        }
                    },
                    {
                        get: () => config.primary_action_color || defaultConfig.primary_action_color,
                        set: (value) => {
                            config.primary_action_color = value;
                            if (window.elementSdk) window.elementSdk.setConfig({ primary_action_color: value });
                        }
                    }
                ],
                borderables: [],
                fontEditable: {
                    get: () => config.font_family || defaultConfig.font_family,
                    set: (value) => {
                        config.font_family = value;
                        if (window.elementSdk) window.elementSdk.setConfig({ font_family: value });
                    }
                },
                fontSizeable: {
                    get: () => config.font_size || defaultConfig.font_size,
                    set: (value) => {
                        config.font_size = value;
                        if (window.elementSdk) window.elementSdk.setConfig({ font_size: value });
                    }
                }
            };
        }

        function mapToEditPanelValues(config) {
            return new Map([
                ["form_title", config.form_title || defaultConfig.form_title],
                ["welcome_text", config.welcome_text || defaultConfig.welcome_text],
                ["login_button_text", config.login_button_text || defaultConfig.login_button_text],
                ["username_label", config.username_label || defaultConfig.username_label],
                ["password_label", config.password_label || defaultConfig.password_label]
            ]);
        }

        // Initialize Element SDK
        if (window.elementSdk) {
            window.elementSdk.init({
                defaultConfig,
                onConfigChange,
                mapToCapabilities,
                mapToEditPanelValues
            });
        }

        // 3. Form Submission Logic (Animation & Prevent Default)
        document.getElementById('login-form').addEventListener('submit', function(e) {
            e.preventDefault(); 
            
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            
            // Client-side Validation
            if(username.trim() === "" || password.trim() === "") {
                alert("Mohon isi username dan password!");
                return;
            }
            
            // Show Loading
            const successMessage = document.getElementById('success-message');
            if(successMessage) successMessage.classList.remove('hidden');
            
            // Disable UI
            const loginForm = document.getElementById('login-form');
            const btn = document.getElementById('login-button');
            
            loginForm.style.opacity = '0.5';
            loginForm.style.pointerEvents = 'none';
            btn.innerHTML = "Memuat...";
            
            // Submit to Backend after 1s delay
            setTimeout(() => {
                e.target.submit(); 
            }, 1000);
        });
    </script>
</body>
</html>