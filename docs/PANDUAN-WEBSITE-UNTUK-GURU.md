# Panduan Website SMK Al-Madani Garut untuk Guru

Dokumen ini dibuat untuk membantu guru memahami isi website sekolah dan cara memakainya. Bahasa sengaja dibuat sederhana, tanpa istilah teknis.

---

## 1. Apa itu website ini?

Website resmi **SMK Al-Madani Garut** adalah pusat informasi, publikasi kegiatan, dan layanan digital sekolah. Website bisa dibuka dari laptop maupun HP.

Ada dua bagian:

1. **Halaman publik** — bisa dibuka siapa saja tanpa login. Berisi profil sekolah, berita, galeri, program keahlian, ekstrakurikuler, dan kontak.
2. **Panel pengguna** — hanya bisa dibuka setelah login. Isinya berbeda sesuai peran: admin, guru, kepala sekolah, atau pengguna umum.

---

## 2. Alamat dan akun

| Keperluan | Alamat |
|---|---|
| Website (sementara, di laptop) | `http://127.0.0.1:8000` |
| Login | `http://127.0.0.1:8000/login` |
| Profil saya | `http://127.0.0.1:8000/profil` |

Setelah website di-hosting, alamatnya menjadi domain resmi sekolah, misalnya `https://smkalmadanigarut.sch.id`, dan bisa diakses dari mana saja.

**Akun contoh untuk guru:**

| Email | Password |
|---|---|
| `guru@smkalmadani.sch.id` | `guru123` |

> Password contoh wajib diganti sebelum website dipakai untuk publik.

---

## 3. Halaman yang dilihat pengunjung (tanpa login)

| Halaman | Isi |
|---|---|
| **Beranda** | Sambutan kepala sekolah, statistik sekolah, program keahlian, ekstrakurikuler, berita terbaru, galeri, testimoni alumni, dan profil guru & staf. Banner atas (hero) bergiliran menampilkan foto yang diunggah di menu **Galeri** dan galeri foto ekskul. |
| **Tentang** | Profil sekolah, visi & misi, sejarah singkat, fasilitas, dan struktur organisasi. |
| **Berita** | Daftar berita dan pengumuman. Bisa dicari, lalu dibuka untuk membaca isi lengkap. |
| **Galeri** | Foto-foto kegiatan sekolah. |
| **Ekstrakurikuler** | Daftar ekskul beserta kategori, penjelasan, dan foto. |
| **Program Keahlian** | Penjelasan MPLB, PPLG, dan Perhotelan: durasi, akreditasi, kuota, dan gambaran jurusan. |
| **Kontak** | Alamat, telepon, WhatsApp, email, peta lokasi, formulir pesan, serta tautan Facebook, Instagram, TikTok, dan YouTube. |
| **Virtual Tour** | Tautan tur virtual sekolah (jika tersedia). |

Semua halaman dirancang **responsif**, artinya tampilannya menyesuaikan layar HP, tablet, dan laptop.

---

## 4. Peran pengguna dan hak aksesnya

| Peran | Bisa melakukan |
|---|---|
| **Admin** | Mengelola seluruh isi website: berita, galeri, akun pengelola ekskul, program keahlian, testimoni alumni, halaman Tentang Kami, guru & staf, data siswa, jadwal pelajaran, akun pengguna, dan pesan kontak. |
| **Guru** | Input nilai, mencatat absensi, melihat jadwal mengajar, melihat data siswa, membuat pengumuman, dan mengubah profil sendiri. |
| **Kepala Sekolah** | Melihat laporan akademik, memantau aktivitas guru, kehadiran siswa, dan seluruh jadwal pelajaran, menyetujui berita, membuat pengumuman, dan mengubah profil sendiri. |
| **Pengelola Ekskul** | Login dengan akun yang dibuat admin, lalu mengubah seluruh isi halaman ekskul sendiri (identitas, pembina, jadwal, status pendaftaran, kegiatan rutin, prestasi, manfaat, foto/logo, dan galeri foto kegiatan) lewat panel ekskul; bisa juga mengubah profil sendiri. |
| **Pengguna umum** | Melihat website dan mengubah profil sendiri. Tidak masuk ke panel manajemen. |

Satu akun hanya bisa membuka menu sesuai perannya. Guru tidak bisa membuka menu admin, dan sebaliknya.

---

## 5. Fitur untuk guru

### 5.1 Login

1. Buka halaman **Login**.
2. Masukkan email dan password guru.
3. Setelah berhasil, otomatis masuk ke **Dashboard Guru**.

### 5.2 Dashboard Guru

Dashboard menampilkan ringkasan:

- jumlah siswa,
- jumlah nilai yang sudah diinput,
- persentase kehadiran dari absensi yang dicatat,
- jadwal hari ini.

> Catatan: jadwal hari ini dan daftar jadwal diambil dari **jadwal yang diisi admin**. Data nilai dan absensi juga tersimpan sungguhan di database.

> **Melihat website tanpa logout:** klik menu **Lihat Website** di bagian bawah sidebar. Website terbuka di tab baru, jadi Anda tetap login di panel. Saat sedang melihat website dalam keadaan login, navbar menampilkan tombol **Dashboard** untuk kembali ke panel.

### 5.3 Input Nilai

Menu **Input Nilai** digunakan untuk memasukkan:

- nama siswa,
- mata pelajaran,
- nilai tugas,
- nilai UTS,
- nilai UAS.

Setiap guru hanya melihat dan mengubah nilai yang **ia input sendiri**. Nilai guru lain tidak terlihat. Nilai bisa diedit atau dihapus bila ada kesalahan.

### 5.4 Absensi Siswa

Menu **Absensi Siswa** digunakan untuk mencatat kehadiran harian:

- pilih siswa,
- pilih tanggal,
- pilih status: **Hadir, Izin, Sakit, atau Alpha**.

Jika absensi siswa pada tanggal yang sama dicatat ulang, sistem akan memperbarui data sebelumnya, bukan membuat duplikat.

### 5.5 Jadwal Mengajar

Menu **Jadwal Mengajar** menampilkan jadwal mingguan: hari, jam, kelas, mata pelajaran, dan ruangan.

Jadwal diisi oleh **admin** melalui menu **Jadwal Pelajaran**. Setiap guru hanya melihat jadwal miliknya sendiri, sedangkan kepala sekolah bisa melihat seluruh jadwal guru.

> Jika ada perubahan jadwal, ajukan ke admin/operator website. Guru tidak mengubah jadwal sendiri agar tidak terjadi bentrok antar kelas atau ruangan.

### 5.6 Data Siswa

Menu **Data Siswa** menampilkan daftar siswa. Guru bisa mencari berdasarkan:

- nama,
- NIS,
- kelas.

Data ini berguna untuk memastikan nama dan kelas siswa sudah benar sebelum menginput nilai atau absensi.

### 5.7 Membuat Pengumuman

Menu **Buat Pengumuman** digunakan untuk mengirim informasi kepada kelas tertentu.

Isi form:

- judul pengumuman,
- kelas tujuan,
- isi pengumuman.

Setelah disimpan, pengumuman **langsung tampil di halaman Berita** website dengan kategori **PENGUMUMAN**. Karena langsung tampil ke publik, periksa ejaan dan isi sebelum mengirim.

### 5.8 Profil dan Foto

Semua peran, termasuk guru, bisa mengubah profil:

- nama,
- email,
- jabatan,
- foto profil,
- password.

Foto akan otomatis diperkecil dan dikompres agar website tetap cepat. Foto profil tampil di pojok dashboard.

---

## 6. Fitur untuk kepala sekolah

| Menu | Kegunaan |
|---|---|
| **Dashboard** | Ringkasan jumlah siswa, guru, rata-rata nilai, tingkat kehadiran, dan performa per jurusan. |
| **Laporan Akademik** | Rekap nilai seluruh siswa: rata-rata, nilai tertinggi, dan nilai terendah. |
| **Monitoring Guru** | Melihat aktivitas guru di sistem. |
| **Monitoring Siswa** | Melihat rekap kehadiran siswa: hadir, izin, sakit, dan alpha. |
| **Approval Berita** | Menyetujui atau menolak berita yang masih berstatus draft. |
| **Semua Berita** | Melihat seluruh berita yang sudah terbit. |
| **Buat Pengumuman** | Mengirim pengumuman resmi sekolah. |

Alur berita:

1. Admin membuat berita dan bisa menyimpannya sebagai **draft**.
2. Kepala sekolah membuka **Approval Berita**, lalu memilih **Setujui** atau **Tolak**.
3. Berita yang disetujui baru tampil di website.

Pengumuman yang dibuat guru langsung terbit, sedangkan berita dari admin bisa melewati proses persetujuan kepala sekolah.

---

## 7. Fitur admin (yang perlu diketahui guru)

Guru tidak memakai menu ini, tetapi penting tahu ke mana harus mengajukan perubahan:

| Menu admin | Untuk apa |
|---|---|
| **Kelola Berita** | Menambah, mengubah, menghapus berita dan pengumuman. |
| **Kelola Galeri** | Mengunggah dan mengatur foto kegiatan. Semua foto galeri otomatis ikut tampil bergiliran di banner atas (hero) beranda. |
| **Akun Ekstrakurikuler** | Membuat ekskul baru beserta akun pengelolanya, membuat akun untuk ekskul yang sudah ada, serta mengatur email, password, dan status akun. Nama, kategori, deskripsi, dan foto ekskul diubah oleh pengelola lewat panel ekskul. |
| **Program Keahlian** | Mengubah data jurusan, durasi, akreditasi, kuota, logo, dan foto. |
| **Testimoni Alumni** | Menambah testimoni dan foto alumni. |
| **Tentang Kami** | Mengubah teks profil, foto sekolah, **foto sambutan kepala sekolah di beranda**, visi & misi, sejarah, fasilitas, dan struktur organisasi. |
| **Guru & Staff** | Mengelola daftar guru dan tenaga kependidikan yang tampil di website. |
| **Data Siswa** | Menambah dan mengubah data siswa. |
| **Jadwal Pelajaran** | Mengatur jadwal mengajar setiap guru: hari, jam, kelas, mapel, dan ruangan. |
| **Kelola Pengguna** | Membuat akun admin, guru, kepala sekolah, dan pengguna; mengganti role dan mereset password. Akun ekskul dikelola di menu Akun Ekstrakurikuler. |
| **Pesan Kontak** | Membaca pesan yang dikirim pengunjung lewat formulir kontak. |
| **Kelola Statistik** | Mengubah angka statistik di beranda. |
| **Reset Data** | Menghapus data contoh. **Hanya admin**, dan harus sangat hati-hati. |

Jika guru ingin memperbarui berita, foto kegiatan, atau profil guru, ajukan ke admin/operator website. Untuk memperbarui seluruh konten ekskul (profil, info pendaftaran, kegiatan, prestasi, manfaat, dan galeri foto), ajukan ke pengelola ekskul masing-masing.

### 7.1 Akun pengelola ekskul

Setiap ekskul memiliki satu akun sendiri yang dibuat admin lewat menu **Akun Ekstrakurikuler**. Setelah akun dibuat, pengelola ekskul login di halaman **Login** dan otomatis masuk ke **Dashboard Ekskul** (`/panel-ekskul`).

Di panel ekskul tersedia menu:

| Menu | Untuk apa |
|---|---|
| **Dashboard** | Melihat ringkasan ekskul, jumlah foto galeri, status pendaftaran, dan checklist kelengkapan profil. |
| **Profil Ekskul** | Mengubah nama, kategori, deskripsi, pembina, jadwal, status pendaftaran, link pendaftaran, kegiatan rutin, prestasi, manfaat, serta foto/logo ekskul. Foto/logo tampil di banner halaman ekskul. Logo berlatar gelap (mis. JPG berlatar hitam) otomatis tampil pada kartu gelap; gunakan PNG transparan atau latar polos agar logo tampil paling rapi. |
| **Galeri Foto** | Mengunggah foto kegiatan (bisa beberapa sekaligus), mengubah keterangan tiap foto, dan menghapus foto. Foto pertama otomatis menjadi latar banner, dan thumbnail foto tampil di banner halaman ekskul. Semua foto galeri ekskul juga ikut bergiliran di banner atas (hero) beranda. |
| **Profil Saya** | Mengubah nama akun, email, foto profil, dan password. |
| **Lihat Website** | Membuka halaman publik di tab baru tanpa logout. |

**Ketentuan teks daftar di Profil Ekskul:** isian Kegiatan Rutin, Prestasi, dan Manfaat ditulis satu poin per baris. Jika dikosongkan, halaman publik memakai daftar bawaan (contoh: "Latihan rutin mingguan").

**Ketentuan Galeri Foto:** format JPG, PNG, atau WEBP, maksimal 5 MB per foto (otomatis dikompres), maksimal 10 foto sekali unggah, dan total 40 foto per ekskul. Foto yang diunggah tampil di bagian **Galeri Kegiatan** halaman publik `/ekskul/{nama}` dengan lightbox. Foto galeri pertama otomatis menjadi latar banner, dan hingga 4 thumbnail foto tampil di banner agar halaman ekskul langsung terlihat hidup. Semua foto galeri ekskul juga otomatis ikut bergiliran di banner atas (hero) beranda bersama foto dari menu Galeri admin.

**Tombol tampilkan password:** di semua kolom password (login, profil, dan panel admin) tersedia ikon mata untuk menampilkan atau menyembunyikan password yang sedang diketik.

**Link pendaftaran:** tombol "Daftar Sekarang" di halaman publik mengarah ke link pendaftaran (misalnya `https://wa.me/6282114810277` atau Instagram ekskul). Jika dikosongkan, tombol mengarah ke halaman **Kontak**. Jika status pendaftaran dipilih **Tutup Pendaftaran**, tombol berubah menjadi "Hubungi Kami" dan pendaftar diarahkan menghubungi sekolah.

Semua perubahan di **Profil Ekskul** dan **Galeri Foto** langsung tampil di halaman publik `/ekskul`. Jika lupa password, admin dapat mereset password akun ekskul lewat menu **Akun Ekstrakurikuler**.

---

## 8. Keamanan dan aturan penggunaan

- **Jangan membagikan password** kepada siapa pun. Satu akun untuk satu guru.
- **Logout** setelah selesai, terutama jika memakai komputer bersama.
- **Data nilai dan absensi bersifat rahasia.** Jangan membahas data siswa di luar keperluan sekolah.
- **Periksa kembali** nama siswa, kelas, dan nilai sebelum menyimpan.
- **Pengumuman guru langsung tampil di publik.** Pastikan isinya sopan, benar, dan tidak mengandung data pribadi siswa.
- **Unggah foto** yang sudah mendapat izin, terutama foto siswa.
- Jika lupa password atau akun terkunci, hubungi admin untuk direset.

---

## 9. Yang sudah siap dan yang masih contoh

### Sudah berfungsi sungguhan

- Halaman publik: beranda, tentang, berita, galeri, ekskul, program keahlian, kontak.
- Login dan hak akses per peran.
- Input nilai dan absensi (tersimpan di database, per guru).
- Pengumuman guru yang tampil di halaman berita.
- Profil dan foto untuk semua peran.
- Dashboard dan laporan kepala sekolah.
- Admin mengelola berita, galeri, **akun pengelola ekskul**, jurusan, testimoni, halaman tentang, guru & staf, siswa, pengguna, pesan kontak, dan **jadwal pelajaran**.
- Pengelola ekskul mengubah sendiri profil, info pendaftaran (pembina, jadwal, status, link), kegiatan rutin, prestasi, manfaat, foto/logo, dan **galeri foto kegiatan** ekskulnya lewat panel ekskul.
- Jadwal mengajar tersimpan di database: guru melihat jadwalnya sendiri, kepala sekolah melihat semua.
- Tampilan HP, keamanan dasar, dan optimasi mesin pencari.

### Masih contoh / belum tersedia

- **Progress pembelajaran** di dashboard guru masih tampilan contoh.
- **Pendaftaran ekskul online** belum berupa formulir tersimpan; tombol daftar mengarah ke link WhatsApp/kontak yang diisi pengelola.
- **Panel siswa/orang tua** belum ada; nilai belum bisa dilihat siswa sendiri.
- **Absensi mandiri siswa** belum ada; absensi dicatat oleh guru.
- **Integrasi e-Rapor, SPMB/PPDB, dan perpustakaan digital** belum terhubung.
- **Kartu Layanan Digital di beranda** masih berupa informasi; tautan resmi layanan menunggu URL dari sekolah.
- **Notifikasi otomatis lewat email/WhatsApp** belum ada; pesan kontak masuk ke menu admin.

Bagian ini sebaiknya disampaikan apa adanya agar guru tidak mengira fitur yang belum ada sudah berjalan.

---

## 10. Alur demo 10 menit saat sosialisasi

1. **Buka beranda** — tunjukkan sambutan, statistik, program keahlian, berita, galeri, dan testimoni.
2. **Buka salah satu berita** — tunjukkan tampilan detail dan pencarian.
3. **Buka halaman Tentang** — tunjukkan visi & misi, sejarah, fasilitas, dan struktur.
4. **Buka halaman Kontak** — tunjukkan peta, WhatsApp, dan formulir pesan.
5. **Login sebagai guru** — tunjukkan dashboard.
6. **Input satu nilai contoh** — simpan, lalu tunjukkan datanya muncul.
7. **Catat satu absensi contoh** — simpan.
8. **Buat satu pengumuman** — simpan, lalu buka halaman Berita untuk menunjukkan hasilnya.
9. **Ganti foto profil** — tunjukkan foto langsung berubah.
10. **Login sebagai kepala sekolah** — tunjukkan laporan, monitoring, jadwal semua guru, dan approval berita.
11. **Login sebagai admin** — tunjukkan menu kelola konten dan **Jadwal Pelajaran** (tambah satu jadwal contoh).
12. **Buka website di HP** — tunjukkan tampilan mobile dan menu hamburger.

---

## 11. Pertanyaan yang sering muncul

**Apakah website bisa dibuka dari HP?**
Bisa. Setelah di-hosting, guru, siswa, dan orang tua dapat membukanya dari HP masing-masing.

**Apakah nilai bisa dilihat siswa?**
Belum. Saat ini nilai hanya bisa dilihat guru yang menginput dan kepala sekolah. Panel siswa belum tersedia.

**Apakah jadwal pelajaran otomatis?**
Jadwal tidak dibuat otomatis, tetapi **sudah bisa diatur admin** melalui menu Jadwal Pelajaran. Guru melihat jadwalnya sendiri dan kepala sekolah melihat semua jadwal.

**Apakah pengumuman guru harus disetujui kepala sekolah?**
Tidak. Pengumuman guru langsung terbit di halaman Berita. Berita yang dibuat admin yang bisa berstatus draft dan menunggu persetujuan kepala sekolah.

**Apakah absensi bisa diisi siswa sendiri?**
Belum. Absensi dicatat oleh guru melalui menu Absensi Siswa.

**Apakah website terhubung dengan e-Rapor?**
Belum. Website ini berdiri sendiri dan belum terintegrasi dengan e-Rapor, SPMB, atau perpustakaan digital.

**Bagaimana kalau lupa password?**
Hubungi admin/operator website untuk reset password. Setelah itu segera ganti password sendiri lewat menu Profil.

**Apakah data aman?**
Password disimpan dalam bentuk terenkripsi, akses dibatasi sesuai peran, dan unggahan gambar divalidasi. Tetap jangan membagikan akun dan selalu logout setelah selesai.

---

## 12. Hal yang perlu disampaikan kepada guru

1. Website ini adalah **wajah resmi sekolah** di internet.
2. Guru punya akun sendiri untuk nilai, absensi, pengumuman, dan profil.
3. Data yang diinput **langsung tersimpan** dan bisa dilihat kepala sekolah.
4. Pengumuman guru **langsung tampil ke publik**, jadi harus diperiksa dulu.
5. Jadwal mengajar sudah bisa diatur admin; progress pembelajaran masih tampilan contoh.
6. Perubahan konten besar (berita, galeri, profil guru) diajukan ke admin. Konten ekskul (profil, info pendaftaran, kegiatan, prestasi, manfaat, dan galeri foto) diperbarui oleh pengelola ekskul masing-masing lewat panel ekskul.
7. Jaga kerahasiaan akun dan data siswa.

---

*Dokumen ini dapat diperbarui jika ada fitur baru. Untuk kebutuhan teknis, hubungi admin/operator website sekolah.*
