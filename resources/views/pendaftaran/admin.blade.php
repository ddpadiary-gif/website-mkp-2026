<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - MKP</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 font-sans antialiased p-8">

    <div class="max-w-7xl mx-auto">
        <!-- Header Dashboard & Navigation -->
        <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
            <div>
                <h1 class="text-3xl font-bold text-mkp-blue">Data Pendaftar MKP 2026</h1>
                <p class="text-gray-500 text-sm">Portal Manajemen Rekrutmen & Galeri Event</p>
            </div>

            <div class="flex flex-wrap gap-3">
                <!-- Tombol Download Excel -->
                <a href="/admin/export" class="bg-green-600 text-white px-4 py-2 rounded-md shadow hover:bg-green-700 font-semibold transition flex items-center gap-2 text-sm">
                    📥 Ekspor ke Excel
                </a>

                <!-- Tombol Lihat Form Publik -->
                <a href="/daftar" target="_blank" class="bg-mkp-pink text-mkp-black px-4 py-2 rounded-md shadow hover:bg-pink-300 font-semibold transition text-sm">
                    🌐 Lihat Form Pendaftaran
                </a>

                <!-- Tombol Logout -->
                <form action="/logout" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-md shadow hover:bg-red-700 font-semibold transition text-sm">
                        🚪 Logout
                    </button>
                </form>
            </div>
        </div>

        <!-- Menampilkan Notifikasi Sukses -->
        @if(session('success'))
            <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative shadow-sm" role="alert">
                <strong class="font-bold">Berhasil! </strong>
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        <!-- TABEL DATA PENDAFTAR -->
        <div class="bg-white shadow-md rounded-lg overflow-hidden border-t-4 border-mkp-pink mb-10">
            <div class="p-4 bg-gray-50 border-b border-gray-200">
                <h2 class="text-lg font-bold text-gray-800">📋 Daftar Calon Anggota Muda</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full leading-normal">
                    <thead>
                        <tr class="bg-mkp-black text-white">
                            <th class="px-5 py-3 border-b-2 border-gray-200 text-left text-xs font-semibold uppercase tracking-wider">Nama Lengkap</th>
                            <th class="px-5 py-3 border-b-2 border-gray-200 text-left text-xs font-semibold uppercase tracking-wider">Angkatan / Jurusan</th>
                            <th class="px-5 py-3 border-b-2 border-gray-200 text-left text-xs font-semibold uppercase tracking-wider">Divisi</th>
                            <th class="px-5 py-3 border-b-2 border-gray-200 text-left text-xs font-semibold uppercase tracking-wider">Kontak & Karya</th>
                            <th class="px-5 py-3 border-b-2 border-gray-200 text-left text-xs font-semibold uppercase tracking-wider">Status & Nilai</th>
                            <th class="px-5 py-3 border-b-2 border-gray-200 text-center text-xs font-semibold uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pendaftars as $p)
                        <tr>
                            <!-- Nama Lengkap & Waktu -->
                            <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                <p class="text-gray-900 whitespace-no-wrap font-bold">{{ $p->nama_lengkap }}</p>
                                <p class="text-gray-500 whitespace-no-wrap text-xs">{{ $p->created_at->format('d/m/Y H:i') }} WIB</p>
                            </td>
                            <!-- Angkatan & Jurusan -->
                            <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                <p class="text-gray-900 whitespace-no-wrap">{{ $p->angkatan }}</p>
                                <p class="text-gray-500 whitespace-no-wrap text-xs">{{ $p->jurusan }}</p>
                            </td>
                            <!-- Divisi -->
                            <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                <span class="relative inline-block px-3 py-1 font-semibold text-blue-900 leading-tight">
                                    <span aria-hidden class="absolute inset-0 bg-blue-200 opacity-50 rounded-full"></span>
                                    <span class="relative">{{ $p->divisi }}</span>
                                </span>
                            </td>
                            <!-- Kontak & Drive -->
                            <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                <p class="text-gray-900 whitespace-no-wrap text-xs">WA: <a href="https://wa.me/{{ $p->no_whatsapp }}" target="_blank" class="text-blue-500 hover:underline">{{ $p->no_whatsapp }}</a></p>
                                <p class="text-gray-900 whitespace-no-wrap text-xs mb-1">IG: {{ $p->akun_instagram }}</p>
                                <a href="{{ $p->link_karya }}" target="_blank" class="text-mkp-pink hover:text-pink-600 font-bold underline text-xs">Lihat Drive Karya</a>
                            </td>
                            <!-- Status & Nilai (Otomatis Berubah) -->
                            <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                @if($p->grade)
                                    <p class="whitespace-no-wrap font-bold text-lg text-mkp-blue">Grade: {{ $p->grade }}</p>
                                    <p class="text-gray-500 whitespace-no-wrap text-xs">Pewawancara: {{ $p->pewawancara }}</p>
                                @else
                                    <span class="bg-gray-100 text-gray-500 py-1 px-2 rounded text-xs border border-gray-300">Belum Wawancara</span>
                                @endif
                            </td>
                            <!-- Tombol Aksi -->
                            <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm text-center">
                                <a href="/admin/wawancara/{{ $p->id }}" class="bg-mkp-blue text-white font-bold py-2 px-4 rounded-md hover:bg-blue-700 transition shadow-md inline-block text-xs">
                                    🎙️ Wawancara
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pesan jika database masih kosong -->
            @if($pendaftars->isEmpty())
            <div class="text-center py-10 text-gray-500 font-medium">
                Belum ada data pendaftar yang masuk.
            </div>
            @endif
        </div>

        <!-- SECTION KELOLA LINK GOOGLE DRIVE EVENT (CMS) -->
        <div class="bg-white shadow-md rounded-lg p-6 border-t-4 border-mkp-blue">
            <h2 class="text-xl font-bold text-mkp-black mb-4">📂 Kelola Link Google Drive Event / Dokumentasi</h2>

            <!-- Form Tambah Link -->
            <form action="/admin/galeri-link" method="POST" class="flex flex-col md:flex-row gap-4 mb-6">
                @csrf
                <input type="text" name="judul_event" placeholder="Judul Event (misal: Dokumentasi Mubes 2026)" required class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:ring-mkp-blue focus:border-mkp-blue text-sm">
                <input type="url" name="url_drive" placeholder="URL Link Google Drive (https://drive.google.com/...)" required class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:ring-mkp-blue focus:border-mkp-blue text-sm">
                <button type="submit" class="bg-mkp-blue text-white font-bold px-6 py-2 rounded-md hover:bg-blue-700 transition text-sm">
                    + Tambah Link
                </button>
            </form>

            <!-- Tabel Daftar Link -->
            <div class="overflow-x-auto">
                <table class="min-w-full leading-normal">
                    <thead>
                        <tr class="bg-gray-100 text-gray-700 text-left text-xs uppercase font-semibold">
                            <th class="px-4 py-3 border-b">Nama Event</th>
                            <th class="px-4 py-3 border-b">Link Drive</th>
                            <th class="px-4 py-3 border-b text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($galeriLinks as $link)
                        <tr class="text-sm">
                            <td class="px-4 py-3 border-b font-medium">{{ $link->judul_event }}</td>
                            <td class="px-4 py-3 border-b">
                                <a href="{{ $link->url_drive }}" target="_blank" class="text-blue-500 underline text-xs">{{ $link->url_drive }}</a>
                            </td>
                            <td class="px-4 py-3 border-b text-center">
                                <form action="/admin/galeri-link/{{ $link->id }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus link ini?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900 font-bold text-xs bg-red-50 px-2 py-1 rounded border border-red-200">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($galeriLinks->isEmpty())
            <div class="text-center py-6 text-gray-400 text-sm">
                Belum ada link Google Drive event yang ditambahkan.
            </div>
            @endif
        </div>

    </div>

</body>
</html>
