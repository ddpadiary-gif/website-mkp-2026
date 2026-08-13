<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ruang Wawancara - {{ $pendaftar->nama_lengkap }}</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 font-sans antialiased">

    <!-- Header Tema -->
    <div class="bg-mkp-black text-white text-center py-4 shadow-md">
        <h1 class="text-2xl font-bold">Berkarya di Era Digital, dari Hobi jadi Prestasi</h1>
        <p class="text-mkp-pink text-sm">Sesi Wawancara Calon Anggota Muda MKP 2026</p>
    </div>

    <div class="max-w-7xl mx-auto p-6 grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- KOLOM KIRI: Daftar Pertanyaan Acak -->
        <div class="lg:col-span-2 bg-white rounded-xl shadow-lg p-8 border-t-4 border-mkp-blue">
            <h2 class="text-xl font-bold text-gray-800 mb-6 border-b pb-2">Daftar Pertanyaan Wawancara</h2>

            <h3 class="font-bold text-mkp-pink mb-3">5 Pertanyaan Umum (Acak):</h3>
            <ol class="list-decimal pl-5 space-y-3 mb-8 text-gray-700">
                @foreach($soalUmum as $soal)
                    <li class="pl-2">{{ $soal }}</li>
                @endforeach
            </ol>

            <h3 class="font-bold text-mkp-blue mb-3">3 Pertanyaan Divisi {{ $pendaftar->divisi }} (Acak):</h3>
            <ol class="list-decimal pl-5 space-y-3 text-gray-700">
                @foreach($soalDivisi as $soal)
                    <li class="pl-2">{{ $soal }}</li>
                @endforeach
            </ol>

            <div class="mt-8 text-sm text-gray-400 italic">
                *Pertanyaan di atas dihasilkan secara otomatis oleh sistem (Randomizer). Jika halaman di-refresh, pertanyaan akan berubah.
            </div>
        </div>

        <!-- KOLOM KANAN: Form Penilaian -->
        <div class="bg-white rounded-xl shadow-lg p-8 border-t-4 border-mkp-pink h-fit sticky top-6">
            <h2 class="text-xl font-bold text-gray-800 mb-6 border-b pb-2">Format Penilaian</h2>

            <div class="mb-6 bg-gray-50 p-4 rounded-lg border border-gray-200">
                <p class="text-sm text-gray-500">Nama Pendaftar</p>
                <p class="font-bold text-lg text-mkp-black">{{ $pendaftar->nama_lengkap }}</p>
                <p class="text-sm text-gray-500 mt-2">Divisi Pilihan</p>
                <p class="font-bold text-mkp-blue">{{ $pendaftar->divisi }}</p>
            </div>

            <form action="/admin/wawancara/{{ $pendaftar->id }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700">Pewawancara</label>
                    <input type="text" name="pewawancara" required placeholder="Nama Panitia" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-mkp-pink focus:border-mkp-pink">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Note (Catatan Tambahan)</label>
                    <textarea name="note" rows="4" placeholder="Tuliskan evaluasi di sini..." class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-mkp-pink focus:border-mkp-pink"></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Nilai Akhir (Grade)</label>
                    <select name="grade" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md text-lg font-bold text-center focus:ring-mkp-pink focus:border-mkp-pink">
                        <option value="" disabled selected>-- Pilih --</option>
                        <option value="A">A - Sangat Baik</option>
                        <option value="B">B - Baik</option>
                        <option value="C">C - Cukup</option>
                        <option value="D">D - Kurang</option>
                        <option value="E">E - Gagal</option>
                    </select>
                </div>

                <button type="submit" class="w-full bg-mkp-black text-white font-bold py-3 px-4 rounded-md hover:bg-gray-800 transition shadow-lg mt-4">
                    Simpan Nilai
                </button>
                <a href="/admin/pendaftar" class="block text-center mt-3 text-sm text-gray-500 hover:text-gray-800">Kembali ke Dashboard</a>
            </form>
        </div>

    </div>
</body>
</html>
