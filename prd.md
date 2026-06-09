# Product Requirements Document (PRD)

**Nama Produk:** Sistem Informasi Manajemen Rumah Sakit (SIMRS) Terpadu
**Fase/Rilis:** MVP (Minimum Viable Product) – Sprint 1 hingga 24

---

## 1. Ringkasan Eksekutif

SIMRS Terpadu adalah aplikasi berbasis web yang dirancang untuk mendigitalisasi dan mengintegrasikan seluruh alur layanan rumah sakit, mulai dari pendaftaran pasien, pelayanan medis (Poli & IGD), penunjang medis (Lab, Rad, Farmasi), rawat inap, hingga penagihan (billing) dan pelaporan eksekutif. Sistem ini dibangun dengan arsitektur modular yang dibagi menjadi empat domain kerja (Squad) untuk memastikan skalabilitas, keamanan data, dan efisiensi operasional rumah sakit.

## 2. Tujuan & Metrik Kesuksesan (KPI)

**Tujuan:**

* Menghilangkan penggunaan kertas (paperless) pada rekam medis dan peresepan.
* Mengurangi waktu tunggu pasien di area lobi, poli, dan farmasi.
* Mengintegrasikan data klinis dan finansial secara real-time.
* Memberikan visibilitas performa rumah sakit kepada jajaran direksi.

**Metrik Kesuksesan:**

* 100% kelengkapan pengisian EMR berformat SOAP oleh dokter.
* Waktu tunggu loket & farmasi berkurang di bawah 15 menit per pasien.
* Akurasi tagihan (billing) mencapai 100% tanpa kebocoran pendapatan.
* Uptime sistem 99.9% selama jam operasional rumah sakit.

---

## 3. Profil Pengguna (User Personas)

| Persona | Peran Utama di Sistem |
| --- | --- |
| **Admin IT** | Mengelola akun staf, role, hak akses, dan master data. |
| **Petugas Loket** | Mendaftarkan pasien baru/lama, mengatur antrean, dan mencetak kartu. |
| **Dokter (Poli/IGD/Inap)** | Mengisi EMR (SOAP), meresepkan obat, membuat rujukan lab/rad, dan visite. |
| **Perawat** | Melakukan triase (IGD), asuhan keperawatan (SDKI-SIKI), dan observasi tanda vital. |
| **Analis Lab / Radiografer** | Memproses order penunjang medis, input hasil, dan unggah berkas (PACS/PDF). |
| **Apoteker** | Menerima e-resep, dispensing obat, mencetak etiket, dan mengelola stok. |
| **Kasir / Keuangan** | Menerima pembayaran, mencetak kwitansi, dan mengelola umur piutang. |
| **Petugas Rekam Medis** | Melakukan koding akhir (ICD-10/ICD-9CM) dan verifikasi berkas klaim. |
| **Direktur / Eksekutif** | Memantau dashboard KPI (Pendapatan, Jumlah Pasien, BOR Kamar). |

---

## 4. Spesifikasi Fitur Utama (Scope of Work)

### Domain A: Administrasi & Pendaftaran Lobi

Fokus pada manajemen akses, antrean, dan pendaftaran kunjungan.

* **Keamanan & Akses:** Login terproteksi Token Sanctum, proteksi *Middleware Route* berdasarkan *role*, dan *Auto-Logout* saat sesi *idle* (15 menit). Manajemen akun staf (CRUD & Reset Password).
* **Registrasi Pasien:** Pencatatan otomatis No RM (Format: RS-YYYYMM-NNNNNN), pencarian pasien multi-parameter (NIK/Nama/No RM), dan pencetakan PDF kartu pasien.
* **Sirkulasi Kunjungan:** Modul pendaftaran kunjungan poli dengan pilihan penjamin (Umum/BPJS).
* **Manajemen Antrean:**
* Sistem pemanggilan suara (Text-to-Speech) untuk loket pendaftaran.
* Dashboard Display TV Antrean di ruang tunggu lobi.


* **Survei Kepuasan:** Input kuesioner ServQual dengan analitik agregasi 5 dimensi kepuasan.

### Domain B: Layanan Klinis & Medis (EMR)

Fokus pada pencatatan medis elektronik oleh dokter dan perawat di Poli dan IGD.

* **Antrean Klinis:** Dashboard *worklist* pasien per dokter.
* **EMR & SOAP:** Form input Tanda Vital (dengan *alert* visual warna) dan pencatatan Subjective, Objective, Assessment, Plan (SOAP). Termasuk visualisasi *timeline* rekam medis masa lalu.
* **Koding Klinis:** *Autocomplete* pencarian penyakit standar ICD-10.
* **Order Penunjang:** Modul *e-prescribing* (resep obat digital), rujukan Laboratorium, dan rujukan Radiologi (terhubung otomatis ke Squad C).
* **Gawat Darurat (IGD):** Modul Triase ESI (Warna Zona Merah/Kuning/Hijau) dan *Kanban Tracking Board* pergerakan pasien IGD.
* **Keperawatan:** Pencatatan CPPT perawat dan rencana asuhan keperawatan standar SDKI-SIKI.

### Domain C: Layanan Penunjang (Lab, Rad, Farmasi)

Fokus pada eksekusi perintah medis dari Squad B dan manajemen logistik.

* **Laboratorium:** *Worklist* order Lab, form input angka hasil dengan validasi *flag* (High/Low), validasi hasil oleh Dokter Sp.PK, dan cetak PDF hasil Lab sah.
* **Radiologi:** *Worklist* order Rad, fitur unggah foto rontgen (simulasi PACS), dan input teks *expertise* dari Dokter Sp.Rad.
* **Farmasi & Logistik Obat:** Antrean dispensing E-Resep, pemotongan stok otomatis (metode FIFO), cetak etiket aturan pakai obat, monitoring kartu stok (alert *expired* & minimum stok).
* **Pengadaan (Procurement):** Modul usulan *Purchase Request* (PR), *Purchase Order* (PO), dan pencatatan logistik datang.

### Domain D: Rawat Inap, Keuangan, & Eksekutif

Fokus pada pergerakan pasien bangsal, perhitungan biaya terintegrasi, dan analitik.

* **Rawat Inap:** Peta denah kamar (*Floor Plan* interaktif), admisi check-in, mutasi/transfer *bed*, dan instruksi pemulangan (*Discharge Summary*).
* **Billing Kasir:** Kalkulator *aggregator* tagihan otomatis (registrasi + tindakan + lab + obat + kamar), form pembayaran kasir, cetak kwitansi PDF, dan laporan umur piutang (*Aging Report*).
* **Rekam Medis (Klaim):** Halaman verifikasi dan penguncian dokumen (*locking*) untuk koding ICD akhir keperluan klaim BPJS/Asuransi.
* **Gudang Umum:** CRUD inventaris ATK/non-medis dan log pergerakan stok antar unit.
* **Dashboard Eksekutif:** Tampilan *Card* KPI (Total Rupiah, Pasien, BOR), grafik tren, dan ekspor laporan berkala ke Excel (*.xlsx*) / PDF.

---

## 5. Kebutuhan Teknis

**Arsitektur & Infrastruktur:**

* **Backend:** PHP Laravel Framework.
* **Frontend:** HTML5, CSS3, JavaScript (Vue.js, React, atau Blade + Alpine.js untuk reaktivitas *client-side*).
* **Database:** MySQL atau PostgreSQL (Relasional).
* **Autentikasi:** Laravel Sanctum (Token-based API).

**Integrasi Library Tambahan:**

* **PDF Generator:** DOMPDF atau Snappy (Cetak Kartu, Hasil Lab, Kwitansi, Laporan).
* **Visualisasi Data:** Chart.js atau ApexCharts (Grafik Tanda Vital, Dashboard Eksekutif).
* **Export Data:** Laravel Excel (Maatwebsite) untuk *generate* berkas *spreadsheet*.
* **Suara Antrean:** Web Speech API (bawaan *browser* klien).

**Ketentuan Backend Khusus:**

* Aplikasi tidak menggunakan *soft-delete* yang rumit, melainkan status *is_active* untuk akun dan status sirkulasi (*Waiting, In-Progress, Finished*) untuk pasien.
* Penggunaan *Transaction* database (DB::transaction) wajib pada operasi vital (Dispense Obat, Transaksi Kasir, Mutasi Kamar) untuk mencegah kegagalan data parsial.

---

## 6. Luar Lingkup (Out of Scope)

Fokus pada MVP ini adalah operasional fungsional dasar rumah sakit. Hal-hal berikut tidak termasuk dalam fase ini:

* Integrasi ke VClaim BPJS Kesehatan atau SATUSEHAT Kemenkes secara langsung (via API eksternal).
* Modul Penggajian (Payroll) Karyawan & Dokter.
* Aplikasi Mobile (Android/iOS) mandiri untuk pendaftaran pasien online dari rumah.
* Integrasi mesin PACS Radiologi dan Mesin LIS Laboratorium sungguhan (hanya simulasi *upload* & input manual).