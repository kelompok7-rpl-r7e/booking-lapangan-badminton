# ANALISIS SELURUH DIAGRAM SISTEM (UML & PERANCANGAN)
**Aplikasi Booking Lapangan Olahraga Badminton Berbasis Web**

---

## 1. Analisis Use Case Diagram
- **Sumber Berkas**: `references/draw io/UseCase_BookingLapangan_P3_Kelompok7.drawio.pdf`
- **Batasan Sistem (System Boundary)**: Aplikasi Booking Lapangan Badminton
- **Daftar Aktor**:
  1. **Pelanggan** (Aktor Utama - Penyewa): Berinteraksi langsung untuk mencari, mereservasi, dan membayar sewa lapangan.
  2. **Pengelola** (Aktor Utama - Mitra Lapangan): Berinteraksi untuk mengelola ketersediaan lapangan, harga, verifikasi bukti bayar manual, dan melihat laporan.
  3. **Admin** (Aktor Utama - Pengawas Sistem): Memiliki hak kontrol tingkat tinggi atas pengguna, lapangan, dan transaksi.
  4. **Payment Gateway** (Aktor Sistem Sekunder): Menyediakan saluran pembayaran otomatis (Virtual Account, E-Wallet) dan mengirimkan respon callback.

### Pemetaan Use Case dan Relasi
| Aktor | Use Case | Relasi Sterotipe | Keterangan |
| :--- | :--- | :--- | :--- |
| **Pelanggan, Pengelola, Admin** | **Login** | Asosiasi Langsung | Pintu masuk otentikasi sistem berbasis peran. |
| **Pelanggan** | **Registrasi** | Asosiasi Langsung | Pendaftaran akun baru bagi pelanggan umum. |
| **Pelanggan** | **Lihat jadwal ketersediaan** | `«include»` dari Booking lapangan | Pelanggan otomatis melihat jadwal ketersediaan saat ingin mem-booking lapangan. |
| **Pelanggan** | **Booking lapangan** | `«include»` ke Melakukan pembayaran | Setelah memilih slot jadwal, sistem mengarahkan alur ke proses pembayaran. |
| **Pelanggan, Payment Gateway** | **Melakukan pembayaran** | `«extend»` ke Upload bukti transfer | Jika pelanggan memilih jalur manual, alur di-*extend* dengan mengunggah bukti transfer bank. |
| **Pelanggan** | **Upload bukti transfer** | Extension use case | Mengunggah file struk/bukti bayar manual (JPG, PNG, PDF maks 5MB). |
| **Pelanggan** | **Batalkan / reschedule** | Asosiasi Langsung | Diberikan batas waktu minimal 2 jam sebelum main (NFR-16). |
| **Pelanggan** | **Lihat riwayat transaksi** | Asosiasi Langsung | Memantau seluruh pemesanan lampau dan aktif. |
| **Pelanggan** | **Notifikasi status booking** | Asosiasi Langsung | Penerimaan update status tiket reservasi. |
| **Pengelola** | **Atur jadwal & harga sewa** | Asosiasi Langsung | Penyesuaian tarif per jam dan rentang jam operasional (FR-7). |
| **Pengelola** | **Verifikasi pembayaran manual** | Asosiasi Langsung | Pengecekan bukti transfer dan aksi konfirmasi/tolak (FR-14). |
| **Pengelola, Admin** | **Kelola data lapangan** | `«extend»` (Tambah, Edit, Hapus) | Pengelola mengelola lapangannya sendiri; Admin dapat mengelola seluruh lapangan sistem. |
| **Pengelola** | **Laporan booking harian/bulanan** | Asosiasi Langsung | Visualisasi performa omset dan keterisian slot (FR-16). |
| **Admin** | **Kelola data pengguna** | Asosiasi Langsung | Manajemen akun (Pelanggan, Pengelola, Admin). |

---

## 2. Analisis Activity Diagram & Sequence Diagram
- **Sumber Berkas**: `references/draw io/ActivityDiagram_BookingLapangan_P4_Kelompok7-Halaman-2.drawio.drawio.pdf`

### 2.1 Alur Pemesanan Otomatis (Activity Booking & Sequence Booking)
1. **Activity Booking Flow**:
   - **Pelanggan**: Memilih tanggal dan jam pemesanan.
   - **Sistem**: Menampilkan slot jadwal yang masih tersedia secara dinamis.
   - **Pelanggan**: Memilih slot lapangan yang diinginkan.
   - **Sistem (Decision Point)**: Memeriksa `Slot kosong?`
     - *Jika Tidak*: Kembali ke daftar pemilihan slot (mencegah tabrakan pemesanan - FR-11).
     - *Jika Ya*: Membuat entri reservasi dengan status awal **`Pending`**.
   - **Pelanggan**: Memilih metode pembayaran digital dan memproses transfer.
   - **Sistem (Decision Point - Timer Guard)**: Memeriksa `Bayar dalam 15 menit?`
     - *Jika Tidak*: Sistem mengeksekusi transisi status menjadi **`Booking Expired`** (NFR-19) dan alur berakhir.
     - *Jika Ya*: Sistem mengubah status menjadi **`Status Confirmed`** dan mengirim notifikasi sukses kepada pelanggan.
2. **Sequence Booking Interaction**:
   - `Pelanggan` -> `Halaman web (View)`: `1: pilih jadwal`
   - `Halaman web (View)` -> `Booking Controller`: `2: cekJadwal()`
   - `Booking Controller` -> `Database (Model)`: `3: cari slot kosong`
   - `Database (Model)` -> `Booking Controller`: `4: daftar slot`
   - `Booking Controller` -> `Halaman web (View)`: `5: jadwal tersedia`
   - `Pelanggan` -> `Halaman web (View)`: `6: pilih slot`
   - `Halaman web (View)` -> `Booking Controller`: `7: buatBooking()`
   - `Booking Controller` -> `Database (Model)`: `8: simpan (Pending)`
   - `Database (Model)` -> `Booking Controller`: `9: booking_id`
   - `Booking Controller` -> `Payment Gateway`: `10: buatTransaksi()`
   - `Payment Gateway` -> `Booking Controller`: `11: token bayar`
   - `Booking Controller` -> `Halaman web (View)`: `12: halaman bayar`
   - `Pelanggan` -> `Payment Gateway`: `13: bayar`
   - `Payment Gateway` -> `Booking Controller`: `14: callback sukses` (Webhook)
   - `Booking Controller` -> `Database (Model)`: `15: set Confirmed`
   - `Booking Controller` -> `Halaman web (View)`: `16: status baru`
   - `Halaman web (View)` -> `Pelanggan`: `17: info status`

### 2.2 Alur Pembayaran Manual (Activity Bayar Manual & Sequence Bayar Manual)
1. **Activity Bayar Manual Flow**:
   - **Pelanggan**: Memilih opsi pembayaran `Transfer Manual` dan mengunggah dokumen/foto bukti transfer.
   - **Sistem (Validasi Input)**: Melakukan pengecekan format (JPG, PNG, PDF) dan ukuran (maksimal 5MB).
     - *Jika Tidak Valid*: Pengguna diminta mengunggah ulang file yang sesuai.
     - *Jika Valid*: Menyimpan bukti transfer di penyimpanan server dan mencatat status `Menunggu Verifikasi`.
   - **Pengelola**: Membuka antarmuka verifikasi pembayaran dan memeriksa kesesuaian nominal, nama pengirim, dan rekening tujuan.
   - **Pengelola (Decision Point)**: `Sesuai?`
     - *Jika Tidak Sesuai*: Pengelola menolak transaksi -> Sistem mengubah status menjadi **`Cancelled`** dan memicu notifikasi pembatalan.
     - *Jika Sesuai*: Pengelola mengklik tombol Konfirmasi -> Sistem mengubah status menjadi **`Confirmed`** dan mengirimkan notifikasi konfirmasi.
2. **Sequence Bayar Manual Interaction**:
   - `Pelanggan` -> `View`: `1: pilih transfer`
   - `Pelanggan` -> `View`: `2: upload bukti`
   - `View` -> `Payment Controller`: `3: simpanBukti()`
   - `Payment Controller`: `4: validasi` (ekstensi & ukuran <= 5MB)
   - `Payment Controller` -> `Database (Model)`: `5: simpan bukti`
   - `Database (Model)` -> `Payment Controller`: `6: ok`
   - `Payment Controller` -> `View`: `7: status menunggu` -> `8: info status` ke `Pelanggan`
   - `Pengelola` -> `View`: `9: lihat bukti`
   - `View` -> `Payment Controller`: `10: ambilBukti()`
   - `Payment Controller` -> `Database (Model)`: `11: query bukti` -> `12: data bukti` -> `13: bukti transfer` ke `View`
   - `Pengelola` -> `View`: `14: verifikasi`
   - `View` -> `Payment Controller`: `15: verifikasi()`
   - `Payment Controller` -> `Database (Model)`: `16: set Confirmed` -> `17: ok`
   - `Payment Controller` -> `Pelanggan`: `18: notifikasi`

---

## 3. Analisis State Machine Diagram
- **Sumber Berkas**: `references/draw io/StateMachine_BookingLapangan_P5_Kelompok7drawio (1).pdf`
- **Fokus Entitas**: Siklus Hidup Objek `Booking` (Status Reservasi Lapangan Badminton)

```
 [Initial State]
        |
        v buatBooking() [slot tersedia]
 +---------------------------------------------------------------+
 |                            Pending                            |
 | entry / mulai timer 15 menit | entry / kirim notifikasi (FR-17)|
 +---------------------------------------------------------------+
     |                       |                            |
     | [15 mnt blm bayar]    | [batal min. 2 jam sblm]   | [bayar berhasil / bukti terverifikasi]
     v                       v                            v
+------------------+   +--------------------+     +-------------------------------------------------+
|     Expired      |   |     Cancelled      |     |                    Confirmed                    |
| entry / batalkan |   | entry / notifikasi |     | entry / notifikasi | pembayaran terkonfirmasi   |
| otomatis (NFR-19)|   +--------------------+     +-------------------------------------------------+
+------------------+             ^                  |           ^                       |
     |                           |                  |           | reschedule / update   | [jadwal selesai]
     v                           +------------------+           +-----------------------+       v
[Final State]                [batal min. 2 jam sblm]                                    +-----------------+
                                                                                        |    Completed    |
                                                                                        | entry / riwayat |
                                                                                        +-----------------+
                                                                                                |
                                                                                                v
                                                                                           [Final State]
```

### Transisi dan Guard Conditions:
1. `[*] -> Pending`: Dieksekusi melalui aksi `buatBooking()` saat slot terbukti kosong. Menyalakan timer 15 menit dan mengirim notifikasi menunggu pembayaran.
2. `Pending -> Expired`: Terpicu otomatis jika timer 15 menit habis tanpa konfirmasi pelunasan (NFR-19).
3. `Pending -> Cancelled`: Terjadi jika pelanggan memilih membatalkan booking (dengan syarat min. 2 jam sebelum waktu sewa).
4. `Pending -> Confirmed`: Terpicu setelah pembayaran via Payment Gateway sukses (`callback sukses`, FR-13) atau bukti transfer manual diverifikasi dan disetujui pengelola (FR-14).
5. `Confirmed -> Confirmed` (Self-Loop Reschedule): Pelanggan memperbarui tanggal/slot jam (syarat min. 2 jam sebelum waktu sewa).
6. `Confirmed -> Cancelled`: Pelanggan membatalkan booking yang telah terkonfirmasi (syarat min. 2 jam sebelum waktu sewa).
7. `Confirmed -> Completed`: Terpicu otomatis setelah waktu pemakaian lapangan di venue telah terlewati (`[jadwal selesai digunakan]`). Transaksi diarsipkan ke riwayat final (FR-15, FR-17).

---

## 4. Analisis Class Diagram
- **Sumber Berkas**: `references/draw io/ClassDiagram_BookingLapangan_P6_Kelompok7.drawio (1).pdf`

### 4.1 Entitas Kelas, Atribut, dan Metode
1. **`User` (Superclass / Generalization Base)**:
   - *Attributes*: `- idUser: int`, `- nama: String`, `- email: String`, `- password: String (hash)`, `- role: String`.
   - *Methods*: `+ register()`, `+ login()`, `+ logout()`.
2. **`Pelanggan` (Turunan `User`)**:
   - *Methods*: `+ cariLapangan()`, `+ lihatJadwal()`, `+ buatBooking()`, `+ batalkanBooking()`, `+ rescheduleBooking()`, `+ lihatRiwayat()`.
3. **`Pengelola` (Turunan `User`)**:
   - *Methods*: `+ tambahLapangan()`, `+ editLapangan()`, `+ hapusLapangan()`, `+ aturJadwalHarga()`, `+ verifikasiPembayaran()`, `+ lihatLaporan()`.
4. **`Admin` (Turunan `User`)**:
   - *Methods*: `+ kelolaPengguna()`, `+ kelolaLapangan()`, `+ kelolaTransaksi()`.
5. **`Lapangan`**:
   - *Attributes*: `- idLapangan: int`, `- namaLapangan: String`, `- hargaSewa: double`, `- jadwalTersedia: String`, `- idPengelola: int`.
   - *Catatan Audit Perancangan Basis Data*: Untuk mendukung tampilan visual Figma (Halaman 3 & 7), pada perancangan skema relasional tabel `lapangan` perlu ditambahkan kolom `tipe_lantai` (misal: "Karpet vinyl"), `is_indoor` (boolean), dan `foto_lapangan` (string path).
   - *Methods*: `+ tambah()`, `+ edit()`, `+ hapus()`, `+ aturJadwal()`, `+ cekKetersediaan(): boolean`.
6. **`Booking`**:
   - *Attributes*: `- idBooking: int`, `- idPelanggan: int`, `- idLapangan: int`, `- tanggal: Date`, `- jamMulai: Time`, `- jamSelesai: Time`, `- status: String`, `- batasBayar: DateTime`.
   - *Catatan Multi-slot*: Satu record booking mencakup blok jam sewa berturutan (`jamMulai` s/d `jamSelesai`).
   - *Methods*: `+ buatBooking()`, `+ batalkan()`, `+ reschedule()`, `+ ubahStatus()`, `+ kirimNotifikasi()`.
7. **`Pembayaran`**:
   - *Attributes*: `- idPembayaran: int`, `- idBooking: int`, `- metode: String`, `- jumlah: double`, `- status: String`, `- buktiBayar: File`, `- waktuBayar: DateTime`.
   - *Methods*: `+ prosesPembayaran()`, `+ perbaruiStatus()`, `+ unggahBukti()`, `+ verifikasi()`.
8. **Kebutuhan Entitas Penunjang `Notifikasi` (Rekomendasi Audit)**:
   - Pada Class Diagram, notifikasi baru didefinisikan sebagai method `kirimNotifikasi()` pada kelas `Booking`.
   - Namun untuk mendukung tampilan riwayat interaktif *In-App Notification* pada Figma Halaman 6 (dengan fitur tombol "Tandai dibaca" dan status terbaca), sistem basis data relasional membutuhkan tabel penunjang `notifikasis` (`id_notifikasi`, `id_user`, `id_booking`, `judul`, `pesan`, `tipe_status`, `is_read`, `created_at`).

### 4.2 Relasi dan Kardinalitas Antar Kelas
- **Generalization**: `Pelanggan`, `Pengelola`, `Admin` mewarisi (`extends`) atribut dan metode dasar dari kelas `User`.
- `Pelanggan (1)` melakukan `(0..*) Booking`: Seorang pelanggan dapat memiliki nol atau banyak transaksi pemesanan.
- `Pengelola (1)` mengelola `(1..*) Lapangan`: Seorang pengelola bertanggung jawab atas satu atau banyak lapangan miliknya (NFR-17).
- `Booking (0..*)` dipesan `(1) Lapangan`: Setiap reservasi mengacu pada tepat satu entitas lapangan spesifik.
- `Booking (1)` dibayar `(0..1) Pembayaran`: Sebuah booking memiliki nol pembayaran (saat status pending sebelum bayar) atau tepat satu objek transaksi pembayaran yang terikat.

---

## 5. Analisis Object Diagram
- **Sumber Berkas**: `references/draw io/ObjectDiagram_BookingLapangan_P6_Kelompok7.drawio (1).pdf`
- **Tujuan**: Menggambarkan kondisi instansiasi objek (*concrete runtime snapshot*) pada suatu waktu tertentu.

### Instansiasi Objek pada Runtime Snapshot:
1. `p1 : Pelanggan`
   - `idUser = 1`, `nama = "RanggaYanuar"`, `email = "Rangga@email.com"`, `password = "(Kojay24)"`, `role = "Pelanggan"`
   - *Catatan Audit*: Nilai password dalam kurung merupakan nilai contoh representasi runtime, pada implementasi fisik wajib disimpan dalam bentuk hash bcrypt/argon2 (NFR-07).
2. `pg1 : Pengelola`
   - `idUser = 2`, `nama = "RafiBaihaqi"`, `email = "Rafi@email.com"`, `password = "(Rafi24)"`, `role = "Pengelola"`
3. `l1 : Lapangan`
   - `idLapangan = 1`, `namaLapangan = "Lapangan Badminton A"`, `hargaSewa = 50000`, `jadwalTersedia = "08:00-22:00"`, `idPengelola = 2`
4. `b1 : Booking`
   - `idBooking = 1`, `idPelanggan = 1`, `idLapangan = 1`, `tanggal = "2026-10-20"`, `jamMulai = "19:00"`, `jamSelesai = "20:00"`, `status = "Confirmed"`, `batasBayar = "2026-10-16 09:15"`
5. `b2 : Booking`
   - `idBooking = 2`, `idPelanggan = 1`, `idLapangan = 1`, `tanggal = "2026-10-20"`, `jamMulai = "20:00"`, `jamSelesai = "21:00"`, `status = "Pending"`, `batasBayar = "2026-10-16 10:15"`
6. `pb1 : Pembayaran`
   - `idPembayaran = 1`, `idBooking = 1`, `metode = "Transfer Bank (Manual)"`, `jumlah = 50000`, `status = "Terverifikasi"`, `buktiBayar = "bukti_001.jpg"`, `waktuBayar = "2026-10-16 09:10"`

### Hubungan Antar Objek (*Links*):
- `p1` *melakukan* `b1` & `b2` (Pelanggan Rangga melakukan 2 booking: jam 19-20 berstatus Confirmed, jam 20-21 berstatus Pending).
- `pg1` *mengelola* `l1` (Pengelola Rafi mengelola Lapangan Badminton A).
- `b1` dan `b2` keduanya *dipesan* untuk unit lapangan `l1`.
- `b1` *dibayar* melalui objek `pb1` (telah terverifikasi dengan bukti `bukti_001.jpg`), sehingga `b1` berstatus `Confirmed`, sedangkan `b2` masih menunggu pelunasan.

---

## 6. Analisis Deployment Diagram
- **Sumber Berkas**: `references/draw io/DeploymentDiagram_BookingLapangan_P7_Kelompok7.drawio.pdf`
- **Tujuan**: Memetakan arsitektur fisik, modul perangkat lunak, dan topologi jaringan sistem.

### 6.1 Node & Komponen Fisik
1. **Node `«device» Perangkat Pengguna` (Client Device)**:
   - *Hardware*: PC, Laptop, atau Smartphone.
   - *Execution Environment*: Modern Web Browser (Google Chrome, Mozilla Firefox, Microsoft Edge).
   - *Artifact*: Antarmuka Web (HTML5, CSS3, JavaScript, Responsive Design) untuk Pelanggan, Pengelola, dan Admin.
2. **Node `«server» Application Server`**:
   - *Operating System*: Windows / Linux (berbasis Cloud seperti VPS/PaaS atau Server Lokal).
   - *Execution Environment*: Laravel (PHP) / Node.js Runtime dengan Arsitektur MVC.
   - *Artifacts*:
     - Core Web Application (MVC Engine).
     - REST API Services.
     - Modul Notifikasi Status Booking.
     - Media Storage: Penyimpanan file bukti transfer manual (JPG, PNG, PDF; batas maks 5MB).
3. **Node `«server» Database Server`**:
   - *Execution Environment*: RDBMS MySQL / PostgreSQL.
   - *Artifacts*:
     - Skema Basis Data Relasional (Tabel `User`, `Lapangan`, `Booking`, `Pembayaran`, serta tabel pendukung `Notifikasi`).
     - Script & Task: Backup Otomatis Harian (NFR-04).

### 6.2 Sistem Eksternal & Protokol Komunikasi
1. **Perangkat Pengguna <---> Application Server**:
   - Protokol: **`HTTP/HTTPS` (NFR-10)** dengan enkripsi SSL/TLS untuk seluruh pertukaran form dan token otentikasi.
2. **Application Server <---> Database Server**:
   - Protokol: **`SQL` (Akses Data Relasional)** dengan proteksi SQL Injection (Prepared Statements / ORM).
3. **Application Server <---> `«external system» Payment Gateway` (Midtrans / Xendit)**:
   - Protokol: **`REST API` HTTPS & Webhook Callback**. Memfasilitasi pembuatan invoice virtual, QRIS, dan menerima notifikasi pelunasan instan.
4. **Application Server ---> `«external system» Layanan Notifikasi Email`**:
   - Protokol: **`SMTP / Mail API`** (pengiriman bukti tiket booking dan perubahan status).
5. **Application Server ---> `«external system» WhatsApp` (Opsional)**:
   - Protokol: **`REST API Gateway`** (pengiriman pesan notifikasi otomatis jika diaktifkan).
