# Product Requirements Document (PRD)

## Personal Website --- Rendi Wija Kusuma

**Versi:** 1.0\
**Status:** Draft untuk implementasi\
**Tanggal:** 8 Desember 2026\
**Produk:** Personal portfolio website\
**Pemilik:** Rendi Wija Kusuma

------------------------------------------------------------------------

## 1. Ringkasan Produk

Website personal yang berfungsi sebagai pusat identitas profesional
Rendi Wija Kusuma, mahasiswa Pendidikan Teknik Informatika di
Universitas Pendidikan Ganesha. Website ini memperlihatkan profil,
kemampuan, proyek nyata, pengalaman akademik dan aktivitas yang relevan,
serta menyediakan cara mudah bagi pengunjung untuk menghubungi pemilik
website.

Website harus terasa seperti karya personal seorang calon pendidik
sekaligus pengembang teknologi---bukan landing page agensi, template
startup, atau hasil generasi AI yang hanya terlihat menarik tetapi minim
substansi.

**Prinsip utama:** isi yang autentik, struktur yang jelas, visual yang
terukur, performa baik, dan interaksi yang memang berguna.

## 2. Latar Belakang dan Masalah

Portofolio yang tersebar di repositori, dokumen, dan platform berbeda
membuat orang lain sulit memahami kemampuan serta proses belajar
pemiliknya secara utuh. Website personal akan menjadi satu titik akses
untuk mengenal profil, melihat hasil karya, memahami kontribusi, dan
menghubungi pemilik.

Masalah yang ingin diselesaikan:

1.  Belum ada satu halaman terpusat untuk memperkenalkan identitas dan
    fokus keahlian.
2.  Proyek teknis dan akademik membutuhkan konteks agar tidak hanya
    tampil sebagai daftar judul.
3.  Pengunjung membutuhkan navigasi sederhana untuk menemukan karya yang
    relevan.
4.  Website perlu mudah diperbarui ketika ada proyek, pengalaman, atau
    kemampuan baru.

## 3. Tujuan Produk

### 3.1 Tujuan utama

-   Membangun personal brand yang jujur dan konsisten.
-   Menampilkan proyek dengan penjelasan masalah, proses, teknologi, dan
    hasil.
-   Menunjukkan irisan minat pada teknologi, pengembangan perangkat
    lunak, dan pendidikan.
-   Memudahkan dosen, rekan, komunitas, maupun calon kolaborator
    menghubungi pemilik.
-   Menjadi ruang dokumentasi perkembangan kompetensi dari waktu ke
    waktu.

### 3.2 Indikator keberhasilan

-   Pengunjung dapat memahami siapa pemilik website dan fokusnya dalam
    waktu singkat.
-   Pengunjung dapat membuka detail proyek dari halaman utama tanpa
    kebingungan.
-   Seluruh tautan penting dan formulir kontak berfungsi.
-   Website nyaman digunakan pada ponsel, tablet, dan desktop.
-   Halaman inti memiliki performa dan aksesibilitas yang baik.
-   Konten dapat diperbarui tanpa merombak keseluruhan layout.

**Catatan:** jangan menampilkan angka pengunjung, statistik
keberhasilan, testimoni, atau klaim dampak sebelum tersedia data yang
benar-benar dapat diverifikasi.

## 4. Target Pengguna

  -----------------------------------------------------------------------
  Pengguna                            Kebutuhan
  ----------------------------------- -----------------------------------
  Dosen dan lingkungan akademik       Melihat proyek, kompetensi, dan
                                      perkembangan akademik yang relevan

  Rekruter atau calon pemberi         Menilai kemampuan melalui bukti
  kesempatan                          proyek, bukan klaim umum

  Pengembang dan komunitas teknologi  Memahami teknologi yang digunakan
                                      dan melihat kode atau demo

  Calon rekan kolaborasi              Mengetahui minat, cara kerja, dan
                                      jalur kontak
  -----------------------------------------------------------------------

## 5. Positioning dan Karakter Brand

**Positioning:** portofolio personal mahasiswa Pendidikan Teknik
Informatika yang mengembangkan solusi digital dan memiliki ketertarikan
pada penerapan teknologi dalam pembelajaran.

**Karakter:** - Personal, tetapi tetap profesional. - Percaya diri tanpa
melebih-lebihkan kemampuan. - Teknologis, tetapi tidak terlihat seperti
dashboard produk SaaS. - Terstruktur dan informatif. - Memiliki sentuhan
editorial yang hangat dan tidak kaku.

**Hindari:** jargon seperti "passionate tech enthusiast" tanpa bukti,
klaim "expert" yang tidak terukur, kalimat pemasaran generik, dan
deskripsi proyek yang tidak menjelaskan kontribusi pemilik.

## 6. Ruang Lingkup

### 6.1 Fitur prioritas (MVP)

1.  **Home**
    -   Nama dan perkenalan singkat.
    -   Fokus bidang atau minat utama.
    -   Pilihan menuju proyek dan profil.
    -   Beberapa proyek pilihan.
    -   Tautan kontak yang jelas.
2.  **About**
    -   Latar belakang pendidikan.
    -   Minat dalam teknologi dan pendidikan.
    -   Prinsip atau pendekatan dalam mengerjakan proyek.
    -   Informasi relevan lainnya yang memang ingin dipublikasikan.
3.  **Projects**
    -   Daftar proyek berbentuk kartu atau daftar editorial.
    -   Kategori/filter sederhana jika jumlah proyek sudah cukup banyak.
    -   Setiap proyek memiliki halaman detail atau modal yang dapat
        dibagikan melalui URL.
    -   Informasi status proyek: selesai, dalam pengembangan, atau
        eksperimen.
4.  **Project Detail**
    -   Ringkasan proyek.
    -   Masalah atau kebutuhan yang diangkat.
    -   Peran dan kontribusi pribadi.
    -   Teknologi yang digunakan beserta alasan pemilihannya.
    -   Proses dan keputusan penting.
    -   Hasil, keterbatasan, dan hal yang dipelajari.
    -   Tautan repository, demo, atau dokumentasi jika tersedia.
5.  **Contact**
    -   Email atau kanal kontak yang dipilih pemilik.
    -   Tautan GitHub dan LinkedIn jika tersedia.
    -   Tombol salin email sebagai peningkatan kenyamanan.
    -   Jangan membuat formulir kontak palsu yang tidak benar-benar
        mengirim pesan.
6.  **Responsive navigation**
    -   Navigasi desktop yang ringkas.
    -   Navigasi mobile yang mudah digunakan.
    -   Penanda halaman aktif dan fokus keyboard yang jelas.

### 6.2 Fitur tambahan (setelah MVP)

-   Catatan teknis atau tulisan singkat.
-   Pengalaman organisasi, kepanitiaan, atau kegiatan akademik.
-   Unduhan CV dalam format PDF.
-   Bahasa Indonesia dan Inggris.
-   Tema gelap jika implementasinya konsisten dan tidak mengganggu
    keterbacaan.

### 6.3 Di luar ruang lingkup MVP

-   Login pengguna dan dashboard admin.
-   CMS kompleks.
-   Komentar, like, dan sistem akun.
-   Animasi 3D berat atau efek scroll yang menghambat akses.
-   Blog dengan konten otomatis.
-   Integrasi analitik invasif.
-   Fitur AI chatbot yang tidak memiliki kebutuhan nyata.

## 7. Struktur Informasi dan Navigasi

Struktur utama:

``` text
/
├── Home
├── About
├── Projects
│   └── [project-slug]
├── Contact
└── (Opsional) Notes
```

Navigasi utama cukup memuat: **Home, About, Projects, Contact**.
Tambahkan Notes hanya jika kontennya sudah tersedia.

Alur pengunjung yang diharapkan:

1.  Pengunjung membuka Home.
2.  Pengunjung memahami identitas dan fokus pemilik.
3.  Pengunjung melihat proyek yang relevan.
4.  Pengunjung membuka detail proyek untuk menilai kontribusi dan
    proses.
5.  Pengunjung menghubungi pemilik jika tertarik berdiskusi atau
    berkolaborasi.

## 8. Persyaratan Konten

Konten adalah bagian utama produk, bukan pengisi layout. Semua informasi
harus berasal dari pengalaman dan data yang benar.

### 8.1 Profil

Gunakan informasi awal berikut, lalu minta pemilik memeriksa kembali
sebelum publikasi:

-   Nama: Rendi Wija Kusuma.
-   Pendidikan: Pendidikan Teknik Informatika, Universitas Pendidikan
    Ganesha.
-   Fokus narasi: mahasiswa yang mempelajari pengembangan teknologi dan
    penerapannya dalam konteks pendidikan.
-   Lokasi: cukup tampilkan "Singaraja, Bali" jika pemilik
    menyetujuinya. Jangan menampilkan alamat pribadi.

### 8.2 Kandidat proyek awal

Proyek berikut merupakan kandidat dari aktivitas yang pernah dikerjakan.
Masukkan hanya jika pemilik dapat menyediakan bukti, detail kontribusi,
dan status terbaru.

  -----------------------------------------------------------------------
  Kandidat                            Informasi yang harus dilengkapi
  ----------------------------------- -----------------------------------
  Barbershop booking system (Laravel) Fitur yang benar-benar selesai,
                                      peran pribadi, screenshot,
                                      repository/demo

  Course Explorer (Flutter)           Arsitektur, pengelolaan state,
                                      integrasi API, status implementasi

  SmartWasteDetector                  Peran pribadi, model/dataset yang
                                      digunakan, hasil pengujian yang
                                      dapat dibuktikan

  Image Processing GUI                Fitur yang selesai, library, contoh
                                      input-output, batasan

  Proyek pembelajaran Informatika     Tujuan pembelajaran, sasaran,
                                      rancangan media atau perangkat
                                      ajar, hasil uji jika ada
  -----------------------------------------------------------------------

Jangan mengarang metrik, jumlah pengguna, performa model, nilai
akademik, klien, atau dampak proyek. Jika proyek belum selesai,
tampilkan secara jujur sebagai eksperimen atau pekerjaan dalam proses.

### 8.3 Template penulisan proyek

Setiap proyek harus menjawab:

-   **Apa:** proyek ini melakukan apa?
-   **Mengapa:** masalah atau kebutuhan apa yang mendorong pembuatannya?
-   **Peran:** bagian mana yang dikerjakan langsung oleh pemilik?
-   **Bagaimana:** pendekatan dan teknologi apa yang digunakan, serta
    alasannya?
-   **Hasil:** apa yang sudah berjalan dan bagaimana cara
    membuktikannya?
-   **Evaluasi:** apa keterbatasan dan hal yang akan diperbaiki?

## 9. Arahan Desain UI/UX

### 9.1 Arah visual

Gunakan gaya **minimal editorial dengan sentuhan digital**. Desain harus
punya identitas melalui tipografi, komposisi, spacing, dan detail
kecil---bukan mengandalkan efek dekoratif.

Arah yang disarankan: - Latar netral seperti off-white atau charcoal,
dengan satu warna aksen yang konsisten. - Tipografi sans-serif yang
sangat terbaca; boleh dipasangkan dengan serif secara terbatas untuk
aksen editorial. - Grid dan alignment konsisten. - Ruang kosong yang
cukup. - Screenshot proyek asli sebagai visual utama. - Ikon seperlunya
dan konsisten. - Kontras teks memenuhi standar aksesibilitas.

### 9.2 Larangan desain "AI slop"

Hindari pola visual dan konten yang membuat website terasa generik atau
dibuat otomatis:

-   Gradient ungu/biru yang dipakai hanya karena tren.
-   Glassmorphism di setiap kartu.
-   Bola, blob, glow, grid neon, dan dekorasi abstrak tanpa fungsi.
-   Foto stok orang di depan laptop sebagai pengganti bukti karya.
-   Avatar AI atau ilustrasi robot yang tidak relevan.
-   Setiap section dibuat dalam card dengan radius besar dan shadow
    tebal.
-   Headline bombastis seperti "Transforming Ideas Into Digital
    Reality".
-   Statistik palsu, testimonial fiktif, badge keahlian yang tidak dapat
    dibuktikan.
-   Animasi masuk untuk setiap elemen atau parallax berlebihan.
-   Efek cursor khusus yang mengganggu.
-   Copywriting panjang yang berulang dan tidak menyampaikan informasi.

**Uji desain:** jika sebuah elemen dihapus dan informasi maupun kegunaan
website tidak berkurang, pertimbangkan untuk menghapusnya.

### 9.3 Motion dan interaksi

-   Gunakan transisi singkat dan halus hanya untuk memberi umpan balik.
-   Hormati `prefers-reduced-motion`.
-   Hindari animasi yang menunda akses ke konten.
-   Hover bukan satu-satunya cara untuk mengungkap informasi.
-   Tombol, tautan, dan elemen interaktif harus memiliki state hover,
    focus, active, dan disabled yang sesuai.

### 9.4 Responsive behavior

-   Mobile-first.
-   Tidak ada horizontal overflow pada lebar layar kecil.
-   Teks tetap nyaman dibaca dan tidak terlalu kecil.
-   Navigasi mobile dapat dioperasikan dengan keyboard dan touch.
-   Screenshot proyek menggunakan rasio yang konsisten dan tidak
    terpotong secara merusak.

## 10. Persyaratan Fungsional

  -----------------------------------------------------------------------
  ID                      Persyaratan             Prioritas
  ----------------------- ----------------------- -----------------------
  FR-01                   Pengunjung dapat        Must
                          membuka halaman Home,   
                          About, Projects, dan    
                          Contact                 

  FR-02                   Pengunjung dapat        Must
                          membuka detail setiap   
                          proyek melalui URL yang 
                          stabil                  

  FR-03                   Tautan eksternal menuju Must
                          repository/demo membuka 
                          tujuan yang benar       

  FR-04                   Navigasi berfungsi pada Must
                          desktop dan mobile      

  FR-05                   Email dan kanal kontak  Must
                          dapat digunakan         

  FR-06                   Halaman menampilkan     Must
                          status proyek secara    
                          jujur                   

  FR-07                   Pemilik dapat menambah  Should
                          atau mengubah data      
                          proyek dengan proses    
                          sederhana               

  FR-08                   Pengunjung dapat        Could
                          mengunduh CV jika file  
                          sudah disediakan        

  FR-09                   Website menyediakan     Could
                          halaman Notes jika      
                          artikel sudah tersedia  
  -----------------------------------------------------------------------

## 11. Persyaratan Nonfungsional

### Performa

-   Optimalkan gambar (WebP/AVIF bila didukung).
-   Gunakan ukuran gambar yang sesuai dengan viewport.
-   Hindari dependensi besar yang tidak diperlukan.
-   Hindari layout shift saat font atau gambar dimuat.
-   Targetkan skor Core Web Vitals yang baik pada perangkat dan jaringan
    umum; ukur sebelum mengklaim hasil.

### Aksesibilitas

-   Struktur heading berurutan.
-   Semantic HTML.
-   Semua gambar informatif memiliki alt text.
-   Kontras warna memadai.
-   Semua fungsi utama dapat diakses dengan keyboard.
-   Focus indicator terlihat.
-   Form, jika ada, memiliki label dan pesan error yang jelas.

### SEO dan sharing

-   Setiap halaman memiliki title dan meta description unik.
-   Gunakan Open Graph metadata untuk preview tautan.
-   URL proyek mudah dibaca.
-   Sitemap dan robots.txt tersedia.
-   Gunakan canonical URL setelah domain ditetapkan.
-   Konten utama dapat diindeks mesin pencari.

### Keamanan dan privasi

-   Jangan mempublikasikan nomor identitas mahasiswa, alamat rumah,
    kredensial, token API, atau data pribadi.
-   Jangan menyimpan rahasia di repository publik atau frontend.
-   Gunakan HTTPS pada deployment.
-   Minimalkan tracking dan cookie yang tidak diperlukan.

### Maintainability

-   Komponen digunakan ulang ketika memang memiliki pola dan tanggung
    jawab yang sama.
-   Konten proyek dipisahkan dari struktur tampilan jika jumlahnya mulai
    berkembang.
-   Penamaan file, komponen, dan variabel konsisten.
-   Hindari abstraksi berlebihan untuk website statis sederhana.

## 12. Rekomendasi Teknologi

Stack final dapat disesuaikan dengan kemampuan dan kebutuhan
implementasi. Rekomendasi awal:

-   **Framework:** Next.js dengan App Router.
-   **Bahasa:** TypeScript.
-   **Styling:** Tailwind CSS dengan design tokens yang terpusat.
-   **Konten:** file Markdown/MDX atau data lokal terstruktur untuk MVP.
-   **Ikon:** satu library ikon yang konsisten, digunakan seperlunya.
-   **Deployment:** Vercel atau platform hosting setara.
-   **Version control:** Git dan GitHub.

Jangan menambahkan database, autentikasi, CMS, state management global,
atau backend hanya demi terlihat kompleks. Untuk portofolio yang
sebagian besar berisi konten statis, solusi statis lebih mudah dirawat
dan biasanya lebih cepat.

## 13. Arsitektur Konten Proyek

Simpan setiap proyek dengan struktur data yang konsisten. Contoh
konseptual:

``` ts
type Project = {
  slug: string;
  title: string;
  summary: string;
  category: string;
  status: "completed" | "in-progress" | "experiment";
  year: number;
  role: string;
  technologies: string[];
  problem: string;
  approach: string;
  contributions: string[];
  outcome: string;
  limitations?: string;
  coverImage?: string;
  gallery?: string[];
  repositoryUrl?: string;
  demoUrl?: string;
};
```

Field yang belum memiliki data tidak perlu ditampilkan. Jangan mengisi
field kosong dengan teks generik.

## 14. Komponen Utama

-   `SiteHeader`
-   `MobileNavigation`
-   `SiteFooter`
-   `SectionHeading`
-   `ProjectList`
-   `ProjectCard` atau `ProjectRow`
-   `ProjectDetail`
-   `SocialLinks`
-   `ContactLink`
-   `ThemeToggle` (opsional, hanya jika tema ganda benar-benar didukung)

Komponen harus dibuat berdasarkan kebutuhan nyata. Hindari membuat
komponen untuk setiap elemen kecil yang hanya digunakan sekali.

## 15. Acceptance Criteria

Website dinyatakan memenuhi MVP apabila:

-   [ ] Home menjelaskan identitas dan fokus pemilik secara spesifik.
-   [ ] About berisi informasi yang benar dan telah disetujui pemilik.
-   [ ] Minimal dua proyek nyata ditampilkan dengan kontribusi yang
    jelas; jika belum siap, tampilkan proyek yang tersedia tanpa
    mengarang.
-   [ ] Detail proyek menjelaskan masalah, proses, peran, hasil, dan
    keterbatasan.
-   [ ] Semua tautan telah diuji.
-   [ ] Navigasi desktop dan mobile berjalan.
-   [ ] Tidak ada layout rusak pada viewport mobile, tablet, dan
    desktop.
-   [ ] Seluruh fungsi utama dapat digunakan dengan keyboard.
-   [ ] Tidak ada placeholder, lorem ipsum, statistik palsu, atau konten
    fiktif.
-   [ ] Tidak ada error penting pada console dan tidak ada broken image.
-   [ ] Metadata dasar dan preview sosial telah disiapkan.
-   [ ] Build production berhasil.

## 16. Rencana Pengerjaan

### Tahap 1 --- Discovery dan content audit

-   Konfirmasi tujuan website dan audiens utama.
-   Kumpulkan foto, screenshot, repository, demo, CV, dan tautan.
-   Pilih proyek yang paling kuat berdasarkan bukti dan kontribusi.
-   Tulis konten profil dan deskripsi proyek.

**Output:** content inventory dan sitemap.

### Tahap 2 --- Design foundation

-   Tentukan tipografi, warna, spacing, grid, dan breakpoint.
-   Buat wireframe Home, About, Projects, Project Detail, dan Contact.
-   Uji keterbacaan dan alur navigasi pada mobile.

**Output:** design system ringan dan rancangan halaman.

### Tahap 3 --- Implementation

-   Buat struktur aplikasi dan routing.
-   Implementasikan komponen inti.
-   Masukkan konten nyata dan aset proyek.
-   Terapkan responsive behavior dan aksesibilitas.

**Output:** website MVP yang berfungsi.

### Tahap 4 --- Quality assurance

-   Uji seluruh tautan dan navigasi.
-   Uji berbagai ukuran viewport.
-   Periksa keyboard navigation, alt text, dan kontras.
-   Jalankan lint, type check, dan production build.
-   Audit metadata dan performa.

**Output:** release candidate.

### Tahap 5 --- Deployment dan maintenance

-   Hubungkan repository dengan platform deployment.
-   Konfigurasi domain dan HTTPS.
-   Periksa hasil deployment di perangkat nyata.
-   Perbarui proyek ketika ada perkembangan baru.

**Output:** website live dan alur pemeliharaan sederhana.

## 17. Risiko dan Mitigasi

  -----------------------------------------------------------------------
  Risiko                              Mitigasi
  ----------------------------------- -----------------------------------
  Konten proyek terlalu tipis         Lengkapi bukti, kontribusi, proses,
                                      dan evaluasi sebelum menambah
                                      dekorasi

  Terlalu banyak animasi              Terapkan motion budget; setiap
                                      animasi harus punya tujuan

  Scope melebar                       Selesaikan MVP sebelum menambah
                                      blog, CMS, atau fitur lain

  Website tampak seperti template     Gunakan narasi, screenshot, dan
                                      komposisi yang berasal dari karya
                                      nyata

  Klaim tidak dapat diverifikasi      Hapus klaim atau sertakan bukti
                                      yang relevan

  Sulit diperbarui                    Gunakan struktur konten sederhana
                                      dan dokumentasikan cara menambah
                                      proyek
  -----------------------------------------------------------------------

## 18. Instruksi Implementasi untuk AI Coding Agent

Gunakan PRD ini sebagai sumber kebutuhan produk, bukan alasan untuk
langsung menghasilkan banyak komponen tanpa perencanaan.

Sebelum menulis kode:

1.  Periksa struktur repository dan teknologi yang sudah tersedia.
2.  Identifikasi konfigurasi, dependensi, dan komponen yang dapat
    digunakan kembali.
3.  Susun rencana implementasi singkat berdasarkan MVP.
4.  Jika informasi profil, proyek, foto, atau tautan belum tersedia,
    gunakan placeholder yang eksplisit dan mudah diganti. Jangan
    mengarang fakta.
5.  Implementasikan satu bagian secara utuh sebelum berpindah ke bagian
    lain.

Saat menulis kode:

-   Utamakan solusi sederhana, terbaca, dan mudah dirawat.
-   Jangan menambah dependency tanpa alasan teknis.
-   Jangan membuat abstraksi atau konfigurasi berlebihan.
-   Jangan mengganti teknologi yang sudah ada tanpa menjelaskan alasan
    dan dampaknya.
-   Jangan menambahkan animasi atau dekorasi hanya untuk membuat halaman
    terlihat ramai.
-   Pastikan setiap tombol dan tautan memiliki fungsi nyata.
-   Gunakan semantic HTML dan aksesibilitas sejak awal.
-   Jangan menampilkan data pribadi atau rahasia.

Setelah implementasi:

-   Jalankan lint, type checking, dan production build yang tersedia.
-   Perbaiki error sebelum menyatakan pekerjaan selesai.
-   Uji navigasi, tautan, tampilan mobile, dan halaman detail proyek.
-   Laporkan bagian yang sudah selesai, yang belum selesai, asumsi yang
    digunakan, dan data yang masih perlu diberikan pemilik.

**Definition of Done:** website bukan sekadar terlihat bagus pada
screenshot. Website harus menyampaikan identitas yang autentik,
menampilkan bukti karya yang nyata, berfungsi pada perangkat umum, mudah
dipahami, dan dapat dipelihara.

------------------------------------------------------------------------

## 19. Keputusan yang Masih Perlu Dikonfirmasi

Sebelum publikasi, pemilik perlu menetapkan:

-   Domain yang akan digunakan.
-   Email dan akun sosial yang memang ingin dipublikasikan.
-   Foto profil atau keputusan untuk tidak menggunakan foto.
-   Proyek mana yang siap dipublikasikan beserta repository/demo.
-   Apakah CV akan tersedia untuk diunduh.
-   Apakah website hanya berbahasa Indonesia atau juga menyediakan
    bahasa Inggris.
-   Pilihan tema visual akhir.

Keputusan ini tidak menghambat pembuatan kerangka MVP, tetapi wajib
diselesaikan sebelum website dipublikasikan secara final.
