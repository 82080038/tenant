# Strategi Multi-Database untuk Aplikasi Koperasi

## Executive Summary

Analisis mendalam strategi multi-database untuk aplikasi koperasi dengan fokus pada data isolation, scalability, dan compliance. Dokumen ini membandingkan berbagai pendekatan dan memberikan rekomendasi optimal untuk implementasi multi-database.

---

## 1. Problem Statement

### 1.1 Current Challenge
Dalam strategi awal yang disebutkan "Multi-tenant dengan data isolation", terdapat potensi masalah:
- **Data Duplication**: Data umum (master data) seperti provinsi, kabupaten, bank codes tersimpan di setiap database tenant
- **Data Inconsistency**: Risiko inkonsistensi data master antar tenant
- **Storage Inefficiency**: Pemborosan storage untuk data yang sama diulang-ulang
- **Maintenance Overhead**: Sulit mengupdate data master yang tersebar di banyak database

### 1.2 Data Classification
**Shared Data (Master Data):**
- Data geografis (provinsi, kabupaten, kecamatan, desa)
- Data bank (bank codes, branch information)
- Data produk standard (kategori produk umum)
- Data referensi (jenis identitas, status pernikahan, pendidikan)
- Data konfigurasi sistem (settings, templates)

**Tenant-Specific Data:**
- Data anggota (personal information, NIK, contacts)
- Data transaksi (simpanan, pinjaman, angsuran)
- Data keuangan (jurnal, laporan keuangan)
- Data operasional (user accounts, permissions)
- Data dokumen (upload files, images)

---

## 2. Multi-Database Architecture Options

### 2.1 Option 1: Single Database with Schema Isolation
```
koperasi_db
├── public_schema (shared data)
│   ├── provinces
│   ├── regencies
│   ├── banks
│   ├── education_levels
│   └── system_settings
├── tenant_001_schema
│   ├── members
│   ├── savings
│   ├── loans
│   └── transactions
├── tenant_002_schema
│   ├── members
│   ├── savings
│   ├── loans
│   └── transactions
└── ...
```

**Pros:**
- Centralized management untuk shared data
- Easy backup dan maintenance
- Cost-effective untuk small-medium scale
- Consistent shared data

**Cons:**
- Schema management complexity
- Potential performance issues dengan banyak schemas
- Limited scalability per tenant
- Complex security isolation

### 2.2 Option 2: Multiple Databases with Shared Master DB
```
master_db (shared data)
├── provinces
├── regencies
├── banks
├── education_levels
└── system_settings

tenant_001_db (tenant-specific data)
├── members
├── savings
├── loans
└── transactions

tenant_002_db (tenant-specific data)
├── members
├── savings
├── loans
└── transactions
...
```

**Pros:**
- True data isolation per tenant
- Independent scalability per tenant
- Better security separation
- Independent backup/restore per tenant

**Cons:**
- Higher infrastructure cost
- Complex connection management
- Cross-database queries complexity
- Maintenance overhead

### 2.3 Option 3: Hybrid Approach (Recommended)
```
master_db (shared data)
├── provinces
├── regencies
├── banks
├── education_levels
└── system_settings

tenant_group_dbs (grouped by size/type)
├── small_tenants_db (max 50 tenants)
│   ├── tenant_001_members
│   ├── tenant_001_savings
│   ├── tenant_002_members
│   └── tenant_002_savings
├── medium_tenants_db (max 20 tenants)
│   ├── tenant_101_members
│   ├── tenant_101_savings
│   └── ...
└── large_tenants_db (1 tenant per DB)
    ├── tenant_1001_members
    ├── tenant_1001_savings
    └── ...
```

**Pros:**
- Optimal cost vs performance balance
- Scalable untuk berbagai ukuran tenant
- Efficient resource utilization
- Flexible grouping strategy

**Cons:**
- Complex implementation
- Requires sophisticated routing logic
- Group management overhead

---

## 3. Detailed Implementation Strategy

### 3.1 Database Design Strategy

#### 3.1.1 Master Database Schema
```sql
-- Master Database: koperasi_master
CREATE DATABASE koperasi_master;

USE koperasi_master;

-- Geographic Data
CREATE TABLE provinces (
    id INT PRIMARY KEY AUTO_INCREMENT,
    code VARCHAR(10) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE regencies (
    id INT PRIMARY KEY AUTO_INCREMENT,
    province_id INT NOT NULL,
    code VARCHAR(10) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (province_id) REFERENCES provinces(id)
);

CREATE TABLE districts (
    id INT PRIMARY KEY AUTO_INCREMENT,
    regency_id INT NOT NULL,
    code VARCHAR(10) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (regency_id) REFERENCES regencies(id)
);

CREATE TABLE villages (
    id INT PRIMARY KEY AUTO_INCREMENT,
    district_id INT NOT NULL,
    code VARCHAR(10) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (district_id) REFERENCES districts(id)
);

-- Bank Data
CREATE TABLE banks (
    id INT PRIMARY KEY AUTO_INCREMENT,
    code VARCHAR(10) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    short_name VARCHAR(50),
    logo_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE bank_branches (
    id INT PRIMARY KEY AUTO_INCREMENT,
    bank_id INT NOT NULL,
    code VARCHAR(20) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    address TEXT,
    city VARCHAR(100),
    province_code VARCHAR(10),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (bank_id) REFERENCES banks(id)
);

-- Reference Data
CREATE TABLE education_levels (
    id INT PRIMARY KEY AUTO_INCREMENT,
    code VARCHAR(10) UNIQUE NOT NULL,
    name VARCHAR(50) NOT NULL,
    level_order INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE marital_statuses (
    id INT PRIMARY KEY AUTO_INCREMENT,
    code VARCHAR(10) UNIQUE NOT NULL,
    name VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE religions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    code VARCHAR(10) UNIQUE NOT NULL,
    name VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- System Configuration
CREATE TABLE system_settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    key_name VARCHAR(100) UNIQUE NOT NULL,
    value TEXT,
    description TEXT,
    data_type ENUM('string', 'number', 'boolean', 'json') DEFAULT 'string',
    is_public BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tenant Management
CREATE TABLE tenants (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(200) NOT NULL,
    legal_number VARCHAR(50) UNIQUE NOT NULL,
    type ENUM('produksi', 'konsumsi', 'pemasaran', 'simpan_pinjam', 'jasa') NOT NULL,
    database_group ENUM('small', 'medium', 'large') NOT NULL DEFAULT 'small',
    database_name VARCHAR(100) UNIQUE NOT NULL,
    status ENUM('pending', 'active', 'suspended', 'terminated') NOT NULL DEFAULT 'pending',
    max_members INT DEFAULT 1000,
    max_storage_gb INT DEFAULT 10,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE database_groups (
    id INT PRIMARY KEY AUTO_INCREMENT,
    group_name VARCHAR(100) NOT NULL,
    group_type ENUM('small', 'medium', 'large') NOT NULL,
    database_name VARCHAR(100) UNIQUE NOT NULL,
    max_tenants INT NOT NULL,
    current_tenants INT DEFAULT 0,
    status ENUM('active', 'full', 'maintenance') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

#### 3.1.2 Tenant Database Schema Template
```sql
-- Template for Tenant Database
CREATE DATABASE tenant_template;

USE tenant_template;

-- Tenant-specific tables
CREATE TABLE members (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    tenant_id BIGINT NOT NULL,
    member_number VARCHAR(20) NOT NULL,
    name VARCHAR(100) NOT NULL,
    nik VARCHAR(16) NOT NULL,
    birth_date DATE NOT NULL,
    birth_place_id INT NOT NULL, -- Reference to master DB
    gender ENUM('L', 'P') NOT NULL,
    address TEXT NOT NULL,
    village_id INT NOT NULL, -- Reference to master DB
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(100),
    education_level_id INT, -- Reference to master DB
    marital_status_id INT, -- Reference to master DB
    religion_id INT, -- Reference to master DB
    occupation VARCHAR(100),
    join_date DATE NOT NULL,
    status ENUM('active', 'inactive', 'resigned') NOT NULL DEFAULT 'active',
    photo VARCHAR(255),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_tenant_id (tenant_id),
    INDEX idx_member_number (member_number),
    INDEX idx_nik (nik),
    INDEX idx_status (status),
    INDEX idx_join_date (join_date)
);

CREATE TABLE savings_types (
    id INT PRIMARY KEY AUTO_INCREMENT,
    tenant_id BIGINT NOT NULL,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    is_mandatory BOOLEAN NOT NULL DEFAULT FALSE,
    minimum_amount DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    interest_rate DECIMAL(5,2),
    status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_tenant_id (tenant_id),
    INDEX idx_status (status)
);

CREATE TABLE savings (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    tenant_id BIGINT NOT NULL,
    member_id BIGINT NOT NULL,
    savings_type_id INT NOT NULL,
    transaction_number VARCHAR(50) NOT NULL,
    transaction_date DATE NOT NULL,
    transaction_type ENUM('deposit', 'withdrawal', 'interest', 'penalty') NOT NULL,
    amount DECIMAL(15,2) NOT NULL,
    balance_before DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    balance_after DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    description TEXT,
    created_by BIGINT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_tenant_id (tenant_id),
    INDEX idx_member_id (member_id),
    INDEX idx_savings_type_id (savings_type_id),
    INDEX idx_transaction_number (transaction_number),
    INDEX idx_transaction_date (transaction_date),
    INDEX idx_transaction_type (transaction_type)
);

CREATE TABLE loan_types (
    id INT PRIMARY KEY AUTO_INCREMENT,
    tenant_id BIGINT NOT NULL,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    maximum_amount DECIMAL(15,2) NOT NULL,
    interest_rate DECIMAL(5,2) NOT NULL,
    maximum_tenure INT NOT NULL,
    collateral_required BOOLEAN NOT NULL DEFAULT FALSE,
    processing_fee DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_tenant_id (tenant_id),
    INDEX idx_status (status)
);

CREATE TABLE loans (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    tenant_id BIGINT NOT NULL,
    member_id BIGINT NOT NULL,
    loan_type_id INT NOT NULL,
    loan_number VARCHAR(50) NOT NULL,
    application_date DATE NOT NULL,
    approval_date DATE,
    disbursement_date DATE,
    due_date DATE,
    amount DECIMAL(15,2) NOT NULL,
    interest_rate DECIMAL(5,2) NOT NULL,
    tenure INT NOT NULL,
    monthly_installment DECIMAL(15,2) NOT NULL,
    total_interest DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    processing_fee DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    collateral_description TEXT,
    purpose TEXT NOT NULL,
    status ENUM('pending', 'approved', 'disbursed', 'active', 'completed', 'rejected') NOT NULL DEFAULT 'pending',
    rejection_reason TEXT,
    approved_by BIGINT,
    disbursed_by BIGINT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_tenant_id (tenant_id),
    INDEX idx_member_id (member_id),
    INDEX idx_loan_type_id (loan_type_id),
    INDEX idx_loan_number (loan_number),
    INDEX idx_status (status),
    INDEX idx_application_date (application_date),
    INDEX idx_due_date (due_date)
);

CREATE TABLE users (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    tenant_id BIGINT NOT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('super_admin', 'admin', 'bendahara', 'pengurus', 'anggota') NOT NULL DEFAULT 'anggota',
    status ENUM('active', 'inactive', 'suspended') NOT NULL DEFAULT 'active',
    email_verified_at DATETIME,
    last_login_at DATETIME,
    remember_token VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_tenant_id (tenant_id),
    INDEX idx_email (email),
    INDEX idx_role (role),
    INDEX idx_status (status)
);
```

### 3.2 Database Connection Management

#### 3.2.1 Connection Pooling Strategy
```php
<?php
// Database Connection Manager
class DatabaseConnectionManager
{
    private static $masterConnection;
    private static $tenantConnections = [];
    private static $connectionPools = [];
    
    public static function getMasterConnection()
    {
        if (!self::$masterConnection) {
            self::$masterConnection = new PDO(
                'mysql:host=' . config('database.master.host') . 
                ';dbname=' . config('database.master.database'),
                config('database.master.username'),
                config('database.master.password'),
                [
                    PDO::ATTR_PERSISTENT => true,
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
                ]
            );
        }
        return self::$masterConnection;
    }
    
    public static function getTenantConnection($tenantId)
    {
        if (!isset(self::$tenantConnections[$tenantId])) {
            $tenantInfo = self::getTenantInfo($tenantId);
            $databaseName = $tenantInfo['database_name'];
            
            self::$tenantConnections[$tenantId] = new PDO(
                'mysql:host=' . config('database.tenant.host') . 
                ';dbname=' . $databaseName,
                config('database.tenant.username'),
                config('database.tenant.password'),
                [
                    PDO::ATTR_PERSISTENT => true,
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
                ]
            );
        }
        return self::$tenantConnections[$tenantId];
    }
    
    private static function getTenantInfo($tenantId)
    {
        $stmt = self::getMasterConnection()->prepare(
            "SELECT database_name, database_group FROM tenants WHERE id = ?"
        );
        $stmt->execute([$tenantId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
```

#### 3.2.2 Dynamic Database Creation
```php
<?php
// Tenant Database Creator
class TenantDatabaseCreator
{
    public static function createTenantDatabase($tenantId, $groupName = 'small')
    {
        $masterConnection = DatabaseConnectionManager::getMasterConnection();
        
        // Get database group info
        $groupInfo = self::getAvailableDatabaseGroup($groupName);
        
        if (!$groupInfo) {
            // Create new database group
            $groupInfo = self::createDatabaseGroup($groupName);
        }
        
        // Create tenant database
        $databaseName = 'tenant_' . $tenantId . '_' . time();
        $masterConnection->exec("CREATE DATABASE IF NOT EXISTS `$databaseName`");
        
        // Update tenant record
        $stmt = $masterConnection->prepare(
            "UPDATE tenants SET database_name = ?, database_group = ? WHERE id = ?"
        );
        $stmt->execute([$databaseName, $groupName, $tenantId]);
        
        // Update database group count
        $stmt = $masterConnection->prepare(
            "UPDATE database_groups SET current_tenants = current_tenants + 1 WHERE id = ?"
        );
        $stmt->execute([$groupInfo['id']]);
        
        // Create tables in tenant database
        self::createTenantTables($databaseName);
        
        // Insert initial data
        self::insertInitialTenantData($tenantId, $databaseName);
        
        return $databaseName;
    }
    
    private static function createTenantTables($databaseName)
    {
        $tenantConnection = new PDO(
            'mysql:host=' . config('database.tenant.host') . 
            ';dbname=' . $databaseName,
            config('database.tenant.username'),
            config('database.tenant.password')
        );
        
        // Execute table creation scripts
        $sqlScripts = [
            'database/migrations/001_create_members_table.sql',
            'database/migrations/002_create_savings_tables.sql',
            'database/migrations/003_create_loan_tables.sql',
            'database/migrations/004_create_users_table.sql',
        ];
        
        foreach ($sqlScripts as $script) {
            $sql = file_get_contents($script);
            $tenantConnection->exec($sql);
        }
    }
}
```

### 3.3 Data Synchronization Strategy

#### 3.3.1 Master Data Synchronization
```php
<?php
// Master Data Synchronizer
class MasterDataSynchronizer
{
    public static function syncMasterDataToTenants()
    {
        $masterConnection = DatabaseConnectionManager::getMasterConnection();
        $tenants = self::getAllActiveTenants();
        
        foreach ($tenants as $tenant) {
            try {
                self::syncMasterDataToTenant($tenant['id']);
            } catch (Exception $e) {
                Log::error("Failed to sync master data to tenant {$tenant['id']}: " . $e->getMessage());
            }
        }
    }
    
    private static function syncMasterDataToTenant($tenantId)
    {
        $tenantConnection = DatabaseConnectionManager::getTenantConnection($tenantId);
        $masterConnection = DatabaseConnectionManager::getMasterConnection();
        
        // Sync provinces
        self::syncTable($masterConnection, $tenantConnection, 'provinces');
        
        // Sync regencies
        self::syncTable($masterConnection, $tenantConnection, 'regencies');
        
        // Sync banks
        self::syncTable($masterConnection, $tenantConnection, 'banks');
        
        // Sync other master data
        self::syncTable($masterConnection, $tenantConnection, 'education_levels');
        self::syncTable($masterConnection, $tenantConnection, 'marital_statuses');
        self::syncTable($masterConnection, $tenantConnection, 'religions');
    }
    
    private static function syncTable($masterConnection, $tenantConnection, $tableName)
    {
        // Get data from master
        $stmt = $masterConnection->prepare("SELECT * FROM $tableName");
        $stmt->execute();
        $masterData = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Create temporary table in tenant
        $tenantConnection->exec("CREATE TEMPORARY TABLE temp_$tableName LIKE $tableName");
        
        // Insert data into temporary table
        if (!empty($masterData)) {
            $columns = array_keys($masterData[0]);
            $placeholders = str_repeat('?,', count($columns));
            
            $stmt = $tenantConnection->prepare(
                "INSERT INTO temp_$tableName (" . implode(',', $columns) . 
                ") VALUES ($placeholders)"
            );
            
            foreach ($masterData as $row) {
                $stmt->execute(array_values($row));
            }
        }
        
        // Replace table with temporary table
        $tenantConnection->exec("DROP TABLE $tableName");
        $tenantConnection->exec("RENAME TABLE temp_$tableName TO $tableName");
    }
}
```

### 3.4 Query Optimization Strategy

#### 3.4.1 Cross-Database Query Handler
```php
<?php
// Cross-Database Query Handler
class CrossDatabaseQueryHandler
{
    public static function getMemberWithLocation($tenantId, $memberId)
    {
        $tenantConnection = DatabaseConnectionManager::getTenantConnection($tenantId);
        $masterConnection = DatabaseConnectionManager::getMasterConnection();
        
        // Get member data from tenant database
        $stmt = $tenantConnection->prepare(
            "SELECT m.*, v.village_id, d.district_id, r.regency_id, p.province_id
             FROM members m
             LEFT JOIN villages v ON m.village_id = v.id
             LEFT JOIN districts d ON v.district_id = d.id
             LEFT JOIN regencies r ON d.regency_id = r.id
             LEFT JOIN provinces p ON r.province_id = p.id
             WHERE m.id = ?"
        );
        $stmt->execute([$memberId]);
        $member = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($member) {
            // Get location names from master database
            $member['village_name'] = self::getLocationName($masterConnection, 'villages', $member['village_id']);
            $member['district_name'] = self::getLocationName($masterConnection, 'districts', $member['district_id']);
            $member['regency_name'] = self::getLocationName($masterConnection, 'regencies', $member['regency_id']);
            $member['province_name'] = self::getLocationName($masterConnection, 'provinces', $member['province_id']);
        }
        
        return $member;
    }
    
    private static function getLocationName($connection, $table, $id)
    {
        if (!$id) return null;
        
        $stmt = $connection->prepare("SELECT name FROM $table WHERE id = ?");
        $stmt->execute([$id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? $result['name'] : null;
    }
}
```

### 3.5 Backup and Recovery Strategy

#### 3.5.1 Backup Strategy
```bash
#!/bin/bash
# Multi-Database Backup Script

# Backup master database
mysqldump --single-transaction --routines --triggers \
  --host=$MASTER_HOST --user=$MASTER_USER --password=$MASTER_PASS \
  koperasi_master > /backup/master/koperasi_master_$(date +%Y%m%d_%H%M%S).sql

# Backup tenant databases
mysql --host=$MASTER_HOST --user=$MASTER_USER --password=$MASTER_PASS \
  -e "SELECT database_name FROM tenants WHERE status = 'active'" | \
  while read dbname; do
    if [ "$dbname" != "database_name" ]; then
      mysqldump --single-transaction --routines --triggers \
        --host=$TENANT_HOST --user=$TENANT_USER --password=$TENANT_PASS \
        $dbname > /backup/tenants/${dbname}_$(date +%Y%m%d_%H%M%S).sql
    fi
  done

# Compress backups
find /backup -name "*.sql" -mtime +1 -exec gzip {} \;

# Remove old backups (keep 30 days)
find /backup -name "*.sql.gz" -mtime +30 -delete
```

#### 3.5.2 Recovery Strategy
```php
<?php
// Database Recovery Manager
class DatabaseRecoveryManager
{
    public static function recoverTenantDatabase($tenantId, $backupFile)
    {
        $tenantInfo = self::getTenantInfo($tenantId);
        $databaseName = $tenantInfo['database_name'];
        
        // Drop existing database
        $tenantConnection = new PDO(
            'mysql:host=' . config('database.tenant.host'),
            config('database.tenant.username'),
            config('database.tenant.password')
        );
        $tenantConnection->exec("DROP DATABASE IF EXISTS `$databaseName`");
        
        // Create new database
        $tenantConnection->exec("CREATE DATABASE `$databaseName`");
        
        // Restore from backup
        $command = "mysql --host=" . config('database.tenant.host') . 
                   " --user=" . config('database.tenant.username') . 
                   " --password=" . config('database.tenant.password') . 
                   " $databaseName < $backupFile";
        
        exec($command, $output, $returnCode);
        
        if ($returnCode !== 0) {
            throw new Exception("Failed to restore database: " . implode("\n", $output));
        }
        
        return true;
    }
}
```

---

## 4. Performance Optimization

### 4.1 Database Optimization Strategies

#### 4.1.1 Index Optimization
```sql
-- Master Database Indexes
CREATE INDEX idx_provinces_code ON provinces(code);
CREATE INDEX idx_regencies_code ON regencies(code);
CREATE INDEX idx_regencies_province_id ON regencies(province_id);
CREATE INDEX idx_banks_code ON banks(code);
CREATE INDEX idx_bank_branches_bank_id ON bank_branches(bank_id);

-- Tenant Database Indexes
CREATE INDEX idx_members_tenant_id ON members(tenant_id);
CREATE INDEX idx_members_nik ON members(nik);
CREATE INDEX idx_members_village_id ON members(village_id);
CREATE INDEX idx_savings_member_date ON savings(member_id, transaction_date);
CREATE INDEX idx_loans_member_status ON loans(member_id, status);
CREATE INDEX idx_loans_due_date ON loans(due_date);
```

#### 4.1.2 Query Optimization
```php
<?php
// Optimized Query Builder
class OptimizedQueryBuilder
{
    public static function getMembersWithLocation($tenantId, $filters = [])
    {
        $tenantConnection = DatabaseConnectionManager::getTenantConnection($tenantId);
        $masterConnection = DatabaseConnectionManager::getMasterConnection();
        
        // Build base query
        $query = "
            SELECT m.id, m.name, m.nik, m.phone, m.email, m.join_date, m.status,
                   v.name as village_name, d.name as district_name, 
                   r.name as regency_name, p.name as province_name
            FROM members m
            LEFT JOIN villages v ON m.village_id = v.id
            LEFT JOIN districts d ON v.district_id = d.id
            LEFT JOIN regencies r ON d.regency_id = r.id
            LEFT JOIN provinces p ON r.province_id = p.id
            WHERE 1=1
        ";
        
        $params = [];
        
        // Add filters
        if (!empty($filters['name'])) {
            $query .= " AND m.name LIKE ?";
            $params[] = '%' . $filters['name'] . '%';
        }
        
        if (!empty($filters['status'])) {
            $query .= " AND m.status = ?";
            $params[] = $filters['status'];
        }
        
        if (!empty($filters['province_id'])) {
            $query .= " AND p.id = ?";
            $params[] = $filters['province_id'];
        }
        
        // Add pagination
        $limit = $filters['limit'] ?? 20;
        $offset = ($filters['page'] ?? 1 - 1) * $limit;
        $query .= " LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;
        
        // Execute query
        $stmt = $tenantConnection->prepare($query);
        $stmt->execute($params);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
```

### 4.2 Caching Strategy

#### 4.2.1 Multi-Level Caching
```php
<?php
// Multi-Level Cache Manager
class CacheManager
{
    private static $redis;
    
    public static function getMasterData($table, $id)
    {
        $cacheKey = "master_data:{$table}:{$id}";
        
        // Try Redis cache first
        if (self::$redis && self::$redis->exists($cacheKey)) {
            return json_decode(self::$redis->get($cacheKey), true);
        }
        
        // Try database
        $masterConnection = DatabaseConnectionManager::getMasterConnection();
        $stmt = $masterConnection->prepare("SELECT * FROM $table WHERE id = ?");
        $stmt->execute([$id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Cache in Redis
        if (self::$redis && $data) {
            self::$redis->setex($cacheKey, 3600, json_encode($data));
        }
        
        return $data;
    }
    
    public static function invalidateMasterDataCache($table, $id = null)
    {
        if ($id) {
            $cacheKey = "master_data:{$table}:{$id}";
            if (self::$redis) {
                self::$redis->del($cacheKey);
            }
        } else {
            // Invalidate all cache for table
            $pattern = "master_data:{$table}:*";
            if (self::$redis) {
                $keys = self::$redis->keys($pattern);
                if ($keys) {
                    self::$redis->del($keys);
                }
            }
        }
    }
}
```

---

## 5. Security Implementation

### 5.1 Database Security

#### 5.1.1 User Privileges
```sql
-- Master Database User (Read-only for applications)
CREATE USER 'koperasi_app_master'@'%' IDENTIFIED BY 'secure_password';
GRANT SELECT ON koperasi_master.* TO 'koperasi_app_master'@'%';

-- Tenant Database User (Full access within tenant)
CREATE USER 'koperasi_app_tenant'@'%' IDENTIFIED BY 'secure_password';
GRANT ALL PRIVILEGES ON `tenant_%`.* TO 'koperasi_app_tenant'@'%';

-- Backup User
CREATE USER 'koperasi_backup'@'%' IDENTIFIED BY 'backup_password';
GRANT SELECT, LOCK TABLES, SHOW VIEW ON *.* TO 'koperasi_backup'@'%';
```

#### 5.1.2 Data Encryption
```php
<?php
// Data Encryption Handler
class DataEncryption
{
    private static $encryptionKey;
    
    public static function encryptSensitiveData($data)
    {
        if (!self::$encryptionKey) {
            self::$encryptionKey = config('app.encryption_key');
        }
        
        return openssl_encrypt($data, 'AES-256-CBC', self::$encryptionKey, 0, substr(md5(self::$encryptionKey), 0, 16));
    }
    
    public static function decryptSensitiveData($encryptedData)
    {
        if (!self::$encryptionKey) {
            self::$encryptionKey = config('app.encryption_key');
        }
        
        return openssl_decrypt($encryptedData, 'AES-256-CBC', self::$encryptionKey, 0, substr(md5(self::$encryptionKey), 0, 16));
    }
    
    public static function encryptMemberData($memberData)
    {
        $sensitiveFields = ['nik', 'phone', 'email'];
        
        foreach ($sensitiveFields as $field) {
            if (isset($memberData[$field])) {
                $memberData[$field . '_encrypted'] = self::encryptSensitiveData($memberData[$field]);
                unset($memberData[$field]);
            }
        }
        
        return $memberData;
    }
}
```

---

## 6. Monitoring and Maintenance

### 6.1 Database Monitoring

#### 6.1.1 Performance Monitoring
```php
<?php
// Database Performance Monitor
class DatabasePerformanceMonitor
{
    public static function getDatabaseMetrics($tenantId = null)
    {
        $metrics = [];
        
        if ($tenantId) {
            $tenantConnection = DatabaseConnectionManager::getTenantConnection($tenantId);
            $metrics['tenant'] = self::getDatabaseStats($tenantConnection, 'tenant');
        } else {
            $masterConnection = DatabaseConnectionManager::getMasterConnection();
            $metrics['master'] = self::getDatabaseStats($masterConnection, 'master');
        }
        
        return $metrics;
    }
    
    private static function getDatabaseStats($connection, $type)
    {
        $stats = [];
        
        // Get database size
        $stmt = $connection->query("SELECT ROUND(SUM(data_length + index_length) / 1024 / 1024, 2) AS size_mb FROM information_schema.tables WHERE table_schema = DATABASE()");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $stats['size_mb'] = $result['size_mb'];
        
        // Get table count
        $stmt = $connection->query("SELECT COUNT(*) as table_count FROM information_schema.tables WHERE table_schema = DATABASE()");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $stats['table_count'] = $result['table_count'];
        
        // Get connection count
        $stmt = $connection->query("SHOW STATUS LIKE 'Threads_connected'");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $stats['connections'] = $result['Value'];
        
        // Get slow queries
        $stmt = $connection->query("SELECT COUNT(*) as slow_queries FROM information_schema.processlist WHERE time > 5");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $stats['slow_queries'] = $result['slow_queries'];
        
        return $stats;
    }
}
```

### 6.2 Maintenance Automation

#### 6.2.1 Automated Maintenance Tasks
```php
<?php
// Automated Maintenance Manager
class MaintenanceManager
{
    public static function performDailyMaintenance()
    {
        // Optimize tables
        self::optimizeTables();
        
        // Update statistics
        self::updateTableStatistics();
        
        // Clean up old data
        self::cleanupOldData();
        
        // Check database integrity
        self::checkDatabaseIntegrity();
        
        // Update cache
        self::updateCache();
    }
    
    private static function optimizeTables()
    {
        $tenants = self::getAllActiveTenants();
        
        foreach ($tenants as $tenant) {
            try {
                $connection = DatabaseConnectionManager::getTenantConnection($tenant['id']);
                $tables = $connection->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
                
                foreach ($tables as $table) {
                    $connection->exec("OPTIMIZE TABLE `$table`");
                }
            } catch (Exception $e) {
                Log::error("Failed to optimize tables for tenant {$tenant['id']}: " . $e->getMessage());
            }
        }
    }
    
    private static function cleanupOldData()
    {
        $tenants = self::getAllActiveTenants();
        
        foreach ($tenants as $tenant) {
            try {
                $connection = DatabaseConnectionManager::getTenantConnection($tenant['id']);
                
                // Clean up old audit logs (keep 1 year)
                $connection->exec("DELETE FROM audit_logs WHERE created_at < DATE_SUB(NOW(), INTERVAL 1 YEAR)");
                
                // Clean up old sessions (keep 1 day)
                $connection->exec("DELETE FROM sessions WHERE timestamp < DATE_SUB(NOW(), INTERVAL 1 DAY)");
                
            } catch (Exception $e) {
                Log::error("Failed to cleanup old data for tenant {$tenant['id']}: " . $e->getMessage());
            }
        }
    }
}
```

---

## 7. Migration Strategy

### 7.1 Migration from Single Database to Multi-Database

#### 7.1.1 Migration Planning
```php
<?php
// Database Migration Manager
class DatabaseMigrationManager
{
    public static function migrateToMultiDatabase($currentDatabase)
    {
        // Step 1: Create master database
        self::createMasterDatabase();
        
        // Step 2: Extract master data
        self::extractMasterData($currentDatabase);
        
        // Step 3: Create tenant databases
        $tenants = self::getTenantsFromCurrentDatabase($currentDatabase);
        foreach ($tenants as $tenant) {
            self::createTenantDatabaseFromExisting($tenant, $currentDatabase);
        }
        
        // Step 4: Update application configuration
        self::updateApplicationConfiguration();
        
        // Step 5: Validate migration
        self::validateMigration();
        
        return true;
    }
    
    private static function extractMasterData($currentDatabase)
    {
        $connection = new PDO(
            "mysql:host=localhost;dbname=$currentDatabase",
            config('database.username'),
            config('database.password')
        );
        
        // Extract provinces
        self::extractTableData($connection, 'provinces');
        
        // Extract regencies
        self::extractTableData($connection, 'regencies');
        
        // Extract other master data
        self::extractTableData($connection, 'banks');
        self::extractTableData($connection, 'education_levels');
        self::extractTableData($connection, 'marital_statuses');
        self::extractTableData($connection, 'religions');
    }
    
    private static function extractTableData($connection, $tableName)
    {
        $stmt = $connection->query("SELECT * FROM $tableName");
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $masterConnection = DatabaseConnectionManager::getMasterConnection();
        
        if (!empty($data)) {
            $columns = array_keys($data[0]);
            $placeholders = str_repeat('?,', count($columns));
            
            $stmt = $masterConnection->prepare(
                "INSERT INTO $tableName (" . implode(',', $columns) . 
                ") VALUES ($placeholders)"
            );
            
            foreach ($data as $row) {
                $stmt->execute(array_values($row));
            }
        }
    }
}
```

---

## 8. Cost Analysis

### 8.1 Infrastructure Cost Comparison

#### 8.1.1 Single Database vs Multi-Database
```php
<?php
// Cost Analysis Calculator
class CostAnalysis
{
    public static function calculateInfrastructureCosts($tenantCount, $avgDataSizePerTenant)
    {
        $costs = [];
        
        // Single Database Costs
        $costs['single_database'] = [
            'storage' => ($tenantCount * $avgDataSizePerTenant) * 0.023, // $0.023 per GB/month
            'compute' => 200, // Fixed cost for database server
            'backup' => 50, // Backup storage
            'maintenance' => 100, // Maintenance overhead
            'total' => 0
        ];
        $costs['single_database']['total'] = array_sum($costs['single_database']);
        
        // Multi-Database Costs
        $costs['multi_database'] = [
            'master_storage' => 0.5 * 0.023, // ~500MB for master data
            'master_compute' => 50, // Smaller server for master DB
            'tenant_storage' => ($tenantCount * $avgDataSizePerTenant) * 0.023,
            'tenant_compute' => $tenantCount * 10, // $10 per tenant for compute
            'backup' => ($tenantCount + 1) * 10, // $10 per database for backup
            'maintenance' => 150, // Higher maintenance overhead
            'total' => 0
        ];
        $costs['multi_database']['total'] = array_sum($costs['multi_database']);
        
        return $costs;
    }
}
```

### 8.2 ROI Analysis

#### 8.2.1 Benefits vs Costs
```php
<?php
// ROI Calculator
class ROICalculator
{
    public static function calculateROI($tenantCount, $implementationCost, $monthlySavings)
    {
        $annualSavings = $monthlySavings * 12;
        $annualCost = $this->calculateAnnualOperatingCost($tenantCount);
        
        $netAnnualSavings = $annualSavings - $annualCost;
        $paybackPeriod = $implementationCost / $netAnnualSavings;
        $roi = ($netAnnualSavings / $implementationCost) * 100;
        
        return [
            'implementation_cost' => $implementationCost,
            'annual_savings' => $annualSavings,
            'annual_cost' => $annualCost,
            'net_annual_savings' => $netAnnualSavings,
            'payback_period_months' => $paybackPeriod,
            'roi_percentage' => $roi
        ];
    }
    
    private static function calculateAnnualOperatingCost($tenantCount)
    {
        // Database costs
        $databaseCosts = CostAnalysis::calculateInfrastructureCosts($tenantCount, 1);
        
        // Personnel costs
        $personnelCosts = [
            'db_admin' => 60000, // $60k/year
            'support' => 40000,  // $40k/year
            'dev_ops' => 80000   // $80k/year
        ];
        
        return $databaseCosts['multi_database']['total'] * 12 + array_sum($personnelCosts);
    }
}
```

---

## 9. Best Practices and Recommendations

### 9.1 Implementation Best Practices

#### 9.1.1 Database Design Best Practices
1. **Normalization**: Use proper normalization for tenant-specific data
2. **Indexing Strategy**: Implement comprehensive indexing strategy
3. **Data Types**: Use appropriate data types for optimal performance
4. **Constraints**: Implement proper constraints for data integrity
5. **Naming Conventions**: Use consistent naming conventions across databases

#### 9.1.2 Security Best Practices
1. **Least Privilege**: Implement least privilege principle for database access
2. **Encryption**: Encrypt sensitive data both at rest and in transit
3. **Audit Trail**: Implement comprehensive audit logging
4. **Regular Updates**: Keep database software updated
5. **Security Testing**: Regular security testing and penetration testing

#### 9.1.3 Performance Best Practices
1. **Connection Pooling**: Implement database connection pooling
2. **Query Optimization**: Optimize queries for performance
3. **Caching Strategy**: Implement multi-level caching strategy
4. **Monitoring**: Implement comprehensive performance monitoring
5. **Regular Maintenance**: Perform regular database maintenance

### 9.2 Recommendations

#### 9.2.1 Architecture Recommendation
**Recommended Approach**: Hybrid Multi-Database with Master DB

**Reasoning:**
- Optimal balance between cost and performance
- Scalable for various tenant sizes
- Efficient resource utilization
- Flexible grouping strategy

#### 9.2.2 Implementation Timeline
**Phase 1 (Months 1-3):**
- Set up master database
- Implement data synchronization
- Create tenant database templates
- Develop connection management system

**Phase 2 (Months 4-6):**
- Migrate existing tenants
- Implement backup and recovery
- Set up monitoring and alerting
- Optimize performance

**Phase 3 (Months 7-9):**
- Implement advanced features
- Optimize costs
- Scale infrastructure
- Implement automation

#### 9.2.3 Success Metrics
**Technical Metrics:**
- Database performance: < 100ms average query time
- Availability: 99.9% uptime
- Data consistency: 100% data consistency
- Security: Zero security breaches

**Business Metrics:**
- Cost efficiency: 20% reduction in infrastructure costs
- Scalability: Support for 1000+ tenants
- Performance: 50% improvement in query performance
- Maintenance: 50% reduction in maintenance overhead

---

## 10. Conclusion

### 10.1 Summary
Multi-database strategy untuk aplikasi koperasi memberikan solusi optimal untuk mengatasi tantangan data isolation, scalability, dan compliance. Hybrid approach dengan master database untuk shared data dan tenant-specific databases untuk data khusus memberikan balance terbaik antara cost, performance, dan maintainability.

### 10.2 Key Benefits
1. **Data Isolation**: True data isolation per tenant
2. **Scalability**: Independent scalability per tenant
3. **Performance**: Optimized performance untuk setiap tenant
4. **Security**: Enhanced security dengan database separation
5. **Compliance**: Better compliance dengan data protection regulations

### 10.3 Next Steps
1. **Architecture Finalization**: Finalize multi-database architecture
2. **Prototype Development**: Develop prototype untuk proof of concept
3. **Performance Testing**: Conduct comprehensive performance testing
4. **Security Testing**: Perform security testing dan penetration testing
5. **Implementation Planning**: Create detailed implementation plan

### 10.4 Long-term Vision
Multi-database strategy ini memungkinkan aplikasi koperasi untuk scale ke ribuan tenant dengan performa optimal, security yang kuat, dan cost yang efisien. Dengan foundation yang solid, aplikasi dapat terus berkembang dan beradaptasi dengan kebutuhan masa depan.
