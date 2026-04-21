<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Masuk - Sistem Peminjaman Alat</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#faf5ff',
                            100: '#f3e8ff',
                            500: '#a855f7',
                            600: '#9333ea',
                            700: '#7e22ce',
                            900: '#581c87',
                        }
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'float-delayed': 'float 6s ease-in-out 3s infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-20px)' },
                        }
                    }
                }
            }
        }
    </script>

    <style>
        body {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        
        /* Sembunyikan scrollbar tapi tetap bisa scroll jika konten panjang */
        ::-webkit-scrollbar {
            width: 0px;
            background: transparent;
        }

        .input-focus-ring:focus-within {
            box-shadow: 0 0 0 4px rgba(147, 51, 234, 0.15);
            border-color: #9333ea;
        }
    </style>
</head>
<body class="bg-slate-50 h-screen overflow-hidden text-gray-800 relative flex items-center justify-center">

    <div class="absolute top-0 right-0 w-[50vw] h-[50vw] max-w-[500px] max-h-[500px] rounded-full bg-brand-50 blur-3xl opacity-70 pointer-events-none transform translate-x-1/3 -translate-y-1/3"></div>
    <div class="absolute bottom-0 left-0 w-[60vw] h-[60vw] max-w-[600px] max-h-[600px] rounded-full bg-brand-100 blur-3xl opacity-50 pointer-events-none transform -translate-x-1/3 translate-y-1/3"></div>

    <div class="w-full max-w-md px-6 py-10 sm:p-10 relative z-10 bg-white/90 backdrop-blur-xl rounded-[2.5rem] shadow-[0_20px_50px_rgba(0,0,0,0.05)] border border-white">
        
        <div class="mb-10 text-center">
            <div class="w-16 h-16 mx-auto bg-brand-50 text-brand-600 rounded-2xl flex items-center justify-center text-3xl mb-6 shadow-sm border border-brand-100">
                <i class="fas fa-screwdriver-wrench"></i>
            </div>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900 tracking-tight mb-2">Selamat Datang</h1>
            <p class="text-gray-500 font-medium text-sm sm:text-base leading-relaxed">
                Sistem Peminjaman Alat<br>SMKN Situraja
            </p>
        </div>

        <?php if (session()->getFlashdata('error')): ?>
        <div id="alert-error" class="mb-6 p-4 rounded-2xl bg-red-50 border border-red-100 flex items-start gap-3">
            <i class="fas fa-circle-exclamation text-red-500 mt-0.5"></i>
            <div class="flex-1 text-left">
                <p class="text-sm font-semibold text-red-800">Gagal Masuk</p>
                <p class="text-xs text-red-600 mt-1"><?= session()->getFlashdata('error') ?></p>
            </div>
            <button onclick="document.getElementById('alert-error').style.display='none'" class="text-red-400 hover:text-red-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <?php endif; ?>

        <form action="<?= base_url('login/process') ?>" method="POST" id="loginForm" novalidate class="space-y-5 text-left">
            <?= csrf_field() ?>

            <div>
                <label for="username" class="block text-sm font-bold text-gray-700 mb-1.5 ml-1">Username</label>
                <div class="relative rounded-2xl bg-gray-50 border-2 border-transparent transition-all duration-200 input-focus-ring flex items-center">
                    <div class="pl-4 pr-3 text-gray-400">
                        <i class="fas fa-user text-sm"></i>
                    </div>
                    <input type="text" id="username" name="username" required
                           class="w-full bg-transparent py-3.5 pr-4 text-sm font-semibold text-gray-900 placeholder-gray-400 outline-none"
                           placeholder="Masukkan username Anda"
                           value="<?= old('username') ?>">
                </div>
                <p id="username-error" class="hidden text-xs text-red-500 mt-1.5 ml-1 font-medium"></p>
            </div>

            <div>
                <div class="flex justify-between items-center mb-1.5 ml-1">
                    <label for="password" class="block text-sm font-bold text-gray-700">Kata Sandi</label>
                </div>
                <div class="relative rounded-2xl bg-gray-50 border-2 border-transparent transition-all duration-200 input-focus-ring flex items-center">
                    <div class="pl-4 pr-3 text-gray-400">
                        <i class="fas fa-lock text-sm"></i>
                    </div>
                    <input type="password" id="password" name="password" required
                           class="w-full bg-transparent py-3.5 pr-12 text-sm font-semibold text-gray-900 placeholder-gray-400 outline-none"
                           placeholder="••••••••">
                    <button type="button" id="togglePassword" class="absolute right-4 text-gray-400 hover:text-brand-600 transition-colors">
                        <i class="far fa-eye text-sm"></i>
                    </button>
                </div>
                <p id="password-error" class="hidden text-xs text-red-500 mt-1.5 ml-1 font-medium"></p>
            </div>

            <div class="pt-4">
                <button type="submit" id="btn-submit"
                        class="w-full bg-brand-600 hover:bg-brand-700 text-white font-bold py-4 rounded-2xl shadow-[0_8px_20px_rgba(147,51,234,0.3)] hover:shadow-[0_12px_25px_rgba(147,51,234,0.4)] transition-all duration-300 transform active:scale-[0.98] flex items-center justify-center gap-2 group">
                    <span>Masuk ke Sistem</span>
                    <i class="fas fa-arrow-right text-sm transition-transform group-hover:translate-x-1"></i>
                </button>
            </div>
        </form>

        <div class="mt-8 pt-6 border-t border-gray-100 flex flex-col sm:flex-row items-center justify-center gap-3 sm:gap-6 text-xs font-semibold text-gray-400">
            <span>&copy; 2026 SMKN Situraja</span>
            <span class="hidden sm:inline-block w-1 h-1 rounded-full bg-gray-300"></span>
            <span class="flex items-center gap-1.5 text-brand-600">
                <i class="fas fa-shield-halved"></i> Sistem Aman
            </span>
        </div>

    </div>

<script>
    // Toggle Password Visibility
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');

    togglePassword.addEventListener('click', function (e) {
        // Toggle type attribute
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        
        // Toggle icon
        const icon = this.querySelector('i');
        if (type === 'text') {
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
            this.classList.add('text-brand-600');
        } else {
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
            this.classList.remove('text-brand-600');
        }
    });

    // Simple Form Validation & Loading State
    const form = document.getElementById('loginForm');
    const usernameInput = document.getElementById('username');
    const btnSubmit = document.getElementById('btn-submit');
    const userError = document.getElementById('username-error');
    const passError = document.getElementById('password-error');

    form.addEventListener('submit', function(e) {
        let isValid = true;

        // Reset errors
        userError.classList.add('hidden');
        passError.classList.add('hidden');
        usernameInput.parentElement.classList.remove('!border-red-500');
        passwordInput.parentElement.classList.remove('!border-red-500');

        if (usernameInput.value.trim() === '') {
            userError.textContent = 'Username tidak boleh kosong';
            userError.classList.remove('hidden');
            usernameInput.parentElement.classList.add('!border-red-500');
            isValid = false;
        }

        if (passwordInput.value.trim() === '') {
            passError.textContent = 'Kata sandi tidak boleh kosong';
            passError.classList.remove('hidden');
            passwordInput.parentElement.classList.add('!border-red-500');
            isValid = false;
        }

        if (!isValid) {
            e.preventDefault();
            // Animasi getar kecil jika error
            form.classList.add('animate-pulse');
            setTimeout(() => form.classList.remove('animate-pulse'), 500);
        } else {
            // Loading state tombol
            btnSubmit.innerHTML = '<i class="fas fa-circle-notch fa-spin"></i> Memproses...';
            btnSubmit.classList.add('opacity-80', 'cursor-not-allowed');
        }
    });

    // Hilangkan error saat user mulai mengetik
    usernameInput.addEventListener('input', function() {
        userError.classList.add('hidden');
        this.parentElement.classList.remove('!border-red-500');
    });
    passwordInput.addEventListener('input', function() {
        passError.classList.add('hidden');
        this.parentElement.classList.remove('!border-red-500');
    });
</script>

</body>
</html>