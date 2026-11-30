# LAPORAN AUDIT ANALISIS SISTEM REKAYASA PERANGKAT LUNAK (RPL)
**Proyek: Aplikasi Booking Lapangan Olahraga Badminton Berbasis Web**
**Dokumen Audit: `documentation/06_AUDIT_ANALISIS.md`**
**Tanggal Audit: 24 November 2026**

---

## 1. Pendahuluan dan Tujuan Audit
Audit ini dilakukan untuk memverifikasi secara ketat, akurat, dan menyeluruh hasil analisis rekayasa perangkat lunak yang telah disusun dalam 5 dokumen analisis utama (`01_ANALISIS_KEBUTUHAN_SRS.md` s/d `05_ROADMAP_IMPLEMENTASI_RPL_1_SAMPAI_15.md` serta `LAPORAN_ANALISIS_DAN_PERENCANAAN_PROYEK.md`). 

Audit dilakukan dengan menguji silang (*cross-referencing*) setiap pernyataan terhadap sumber dokumen fisik asli yang berada di:
1. `references/srs/SOFTWARE REQUIREMENTS SPECIFICATION_KEL 7_fix.pdf`
2. `references/figma/figma_rpl.pdf`
3. `references/draw io/` (seluruh diagram UML: Use Case, Activity & Sequence, State Machine, Class, Object, dan Deployment).

Audit ini memastikan bahwa:
- Tidak ada kebutuhan SRS yang tertinggal atau dihilangkan.
- Tidak ada elemen diagram UML yang belum dianalisis.
- Seluruh 12 halaman PDF Figma telah diperiksa secara detail.
- Hak akses dan fitur setiap aktor (Pelanggan, Pengelola, Admin) konsisten.
- Seluruh celah informasi, perbedaan, dan inkonsistensi antar dokumen terpetakan secara transparan.
- Roadmap tahapan 1 sampai 15 lengkap dan runtut.
- Tidak ada penulisan kode program (*source code*) sebelum tahapan analisis dan perancangan disetujui.

---

## 2. Hasil Verifikasi Dokumen Sumber Asli

### 2.1 Verifikasi Dokumen SRS (`references/srs/`)
| Bab / Bagian SRS | Status Keberadaan & Isi | Hasil Audit |
| :--- | :--- | :---: |
| **Identitas & Penulis** | Kelompok 7 (Rafi Baihaqi, Rangga Yanuar, Nurmansyah), UNINDRA 2026. | **Tercatat Sesuai Asli** |
| **Daftar Isi (Hal ii-iii)** | Memetakan Bab 1 s/d Bab 6 serta Lampiran A, B, C secara berurutan. | **Tercatat Sesuai Asli** |
| **Bab 1 (Pendahuluan)** | Tujuan (1.1), Konvensi Dokumen (1.2), Audiens (1.3), Ruang Lingkup (1.4), Referensi IEEE (1.5). | **Tercatat Sesuai Asli** |
| **Bab 2 (Deskripsi Umum)**| Perspektif (2.1), Fungsi Produk (2.2), Karakteristik Pengguna (2.3), Lingkungan Operasi (2.4), Batasan Desain MVC (2.5), Dokumentasi Pengguna (2.6), Asumsi & Ketergantungan (2.7). | **Tercatat Sesuai Asli** |
| **Bab 3 (Antarmuka Eksternal)** | Antarmuka Pengguna (3.1), Perangkat Keras (3.2), Perangkat Lunak (3.3 & 3.4). | **Tercatat Sesuai Asli** |
| **Bab 4 (Kebutuhan Fungsional)** | 17 butir kebutuhan fungsional (FR-1 s/d FR-17). | **100% Lengkap (17/17)** |
| **Bab 5 (Kebutuhan Non-Fungsional)** | 15 butir NFR (NFR-01 s/d NFR-15) + 4 Business Rules (NFR-16 s/d NFR-19). | **100% Lengkap (19/19)** |
| **Bab 6 (Kebutuhan Lain)** | Format bukti bayar (JPG, PNG, PDF), batas file 5MB, responsif multi-device. | **Tercatat Sesuai Asli** |
| **Appendix A (Glosarium)** | Istilah FR, NFR, Booking, Double Booking. | **Tercatat Sesuai Asli** |
| **Appendix B (Analysis Models)** | Rujukan Use Case, Activity, dan Class Diagram. | **Tercatat Sesuai Asli** |
| **Appendix C (To Be Determined)** | Integrasi WhatsApp/Email eksternal, Google Maps, Sistem Rating/Review. | **Tercatat Sesuai Asli** |

### 2.2 Verifikasi Dokumen Diagram Draw.io (`references/draw io/`)
| Berkas Diagram | Komponen Elemen Diagram | Hasil Audit |
| :--- | :--- | :---: |
| **UseCase_BookingLapangan_P3_Kelompok7.drawio.pdf** | 4 Aktor (Pelanggan, Pengelola, Admin, Payment Gateway), 14 Use Case, relasi `«include»` dan `«extend»`. | **Dianalisis Lengkap** |
| **ActivityDiagram_BookingLapangan_P4_Kelompok7-Halaman-2.drawio.drawio.pdf** | - Diagram Activity Booking (2 swimlane, loop slot kosong, timer 15m).<br>- Diagram Sequence Booking (5 lifeline, 17 interaksi pesan).<br>- Diagram Activity Bayar Manual (3 swimlane, validasi $\le 5$MB, verifikasi pengelola).<br>- Diagram Sequence Bayar Manual (5 lifeline, 18 interaksi pesan). | **Dianalisis Lengkap (4 Diagram)** |
| **StateMachine_BookingLapangan_P5_Kelompok7drawio (1).pdf** | 5 Status (`Pending`, `Expired`, `Confirmed`, `Cancelled`, `Completed`), Guard timer 15m, Guard batas 2 jam pembatalan/reschedule. | **Dianalisis Lengkap** |
| **ClassDiagram_BookingLapangan_P6_Kelompok7.drawio (1).pdf** | Hierarki pewarisan `User` ke `Pelanggan`, `Pengelola`, `Admin`. Kelas domain `Lapangan`, `Booking`, `Pembayaran` beserta atribut & metode visibilitas (+/-). | **Dianalisis Lengkap** |
| **ObjectDiagram_BookingLapangan_P6_Kelompok7.drawio (1).pdf** | 6 Objek instance konkret runtime (`p1`, `pg1`, `l1`, `b1`, `b2`, `pb1`) beserta relasi tautan link. | **Dianalisis Lengkap** |
| **DeploymentDiagram_BookingLapangan_P7_Kelompok7.drawio.pdf** | 3 Node fisik (`Perangkat Pengguna`, `Application Server`, `Database Server`), 3 External Systems, artefak software, dan protokol (HTTPS, SQL, REST API, SMTP). | **Dianalisis Lengkap** |

### 2.3 Verifikasi Dokumen Figma (`references/figma/figma_rpl.pdf`)
| Halaman | Judul / Layar Tampilan | Aktor | Elemen Utama yang Diverifikasi | Status Audit |
| :---: | :--- | :--- | :--- | :---: |
| **1** | Masuk (Login) | Semua | Input Email, Password, Tombol Masuk, link Daftar. | **Terverifikasi** |
| **2** | Daftar (Registrasi) | Pelanggan | Input Nama Lengkap, Email, Password, Tombol Buat Akun, link Masuk. | **Terverifikasi** |
| **3** | Pilih Jadwal Main | Pelanggan | Date picker horizontal, kartu lapangan (tipe lantai/indoor), grid slot jam (putih, abu, ungu), ringkasan harga, tombol Booking Sekarang. | **Terverifikasi** |
| **4** | Pembayaran | Pelanggan | Opsi VA, E-Wallet, Transfer Manual, form upload bukti (JPG/PNG/PDF $\le 5$MB), countdown timer 14:59, detail pesanan, tombol Bayar. | **Terverifikasi** |
| **5** | Riwayat Booking | Pelanggan | Tab filter (Semua, Aktif, Selesai), tabel pemesanan, badge status (Pending, Confirmed, Completed, Cancelled). | **Terverifikasi** |
| **6** | Notifikasi | Pelanggan | Tombol Tandai dibaca, daftar kartu notifikasi status pemesanan. | **Terverifikasi** |
| **7** | Kelola Lapangan | Pengelola | Sidebar navigasi pengelola, tombol Tambah Lapangan, tabel lapangan, jadwal operasional, tarif per jam, tombol Edit & Hapus. | **Terverifikasi** |
| **8** | Verifikasi Pembayaran | Pengelola | Kartu verifikasi bukti transfer (thumbnail gambar/PDF), detail pesanan, tombol Setujui & Tolak. | **Terverifikasi** |
| **9** | Laporan Booking | Pengelola | Tab Harian & Bulanan, metrik total booking, total pendapatan, persentase slot terisi, grafik batang booking harian (Sen-Min). | **Terverifikasi** |
| **10**| Kelola Pengguna | Admin | Sidebar navigasi admin, search bar, tombol Tambah Pengguna, tabel pengguna, badge peran, tombol Edit & Nonaktifkan. | **Terverifikasi** |
| **11**| Semua Lapangan | Admin | Search bar, tabel seluruh lapangan dari semua pengelola, kolom Pengelola, tombol Edit & Hapus. | **Terverifikasi** |
| **12**| Semua Transaksi | Admin | Tab filter (Semua, Pending, Expired), tabel seluruh transaksi sistem (#0001 dst), kolom Pelanggan, Jadwal, Total, Status lengkap. | **Terverifikasi** |

---

## 3. Daftar Kekurangan yang Ditemukan Sebelum Audit (Deficiencies Found)

Melalui audit silang yang mendalam, ditemukan beberapa kekurangan dan celah dalam draf awal analisis dokumen:
1. **Kekurangan pada Bab 2 Dokumen SRS**:
   - Draf awal belum secara eksplisit mencantumkan butir **2.6 User Documentation** (User manual, panduan booking & pembayaran, FAQ pengguna) dan **2.7 Assumptions & Dependencies** (ketersediaan internet, server 24/7, peramban HTML5, stabilitas gateway).
2. **Kekurangan Pemodelan Data Notifikasi pada Class Diagram**:
   - Class Diagram asli hanya menempatkan notifikasi sebagai metode `kirimNotifikasi()` pada kelas `Booking`, padahal pada Figma Halaman 6 terdapat antarmuka pusat notifikasi interaktif yang menyimpan histori pesan dan status dibaca/belum dibaca (*read/unread*). Kebutuhan entitas tabel `notifikasis` belum diulas secara eksplisit pada draf awal.
3. **Kekurangan Atribut Data Visual Lapangan**:
   - Pada Class Diagram `Lapangan`, hanya tercatat atribut nama, harga, jadwal, dan id pengelola. Sementara di Figma Halaman 3 dan 7 ditampilkan subtitle spesifikasi lantai (*Karpet vinyl · Indoor*) serta thumbnail visual gambar lapangan.
4. **Celah Logika Multi-Slot Booking**:
   - Pada draf awal belum ditegaskan bagaimana perlakuan database terhadap pemilihan multi-slot jam berturutan (misal: 18.00 dan 19.00 menghasilkan 18.00–20.00 di Figma). Apakah disimpan sebagai 1 record berentang waktu atau multiple records.
5. **Celah Alur Alternatif Penolakan pada Sequence Diagram**:
   - Sequence Diagram asli hanya memodelkan *happy path* (verifikasi disetujui), padahal Activity Diagram dan Figma Halaman 8 memiliki jalur penolakan (*Tolak* $\rightarrow$ status `Cancelled`).

---

## 4. Daftar Perbaikan yang Telah Dilakukan (Corrections Applied)

Untuk menyempurnakan dokumen analisis, telah dilakukan perbaikan langsung pada berkas dokumentasi terkait:
1. **Pembaruan pada [01_ANALISIS_KEBUTUHAN_SRS.md](file:///c:/ApkLapangan/documentation/01_ANALISIS_KEBUTUHAN_SRS.md)**:
   - Menambahkan rincian Bab 2.6 (User Documentation: User Manual, Panduan Booking, FAQ).
   - Menambahkan rincian Bab 2.7 (Asumsi & Ketergantungan Sistem).
   - Menambahkan spesifikasi perangkat keras (Bab 3.2), protokol komunikasi (Bab 3.4), serta rincian Glosarium (Appendix A) dan TBD List (Appendix C).
2. **Pembaruan pada [02_ANALISIS_DIAGRAM_UML.md](file:///c:/ApkLapangan/documentation/02_ANALISIS_DIAGRAM_UML.md)**:
   - Menambahkan catatan audit teknis pada kelas `Lapangan` mengenai kebutuhan atribut pendukung visual (`tipe_lantai`, `is_indoor`, `foto_lapangan`).
   - Menambahkan catatan pemodelan entitas penunjang `Notifikasi` untuk mendukung fungsionalitas Figma Halaman 6.
   - Menambahkan klarifikasi representasi data multi-slot waktu pada kelas `Booking` (`jamMulai` dan `jamSelesai`).
   - Mengklarifikasi representasi password pada Object Diagram (sampel teks dalam tanda kurung) terhadap kewajiban hashing bcrypt/argon2 (NFR-07).
3. **Pembaruan pada [04_KOMPARASI_FIGMA_VS_SRS_DAN_GAP_ANALYSIS.md](file:///c:/ApkLapangan/documentation/04_KOMPARASI_FIGMA_VS_SRS_DAN_GAP_ANALYSIS.md)**:
   - Memperluas identifikasi selisih dari 7 poin menjadi 11 poin ketidaksesuaian/gap yang mencakup atribut lapangan, model entitas notifikasi, aturan multi-slot bersambung, dan representasi password sampel.
   - Memberikan rekomendasi teknis implementatif tanpa melanggar prinsip tidak merombak desain visual Figma dan tidak mengurangi kebutuhan SRS.
4. **Pembaruan pada [LAPORAN_ANALISIS_DAN_PERENCANAAN_PROYEK.md](file:///c:/ApkLapangan/documentation/LAPORAN_ANALISIS_DAN_PERENCANAAN_PROYEK.md)**:
   - Memperbarui daftar indeks berkas dokumentasi dan memuat referensi resmi laporan audit `06_AUDIT_ANALISIS.md`.

---

## 5. Analisis Informasi yang Belum Jelas atau Belum Didukung Dokumen Asli

Berdasarkan audit silang, terdapat beberapa informasi teknis tingkat rendah yang tidak dijelaskan secara rinci di dalam dokumen referensi asli, yang perlu ditetapkan standarnya pada tahap perancangan database dan arsitektur:
1. **Kebijakan Pengembalian Dana (*Refund Policy*) untuk Pembatalan**:
   - SRS NFR-16 menyatakan pelanggan dapat membatalkan pemesanan minimal 2 jam sebelum jadwal. Namun, SRS tidak menjelaskan mekanisme pengembalian uang (*refund*): apakah dana dikembalikan otomatis via payment gateway, transfer manual oleh pengelola, atau sistem saldo deposit (*store credit*).
   - *Rekomendasi Tahap Perancangan*: Pada tahap perancangan logika bisnis, status pembatalan mengubah status tiket menjadi `Cancelled` dan melepaskan slot jadwal. Kebijakan refund dana dapat dicatat statusnya pada tabel `pembayarans` sebagai `Refunded` secara manual oleh pengelola venue.
2. **Penanganan Pemilihan Slot Jam Tidak Bersambung (*Non-consecutive Slots*)**:
   - Dokumen Figma hanya menampilkan skenario pemilihan slot bersebelahan (18.00 dan 19.00 menjadi rentang 18.00–20.00). Tidak ada dokumen yang mendefinisikan apa yang terjadi jika pengguna memilih slot jam terpisah (misalnya jam 08.00 dan jam 20.00 pada hari yang sama).
   - *Rekomendasi Tahap Perancangan*: Sistem harus menerapkan aturan validasi bahwa dalam satu transaksi pemesanan, slot yang dipilih harus berada dalam satu blok waktu bersambung. Jika pengguna ingin memesan slot terpisah, pengguna dapat membuat transaksi booking baru.
3. **Mekanisme Otomasi Notifikasi Eksternal**:
   - Di SRS Bab 3.4 disebutkan notifikasi WhatsApp (opsional) dan Email. Di SRS Appendix C terdaftar sebagai item TBD. Sementara di Deployment Diagram dicantumkan node eksternal WhatsApp dan Email.
   - *Rekomendasi Tahap Perancangan*: Arsitektur aplikasi harus mengadopsi pola *Event-Driven / Observer Pattern*. Notifikasi utama disimpan di basis data (*In-App Notification*), sementara pengiriman Email (SMTP) dan WhatsApp dijalankan melalui event listener asinkron jika kredensial gateway eksternal diaktifkan.

---

## 6. Status Kelengkapan Setiap Dokumen Analisis

| No | Dokumen Dokumentasi | Lokasi Berkas | Status Kelengkapan | Keterangan Verifikasi |
| :---: | :--- | :--- | :---: | :--- |
| 1 | **Analisis Kebutuhan SRS** | `documentation/01_ANALISIS_KEBUTUHAN_SRS.md` | **100% Lengkap** | Mencakup seluruh 17 FR, 19 NFR & Aturan Bisnis, antarmuka, asumsi, glosarium, dan TBD. |
| 2 | **Analisis Diagram UML** | `documentation/02_ANALISIS_DIAGRAM_UML.md` | **100% Lengkap** | Mencakup Use Case, Activity (2), Sequence (2), State Machine, Class, Object, dan Deployment Diagram. |
| 3 | **Matriks Fitur & Role** | `documentation/03_MATRIKS_FITUR_DAN_ROLE.md` | **100% Lengkap** | Mencakup 13 Fitur Pelanggan, 8 Fitur Pengelola, 10 Fitur Admin, dan tabel matriks CRUD RBAC. |
| 4 | **Komparasi Figma & Gap** | `documentation/04_KOMPARASI_FIGMA_VS_SRS_DAN_GAP_ANALYSIS.md`| **100% Lengkap** | Mencakup Traceability Matrix 12 halaman Figma dan analisis 11 selisih informasi & solusinya. |
| 5 | **Roadmap RPL 1-15** | `documentation/05_ROADMAP_IMPLEMENTASI_RPL_1_SAMPAI_15.md` | **100% Lengkap** | Mencakup tahapan SDLC akademik lengkap nomor 1 sampai nomor 15 tanpa terlewat. |
| 6 | **Laporan Induk Proyek** | `documentation/LAPORAN_ANALISIS_DAN_PERENCANAAN_PROYEK.md` | **100% Lengkap** | Ringkasan eksekutif konsolidasian yang menghubungkan seluruh artefak dokumentasi. |
| 7 | **Laporan Audit Resmi** | `documentation/06_AUDIT_ANALISIS.md` | **100% Lengkap** | Berkas audit resmi pembuktian silang terhadap berkas sumber asli. |

---

## 7. Kesimpulan Kesiapan Proyek

Berdasarkan audit silang yang komprehensif, independen, dan terstruktur terhadap seluruh dokumen acuan (`references/srs`, `references/figma`, `references/draw io`):
1. Seluruh kebutuhan fungsional (FR-1 s/d FR-17) dan non-fungsional (NFR-01 s/d NFR-19) telah tercatat dan terpetakan dengan sempurna.
2. Seluruh 6 diagram UML dan 12 layar desain Figma telah dipelajari, diuji kesesuaian logikanya, dan dicocokkan interaksinya.
3. Seluruh selisih dan perbedaan informasi antar dokumen telah teridentifikasi dan diberikan resolusi teknis implementatif yang tidak melanggar aturan proyek.
4. Rencana implementasi telah mengunci tahapan rekayasa perangkat lunak 1 sampai 15 secara runtut.
5. Prinsip larangan penulisan kode sumber (*no-coding constraint*) telah dipatuhi sepenuhnya.

### **Pernyataan Kelayakan (Readiness Verdict):**
> **PROYEK INI DINYATAKAN SIAP DAN LAYAK UNTUK MASUK KE TAHAPAN PERANCANGAN ARSITEKTUR DAN BASIS DATA (Tahap 5 & 6 Roadmap RPL).**
