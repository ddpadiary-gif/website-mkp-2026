<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Multimedia Kampus Pink - Universitas Dinamika Bangsa</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-50 text-mkp-black font-sans antialiased">

    <!-- Navbar -->
    <nav class="bg-white shadow-md fixed w-full z-50 top-0">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex-shrink-0 flex items-center gap-2">
                    <!-- Inisial Logo Sederhana -->
                    <div class="w-10 h-10 bg-mkp-blue rounded-full flex items-center justify-center text-white font-bold text-xl shadow-inner border-2 border-mkp-pink">
                        MKP
                    </div>
                    <span class="font-bold text-xl tracking-tight text-mkp-black">Multimedia Kampus Pink</span>
                </div>
                <div>
                    <a href="/daftar" class="bg-mkp-blue text-white px-5 py-2 rounded-full font-semibold hover:bg-blue-700 transition duration-300 shadow-md">
                        Daftar Sekarang
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative bg-mkp-black text-white pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-mkp-black via-gray-900 to-mkp-blue opacity-90"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-6xl font-extrabold tracking-tight mb-4">
                Berkarya Tanpa Batas Bersama <span class="text-mkp-pink">MKP</span>
            </h1>
            <p class="mt-4 text-lg md:text-xl text-gray-300 max-w-3xl mx-auto mb-10">
                Wadah bagi para mahasiswa kreatif dan inovatif Universitas Dinamika Bangsa untuk mengembangkan bakat di bidang Fotografi, Video Production, dan Desain Grafis.
            </p>
            <div class="flex justify-center gap-4">
                <a href="/daftar" class="bg-mkp-pink text-mkp-black px-8 py-3 rounded-full font-bold text-lg hover:bg-pink-400 hover:scale-105 transition-all shadow-lg">
                    Bergabung Sekarang
                </a>
                <a href="#tentang" class="bg-transparent border-2 border-white text-white px-8 py-3 rounded-full font-bold text-lg hover:bg-white hover:text-mkp-black transition-all">
                    Pelajari Lebih Lanjut
                </a>
            </div>
        </div>
    </section>

    <!-- Section Tentang Kami -->
    <section id="tentang" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-bold text-mkp-blue mb-6">Membangun Insan Kreatif</h2>
            <div class="w-24 h-1 bg-mkp-pink mx-auto mb-8 rounded"></div>
            <p class="text-gray-600 max-w-4xl mx-auto text-lg leading-relaxed">
                Didirikan pada 27 Mei 2016, Multimedia Kampus Pink bertujuan menjadi pusat <em>sharing</em> pendidikan dan pelatihan yang aplikatif serta produktif. Kami mengedepankan suasana belajar yang santai namun berkualitas, menjunjung tinggi profesionalitas (Hitam), semangat jiwa muda (Pink), dan kepercayaan (Biru).
            </p>
        </div>
    </section>

    <!-- Section Divisi -->
    <section class="py-20 bg-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-center text-mkp-black mb-12">Divisi Kami</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                <!-- Card Fotografi -->
                <div class="bg-white rounded-xl shadow-lg p-8 hover:-translate-y-2 transition-transform duration-300 border-b-4 border-mkp-blue">
                    <div class="w-14 h-14 bg-blue-100 rounded-lg flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-mkp-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Fotografi</h3>
                    <p class="text-gray-600">Mengabadikan momen dan merangkai cerita visual. Belajar teknik pengambilan gambar, pencahayaan, dan editing foto profesional.</p>
                </div>

                <!-- Card Video Production -->
                <div class="bg-white rounded-xl shadow-lg p-8 hover:-translate-y-2 transition-transform duration-300 border-b-4 border-mkp-pink">
                    <div class="w-14 h-14 bg-pink-100 rounded-lg flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-mkp-pink" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Video Production</h3>
                    <p class="text-gray-600">Dari konsep hingga layar. Mendalami seni sinematografi, penyutradaraan, dan proses <em>editing</em> video yang sinematik.</p>
                </div>

                <!-- Card Desain Grafis -->
                <div class="bg-white rounded-xl shadow-lg p-8 hover:-translate-y-2 transition-transform duration-300 border-b-4 border-mkp-black">
                    <div class="w-14 h-14 bg-gray-200 rounded-lg flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-mkp-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Desain Grafis</h3>
                    <p class="text-gray-600">Menuangkan ide menjadi karya visual yang komunikatif. Mengeksplorasi tipografi, ilustrasi, dan <em>branding</em> identitas.</p>
                </div>

            </div>
        </div>
    </section>

    <!-- Section Filosofi Logo -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row items-center gap-12">
                <!-- Animasi Logo Sederhana CSS -->
                <div class="md:w-1/3 flex justify-center">
                    <div class="w-64 h-64 bg-mkp-blue rounded-full flex items-center justify-center text-white font-extrabold text-6xl shadow-2xl border-8 border-mkp-pink relative overflow-hidden transition hover:scale-105 duration-300">
                        <span class="z-10 text-mkp-black drop-shadow-md">MKP</span>
                        <!-- Elemen geometri meniru filosofi bentuk -->
                        <div class="absolute bottom-0 left-0 w-full h-1/2 bg-mkp-pink opacity-90"></div>
                        <div class="absolute top-1/4 right-0 w-1/2 h-1/2 bg-mkp-black transform rotate-45 origin-bottom-right"></div>
                    </div>
                </div>
                <!-- Teks Filosofi -->
                <div class="md:w-2/3">
                    <h2 class="text-3xl font-bold text-mkp-black mb-6">Filosofi Identitas Kami</h2>
                    <p class="text-gray-600 text-lg mb-6 leading-relaxed">
                        Logo kami bukan sekadar simbol, melainkan cerminan dari semangat organisasi. Logo ini berisikan singkatan M, K, dan P yang merupakan identitas utama kami.
                    </p>
                    <ul class="space-y-5">
                        <li class="flex items-start">
                            <span class="flex-shrink-0 w-6 h-6 rounded-full bg-mkp-pink mt-1 mr-4 shadow-md"></span>
                            <p class="text-gray-700"><strong class="text-mkp-black text-lg">Pink:</strong> Melambangkan jiwa muda dan penuh semangat dalam menciptakan karya-karya segar.</p>
                        </li>
                        <li class="flex items-start">
                            <span class="flex-shrink-0 w-6 h-6 rounded-full bg-mkp-black mt-1 mr-4 shadow-md"></span>
                            <p class="text-gray-700"><strong class="text-mkp-black text-lg">Hitam:</strong> Melambangkan profesionalitas tinggi yang selalu kami jaga dalam setiap proses produksi.</p>
                        </li>
                        <li class="flex items-start">
                            <span class="flex-shrink-0 w-6 h-6 rounded-full bg-mkp-blue mt-1 mr-4 shadow-md"></span>
                            <p class="text-gray-700"><strong class="text-mkp-black text-lg">Biru:</strong> Menjadi warna dasar yang mengelilingi, melambangkan Unit Kegiatan Mahasiswa (UKM) yang mengedepankan keteduhan, kepercayaan, dan kebersihan.</p>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Galeri Karya Placeholder -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-bold text-mkp-blue mb-4">Momen & Karya</h2>
            <p class="text-gray-600 mb-12 max-w-2xl mx-auto">Sebuah cuplikan dari berbagai proses kreatif, mulai dari balik layar hingga hasil akhir produksi kami.</p>

            <!-- Grid Galeri -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 auto-rows-[200px]">
                <div class="bg-gray-300 rounded-lg overflow-hidden shadow-md flex items-center justify-center hover:scale-105 transition-transform duration-300 border-2 border-transparent hover:border-mkp-pink">
                    <span class="text-gray-500 font-medium">Slot Foto/Karya 1</span>
                </div>
                <div class="bg-gray-300 rounded-lg overflow-hidden shadow-md flex items-center justify-center hover:scale-105 transition-transform duration-300 border-2 border-transparent hover:border-mkp-blue">
                    <span class="text-gray-500 font-medium">Slot Foto/Karya 2</span>
                </div>
                <div class="bg-mkp-blue rounded-lg overflow-hidden shadow-md flex items-center justify-center hover:scale-105 transition-transform duration-300 col-span-2 row-span-2 relative group">
                    <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center group-hover:bg-opacity-20 transition">
                        <span class="text-white font-bold text-xl">Highlight Video / Kegiatan Besar</span>
                    </div>
                </div>
                <div class="bg-mkp-pink rounded-lg overflow-hidden shadow-md flex items-center justify-center hover:scale-105 transition-transform duration-300 text-mkp-black font-semibold">
                    Karya Desain 1
                </div>
                <div class="bg-gray-300 rounded-lg overflow-hidden shadow-md flex items-center justify-center hover:scale-105 transition-transform duration-300 border-2 border-transparent hover:border-mkp-black">
                    <span class="text-gray-500 font-medium">Slot Foto/Karya 3</span>
                </div>
                <div class="bg-gray-300 rounded-lg overflow-hidden shadow-md flex items-center justify-center hover:scale-105 transition-transform duration-300 col-span-2">
                    <span class="text-gray-500 font-medium">Slot Foto Format Panorama</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Link Arsip Drive Publik -->
    @if(isset($galeriLinks) && $galeriLinks->isNotEmpty())
    <section class="py-12 bg-white border-t border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-2xl font-bold text-mkp-blue mb-2">📁 Arsip Dokumentasi & Event MKP</h2>
            <p class="text-gray-500 text-sm mb-6">Akses kumpulan foto dan video kegiatan kami secara langsung di Google Drive.</p>

            <div class="flex flex-wrap justify-center gap-4">
                @foreach($galeriLinks as $g)
                    <a href="{{ $g->url_drive }}" target="_blank" class="bg-gray-50 border-2 border-mkp-pink hover:bg-mkp-pink hover:text-mkp-black transition duration-300 text-mkp-black px-5 py-3 rounded-xl font-bold text-sm shadow-sm flex items-center gap-2">
                        <span>📂</span> {{ $g->judul_event }}
                    </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif

<!-- Section Link Arsip Drive Publik -->
    @if(isset($galeriLinks) && $galeriLinks->isNotEmpty())
    <section class="py-12 bg-white border-t border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-2xl font-bold text-mkp-blue mb-2">📁 Arsip Dokumentasi & Event MKP</h2>
            <p class="text-gray-500 text-sm mb-6">Akses kumpulan foto dan video kegiatan kami secara langsung di Google Drive.</p>

            <div class="flex flex-wrap justify-center gap-4">
                @foreach($galeriLinks as $g)
                    <a href="{{ $g->url_drive }}" target="_blank" class="bg-gray-50 border-2 border-mkp-pink hover:bg-mkp-pink hover:text-mkp-black transition duration-300 text-mkp-black px-5 py-3 rounded-xl font-bold text-sm shadow-sm flex items-center gap-2">
                        <span>📂</span> {{ $g->judul_event }}
                    </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Footer -->
    <footer class="bg-mkp-black text-white py-8 text-center border-t border-gray-800">
        <p class="text-gray-400">&copy; 2026 Multimedia Kampus Pink - Universitas Dinamika Bangsa. All rights reserved.</p>
    </footer>

</body>
</html>
