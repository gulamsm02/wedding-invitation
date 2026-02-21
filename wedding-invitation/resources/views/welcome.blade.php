<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NikahDigital - Jasa Undangan Pernikahan Online Elegan</title>
    
    {{-- Memanggil Asset melalui Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&family=Playfair+Display:ital,wght@0,700;1,400&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-serif { font-family: 'Playfair Display', serif; }
        
        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(3deg); }
            50% { transform: translateY(-20px) rotate(5deg); }
        }
        .animate-float { animation: float 6s ease-in-out infinite; }
    </style>
</head>
<body class="bg-wedding-light text-slate-900">

    <nav class="fixed w-full z-50 bg-white/70 backdrop-blur-md border-b border-rose-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                {{-- Logo --}}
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

                {{-- Nav Links --}}
                <div class="hidden md:flex space-x-8 font-bold text-sm text-wedding-dark items-center">
                    <a href="#fitur" class="hover:text-wedding-pink transition">Fitur</a>
                    <a href="#harga" class="hover:text-wedding-pink transition">Harga</a>
                    {{-- DIUBAH: Mengarah ke /register --}}
                    <a href="/register" class="text-slate-700 hover:text-wedding-pink transition">Daftar</a>
                    <a href="/login" class="bg-wedding-pink text-white px-8 py-2.5 rounded-xl hover:bg-wedding-pink-dark transition shadow-lg shadow-rose-100">Masuk</a>
                </div>
            </div>
        </div>
    </nav>

    <header class="relative min-h-screen flex items-center pt-20 overflow-hidden">
        <div class="absolute inset-0 z-0">
            <div class="absolute inset-0 bg-gradient-to-r from-white via-white/80 to-transparent z-10"></div>
            <img src="{{ asset('images/hero.jpg') }}" alt="Hero Background" class="w-full h-full object-cover object-center">
        </div>

        <div class="max-w-7xl mx-auto px-6 relative z-20 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="text-left space-y-6">
                <h1 class="text-5xl md:text-7xl font-extrabold text-wedding-dark leading-[1.1]">
                    Bagikan Momen <br> 
                    <span class="text-wedding-pink italic font-serif font-normal">Bahagia Anda.</span>
                </h1>
                <p class="text-slate-500 max-w-lg text-lg font-medium leading-relaxed">
                    One stop solution your wedding buddy! Solusi pernikahanmu jadi lebih modern, efisien, dan berkesan romantis.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 pt-4">
                    {{-- DIUBAH: Mengarah ke /register --}}
                    <a href="/register" class="px-10 py-4 bg-wedding-pink text-white rounded-2xl font-bold text-lg hover:scale-105 transition-all shadow-xl shadow-rose-200 text-center">Buat Sekarang Gratis!</a>
                    <a href="#demo" class="px-10 py-4 bg-white border-2 border-slate-100 text-wedding-dark rounded-2xl font-bold text-lg hover:bg-slate-50 transition-all text-center">Lihat Demo</a>
                </div>
            </div>

            <div class="hidden lg:block relative">
                <div class="absolute -top-20 -right-20 w-80 h-80 bg-wedding-pink/20 rounded-full blur-[100px]"></div>
                
                <div class="relative z-10 animate-float">
                    <div class="p-3 bg-slate-900 rounded-[3.5rem] shadow-[0_50px_100px_-20px_rgba(249,168,182,0.4)] border-4 border-slate-800 w-[300px] mx-auto">
                        <div class="bg-rose-50 rounded-[2.5rem] overflow-hidden aspect-[9/19] relative shadow-inner">
                            <img src="{{ asset('images/galery3.jpg') }}" class="absolute inset-0 w-full h-full object-cover opacity-60" alt="Background Undangan">
                            <div class="absolute inset-0 bg-gradient-to-b from-white/10 via-transparent to-black/20 z-10"></div>

                            <div class="absolute inset-0 flex flex-col items-center justify-center p-6 text-center z-20">
                                <div class="w-20 h-20 rounded-full border-2 border-wedding-pink p-1 mb-4 bg-white shadow-md">
                                    <img src="https://via.placeholder.com/150" class="w-full h-full object-cover rounded-full" alt="Mempelai">
                                </div>
                                <p class="font-serif text-sm italic text-wedding-pink-dark font-bold drop-shadow-sm">The Wedding of</p>
                                <h4 class="font-serif text-2xl font-bold text-wedding-dark my-2 drop-shadow-md">Romeo <br>& Juliet</h4>
                                
                                <div class="mt-4 bg-white/90 backdrop-blur-sm p-3 rounded-xl w-full border border-rose-100 shadow-sm">
                                    <p class="text-[10px] uppercase tracking-widest text-slate-400">Save The Date</p>
                                    <p class="text-xs font-bold text-slate-700">12 . 12 . 2026</p>
                                </div>
                                
                                <button class="mt-6 bg-wedding-pink text-white text-[10px] px-6 py-2 rounded-full font-bold shadow-lg hover:bg-wedding-pink-dark transition-colors">
                                    Buka Undangan
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="absolute -bottom-6 -left-8 bg-white p-4 rounded-2xl shadow-xl flex items-center gap-3 border border-rose-50 z-30">
                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center text-green-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <div>
                            <p class="text-[10px] text-slate-400 leading-none">RSVP Baru</p>
                            <p class="text-xs font-bold text-slate-700">Ahmad & Partner</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <section id="fitur" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-20 space-y-4">
                <h2 class="text-4xl font-extrabold text-wedding-dark">Mengapa Memilih Kami?</h2>
                <div class="h-1.5 w-20 bg-wedding-pink mx-auto rounded-full"></div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                <div class="group p-10 rounded-[2.5rem] bg-wedding-light border border-transparent hover:border-rose-100 hover:bg-white hover:shadow-2xl transition-all duration-300">
                    <div class="w-16 h-16 bg-white text-wedding-pink rounded-2xl flex items-center justify-center shadow-sm mb-8 group-hover:scale-110 transition-transform">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </div>
                    <h3 class="text-2xl font-bold text-wedding-dark mb-4">Pengerjaan Cepat</h3>
                    <p class="text-slate-500 leading-relaxed">Undangan Anda siap dalam hitungan jam. Praktis dan tidak membuang waktu berharga Anda.</p>
                </div>

                <div class="group p-10 rounded-[2.5rem] bg-wedding-light border border-transparent hover:border-rose-100 hover:bg-white hover:shadow-2xl transition-all duration-300">
                    <div class="w-16 h-16 bg-white text-wedding-pink rounded-2xl flex items-center justify-center shadow-sm mb-8 group-hover:scale-110 transition-transform">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" /></svg>
                    </div>
                    <h3 class="text-2xl font-bold text-wedding-dark mb-4">Fitur RSVP</h3>
                    <p class="text-slate-500 leading-relaxed">Kelola daftar tamu secara otomatis. Ketahui siapa yang akan hadir dengan satu sistem terpadu.</p>
                </div>

                <div class="group p-10 rounded-[2.5rem] bg-wedding-light border border-transparent hover:border-rose-100 hover:bg-white hover:shadow-2xl transition-all duration-300">
                    <div class="w-16 h-16 bg-white text-wedding-pink rounded-2xl flex items-center justify-center shadow-sm mb-8 group-hover:scale-110 transition-transform">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" /></svg>
                    </div>
                    <h3 class="text-2xl font-bold text-wedding-dark mb-4">Mobile Ready</h3>
                    <p class="text-slate-500 leading-relaxed">Tampilan undangan yang elegan dan responsif di semua perangkat smartphone tamu Anda.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="harga" class="py-24 bg-wedding-light">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h2 class="text-4xl font-extrabold text-wedding-dark mb-16">Pilih Paket Kebahagiaanmu</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto items-stretch">
                
                <div class="bg-white p-10 rounded-[3rem] border border-rose-50 shadow-sm hover:shadow-xl transition-all text-left flex flex-col">
                    <h3 class="text-xl font-bold text-slate-700">Paket Basic</h3>
                    <div class="my-6">
                        <span class="text-4xl font-extrabold text-wedding-dark">Rp 99k</span>
                        <span class="text-slate-400">/selamanya</span>
                    </div>
                    <ul class="space-y-4 mb-10 text-slate-500 font-medium">
                        <li class="flex items-center gap-2">🌸 Masa Aktif Selamanya</li>
                        <li class="flex items-center gap-2">🌸 Galeri 5 Foto</li>
                        <li class="flex items-center gap-2">🌸 RSVP Online</li>
                        <li class="flex items-center gap-2">🌸 Lokasi Google Maps</li>
                    </ul>
                    <div class="mt-auto">
                        {{-- DIUBAH: Mengarah ke /register --}}
                        <a href="/register" class="block w-full py-4 rounded-2xl border-2 border-wedding-pink text-wedding-pink text-center font-bold hover:bg-rose-50 transition">Pilih Paket</a>
                    </div>
                </div>

                <div class="bg-wedding-pink p-10 rounded-[3rem] shadow-2xl shadow-rose-200 transform md:scale-105 text-left text-white relative overflow-hidden flex flex-col">
                    <div class="absolute top-6 right-6 bg-white/20 text-white text-[10px] px-3 py-1 rounded-full uppercase font-bold">Terpopuler</div>
                    <h3 class="text-xl font-bold">Paket Premium</h3>
                    <div class="my-6">
                        <span class="text-4xl font-extrabold text-white">Rp 280k</span>
                        <span class="text-rose-100">/selamanya</span>
                    </div>
                    <ul class="space-y-4 mb-10 text-rose-50 font-medium">
                        <li class="flex items-center gap-2">💖 Masa Aktif Selamanya</li>
                        <li class="flex items-center gap-2">💖 Semua Fitur Basic</li>
                        <li class="flex items-center gap-2">💖 Musik Latar (Autoplay)</li>
                        <li class="flex items-center gap-2">💖 Galeri > 5 Foto</li>
                        <li class="flex items-center gap-2">💖 RSVP Online</li>
                        <li class="flex items-center gap-2">💖 Lokasi Google Maps</li>
                    </ul>
                    <div class="mt-auto">
                        {{-- DIUBAH: Mengarah ke /register --}}
                        <a href="/register" class="block w-full py-4 rounded-2xl bg-white text-wedding-pink text-center font-extrabold hover:bg-slate-50 transition shadow-lg">Pilih Paket</a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <footer class="py-12 bg-white border-t border-rose-100 text-center">
        <p class="text-slate-400 font-medium">&copy; 2026 NikahDigital. All rights reserved.</p>
    </footer>

</body>
</html>