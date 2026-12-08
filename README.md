# Akuntansi

Aplikasi web pencatatan akuntansi sederhana: mengelola kategori dan akun (chart of accounts), mencatat transaksi debit/kredit, lalu menyajikannya sebagai dashboard tahunan dan laporan laba rugi per bulan yang bisa diekspor ke Excel. Dibangun untuk kebutuhan pencatatan keuangan pribadi/usaha kecil — bukan sistem akuntansi lengkap. Antarmuka berbahasa Indonesia.

## Fitur

- **Kategori COA** — kelompok akun dengan tipe `Pendapatan` atau `Beban`.
- **Chart of Accounts** — akun berkode angka, dikelompokkan per kategori.
- **Transaksi** — catat tanggal, akun, keterangan, dan nominal pada kolom debit **atau** kredit.
- **Dashboard** — kartu KPI (total pendapatan, total beban, laba bersih, jumlah transaksi) dan grafik pemasukan vs pengeluaran per bulan, difilter per tahun.
- **Laporan laba rugi** — pendapatan dan beban per kategori dengan rincian per bulan pada rentang periode yang dipilih.
- **Ekspor Excel** — unduh laporan sesuai filter yang sedang aktif.
- **Validasi & konfirmasi** — pesan error per field, aturan bisnis debit/kredit, dan dialog konfirmasi sebelum menghapus data.

## Stack

| Bagian | Teknologi |
| --- | --- |
| Bahasa / framework | PHP ≥ 8.2, Laravel 12 |
| Tampilan | Blade, Tailwind CSS v4, Alpine.js 3 |
| Build aset | Vite 7 |
| Grafik | ApexCharts |
| Ekspor | maatwebsite/excel 3.1 |
| Database | MySQL |

## Model data

| Tabel | Isi |
| --- | --- |
| `users` | Akun untuk masuk (nama, email, password). |
| `coa_categories` | Kategori akun: `nama`, `type` (`income` / `expense`). |
| `chart_of_accounts` | Akun: `kode` (unik, hanya angka), `nama`, `coa_category_id`. |
| `transactions` | `tanggal`, `chart_of_account_id`, `description`, `debit`, `credit` (decimal 18,2, default 0). |

Relasi: satu kategori memiliki banyak COA; satu COA memiliki banyak transaksi.

## Alur kerja

1. Buat kategori COA dan tentukan tipenya (pendapatan atau beban).
2. Tambahkan akun (COA) di bawah kategori tersebut.
3. Catat transaksi harian pada akun yang sesuai.
4. Pantau dashboard per tahun, atau buka laporan laba rugi untuk rentang bulan tertentu.
5. Ekspor laporan ke Excel bila diperlukan.

## Aturan perhitungan & validasi

- **Pendapatan** = total kredit − total debit pada kategori bertipe pendapatan.
- **Beban** = total debit − total kredit pada kategori bertipe beban.
- **Laba bersih** = pendapatan − beban. Nilai negatif ditampilkan merah.
- **Periode default laporan** = Januari–Desember pada tahun terbaru yang memiliki transaksi; rentang bulan bisa diubah, dan tersedia tautan untuk menampilkan seluruh data.
- **Ekspor** mengikuti filter aktif: satu kolom per bulan ditambah total.
- **Debit/kredit** wajib tepat satu kolom terisi dan bernilai lebih dari 0; kolom yang dikosongkan disimpan sebagai 0. Nilai maksimum 999.999.999.999 dan tanggal tidak boleh melebihi hari ini.
- **Kode COA** hanya angka, maksimal 10 karakter, dan unik.
- **Penghapusan diblokir** jika kategori masih dipakai COA atau COA masih dipakai transaksi. Tipe kategori tidak bisa diubah setelah memiliki transaksi.

## Halaman & rute

| Rute | Fungsi |
| --- | --- |
| `/` | Dashboard (filter tahun) |
| `/kategori-coa` | Daftar & pengelolaan kategori COA |
| `/chart-of-account` | Daftar & pengelolaan akun |
| `/transaksi` | Daftar & pengelolaan transaksi |
| `/laporan` | Laporan laba rugi |
| `/laporan/export` | Unduh laporan sebagai Excel |
| `/login` | Masuk |
| `/logout` | Keluar |

## Data contoh

Data awal berasal dari `AccountingSeeder` dan berisi:

- Akun login: `admin@example.com` / `password`.
- 5 kategori, 8 COA, dan 19 transaksi contoh pada Januari–Maret 2022.

Semua angka tersebut adalah data contoh, bukan data nyata.

## Batasan

- Hanya ada login; tidak ada registrasi, peran pengguna, atau pemisahan data antar pengguna.
- Belum ada jurnal umum, neraca, atau laporan arus kas — laporan yang tersedia hanya laba rugi per kategori.
- Penghapusan bersifat permanen (tanpa soft delete maupun jejak audit).
- Aset front-end dibangun dengan Vite; tanpa `npm run dev` atau hasil `npm run build`, halaman tampil tanpa CSS dan grafik.

---

Dibangun di atas [TailAdmin Free Laravel](https://tailadmin.com/laravel) (lisensi MIT). Lihat `LICENSE`.
