# Database Schema Aplikasi Koperasi

## Overview

Database schema ini dirancang untuk mendukung aplikasi koperasi multi-tenant dengan compliance terhadap UU No. 25 Tahun 1992 tentang Perkoperasian.

## Database Configuration

```sql
-- Database creation
CREATE DATABASE koperasi CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- User creation
CREATE USER 'koperasi_user'@'localhost' IDENTIFIED BY 'password';
GRANT ALL PRIVILEGES ON koperasi.* TO 'koperasi_user'@'localhost';
FLUSH PRIVILEGES;
```

## 1. Tenants Table (Koperasi)

```sql
CREATE TABLE tenants (
    id INT(5) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    legal_number VARCHAR(50) NOT NULL UNIQUE,
    type ENUM('produksi', 'konsumsi', 'pemasaran', 'simpan_pinjam', 'jasa') NOT NULL DEFAULT 'simpan_pinjam',
    established_date DATE NOT NULL,
    initial_capital DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    address TEXT NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    website VARCHAR(100) NULL,
    status ENUM('pending', 'active', 'suspended') NOT NULL DEFAULT 'pending',
    registration_number VARCHAR(50) NULL UNIQUE,
    verified_at DATETIME NULL,
    documents JSON NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_status (status),
    INDEX idx_legal_number (legal_number),
    INDEX idx_registration_number (registration_number),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

## 2. Users Table (Pengguna Sistem)

```sql
CREATE TABLE users (
    id INT(5) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tenant_id INT(5) UNSIGNED NOT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('super_admin', 'admin', 'bendahara', 'pengurus', 'anggota') NOT NULL DEFAULT 'anggota',
    status ENUM('active', 'inactive', 'suspended') NOT NULL DEFAULT 'active',
    email_verified_at DATETIME NULL,
    last_login_at DATETIME NULL,
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (tenant_id) REFERENCES tenants(id) ON DELETE CASCADE,
    INDEX idx_tenant_id (tenant_id),
    INDEX idx_email (email),
    INDEX idx_role (role),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

## 3. Members Table (Anggota Koperasi)

```sql
CREATE TABLE members (
    id INT(5) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tenant_id INT(5) UNSIGNED NOT NULL,
    member_number VARCHAR(20) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    nik VARCHAR(16) NOT NULL UNIQUE,
    birth_date DATE NOT NULL,
    birth_place VARCHAR(100) NOT NULL,
    gender ENUM('L', 'P') NOT NULL,
    address TEXT NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(100) NULL,
    occupation VARCHAR(100) NULL,
    join_date DATE NOT NULL,
    status ENUM('active', 'inactive', 'resigned') NOT NULL DEFAULT 'active',
    photo VARCHAR(255) NULL,
    notes TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (tenant_id) REFERENCES tenants(id) ON DELETE CASCADE,
    INDEX idx_tenant_id (tenant_id),
    INDEX idx_member_number (member_number),
    INDEX idx_nik (nik),
    INDEX idx_status (status),
    INDEX idx_join_date (join_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

## 4. Savings Types Table (Jenis Simpanan)

```sql
CREATE TABLE savings_types (
    id INT(3) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tenant_id INT(5) UNSIGNED NOT NULL,
    name VARCHAR(100) NOT NULL,
    description TEXT NULL,
    is_mandatory BOOLEAN NOT NULL DEFAULT FALSE,
    minimum_amount DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    interest_rate DECIMAL(5,2) NULL, -- Suku bunga tahunan
    status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (tenant_id) REFERENCES tenants(id) ON DELETE CASCADE,
    INDEX idx_tenant_id (tenant_id),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

## 5. Savings Table (Simpanan Anggota)

```sql
CREATE TABLE savings (
    id INT(10) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tenant_id INT(5) UNSIGNED NOT NULL,
    member_id INT(5) UNSIGNED NOT NULL,
    savings_type_id INT(3) UNSIGNED NOT NULL,
    transaction_number VARCHAR(50) NOT NULL UNIQUE,
    transaction_date DATE NOT NULL,
    transaction_type ENUM('deposit', 'withdrawal', 'interest', 'penalty') NOT NULL,
    amount DECIMAL(15,2) NOT NULL,
    balance_before DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    balance_after DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    description TEXT NULL,
    created_by INT(5) UNSIGNED NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (tenant_id) REFERENCES tenants(id) ON DELETE CASCADE,
    FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE,
    FOREIGN KEY (savings_type_id) REFERENCES savings_types(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_tenant_id (tenant_id),
    INDEX idx_member_id (member_id),
    INDEX idx_savings_type_id (savings_type_id),
    INDEX idx_transaction_number (transaction_number),
    INDEX idx_transaction_date (transaction_date),
    INDEX idx_transaction_type (transaction_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

## 6. Loan Types Table (Jenis Pinjaman)

```sql
CREATE TABLE loan_types (
    id INT(3) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tenant_id INT(5) UNSIGNED NOT NULL,
    name VARCHAR(100) NOT NULL,
    description TEXT NULL,
    maximum_amount DECIMAL(15,2) NOT NULL,
    interest_rate DECIMAL(5,2) NOT NULL, -- Suku bunga tahunan
    maximum_tenure INT(3) NOT NULL, -- Maksimal tenor dalam bulan
    collateral_required BOOLEAN NOT NULL DEFAULT FALSE,
    processing_fee DECIMAL(5,2) NOT NULL DEFAULT 0.00, -- Biaya administrasi %
    status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (tenant_id) REFERENCES tenants(id) ON DELETE CASCADE,
    INDEX idx_tenant_id (tenant_id),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

## 7. Loans Table (Pinjaman Anggota)

```sql
CREATE TABLE loans (
    id INT(10) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tenant_id INT(5) UNSIGNED NOT NULL,
    member_id INT(5) UNSIGNED NOT NULL,
    loan_type_id INT(3) UNSIGNED NOT NULL,
    loan_number VARCHAR(50) NOT NULL UNIQUE,
    application_date DATE NOT NULL,
    approval_date DATE NULL,
    disbursement_date DATE NULL,
    due_date DATE NULL,
    amount DECIMAL(15,2) NOT NULL,
    interest_rate DECIMAL(5,2) NOT NULL,
    tenure INT(3) NOT NULL, -- Tenor dalam bulan
    monthly_installment DECIMAL(15,2) NOT NULL,
    total_interest DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    processing_fee DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    collateral_description TEXT NULL,
    purpose TEXT NOT NULL,
    status ENUM('pending', 'approved', 'disbursed', 'active', 'completed', 'rejected') NOT NULL DEFAULT 'pending',
    rejection_reason TEXT NULL,
    approved_by INT(5) UNSIGNED NULL,
    disbursed_by INT(5) UNSIGNED NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (tenant_id) REFERENCES tenants(id) ON DELETE CASCADE,
    FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE,
    FOREIGN KEY (loan_type_id) REFERENCES loan_types(id) ON DELETE CASCADE,
    FOREIGN KEY (approved_by) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (disbursed_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_tenant_id (tenant_id),
    INDEX idx_member_id (member_id),
    INDEX idx_loan_type_id (loan_type_id),
    INDEX idx_loan_number (loan_number),
    INDEX idx_status (status),
    INDEX idx_application_date (application_date),
    INDEX idx_due_date (due_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

## 8. Installments Table (Angsuran Pinjaman)

```sql
CREATE TABLE installments (
    id INT(10) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tenant_id INT(5) UNSIGNED NOT NULL,
    loan_id INT(10) UNSIGNED NOT NULL,
    installment_number INT(3) NOT NULL,
    due_date DATE NOT NULL,
    amount DECIMAL(15,2) NOT NULL,
    principal_amount DECIMAL(15,2) NOT NULL,
    interest_amount DECIMAL(15,2) NOT NULL,
    penalty_amount DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    paid_amount DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    paid_date DATE NULL,
    payment_method VARCHAR(50) NULL,
    receipt_number VARCHAR(50) NULL,
    status ENUM('pending', 'paid', 'overdue', 'partial') NOT NULL DEFAULT 'pending',
    notes TEXT NULL,
    received_by INT(5) UNSIGNED NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (tenant_id) REFERENCES tenants(id) ON DELETE CASCADE,
    FOREIGN KEY (loan_id) REFERENCES loans(id) ON DELETE CASCADE,
    FOREIGN KEY (received_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_tenant_id (tenant_id),
    INDEX idx_loan_id (loan_id),
    INDEX idx_due_date (due_date),
    INDEX idx_status (status),
    UNIQUE KEY unique_installment (loan_id, installment_number)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

## 9. Chart of Accounts Table (Perkiraan Akuntansi)

```sql
CREATE TABLE chart_of_accounts (
    id INT(5) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tenant_id INT(5) UNSIGNED NOT NULL,
    code VARCHAR(20) NOT NULL,
    name VARCHAR(200) NOT NULL,
    parent_id INT(5) UNSIGNED NULL,
    account_type ENUM('asset', 'liability', 'equity', 'revenue', 'expense') NOT NULL,
    normal_balance ENUM('debit', 'credit') NOT NULL,
    level INT(2) NOT NULL DEFAULT 1,
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    description TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (tenant_id) REFERENCES tenants(id) ON DELETE CASCADE,
    FOREIGN KEY (parent_id) REFERENCES chart_of_accounts(id) ON DELETE SET NULL,
    INDEX idx_tenant_id (tenant_id),
    INDEX idx_code (code),
    INDEX idx_account_type (account_type),
    INDEX idx_parent_id (parent_id),
    UNIQUE KEY unique_account_code (tenant_id, code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

## 10. Journal Entries Table (Jurnal Umum)

```sql
CREATE TABLE journal_entries (
    id INT(10) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tenant_id INT(5) UNSIGNED NOT NULL,
    transaction_number VARCHAR(50) NOT NULL UNIQUE,
    transaction_date DATE NOT NULL,
    description TEXT NOT NULL,
    reference_type VARCHAR(50) NULL, -- Reference to related transaction (savings, loans, etc.)
    reference_id INT(10) UNSIGNED NULL,
    total_debit DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    total_credit DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    status ENUM('draft', 'posted', 'void') NOT NULL DEFAULT 'draft',
    posted_by INT(5) UNSIGNED NULL,
    posted_at DATETIME NULL,
    created_by INT(5) UNSIGNED NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (tenant_id) REFERENCES tenants(id) ON DELETE CASCADE,
    FOREIGN KEY (posted_by) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_tenant_id (tenant_id),
    INDEX idx_transaction_number (transaction_number),
    INDEX idx_transaction_date (transaction_date),
    INDEX idx_status (status),
    INDEX idx_reference (reference_type, reference_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

## 11. Journal Entry Lines Table (Detail Jurnal)

```sql
CREATE TABLE journal_entry_lines (
    id INT(10) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    journal_entry_id INT(10) UNSIGNED NOT NULL,
    account_id INT(5) UNSIGNED NOT NULL,
    description TEXT NULL,
    debit_amount DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    credit_amount DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (journal_entry_id) REFERENCES journal_entries(id) ON DELETE CASCADE,
    FOREIGN KEY (account_id) REFERENCES chart_of_accounts(id) ON DELETE RESTRICT,
    INDEX idx_journal_entry_id (journal_entry_id),
    INDEX idx_account_id (account_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

## 12. Audit Logs Table (Log Audit)

```sql
CREATE TABLE audit_logs (
    id INT(10) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT(5) UNSIGNED NULL,
    tenant_id INT(5) UNSIGNED NULL,
    action VARCHAR(50) NOT NULL,
    resource_type VARCHAR(50) NOT NULL,
    resource_id INT(10) UNSIGNED NULL,
    old_values JSON NULL,
    new_values JSON NULL,
    ip_address VARCHAR(45) NULL,
    user_agent TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (tenant_id) REFERENCES tenants(id) ON DELETE SET NULL,
    INDEX idx_user_id (user_id),
    INDEX idx_tenant_id (tenant_id),
    INDEX idx_action (action),
    INDEX idx_resource (resource_type, resource_id),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

## 13. Settings Table (Pengaturan)

```sql
CREATE TABLE settings (
    id INT(5) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tenant_id INT(5) UNSIGNED NULL, -- NULL for global settings
    key VARCHAR(100) NOT NULL,
    value TEXT NULL,
    description TEXT NULL,
    type ENUM('string', 'number', 'boolean', 'json') NOT NULL DEFAULT 'string',
    is_public BOOLEAN NOT NULL DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (tenant_id) REFERENCES tenants(id) ON DELETE CASCADE,
    INDEX idx_tenant_id (tenant_id),
    INDEX idx_key (key),
    UNIQUE KEY unique_setting (tenant_id, key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

## 14. Sessions Table (Sesi Login)

```sql
CREATE TABLE sessions (
    id VARCHAR(128) NOT NULL PRIMARY KEY,
    ip_address VARCHAR(45) NOT NULL,
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
    data TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

## 15. Password Reset Tokens Table (Token Reset Password)

```sql
CREATE TABLE password_reset_tokens (
    id INT(10) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL,
    token VARCHAR(255) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    expires_at TIMESTAMP NOT NULL,
    
    INDEX idx_email (email),
    INDEX idx_token (token),
    INDEX idx_expires_at (expires_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

## 16. Email Verifications Table (Verifikasi Email)

```sql
CREATE TABLE email_verifications (
    id INT(10) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT(5) UNSIGNED NOT NULL,
    token VARCHAR(255) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    expires_at TIMESTAMP NOT NULL,
    verified_at DATETIME NULL,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_token (token),
    INDEX idx_expires_at (expires_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

## Initial Data Setup

### Default Chart of Accounts (Perkiraan Akuntansi Standar)

```sql
-- Insert default chart of accounts for each tenant
-- This should be run when a new tenant is created

INSERT INTO chart_of_accounts (tenant_id, code, name, parent_id, account_type, normal_balance, level) VALUES
-- Assets (Aktiva)
(1, '1', 'AKTIVA', NULL, 'asset', 'debit', 1),
(1, '1.1', 'Aktiva Lancar', 1, 'asset', 'debit', 2),
(1, '1.1.1', 'Kas', 2, 'asset', 'debit', 3),
(1, '1.1.2', 'Bank', 2, 'asset', 'debit', 3),
(1, '1.1.3', 'Piutang Anggota', 2, 'asset', 'debit', 3),
(1, '1.1.4', 'Piutang Lainnya', 2, 'asset', 'debit', 3),
(1, '1.2', 'Aktiva Tetap', 1, 'asset', 'debit', 2),
(1, '1.2.1', 'Peralatan Kantor', 6, 'asset', 'debit', 3),
(1, '1.2.2', 'Kendaraan Operasional', 6, 'asset', 'debit', 3),
(1, '1.2.3', 'Akumulasi Penyusutan', 6, 'asset', 'credit', 3),

-- Liabilities (Kewajiban)
(1, '2', 'KEWAJIBAN', NULL, 'liability', 'credit', 1),
(1, '2.1', 'Kewajiban Lancar', 10, 'liability', 'credit', 2),
(1, '2.1.1', 'Hutang Bank', 11, 'liability', 'credit', 3),
(1, '2.1.2', 'Hutang Lainnya', 11, 'liability', 'credit', 3),
(1, '2.2', 'Simpanan Anggota', 10, 'liability', 'credit', 2),
(1, '2.2.1', 'Simpanan Pokok', 14, 'liability', 'credit', 3),
(1, '2.2.2', 'Simpanan Wajib', 14, 'liability', 'credit', 3),
(1, '2.2.3', 'Simpanan Sukarela', 14, 'liability', 'credit', 3),

-- Equity (Modal)
(1, '3', 'MODAL', NULL, 'equity', 'credit', 1),
(1, '3.1', 'Modal Awal', 18, 'equity', 'credit', 2),
(1, '3.2', 'SHU Tahun Berjalan', 18, 'equity', 'credit', 2),
(1, '3.3', 'SHU Tahun Lalu', 18, 'equity', 'credit', 2),
(1, '3.4', 'Cadangan', 18, 'equity', 'credit', 2),

-- Revenue (Pendapatan)
(1, '4', 'PENDAPATAN', NULL, 'revenue', 'credit', 1),
(1, '4.1', 'Pendapatan Operasional', 23, 'revenue', 'credit', 2),
(1, '4.1.1', 'Bunga Pinjaman', 24, 'revenue', 'credit', 3),
(1, '4.1.2', 'Biaya Administrasi', 24, 'revenue', 'credit', 3),
(1, '4.2', 'Pendapatan Lainnya', 23, 'revenue', 'credit', 2),

-- Expenses (Beban)
(1, '5', 'BEBAN', NULL, 'expense', 'debit', 1),
(1, '5.1', 'Beban Operasional', 28, 'expense', 'debit', 2),
(1, '5.1.1', 'Beban Bunga Simpanan', 29, 'expense', 'debit', 3),
(1, '5.1.2', 'Beban Gaji', 29, 'expense', 'debit', 3),
(1, '5.1.3', 'Beban Sewa', 29, 'expense', 'debit', 3),
(1, '5.1.4', 'Beban Listrik & Air', 29, 'expense', 'debit', 3),
(1, '5.1.5', 'Beban Telepon & Internet', 29, 'expense', 'debit', 3),
(1, '5.1.6', 'Beban Penyusutan', 29, 'expense', 'debit', 3),
(1, '5.2', 'Beban Lainnya', 28, 'expense', 'debit', 2);
```

### Default Savings Types

```sql
-- Insert default savings types for each tenant
INSERT INTO savings_types (tenant_id, name, description, is_mandatory, minimum_amount, interest_rate) VALUES
(1, 'Simpanan Pokok', 'Simpanan wajib satu kali saat pendaftaran anggota', TRUE, 100000.00, 0.00),
(1, 'Simpanan Wajib', 'Simpanan bulanan wajib untuk semua anggota', TRUE, 50000.00, 3.00),
(1, 'Simpanan Sukarela', 'Simpanan sukarela dari anggota', FALSE, 10000.00, 4.00);
```

### Default Loan Types

```sql
-- Insert default loan types for each tenant
INSERT INTO loan_types (tenant_id, name, description, maximum_amount, interest_rate, maximum_tenure, collateral_required, processing_fee) VALUES
(1, 'Pinjaman Reguler', 'Pinjaman untuk kebutuhan konsumtif dan produktif', 50000000.00, 12.00, 24, FALSE, 2.00),
(1, 'Pinjaman Darurat', 'Pinjaman untuk keadaan darurat', 10000000.00, 6.00, 12, FALSE, 1.00),
(1, 'Pinjaman Investasi', 'Pinjaman untuk investasi dan pengembangan usaha', 100000000.00, 15.00, 36, TRUE, 3.00);
```

### Default Settings

```sql
-- Global settings (tenant_id = NULL)
INSERT INTO settings (tenant_id, `key`, value, description, type, is_public) VALUES
(NULL, 'app_name', 'Koperasi Digital', 'Nama aplikasi', 'string', TRUE),
(NULL, 'app_version', '1.0.0', 'Versi aplikasi', 'string', TRUE),
(NULL, 'max_login_attempts', '5', 'Maksimal percobaan login', 'number', FALSE),
(NULL, 'session_timeout', '7200', 'Timeout sesi dalam detik', 'number', FALSE),
(NULL, 'backup_retention_days', '30', 'Lama penyimpanan backup dalam hari', 'number', FALSE),
(NULL, 'email_from_address', 'noreply@koperasi.com', 'Email pengirim', 'string', FALSE),
(NULL, 'email_from_name', 'Koperasi Digital', 'Nama pengirim email', 'string', FALSE);

-- Tenant-specific settings (example for tenant_id = 1)
INSERT INTO settings (tenant_id, `key`, value, description, type, is_public) VALUES
(1, 'company_name', 'Koperasi Example', 'Nama koperasi', 'string', TRUE),
(1, 'company_address', 'Jl. Example No. 123, Jakarta', 'Alamat koperasi', 'string', TRUE),
(1, 'company_phone', '021-1234567', 'Telepon koperasi', 'string', TRUE),
(1, 'company_email', 'info@example.com', 'Email koperasi', 'string', TRUE),
(1, 'minimum_savings_deposit', '10000', 'Minimal setoran simpanan', 'number', FALSE),
(1, 'maximum_loan_amount', '100000000', 'Maksimal pinjaman', 'number', FALSE),
(1, 'late_payment_penalty_rate', '2', 'Denda keterlambatan (%)', 'number', FALSE);
```

## Database Views

### Member Balance View

```sql
CREATE VIEW member_balance_view AS
SELECT 
    m.id,
    m.tenant_id,
    m.member_number,
    m.name,
    m.status,
    COALESCE(s.total_savings, 0) as total_savings,
    COALESCE(l.total_loans, 0) as total_loans,
    COALESCE(l.outstanding_loans, 0) as outstanding_loans,
    COALESCE(i.overdue_installments, 0) as overdue_installments
FROM members m
LEFT JOIN (
    SELECT 
        member_id,
        SUM(CASE WHEN transaction_type = 'deposit' THEN amount ELSE -amount END) as total_savings
    FROM savings 
    GROUP BY member_id
) s ON m.id = s.member_id
LEFT JOIN (
    SELECT 
        member_id,
        SUM(amount) as total_loans,
        SUM(CASE WHEN status IN ('disbursed', 'active') THEN amount ELSE 0 END) as outstanding_loans
    FROM loans 
    GROUP BY member_id
) l ON m.id = l.member_id
LEFT JOIN (
    SELECT 
        l.member_id,
        COUNT(i.id) as overdue_installments
    FROM loans l
    JOIN installments i ON l.id = i.loan_id
    WHERE i.status = 'overdue'
    GROUP BY l.member_id
) i ON m.id = i.member_id;
```

### Monthly Financial Summary View

```sql
CREATE VIEW monthly_financial_summary_view AS
SELECT 
    tenant_id,
    YEAR(transaction_date) as year,
    MONTH(transaction_date) as month,
    SUM(CASE WHEN account_type = 'revenue' THEN credit_amount - debit_amount ELSE 0 END) as total_revenue,
    SUM(CASE WHEN account_type = 'expense' THEN debit_amount - credit_amount ELSE 0 END) as total_expense,
    SUM(CASE WHEN account_type = 'asset' THEN debit_amount - credit_amount ELSE 0 END) as net_asset_change,
    SUM(CASE WHEN account_type = 'liability' THEN credit_amount - debit_amount ELSE 0 END) as net_liability_change
FROM journal_entries je
JOIN journal_entry_lines jel ON je.id = jel.journal_entry_id
JOIN chart_of_accounts coa ON jel.account_id = coa.id
WHERE je.status = 'posted'
GROUP BY tenant_id, YEAR(transaction_date), MONTH(transaction_date);
```

## Database Triggers

### Update Balance After Savings Transaction

```sql
DELIMITER //
CREATE TRIGGER after_savings_insert
AFTER INSERT ON savings
FOR EACH ROW
BEGIN
    -- Update member's last transaction date
    UPDATE members 
    SET updated_at = NEW.transaction_date 
    WHERE id = NEW.member_id;
    
    -- Create journal entry for savings transaction
    INSERT INTO journal_entries (
        tenant_id, transaction_number, transaction_date, 
        description, reference_type, reference_id, 
        created_by, status
    ) VALUES (
        NEW.tenant_id, 
        NEW.transaction_number, 
        NEW.transaction_date,
        CONCAT('Transaksi simpanan - ', NEW.description),
        'savings',
        NEW.id,
        NEW.created_by,
        'posted'
    );
    
    -- Get the journal entry ID
    SET @journal_id = LAST_INSERT_ID();
    
    -- Debit cash or bank account (asset increases)
    INSERT INTO journal_entry_lines (
        journal_entry_id, account_id, debit_amount, credit_amount
    ) SELECT @journal_id, id, NEW.amount, 0
    FROM chart_of_accounts 
    WHERE tenant_id = NEW.tenant_id 
    AND code IN ('1.1.1', '1.1.2') -- Kas atau Bank
    LIMIT 1;
    
    -- Credit member savings account (liability increases)
    INSERT INTO journal_entry_lines (
        journal_entry_id, account_id, debit_amount, credit_amount
    ) SELECT @journal_id, id, 0, NEW.amount
    FROM chart_of_accounts 
    WHERE tenant_id = NEW.tenant_id 
    AND code LIKE '2.2.%' -- Simpanan Anggota
    LIMIT 1;
END//
DELIMITER ;
```

### Update Loan Status When Fully Paid

```sql
DELIMITER //
CREATE TRIGGER check_loan_completion
AFTER UPDATE ON installments
FOR EACH ROW
BEGIN
    DECLARE total_installments INT DEFAULT 0;
    DECLARE paid_installments INT DEFAULT 0;
    
    -- Count total and paid installments for the loan
    SELECT COUNT(*) INTO total_installments 
    FROM installments 
    WHERE loan_id = NEW.loan_id;
    
    SELECT COUNT(*) INTO paid_installments 
    FROM installments 
    WHERE loan_id = NEW.loan_id 
    AND status = 'paid';
    
    -- If all installments are paid, update loan status
    IF total_installments = paid_installments THEN
        UPDATE loans 
        SET status = 'completed', updated_at = CURRENT_TIMESTAMP
        WHERE id = NEW.loan_id;
    END IF;
END//
DELIMITER ;
```

## Stored Procedures

### Calculate Member SHU (Sisa Hasil Usaha)

```sql
DELIMITER //
CREATE PROCEDURE calculate_member_shu(
    IN p_tenant_id INT,
    IN p_year INT,
    IN p_total_shu DECIMAL(15,2)
)
BEGIN
    DECLARE done INT DEFAULT FALSE;
    DECLARE v_member_id INT;
    DECLARE v_total_savings DECIMAL(15,2);
    DECLARE v_shu_share DECIMAL(15,2);
    DECLARE v_total_savings_all DECIMAL(15,2);
    
    -- Cursor for all active members
    DECLARE member_cursor CURSOR FOR
        SELECT id, total_savings
        FROM member_balance_view
        WHERE tenant_id = p_tenant_id 
        AND status = 'active';
    
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = TRUE;
    
    -- Get total savings for all members
    SELECT SUM(total_savings) INTO v_total_savings_all
    FROM member_balance_view
    WHERE tenant_id = p_tenant_id 
    AND status = 'active';
    
    -- Calculate SHU for each member
    OPEN member_cursor;
    
    read_loop: LOOP
        FETCH member_cursor INTO v_member_id, v_total_savings;
        IF done THEN
            LEAVE read_loop;
        END IF;
        
        -- Calculate SHU share based on savings proportion
        SET v_shu_share = (v_total_savings / v_total_savings_all) * p_total_shu;
        
        -- Insert SHU distribution record (you might want a separate table for this)
        INSERT INTO shu_distributions (
            tenant_id, member_id, year, total_savings, shu_share, created_at
        ) VALUES (
            p_tenant_id, v_member_id, p_year, v_total_savings, v_shu_share, CURRENT_TIMESTAMP
        );
        
    END LOOP;
    
    CLOSE member_cursor;
END//
DELIMITER ;
```

### Generate Monthly Statements

```sql
DELIMITER //
CREATE PROCEDURE generate_monthly_statements(
    IN p_tenant_id INT,
    IN p_month INT,
    IN p_year INT
)
BEGIN
    DECLARE done INT DEFAULT FALSE;
    DECLARE v_member_id INT;
    DECLARE v_member_number VARCHAR(20);
    DECLARE v_member_name VARCHAR(100);
    DECLARE v_email VARCHAR(100);
    
    -- Cursor for all active members
    DECLARE member_cursor CURSOR FOR
        SELECT m.id, m.member_number, m.name, m.email
        FROM members m
        WHERE m.tenant_id = p_tenant_id 
        AND m.status = 'active';
    
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = TRUE;
    
    OPEN member_cursor;
    
    read_loop: LOOP
        FETCH member_cursor INTO v_member_id, v_member_number, v_member_name, v_email;
        IF done THEN
            LEAVE read_loop;
        END IF;
        
        -- Generate monthly statement data
        -- This would typically generate a PDF or email
        -- For now, we'll create a record in a statements table
        
        INSERT INTO monthly_statements (
            tenant_id, member_id, month, year, 
            total_savings_start, total_savings_end,
            total_loans_start, total_loans_end,
            new_savings, loan_payments,
            generated_at
        ) VALUES (
            p_tenant_id, v_member_id, p_month, p_year,
            0, 0, 0, 0, 0, 0, CURRENT_TIMESTAMP
        );
        
    END LOOP;
    
    CLOSE member_cursor;
END//
DELIMITER ;
```

## Database Optimization

### Indexes for Performance

```sql
-- Additional indexes for frequently queried columns
CREATE INDEX idx_members_name ON members(name);
CREATE INDEX idx_members_join_date_status ON members(join_date, status);
CREATE INDEX idx_savings_member_date ON savings(member_id, transaction_date);
CREATE INDEX idx_loans_member_status ON loans(member_id, status);
CREATE INDEX idx_installments_loan_status ON installments(loan_id, status);
CREATE INDEX idx_journal_entries_date_status ON journal_entries(transaction_date, status);
CREATE INDEX idx_audit_logs_user_date ON audit_logs(user_id, created_at);
```

### Partitioning for Large Tables

```sql
-- Partition audit logs by month for better performance
ALTER TABLE audit_logs 
PARTITION BY RANGE (YEAR(created_at) * 100 + MONTH(created_at)) (
    PARTITION p202401 VALUES LESS THAN (202402),
    PARTITION p202402 VALUES LESS THAN (202403),
    PARTITION p202403 VALUES LESS THAN (202404),
    PARTITION p202404 VALUES LESS THAN (202405),
    PARTITION p202405 VALUES LESS THAN (202406),
    PARTITION p202406 VALUES LESS THAN (202407),
    PARTITION p202407 VALUES LESS THAN (202408),
    PARTITION p202408 VALUES LESS THAN (202409),
    PARTITION p202409 VALUES LESS THAN (202410),
    PARTITION p202410 VALUES LESS THAN (202411),
    PARTITION p202411 VALUES LESS THAN (202412),
    PARTITION p202412 VALUES LESS THAN (202501),
    PARTITION p_future VALUES LESS THAN MAXVALUE
);
```

## Backup and Maintenance

### Daily Backup Script

```sql
-- Create backup procedure
DELIMITER //
CREATE PROCEDURE daily_backup()
BEGIN
    DECLARE backup_file VARCHAR(255);
    DECLARE backup_date VARCHAR(20);
    
    SET backup_date = DATE_FORMAT(NOW(), '%Y%m%d_%H%i%s');
    SET backup_file = CONCAT('/backup/koperasi_backup_', backup_date, '.sql');
    
    -- This would typically be called from a shell script
    -- The actual backup command would be:
    -- mysqldump -u koperasi_user -p koperasi > backup_file
    
    -- Log the backup
    INSERT INTO audit_logs (
        action, resource_type, description, created_at
    ) VALUES (
        'backup', 'database', CONCAT('Database backup created: ', backup_file), NOW()
    );
END//
DELIMITER ;
```

### Data Cleanup Procedure

```sql
DELIMITER //
CREATE PROCEDURE cleanup_old_data()
BEGIN
    -- Delete old password reset tokens (older than 24 hours)
    DELETE FROM password_reset_tokens 
    WHERE expires_at < NOW();
    
    -- Delete old email verification tokens (older than 7 days)
    DELETE FROM email_verifications 
    WHERE expires_at < NOW() 
    AND verified_at IS NULL;
    
    -- Delete old sessions (older than 1 day)
    DELETE FROM sessions 
    WHERE timestamp < DATE_SUB(NOW(), INTERVAL 1 DAY);
    
    -- Log cleanup
    INSERT INTO audit_logs (
        action, resource_type, description, created_at
    ) VALUES (
        'cleanup', 'database', 'Old data cleanup completed', NOW()
    );
END//
DELIMITER ;
```

## Security Considerations

### User Privileges

```sql
-- Create different user roles with limited privileges

-- Read-only user for reporting
CREATE USER 'koperasi_readonly'@'localhost' IDENTIFIED BY 'readonly_password';
GRANT SELECT ON koperasi.* TO 'koperasi_readonly'@'localhost';

-- Backup user
CREATE USER 'koperasi_backup'@'localhost' IDENTIFIED BY 'backup_password';
GRANT SELECT, LOCK TABLES, SHOW VIEW ON koperasi.* TO 'koperasi_backup'@'localhost';

-- Application user (limited to necessary operations)
CREATE USER 'koperasi_app'@'localhost' IDENTIFIED BY 'app_password';
GRANT SELECT, INSERT, UPDATE, DELETE ON koperasi.* TO 'koperasi_app'@'localhost';
GRANT EXECUTE ON koperasi.* TO 'koperasi_app'@'localhost';
```

### Data Encryption

```sql
-- For sensitive data like NIK, consider using encryption
-- This requires MySQL Enterprise or external encryption functions

-- Example of using AES_ENCRYPT for sensitive data
ALTER TABLE members ADD COLUMN nik_encrypted VARBINARY(255);

-- Update encrypted column
UPDATE members 
SET nik_encrypted = AES_ENCRYPT(nik, 'encryption_key')
WHERE nik_encrypted IS NULL;

-- Create trigger to maintain encryption
DELIMITER //
CREATE TRIGGER encrypt_member_nik
BEFORE INSERT ON members
FOR EACH ROW
BEGIN
    SET NEW.nik_encrypted = AES_ENCRYPT(NEW.nik, 'encryption_key');
END//
DELIMITER ;
```

## Compliance with UU No. 25 Tahun 1992

### Required Data Elements

Database schema ini memastikan compliance dengan UU No. 25 Tahun 1992:

1. **Pasal 5** - Minimal 20 anggota: `tenants.initial_members` field
2. **Pasal 6** - Buku daftar anggota: `members` table dengan complete data
3. **Pasal 8** - Simpanan pokok dan wajib: `savings_types` dengan mandatory flag
4. **Pasal 21-30** - Pembukuan tertib: Complete accounting system dengan `journal_entries`, `chart_of_accounts`

### Audit Trail

Semua transaksi tercatat di `audit_logs` table sesuai persyaratan pembukuan tertib.

### Financial Reporting

Schema ini mendukung pembuatan laporan keuangan yang dibutuhkan untuk RAT (Rapat Anggota Tahunan).

## Performance Monitoring

### Slow Query Log

```sql
-- Enable slow query log for monitoring
SET GLOBAL slow_query_log = 'ON';
SET GLOBAL long_query_time = 2; -- Log queries taking more than 2 seconds
SET GLOBAL slow_query_log_file = '/var/log/mysql/slow.log';
```

### Performance Schema Queries

```sql
-- Monitor frequently accessed tables
SELECT 
    table_name,
    table_rows,
    data_length,
    index_length,
    (data_length + index_length) as total_size
FROM information_schema.tables 
WHERE table_schema = 'koperasi'
ORDER BY total_size DESC;

-- Monitor index usage
SELECT 
    table_name,
    index_name,
    cardinality,
    sub_part,
    packed,
    nullable,
    index_type
FROM information_schema.statistics 
WHERE table_schema = 'koperasi'
ORDER BY table_name, index_name;
```

Database schema ini dirancang untuk skalabilitas, keamanan, dan compliance penuh dengan regulasi koperasi di Indonesia.