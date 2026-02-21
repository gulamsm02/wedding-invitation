<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - NikahDigital</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&family=Playfair+Display:ital,wght@0,700;1,400&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-serif { font-family: 'Playfair Display', serif; }
        
        /* Sinkron dengan style Login kamu */
        .main-wrapper {
            padding-top: 100px; 
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #fcf8f8;
        }
    </style>
</head>
<body class="bg-wedding-light">

    <nav class="fixed w-full top-0 z-50 bg-white/70 backdrop-blur-md border-b border-rose-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <div class="flex items-center gap-3 group cursor-pointer" onclick="window.location.href='/'">
                    <div class="relative">
                        <div class="w-10 h-10 border-2 border-wedding-pink rounded-full flex items-center justify-center group-hover:bg-wedding-pink transition-all duration-500">
                            <span class="text-wedding-pink-dark group-hover:text-white text-lg">✨</span>
                        </div>
                        <div class="absolute -inset-1 bg-wedding-pink/20 rounded-full blur group-hover:opacity-100 opacity-0 transition"></div>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-2xl font-serif font-bold tracking-tight text-wedding-dark leading-none">
                            Nikah<span class="text-wedding-pink">Digital</span>
                        </span>
                        <span class="text-[10px] uppercase tracking-[0.2em] text-slate-400 font-bold">Premium Invitation</span>
                    </div>
                </div>

                <div class="hidden md:flex space-x-8 font-bold text-sm text-wedding-dark items-center">
                    <a href="/#fitur" class="hover:text-wedding-pink transition">Fitur</a>
                    <a href="/#harga" class="hover:text-wedding-pink transition">Harga</a>
                    <a href="/register" class="text-wedding-pink transition">Daftar</a>
                    <a href="/login" class="bg-wedding-pink text-white px-8 py-2.5 rounded-xl hover:bg-wedding-pink-dark transition shadow-lg shadow-rose-100">Masuk</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="main-wrapper p-6">
        <div class="bg-white w-full max-w-4xl rounded-[2rem] shadow-2xl overflow-hidden flex flex-col md:flex-row min-h-[500px] border border-rose-50">
            
            <div class="hidden md:block md:w-1/2 relative">
                <img src="{{ asset('images/couple-wedding.png') }}" 
                     alt="Wedding" 
                     class="absolute inset-0 w-full h-full object-cover"
                     onerror="this.src='https://images.unsplash.com/photo-1519741497674-611481863552?q=80&w=2070&auto=format&fit=crop';">
                
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/20 to-transparent"></div>
                
                <div class="absolute bottom-10 left-0 right-0 px-6 text-center">
                    <div class="bg-white/10 backdrop-blur-md p-5 rounded-2xl border border-white/20 inline-block mx-auto text-white shadow-xl">
                        <h2 class="text-lg font-serif italic font-bold">"Mulai langkah bahagiamu"</h2>
                        <p class="text-[9px] opacity-80 mt-1 uppercase tracking-widest">Bergabung bersama NikahDigital.</p>
                    </div>
                </div>
            </div>

            <div class="w-full md:w-1/2 p-8 md:p-12 flex flex-col justify-center">
                <div class="mb-6">
                    <h1 class="text-3xl font-extrabold text-slate-900 mb-2">Daftar Akun</h1>
                    <p class="text-slate-500 text-sm font-medium leading-relaxed">
                        Buat undangan digital impianmu secara gratis sekarang juga.
                    </p>
                </div>

                <form action="{{ route('register') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wider">Nama Lengkap</label>
                        <input type="text" name="name" placeholder="Nama Anda" 
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-wedding-pink focus:ring-4 focus:ring-rose-50 outline-none transition-all text-sm" required>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wider">Email</label>
                        <input type="email" name="email" placeholder="contoh@email.com" 
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-wedding-pink focus:ring-4 focus:ring-rose-50 outline-none transition-all text-sm" required>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wider">Password</label>
                            <input type="password" name="password" placeholder="••••••••" 
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-wedding-pink focus:ring-4 focus:ring-rose-50 outline-none transition-all text-sm" required>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wider">Konfirmasi</label>
                            <input type="password" name="password_confirmation" placeholder="••••••••" 
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-wedding-pink focus:ring-4 focus:ring-rose-50 outline-none transition-all text-sm" required>
                        </div>
                    </div>

                    <button type="submit" class="w-full py-3 bg-wedding-pink text-white rounded-xl font-bold hover:bg-wedding-pink-dark shadow-lg shadow-rose-100 transition-all transform hover:scale-[1.01] mt-2">
                        Daftar Sekarang
                    </button>
                    
                    <div class="relative py-2">
                        <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-slate-100"></div></div>
                        <div class="relative flex justify-center text-[10px] uppercase font-bold tracking-widest"><span class="bg-white px-3 text-slate-300">Atau</span></div>
                    </div>

                    <button type="button" class="w-full py-2.5 bg-white text-slate-700 rounded-xl font-bold flex items-center justify-center gap-3 hover:bg-slate-50 transition-all border border-slate-200 text-sm">
                        <img src="https://www.svgrepo.com/show/355037/google.svg" class="w-4 h-4" alt="Google">
                        Daftar dengan Google
                    </button>
                </form>

                <p class="mt-6 text-center text-slate-500 text-xs">
                    Sudah punya akun? <a href="/login" class="text-wedding-pink font-bold hover:underline">Masuk di sini</a>
                </p>
            </div>
        </div>
    </div>

</body>
</html>