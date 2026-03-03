# Spesifikasi Teknis Aplikasi Koperasi

## Arsitektur Teknis

### Backend Stack
- **Framework**: CodeIgniter 4 (MVC Pattern)
- **PHP Version**: 8.2+
- **Database**: MySQL 8.0
- **Authentication**: Session-based + JWT untuk API
- **API**: RESTful API dengan format JSON

### Frontend Stack
- **CSS Framework**: Bootstrap 5.3
- **JavaScript**: jQuery 3.7
- **Ajax**: Native jQuery Ajax
- **Responsive**: Mobile-first design
- **Icons**: Bootstrap Icons / Font Awesome

### Infrastructure
- **Containerization**: Docker + Docker Compose
- **Web Server**: Apache (development) / Nginx (production)
- **Process Manager**: Supervisor
- **Cache**: Redis (optional) / File Cache

## Struktur Folder MVC

```
/app
  /Controllers
    - Auth.php
    - Dashboard.php
    - Anggota.php
    - Simpanan.php
    - Pinjaman.php
    - Akuntansi.php
    - Laporan.php
    - Api/
      - AnggotaApi.php
      - SimpananApi.php
      - PinjamanApi.php
  /Models
    - AnggotaModel.php
    - SimpananModel.php
    - PinjamanModel.php
    - JurnalModel.php
    - LaporanModel.php
  /Views
    /auth
    /dashboard
    /anggota
    /simpanan
    /pinjaman
    /akuntansi
    /laporan
    /templates
      - header.php
      - sidebar.php
      - footer.php
/public
  /css
  /js
  /images
  index.php
```

## Database Schema

```sql
-- Tabel Anggota
CREATE TABLE anggota (
    id INT PRIMARY KEY AUTO_INCREMENT,
    no_anggota VARCHAR(20) UNIQUE,
    nama VARCHAR(100),
    nik VARCHAR(16) UNIQUE,
    alamat TEXT,
    telepon VARCHAR(15),
    email VARCHAR(100),
    tanggal_gabung DATE,
    status ENUM('aktif', 'tidak_aktif', 'keluar'),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Simpanan
CREATE TABLE simpanan (
    id INT PRIMARY KEY AUTO_INCREMENT,
    anggota_id INT,
    jenis_simpanan ENUM('pokok', 'wajib', 'sukarela', 'berjangka'),
    jumlah DECIMAL(15,2),
    tanggal DATE,
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (anggota_id) REFERENCES anggota(id)
);

-- Tabel Pinjaman
CREATE TABLE pinjaman (
    id INT PRIMARY KEY AUTO_INCREMENT,
    anggota_id INT,
    jumlah_pinjaman DECIMAL(15,2),
    bunga_persen DECIMAL(5,2),
    tenor INT,
    tanggal_pinjam DATE,
    tanggal_jatuh_tempo DATE,
    status ENUM('pending', 'disetujui', 'aktif', 'lunas', 'ditolak'),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (anggota_id) REFERENCES anggota(id)
);

-- Tabel Angsuran
CREATE TABLE angsuran (
    id INT PRIMARY KEY AUTO_INCREMENT,
    pinjaman_id INT,
    pokok DECIMAL(15,2),
    bunga DECIMAL(15,2),
    total DECIMAL(15,2),
    tanggal_bayar DATE,
    status ENUM('belum_bayar', 'terlambat', 'lunas'),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (pinjaman_id) REFERENCES pinjaman(id)
);

-- Tabel Jurnal
CREATE TABLE jurnal (
    id INT PRIMARY KEY AUTO_INCREMENT,
    kode_transaksi VARCHAR(20),
    tanggal DATE,
    keterangan TEXT,
    debit DECIMAL(15,2) DEFAULT 0,
    kredit DECIMAL(15,2) DEFAULT 0,
    saldo DECIMAL(15,2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

## API Endpoints

### Authentication
- `POST /api/auth/login` - Login user
- `POST /api/auth/logout` - Logout user
- `GET /api/auth/profile` - Get user profile

### Anggota
- `GET /api/anggota` - List semua anggota
- `GET /api/anggota/{id}` - Detail anggota
- `POST /api/anggota` - Tambah anggota baru
- `PUT /api/anggota/{id}` - Update anggota
- `DELETE /api/anggota/{id}` - Hapus anggota

### Simpanan
- `GET /api/simpanan` - List simpanan
- `GET /api/simpanan/anggota/{id}` - Simpanan per anggota
- `POST /api/simpanan` - Tambah simpanan
- `GET /api/simpanan/saldo/{id}` - Saldo anggota

### Pinjaman
- `GET /api/pinjaman` - List pinjaman
- `POST /api/pinjaman` - Ajukan pinjaman
- `PUT /api/pinjaman/{id}/approve` - Setujui pinjaman
- `GET /api/pinjaman/angsuran/{id}` - Detail angsuran

## Responsive Design Breakpoints

```css
/* Extra small devices (phones) */
@media (max-width: 575.98px) { }

/* Small devices (landscape phones) */
@media (max-width: 767.98px) { }

/* Medium devices (tablets) */
@media (max-width: 991.98px) { }

/* Large devices (desktops) */
@media (max-width: 1199.98px) { }

/* Extra large devices (large desktops) */
@media (min-width: 1200px) { }
```

## Ajax Implementation

```javascript
// Example: Get data anggota
function getAnggota() {
    $.ajax({
        url: '/api/anggota',
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            // Render data ke table
            renderTable(response.data);
        },
        error: function(xhr, status, error) {
            console.error('Error:', error);
            Swal.fire('Error', 'Gagal mengambil data', 'error');
        }
    });
}

// Example: Submit form dengan Ajax
$('#formAnggota').on('submit', function(e) {
    e.preventDefault();
    
    $.ajax({
        url: '/api/anggota',
        type: 'POST',
        data: $(this).serialize(),
        dataType: 'json',
        success: function(response) {
            Swal.fire('Success', 'Data berhasil disimpan', 'success');
            $('#modalAnggota').modal('hide');
            getAnggota(); // Refresh table
        },
        error: function(xhr) {
            let errors = xhr.responseJSON.errors;
            let errorMessage = '';
            for (let field in errors) {
                errorMessage += errors[field] + '\n';
            }
            Swal.fire('Error', errorMessage, 'error');
        }
    });
});
```

## Docker Configuration

### Dockerfile
```dockerfile
FROM php:8.2-apache

# Install dependencies
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    zip \
    unzip \
    && docker-php-ext-install pdo pdo_mysql gd zip

# Enable Apache mod_rewrite
RUN a2enmod rewrite

# Copy application files
COPY . /var/www/html/

# Set permissions
RUN chown -R www-data:www-data /var/www/html/

EXPOSE 80
```

### docker-compose.yml (Development)
```yaml
version: '3.8'

services:
  app:
    build: .
    ports:
      - "8080:80"  # HTTP untuk development
    volumes:
      - .:/var/www/html/
    depends_on:
      - db
    environment:
      - APP_ENV=development
      - DB_HOST=db
      - DB_NAME=koperasi
      - DB_USER=root
      - DB_PASS=password
      - BASE_URL=http://localhost:8080

  db:
    image: mysql:8.0
    environment:
      MYSQL_ROOT_PASSWORD: password
      MYSQL_DATABASE: koperasi
    ports:
      - "3306:3306"
    volumes:
      - mysql_data:/var/lib/mysql

  phpmyadmin:
    image: phpmyadmin/phpmyadmin
    ports:
      - "8081:80"
    depends_on:
      - db

volumes:
  mysql_data:
```

### docker-compose.prod.yml (Production)
```yaml
version: '3.8'

services:
  app:
    build: .
    ports:
      - "443:443"  # HTTPS untuk production
      - "80:80"    # Redirect ke HTTPS
    volumes:
      - .:/var/www/html/
      - ./ssl:/etc/ssl/certs
    depends_on:
      - db
    environment:
      - APP_ENV=production
      - DB_HOST=db
      - DB_NAME=koperasi
      - DB_USER=root
      - DB_PASS=password
      - BASE_URL=https://yourdomain.com

  db:
    image: mysql:8.0
    environment:
      MYSQL_ROOT_PASSWORD: ${DB_ROOT_PASSWORD}
      MYSQL_DATABASE: koperasi
    volumes:
      - mysql_data:/var/lib/mysql

volumes:
  mysql_data:
```

## Security Features

### Development Environment (HTTP)
1. **Input Validation** - Filter semua input user
2. **SQL Injection Prevention** - Gunakan prepared statements
3. **XSS Protection** - Escape output
4. **CSRF Protection** - Token untuk form submission
5. **Session Security** - Secure session configuration
6. **Password Hashing** - Bcrypt untuk password
7. **API Rate Limiting** - Batasi request per menit
8. **Environment-based Security** - HTTP untuk development, HTTPS untuk production

### Production Environment (HTTPS)
1. **HTTPS Enforcement** - SSL certificate mandatory
2. **HSTS Headers** - Force HTTPS connections
3. **Secure Cookies** - HttpOnly + Secure flags
4. **CORS Configuration** - Restrict cross-origin requests
5. **Security Headers** - X-Frame-Options, X-Content-Type-Options

## Performance Optimization

1. **Database Indexing** - Index untuk foreign keys
2. **Query Optimization** - Efficient SQL queries
3. **Caching** - Redis untuk frequent data
4. **Asset Minification** - Compress CSS/JS
5. **Lazy Loading** - Load data saat dibutuhkan
6. **Pagination** - Limit data per page

## Testing Strategy

1. **Unit Testing** - Test individual functions
2. **Integration Testing** - Test API endpoints
3. **Browser Testing** - Test user interface
4. **Mobile Testing** - Test responsive design
5. **Load Testing** - Test performance under load