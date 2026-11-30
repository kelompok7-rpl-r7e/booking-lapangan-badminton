# LAPORAN INDUK ANALISIS DAN PERENCANAAN PROYEK REKAYASA PERANGKAT LUNAK
**Aplikasi Booking Lapangan Olahraga Badminton Berbasis Web**
**Dokumen: `documentation/LAPORAN_ANALISIS_DAN_PERENCANAAN_PROYEK.md`**

---

## Ringkasan Eksekutif (Executive Summary)
Laporan induk ini mengonsolidasikan seluruh hasil analisis kebutuhan, audit dokumen, perancangan arsitektur perangkat lunak, dan perancangan basis data untuk proyek sistem informasi pemesanan lapangan olahraga badminton berbasis web. Seluruh kajian mendasarkan pada dokumen referensi resmi di folder `references/srs`, `references/figma`, dan `references/draw io`.

Seluruh proses perancangan berpedoman ketat pada prinsip rekayasa perangkat lunak:
- **Kepatuhan SRS**: Seluruh 17 Kebutuhan Fungsional (FR) dan 19 Kebutuhan Non-Fungsional/Aturan Bisnis (NFR) terakomodasi penuh.
- **Kepatuhan Desain Figma**: Menjaga estetika 12 layar antarmuka visual high-fidelity tanpa merombak elemen desain.
- **Kepatuhan UML**: Mengikuti struktur Class Diagram, alur Activity & Sequence Diagram, transisi State Machine, dan topologi Deployment Diagram.
- **Batasan Fase Pra-Konstruksi**: Tidak ada baris kode program atau eksekusi migrasi yang dijalankan sebelum seluruh perancangan disetujui pengguna.

---

## Struktur Berkas Dokumentasi Lengkap (`c:\ApkLapangan\documentation\`)

| No | Berkas Dokumentasi | Fokus dan Ruang Lingkup Bahasan |
| :---: | :--- | :--- |
| 1 | **[01_ANALISIS_KEBUTUHAN_SRS.md](file:///c:/ApkLapangan/documentation/01_ANALISIS_KEBUTUHAN_SRS.md)** | Analisis komprehensif SRS: FR-1 s/d FR-17, NFR-01 s/d NFR-15, NFR-16 s/d NFR-19, antarmuka, batasan, asumsi, glosarium, dan TBD list. |
| 2 | **[02_ANALISIS_DIAGRAM_UML.md](file:///c:/ApkLapangan/documentation/02_ANALISIS_DIAGRAM_UML.md)** | Analisis 6 berkas UML: Use Case (14 UC), Activity & Sequence (Booking & Bayar Manual), State Machine (5 status), Class, Object, dan Deployment Diagram. |
| 3 | **[03_MATRIKS_FITUR_DAN_ROLE.md](file:///c:/ApkLapangan/documentation/03_MATRIKS_FITUR_DAN_ROLE.md)** | Dekomposisi fitur RBAC 3 aktor: 13 Fitur Pelanggan, 8 Fitur Pengelola, 10 Fitur Admin, dan tabel matriks kewenangan CRUD. |
| 4 | **[04_KOMPARASI_FIGMA_VS_SRS_DAN_GAP_ANALYSIS.md](file:///c:/ApkLapangan/documentation/04_KOMPARASI_FIGMA_VS_SRS_DAN_GAP_ANALYSIS.md)** | Matriks penelusuran (Traceability) 12 halaman Figma dan analisis 11 selisih/gap antar dokumen beserta rekomendasi solusinya. |
| 5 | **[05_ROADMAP_IMPLEMENTASI_RPL_1_SAMPAI_15.md](file:///c:/ApkLapangan/documentation/05_ROADMAP_IMPLEMENTASI_RPL_1_SAMPAI_15.md)** | Panduan implementasi siklus hidup perangkat lunak terstruktur nomor 1 sampai 15 (SDLC akademik kurikulum RPL). |
| 6 | **[06_AUDIT_ANALISIS.md](file:///c:/ApkLapangan/documentation/06_AUDIT_ANALISIS.md)** | Laporan audit formal terhadap 5 dokumen analisis, verifikasi sumber dokumen asli, rekapitulasi perbaikan, dan pernyataan kelayakan. |
| 7 | **[07_ARSITEKTUR_SOFTWARE.md](file:///c:/ApkLapangan/documentation/07_ARSITEKTUR_SOFTWARE.md)** | Perancangan arsitektur Laravel MVC berlapis, alur komunikasi frontend-backend-database, RBAC middleware 3 role, struktur folder, dan diagram arsitektur. |
| 8 | **[08_RANCANGAN_DATABASE.md](file:///c:/ApkLapangan/documentation/08_RANCANGAN_DATABASE.md)** | Perancangan spesifikasi tabel basis data relasional, mekanisme anti-double booking, daur hidup status pemesanan, dan penanganan bukti transfer. |
| 9 | **[09_ERD.md](file:///c:/ApkLapangan/documentation/09_ERD.md)** | Diagram Entity Relationship (ERD) lengkap format Mermaid, derajat kardinalitas, kamus data (Data Dictionary), dan indeks performa. |
| 10 | **[10_STRUKTUR_MODUL.md](file:///c:/ApkLapangan/documentation/10_STRUKTUR_MODUL.md)** | Dekomposisi 6 modul fungsional aplikasi, interaksi dependensi antar modul, alur form submit, AJAX Fetch API, dan REST API webhook. |
| 11 | **[11_RANCANGAN_MIGRATION.md](file:///c:/ApkLapangan/documentation/11_RANCANGAN_MIGRATION.md)** | Cetak biru spesifikasi migrasi Laravel Blueprint untuk 5 tabel utama (`users`, `lapangans`, `bookings`, `pembayarans`, `notifikasis`) dan strategi seeder. |
| 12 | **[12_DOKUMENTASI_INSTALASI_DAN_KONFIGURASI.md](file:///c:/ApkLapangan/documentation/12_DOKUMENTASI_INSTALASI_DAN_KONFIGURASI.md)** | Dokumentasi instalasi Laravel 12 di folder `application\`, konfigurasi `.env`, verifikasi konektivitas MySQL `booking_lapangan`, perancangan landing page, dan status server live. |

---

## Pernyataan Status Tahapan
Tahap 1 hingga Tahap 6 dari Roadmap RPL (Analisis, Audit, Perancangan Arsitektur, dan Perancangan Basis Data) telah tuntas diselesaikan secara konseptual dan didokumentasikan secara menyeluruh. Proyek saat ini **berada dalam status *Design Freeze* dan siap memasuki tahap konstruksi software (coding)** segera setelah persetujuan pengguna diberikan.
