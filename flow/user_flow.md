# User Flow Aplikasi Koperasi

## Flow Pendaftaran Tenant (Admin Koperasi)

### 1. Halaman Landing
```
User mengakses aplikasi → Landing Page
├── Menu: "Daftar Koperasi Baru"
├── Menu: "Login Koperasi"
└── Informasi fitur aplikasi
```

### 2. Form Pendaftaran Koperasi
```
Klik "Daftar Koperasi Baru" → Form Pendaftaran
├── Step 1: Data Koperasi
│   ├── Nama Koperasi *
│   ├── Nomor Badan Hukum *
│   ├── Alamat Lengkap *
│   ├── Telepon *
│   ├── Email *
│   └── Website (optional)
│
├── Step 2: Data Pengurus
│   ├── Nama Ketua *
│   ├── Nama Sekretaris *
│   ├── Nama Bendahara *
│   └── Data Pengawas
│
├── Step 3: Data Administrasi
│   ├── Tanggal Pendirian *
│   ├── Jumlah Anggota Awal (min 20) *
│   ├── Modal Awal *
│   ├── Jenis Koperasi *
│   └── Upload Dokumen:
│       ├── Akta Pendirian
│       ├── NPWP
│       ├── KTP Pengurus
│       └── Surat Keterangan Domisili
│
└── Step 4: Akun Admin
    ├── Email Admin *
    ├── Password *
    ├── Konfirmasi Password *
    └── Nomor HP *
```

### 3. Validasi & Verifikasi
```
Submit Form → System Validation
├── Validasi Form (client-side)
├── Check Nama Koperasi (duplicate)
├── Check Email (duplicate)
├── Upload Document Validation
├── Minimum 20 anggota validation
└── Generate No. Registrasi Sementara
```

### 4. Email Konfirmasi
```
System → Send Email Confirmation
├── Subject: "Konfirmasi Pendaftaran Koperasi"
├── Link Aktivasi Akun
├── No. Registrasi
└── Estimasi Waktu Verifikasi (1-3 hari kerja)
```

### 5. Aktivasi Akun
```
User klik link email → Aktivasi Akun
├── Set status: "Aktivasi Menunggu Verifikasi"
├── Redirect ke Dashboard Sementara
├── Notifikasi: "Akun Anda sedang diverifikasi"
└── Kirim notifikasi ke admin sistem
```

## Flow Login Tenant

### 1. Halaman Login
```
User mengakses login page → Form Login
├── Email/Username *
├── Password *
├── Remember Me (checkbox)
├── "Lupa Password?" link
└── "Belum punya akun? Daftar"
```

### 2. Proses Authentication
```
Submit Login → Backend Process
├── Validate input
├── Check user exists
├── Verify password (bcrypt)
├── Check account status:
│   ├── Active → Login success
│   ├── Pending → Show error message
│   └── Suspended → Show error message
├── Create session
├── Set CSRF token
└── Redirect to dashboard
```

### 3. Dashboard Awal
```
Login Success → Dashboard Koperasi
├── Welcome Message
├── Quick Stats:
│   ├── Total Anggota
│   ├── Total Simpanan
│   ├── Total Pinjaman
│   └── SHU Bulan Ini
├── Recent Activities
├── Quick Actions:
│   ├── Tambah Anggota Baru
│   ├── Input Simpanan
│   ├── Ajukan Pinjaman
│   └── Generate Laporan
└── Menu Navigation
```

## Flow Aktivitas Harian

### 1. Manajemen Anggota
```
Menu Anggota → List Anggota
├── Search & Filter
├── Add New Member:
│   ├── Form Data Anggota
│   ├── Upload KTP
│   ├── Generate No. Anggota Otomatis
│   ├── Set Simpanan Pokok
│   └── Send Welcome Email
├── Edit Member:
│   ├── Update Data
│   ├── Change Status
│   └── Update Photo
├── View Details:
│   ├── Profile Lengkap
│   ├── Riwayat Simpanan
│   ├── Riwayat Pinjaman
│   └── Activity Log
└── Bulk Actions:
    ├── Export Data
    ├── Import CSV
    └── Mass Update
```

### 2. Manajemen Simpanan
```
Menu Simpanan → Dashboard Simpanan
├── Input Simpanan:
│   ├── Pilih Anggota
│   ├── Jenis Simpanan:
│   │   ├── Pokok (one-time)
│   │   ├── Wajib (bulanan)
│   │   ├── Sukarela (fleksibel)
│   │   └── Berjangka (dengan jangka waktu)
│   ├── Jumlah *
│   ├── Tanggal *
│   ├── Keterangan
│   └── Print Bukti
├── View Saldo Anggota:
│   ├── Detail per jenis
│   ├── Riwayat transaksi
│   └── Grafik pertumbuhan
├── Laporan Simpanan:
│   ├── Harian/Mingguan/Bulanan
│   ├── Per Anggota
│   └── Export PDF/Excel
└── Reminder Otomatis:
    ├── Simpanan Wajib Bulanan
    └── Jatuh Tempo Simpanan Berjangka
```

### 3. Manajemen Pinjaman
```
Menu Pinjaman → Dashboard Pinjaman
├── Ajukan Pinjaman:
│   ├── Pilih Anggota
│   ├── Jenis Pinjaman:
│   │   ├── Konsumtif
│   │   ├── Produktif
│   │   └── Investasi
│   ├── Jumlah Pinjaman *
│   ├── Tenor (bulan) *
│   ├── Bunga (%)
│   ├── Tujuan Pinjaman
│   ├── Upload Dokumen (optional)
│   └── Submit untuk Approval
├── Proses Approval:
│   ├── Queue Pinjaman
│   ├── Review Dokumen
│   ├── Check Limit Anggota
│   ├── Check Kelayakan
│   ├── Approve/Reject
│   └── Send Notifikasi
├── Pembayaran Angsuran:
│   ├── Generate Jadwal Angsuran
│   ├── Input Pembayaran:
│   │   ├── Cash
│   │   ├── Transfer
│   │   └── Potong Gaji
│   ├── Hitung Denda (jika terlambat)
│   ├── Update Status
│   └── Print Bukti
└── Monitoring:
    ├── Pinjaman Aktif
    ├── Tunggakan
    ├── Lunasi Bulan Ini
    └── Portfolio Quality
```

### 4. Akuntansi & Jurnal
```
Menu Akuntansi → Dashboard Akuntansi
├── Input Jurnal Manual:
│   ├── Tanggal *
│   ├── Kode Akun *
│   ├── Debit/Kredit *
│   ├── Keterangan *
│   └── Bukti Transaksi (upload)
├── Jurnal Otomatis:
│   ├── Simpanan masuk
│   ├── Pinjaman cair
│   ├── Angsuran masuk
│   └── Biaya operasional
├── Buku Besar:
│   ├── Per Akun
│   ├── Per Periode
│   └── Saldo Akhir
├── Laporan Keuangan:
│   ├── Neraca
│   ├── Laba Rugi
│   ├── Arus Kas
│   └── Perubahan Modal
└── Tutup Buku:
    ├── Bulanan
    ├── Tahunan
    └── Generate SHU
```

### 5. Rapat Anggota Tahunan (RAT)
```
Menu RAT → Dashboard RAT
├── Schedule RAT:
│   ├── Tanggal Pelaksanaan *
│   ├── Tempat *
│   ├── Agenda *
│   ├── Peserta (auto-generate)
│   └── Send Undangan
├── Preparation:
│   ├── Generate Laporan Tahunan
│   ├── Prepare Presentasi
│   ├── Calculate SHU
│   ├── Prepare Voting Items
│   └── Upload Documents
├── Virtual Meeting (optional):
│   ├── Video Conference Link
│   ├── Live Chat
│   ├── Digital Voting
│   └── Attendance Tracking
├── Documentation:
│   ├── Notulensi Digital
│   ├── Photo/Video
│   ├── Signed Documents
│   └── Archive
└── Follow-up:
    ├── Implementasi Keputusan
    ├── Update Data Anggota
    └── Publish Minutes
```

## Flow Logout

### 1. Proses Logout
```
User klik Logout → Backend Process
├── Destroy session
├── Clear CSRF token
├── Log activity
├── Clear cache (optional)
└── Redirect to login page
```

### 2. Security Features
```
Logout Process → Security Measures
├── Session timeout (30 menit idle)
├── Auto-logout on multiple devices
├── Clear sensitive data
├── Log last activity
└── Force re-authentication untuk sensitive actions
```

## Flow Mobile Responsive

### 1. Mobile Navigation
```
Mobile View → Hamburger Menu
├── Dashboard (Home)
├── Anggota
├── Simpanan
├── Pinjaman
├── Laporan
├── Pengaturan
└── Logout
```

### 2. Mobile Features
```
Mobile Optimized → Touch-Friendly
├── Swipe gestures untuk navigation
├── Pull-to-refresh data
├── Quick action buttons
├── Mobile-optimized forms
├── Camera integration (upload dokumen)
├── GPS integration (lokasi)
└── Push notifications
```

## Error Handling & User Feedback

### 1. Form Validation
```
User Input → Real-time Validation
├── Field-level validation
├── Error messages yang jelas
├── Highlight field error
├── Disable submit sampai valid
└── Show progress indicators
```

### 2. System Errors
```
System Error → User-Friendly Messages
├── 404: Page not found
├── 500: Server error (contact admin)
├── Network: Check connection
├── Timeout: Try again
└── Maintenance: Scheduled downtime
```

### 3. Success Feedback
```
Action Success → Positive Reinforcement
├── Toast notifications
├── Success modals
├── Progress bars
├── Confirmation messages
└── Email confirmations
```

## API Flow untuk Mobile Apps

### 1. Authentication API
```
POST /api/auth/login
POST /api/auth/logout
POST /api/auth/refresh
GET /api/auth/profile
```

### 2. Data API
```
GET /api/anggota
POST /api/anggota
PUT /api/anggota/{id}
DELETE /api/anggota/{id}

GET /api/simpanan
POST /api/simpanan
GET /api/simpanan/saldo/{anggota_id}

GET /api/pinjaman
POST /api/pinjaman
PUT /api/pinjaman/{id}/approve
```

### 3. Response Format
```json
{
  "status": "success|error",
  "message": "Human readable message",
  "data": {},
  "errors": {},
  "meta": {
    "pagination": {},
    "timestamp": "2024-01-01T00:00:00Z"
  }
}
```

## Security Flow

### 1. Session Management
```
Login → Session Creation
├── Generate secure session ID
├── Store session data
├── Set expiration time
├── Regenerate session ID
└── Track multiple sessions
```

### 2. Permission Check
```
User Action → Permission Validation
├── Check user role
├── Check resource ownership
├── Validate action permission
├── Log access attempt
└── Allow/Deny action
```

### 3. Audit Trail
```
All Actions → Logging System
├── User ID
├── Action performed
├── Resource affected
├── Timestamp
├── IP Address
├── User Agent
└── Success/Failure status
```