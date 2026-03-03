# Technical Requirements Lengkap Aplikasi Koperasi

## 1. Infrastructure Requirements

### Hardware Minimum
```
Development Environment:
- CPU: 2 cores
- RAM: 4GB
- Storage: 50GB SSD
- Network: Broadband internet

Production Environment:
- CPU: 4 cores minimum
- RAM: 8GB minimum
- Storage: 200GB SSD
- Network: High-speed internet with backup
- Backup Storage: 500GB cloud storage
```

### Software Stack
```
Backend:
- PHP 8.2+ with extensions:
  * pdo_mysql
  * gd
  * zip
  * curl
  * mbstring
  * xml
  * json
  * openssl
  * fileinfo

Database:
- MySQL 8.0+
- Redis (optional untuk cache)

Web Server:
- Apache 2.4+ (development)
- Nginx (production)

Containerization:
- Docker 20.10+
- Docker Compose 2.0+
```

## 2. Database Requirements

### Schema Design
```sql
-- Database: koperasi
-- Charset: utf8mb4_unicode_ci
-- Collation: utf8mb4_unicode_ci

-- Tabel Users (Authentication)
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    tenant_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('super_admin', 'admin', 'bendahara', 'pengurus', 'anggota') NOT NULL,
    status ENUM('active', 'pending', 'suspended') DEFAULT 'pending',
    email_verified_at TIMESTAMP NULL,
    last_login TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_tenant_email (tenant_id, email),
    INDEX idx_status (status)
);

-- Tabel Tenants (Data Koperasi)
CREATE TABLE tenants (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(200) NOT NULL,
    legal_number VARCHAR(50) UNIQUE NOT NULL,
    address TEXT NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL,
    website VARCHAR(100),
    established_date DATE NOT NULL,
    type ENUM('produksi', 'konsumsi', 'pemasaran', 'simpan_pinjam', 'jasa') NOT NULL,
    initial_capital DECIMAL(15,2) NOT NULL,
    status ENUM('pending', 'active', 'suspended') DEFAULT 'pending',
    registration_number VARCHAR(50) UNIQUE,
    verified_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_status (status),
    INDEX idx_legal_number (legal_number)
);

-- Tabel Anggota
CREATE TABLE members (
    id INT PRIMARY KEY AUTO_INCREMENT,
    tenant_id INT NOT NULL,
    member_number VARCHAR(20) NOT NULL,
    name VARCHAR(100) NOT NULL,
    nik VARCHAR(16) UNIQUE NOT NULL,
    address TEXT NOT NULL,
    phone VARCHAR(15) NOT NULL,
    email VARCHAR(100),
    birth_date DATE,
    join_date DATE NOT NULL,
    status ENUM('active', 'inactive', 'resigned') DEFAULT 'active',
    photo VARCHAR(255),
    ktp_document VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (tenant_id) REFERENCES tenants(id) ON DELETE CASCADE,
    UNIQUE KEY uk_tenant_member (tenant_id, member_number),
    INDEX idx_nik (nik),
    INDEX idx_status (status)
);

-- Tabel Simpanan
CREATE TABLE savings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    tenant_id INT NOT NULL,
    member_id INT NOT NULL,
    type ENUM('pokok', 'wajib', 'sukarela', 'berjangka') NOT NULL,
    amount DECIMAL(15,2) NOT NULL,
    date DATE NOT NULL,
    description TEXT,
    proof_document VARCHAR(255),
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (tenant_id) REFERENCES tenants(id) ON DELETE CASCADE,
    FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id),
    INDEX idx_member_date (member_id, date),
    INDEX idx_tenant_type (tenant_id, type)
);

-- Tabel Pinjaman
CREATE TABLE loans (
    id INT PRIMARY KEY AUTO_INCREMENT,
    tenant_id INT NOT NULL,
    member_id INT NOT NULL,
    loan_number VARCHAR(20) NOT NULL,
    amount DECIMAL(15,2) NOT NULL,
    interest_rate DECIMAL(5,2) NOT NULL,
    tenure INT NOT NULL,
    purpose TEXT,
    application_date DATE NOT NULL,
    approval_date DATE,
    disbursement_date DATE,
    due_date DATE,
    status ENUM('pending', 'approved', 'disbursed', 'active', 'completed', 'rejected') DEFAULT 'pending',
    approved_by INT,
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (tenant_id) REFERENCES tenants(id) ON DELETE CASCADE,
    FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE,
    FOREIGN KEY (approved_by) REFERENCES users(id),
    FOREIGN KEY (created_by) REFERENCES users(id),
    UNIQUE KEY uk_tenant_loan (tenant_id, loan_number),
    INDEX idx_member_status (member_id, status),
    INDEX idx_due_date (due_date)
);

-- Tabel Angsuran
CREATE TABLE installments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    loan_id INT NOT NULL,
    installment_number INT NOT NULL,
    principal_amount DECIMAL(15,2) NOT NULL,
    interest_amount DECIMAL(15,2) NOT NULL,
    total_amount DECIMAL(15,2) NOT NULL,
    due_date DATE NOT NULL,
    paid_date DATE,
    late_fee DECIMAL(15,2) DEFAULT 0,
    status ENUM('pending', 'paid', 'late') DEFAULT 'pending',
    payment_method ENUM('cash', 'transfer', 'salary_deduction'),
    received_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (loan_id) REFERENCES loans(id) ON DELETE CASCADE,
    FOREIGN KEY (received_by) REFERENCES users(id),
    INDEX idx_loan_due (loan_id, due_date),
    INDEX idx_status (status)
);

-- Tabel Jurnal Akuntansi
CREATE TABLE journal_entries (
    id INT PRIMARY KEY AUTO_INCREMENT,
    tenant_id INT NOT NULL,
    transaction_number VARCHAR(20) NOT NULL,
    date DATE NOT NULL,
    account_code VARCHAR(10) NOT NULL,
    account_name VARCHAR(100) NOT NULL,
    description TEXT,
    debit DECIMAL(15,2) DEFAULT 0,
    credit DECIMAL(15,2) DEFAULT 0,
    balance DECIMAL(15,2),
    reference_type ENUM('savings', 'loan', 'expense', 'income', 'other'),
    reference_id INT,
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (tenant_id) REFERENCES tenants(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id),
    INDEX idx_tenant_date (tenant_id, date),
    INDEX idx_transaction (transaction_number),
    INDEX idx_reference (reference_type, reference_id)
);

-- Tabel Sessions
CREATE TABLE sessions (
    id VARCHAR(128) PRIMARY KEY,
    user_id INT NOT NULL,
    ip_address VARCHAR(45),
    user_agent TEXT,
    payload TEXT NOT NULL,
    last_activity INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_activity (user_id, last_activity)
);

-- Tabel Audit Logs
CREATE TABLE audit_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    tenant_id INT,
    user_id INT,
    action VARCHAR(100) NOT NULL,
    resource_type VARCHAR(50),
    resource_id INT,
    old_values JSON,
    new_values JSON,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (tenant_id) REFERENCES tenants(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id),
    INDEX idx_tenant_user (tenant_id, user_id),
    INDEX idx_action (action),
    INDEX idx_created (created_at)
);

-- Tabel Settings
CREATE TABLE settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    tenant_id INT NOT NULL,
    key_name VARCHAR(100) NOT NULL,
    value TEXT,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (tenant_id) REFERENCES tenants(id) ON DELETE CASCADE,
    UNIQUE KEY uk_tenant_key (tenant_id, key_name)
);
```

## 3. Backend Requirements

### MVC Structure Requirements
```php
// Controllers Requirements
/app/Controllers/
├── AuthController.php
│   ├── login() - POST /auth/login
│   ├── logout() - POST /auth/logout
│   ├── register() - POST /auth/register
│   ├── verifyEmail() - GET /auth/verify/{token}
│   └── forgotPassword() - POST /auth/forgot-password
│
├── DashboardController.php
│   ├── index() - GET /dashboard
│   ├── stats() - GET /dashboard/stats
│   └── recentActivities() - GET /dashboard/activities
│
├── TenantController.php
│   ├── index() - GET /tenants
│   ├── create() - GET /tenants/create
│   ├── store() - POST /tenants
│   ├── show() - GET /tenants/{id}
│   ├── edit() - GET /tenants/{id}/edit
│   ├── update() - PUT /tenants/{id}
│   └── destroy() - DELETE /tenants/{id}
│
├── MemberController.php
│   ├── index() - GET /members
│   ├── create() - GET /members/create
│   ├── store() - POST /members
│   ├── show() - GET /members/{id}
│   ├── edit() - GET /members/{id}/edit
│   ├── update() - PUT /members/{id}
│   ├── destroy() - DELETE /members/{id}
│   ├── export() - GET /members/export
│   └── import() - POST /members/import
│
├── SavingsController.php
│   ├── index() - GET /savings
│   ├── create() - GET /savings/create
│   ├── store() - POST /savings
│   ├── show() - GET /savings/{id}
│   ├── balance() - GET /savings/balance/{member_id}
│   └── report() - GET /savings/report
│
├── LoanController.php
│   ├── index() - GET /loans
│   ├── create() - GET /loans/create
│   ├── store() - POST /loans
│   ├── show() - GET /loans/{id}
│   ├── approve() - PUT /loans/{id}/approve
│   ├── reject() - PUT /loans/{id}/reject
│   ├── disburse() - PUT /loans/{id}/disburse
│   └── schedule() - GET /loans/{id}/schedule
│
├── InstallmentController.php
│   ├── index() - GET /installments
│   ├── pay() - POST /installments/{id}/pay
│   ├── receipt() - GET /installments/{id}/receipt
│   └── reminder() - GET /installments/reminder
│
├── AccountingController.php
│   ├── journal() - GET /accounting/journal
│   ├── createJournal() - POST /accounting/journal
│   ├── ledger() - GET /accounting/ledger
│   ├── trialBalance() - GET /accounting/trial-balance
│   ├── incomeStatement() - GET /accounting/income-statement
│   ├── balanceSheet() - GET /accounting/balance-sheet
│   └── cashFlow() - GET /accounting/cash-flow
│
├── ReportController.php
│   ├── members() - GET /reports/members
│   ├── savings() - GET /reports/savings
│   ├── loans() - GET /reports/loans
│   ├── financial() - GET /reports/financial
│   └── annual() - GET /reports/annual
│
└── Api/
    ├── AuthApiController.php
    ├── MemberApiController.php
    ├── SavingsApiController.php
    └── LoanApiController.php

// Models Requirements
/app/Models/
├── User.php
├── Tenant.php
├── Member.php
├── Savings.php
├── Loan.php
├── Installment.php
├── JournalEntry.php
├── AuditLog.php
└── Setting.php

// Libraries/Services
/app/Libraries/
├── AuthService.php
├── EmailService.php
├── PDFService.php
├── ExcelService.php
├── ValidationService.php
├── CalculationService.php
└── NotificationService.php
```

### Validation Requirements
```php
// Form Validation Rules
$tenantRules = [
    'name' => 'required|string|max:200|unique:tenants',
    'legal_number' => 'required|string|max:50|unique:tenants',
    'address' => 'required|string',
    'phone' => 'required|string|max:20',
    'email' => 'required|email|max:100|unique:tenants',
    'established_date' => 'required|date',
    'type' => 'required|in:produksi,konsumsi,pemasaran,simpan_pinjam,jasa',
    'initial_capital' => 'required|numeric|min:0',
    'admin_name' => 'required|string|max:100',
    'admin_email' => 'required|email|max:100|unique:users,email',
    'admin_password' => 'required|string|min:8|confirmed'
];

$memberRules = [
    'name' => 'required|string|max:100',
    'nik' => 'required|string|size:16|unique:members,nik',
    'address' => 'required|string',
    'phone' => 'required|string|max:15',
    'email' => 'nullable|email|max:100',
    'birth_date' => 'nullable|date',
    'join_date' => 'required|date'
];

$savingsRules = [
    'member_id' => 'required|exists:members,id',
    'type' => 'required|in:pokok,wajib,sukarela,berjangka',
    'amount' => 'required|numeric|min:10000',
    'date' => 'required|date',
    'description' => 'nullable|string'
];

$loanRules = [
    'member_id' => 'required|exists:members,id',
    'amount' => 'required|numeric|min:100000',
    'interest_rate' => 'required|numeric|min:0|max:100',
    'tenure' => 'required|integer|min:1|max:60',
    'purpose' => 'required|string',
    'application_date' => 'required|date'
];
```

## 4. Frontend Requirements

### HTML Structure
```html
<!-- Base Template Requirements -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koperasi Digital - Dashboard</title>
    
    <!-- CSS Requirements -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="/assets/css/custom.css" rel="stylesheet">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="/assets/images/favicon.ico">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <!-- Navigation content -->
    </nav>
    
    <!-- Main Content -->
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block bg-light sidebar">
                <!-- Sidebar menu -->
            </nav>
            
            <!-- Main Content Area -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <!-- Dynamic content -->
            </main>
        </div>
    </div>
    
    <!-- JavaScript Requirements -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.0/dist/sweetalert2.all.min.js"></script>
    <script src="/assets/js/custom.js"></script>
</body>
</html>
```

### JavaScript Requirements
```javascript
// Core JavaScript Functions
class KoperasiApp {
    constructor() {
        this.baseURL = window.location.origin;
        this.csrfToken = $('meta[name="csrf-token"]').attr('content');
        this.init();
    }
    
    init() {
        this.setupAjax();
        this.setupEventListeners();
        this.setupTooltips();
        this.setupModals();
    }
    
    setupAjax() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': this.csrfToken
            },
            beforeSend: function() {
                // Show loading
                this.showLoading();
            }.bind(this),
            complete: function() {
                // Hide loading
                this.hideLoading();
            }.bind(this),
            error: function(xhr) {
                this.handleAjaxError(xhr);
            }.bind(this)
        });
    }
    
    // Authentication Functions
    login(formData) {
        return $.ajax({
            url: '/auth/login',
            type: 'POST',
            data: formData,
            dataType: 'json'
        });
    }
    
    logout() {
        return $.ajax({
            url: '/auth/logout',
            type: 'POST',
            dataType: 'json'
        });
    }
    
    // Member Management
    getMembers(filters = {}) {
        return $.ajax({
            url: '/api/members',
            type: 'GET',
            data: filters,
            dataType: 'json'
        });
    }
    
    saveMember(formData) {
        return $.ajax({
            url: '/api/members',
            type: 'POST',
            data: formData,
            dataType: 'json',
            processData: false,
            contentType: false
        });
    }
    
    // Savings Management
    getSavings(memberId) {
        return $.ajax({
            url: `/api/savings/member/${memberId}`,
            type: 'GET',
            dataType: 'json'
        });
    }
    
    addSavings(formData) {
        return $.ajax({
            url: '/api/savings',
            type: 'POST',
            data: formData,
            dataType: 'json'
        });
    }
    
    // Loan Management
    getLoans(filters = {}) {
        return $.ajax({
            url: '/api/loans',
            type: 'GET',
            data: filters,
            dataType: 'json'
        });
    }
    
    applyLoan(formData) {
        return $.ajax({
            url: '/api/loans',
            type: 'POST',
            data: formData,
            dataType: 'json'
        });
    }
    
    approveLoan(loanId) {
        return $.ajax({
            url: `/api/loans/${loanId}/approve`,
            type: 'PUT',
            dataType: 'json'
        });
    }
    
    // Utility Functions
    showLoading() {
        Swal.fire({
            title: 'Loading...',
            html: 'Please wait...',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
    }
    
    hideLoading() {
        Swal.close();
    }
    
    handleAjaxError(xhr) {
        let message = 'Terjadi kesalahan. Silakan coba lagi.';
        
        if (xhr.responseJSON) {
            if (xhr.responseJSON.message) {
                message = xhr.responseJSON.message;
            } else if (xhr.responseJSON.errors) {
                message = Object.values(xhr.responseJSON.errors).join('<br>');
            }
        }
        
        Swal.fire('Error', message, 'error');
    }
    
    showSuccess(message) {
        Swal.fire('Success', message, 'success');
    }
    
    confirmAction(message, callback) {
        Swal.fire({
            title: 'Konfirmasi',
            text: message,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                callback();
            }
        });
    }
    
    formatCurrency(amount) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR'
        }).format(amount);
    }
    
    formatDate(date) {
        return new Date(date).toLocaleDateString('id-ID');
    }
}

// Initialize App
const app = new KoperasiApp();
```

### CSS Requirements
```css
/* Custom CSS Variables */
:root {
    --primary-color: #007bff;
    --secondary-color: #6c757d;
    --success-color: #28a745;
    --danger-color: #dc3545;
    --warning-color: #ffc107;
    --info-color: #17a2b8;
    --light-color: #f8f9fa;
    --dark-color: #343a40;
}

/* Responsive Design */
@media (max-width: 576px) {
    .sidebar {
        transform: translateX(-100%);
        transition: transform 0.3s ease;
    }
    
    .sidebar.show {
        transform: translateX(0);
    }
    
    .main-content {
        margin-left: 0 !important;
    }
}

@media (min-width: 768px) {
    .sidebar {
        position: fixed;
        top: 0;
        left: 0;
        height: 100vh;
        z-index: 100;
    }
    
    .main-content {
        margin-left: 250px;
    }
}

/* Form Styles */
.form-control:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}

/* Table Styles */
.table-hover tbody tr:hover {
    background-color: rgba(0, 123, 255, 0.05);
}

/* Card Styles */
.card {
    border: none;
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
}

.card-header {
    background-color: var(--light-color);
    border-bottom: 1px solid rgba(0, 0, 0, 0.125);
}

/* Button Styles */
.btn-primary {
    background-color: var(--primary-color);
    border-color: var(--primary-color);
}

.btn-primary:hover {
    background-color: #0056b3;
    border-color: #0056b3;
}

/* Loading Animation */
.loading {
    opacity: 0.6;
    pointer-events: none;
}

/* Print Styles */
@media print {
    .no-print {
        display: none !important;
    }
    
    .print-only {
        display: block !important;
    }
}
```

## 5. API Requirements

### RESTful API Endpoints
```php
// Authentication API
POST /api/auth/login
POST /api/auth/logout
POST /api/auth/register
GET /api/auth/profile
POST /api/auth/refresh

// Tenant API
GET /api/tenants
POST /api/tenants
GET /api/tenants/{id}
PUT /api/tenants/{id}
DELETE /api/tenants/{id}

// Member API
GET /api/members
POST /api/members
GET /api/members/{id}
PUT /api/members/{id}
DELETE /api/members/{id}
GET /api/members/{id}/savings
GET /api/members/{id}/loans
POST /api/members/import
GET /api/members/export

// Savings API
GET /api/savings
POST /api/savings
GET /api/savings/{id}
PUT /api/savings/{id}
DELETE /api/savings/{id}
GET /api/savings/balance/{member_id}
GET /api/savings/report

// Loan API
GET /api/loans
POST /api/loans
GET /api/loans/{id}
PUT /api/loans/{id}
DELETE /api/loans/{id}
PUT /api/loans/{id}/approve
PUT /api/loans/{id}/reject
PUT /api/loans/{id}/disburse
GET /api/loans/{id}/schedule

// Installment API
GET /api/installments
POST /api/installments/{id}/pay
GET /api/installments/{id}/receipt
GET /api/installments/reminder

// Accounting API
GET /api/accounting/journal
POST /api/accounting/journal
GET /api/accounting/ledger
GET /api/accounting/trial-balance
GET /api/accounting/income-statement
GET /api/accounting/balance-sheet
GET /api/accounting/cash-flow

// Report API
GET /api/reports/members
GET /api/reports/savings
GET /api/reports/loans
GET /api/reports/financial
GET /api/reports/annual
```

### Response Format Standards
```json
{
  "success": true,
  "message": "Data retrieved successfully",
  "data": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com"
  },
  "meta": {
    "pagination": {
      "current_page": 1,
      "per_page": 10,
      "total": 100,
      "last_page": 10
    },
    "timestamp": "2024-01-01T12:00:00Z"
  }
}

// Error Response
{
  "success": false,
  "message": "Validation failed",
  "errors": {
    "name": ["Name is required"],
    "email": ["Email is invalid"]
  },
  "meta": {
    "timestamp": "2024-01-01T12:00:00Z"
  }
}
```

## 6. Security Requirements

### Authentication & Authorization
```php
// Middleware Requirements
- AuthenticationMiddleware: Verify user session
- TenantMiddleware: Verify tenant access
- RoleMiddleware: Check user permissions
- CSRFMiddleware: Protect against CSRF attacks
- RateLimitMiddleware: Limit API requests

// Security Features
- Password hashing with bcrypt (cost 12)
- Session timeout after 30 minutes
- Multi-device session tracking
- IP-based access logging
- Encrypted sensitive data (AES-256)
- SQL injection prevention with prepared statements
- XSS protection with output escaping
- File upload validation and scanning
```

### Data Validation Requirements
```php
// Input Validation
- All user inputs must be validated
- File uploads: max 5MB, allowed types only
- Email verification required for registration
- Phone number format validation
- NIK validation (16 digits, Luhn algorithm)
- Currency format validation
- Date range validation

// Output Escaping
- All output must be HTML escaped
- JSON responses must be properly encoded
- File downloads must be secured
- Database queries must use parameter binding
```

## 7. Performance Requirements

### Database Optimization
```sql
-- Index Requirements
CREATE INDEX idx_members_tenant_status ON members(tenant_id, status);
CREATE INDEX idx_savings_member_date ON savings(member_id, date);
CREATE INDEX idx_loans_member_status ON loans(member_id, status);
CREATE INDEX idx_installments_due_date ON installments(due_date, status);
CREATE INDEX idx_journal_tenant_date ON journal_entries(tenant_id, date);

-- Query Optimization
- Use LIMIT for large datasets
- Implement pagination for all list views
- Cache frequently accessed data
- Optimize JOIN queries
- Use EXPLAIN to analyze slow queries
```

### Caching Strategy
```php
// Cache Requirements
- Redis for session storage
- File cache for configuration
- Database query cache for reports
- CDN for static assets
- Browser caching with proper headers
- Cache invalidation on data updates
```

## 8. File Storage Requirements

### Document Management
```php
// Upload Requirements
- Max file size: 5MB per file
- Allowed types: PDF, JPG, PNG, DOC, DOCX
- Secure file naming with timestamps
- Virus scanning for uploads
- Cloud storage integration (AWS S3)
- Local backup storage
- File compression for images
- Thumbnail generation for images

// Directory Structure
/uploads/
  /tenants/
    /{tenant_id}/
      /documents/
      /photos/
      /ktp/
      /reports/
  /temp/
  /backups/
```

## 9. Email Requirements

### Email Service Configuration
```php
// Email Templates
- Registration confirmation
- Email verification
- Password reset
- Monthly statements
- Loan reminders
- Meeting notifications
- Annual reports

// Email Settings
- SMTP configuration
- Queue system for bulk emails
- Email template management
- Attachment support
- Delivery tracking
- Bounce handling
```

## 10. Reporting Requirements

### Report Generation
```php
// Report Types
- Member reports (PDF/Excel)
- Savings statements (PDF)
- Loan portfolios (Excel)
- Financial statements (PDF)
- Annual reports (PDF)
- Custom reports (Excel)

// Report Features
- Date range filtering
- Data export options
- Chart generation
- Custom formatting
- Scheduled reports
- Email delivery
```

## 11. Mobile Requirements

### Responsive Design
```css
/* Mobile Breakpoints */
- Small phones: 320px - 575px
- Large phones: 576px - 767px
- Tablets: 768px - 991px
- Desktop: 992px - 1199px
- Large desktop: 1200px+

/* Mobile Features */
- Touch-friendly buttons (min 44px)
- Swipe gestures for navigation
- Pull-to-refresh functionality
- Offline capability with service workers
- Push notifications support
- Camera integration for document upload
```

## 12. Testing Requirements

### Test Coverage
```php
// Unit Tests
- Model validation tests
- Service function tests
- Utility function tests
- API endpoint tests

// Integration Tests
- Database operations
- Email sending
- File uploads
- API authentication

// Browser Tests
- Form submissions
- User workflows
- Responsive design
- Cross-browser compatibility

// Performance Tests
- Load testing with multiple users
- Database query performance
- API response times
- Memory usage monitoring
```

## 13. Deployment Requirements

### Production Deployment
```yaml
# Docker Production Configuration
version: '3.8'
services:
  app:
    image: koperasi:latest
    restart: always
    ports:
      - "80:80"
      - "443:443"
    volumes:
      - ./ssl:/etc/ssl/certs
      - ./uploads:/var/www/html/uploads
    environment:
      - APP_ENV=production
      - APP_DEBUG=false
      - DB_HOST=db
      - REDIS_HOST=redis

  db:
    image: mysql:8.0
    restart: always
    environment:
      MYSQL_ROOT_PASSWORD: ${DB_ROOT_PASSWORD}
    volumes:
      - mysql_data:/var/lib/mysql
      - ./backups:/backups

  redis:
    image: redis:7-alpine
    restart: always

  nginx:
    image: nginx:alpine
    restart: always
    ports:
      - "80:80"
      - "443:443"
    volumes:
      - ./nginx.conf:/etc/nginx/nginx.conf
      - ./ssl:/etc/ssl/certs
```

### Monitoring & Logging
```php
// Logging Requirements
- Application logs (daily rotation)
- Error logs with stack traces
- Access logs with IP tracking
- Performance metrics
- Database query logs
- API request/response logs

// Monitoring
- Server health monitoring
- Database performance monitoring
- Application uptime monitoring
- Error rate monitoring
- User activity monitoring
```

## 14. Backup Requirements

### Data Backup Strategy
```bash
# Daily Backup Script
#!/bin/bash
DATE=$(date +%Y%m%d)
BACKUP_DIR="/backups"

# Database Backup
mysqldump -u root -p$DB_PASS koperasi > $BACKUP_DIR/db_$DATE.sql

# File Backup
tar -czf $BACKUP_DIR/files_$DATE.tar.gz /var/www/html/uploads

# Upload to Cloud Storage
aws s3 cp $BACKUP_DIR/db_$DATE.sql s3://koperasi-backups/
aws s3 cp $BACKUP_DIR/files_$DATE.tar.gz s3://koperasi-backups/

# Cleanup Old Backups (30 days)
find $BACKUP_DIR -name "*.sql" -mtime +30 -delete
find $BACKUP_DIR -name "*.tar.gz" -mtime +30 -delete
```

## 15. Compliance Requirements

### Legal Compliance
```php
// Data Protection
- GDPR-like data handling
- User consent management
- Data retention policies
- Right to be forgotten
- Data breach notification
- Privacy policy compliance

// Financial Compliance
- Audit trail for all transactions
- Financial report generation
- Tax calculation support
- Regulatory reporting
- Data encryption at rest and in transit
```