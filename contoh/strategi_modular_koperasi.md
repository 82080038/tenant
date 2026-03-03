# Strategi Modular Aplikasi Koperasi

## Executive Summary

Analisis mendalam jenis-jenis koperasi dan aktivitasnya untuk dikembangkan menjadi sistem modular yang memungkinkan tenant membeli dan menggunakan modul sesuai kebutuhan. Dokumen ini mencakup klasifikasi koperasi, mapping aktivitas, desain modular architecture, pricing strategy, dan implementation roadmap.

---

## 1. Klasifikasi Lengkap Jenis Koperasi di Indonesia

### 1.1 Berdasarkan UU No. 25 Tahun 1992

#### 1.1.1 Koperasi Produksi
**Definisi**: Koperasi yang bergerak dalam bidang produksi barang atau jasa
**Aktivitas Utama**:
- Pengolahan bahan baku menjadi produk jadi
- Manajemen produksi dan quality control
- Pemasaran produk hasil produksi
- Pengadaan bahan baku dan perlengkapan produksi
- Manajemen supply chain

**Contoh**: Koperasi petani penghasil minyak kelapa sawit, koperasi pengrajin batik, koperasi produsen makanan

#### 1.1.2 Koperasi Konsumsi
**Definisi**: Koperasi yang bergerak dalam bidang perdagangan barang konsumsi
**Aktivitas Utama**:
- Pembelian barang grosir/eceran
- Manajemen inventory dan gudang
- Penjualan eceran kepada anggota
- Pengelolaan toko/kios/warung
- Program diskon dan promo untuk anggota

**Contoh**: Koperasi karyawan kantin, koperasi warung masyarakat, koperasi toko sembako

#### 1.1.3 Koperasi Pemasaran
**Definisi**: Koperasi yang membantu anggota memasarkan produk
**Aktivitas Utama**:
- Kolektif produk dari anggota
- Pemasaran bersama dan branding
- Pengelolaan distribusi dan logistik
- Negosiasi harga dengan pembeli
- Market research dan development

**Contoh**: Koperasi petani kopi, koperasi nelayan, koperasi pengrajin

#### 1.1.4 Koperasi Simpan Pinjam (KSP)
**Definisi**: Koperasi yang bergerak dalam bidang jasa keuangan
**Aktivitas Utama**:
- Penghimpunan simpanan dari anggota
- Penyaluran pinjaman kepada anggota
- Manajemen kredit dan kolektibilitas
- Perhitungan bunga dan jasa
- Pembukuan dan laporan keuangan

**Contoh**: KSP karyawan, KSP masyarakat, KSP UMKM

#### 1.1.5 Koperasi Jasa
**Definisi**: Koperasi yang menyediakan jasa kepada anggota
**Aktivitas Utama**:
- Penyediaan jasa sesuai kebutuhan anggota
- Manajemen tenaga ahli/profesional
- Penagihan dan pembayaran
- Quality control layanan
- Pengembangan jasa baru

**Contoh**: Koperasi transportasi, koperasi jasa konstruksi, koperasi kesehatan

### 1.2 Berdasarkan Kegiatan Usaha (Permenkukm)

#### 1.2.1 Koperasi Serba Usaha (KSU)
**Karakteristik**: Memiliki lebih dari satu unit usaha
**Kombinasi Umum**:
- Simpan Pinjam + Konsumsi
- Produksi + Pemasaran
- Jasa + Simpan Pinjam
- Konsumsi + Jasa

#### 1.2.2 Koperasi Satu Usaha
**Karakteristik**: Fokus pada satu jenis usaha saja
**Contoh**: Murni simpan pinjam, murni produksi, murni jasa

### 1.3 Berdasarkan Sektor Ekonomi

#### 1.3.1 Koperasi Pertanian
- Koperasi Tani
- Koperasi Peternakan
- Koperasi Perikanan
- Koperasi Kehutanan

#### 1.3.2 Koperasi Industri
- Koperasi Industri Kecil
- Koperasi Kerajinan
- Koperasi Manufaktur

#### 1.3.3 Koperasi Perdagangan
- Koperasi Grosir
- Koperasi Eceran
- Koperasi Ekspor-Impor

#### 1.3.4 Koperasi Jasa
- Koperasi Angkutan
- Koperasi Pariwisata
- Koperasi Pendidikan
- Koperasi Kesehatan

---

## 2. Mapping Aktivitas Koperasi ke Modul Sistem

### 2.1 Core Modules (Wajib untuk Semua Jenis)

#### 2.1.1 Foundation Module
**Coverage**:
- Manajemen anggota (registrasi, data pribadi, status)
- User management (roles, permissions, access control)
- Basic accounting (COA, jurnal umum, neraca, laba rugi)
- Dashboard dan reporting dasar
- Pengaturan sistem (konfigurasi dasar)

**Harga**: Rp 5.000.000/tahun
**Alasan Wajib**: Semua koperasi membutuhkan manajemen anggota dan akuntansi dasar

#### 2.1.2 Compliance Module
**Coverage**:
- Laporan RAT (Rapat Anggota Tahunan)
- Laporan OJK (untuk KSP)
- Laporan Pajak
- Audit trail dan compliance checking
- Dokumen legal dan perizinan

**Harga**: Rp 3.000.000/tahun
**Alasan Wajib**: Kewajiban hukum dan regulasi

### 2.2 Financial Modules

#### 2.2.1 Simpan Pinjam Module
**Coverage**:
- Jenis simpanan (pokok, wajib, sukarela, berjangka)
- Produk pinjaman (reguler, darurat, investasi, produktif)
- Credit scoring dan approval workflow
- Angsuran dan pembayaran
- Kolektibilitas dan NPL management
- SHU calculation dan distribution

**Fitur Khusus**:
- Autodebet simpanan
- Restrukturisasi pinjaman
- Loan calculator
- Collection management
- Laporan portofolio pinjaman

**Harga**: Rp 7.000.000/tahun
**Target**: KSP, KSU dengan unit simpan pinjam

#### 2.2.2 Advanced Accounting Module
**Coverage**:
- Fixed assets management
- Budgeting dan forecasting
- Cash flow management
- Cost accounting
- Multi-currency support
- Advanced reporting

**Fitur Khusus**:
- Depreciation calculation
- Budget vs actual analysis
- Departmental accounting
- Consolidated reporting

**Harga**: Rp 5.000.000/tahun
**Target**: Koperasi besar dengan kompleksitas akuntansi tinggi

### 2.3 Operational Modules

#### 2.3.1 Inventory & Sales Module
**Coverage**:
- Manajemen produk dan inventory
- POS (Point of Sale) system
- Purchase order dan receiving
- Sales order dan fulfillment
- Supplier management
- Price management dan promo

**Fitur Khusus**:
- Barcode scanning
- Stock opname otomatis
- Multi-price levels
- Discount dan promo engine
- Sales analytics

**Harga**: Rp 6.000.000/tahun
**Target**: Koperasi konsumsi, KSU dengan unit toko

#### 2.3.2 Production Module
**Coverage**:
- Bill of materials (BOM)
- Production planning dan scheduling
- Work order management
- Quality control
- Raw material management
- Production cost calculation

**Fitur Khusus**:
- Production tracking
- Waste management
- Capacity planning
- Production reporting
- Cost analysis

**Harga**: Rp 8.000.000/tahun
**Target**: Koperasi produksi, industri

#### 2.3.3 Supply Chain Module
**Coverage**:
- Procurement management
- Vendor management
- Purchase order processing
- Receiving dan inspection
- Warehouse management
- Distribution management

**Fitur Khusus**:
- RFQ (Request for Quotation)
- Vendor performance tracking
- Inventory optimization
- Route planning
- Shipment tracking

**Harga**: Rp 7.000.000/tahun
**Target**: Koperasi pemasaran, distribusi

### 2.4 Service Modules

#### 2.4.1 Service Management Module
**Coverage**:
- Service catalog dan pricing
- Booking dan scheduling
- Resource management
- Service delivery tracking
- Customer satisfaction
- Billing dan invoicing

**Fitur Khusus**:
- Resource calendar
- Service level agreement (SLA)
- Mobile workforce management
- Service analytics
- Automated billing

**Harga**: Rp 6.000.000/tahun
**Target**: Koperasi jasa, transportasi

#### 2.4.2 Membership Management Module
**Coverage**:
- Tiered membership
- Benefits management
- Loyalty program
- Communication tools
- Event management
- Feedback system

**Fitur Khusus**:
- Membership card
- Points system
- Mobile app integration
- Email/SMS notification
- Survey system

**Harga**: Rp 4.000.000/tahun
**Target**: Semua jenis koperasi dengan fokus member engagement

### 2.5 Advanced Modules

#### 2.5.1 E-Commerce Module
**Coverage**:
- Online store frontend
- Product catalog management
- Shopping cart dan checkout
- Payment gateway integration
- Order management
- Shipping management

**Fitur Khusus**:
- Mobile commerce
- Social media integration
- SEO optimization
- Customer reviews
- Affiliate program

**Harga**: Rp 8.000.000/tahun
**Target**: Koperasi dengan pemasaran online

#### 2.5.2 Analytics & BI Module
**Coverage**:
- Business intelligence dashboard
- Advanced analytics
- Predictive modeling
- Custom report builder
- Data visualization
- Performance KPI tracking

**Fitur Khusus**:
- Real-time analytics
- Machine learning insights
- Custom KPI
- Executive dashboard
- Mobile analytics

**Harga**: Rp 10.000.000/tahun
**Target**: Koperasi besar dengan kebutuhan analytics tinggi

#### 2.5.3 Mobile App Module
**Coverage**:
- Native mobile apps (iOS/Android)
- Member self-service
- Push notifications
- Offline mode
- Biometric authentication
- Mobile payment

**Fitur Khusus**:
- QR code scanning
- Location services
- Camera integration
- Offline synchronization
- App analytics

**Harga**: Rp 12.000.000/tahun
**Target**: Koperasi dengan mobile-first strategy

---

## 3. Modular Architecture Design

### 3.1 System Architecture

```
┌─────────────────────────────────────────────────────────────┐
│                    Modular System Architecture                │
├─────────────────────────────────────────────────────────────┤
│  Presentation Layer                                          │
│  ├─ Web Dashboard (Core)                                   │
│  ├─ Mobile Apps (Optional)                                 │
│  ├─ Public Website (Optional)                              │
│  └─ API Gateway                                            │
├─────────────────────────────────────────────────────────────┤
│  Business Logic Layer                                       │
│  ├─ Core Services (Foundation)                            │
│  ├─ Financial Services (Modular)                          │
│  ├─ Operational Services (Modular)                        │
│  ├─ Service Services (Modular)                            │
│  └─ Advanced Services (Modular)                           │
├─────────────────────────────────────────────────────────────┤
│  Data Layer                                                │
│  ├─ Core Database (Tenant-specific)                      │
│  ├─ Module-specific Schemas                               │
│  ├─ Shared Data (Master)                                  │
│  └─ File Storage                                           │
├─────────────────────────────────────────────────────────────┤
│  Integration Layer                                         │
│  ├─ Payment Gateways                                      │
│  ├─ Third-party APIs                                       │
│  ├─ Banking Integration                                   │
│  └─ External Systems                                       │
└─────────────────────────────────────────────────────────────┘
```

### 3.2 Module Structure

#### 3.2.1 Module Definition Standard
```php
<?php
// Base Module Interface
interface ModuleInterface
{
    public function getName(): string;
    public function getVersion(): string;
    public function getDependencies(): array;
    public function getPermissions(): array;
    public function getDatabaseMigrations(): array;
    public function getMenuItems(): array;
    public function getAPIRoutes(): array;
    public function getSettings(): array;
    public function install(Tenant $tenant): bool;
    public function uninstall(Tenant $tenant): bool;
    public function update(Tenant $tenant, string $fromVersion, string $toVersion): bool;
}

// Base Module Implementation
abstract class BaseModule implements ModuleInterface
{
    protected $tenant;
    protected $config;
    
    public function __construct(Tenant $tenant, array $config = [])
    {
        $this->tenant = $tenant;
        $this->config = $config;
    }
    
    public function getDependencies(): array
    {
        return ['foundation', 'compliance'];
    }
    
    public function install(Tenant $tenant): bool
    {
        try {
            // Run database migrations
            $this->runMigrations($tenant);
            
            // Seed initial data
            $this->seedData($tenant);
            
            // Create permissions
            $this->createPermissions($tenant);
            
            // Setup menu items
            $this->createMenuItems($tenant);
            
            // Configure default settings
            $this->configureSettings($tenant);
            
            return true;
        } catch (Exception $e) {
            Log::error("Failed to install module: " . $e->getMessage());
            return false;
        }
    }
    
    public function uninstall(Tenant $tenant): bool
    {
        try {
            // Check dependencies
            if ($this->hasDependents($tenant)) {
                throw new Exception("Cannot uninstall module with active dependents");
            }
            
            // Remove menu items
            $this->removeMenuItems($tenant);
            
            // Remove permissions
            $this->removePermissions($tenant);
            
            // Archive data (don't delete)
            $this->archiveData($tenant);
            
            // Remove database tables
            $this->removeTables($tenant);
            
            return true;
        } catch (Exception $e) {
            Log::error("Failed to uninstall module: " . $e->getMessage());
            return false;
        }
    }
}
```

#### 3.2.2 Module Registry
```php
<?php
// Module Registry
class ModuleRegistry
{
    private static $modules = [];
    private static $installedModules = [];
    
    public static function registerModule(string $className): void
    {
        if (!class_exists($className)) {
            throw new Exception("Module class not found: $className");
        }
        
        $module = new $className();
        
        if (!$module instanceof ModuleInterface) {
            throw new Exception("Module must implement ModuleInterface");
        }
        
        self::$modules[$module->getName()] = [
            'class' => $className,
            'name' => $module->getName(),
            'version' => $module->getVersion(),
            'dependencies' => $module->getDependencies(),
            'permissions' => $module->getPermissions(),
            'menu_items' => $module->getMenuItems(),
            'api_routes' => $module->getAPIRoutes(),
            'settings' => $module->getSettings()
        ];
    }
    
    public static function getAvailableModules(): array
    {
        return self::$modules;
    }
    
    public static function getModule(string $name): ?array
    {
        return self::$modules[$name] ?? null;
    }
    
    public static function installModule(Tenant $tenant, string $moduleName): bool
    {
        $moduleInfo = self::getModule($moduleName);
        if (!$moduleInfo) {
            throw new Exception("Module not found: $moduleName");
        }
        
        // Check dependencies
        foreach ($moduleInfo['dependencies'] as $dependency) {
            if (!self::isModuleInstalled($tenant, $dependency)) {
                throw new Exception("Dependency not installed: $dependency");
            }
        }
        
        // Install module
        $module = new $moduleInfo['class']($tenant);
        $result = $module->install($tenant);
        
        if ($result) {
            self::markModuleInstalled($tenant, $moduleName, $moduleInfo['version']);
        }
        
        return $result;
    }
    
    public static function uninstallModule(Tenant $tenant, string $moduleName): bool
    {
        $moduleInfo = self::getModule($moduleName);
        if (!$moduleInfo) {
            throw new Exception("Module not found: $moduleName");
        }
        
        // Check if module is installed
        if (!self::isModuleInstalled($tenant, $moduleName)) {
            throw new Exception("Module not installed: $moduleName");
        }
        
        // Check dependents
        if (self::hasDependents($tenant, $moduleName)) {
            throw new Exception("Cannot uninstall module with active dependents");
        }
        
        // Uninstall module
        $module = new $moduleInfo['class']($tenant);
        $result = $module->uninstall($tenant);
        
        if ($result) {
            self::markModuleUninstalled($tenant, $moduleName);
        }
        
        return $result;
    }
    
    public static function getInstalledModules(Tenant $tenant): array
    {
        if (!isset(self::$installedModules[$tenant->id])) {
            self::loadInstalledModules($tenant);
        }
        
        return self::$installedModules[$tenant->id];
    }
    
    public static function isModuleInstalled(Tenant $tenant, string $moduleName): bool
    {
        $installedModules = self::getInstalledModules($tenant);
        return isset($installedModules[$moduleName]);
    }
}
```

### 3.3 Module Implementation Examples

#### 3.3.1 Simpan Pinjam Module
```php
<?php
// Simpan Pinjam Module Implementation
class SimpanPinjamModule extends BaseModule
{
    public function getName(): string
    {
        return 'simpan_pinjam';
    }
    
    public function getVersion(): string
    {
        return '1.0.0';
    }
    
    public function getDependencies(): array
    {
        return ['foundation', 'compliance'];
    }
    
    public function getPermissions(): array
    {
        return [
            'simpanan.view' => 'View savings data',
            'simpanan.create' => 'Create new savings',
            'simpanan.edit' => 'Edit savings data',
            'simpanan.delete' => 'Delete savings data',
            'pinjaman.view' => 'View loan data',
            'pinjaman.create' => 'Create new loan',
            'pinjaman.approve' => 'Approve loan applications',
            'pinjaman.edit' => 'Edit loan data',
            'pinjaman.delete' => 'Delete loan data',
            'angsuran.view' => 'View installment data',
            'angsuran.process' => 'Process loan payments',
            'shu.view' => 'View SHU data',
            'shu.calculate' => 'Calculate SHU',
            'shu.distribute' => 'Distribute SHU'
        ];
    }
    
    public function getMenuItems(): array
    {
        return [
            [
                'name' => 'Simpanan',
                'icon' => 'fa-piggy-bank',
                'route' => 'savings.index',
                'permissions' => ['simpanan.view'],
                'children' => [
                    [
                        'name' => 'Data Simpanan',
                        'route' => 'savings.index',
                        'permissions' => ['simpanan.view']
                    ],
                    [
                        'name' => 'Jenis Simpanan',
                        'route' => 'savings-types.index',
                        'permissions' => ['simpanan.view']
                    ],
                    [
                        'name' => 'Transaksi',
                        'route' => 'savings.transactions',
                        'permissions' => ['simpanan.view']
                    ]
                ]
            ],
            [
                'name' => 'Pinjaman',
                'icon' => 'fa-hand-holding-usd',
                'route' => 'loans.index',
                'permissions' => ['pinjaman.view'],
                'children' => [
                    [
                        'name' => 'Data Pinjaman',
                        'route' => 'loans.index',
                        'permissions' => ['pinjaman.view']
                    ],
                    [
                        'name' => 'Jenis Pinjaman',
                        'route' => 'loan-types.index',
                        'permissions' => ['pinjaman.view']
                    ],
                    [
                        'name' => 'Pengajuan',
                        'route' => 'loan-applications.index',
                        'permissions' => ['pinjaman.view']
                    ],
                    [
                        'name' => 'Angsuran',
                        'route' => 'installments.index',
                        'permissions' => ['angsuran.view']
                    ]
                ]
            ],
            [
                'name' => 'SHU',
                'icon' => 'fa-chart-pie',
                'route' => 'shu.index',
                'permissions' => ['shu.view'],
                'children' => [
                    [
                        'name' => 'Perhitungan SHU',
                        'route' => 'shu.calculation',
                        'permissions' => ['shu.calculate']
                    ],
                    [
                        'name' => 'Pembagian SHU',
                        'route' => 'shu.distribution',
                        'permissions' => ['shu.distribute']
                    ]
                ]
            ]
        ];
    }
    
    public function getAPIRoutes(): array
    {
        return [
            // Savings API
            'GET /api/savings' => 'SavingsController@index',
            'POST /api/savings' => 'SavingsController@store',
            'GET /api/savings/{id}' => 'SavingsController@show',
            'PUT /api/savings/{id}' => 'SavingsController@update',
            'DELETE /api/savings/{id}' => 'SavingsController@destroy',
            
            // Savings Types API
            'GET /api/savings-types' => 'SavingsTypesController@index',
            'POST /api/savings-types' => 'SavingsTypesController@store',
            'GET /api/savings-types/{id}' => 'SavingsTypesController@show',
            'PUT /api/savings-types/{id}' => 'SavingsTypesController@update',
            'DELETE /api/savings-types/{id}' => 'SavingsTypesController@destroy',
            
            // Loans API
            'GET /api/loans' => 'LoansController@index',
            'POST /api/loans' => 'LoansController@store',
            'GET /api/loans/{id}' => 'LoansController@show',
            'PUT /api/loans/{id}' => 'LoansController@update',
            'DELETE /api/loans/{id}' => 'LoansController@destroy',
            
            // Loan Applications API
            'GET /api/loan-applications' => 'LoanApplicationsController@index',
            'POST /api/loan-applications' => 'LoanApplicationsController@store',
            'PUT /api/loan-applications/{id}/approve' => 'LoanApplicationsController@approve',
            'PUT /api/loan-applications/{id}/reject' => 'LoanApplicationsController@reject',
            
            // Installments API
            'GET /api/installments' => 'InstallmentsController@index',
            'POST /api/installments/{id}/pay' => 'InstallmentsController@pay',
            
            // SHU API
            'GET /api/shu' => 'SHUController@index',
            'POST /api/shu/calculate' => 'SHUController@calculate',
            'POST /api/shu/distribute' => 'SHUController@distribute'
        ];
    }
    
    public function getDatabaseMigrations(): array
    {
        return [
            '2024_01_01_000001_create_savings_types_table',
            '2024_01_01_000002_create_savings_table',
            '2024_01_01_000003_create_loan_types_table',
            '2024_01_01_000004_create_loans_table',
            '2024_01_01_000005_create_loan_applications_table',
            '2024_01_01_000006_create_installments_table',
            '2024_01_01_000007_create_shu_distributions_table',
            '2024_01_01_000008_create_member_shu_table'
        ];
    }
    
    public function getSettings(): array
    {
        return [
            'savings' => [
                'minimum_deposit' => [
                    'type' => 'number',
                    'default' => 10000,
                    'label' => 'Minimal Setoran',
                    'description' => 'Minimal jumlah setoran simpanan'
                ],
                'auto_debet_enabled' => [
                    'type' => 'boolean',
                    'default' => false,
                    'label' => 'Auto Debet Diaktifkan',
                    'description' => 'Aktifkan auto debet simpanan wajib'
                ],
                'interest_calculation_method' => [
                    'type' => 'select',
                    'default' => 'monthly',
                    'options' => ['daily', 'weekly', 'monthly', 'yearly'],
                    'label' => 'Metode Perhitungan Bunga',
                    'description' => 'Metode perhitungan bunga simpanan'
                ]
            ],
            'loans' => [
                'maximum_loan_amount' => [
                    'type' => 'number',
                    'default' => 50000000,
                    'label' => 'Maksimal Pinjaman',
                    'description' => 'Maksimal jumlah pinjaman per anggota'
                ],
                'approval_required' => [
                    'type' => 'boolean',
                    'default' => true,
                    'label' => 'Persetujuan Required',
                    'description' => 'Apakah pinjaman perlu persetujuan admin'
                ],
                'late_payment_penalty_rate' => [
                    'type' => 'number',
                    'default' => 2,
                    'label' => 'Denda Keterlambatan (%)',
                    'description' => 'Persentase denda untuk keterlambatan pembayaran'
                ]
            ],
            'shu' => [
                'calculation_method' => [
                    'type' => 'select',
                    'default' => 'activity_based',
                    'options' => ['equal', 'savings_based', 'activity_based', 'hybrid'],
                    'label' => 'Metode Perhitungan SHU',
                    'description' => 'Metode perhitungan pembagian SHU'
                ],
                'jasa_anggota_percentage' => [
                    'type' => 'number',
                    'default' => 40,
                    'label' => 'Persentase Jasa Anggota (%)',
                    'description' => 'Persentase SHU untuk jasa anggota'
                ]
            ]
        ];
    }
    
    protected function runMigrations(Tenant $tenant): void
    {
        $migrator = new DatabaseMigrator($tenant);
        
        foreach ($this->getDatabaseMigrations() as $migration) {
            $migrator->run($migration);
        }
    }
    
    protected function seedData(Tenant $tenant): void
    {
        // Seed default savings types
        $defaultSavingsTypes = [
            ['name' => 'Simpanan Pokok', 'is_mandatory' => true, 'minimum_amount' => 100000],
            ['name' => 'Simpanan Wajib', 'is_mandatory' => true, 'minimum_amount' => 50000],
            ['name' => 'Simpanan Sukarela', 'is_mandatory' => false, 'minimum_amount' => 10000]
        ];
        
        foreach ($defaultSavingsTypes as $type) {
            SavingsType::create([
                'tenant_id' => $tenant->id,
                'name' => $type['name'],
                'is_mandatory' => $type['is_mandatory'],
                'minimum_amount' => $type['minimum_amount'],
                'interest_rate' => 0,
                'status' => 'active'
            ]);
        }
        
        // Seed default loan types
        $defaultLoanTypes = [
            ['name' => 'Pinjaman Reguler', 'maximum_amount' => 50000000, 'interest_rate' => 12],
            ['name' => 'Pinjaman Darurat', 'maximum_amount' => 10000000, 'interest_rate' => 6],
            ['name' => 'Pinjaman Investasi', 'maximum_amount' => 100000000, 'interest_rate' => 15]
        ];
        
        foreach ($defaultLoanTypes as $type) {
            LoanType::create([
                'tenant_id' => $tenant->id,
                'name' => $type['name'],
                'maximum_amount' => $type['maximum_amount'],
                'interest_rate' => $type['interest_rate'],
                'maximum_tenure' => 24,
                'collateral_required' => false,
                'processing_fee' => 2,
                'status' => 'active'
            ]);
        }
    }
}
```

#### 3.3.2 Inventory & Sales Module
```php
<?php
// Inventory & Sales Module Implementation
class InventorySalesModule extends BaseModule
{
    public function getName(): string
    {
        return 'inventory_sales';
    }
    
    public function getVersion(): string
    {
        return '1.0.0';
    }
    
    public function getDependencies(): array
    {
        return ['foundation', 'compliance'];
    }
    
    public function getPermissions(): array
    {
        return [
            'products.view' => 'View product data',
            'products.create' => 'Create new product',
            'products.edit' => 'Edit product data',
            'products.delete' => 'Delete product data',
            'inventory.view' => 'View inventory data',
            'inventory.adjust' => 'Adjust inventory',
            'inventory.transfer' => 'Transfer inventory',
            'sales.view' => 'View sales data',
            'sales.create' => 'Create new sale',
            'sales.edit' => 'Edit sale data',
            'sales.delete' => 'Delete sale data',
            'suppliers.view' => 'View supplier data',
            'suppliers.create' => 'Create new supplier',
            'suppliers.edit' => 'Edit supplier data',
            'suppliers.delete' => 'Delete supplier data',
            'purchase.view' => 'View purchase data',
            'purchase.create' => 'Create new purchase',
            'purchase.edit' => 'Edit purchase data',
            'purchase.delete' => 'Delete purchase data'
        ];
    }
    
    public function getMenuItems(): array
    {
        return [
            [
                'name' => 'Inventory',
                'icon' => 'fa-warehouse',
                'route' => 'inventory.index',
                'permissions' => ['inventory.view'],
                'children' => [
                    [
                        'name' => 'Produk',
                        'route' => 'products.index',
                        'permissions' => ['products.view']
                    ],
                    [
                        'name' => 'Stok',
                        'route' => 'inventory.index',
                        'permissions' => ['inventory.view']
                    ],
                    [
                        'name' => 'Supplier',
                        'route' => 'suppliers.index',
                        'permissions' => ['suppliers.view']
                    ],
                    [
                        'name' => 'Pembelian',
                        'route' => 'purchases.index',
                        'permissions' => ['purchase.view']
                    ]
                ]
            ],
            [
                'name' => 'Penjualan',
                'icon' => 'fa-shopping-cart',
                'route' => 'sales.index',
                'permissions' => ['sales.view'],
                'children' => [
                    [
                        'name' => 'POS',
                        'route' => 'pos.index',
                        'permissions' => ['sales.create']
                    ],
                    [
                        'name' => 'Riwayat Penjualan',
                        'route' => 'sales.index',
                        'permissions' => ['sales.view']
                    ],
                    [
                        'name' => 'Laporan Penjualan',
                        'route' => 'sales.reports',
                        'permissions' => ['sales.view']
                    ]
                ]
            ]
        ];
    }
    
    public function getAPIRoutes(): array
    {
        return [
            // Products API
            'GET /api/products' => 'ProductsController@index',
            'POST /api/products' => 'ProductsController@store',
            'GET /api/products/{id}' => 'ProductsController@show',
            'PUT /api/products/{id}' => 'ProductsController@update',
            'DELETE /api/products/{id}' => 'ProductsController@destroy',
            
            // Inventory API
            'GET /api/inventory' => 'InventoryController@index',
            'POST /api/inventory/adjust' => 'InventoryController@adjust',
            'POST /api/inventory/transfer' => 'InventoryController@transfer',
            
            // Sales API
            'GET /api/sales' => 'SalesController@index',
            'POST /api/sales' => 'SalesController@store',
            'GET /api/sales/{id}' => 'SalesController@show',
            'PUT /api/sales/{id}' => 'SalesController@update',
            'DELETE /api/sales/{id}' => 'SalesController@destroy',
            
            // POS API
            'GET /api/pos/products' => 'POSController@products',
            'POST /api/pos/checkout' => 'POSController@checkout',
            
            // Suppliers API
            'GET /api/suppliers' => 'SuppliersController@index',
            'POST /api/suppliers' => 'SuppliersController@store',
            'GET /api/suppliers/{id}' => 'SuppliersController@show',
            'PUT /api/suppliers/{id}' => 'SuppliersController@update',
            'DELETE /api/suppliers/{id}' => 'SuppliersController@destroy',
            
            // Purchases API
            'GET /api/purchases' => 'PurchasesController@index',
            'POST /api/purchases' => 'PurchasesController@store',
            'GET /api/purchases/{id}' => 'PurchasesController@show',
            'PUT /api/purchases/{id}' => 'PurchasesController@update',
            'DELETE /api/purchases/{id}' => 'PurchasesController@destroy'
        ];
    }
    
    public function getDatabaseMigrations(): array
    {
        return [
            '2024_01_01_000010_create_categories_table',
            '2024_01_01_000011_create_suppliers_table',
            '2024_01_01_000012_create_products_table',
            '2024_01_01_000013_create_inventory_table',
            '2024_01_01_000014_create_purchases_table',
            '2024_01_01_000015_create_purchase_items_table',
            '2024_01_01_000016_create_sales_table',
            '2024_01_01_000017_create_sale_items_table',
            '2024_01_01_000018_create_price_levels_table',
            '2024_01_01_000019_create_promotions_table'
        ];
    }
    
    public function getSettings(): array
    {
        return [
            'inventory' => [
                'low_stock_threshold' => [
                    'type' => 'number',
                    'default' => 10,
                    'label' => 'Batas Stok Minimum',
                    'description' => 'Alert jika stok kurang dari jumlah ini'
                ],
                'auto_reorder_point' => [
                    'type' => 'boolean',
                    'default' => false,
                    'label' => 'Auto Reorder Point',
                    'description' => 'Otomatis buat purchase order saat stok minimum'
                ],
                'stock_valuation_method' => [
                    'type' => 'select',
                    'default' => 'fifo',
                    'options' => ['fifo', 'lifo', 'average'],
                    'label' => 'Metode Valuasi Stok',
                    'description' => 'Metode perhitungan nilai stok'
                ]
            ],
            'sales' => [
                'default_tax_rate' => [
                    'type' => 'number',
                    'default' => 11,
                    'label' => 'Pajak Default (%)',
                    'description' => 'Persentase pajak default untuk penjualan'
                ],
                'enable_discount' => [
                    'type' => 'boolean',
                    'default' => true,
                    'label' => 'Aktifkan Diskon',
                    'description' => 'Izinkan diskon pada penjualan'
                ],
                'max_discount_percentage' => [
                    'type' => 'number',
                    'default' => 50,
                    'label' => 'Maksimal Diskon (%)',
                    'description' => 'Persentase diskon maksimal yang diizinkan'
                ],
                'receipt_template' => [
                    'type' => 'select',
                    'default' => 'standard',
                    'options' => ['standard', 'detailed', 'simple'],
                    'label' => 'Template Struk',
                    'description' => 'Template untuk cetak struk penjualan'
                ]
            ]
        ];
    }
}
```

---

## 4. Pricing Strategy

### 4.1 Module Pricing Structure

#### 4.1.1 Core Modules (Wajib)
| Module | Harga/tahun | Target | Fitur Utama |
|--------|-------------|---------|-------------|
| Foundation | Rp 5.000.000 | Semua | Manajemen anggota, akuntansi dasar |
| Compliance | Rp 3.000.000 | Semua | Laporan RAT, OJK, pajak |

**Total Core**: Rp 8.000.000/tahun

#### 4.1.2 Financial Modules
| Module | Harga/tahun | Target | ROI Estimasi |
|--------|-------------|---------|-------------|
| Simpan Pinjam | Rp 7.000.000 | KSP, KSU | 3-6 bulan |
| Advanced Accounting | Rp 5.000.000 | Koperasi besar | 6-12 bulan |

#### 4.1.3 Operational Modules
| Module | Harga/tahun | Target | ROI Estimasi |
|--------|-------------|---------|-------------|
| Inventory & Sales | Rp 6.000.000 | Konsumsi, KSU | 4-8 bulan |
| Production | Rp 8.000.000 | Produksi, industri | 6-12 bulan |
| Supply Chain | Rp 7.000.000 | Pemasaran, distribusi | 8-15 bulan |

#### 4.1.4 Service Modules
| Module | Harga/tahun | Target | ROI Estimasi |
|--------|-------------|---------|-------------|
| Service Management | Rp 6.000.000 | Jasa, transportasi | 5-10 bulan |
| Membership Management | Rp 4.000.000 | Semua jenis | 3-6 bulan |

#### 4.1.5 Advanced Modules
| Module | Harga/tahun | Target | ROI Estimasi |
|--------|-------------|---------|-------------|
| E-Commerce | Rp 8.000.000 | Pemasaran online | 8-15 bulan |
| Analytics & BI | Rp 10.000.000 | Koperasi besar | 12-24 bulan |
| Mobile App | Rp 12.000.000 | Mobile-first | 15-30 bulan |

### 4.2 Package Bundles

#### 4.2.1 Starter Package
**Modules**: Foundation + Compliance + Membership Management
**Harga**: Rp 12.000.000/tahun (diskon 20% dari Rp 15.000.000)
**Target**: Koperasi kecil (< 100 anggota)

#### 4.2.2 Professional Package
**Modules**: Starter + Simpan Pinjam + Inventory & Sales
**Harga**: Rp 22.000.000/tahun (diskon 15% dari Rp 26.000.000)
**Target**: KSP dan KSU menengah (100-500 anggota)

#### 4.2.3 Enterprise Package
**Modules**: Professional + Advanced Accounting + Analytics & BI
**Harga**: Rp 35.000.000/tahun (diskon 12% dari Rp 40.000.000)
**Target**: Koperasi besar (> 500 anggota)

#### 4.2.4 Complete Package
**Modules**: Semua modul yang tersedia
**Harga**: Rp 50.000.000/tahun (diskon 25% dari Rp 67.000.000)
**Target**: KSU besar dengan multi-unit usaha

### 4.3 Pricing Strategy Details

#### 4.3.1 Volume Discounts
- **5-10 tenants**: 10% discount
- **11-25 tenants**: 15% discount
- **26-50 tenants**: 20% discount
- **50+ tenants**: 25% discount

#### 4.3.2 Annual vs Monthly
- **Annual**: Harga tahunan (diskon 20%)
- **Monthly**: 10% dari harga tahunan per bulan
- **Quarterly**: 27% dari harga tahunan per quarter

#### 4.3.3 Custom Pricing
- **Non-profit**: 30% discount
- **Educational**: 25% discount
- **Government**: 20% discount
- **Startup**: 15% discount untuk tahun pertama

---

## 5. Tenant Module Selection Guide

### 5.1 Decision Tree untuk Pemilihan Modul

```php
<?php
// Module Selection Helper
class ModuleSelectionHelper
{
    public static function recommendModules(array $cooperativeData): array
    {
        $recommendations = [
            'core' => ['foundation', 'compliance'],
            'recommended' => [],
            'optional' => [],
            'not_recommended' => []
        ];
        
        // Core modules (always required)
        $recommendations['core'] = ['foundation', 'compliance'];
        
        // Type-based recommendations
        switch ($cooperativeData['type']) {
            case 'simpan_pinjam':
                $recommendations['recommended'][] = 'simpan_pinjam';
                $recommendations['recommended'][] = 'membership_management';
                break;
                
            case 'konsumsi':
                $recommendations['recommended'][] = 'inventory_sales';
                $recommendations['recommended'][] = 'membership_management';
                break;
                
            case 'produksi':
                $recommendations['recommended'][] = 'production';
                $recommendations['recommended'][] = 'supply_chain';
                break;
                
            case 'pemasaran':
                $recommendations['recommended'][] = 'supply_chain';
                $recommendations['recommended'][] = 'inventory_sales';
                break;
                
            case 'jasa':
                $recommendations['recommended'][] = 'service_management';
                $recommendations['recommended'][] = 'membership_management';
                break;
                
            case 'serba_usaha':
                $recommendations['recommended'][] = 'simpan_pinjam';
                $recommendations['recommended'][] = 'inventory_sales';
                $recommendations['recommended'][] = 'membership_management';
                break;
        }
        
        // Size-based recommendations
        if ($cooperativeData['member_count'] > 500) {
            $recommendations['recommended'][] = 'advanced_accounting';
            $recommendations['optional'][] = 'analytics_bi';
            $recommendations['optional'][] = 'mobile_app';
        }
        
        if ($cooperativeData['member_count'] > 1000) {
            $recommendations['recommended'][] = 'analytics_bi';
            $recommendations['recommended'][] = 'mobile_app';
        }
        
        // Digital maturity recommendations
        if ($cooperativeData['digital_maturity'] === 'high') {
            $recommendations['optional'][] = 'ecommerce';
            $recommendations['optional'][] = 'mobile_app';
        }
        
        // Budget constraints
        if ($cooperativeData['budget'] < 20000000) {
            $recommendations['not_recommended'] = ['analytics_bi', 'mobile_app', 'ecommerce'];
        }
        
        return $recommendations;
    }
    
    public static function calculateTotalCost(array $modules): int
    {
        $totalCost = 0;
        $modulePrices = self::getModulePrices();
        
        foreach ($modules as $module) {
            $totalCost += $modulePrices[$module] ?? 0;
        }
        
        return $totalCost;
    }
    
    public static function suggestPackage(array $cooperativeData): array
    {
        $memberCount = $cooperativeData['member_count'];
        $type = $cooperativeData['type'];
        $budget = $cooperativeData['budget'];
        
        if ($memberCount < 100 && $budget < 15000000) {
            return [
                'package' => 'starter',
                'modules' => ['foundation', 'compliance', 'membership_management'],
                'cost' => 12000000,
                'description' => 'Cocok untuk koperasi kecil yang baru memulai digitalisasi'
            ];
        }
        
        if ($memberCount < 500 && $budget < 30000000) {
            $modules = ['foundation', 'compliance', 'membership_management'];
            
            if ($type === 'simpan_pinjam') {
                $modules[] = 'simpan_pinjam';
            } elseif ($type === 'konsumsi') {
                $modules[] = 'inventory_sales';
            } elseif ($type === 'serba_usaha') {
                $modules[] = 'simpan_pinjam';
                $modules[] = 'inventory_sales';
            }
            
            return [
                'package' => 'professional',
                'modules' => $modules,
                'cost' => self::calculateTotalCost($modules),
                'description' => 'Cocok untuk koperasi menengah dengan kebutuhan spesifik'
            ];
        }
        
        if ($memberCount >= 500 && $budget >= 30000000) {
            $modules = ['foundation', 'compliance', 'membership_management', 'simpan_pinjam', 'inventory_sales'];
            
            if ($budget >= 40000000) {
                $modules[] = 'advanced_accounting';
            }
            
            if ($budget >= 50000000) {
                $modules[] = 'analytics_bi';
            }
            
            return [
                'package' => 'enterprise',
                'modules' => $modules,
                'cost' => self::calculateTotalCost($modules),
                'description' => 'Cocok untuk koperasi besar dengan kebutuhan komprehensif'
            ];
        }
        
        return [
            'package' => 'custom',
            'modules' => self::recommendModules($cooperativeData)['recommended'],
            'cost' => 0,
            'description' => 'Paket kustom sesuai kebutuhan spesifik'
        ];
    }
}
```

### 5.2 Use Cases dan Rekomendasi

#### 5.2.1 KSP Simpan Pinjam Kecil
**Profil**:
- Jenis: Koperasi Simpan Pinjam
- Anggota: 50-100 orang
- Omzet: Rp 50-100 juta/tahun
- Budget: Rp 15-20 juta/tahun

**Modul yang Direkomendasikan**:
1. Foundation (Wajib) - Rp 5.000.000
2. Compliance (Wajib) - Rp 3.000.000
3. Simpan Pinjam - Rp 7.000.000
4. Membership Management - Rp 4.000.000

**Total**: Rp 19.000.000/tahun

**ROI**: 6-9 bulan (dari efisiensi proses dan reduced manual work)

#### 5.2.2 KSU Serba Usaha Menengah
**Profil**:
- Jenis: Koperasi Serba Usaha
- Anggota: 200-500 orang
- Omzet: Rp 500 juta - 1 miliar/tahun
- Budget: Rp 30-40 juta/tahun

**Modul yang Direkomendasikan**:
1. Foundation (Wajib) - Rp 5.000.000
2. Compliance (Wajib) - Rp 3.000.000
3. Simpan Pinjam - Rp 7.000.000
4. Inventory & Sales - Rp 6.000.000
5. Membership Management - Rp 4.000.000
6. Advanced Accounting - Rp 5.000.000

**Total**: Rp 30.000.000/tahun

**ROI**: 8-12 bulan (dari multi-unit efficiency)

#### 5.2.3 Koperasi Produksi Besar
**Profil**:
- Jenis: Koperasi Produksi
- Anggota: 1000+ orang
- Omzet: Rp 2+ miliar/tahun
- Budget: Rp 50+ juta/tahun

**Modul yang Direkomendasikan**:
1. Foundation (Wajib) - Rp 5.000.000
2. Compliance (Wajib) - Rp 3.000.000
3. Production - Rp 8.000.000
4. Supply Chain - Rp 7.000.000
5. Advanced Accounting - Rp 5.000.000
6. Analytics & BI - Rp 10.000.000
7. Mobile App - Rp 12.000.000

**Total**: Rp 50.000.000/tahun

**ROI**: 12-18 bulan (dari operational excellence)

---

## 6. Implementation Strategy

### 6.1 Module Development Phases

#### 6.1.1 Phase 1: Core Modules (Months 1-3)
**Priority**: Critical Foundation
**Modules**:
- Foundation Module
- Compliance Module
- Module Registry System
- Basic Tenant Management

**Deliverables**:
- Complete core functionality
- Module installation/uninstallation system
- Basic user management
- Compliance reporting framework

#### 6.1.2 Phase 2: Financial Modules (Months 4-6)
**Priority**: High Demand
**Modules**:
- Simpan Pinjam Module
- Advanced Accounting Module
- Membership Management Module

**Deliverables**:
- Complete financial system
- SHU calculation and distribution
- Advanced reporting
- Mobile app basic features

#### 6.1.3 Phase 3: Operational Modules (Months 7-9)
**Priority**: Market Expansion
**Modules**:
- Inventory & Sales Module
- Production Module
- Service Management Module

**Deliverables**:
- POS system
- Production management
- Service booking system
- Supply chain management

#### 6.1.4 Phase 4: Advanced Modules (Months 10-12)
**Priority**: Premium Features
**Modules**:
- E-Commerce Module
- Analytics & BI Module
- Mobile App Module

**Deliverables**:
- Online store
- Advanced analytics
- Native mobile apps
- API integrations

### 6.2 Module Marketplace

#### 6.2.1 Marketplace Features
```php
<?php
// Module Marketplace
class ModuleMarketplace
{
    public static function getAvailableModules(): array
    {
        return [
            'simpan_pinjam' => [
                'name' => 'Simpan Pinjam',
                'description' => 'Complete savings and loan management system',
                'price' => 7000000,
                'category' => 'financial',
                'developer' => 'Core Team',
                'rating' => 4.8,
                'reviews' => 156,
                'demo_url' => 'https://demo.koperasi.com/simpan-pinjam',
                'documentation' => 'https://docs.koperasi.com/simpan-pinjam',
                'features' => [
                    'Multi-jenis simpanan',
                    'Credit scoring',
                    'SHU otomatis',
                    'Mobile banking',
                    'Laporan OJK'
                ],
                'requirements' => [
                    'foundation' => '>=1.0.0',
                    'compliance' => '>=1.0.0'
                ],
                'compatible_with' => ['ksp', 'ksu', 'koperasi_karyawan'],
                'trial_days' => 14,
                'support_level' => 'premium'
            ],
            'inventory_sales' => [
                'name' => 'Inventory & Sales',
                'description' => 'Complete inventory and POS system',
                'price' => 6000000,
                'category' => 'operational',
                'developer' => 'Core Team',
                'rating' => 4.6,
                'reviews' => 98,
                'demo_url' => 'https://demo.koperasi.com/inventory-sales',
                'documentation' => 'https://docs.koperasi.com/inventory-sales',
                'features' => [
                    'POS system',
                    'Inventory management',
                    'Supplier management',
                    'Barcode scanning',
                    'Sales reporting'
                ],
                'requirements' => [
                    'foundation' => '>=1.0.0',
                    'compliance' => '>=1.0.0'
                ],
                'compatible_with' => ['konsumsi', 'ksu', 'koperasi_karyawan'],
                'trial_days' => 14,
                'support_level' => 'standard'
            ]
            // ... other modules
        ];
    }
    
    public static function purchaseModule(Tenant $tenant, string $moduleName): bool
    {
        $module = self::getAvailableModules()[$moduleName] ?? null;
        if (!$module) {
            throw new Exception("Module not found: $moduleName");
        }
        
        // Check compatibility
        if (!self::isCompatible($tenant, $module)) {
            throw new Exception("Module not compatible with tenant setup");
        }
        
        // Process payment
        $paymentResult = PaymentProcessor::processPayment($tenant, $module['price']);
        if (!$paymentResult['success']) {
            throw new Exception("Payment failed: " . $paymentResult['message']);
        }
        
        // Install module
        $installResult = ModuleRegistry::installModule($tenant, $moduleName);
        if (!$installResult) {
            throw new Exception("Module installation failed");
        }
        
        // Record purchase
        ModulePurchase::create([
            'tenant_id' => $tenant->id,
            'module_name' => $moduleName,
            'price' => $module['price'],
            'purchase_date' => now(),
            'expiry_date' => now()->addYear(),
            'status' => 'active'
        ]);
        
        // Send confirmation
        NotificationService::sendModulePurchaseConfirmation($tenant, $module);
        
        return true;
    }
    
    public static function cancelSubscription(Tenant $tenant, string $moduleName): bool
    {
        $purchase = ModulePurchase::where('tenant_id', $tenant->id)
                                ->where('module_name', $moduleName)
                                ->where('status', 'active')
                                ->first();
        
        if (!$purchase) {
            throw new Exception("Active purchase not found");
        }
        
        // Update purchase status
        $purchase->update([
            'status' => 'cancelled',
            'cancelled_at' => now()
        ]);
        
        // Schedule module uninstallation
        ModuleUninstallationJob::dispatch($tenant, $moduleName)->delay(now()->addDays(30));
        
        // Send confirmation
        NotificationService::sendModuleCancellationConfirmation($tenant, $moduleName);
        
        return true;
    }
}
```

#### 6.2.2 Third-Party Module Development
```php
<?php
// Third-Party Module SDK
class ThirdPartyModuleSDK
{
    public static function createModule(string $name, string $version): ModuleBuilder
    {
        return new ModuleBuilder($name, $version);
    }
    
    public static function submitModule(ModuleInterface $module): bool
    {
        // Validate module
        $validationResult = self::validateModule($module);
        if (!$validationResult['valid']) {
            throw new Exception("Module validation failed: " . implode(', ', $validationResult['errors']));
        }
        
        // Security scan
        $securityResult = SecurityScanner::scan($module);
        if (!$securityResult['safe']) {
            throw new Exception("Security scan failed: " . implode(', ', $securityResult['issues']));
        }
        
        // Performance test
        $performanceResult = PerformanceTester::test($module);
        if ($performanceResult['score'] < 80) {
            throw new Exception("Performance test failed: Score {$performanceResult['score']}/100");
        }
        
        // Submit for review
        ModuleSubmission::create([
            'developer_id' => auth()->id(),
            'name' => $module->getName(),
            'version' => $module->getVersion(),
            'code' => serialize($module),
            'status' => 'pending_review',
            'submitted_at' => now()
        ]);
        
        return true;
    }
    
    public static function getModuleDocumentation(): array
    {
        return [
            'getting_started' => 'https://docs.koperasi.com/modules/getting-started',
            'api_reference' => 'https://docs.koperasi.com/modules/api',
            'best_practices' => 'https://docs.koperasi.com/modules/best-practices',
            'security_guidelines' => 'https://docs.koperasi.com/modules/security',
            'performance_guidelines' => 'https://docs.koperasi.com/modules/performance',
            'submission_guidelines' => 'https://docs.koperasi.com/modules/submission'
        ];
    }
}
```

---

## 7. Technical Considerations

### 7.1 Database Design for Modular System

#### 7.1.1 Core Schema
```sql
-- Core tenant management
CREATE TABLE tenants (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(200) NOT NULL,
    legal_number VARCHAR(50) UNIQUE NOT NULL,
    type ENUM('simpan_pinjam', 'konsumsi', 'produksi', 'pemasaran', 'jasa', 'serba_usaha') NOT NULL,
    status ENUM('trial', 'active', 'suspended', 'terminated') NOT NULL DEFAULT 'trial',
    database_name VARCHAR(100) UNIQUE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Module registry
CREATE TABLE modules (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) UNIQUE NOT NULL,
    display_name VARCHAR(200) NOT NULL,
    description TEXT,
    version VARCHAR(20) NOT NULL,
    category ENUM('core', 'financial', 'operational', 'service', 'advanced') NOT NULL,
    developer VARCHAR(100) NOT NULL,
    price_yearly DECIMAL(10,2) NOT NULL,
    status ENUM('active', 'deprecated', 'disabled') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Module dependencies
CREATE TABLE module_dependencies (
    id INT PRIMARY KEY AUTO_INCREMENT,
    module_name VARCHAR(100) NOT NULL,
    dependency_name VARCHAR(100) NOT NULL,
    min_version VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (module_name) REFERENCES modules(name),
    FOREIGN KEY (dependency_name) REFERENCES modules(name),
    UNIQUE KEY unique_dependency (module_name, dependency_name)
);

-- Tenant module subscriptions
CREATE TABLE tenant_modules (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    tenant_id BIGINT NOT NULL,
    module_name VARCHAR(100) NOT NULL,
    version VARCHAR(20) NOT NULL,
    status ENUM('active', 'cancelled', 'expired') NOT NULL DEFAULT 'active',
    purchase_date DATE NOT NULL,
    expiry_date DATE NOT NULL,
    price_paid DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (tenant_id) REFERENCES tenants(id) ON DELETE CASCADE,
    FOREIGN KEY (module_name) REFERENCES modules(name),
    UNIQUE KEY unique_tenant_module (tenant_id, module_name)
);

-- Module permissions
CREATE TABLE module_permissions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    module_name VARCHAR(100) NOT NULL,
    permission_code VARCHAR(100) NOT NULL,
    permission_name VARCHAR(200) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (module_name) REFERENCES modules(name),
    UNIQUE KEY unique_module_permission (module_name, permission_code)
);

-- Tenant user permissions
CREATE TABLE tenant_user_permissions (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    tenant_id BIGINT NOT NULL,
    user_id BIGINT NOT NULL,
    permission_code VARCHAR(100) NOT NULL,
    granted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    granted_by BIGINT,
    FOREIGN KEY (tenant_id) REFERENCES tenants(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_permission (tenant_id, user_id, permission_code)
);
```

#### 7.1.2 Module-Specific Schema Strategy
```php
<?php
// Module Schema Manager
class ModuleSchemaManager
{
    public static function createModuleSchema(Tenant $tenant, string $moduleName): bool
    {
        $connection = DatabaseConnectionManager::getTenantConnection($tenant);
        
        try {
            // Create module-specific tables
            $module = ModuleRegistry::getModule($moduleName);
            $migrations = $module['class']::getDatabaseMigrations();
            
            foreach ($migrations as $migration) {
                $migrationClass = "Database\\Migrations\\{$migration}";
                $migrationInstance = new $migrationClass();
                $migrationInstance->up($connection);
            }
            
            // Create indexes for performance
            self::createModuleIndexes($connection, $moduleName);
            
            // Create foreign keys
            self::createModuleForeignKeys($connection, $moduleName);
            
            return true;
        } catch (Exception $e) {
            Log::error("Failed to create module schema: " . $e->getMessage());
            return false;
        }
    }
    
    public static function dropModuleSchema(Tenant $tenant, string $moduleName): bool
    {
        $connection = DatabaseConnectionManager::getTenantConnection($tenant);
        
        try {
            // Archive data before dropping
            self::archiveModuleData($tenant, $moduleName);
            
            // Drop foreign keys first
            self::dropModuleForeignKeys($connection, $moduleName);
            
            // Drop indexes
            self::dropModuleIndexes($connection, $moduleName);
            
            // Drop tables in reverse order
            $module = ModuleRegistry::getModule($moduleName);
            $migrations = array_reverse($module['class']::getDatabaseMigrations());
            
            foreach ($migrations as $migration) {
                $migrationClass = "Database\\Migrations\\{$migration}";
                $migrationInstance = new $migrationClass();
                $migrationInstance->down($connection);
            }
            
            return true;
        } catch (Exception $e) {
            Log::error("Failed to drop module schema: " . $e->getMessage());
            return false;
        }
    }
    
    private static function archiveModuleData(Tenant $tenant, string $moduleName): void
    {
        $connection = DatabaseConnectionManager::getTenantConnection($tenant);
        
        // Get all tables for the module
        $module = ModuleRegistry::getModule($moduleName);
        $migrations = $module['class']::getDatabaseMigrations();
        
        foreach ($migrations as $migration) {
            $migrationClass = "Database\\Migrations\\{$migration}";
            $migrationInstance = new $migrationClass();
            $tables = $migrationInstance->getTables();
            
            foreach ($tables as $table) {
                // Archive to archive database
                $archiveConnection = DatabaseConnectionManager::getArchiveConnection();
                $archiveTable = "archive_{$tenant->id}_{$table}";
                
                // Create archive table if not exists
                $archiveConnection->exec("CREATE TABLE IF NOT EXISTS $archiveTable LIKE $table");
                
                // Copy data
                $archiveConnection->exec("INSERT INTO $archiveTable SELECT * FROM {$tenant->database_name}.$table");
            }
        }
    }
}
```

### 7.2 API Design for Modular System

#### 7.2.1 Module Management API
```php
<?php
// Module Management API Controller
class ModuleManagementController extends Controller
{
    public function index(Request $request)
    {
        $tenant = $request->tenant();
        
        // Get available modules
        $availableModules = ModuleRegistry::getAvailableModules();
        
        // Get installed modules
        $installedModules = ModuleRegistry::getInstalledModules($tenant);
        
        // Get compatible modules
        $compatibleModules = $this->getCompatibleModules($tenant, $availableModules);
        
        return response()->json([
            'available' => $compatibleModules,
            'installed' => $installedModules,
            'subscriptions' => $tenant->moduleSubscriptions()->with('module')->get()
        ]);
    }
    
    public function install(Request $request, string $moduleName)
    {
        $tenant = $request->tenant();
        
        // Validate module exists
        if (!ModuleRegistry::getModule($moduleName)) {
            return response()->json(['error' => 'Module not found'], 404);
        }
        
        // Check if already installed
        if (ModuleRegistry::isModuleInstalled($tenant, $moduleName)) {
            return response()->json(['error' => 'Module already installed'], 400);
        }
        
        // Check dependencies
        $module = ModuleRegistry::getModule($moduleName);
        foreach ($module['dependencies'] as $dependency) {
            if (!ModuleRegistry::isModuleInstalled($tenant, $dependency)) {
                return response()->json(['error' => "Dependency not installed: $dependency"], 400);
            }
        }
        
        // Process payment
        $paymentResult = $this->processPayment($tenant, $module);
        if (!$paymentResult['success']) {
            return response()->json(['error' => 'Payment failed'], 400);
        }
        
        // Install module
        try {
            $result = ModuleRegistry::installModule($tenant, $moduleName);
            
            if ($result) {
                return response()->json([
                    'message' => 'Module installed successfully',
                    'module' => $moduleName
                ]);
            } else {
                return response()->json(['error' => 'Installation failed'], 500);
            }
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    
    public function uninstall(Request $request, string $moduleName)
    {
        $tenant = $request->tenant();
        
        // Check if module is installed
        if (!ModuleRegistry::isModuleInstalled($tenant, $moduleName)) {
            return response()->json(['error' => 'Module not installed'], 404);
        }
        
        // Check for dependents
        if (ModuleRegistry::hasDependents($tenant, $moduleName)) {
            return response()->json(['error' => 'Cannot uninstall module with active dependents'], 400);
        }
        
        // Uninstall module
        try {
            $result = ModuleRegistry::uninstallModule($tenant, $moduleName);
            
            if ($result) {
                return response()->json([
                    'message' => 'Module uninstalled successfully',
                    'module' => $moduleName
                ]);
            } else {
                return response()->json(['error' => 'Uninstallation failed'], 500);
            }
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    
    public function configure(Request $request, string $moduleName)
    {
        $tenant = $request->tenant();
        
        // Check if module is installed
        if (!ModuleRegistry::isModuleInstalled($tenant, $moduleName)) {
            return response()->json(['error' => 'Module not installed'], 404);
        }
        
        // Validate configuration
        $module = ModuleRegistry::getModule($moduleName);
        $settings = $module['settings'];
        
        $validatedData = $request->validate($this->getValidationRules($settings));
        
        // Save configuration
        foreach ($validatedData as $key => $value) {
            Setting::updateOrCreate(
                ['tenant_id' => $tenant->id, 'key' => $key],
                ['value' => $value]
            );
        }
        
        return response()->json([
            'message' => 'Module configured successfully',
            'settings' => $validatedData
        ]);
    }
    
    private function getCompatibleModules(Tenant $tenant, array $availableModules): array
    {
        $compatibleModules = [];
        
        foreach ($availableModules as $moduleName => $moduleInfo) {
            if ($this->isCompatible($tenant, $moduleInfo)) {
                $compatibleModules[$moduleName] = $moduleInfo;
            }
        }
        
        return $compatibleModules;
    }
    
    private function isCompatible(Tenant $tenant, array $moduleInfo): bool
    {
        // Check tenant type compatibility
        $compatibleTypes = $moduleInfo['compatible_with'] ?? ['all'];
        if (!in_array('all', $compatibleTypes) && !in_array($tenant->type, $compatibleTypes)) {
            return false;
        }
        
        // Check tenant size compatibility
        if (isset($moduleInfo['min_members']) && $tenant->member_count < $moduleInfo['min_members']) {
            return false;
        }
        
        if (isset($moduleInfo['max_members']) && $tenant->member_count > $moduleInfo['max_members']) {
            return false;
        }
        
        return true;
    }
}
```

---

## 8. Business Model dan Go-to-Market Strategy

### 8.1 Revenue Streams

#### 8.1.1 Module Subscriptions (Primary)
- **Annual Subscriptions**: 70% dari total revenue
- **Monthly Subscriptions**: 20% dari total revenue
- **Quarterly Subscriptions**: 10% dari total revenue

#### 8.1.2 Additional Revenue Streams
- **Implementation Services**: 15% margin
- **Customization Services**: 25% margin
- **Training Services**: 40% margin
- **Support Services**: Tiered pricing (Basic, Premium, Enterprise)
- **Third-Party Module Marketplace**: 30% commission

### 8.2 Go-to-Market Strategy

#### 8.2.1 Target Market Segmentation
**Segment 1: Koperasi Kecil (< 100 anggota)**
- Market size: ~50,000 koperasi
- Average revenue: Rp 12-20 juta/tahun
- Acquisition cost: Rp 2-3 juta
- Sales cycle: 2-4 minggu

**Segment 2: Koperasi Menengah (100-500 anggota)**
- Market size: ~20,000 koperasi
- Average revenue: Rp 25-40 juta/tahun
- Acquisition cost: Rp 5-7 juta
- Sales cycle: 1-2 bulan

**Segment 3: Koperasi Besar (> 500 anggota)**
- Market size: ~5,000 koperasi
- Average revenue: Rp 50-100+ juta/tahun
- Acquisition cost: Rp 10-15 juta
- Sales cycle: 3-6 bulan

#### 8.2.2 Marketing Channels
- **Direct Sales**: 40% dari leads
- **Digital Marketing**: 30% dari leads
- **Partnerships**: 20% dari leads
- **Referrals**: 10% dari leads

#### 8.2.3 Sales Strategy
```php
<?php
// Sales Funnel Analytics
class SalesFunnelAnalytics
{
    public static function getConversionMetrics(): array
    {
        return [
            'awareness' => [
                'leads' => 1000,
                'conversion_rate' => 15, // 15% ke consideration
                'cost_per_lead' => 50000
            ],
            'consideration' => [
                'leads' => 150,
                'conversion_rate' => 40, // 40% ke decision
                'cost_per_lead' => 200000
            ],
            'decision' => [
                'leads' => 60,
                'conversion_rate' => 50, // 50% ke purchase
                'cost_per_lead' => 500000
            ],
            'purchase' => [
                'customers' => 30,
                'average_revenue' => 25000000,
                'customer_acquisition_cost' => 1000000
            ]
        ];
    }
    
    public static function calculateLTV(): array
    {
        return [
            'average_customer_value' => 25000000,
            'average_customer_lifespan' => 5, // years
            'ltv' => 125000000, // 5 x 25 juta
            'cac' => 1000000,
            'ltv_cac_ratio' => 125 // Healthy ratio
        ];
    }
}
```

### 8.3 Competitive Advantage

#### 8.3.1 Differentiation Factors
1. **True Modularity**: Pay only for what you need
2. **Industry-Specific**: Tailored for Indonesian cooperatives
3. **Compliance Built-in**: UU No. 25/1992 compliant
4. **Scalable Architecture**: Grows with cooperative size
5. **Local Support**: Indonesian language and support

#### 8.3.2 Value Proposition
- **Cost Efficiency**: 60% cheaper than custom development
- **Time to Market**: 90% faster than building from scratch
- **Risk Reduction**: Proven modules with 100+ installations
- **Future-Proof**: Regular updates and new modules

---

## 9. Success Metrics dan KPIs

### 9.1 Business Metrics

#### 9.1.1 Revenue Metrics
- **Monthly Recurring Revenue (MRR)**: Target Rp 2 miliar/bulan dalam 2 tahun
- **Annual Recurring Revenue (ARR)**: Target Rp 24 miliar/tahun dalam 2 tahun
- **Average Revenue Per Customer (ARPU)**: Target Rp 30 juta/tahun
- **Customer Lifetime Value (CLV)**: Target Rp 150 juta (5 tahun)

#### 9.1.2 Customer Metrics
- **Customer Acquisition Cost (CAC)**: Target < Rp 1 juta
- **Customer Churn Rate**: Target < 5% per tahun
- **Net Revenue Retention**: Target > 110% (upsell)
- **Customer Satisfaction (NPS)**: Target > 50

#### 9.1.3 Product Metrics
- **Module Adoption Rate**: Target 3 modules/customer rata-rata
- **Feature Usage Rate**: Target > 70% untuk core features
- **Module Development Cycle**: Target < 3 bulan/module baru
- **Bug Resolution Time**: Target < 48 jam untuk critical bugs

### 9.2 Technical Metrics

#### 9.2.1 Performance Metrics
- **System Uptime**: Target 99.9%
- **Response Time**: Target < 200ms untuk API calls
- **Database Performance**: Target < 100ms untuk queries
- **Mobile App Performance**: Target < 3 seconds load time

#### 9.2.2 Scalability Metrics
- **Concurrent Users**: Target 10,000+ concurrent users
- **Database Size**: Target 1TB+ data storage
- **API Calls**: Target 1M+ calls/day
- **Module Load**: Target 100+ modules active simultaneously

---

## 10. Risk Management dan Mitigation

### 10.1 Business Risks

#### 10.1.1 Market Risks
**Risk**: Low adoption rate dari koperasi
**Mitigation**:
- Free trial period (14 days)
- Success stories dan testimonials
- Partnership dengan koperasi associations
- Flexible pricing options

#### 10.1.2 Competition Risks
**Risk**: Existing competitors dengan similar offerings
**Mitigation**:
- Superior modularity dan flexibility
- Better compliance dengan Indonesian regulations
- Local language dan support
- Continuous innovation dan new modules

#### 10.1.3 Technology Risks
**Risk**: Technical debt dan scalability issues
**Mitigation**:
- Clean architecture dari awal
- Regular code reviews dan refactoring
- Performance testing dan monitoring
- Microservices architecture untuk scalability

### 10.2 Operational Risks

#### 10.2.1 Implementation Risks
**Risk**: Module installation failures
**Mitigation**:
- Comprehensive testing framework
- Rollback capabilities
- Staging environment untuk testing
- 24/7 support untuk critical issues

#### 10.2.2 Data Migration Risks
**Risk**: Data loss atau corruption selama migration
**Mitigation**:
- Comprehensive backup strategy
- Data validation tools
- Phased migration approach
- Rollback procedures

---

## 11. Conclusion dan Next Steps

### 11.1 Summary
Modular architecture untuk aplikasi koperasi memberikan solusi yang fleksibel, scalable, dan cost-effective. Dengan sistem pay-as-you-go, koperasi dapat memilih modul sesuai kebutuhan dan budget mereka, sambil tetap mempertahankan compliance dengan regulasi Indonesia.

### 11.2 Key Benefits
1. **Flexibility**: Pilih modul sesuai kebutuhan
2. **Scalability**: Tambah modul seiring pertumbuhan
3. **Cost Efficiency**: Bayar hanya yang digunakan
4. **Compliance**: Built-in compliance dengan regulasi
5. **Future-Proof**: Mudah upgrade dan tambah fitur

### 11.3 Implementation Timeline
- **Months 1-3**: Core modules development
- **Months 4-6**: Financial modules
- **Months 7-9**: Operational modules
- **Months 10-12**: Advanced modules dan marketplace

### 11.4 Success Factors
1. **Module Quality**: High-quality, well-tested modules
2. **Customer Success**: Excellent onboarding dan support
3. **Continuous Innovation**: Regular new module releases
4. **Partnership Ecosystem**: Third-party developer community
5. **Market Education**: Educate market tentang benefits of modularity

### 11.5 Next Steps
1. **Prototype Development**: Build core modular framework
2. **Pilot Program**: Launch dengan 10 pilot koperasi
3. **Market Validation**: Validate pricing dan module selection
4. **Scale Up**: Expand ke broader market
5. **Ecosystem Development**: Build third-party developer community

Dengan strategi modular ini, aplikasi koperasi dapat melayani berbagai jenis koperasi dengan kebutuhan yang berbeda, sambil tetap maintain scalability, profitability, dan competitive advantage di long term.
