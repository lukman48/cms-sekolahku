<?php

namespace App\Database\Seeds;

use App\Models\PageModel;
use CodeIgniter\Database\Seeder;

/**
 * Halaman statis default (SPMB & PPID) yang menjadi target route
 * catch-all /(:any) => Pages::view.
 *
 * Idempotent: dikunci per slug — baris yang sudah ada di-update,
 * yang belum di-insert. Aman dijalankan berulang kali.
 */
class PageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = new PageModel();

        foreach ($this->definitions() as $def) {
            $existing = $pages->where('slug', $def['slug'])->first();

            if ($existing) {
                $pages->update((int) $existing['id'], $def);
            } else {
                $pages->insert($def);
            }
        }
    }

    /**
     * @return array<int, array<string, string>>
     */
    private function definitions(): array
    {
        return [
            [
                'slug'             => 'spmb',
                'title'            => 'Penerimaan Peserta Didik Baru (SPMB)',
                'excerpt'          => 'Alur dan tahapan pendaftaran peserta didik baru: dari identitas diri sampai finalisasi dan cetak PDF.',
                'status'           => 'published',
                'meta_title'       => 'SPMB — Penerimaan Peserta Didik Baru',
                'meta_description' => 'Sepuluh tahapan SPMB: identitas, alamat, kontak, data orang tua, asal sekolah, pilihan program, nilai rapor, dokumen, hingga finalisasi.',
                'content'          => $this->spmbContent(),
            ],
            [
                'slug'             => 'ppid',
                'title'            => 'Pejabat Pengelola Informasi dan Dokumentasi (PPID)',
                'excerpt'          => 'Struktur PPID, jenis informasi publik yang dilayani, dan cara mengajukan permintaan informasi.',
                'status'           => 'published',
                'meta_title'       => 'PPID — Informasi Publik',
                'meta_description' => 'Susunan PPID utama dan pelaksana, daftar informasi berkala serta atas permintaan, dan mekanisme layanan informasi.',
                'content'          => $this->ppidContent(),
            ],
        ];
    }

    private function spmbContent(): string
    {
        $items = '';

        foreach (default_spmb_steps() as $step) {
            $items .= '<li><strong>' . esc($step['title']) . '</strong> — ' . esc($step['desc']) . "</li>\n";
        }

        return '<p>Halaman ini memuat alur lengkap Penerimaan Peserta Didik Baru (SPMB). '
            . 'Seluruh tahapan dijalankan berurutan pada formulir daring; progress tersimpan '
            . 'per-pos sehingga dapat dilanjutkan kapan saja.</p>'
            . '<h2>Tahapan SPMB</h2>'
            . "<ol>\n{$items}</ol>"
            . '<h2>Dasar Hukum & Sumber</h2>'
            . '<p>Panduan ini mengikuti ketentuan penerimaan peserta didik baru yang berlaku '
            . 'di sekolah serta dapat disesuaikan per tingkat pendidikan melalui '
            . '<em>Admin &rarr; Settings</em> (bagian SPMB steps).</p>'
            . '<h2>Butuh Bantuan?</h2>'
            . '<p>Hubungi panitia SPMB melalui halaman <a href="' . base_url('contact') . '">Kontak</a> '
            . 'atau kunjungi sekolah pada jam layanan pendaftaran.</p>';
    }

    private function ppidContent(): string
    {
        return '<p>Pejabat Pengelola Informasi dan Dokumentasi (PPID) melayani permohonan '
            . 'informasi publik dan dokumentasi sekolah sesuai ketentuan keterbukaan informasi.</p>'
            . '<h2>Susunan PPID</h2>'
            . '<ul>'
            . '<li><strong>PPID Utama</strong> — ditetapkan oleh Kepala Sekolah; penanggung jawab layanan.</li>'
            . '<li><strong>PPID Pelaksana</strong> — tiap unit/bidang; pengelola informasi teknis di unitnya.</li>'
            . '</ul>'
            . '<h2>Jenis Informasi yang Dilayani</h2>'
            . '<ul>'
            . '<li><strong>Informasi berkala</strong> — dipublikasikan otomatis: profil sekolah, program, agenda, dan laporan kinerja.</li>'
            . '<li><strong>Informasi tersedia setiap saat</strong> — dokumen yang siap dilayani: RKAS, data peserta didik, dan keputusan penting.</li>'
            . '<li><strong>Informasi setiap permintaan</strong> — diaktifkan atas permohonan pemohon.</li>'
            . '</ul>'
            . '<h2>Cara Mengajukan Permintaan</h2>'
            . '<ol>'
            . '<li>Kirimkan permohonan melalui halaman <a href="' . base_url('contact') . '">Kontak</a> (tulis identitas dan informasi yang diminta).</li>'
            . '<li>Permohonan diverifikasi oleh PPID Pelaksana terkait.</li>'
            . '<li>Informasi diserahkan sesuai batas waktu ketentuan, tertulis atau salinan.</li>'
            . '</ol>'
            . '<h2>Keterbatasan</h2>'
            . '<p>Informasi yang dikecualikan: rahasia negara, pribadi, dan laporan yang masih '
            . 'disusun — tetap dapat diminta dengan alasan yang dapat dipertanggungjawabkan.</p>';
    }
}