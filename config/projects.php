<?php

/*
|--------------------------------------------------------------------------
| Data proyek
|--------------------------------------------------------------------------
| Field yang tidak punya data (null / array kosong) tidak dirender.
| status: completed | in-progress | experiment
| Tambah proyek = tambah satu entri di sini; tidak perlu menyentuh view.
*/

return [

    'status_labels' => [
        'completed' => 'Selesai',
        'in-progress' => 'Dalam pengerjaan',
        'experiment' => 'Eksperimen',
    ],

    'items' => [

        [
            'slug' => 'digiverse-business-plan',
            'title' => 'Finalis Business Plan Competition DiGiVerse',
            'summary' => 'Rencana bisnis tim yang lolos ke babak final kompetisi DiGiVerse.',
            'category' => 'Kompetisi',
            'status' => 'completed',
            'year' => null,
            'role' => 'Anggota tim penyusun rencana bisnis',
            'featured' => true,
            'technologies' => ['Riset pengguna', 'Model bisnis', 'Presentasi'],
            'problem' => 'Kompetisi menuntut rencana bisnis yang utuh: masalah nyata, model pendapatan yang masuk akal, dan kelayakan yang bisa dipertahankan saat ditanya juri.',
            'approach' => 'Menemukan masalah lebih dulu lewat riset, menyusun model bisnis dari temuan itu, lalu menguji asumsi yang paling rapuh sebelum naskah difinalkan dan presentasi disiapkan.',
            'contributions' => [
                'Menyusun bagian naskah rencana bisnis bersama tim.',
                'Menyiapkan materi presentasi untuk dewan juri.',
            ],
            'outcome' => 'Tim lolos sebagai finalis Business Plan Competition DiGiVerse.',
            'limitations' => 'Naskah rencana bisnis dan materi presentasi tidak dipublikasikan di halaman ini.',
            'repository' => null,
            'demo' => null,
        ],

        [
            'slug' => 'alur-kerja-multi-agent',
            'title' => 'Alur Kerja Multi-Agent untuk Produksi Konten',
            'summary' => 'Satu orkestrator membagi tugas ke agent spesialis — peneliti, penulis, desainer, pemeriksa — lalu menggabungkan hasilnya.',
            'category' => 'AI & otomasi',
            'status' => 'in-progress',
            'year' => null,
            'role' => 'Perancang alur dan operator',
            'featured' => true,
            'technologies' => ['Hermes Agent', 'LLM lokal (endpoint kompatibel OpenAI)', 'Node.js', 'Python', 'Markdown'],
            'problem' => 'Pekerjaan konten berulang dan berpindah-pindah alat: cari referensi, tulis, rancang tampilan, periksa. Setiap perpindahan menambah waktu dan menghilangkan konteks yang sudah dikumpulkan.',
            'approach' => 'Memecah pekerjaan ke beberapa agent dengan tanggung jawab sempit dan menaruh satu orkestrator di depan untuk membagi tugas serta memeriksa hasil sebelum diteruskan. Model bahasa dijalankan di server sendiri agar biaya dan data tetap terkendali.',
            'contributions' => [
                'Menulis instruksi peran untuk setiap agent beserta batas tugasnya.',
                'Menyusun alur serah-terima tugas dan format keluaran antar agent.',
                'Menghubungkan agent ke server LLM lokal dan alat kerja seperti berkas, terminal, dan peramban.',
            ],
            'outcome' => 'Alur berjalan dari awal sampai akhir: riset, penulisan, perancangan tampilan, dan pemeriksaan dikerjakan agent terpisah dengan satu titik koordinasi.',
            'limitations' => 'Kualitas keluaran sangat bergantung pada kejelasan instruksi, dan pemeriksaan akhir tetap dilakukan manual.',
            'repository' => null,
            'demo' => null,
        ],

        [
            'slug' => 'video-motion-remotion',
            'title' => 'Video Motion Berbasis Kode',
            'summary' => 'Video pembelajaran 1920×1080 yang seluruh adegannya ditulis sebagai komponen React dan disinkronkan oleh satu berkas timeline.',
            'category' => 'Media',
            'status' => 'in-progress',
            'year' => null,
            'role' => 'Penulis naskah, animator, editor',
            'featured' => true,
            'technologies' => ['Remotion', 'React', 'TypeScript', 'FFmpeg', 'ElevenLabs'],
            'problem' => 'Video pembelajaran biasanya dirakit manual di aplikasi editor. Revisi kecil menyentuh banyak klip sekaligus, dan membuat ulang versi berbeda berarti mengulang hampir seluruh pekerjaan.',
            'approach' => 'Setiap adegan menjadi komponen React, sementara durasi, teks, dan narasi dibaca dari satu berkas timeline. Revisi dilakukan di berkas itu, lalu render ulang menghasilkan video baru tanpa membuka aplikasi editor.',
            'contributions' => [
                'Menulis naskah dan memecahnya menjadi adegan bertiming.',
                'Membangun komponen adegan beserta objek pendukung di dalamnya.',
                'Menjalankan render produksi dan memeriksa hasil per frame sebelum dinyatakan selesai.',
            ],
            'outcome' => 'Render final 1920×1080 30 fps selesai tanpa error: 4.317 frame, durasi 2 menit 24 detik.',
            'limitations' => 'Berkas audio (voice-over dan efek suara) masih dirakit terpisah dari pipeline render.',
            'repository' => null,
            'demo' => null,
        ],

        [
            'slug' => 'ruang-chat-room',
            'title' => 'RUANG — Ruang Chat dengan Bot di Dalamnya',
            'summary' => 'Aplikasi chat room yang menempatkan beberapa bot agent sebagai peserta percakapan, bukan sebagai jendela chat terpisah.',
            'category' => 'Web',
            'status' => 'in-progress',
            'year' => null,
            'role' => 'Pengembang',
            'featured' => false,
            'technologies' => ['Node.js', 'TypeScript', 'Hermes Agent', 'REST API'],
            'problem' => 'Bot agent umumnya dipakai sendirian di satu jendela percakapan, sehingga tidak ada ruang bersama untuk melihat beberapa agent bekerja pada topik yang sama.',
            'approach' => 'Membangun server chat yang menyimpan pesan dan meneruskannya ke profil bot melalui API, dengan identitas dan peran berbeda untuk tiap peserta.',
            'contributions' => [
                'Menyiapkan server chat dan alur pengiriman pesan.',
                'Menghubungkan server ke beberapa profil bot Hermes.',
            ],
            'outcome' => 'Server berjalan dan beberapa bot dapat membalas di ruang yang sama.',
            'limitations' => 'Belum ada autentikasi pengguna; riwayat pesan masih tersimpan secara lokal.',
            'repository' => null,
            'demo' => null,
        ],

    ],
];
