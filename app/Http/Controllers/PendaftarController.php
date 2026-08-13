<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pendaftar;
use App\Models\GaleriLink;

class PendaftarController extends Controller
{
    // 1. Menampilkan Dashboard Admin (Tabel Pendaftar & Kelola Link Drive)
    public function index()
    {
        $pendaftars = Pendaftar::latest()->get();
        $galeriLinks = GaleriLink::latest()->get();
        return view('pendaftaran.admin', compact('pendaftars', 'galeriLinks'));
    }

    // 2. Menampilkan Form Pendaftaran
    public function create()
    {
        return view('pendaftaran.form');
    }

    // 3. Memproses Data Form Pendaftaran
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap'   => 'required|string|max:255',
            'angkatan'       => 'required|string|max:50',
            'jurusan'        => 'required|string|max:100',
            'no_whatsapp'    => 'required|string|max:20',
            'divisi'         => 'required|string|max:100',
            'akun_instagram' => 'required|string|max:100',
            'link_karya'     => 'required|url',
        ]);

        Pendaftar::create($validated);

        return redirect('/daftar')->with('success', 'Pendaftaran berhasil dikirim! Silakan tunggu informasi wawancara selanjutnya.');
    }

    // 4. Membuka Gembok Form Pendaftaran (Smart Gate Instagram)
    public function unlockIg()
    {
        session(['ig_unlocked' => true]);
        return redirect('/daftar');
    }

    // 5. Membuka Halaman Wawancara & Mengacak Soal
    public function wawancara($id)
    {
        $pendaftar = Pendaftar::findOrFail($id);

        // Bank Soal Umum (15 Pertanyaan)
        $bankUmum = [
            "Perkenalkan diri kamu?",
            "Alasan bergabung dalam ukm MKP?",
            "Alasan masuk divisi yang dipilih?",
            "Rencana kamu kedepannya untuk MKP?",
            "Hal apa yang kamu ingin dapatkan atau pelajari dalam MKP?",
            "Apa yang kamu ketahui tentang MKP?",
            "Masuk MKP itu ikut-ikutan atau memang niat dari diri ingin belajar dan berkarya dan bangga?",
            "Kenapa kami harus memilih kamu?",
            "Apa kelebihan dan kekurangan kamu?",
            "Apakah kamu bisa bekerja dalam tim?",
            "Jika lulus, Bagaimana kamu membagi waktu antara perkuliahan, kegiatan organisasi, dan kegiatan pribadi??",
            "Bagaimana kamu bisa mastiin untuk memenuhi deadline penting?",
            "Bagaimana cara kamu mengatasi konflik atau perbedaan pendapat untuk kedepanya?",
            "Bagaimana kamu berencana untuk mendukung mengembangkan ukm ini?",
            "Bisakah anda berbagi pengalaman anda dalam project atau kegiatan yang relevan dengan ukm ini?"
        ];

        // Bank Soal Divisi (10 Pertanyaan)
        $bankDivisi = [
            "1-10 seberapa besar besar keinginan kamu untuk belajar di divisi ini, beri alasanya!?",
            "Apa perangkat lunak atau alat multimedia yang kamu kuasai/pakai saat ini?",
            "Dapatkah kamu memberi contoh project/karya yang telah kamu kerjakan sebelumnya?",
            "Apa kontribusi yang kamu harapkan bisa kamu berikan kepada divisi yang kamu pilih?",
            "Bagaimana kamu menilai keberhasilan suatu project divisi yang kamu pilih?",
            "Bagaimana biasanya mendekati project kreatif? Adakah proses tertentu yang kamu ikuti?",
            "Harapan kamu masuk divisi ini? Apa saja pelajaran yang kamu ingin dapatkan?",
            "Bagaimana kamu mengatasi tantangan yang mungkin muncul dalam pengembangan project perdivisi, seperti Batasan anggaran atau jadwal yang ketat?",
            "Bagaimana kamu biasanya mengelola project multimedia, dari konsep hingga pelaksanaan?",
            "Bagaimana kamu menangani kritik atau masukan dari senior/teman perdivisi?"
        ];

        // LOGIKA PENGACAK: Ambil 5 Soal Umum dan 3 Soal Divisi secara acak (Randomizer)
        $soalUmum = collect($bankUmum)->random(5);
        $soalDivisi = collect($bankDivisi)->random(3);

        return view('pendaftaran.wawancara', compact('pendaftar', 'soalUmum', 'soalDivisi'));
    }

    // 6. Menyimpan Hasil Penilaian Wawancara
    public function simpanWawancara(Request $request, $id)
    {
        $pendaftar = Pendaftar::findOrFail($id);

        $pendaftar->update([
            'pewawancara'         => $request->pewawancara,
            'catatan_pewawancara' => $request->note,
            'grade'               => $request->grade,
            'status_seleksi'      => 'Sudah Diwawancara'
        ]);

        return redirect('/admin/pendaftar')->with('success', 'Nilai wawancara ' . $pendaftar->nama_lengkap . ' berhasil disimpan!');
    }

    // 7. Ekspor Data Pendaftar & Nilai ke Excel (CSV)
    public function exportExcel()
    {
        $filename = "Data_Pendaftar_MKP_2026.csv";
        $pendaftars = Pendaftar::latest()->get();

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['Nama Lengkap', 'Angkatan', 'Jurusan', 'No WhatsApp', 'Instagram', 'Divisi', 'Link Karya', 'Grade Nilai', 'Pewawancara', 'Catatan Wawancara', 'Waktu Daftar'];

        $callback = function() use($pendaftars, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($pendaftars as $p) {
                fputcsv($file, [
                    $p->nama_lengkap,
                    $p->angkatan,
                    $p->jurusan,
                    $p->no_whatsapp,
                    $p->akun_instagram,
                    $p->divisi,
                    $p->link_karya,
                    $p->grade ?? 'Belum Dinilai',
                    $p->pewawancara ?? '-',
                    $p->catatan_pewawancara ?? '-',
                    $p->created_at
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // 8. Menyimpan Link Google Drive Event Baru (CMS)
    public function storeGaleriLink(Request $request)
    {
        $request->validate([
            'judul_event' => 'required|string|max:255',
            'url_drive'   => 'required|url'
        ]);

        GaleriLink::create([
            'judul_event' => $request->judul_event,
            'url_drive'   => $request->url_drive
        ]);

        return redirect('/admin/pendaftar')->with('success', 'Link Google Drive berhasil ditambahkan!');
    }

    // 9. Menghapus Link Google Drive Event (CMS)
    public function deleteGaleriLink($id)
    {
        $link = GaleriLink::findOrFail($id);
        $link->delete();

        return redirect('/admin/pendaftar')->with('success', 'Link berhasil dihapus!');
    }
}
