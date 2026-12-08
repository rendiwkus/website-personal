<?php

/*
|--------------------------------------------------------------------------
| Identitas dan konten profil
|--------------------------------------------------------------------------
| Satu sumber data untuk seluruh halaman. Nilai yang masih null tidak
| ditampilkan sama sekali — jangan isi dengan teks placeholder.
| Isi lewat .env: SITE_EMAIL, SITE_LINKEDIN.
*/

return [

    'name' => 'Rendi Wija Kusuma',
    'short_name' => 'Rendi',
    'role' => 'Mahasiswa Pendidikan Teknik Informatika',
    'role_short' => 'Pendidikan Teknik Informatika',
    'campus' => 'Universitas Pendidikan Ganesha',
    'campus_short' => 'Undiksha',
    'location' => 'Singaraja, Bali',

    'tagline' => 'Menulis kode, merangkai media, mengotomasi pekerjaan yang berulang.',

    'intro' => 'Saya Rendi, mahasiswa Pendidikan Teknik Informatika di Universitas Pendidikan Ganesha. Sebagian besar waktu saya dipakai untuk membangun aplikasi web, merancang alur kerja AI agent, dan memproduksi media pembelajaran berbasis video. Halaman ini berisi apa yang benar-benar sudah saya kerjakan, sejauh mana, dan di mana batasannya.',

    'email' => env('SITE_EMAIL'),
    'github' => 'https://github.com/rendiwkus',
    'linkedin' => env('SITE_LINKEDIN'),
    'instagram' => 'https://www.instagram.com/rendi_w15',
    'tiktok' => 'https://www.tiktok.com/@rendixv',
    'cv' => null,

    'nav' => [
        ['label' => 'Beranda', 'route' => 'home'],
        ['label' => 'Tentang', 'route' => 'about'],
        ['label' => 'Proyek', 'route' => 'projects.index'],
        ['label' => 'Kontak', 'route' => 'contact'],
    ],

    'focus' => [
        [
            'title' => 'Pengembangan web',
            'body' => 'Aplikasi Laravel dengan Blade dan Tailwind: struktur data yang rapi, tampilan yang tidak berlebihan, dan halaman yang tetap enak dibaca di ponsel.',
        ],
        [
            'title' => 'AI agent & otomasi',
            'body' => 'Merancang alur kerja beberapa agent dengan pembagian peran yang sempit, satu titik koordinasi, dan model bahasa yang berjalan di server sendiri.',
        ],
        [
            'title' => 'Media pembelajaran',
            'body' => 'Video motion yang ditulis sebagai kode, sehingga durasi, teks, dan narasi bisa direvisi tanpa merakit ulang seluruh proyek di aplikasi editor.',
        ],
    ],

    'now' => [
        'Merapikan pipeline video motion: satu berkas timeline mengatur seluruh adegan, render ulang menghasilkan versi baru.',
        'Menguji alur kerja beberapa agent (orkestrator dan spesialis) untuk produksi konten dan pemeriksaan hasil.',
        'Menata portofolio ini sebagai dokumentasi jujur atas apa yang sudah dan belum selesai.',
    ],

    'skills' => [
        [
            'label' => 'Web',
            'items' => ['PHP', 'Laravel', 'Blade', 'Tailwind CSS', 'JavaScript', 'TypeScript', 'REST API', 'SQLite', 'MySQL'],
        ],
        [
            'label' => 'AI & otomasi',
            'items' => ['Hermes Agent', 'Orkestrasi multi-agent', 'LLM lokal (endpoint kompatibel OpenAI)', 'Perancangan prompt dan alur tugas', 'Python'],
        ],
        [
            'label' => 'Media & tooling',
            'items' => ['Remotion', 'React', 'FFmpeg', 'ElevenLabs', 'Git', 'GitHub', 'Composer', 'npm', 'Laragon'],
        ],
        [
            'label' => 'Sedang dipelajari',
            'items' => ['Flutter', 'Pengolahan citra digital', 'Perancangan media ajar'],
        ],
    ],

    'education' => [
        [
            'title' => 'S1 Pendidikan Teknik Informatika',
            'org' => 'Universitas Pendidikan Ganesha',
            'note' => 'Menggabungkan dasar teknik informatika dengan perancangan pembelajaran: menulis perangkat lunak sekaligus memikirkan bagaimana ia diajarkan.',
        ],
    ],

    'honors' => [
        [
            'title' => 'Finalis Business Plan Competition DiGiVerse',
            'note' => 'Rencana bisnis tim lolos ke babak final setelah melalui tahap penyusunan naskah dan presentasi di hadapan dewan juri.',
        ],
    ],

    'principles' => [
        'Kerjakan yang benar-benar dipakai; buang yang hanya membuat halaman terlihat sibuk.',
        'Sebutkan batasan sebelum menyebut hasil.',
        'Kalau tidak bisa dibuktikan, jangan ditulis sebagai pencapaian.',
        'Satu bagian selesai utuh lebih berguna daripada lima bagian setengah jadi.',
    ],

    'beyond' => 'Di luar layar: berkebun tanaman hias, jalan kaki keliling Singaraja, dan membaca ulang dokumentasi yang tadi dilewati.',
];
