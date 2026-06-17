<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CafeLink - Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="relative flex min-h-screen items-center justify-center p-4 overflow-hidden">

    <div class="absolute inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1554118811-1e0d58224f24?q=80&w=2047&auto=format&fit=crop" 
             alt="Cafe Background" 
             class="w-full h-full object-cover scale-105">
        <div class="absolute inset-0 bg-gradient-to-br from-amber-950/65 via-stone-900/60 to-amber-950/65 mix-blend-multiply"></div>
    </div>

    <div class="relative z-10 w-full max-w-md bg-white/40 backdrop-blur-xl rounded-2xl shadow-2xl border border-white/30 p-8 transform transition-all">
        
        <div class="text-center mb-8">
            <h2 class="text-3xl font-extrabold text-stone-950 tracking-tight flex items-center justify-center gap-2 drop-shadow-sm">
                <i class="fa-solid fa-mug-saucer text-amber-950 animate-pulse"></i> CafeLink
            </h2>
            <p class="text-xs text-amber-950/90 mt-1.5 font-extrabold uppercase tracking-widest drop-shadow-sm">Digital Menu & Profile System</p>
        </div>

        <form action="proses_login.php" method="POST" class="space-y-5">
            
            <div>
                <label class="block text-sm font-bold text-stone-950 mb-1.5 drop-shadow-sm">Alamat Email</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-stone-900">
                        <i class="fa-solid fa-envelope text-sm"></i>
                    </span>
                    <input type="email" name="email" required
                        class="w-full pl-10 pr-4 py-2.5 bg-white/30 border border-white/40 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-900 focus:border-amber-900 text-stone-950 font-semibold transition-all text-sm placeholder:text-stone-700" 
                        placeholder="nama@cafe.com">
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-stone-950 mb-1.5 drop-shadow-sm">Kata Sandi</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-stone-900">
                        <i class="fa-solid fa-lock text-sm"></i>
                    </span>
                    <input type="password" id="passwordInput" name="password" required
                        class="w-full pl-10 pr-11 py-2.5 bg-white/30 border border-white/40 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-900 focus:border-amber-900 text-stone-950 font-semibold transition-all text-sm placeholder:text-stone-700" 
                        placeholder="••••••••">
                    
                    <button type="button" id="togglePassword" class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-stone-900 hover:text-amber-950 transition-colors">
                        <i class="fa-solid fa-eye" id="eyeIcon"></i>
                    </button>
                </div>
            </div>

            <div class="flex items-center justify-between text-xs pt-1">
                <label class="flex items-center text-stone-950 font-bold cursor-pointer select-none drop-shadow-sm">
                    <input type="checkbox" class="rounded border-white/50 text-amber-900 focus:ring-amber-900 mr-2 accent-amber-900 w-4 h-4">
                    Ingat saya
                </label>
                <a href="#" class="text-stone-950 hover:text-amber-950 hover:underline font-extrabold drop-shadow-sm">Lupa password?</a>
            </div>

            <button type="submit" 
                class="w-full bg-amber-900 hover:bg-amber-950 text-white font-bold py-3 px-4 rounded-xl shadow-lg hover:shadow-xl transition-all duration-200 active:scale-[0.99] mt-2 tracking-wide">
                Masuk ke Dashboard
            </button>
        </form>

        <p class="text-center text-xs text-stone-900 mt-8 font-bold drop-shadow-sm">
            &copy; 2026 CafeLink. All rights reserved.
        </p>
    </div>

    <script>
        const passwordInput = document.getElementById('passwordInput');
        const togglePassword = document.getElementById('togglePassword');
        const eyeIcon = document.getElementById('eyeIcon');

        togglePassword.addEventListener('click', function () {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            if (type === 'password') {
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            } else {
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            }
        });
    </script>
</body>
</html>