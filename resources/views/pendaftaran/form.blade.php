<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Open Recruitment - Multimedia Kampus Pink</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-50 text-mkp-black font-sans antialiased relative">

    <!-- Smart Gate Instagram Overlay -->
    @if(!session('ig_unlocked'))
    <div class="fixed inset-0 bg-mkp-black bg-opacity-95 z-50 flex flex-col items-center justify-center text-white px-4 text-center">
        <div class="w-20 h-20 bg-gradient-to-tr from-yellow-400 via-pink-500 to-purple-600 rounded-full flex items-center justify-center mb-6 shadow-lg shadow-pink-500/50">
            <svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
        </div>
        <h2 class="text-3xl font-extrabold mb-4">Satu Langkah Lagi!</h2>
        <p class="text-gray-300 mb-8 max-w-md leading-relaxed">
            Untuk mengakses formulir pendaftaran, pastikan kamu sudah menjadi bagian dari keluarga kami secara digital. Follow Instagram resmi MKP sekarang.
        </p>

        <!-- Tombol Pintar -->
        <a href="/unlock-ig" onclick="window.open('https://instagram.com/mkpunama', '_blank')" class="bg-gradient-to-r from-mkp-pink to-pink-500 text-mkp-black px-8 py-3 rounded-full font-bold text-lg hover:scale-105 transition-transform duration-300 shadow-[0_0_15px_rgba(255,192,203,0.5)]">
            Verifikasi & Follow @mkpunama
        </a>

        <p class="mt-6 text-sm text-gray-500">*Halaman ini akan otomatis terbuka setelah kamu menekan tombol di atas.</p>
    </div>
    @endif

    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-xl w-full space-y-8 bg-white p-8 rounded-xl shadow-lg border-t-4 border-mkp-pink">

            <div class="text-center">
                <h2 class="mt-6 text-3xl font-extrabold text-mkp-blue">
                    Pendaftaran Calon Anggota
                </h2>
                <p class="mt-2 text-sm text-gray-600">
                    Multimedia Kampus Pink 2026
                </p>
            </div>

            <!-- Notifikasi Sukses -->
            @if(session('success'))
                <div class="mt-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <strong class="font-bold">Berhasil!</strong>
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <!-- Notifikasi Error Validasi -->
            @if($errors->any())
                <div class="mt-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                    <strong class="font-bold">Terjadi Kesalahan!</strong>
                    <ul class="list-disc pl-5 mt-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Form dimulai di sini -->
            <form class="mt-8 space-y-6" action="/daftar" method="POST">
                @csrf

                <div>
                    <label for="nama_lengkap" class="block text-sm font-medium text-gray-700">Nama Lengkap *</label>
                    <input id="nama_lengkap" name="nama_lengkap" type="text" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-mkp-blue focus:border-mkp-blue sm:text-sm">
                </div>

                <div>
                    <label for="angkatan" class="block text-sm font-medium text-gray-700">Angkatan *</label>
                    <input id="angkatan" name="angkatan" type="text" required placeholder="Contoh: 2025" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-mkp-blue focus:border-mkp-blue sm:text-sm">
                </div>

                <div>
                    <label for="jurusan" class="block text-sm font-medium text-gray-700">Jurusan *</label>
                    <select id="jurusan" name="jurusan" required class="mt-1 block w-full px-3 py-2 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-mkp-blue focus:border-mkp-blue sm:text-sm">
                        <option value="" disabled selected>Pilih Jurusan</option>
                        <option value="Teknik Informatika">Teknik Informatika</option>
                        <option value="Sistem Informasi">Sistem Informasi</option>
                        <option value="Manajemen">Manajemen</option>
                        <option value="Sistem Komputer">Sistem Komputer</option>
                        <option value="Bisnis Digital">Bisnis Digital</option>
                        <option value="Kewirausahaan">Kewirausahaan</option>
                    </select>
                </div>

                <div>
                    <label for="no_whatsapp" class="block text-sm font-medium text-gray-700">No. Telepon/WhatsApp *</label>
                    <input id="no_whatsapp" name="no_whatsapp" type="number" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-mkp-blue focus:border-mkp-blue sm:text-sm">
                </div>

                <div>
                    <label for="divisi" class="block text-sm font-medium text-gray-700">Divisi yang Diinginkan *</label>
                    <select id="divisi" name="divisi" required class="mt-1 block w-full px-3 py-2 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-mkp-blue focus:border-mkp-blue sm:text-sm">
                        <option value="" disabled selected>Pilih Divisi</option>
                        <option value="Fotografi">Fotografi</option>
                        <option value="Video Production">Video Production</option>
                        <option value="Desain Grafis">Desain Grafis</option>
                    </select>
                </div>

                <div>
                    <label for="akun_instagram" class="block text-sm font-medium text-gray-700">Akun Sosmed (Instagram) *</label>
                    <input id="akun_instagram" name="akun_instagram" type="text" required placeholder="@username" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-mkp-blue focus:border-mkp-blue sm:text-sm">
                </div>

                <div>
                    <label for="link_karya" class="block text-sm font-medium text-gray-700">Link Google Drive Karya (Min 3, Max 10) *</label>
                    <input id="link_karya" name="link_karya" type="url" required placeholder="https://drive.google.com/..." class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-mkp-blue focus:border-mkp-blue sm:text-sm">
                    <p class="mt-1 text-xs text-gray-500">Pastikan akses folder Google Drive disetel ke "Siapa saja yang memiliki link".</p>
                </div>

                <div>
                    <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-mkp-blue hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-mkp-blue transition duration-150">
                        Kirim Pendaftaran
                    </button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>
