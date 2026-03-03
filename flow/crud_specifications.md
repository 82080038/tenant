# CRUD Specifications Aplikasi Koperasi (Berdasarkan UU No. 25 Tahun 1992)

## Dasar Hukum & Kepatuhan

Berdasarkan UU No. 25 Tahun 1992 tentang Perkoperasian:
- **Pasal 5**: Koperasi Primer dibentuk oleh sekurang-kurangnya 20 orang
- **Pasal 6**: Keanggotaan Koperasi dicatat dalam buku daftar anggota
- **Pasal 8**: Anggota wajib menyetor simpanan pokok dan simpanan wajib
- **Pasal 21**: Rapat Anggota merupakan pemegang kekuasaan tertinggi
- **Pasal 23**: Perubahan Anggaran Dasar dilakukan oleh Rapat Anggota
- **Pasal 24**: Pengurus dipilih dari dan oleh anggota
- **Pasal 25**: Pengelola diangkat oleh pengurus
- **Pasal 28**: Pembukuan harus dilakukan dengan tertib
- **Pasal 29**: Kewajiban menyelenggarakan pembukuan
- **Pasal 30**: Tahun buku dimulai 1 Januari dan berakhir 31 Desember

## 1. CRUD Tenants (Koperasi)

### Frontend (Views & Forms)

#### 1.1 List Tenants (`/views/tenants/index.php`)
```php
<?php $this->extend('templates/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Daftar Koperasi</h5>
                    <a href="<?= site_url('tenants/create') ?>" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Tambah Koperasi
                    </a>
                </div>
                <div class="card-body">
                    <!-- Search & Filter -->
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <input type="text" id="searchTenant" class="form-control" placeholder="Cari koperasi...">
                        </div>
                        <div class="col-md-3">
                            <select id="filterStatus" class="form-select">
                                <option value="">Semua Status</option>
                                <option value="pending">Pending</option>
                                <option value="active">Active</option>
                                <option value="suspended">Suspended</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select id="filterType" class="form-select">
                                <option value="">Semua Jenis</option>
                                <option value="produksi">Produksi</option>
                                <option value="konsumsi">Konsumsi</option>
                                <option value="pemasaran">Pemasaran</option>
                                <option value="simpan_pinjam">Simpan Pinjam</option>
                                <option value="jasa">Jasa</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button id="exportBtn" class="btn btn-success w-100">
                                <i class="fas fa-download"></i> Export
                            </button>
                        </div>
                    </div>
                    
                    <!-- Data Table -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover" id="tenantsTable">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Koperasi</th>
                                    <th>No. Badan Hukum</th>
                                    <th>Jenis</th>
                                    <th>Status</th>
                                    <th>Tanggal Daftar</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="tenantsTableBody">
                                <!-- Data loaded via Ajax -->
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <nav aria-label="Page navigation">
                        <ul class="pagination justify-content-center" id="pagination">
                            <!-- Pagination loaded via Ajax -->
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {
    loadTenants();
    
    // Event handlers
    $('#searchTenant').on('keyup', debounce(loadTenants, 300));
    $('#filterStatus, #filterType').on('change', loadTenants);
    $('#exportBtn').on('click', exportTenants);
});

function loadTenants(page = 1) {
    const search = $('#searchTenant').val();
    const status = $('#filterStatus').val();
    const type = $('#filterType').val();
    
    $.ajax({
        url: '<?= site_url('api/tenants') ?>',
        type: 'GET',
        data: { page, search, status, type },
        dataType: 'json',
        success: function(response) {
            renderTenantsTable(response.data);
            renderPagination(response.meta.pagination);
        },
        error: function(xhr) {
            Swal.fire('Error', 'Gagal memuat data', 'error');
        }
    });
}

function renderTenantsTable(tenants) {
    let html = '';
    tenants.forEach((tenant, index) => {
        const statusBadge = getStatusBadge(tenant.status);
        const typeLabel = getTypeLabel(tenant.type);
        
        html += `
            <tr>
                <td>${index + 1}</td>
                <td>
                    <div class="d-flex align-items-center">
                        <div class="avatar-sm bg-primary rounded-circle d-flex align-items-center justify-content-center me-2">
                            <span class="text-white fw-bold">${tenant.name.charAt(0)}</span>
                        </div>
                        <div>
                            <div class="fw-semibold">${tenant.name}</div>
                            <small class="text-muted">${tenant.email}</small>
                        </div>
                    </div>
                </td>
                <td><code>${tenant.legal_number}</code></td>
                <td><span class="badge bg-info">${typeLabel}</span></td>
                <td>${statusBadge}</td>
                <td>${formatDate(tenant.created_at)}</td>
                <td>
                    <div class="btn-group btn-group-sm">
                        <button class="btn btn-outline-primary" onclick="viewTenant(${tenant.id})">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="btn btn-outline-warning" onclick="editTenant(${tenant.id})">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-outline-danger" onclick="deleteTenant(${tenant.id})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `;
    });
    
    $('#tenantsTableBody').html(html);
}

function getStatusBadge(status) {
    const badges = {
        'pending': '<span class="badge bg-warning">Pending</span>',
        'active': '<span class="badge bg-success">Active</span>',
        'suspended': '<span class="badge bg-danger">Suspended</span>'
    };
    return badges[status] || '<span class="badge bg-secondary">Unknown</span>';
}

function getTypeLabel(type) {
    const labels = {
        'produksi': 'Produksi',
        'konsumsi': 'Konsumsi',
        'pemasaran': 'Pemasaran',
        'simpan_pinjam': 'Simpan Pinjam',
        'jasa': 'Jasa'
    };
    return labels[type] || type;
}
</script>
<?= $this->endSection() ?>
```

#### 1.2 Create Tenant Form (`/views/tenants/create.php`)
```php
<?php $this->extend('templates/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Pendaftaran Koperasi Baru</h5>
                </div>
                <div class="card-body">
                    <form id="tenantForm" enctype="multipart/form-data">
                        <!-- Step 1: Data Koperasi -->
                        <div class="step-indicator mb-4">
                            <div class="progress" style="height: 25px;">
                                <div class="progress-bar" role="progressbar" style="width: 25%" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">Step 1/4</div>
                            </div>
                        </div>
                        
                        <div id="step1" class="step-content">
                            <h6 class="mb-3">Data Koperasi</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="name" class="form-label">Nama Koperasi *</label>
                                        <input type="text" class="form-control" id="name" name="name" required maxlength="200">
                                        <div class="invalid-feedback">Nama koperasi wajib diisi</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="legal_number" class="form-label">Nomor Badan Hukum *</label>
                                        <input type="text" class="form-control" id="legal_number" name="legal_number" required maxlength="50">
                                        <div class="invalid-feedback">Nomor badan hukum wajib diisi</div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="type" class="form-label">Jenis Koperasi *</label>
                                        <select class="form-select" id="type" name="type" required>
                                            <option value="">Pilih Jenis</option>
                                            <option value="produksi">Koperasi Produksi</option>
                                            <option value="konsumsi">Koperasi Konsumsi</option>
                                            <option value="pemasaran">Koperasi Pemasaran</option>
                                            <option value="simpan_pinjam">Koperasi Simpan Pinjam</option>
                                            <option value="jasa">Koperasi Jasa</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="established_date" class="form-label">Tanggal Pendirian *</label>
                                        <input type="date" class="form-control" id="established_date" name="established_date" required>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="initial_capital" class="form-label">Modal Awal (Rp) *</label>
                                        <input type="number" class="form-control" id="initial_capital" name="initial_capital" required min="0" step="10000">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="initial_members" class="form-label">Jumlah Anggota Awal *</label>
                                        <input type="number" class="form-control" id="initial_members" name="initial_members" required min="20">
                                        <small class="form-text text-muted">Minimal 20 orang sesuai UU No. 25/1992</small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="address" class="form-label">Alamat Lengkap *</label>
                                <textarea class="form-control" id="address" name="address" rows="3" required></textarea>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="phone" class="form-label">Telepon *</label>
                                        <input type="tel" class="form-control" id="phone" name="phone" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email *</label>
                                        <input type="email" class="form-control" id="email" name="email" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="website" class="form-label">Website</label>
                                        <input type="url" class="form-control" id="website" name="website" placeholder="https://">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Upload Dokumen *</label>
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="mb-2">
                                            <label for="akta_pendirian" class="form-label">Akta Pendirian</label>
                                            <input type="file" class="form-control" id="akta_pendirian" name="akta_pendirian" accept=".pdf" required>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="mb-2">
                                            <label for="npwp" class="form-label">NPWP</label>
                                            <input type="file" class="form-control" id="npwp" name="npwp" accept=".pdf" required>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="mb-2">
                                            <label for="ktp_pengurus" class="form-label">KTP Pengurus</label>
                                            <input type="file" class="form-control" id="ktp_pengurus" name="ktp_pengurus" accept=".pdf,.jpg,.jpeg,.png" required>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="mb-2">
                                            <label for="surat_domisili" class="form-label">Surat Domisili</label>
                                            <input type="file" class="form-control" id="surat_domisili" name="surat_domisili" accept=".pdf" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Step 2: Data Pengurus -->
                        <div id="step2" class="step-content" style="display: none;">
                            <h6 class="mb-3">Data Pengurus</h6>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="ketua_nama" class="form-label">Nama Ketua *</label>
                                        <input type="text" class="form-control" id="ketua_nama" name="ketua_nama" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="sekretaris_nama" class="form-label">Nama Sekretaris *</label>
                                        <input type="text" class="form-control" id="sekretaris_nama" name="sekretaris_nama" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="bendahara_nama" class="form-label">Nama Bendahara *</label>
                                        <input type="text" class="form-control" id="bendahara_nama" name="bendahara_nama" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Step 3: Akun Admin -->
                        <div id="step3" class="step-content" style="display: none;">
                            <h6 class="mb-3">Akun Administrator</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="admin_name" class="form-label">Nama Admin *</label>
                                        <input type="text" class="form-control" id="admin_name" name="admin_name" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="admin_email" class="form-label">Email Admin *</label>
                                        <input type="email" class="form-control" id="admin_email" name="admin_email" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="admin_password" class="form-label">Password *</label>
                                        <input type="password" class="form-control" id="admin_password" name="admin_password" required minlength="8">
                                        <div class="invalid-feedback">Password minimal 8 karakter</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="admin_password_confirm" class="form-label">Konfirmasi Password *</label>
                                        <input type="password" class="form-control" id="admin_password_confirm" name="admin_password_confirm" required>
                                        <div class="invalid-feedback">Password tidak cocok</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Step 4: Konfirmasi -->
                        <div id="step4" class="step-content" style="display: none;">
                            <h6 class="mb-3">Konfirmasi Data</h6>
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i> Pastikan semua data yang Anda masukkan sudah benar. 
                                Setelah submit, data akan diverifikasi oleh admin sistem.
                            </div>
                            <div id="summaryContent">
                                <!-- Summary will be generated by JavaScript -->
                            </div>
                        </div>
                        
                        <!-- Navigation Buttons -->
                        <div class="d-flex justify-content-between mt-4">
                            <button type="button" class="btn btn-secondary" id="prevBtn" onclick="changeStep(-1)" style="display: none;">
                                <i class="fas fa-arrow-left"></i> Sebelumnya
                            </button>
                            <button type="button" class="btn btn-primary" id="nextBtn" onclick="changeStep(1)">
                                Selanjutnya <i class="fas fa-arrow-right"></i>
                            </button>
                            <button type="submit" class="btn btn-success" id="submitBtn" style="display: none;">
                                <i class="fas fa-check"></i> Daftarkan Koperasi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
let currentStep = 1;
const totalSteps = 4;

function changeStep(direction) {
    // Validate current step before moving
    if (direction > 0 && !validateStep(currentStep)) {
        return;
    }
    
    // Hide current step
    $(`#step${currentStep}`).hide();
    
    // Update step
    currentStep += direction;
    
    // Show new step
    $(`#step${currentStep}`).show();
    
    // Update progress bar
    updateProgressBar();
    
    // Update buttons
    updateButtons();
    
    // Generate summary if on step 4
    if (currentStep === 4) {
        generateSummary();
    }
}

function validateStep(step) {
    let isValid = true;
    
    if (step === 1) {
        // Validate step 1 fields
        $('#step1 input[required], #step1 select[required], #step1 textarea[required]').each(function() {
            if (!this.value.trim()) {
                $(this).addClass('is-invalid');
                isValid = false;
            } else {
                $(this).removeClass('is-invalid');
            }
        });
        
        // Validate minimum members
        const initialMembers = parseInt($('#initial_members').val());
        if (initialMembers < 20) {
            $('#initial_members').addClass('is-invalid');
            Swal.fire('Error', 'Jumlah anggota minimal 20 orang sesuai UU No. 25/1992', 'error');
            isValid = false;
        }
    } else if (step === 2) {
        // Validate step 2 fields
        $('#step2 input[required]').each(function() {
            if (!this.value.trim()) {
                $(this).addClass('is-invalid');
                isValid = false;
            } else {
                $(this).removeClass('is-invalid');
            }
        });
    } else if (step === 3) {
        // Validate step 3 fields
        $('#step3 input[required]').each(function() {
            if (!this.value.trim()) {
                $(this).addClass('is-invalid');
                isValid = false;
            } else {
                $(this).removeClass('is-invalid');
            }
        });
        
        // Validate password match
        const password = $('#admin_password').val();
        const confirmPassword = $('#admin_password_confirm').val();
        if (password !== confirmPassword) {
            $('#admin_password_confirm').addClass('is-invalid');
            isValid = false;
        }
    }
    
    return isValid;
}

function updateProgressBar() {
    const percentage = (currentStep / totalSteps) * 100;
    $('.progress-bar').css('width', percentage + '%').text(`Step ${currentStep}/${totalSteps}`);
}

function updateButtons() {
    $('#prevBtn').toggle(currentStep > 1);
    $('#nextBtn').toggle(currentStep < totalSteps);
    $('#submitBtn').toggle(currentStep === totalSteps);
}

function generateSummary() {
    const formData = $('#tenantForm').serializeArray();
    let summary = '<div class="row">';
    
    // Group data by step
    const step1Data = ['name', 'legal_number', 'type', 'established_date', 'initial_capital', 'initial_members', 'address', 'phone', 'email', 'website'];
    const step2Data = ['ketua_nama', 'sekretaris_nama', 'bendahara_nama'];
    const step3Data = ['admin_name', 'admin_email'];
    
    summary += '<div class="col-md-6"><h6>Data Koperasi</h6><table class="table table-sm">';
    step1Data.forEach(field => {
        const value = $(`#${field}`).val();
        const label = $(`label[for="${field}"]`).text().replace(' *', '');
        summary += `<tr><td>${label}:</td><td><strong>${value}</strong></td></tr>`;
    });
    summary += '</table></div>';
    
    summary += '<div class="col-md-6"><h6>Data Pengurus</h6><table class="table table-sm">';
    step2Data.forEach(field => {
        const value = $(`#${field}`).val();
        const label = $(`label[for="${field}"]`).text().replace(' *', '');
        summary += `<tr><td>${label}:</td><td><strong>${value}</strong></td></tr>`;
    });
    summary += '</table></div>';
    
    summary += '</div>';
    $('#summaryContent').html(summary);
}

// Form submission
$('#tenantForm').on('submit', function(e) {
    e.preventDefault();
    
    if (!validateStep(3)) {
        return;
    }
    
    const formData = new FormData(this);
    
    $.ajax({
        url: '<?= site_url('api/tenants') ?>',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function(response) {
            Swal.fire({
                title: 'Berhasil!',
                text: 'Koperasi berhasil didaftarkan. Silakan cek email untuk verifikasi.',
                icon: 'success',
                confirmButtonText: 'OK'
            }).then(() => {
                window.location.href = '<?= site_url('tenants') ?>';
            });
        },
        error: function(xhr) {
            let errorMessage = 'Terjadi kesalahan. Silakan coba lagi.';
            if (xhr.responseJSON && xhr.responseJSON.errors) {
                errorMessage = Object.values(xhr.responseJSON.errors).join('<br>');
            }
            Swal.fire('Error', errorMessage, 'error');
        }
    });
});
</script>
<?= $this->endSection() ?>
```

### Backend API (Controllers)

#### 1.3 Tenant Controller (`/app/Controllers/TenantController.php`)
```php
<?php

namespace App\Controllers;

use App\Models\Tenant;
use App\Models\User;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\Files\File;

class TenantController extends BaseController
{
    use ResponseTrait;
    
    protected $tenantModel;
    protected $userModel;
    
    public function __construct()
    {
        $this->tenantModel = new Tenant();
        $this->userModel = new User();
        helper(['text', 'url', 'form', 'date']);
    }
    
    /**
     * GET /tenants
     * List all tenants with pagination and filtering
     */
    public function index()
    {
        $request = service('request');
        $page = $request->getVar('page') ?? 1;
        $search = $request->getVar('search') ?? '';
        $status = $request->getVar('status') ?? '';
        $type = $request->getVar('type') ?? '';
        $limit = $request->getVar('limit') ?? 10;
        
        // Build query
        $builder = $this->tenantModel->select('id, name, legal_number, type, status, email, phone, created_at');
        
        // Apply filters
        if (!empty($search)) {
            $builder->groupStart()
                    ->like('name', $search)
                    ->orLike('legal_number', $search)
                    ->orLike('email', $search)
                    ->groupEnd();
        }
        
        if (!empty($status)) {
            $builder->where('status', $status);
        }
        
        if (!empty($type)) {
            $builder->where('type', $type);
        }
        
        // Get total count
        $total = $builder->countAllResults(false);
        
        // Get data with pagination
        $tenants = $builder->orderBy('created_at', 'DESC')
                          ->paginate($limit, 'default', $page);
        
        // Build pagination links
        $pager = $this->tenantModel->pager;
        $pagination = [
            'current_page' => $page,
            'per_page' => $limit,
            'total' => $total,
            'last_page' => (int) ceil($total / $limit),
            'links' => $pager->links()
        ];
        
        return $this->respond([
            'success' => true,
            'message' => 'Data retrieved successfully',
            'data' => $tenants,
            'meta' => [
                'pagination' => $pagination,
                'timestamp' => date('Y-m-d H:i:s')
            ]
        ]);
    }
    
    /**
     * POST /tenants
     * Create new tenant with admin user
     */
    public function create()
    {
        $request = service('request');
        $validation = \Config\Services::validation();
        
        // Validation rules according to UU No. 25/1992
        $rules = [
            'name' => [
                'rules' => 'required|string|max_length[200]|is_unique[tenants.name]',
                'errors' => [
                    'required' => 'Nama koperasi wajib diisi',
                    'max_length' => 'Nama koperasi maksimal 200 karakter',
                    'is_unique' => 'Nama koperasi sudah terdaftar'
                ]
            ],
            'legal_number' => [
                'rules' => 'required|string|max_length[50]|is_unique[tenants.legal_number]',
                'errors' => [
                    'required' => 'Nomor badan hukum wajib diisi',
                    'is_unique' => 'Nomor badan hukum sudah terdaftar'
                ]
            ],
            'type' => [
                'rules' => 'required|in_list[produksi,konsumsi,pemasaran,simpan_pinjam,jasa]',
                'errors' => [
                    'required' => 'Jenis koperasi wajib dipilih',
                    'in_list' => 'Jenis koperasi tidak valid'
                ]
            ],
            'established_date' => [
                'rules' => 'required|valid_date',
                'errors' => [
                    'required' => 'Tanggal pendirian wajib diisi',
                    'valid_date' => 'Format tanggal tidak valid'
                ]
            ],
            'initial_capital' => [
                'rules' => 'required|numeric|greater_than_equal_to[0]',
                'errors' => [
                    'required' => 'Modal awal wajib diisi',
                    'numeric' => 'Modal awal harus berupa angka',
                    'greater_than_equal_to' => 'Modal awal tidak boleh negatif'
                ]
            ],
            'initial_members' => [
                'rules' => 'required|integer|greater_than_equal_to[20]',
                'errors' => [
                    'required' => 'Jumlah anggota awal wajib diisi',
                    'integer' => 'Jumlah anggota harus berupa angka',
                    'greater_than_equal_to' => 'Jumlah anggota minimal 20 orang sesuai UU No. 25/1992'
                ]
            ],
            'address' => 'required|string',
            'phone' => 'required|string|max_length[20]',
            'email' => [
                'rules' => 'required|valid_email|is_unique[tenants.email]',
                'errors' => [
                    'required' => 'Email wajib diisi',
                    'valid_email' => 'Format email tidak valid',
                    'is_unique' => 'Email sudah terdaftar'
                ]
            ],
            'website' => 'permit_empty|valid_url',
            'admin_name' => 'required|string|max_length[100]',
            'admin_email' => [
                'rules' => 'required|valid_email|is_unique[users.email]',
                'errors' => [
                    'required' => 'Email admin wajib diisi',
                    'valid_email' => 'Format email tidak valid',
                    'is_unique' => 'Email admin sudah terdaftar'
                ]
            ],
            'admin_password' => [
                'rules' => 'required|string|min_length[8]',
                'errors' => [
                    'required' => 'Password wajib diisi',
                    'min_length' => 'Password minimal 8 karakter'
                ]
            ],
            'admin_password_confirm' => [
                'rules' => 'required|string|matches[admin_password]',
                'errors' => [
                    'required' => 'Konfirmasi password wajib diisi',
                    'matches' => 'Password tidak cocok'
                ]
            ]
        ];
        
        // File upload validation
        $fileRules = [
            'akta_pendirian' => [
                'rules' => 'uploaded[akta_pendirian]|max_size[akta_pendirian,5120]|ext_in[akta_pendirian,pdf]',
                'errors' => [
                    'uploaded' => 'Akta pendirian wajib diupload',
                    'max_size' => 'Ukuran file maksimal 5MB',
                    'ext_in' => 'Format file harus PDF'
                ]
            ],
            'npwp' => [
                'rules' => 'uploaded[npwp]|max_size[npwp,5120]|ext_in[npwp,pdf]',
                'errors' => [
                    'uploaded' => 'NPWP wajib diupload',
                    'max_size' => 'Ukuran file maksimal 5MB',
                    'ext_in' => 'Format file harus PDF'
                ]
            ],
            'ktp_pengurus' => [
                'rules' => 'uploaded[ktp_pengurus]|max_size[ktp_pengurus,5120]|ext_in[ktp_pengurus,pdf,jpg,jpeg,png]',
                'errors' => [
                    'uploaded' => 'KTP pengurus wajib diupload',
                    'max_size' => 'Ukuran file maksimal 5MB',
                    'ext_in' => 'Format file harus PDF, JPG, JPEG, atau PNG'
                ]
            ],
            'surat_domisili' => [
                'rules' => 'uploaded[surat_domisili]|max_size[surat_domisili,5120]|ext_in[surat_domisili,pdf]',
                'errors' => [
                    'uploaded' => 'Surat domisili wajib diupload',
                    'max_size' => 'Ukuran file maksimal 5MB',
                    'ext_in' => 'Format file harus PDF'
                ]
            ]
        ];
        
        $rules = array_merge($rules, $fileRules);
        
        if (!$this->validate($rules)) {
            return $this->respond([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $this->validator->getErrors()
            ], 400);
        }
        
        // Start database transaction
        $db = \Config\Database::connect();
        $db->transStart();
        
        try {
            // Handle file uploads
            $uploadPath = WRITEPATH . 'uploads/tenants/';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }
            
            $documents = [];
            $fileFields = ['akta_pendirian', 'npwp', 'ktp_pengurus', 'surat_domisili'];
            
            foreach ($fileFields as $field) {
                $file = $request->getFile($field);
                if ($file && $file->isValid()) {
                    $newName = $file->getRandomName();
                    $file->move($uploadPath, $newName);
                    $documents[$field] = $newName;
                }
            }
            
            // Create tenant
            $tenantData = [
                'name' => $request->getVar('name'),
                'legal_number' => $request->getVar('legal_number'),
                'type' => $request->getVar('type'),
                'established_date' => $request->getVar('established_date'),
                'initial_capital' => $request->getVar('initial_capital'),
                'address' => $request->getVar('address'),
                'phone' => $request->getVar('phone'),
                'email' => $request->getVar('email'),
                'website' => $request->getVar('website') ?: null,
                'status' => 'pending', // Pending verification
                'registration_number' => $this->generateRegistrationNumber(),
                'documents' => json_encode($documents)
            ];
            
            $tenantId = $this->tenantModel->insert($tenantData);
            
            // Create admin user
            $userData = [
                'tenant_id' => $tenantId,
                'name' => $request->getVar('admin_name'),
                'email' => $request->getVar('admin_email'),
                'password' => password_hash($request->getVar('admin_password'), PASSWORD_DEFAULT),
                'role' => 'admin',
                'status' => 'pending', // Pending tenant verification
                'email_verified_at' => null
            ];
            
            $userId = $this->userModel->insert($userData);
            
            // Log activity
            $this->logActivity('tenant_created', 'tenant', $tenantId, null, $tenantData);
            
            // Send verification email
            $this->sendVerificationEmail($userData['email'], $tenantData['registration_number']);
            
            $db->transComplete();
            
            if ($db->transStatus() === false) {
                return $this->respond([
                    'success' => false,
                    'message' => 'Failed to create tenant'
                ], 500);
            }
            
            return $this->respond([
                'success' => true,
                'message' => 'Tenant created successfully. Please check your email for verification.',
                'data' => [
                    'tenant_id' => $tenantId,
                    'registration_number' => $tenantData['registration_number'],
                    'admin_user_id' => $userId
                ]
            ], 201);
            
        } catch (\Exception $e) {
            $db->transRollback();
            
            return $this->respond([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * GET /tenants/{id}
     * Get tenant details
     */
    public function show($id = null)
    {
        $tenant = $this->tenantModel->find($id);
        
        if (!$tenant) {
            return $this->respond([
                'success' => false,
                'message' => 'Tenant not found'
            ], 404);
        }
        
        // Get related data
        $tenant['members_count'] = $this->tenantModel->getMembersCount($id);
        $tenant['total_savings'] = $this->tenantModel->getTotalSavings($id);
        $tenant['total_loans'] = $this->tenantModel->getTotalLoans($id);
        $tenant['admin_users'] = $this->userModel->where('tenant_id', $id)->findAll();
        
        return $this->respond([
            'success' => true,
            'message' => 'Tenant retrieved successfully',
            'data' => $tenant
        ]);
    }
    
    /**
     * PUT /tenants/{id}
     * Update tenant
     */
    public function update($id = null)
    {
        $request = service('request');
        $tenant = $this->tenantModel->find($id);
        
        if (!$tenant) {
            return $this->respond([
                'success' => false,
                'message' => 'Tenant not found'
            ], 404);
        }
        
        // Validation rules
        $rules = [
            'name' => "required|string|max_length[200]|is_unique[tenants.name,id,{$id}]",
            'legal_number' => "required|string|max_length[50]|is_unique[tenants.legal_number,id,{$id}]",
            'type' => 'required|in_list[produksi,konsumsi,pemasaran,simpan_pinjam,jasa]',
            'established_date' => 'required|valid_date',
            'initial_capital' => 'required|numeric|greater_than_equal_to[0]',
            'address' => 'required|string',
            'phone' => 'required|string|max_length[20]',
            'email' => "required|valid_email|is_unique[tenants.email,id,{$id}]",
            'website' => 'permit_empty|valid_url'
        ];
        
        if (!$this->validate($rules)) {
            return $this->respond([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $this->validator->getErrors()
            ], 400);
        }
        
        $oldData = $tenant;
        
        $tenantData = [
            'name' => $request->getVar('name'),
            'legal_number' => $request->getVar('legal_number'),
            'type' => $request->getVar('type'),
            'established_date' => $request->getVar('established_date'),
            'initial_capital' => $request->getVar('initial_capital'),
            'address' => $request->getVar('address'),
            'phone' => $request->getVar('phone'),
            'email' => $request->getVar('email'),
            'website' => $request->getVar('website') ?: null
        ];
        
        if ($this->tenantModel->update($id, $tenantData)) {
            // Log activity
            $this->logActivity('tenant_updated', 'tenant', $id, $oldData, $tenantData);
            
            return $this->respond([
                'success' => true,
                'message' => 'Tenant updated successfully',
                'data' => $this->tenantModel->find($id)
            ]);
        } else {
            return $this->respond([
                'success' => false,
                'message' => 'Failed to update tenant'
            ], 500);
        }
    }
    
    /**
     * DELETE /tenants/{id}
     * Delete tenant (soft delete)
     */
    public function delete($id = null)
    {
        $tenant = $this->tenantModel->find($id);
        
        if (!$tenant) {
            return $this->respond([
                'success' => false,
                'message' => 'Tenant not found'
            ], 404);
        }
        
        // Check if tenant has active members or transactions
        $membersCount = $this->tenantModel->getMembersCount($id);
        $hasTransactions = $this->tenantModel->hasActiveTransactions($id);
        
        if ($membersCount > 0 || $hasTransactions) {
            return $this->respond([
                'success' => false,
                'message' => 'Cannot delete tenant with active members or transactions'
            ], 400);
        }
        
        if ($this->tenantModel->delete($id)) {
            // Log activity
            $this->logActivity('tenant_deleted', 'tenant', $id, $tenant, null);
            
            return $this->respond([
                'success' => true,
                'message' => 'Tenant deleted successfully'
            ]);
        } else {
            return $this->respond([
                'success' => false,
                'message' => 'Failed to delete tenant'
            ], 500);
        }
    }
    
    /**
     * Generate unique registration number
     */
    private function generateRegistrationNumber()
    {
        do {
            $number = 'KOP-' . date('Y') . '-' . strtoupper(random_string('numeric', 6));
        } while ($this->tenantModel->where('registration_number', $number)->first());
        
        return $number;
    }
    
    /**
     * Send verification email
     */
    private function sendVerificationEmail($email, $registrationNumber)
    {
        $emailService = \Config\Services::email();
        
        $emailService->setFrom('noreply@koperasi.com', 'Koperasi Digital');
        $emailService->setTo($email);
        $emailService->setSubject('Verifikasi Pendaftaran Koperasi');
        
        $message = view('emails/tenant_verification', [
            'registration_number' => $registrationNumber,
            'verification_link' => site_url('auth/verify/' . $registrationNumber)
        ]);
        
        $emailService->setMessage($message);
        
        return $emailService->send();
    }
    
    /**
     * Log activity for audit trail
     */
    private function logActivity($action, $resourceType, $resourceId, $oldValues = null, $newValues = null)
    {
        $logModel = new \App\Models\AuditLog();
        
        $logData = [
            'user_id' => session()->get('user_id'),
            'action' => $action,
            'resource_type' => $resourceType,
            'resource_id' => $resourceId,
            'old_values' => $oldValues ? json_encode($oldValues) : null,
            'new_values' => $newValues ? json_encode($newValues) : null,
            'ip_address' => $this->request->getIPAddress(),
            'user_agent' => $this->request->getUserAgent()
        ];
        
        $logModel->insert($logData);
    }
}
```

### Backend Models

#### 1.4 Tenant Model (`/app/Models/Tenant.php`)
```php
<?php

namespace App\Models;

use CodeIgniter\Model;

class Tenant extends Model
{
    protected $table = 'tenants';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'name', 'legal_number', 'type', 'established_date', 'initial_capital',
        'address', 'phone', 'email', 'website', 'status', 'registration_number',
        'verified_at', 'documents'
    ];
    
    protected $useTimestamps = true;
    protected $useSoftDeletes = false;
    
    protected $casts = [
        'initial_capital' => 'float',
        'established_date' => 'date',
        'verified_at' => 'datetime',
        'documents' => 'json'
    ];
    
    /**
     * Get members count for tenant
     */
    public function getMembersCount($tenantId)
    {
        $memberModel = new \App\Models\Member();
        return $memberModel->where('tenant_id', $tenantId)->countAllResults();
    }
    
    /**
     * Get total savings for tenant
     */
    public function getTotalSavings($tenantId)
    {
        $savingsModel = new \App\Models\Savings();
        $result = $savingsModel->select('SUM(amount) as total')
                              ->where('tenant_id', $tenantId)
                              ->first();
        return $result ? $result['total'] : 0;
    }
    
    /**
     * Get total loans for tenant
     */
    public function getTotalLoans($tenantId)
    {
        $loanModel = new \App\Models\Loan();
        $result = $loanModel->select('SUM(amount) as total')
                           ->where('tenant_id', $tenantId)
                           ->whereIn('status', ['approved', 'disbursed', 'active'])
                           ->first();
        return $result ? $result['total'] : 0;
    }
    
    /**
     * Check if tenant has active transactions
     */
    public function hasActiveTransactions($tenantId)
    {
        // Check savings
        $savingsModel = new \App\Models\Savings();
        $savingsCount = $savingsModel->where('tenant_id', $tenantId)->countAllResults();
        
        // Check loans
        $loanModel = new \App\Models\Loan();
        $loansCount = $loanModel->where('tenant_id', $tenantId)->countAllResults();
        
        return ($savingsCount > 0 || $loansCount > 0);
    }
    
    /**
     * Get tenant statistics
     */
    public function getStatistics($tenantId)
    {
        return [
            'members_count' => $this->getMembersCount($tenantId),
            'total_savings' => $this->getTotalSavings($tenantId),
            'total_loans' => $this->getTotalLoans($tenantId),
            'active_loans' => $this->getActiveLoansCount($tenantId),
            'pending_loans' => $this->getPendingLoansCount($tenantId)
        ];
    }
    
    /**
     * Get active loans count
     */
    public function getActiveLoansCount($tenantId)
    {
        $loanModel = new \App\Models\Loan();
        return $loanModel->where('tenant_id', $tenantId)
                       ->whereIn('status', ['disbursed', 'active'])
                       ->countAllResults();
    }
    
    /**
     * Get pending loans count
     */
    public function getPendingLoansCount($tenantId)
    {
        $loanModel = new \App\Models\Loan();
        return $loanModel->where('tenant_id', $tenantId)
                       ->where('status', 'pending')
                       ->countAllResults();
    }
    
    /**
     * Validate tenant data according to UU No. 25/1992
     */
    public function validateTenantData($data)
    {
        $errors = [];
        
        // Check minimum members (Pasal 5)
        if (isset($data['initial_members']) && $data['initial_members'] < 20) {
            $errors['initial_members'] = 'Jumlah anggota minimal 20 orang sesuai UU No. 25/1992 Pasal 5';
        }
        
        // Check required fields
        $requiredFields = ['name', 'legal_number', 'type', 'established_date', 'address', 'phone', 'email'];
        foreach ($requiredFields as $field) {
            if (!isset($data[$field]) || empty($data[$field])) {
                $errors[$field] = ucfirst(str_replace('_', ' ', $field)) . ' wajib diisi';
            }
        }
        
        // Validate cooperative type
        $validTypes = ['produksi', 'konsumsi', 'pemasaran', 'simpan_pinjam', 'jasa'];
        if (isset($data['type']) && !in_array($data['type'], $validTypes)) {
            $errors['type'] = 'Jenis koperasi tidak valid';
        }
        
        return $errors;
    }
}
```

### Helper Functions

#### 1.5 Custom Helper (`/app/Helpers/koperasi_helper.php`)
```php
<?php

if (!function_exists('format_currency')) {
    /**
     * Format currency to Indonesian Rupiah
     */
    function format_currency($amount, $currency = 'IDR')
    {
        if ($currency === 'IDR') {
            return 'Rp ' . number_format($amount, 0, ',', '.');
        }
        
        return number_format($amount, 2, '.', ',');
    }
}

if (!function_exists('format_date')) {
    /**
     * Format date to Indonesian format
     */
    function format_date($date, $format = 'd F Y')
    {
        if (empty($date)) {
            return '-';
        }
        
        $dateObj = new DateTime($date);
        
        // Indonesian months
        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        
        if ($format === 'd F Y') {
            return $dateObj->format('d') . ' ' . $months[$dateObj->format('n')] . ' ' . $dateObj->format('Y');
        }
        
        return $dateObj->format($format);
    }
}

if (!function_exists('generate_member_number')) {
    /**
     * Generate unique member number
     */
    function generate_member_number($tenantId, $sequence = null)
    {
        if ($sequence === null) {
            $memberModel = new \App\Models\Member();
            $lastMember = $memberModel->where('tenant_id', $tenantId)
                                    ->orderBy('id', 'DESC')
                                    ->first();
            
            if ($lastMember) {
                $lastNumber = intval(substr($lastMember['member_number'], -4));
                $sequence = $lastNumber + 1;
            } else {
                $sequence = 1;
            }
        }
        
        return sprintf('KOP-%04d-%04d', $tenantId, $sequence);
    }
}

if (!function_exists('calculate_loan_interest')) {
    /**
     * Calculate loan interest (flat rate)
     */
    function calculate_loan_interest($principal, $rate, $tenure)
    {
        $monthlyRate = $rate / 100 / 12;
        $monthlyInterest = $principal * $monthlyRate;
        $totalInterest = $monthlyInterest * $tenure;
        
        return [
            'monthly_interest' => $monthlyInterest,
            'total_interest' => $totalInterest,
            'monthly_installment' => ($principal + $totalInterest) / $tenure
        ];
    }
}

if (!function_exists('calculate_shu_distribution')) {
    /**
     * Calculate SHU distribution according to UU No. 25/1992
     */
    function calculate_shu_distribution($totalShu, $memberContributions = [])
    {
        $distribution = [];
        $totalContribution = array_sum($memberContributions);
        
        if ($totalContribution > 0) {
            foreach ($memberContributions as $memberId => $contribution) {
                $percentage = $contribution / $totalContribution;
                $distribution[$memberId] = $totalShu * $percentage;
            }
        }
        
        return $distribution;
    }
}

if (!function_exists('validate_nik')) {
    /**
     * Validate Indonesian ID number (NIK)
     */
    function validate_nik($nik)
    {
        // Check length (16 digits)
        if (!preg_match('/^[0-9]{16}$/', $nik)) {
            return false;
        }
        
        // Basic validation for province code (01-94)
        $provinceCode = substr($nik, 0, 2);
        if ($provinceCode < 1 || $provinceCode > 94) {
            return false;
        }
        
        return true;
    }
}

if (!function_exists('get_cooperative_type_label')) {
    /**
     * Get cooperative type label
     */
    function get_cooperative_type_label($type)
    {
        $types = [
            'produksi' => 'Koperasi Produksi',
            'konsumsi' => 'Koperasi Konsumsi',
            'pemasaran' => 'Koperasi Pemasaran',
            'simpan_pinjam' => 'Koperasi Simpan Pinjam',
            'jasa' => 'Koperasi Jasa'
        ];
        
        return $types[$type] ?? $type;
    }
}

if (!function_exists('get_member_status_label')) {
    /**
     * Get member status label
     */
    function get_member_status_label($status)
    {
        $statuses = [
            'active' => 'Aktif',
            'inactive' => 'Tidak Aktif',
            'resigned' => 'Keluar'
        ];
        
        return $statuses[$status] ?? $status;
    }
}

if (!function_exists('get_loan_status_label')) {
    /**
     * Get loan status label
     */
    function get_loan_status_label($status)
    {
        $statuses = [
            'pending' => 'Menunggu Persetujuan',
            'approved' => 'Disetujui',
            'disbursed' => 'Dicairkan',
            'active' => 'Aktif',
            'completed' => 'Lunas',
            'rejected' => 'Ditolak'
        ];
        
        return $statuses[$status] ?? $status;
    }
}

if (!function_exists('debounce')) {
    /**
     * Debounce function for JavaScript-like behavior
     */
    function debounce($func, $wait)
    {
        // This would be implemented in JavaScript, not PHP
        // Placeholder for documentation
        return $func;
    }
}

if (!function_exists('log_activity')) {
    /**
     * Log user activity
     */
    function log_activity($action, $resourceType, $resourceId, $details = [])
    {
        $logModel = new \App\Models\AuditLog();
        
        $logData = [
            'user_id' => session()->get('user_id'),
            'action' => $action,
            'resource_type' => $resourceType,
            'resource_id' => $resourceId,
            'ip_address' => service('request')->getIPAddress(),
            'user_agent' => service('request')->getUserAgent(),
            'details' => json_encode($details)
        ];
        
        return $logModel->insert($logData);
    }
}

if (!function_exists('check_permission')) {
    /**
     * Check user permission
     */
    function check_permission($permission)
    {
        $userRole = session()->get('user_role');
        
        $permissions = [
            'super_admin' => ['*'],
            'admin' => ['tenants', 'members', 'savings', 'loans', 'reports'],
            'bendahara' => ['savings', 'loans', 'reports'],
            'pengurus' => ['members', 'savings', 'loans'],
            'anggota' => ['profile', 'savings', 'loans']
        ];
        
        if (!isset($permissions[$userRole])) {
            return false;
        }
        
        return in_array('*', $permissions[$userRole]) || in_array($permission, $permissions[$userRole]);
    }
}

if (!function_exists('generate_pdf')) {
    /**
     * Generate PDF report
     */
    function generate_pdf($view, $data, $filename)
    {
        $options = new \Mpdf\Mpdf();
        
        $options->SetTitle($filename);
        $options->SetAuthor('Koperasi Digital');
        $options->SetCreator('Koperasi Digital');
        
        $html = view($view, $data);
        $options->WriteHTML($html);
        
        $options->Output($filename, 'D');
    }
}

if (!function_exists('export_excel')) {
    /**
     * Export data to Excel
     */
    function export_excel($data, $filename, $headers = [])
    {
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        // Set headers
        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . '1', $header);
            $col++;
        }
        
        // Set data
        $row = 2;
        foreach ($data as $item) {
            $col = 'A';
            foreach ($item as $value) {
                $sheet->setCellValue($col . $row, $value);
                $col++;
            }
            $row++;
        }
        
        $writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xlsx');
        
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        
        $writer->save('php://output');
        exit;
    }
}
```

### Include Files

#### 1.6 Layout Template (`/app/Views/templates/layout.php`)
```php
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title . ' - ' : '' ?>Koperasi Digital</title>
    
    <!-- CSRF Token -->
    <meta name="csrf-token" content="<?= csrf_hash() ?>">
    
    <!-- CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/custom.css') ?>" rel="stylesheet">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?= base_url('assets/images/favicon.ico') ?>">
    
    <?= $this->renderSection('styles') ?>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?= base_url() ?>">
                <i class="fas fa-handshake"></i> Koperasi Digital
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <?php if (session()->get('user_id')): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url('dashboard') ?>">
                                <i class="fas fa-tachometer-alt"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                                <i class="fas fa-users"></i> Anggota
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="<?= base_url('members') ?>">Daftar Anggota</a></li>
                                <li><a class="dropdown-item" href="<?= base_url('members/create') ?>">Tambah Anggota</a></li>
                            </ul>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                                <i class="fas fa-piggy-bank"></i> Simpanan
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="<?= base_url('savings') ?>">Data Simpanan</a></li>
                                <li><a class="dropdown-item" href="<?= base_url('savings/create') ?>">Input Simpanan</a></li>
                            </ul>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                                <i class="fas fa-hand-holding-usd"></i> Pinjaman
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="<?= base_url('loans') ?>">Data Pinjaman</a></li>
                                <li><a class="dropdown-item" href="<?= base_url('loans/create') ?>">Ajukan Pinjaman</a></li>
                            </ul>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                                <i class="fas fa-chart-line"></i> Laporan
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="<?= base_url('reports/members') ?>">Laporan Anggota</a></li>
                                <li><a class="dropdown-item" href="<?= base_url('reports/savings') ?>">Laporan Simpanan</a></li>
                                <li><a class="dropdown-item" href="<?= base_url('reports/loans') ?>">Laporan Pinjaman</a></li>
                                <li><a class="dropdown-item" href="<?= base_url('reports/financial') ?>">Laporan Keuangan</a></li>
                            </ul>
                        </li>
                    <?php endif; ?>
                </ul>
                
                <ul class="navbar-nav">
                    <?php if (session()->get('user_id')): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                                <i class="fas fa-user"></i> <?= session()->get('user_name') ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="<?= base_url('profile') ?>">
                                    <i class="fas fa-user-circle"></i> Profil
                                </a></li>
                                <li><a class="dropdown-item" href="<?= base_url('settings') ?>">
                                    <i class="fas fa-cog"></i> Pengaturan
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="<?= base_url('auth/logout') ?>">
                                    <i class="fas fa-sign-out-alt"></i> Logout
                                </a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url('auth/login') ?>">
                                <i class="fas fa-sign-in-alt"></i> Login
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    
    <!-- Main Content -->
    <main class="main-content">
        <?= $this->renderSection('content') ?>
    </main>
    
    <!-- Footer -->
    <footer class="bg-light text-center py-3 mt-5">
        <div class="container">
            <p class="mb-0">&copy; <?= date('Y') ?> Koperasi Digital. All rights reserved.</p>
        </div>
    </footer>
    
    <!-- JavaScript -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.0/dist/sweetalert2.all.min.js"></script>
    <script src="<?= base_url('assets/js/custom.js') ?>"></script>
    
    <?= $this->renderSection('scripts') ?>
</body>
</html>
```

#### 1.7 Custom JavaScript (`/assets/js/custom.js`)
```javascript
// Global variables
const BASE_URL = window.location.origin;
const CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');

// Utility functions
function formatCurrency(amount) {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR'
    }).format(amount);
}

function formatDate(date, format = 'DD/MM/YYYY') {
    if (!date) return '-';
    
    const d = new Date(date);
    const day = String(d.getDate()).padStart(2, '0');
    const month = String(d.getMonth() + 1).padStart(2, '0');
    const year = d.getFullYear();
    
    return format.replace('DD', day)
                .replace('MM', month)
                .replace('YYYY', year);
}

function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// AJAX setup
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': CSRF_TOKEN
    },
    beforeSend: function() {
        showLoading();
    },
    complete: function() {
        hideLoading();
    },
    error: function(xhr) {
        handleAjaxError(xhr);
    }
});

// Loading functions
function showLoading() {
    Swal.fire({
        title: 'Loading...',
        html: 'Please wait...',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
}

function hideLoading() {
    Swal.close();
}

// Error handling
function handleAjaxError(xhr) {
    let message = 'Terjadi kesalahan. Silakan coba lagi.';
    
    if (xhr.responseJSON) {
        if (xhr.responseJSON.message) {
            message = xhr.responseJSON.message;
        } else if (xhr.responseJSON.errors) {
            message = Object.values(xhr.responseJSON.errors).join('<br>');
        }
    } else if (xhr.statusText) {
        message = xhr.statusText;
    }
    
    Swal.fire('Error', message, 'error');
}

// Success notification
function showSuccess(message, title = 'Berhasil') {
    Swal.fire({
        title: title,
        text: message,
        icon: 'success',
        timer: 3000,
        showConfirmButton: false
    });
}

// Confirmation dialog
function confirmAction(message, callback, title = 'Konfirmasi') {
    Swal.fire({
        title: title,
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

// Form validation
function validateForm(formId) {
    const form = document.getElementById(formId);
    const inputs = form.querySelectorAll('input[required], select[required], textarea[required]');
    let isValid = true;
    
    inputs.forEach(input => {
        if (!input.value.trim()) {
            input.classList.add('is-invalid');
            isValid = false;
        } else {
            input.classList.remove('is-invalid');
        }
    });
    
    return isValid;
}

// File upload preview
function previewFile(input, previewId) {
    const file = input.files[0];
    const preview = document.getElementById(previewId);
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(file);
    }
}

// Export functions
function exportToExcel(url, filename) {
    const link = document.createElement('a');
    link.href = url;
    link.download = filename;
    link.click();
}

function exportToPDF(url, filename) {
    window.open(url, '_blank');
}

// Initialize tooltips
$(document).ready(function() {
    // Initialize Bootstrap tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // Initialize popovers
    var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });
    
    // Auto-hide alerts
    setTimeout(function() {
        $('.alert').fadeOut('slow');
    }, 5000);
    
    // Sidebar toggle for mobile
    $('.sidebar-toggle').on('click', function() {
        $('.sidebar').toggleClass('show');
    });
    
    // Table row click handler
    $('.table tbody tr[data-href]').on('click', function() {
        window.location = $(this).data('href');
    });
    
    // Number formatting
    $('.currency-input').on('input', function() {
        let value = $(this).val().replace(/\D/g, '');
        $(this).val(formatCurrency(value));
    });
    
    // Date picker initialization
    $('.date-picker').datepicker({
        format: 'dd/mm/yyyy',
        autoclose: true,
        todayHighlight: true
    });
    
    // Auto-resize textareas
    $('textarea').on('input', function() {
        this.style.height = 'auto';
        this.style.height = (this.scrollHeight) + 'px';
    });
});

// Global error handler
window.addEventListener('error', function(e) {
    console.error('Global error:', e.error);
});

// Global unhandled promise rejection
window.addEventListener('unhandledrejection', function(e) {
    console.error('Unhandled promise rejection:', e.reason);
});
```

## 2. CRUD Members (Anggota)

### Frontend Views

#### 2.1 Members List (`/views/members/index.php`)
```php
<?php $this->extend('templates/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Data Anggota</h5>
                    <div>
                        <button class="btn btn-success" onclick="importMembers()">
                            <i class="fas fa-upload"></i> Import
                        </button>
                        <button class="btn btn-info" onclick="exportMembers()">
                            <i class="fas fa-download"></i> Export
                        </button>
                        <a href="<?= site_url('members/create') ?>" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Tambah Anggota
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Search & Filter -->
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <input type="text" id="searchMember" class="form-control" placeholder="Cari anggota...">
                        </div>
                        <div class="col-md-2">
                            <select id="filterStatus" class="form-select">
                                <option value="">Semua Status</option>
                                <option value="active">Aktif</option>
                                <option value="inactive">Tidak Aktif</option>
                                <option value="resigned">Keluar</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <input type="text" id="filterDate" class="form-control date-picker" placeholder="Tanggal Gabung">
                        </div>
                        <div class="col-md-2">
                            <select id="filterLimit" class="form-select">
                                <option value="10">10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                                <option value="100">100</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <div class="btn-group w-100">
                                <button class="btn btn-outline-secondary" onclick="resetFilters()">
                                    <i class="fas fa-redo"></i> Reset
                                </button>
                                <button class="btn btn-outline-primary" onclick="printMembers()">
                                    <i class="fas fa-print"></i> Print
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Statistics Cards -->
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <div class="card bg-primary text-white">
                                <div class="card-body">
                                    <h6 class="card-title">Total Anggota</h6>
                                    <h3 id="totalMembers">0</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-success text-white">
                                <div class="card-body">
                                    <h6 class="card-title">Anggota Aktif</h6>
                                    <h3 id="activeMembers">0</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body">
                                    <h6 class="card-title">Bulan Ini</h6>
                                    <h3 id="monthlyMembers">0</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-info text-white">
                                <div class="card-body">
                                    <h6 class="card-title">Total Simpanan</h6>
                                    <h3 id="totalSavings">Rp 0</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Data Table -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover" id="membersTable">
                            <thead>
                                <tr>
                                    <th>
                                        <input type="checkbox" id="selectAll" class="form-check-input">
                                    </th>
                                    <th>No</th>
                                    <th>Foto</th>
                                    <th>Data Anggota</th>
                                    <th>No. Anggota</th>
                                    <th>NIK</th>
                                    <th>Status</th>
                                    <th>Tanggal Gabung</th>
                                    <th>Simpanan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="membersTableBody">
                                <!-- Data loaded via Ajax -->
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Bulk Actions -->
                    <div class="row mt-3" id="bulkActions" style="display: none;">
                        <div class="col-md-6">
                            <span id="selectedCount">0</span> anggota dipilih
                        </div>
                        <div class="col-md-6 text-end">
                            <button class="btn btn-outline-primary" onclick="bulkEdit()">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <button class="btn btn-outline-success" onclick="bulkExport()">
                                <i class="fas fa-download"></i> Export
                            </button>
                            <button class="btn btn-outline-danger" onclick="bulkDelete()">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </div>
                    </div>
                    
                    <!-- Pagination -->
                    <nav aria-label="Page navigation" class="mt-3">
                        <ul class="pagination justify-content-center" id="pagination">
                            <!-- Pagination loaded via Ajax -->
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Member Detail Modal -->
<div class="modal fade" id="memberDetailModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Anggota</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="memberDetailContent">
                <!-- Content loaded via Ajax -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-primary" onclick="editMember(currentMemberId)">
                    <i class="fas fa-edit"></i> Edit
                </button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
let currentMemberId = null;
let selectedMembers = [];

$(document).ready(function() {
    loadMembers();
    loadStatistics();
    
    // Event handlers
    $('#searchMember').on('keyup', debounce(loadMembers, 300));
    $('#filterStatus, #filterDate, #filterLimit').on('change', loadMembers);
    
    // Select all checkbox
    $('#selectAll').on('change', function() {
        const isChecked = $(this).is(':checked');
        $('.member-checkbox').prop('checked', isChecked);
        updateBulkActions();
    });
    
    // Individual checkboxes
    $(document).on('change', '.member-checkbox', function() {
        updateBulkActions();
    });
});

function loadMembers(page = 1) {
    const search = $('#searchMember').val();
    const status = $('#filterStatus').val();
    const date = $('#filterDate').val();
    const limit = $('#filterLimit').val();
    
    $.ajax({
        url: '<?= site_url('api/members') ?>',
        type: 'GET',
        data: { page, search, status, date, limit },
        dataType: 'json',
        success: function(response) {
            renderMembersTable(response.data);
            renderPagination(response.meta.pagination);
        },
        error: function(xhr) {
            Swal.fire('Error', 'Gagal memuat data anggota', 'error');
        }
    });
}

function renderMembersTable(members) {
    let html = '';
    members.forEach((member, index) => {
        const statusBadge = getStatusBadge(member.status);
        const photo = member.photo ? `<img src="${base_url('uploads/members/' + member.photo)}" class="rounded-circle" width="40" height="40">` : '<div class="avatar-sm bg-secondary rounded-circle d-flex align-items-center justify-content-center"><span class="text-white">' + member.name.charAt(0) + '</span></div>';
        
        html += `
            <tr>
                <td>
                    <input type="checkbox" class="form-check-input member-checkbox" value="${member.id}">
                </td>
                <td>${index + 1}</td>
                <td>${photo}</td>
                <td>
                    <div class="d-flex align-items-center">
                        <div>
                            <div class="fw-semibold">${member.name}</div>
                            <small class="text-muted">${member.phone}</small><br>
                            <small class="text-muted">${member.email}</small>
                        </div>
                    </div>
                </td>
                <td><code>${member.member_number}</code></td>
                <td><code>${member.nik}</code></td>
                <td>${statusBadge}</td>
                <td>${formatDate(member.join_date)}</td>
                <td>
                    <small class="text-success">Rp ${formatNumber(member.total_savings || 0)}</small><br>
                    <small class="text-info">Rp ${formatNumber(member.total_loans || 0)}</small>
                </td>
                <td>
                    <div class="btn-group btn-group-sm">
                        <button class="btn btn-outline-primary" onclick="viewMember(${member.id})" title="Lihat Detail">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="btn btn-outline-warning" onclick="editMember(${member.id})" title="Edit">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-outline-info" onclick="viewSavings(${member.id})" title="Simpanan">
                            <i class="fas fa-piggy-bank"></i>
                        </button>
                        <button class="btn btn-outline-success" onclick="viewLoans(${member.id})" title="Pinjaman">
                            <i class="fas fa-hand-holding-usd"></i>
                        </button>
                        <button class="btn btn-outline-danger" onclick="deleteMember(${member.id})" title="Hapus">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `;
    });
    
    $('#membersTableBody').html(html);
}

function getStatusBadge(status) {
    const badges = {
        'active': '<span class="badge bg-success">Aktif</span>',
        'inactive': '<span class="badge bg-warning">Tidak Aktif</span>',
        'resigned': '<span class="badge bg-danger">Keluar</span>'
    };
    return badges[status] || '<span class="badge bg-secondary">Unknown</span>';
}

function updateBulkActions() {
    selectedMembers = [];
    $('.member-checkbox:checked').each(function() {
        selectedMembers.push($(this).val());
    });
    
    const count = selectedMembers.length;
    $('#selectedCount').text(count);
    $('#bulkActions').toggle(count > 0);
    
    // Update select all checkbox
    const totalCheckboxes = $('.member-checkbox').length;
    const checkedCheckboxes = $('.member-checkbox:checked').length;
    $('#selectAll').prop('checked', totalCheckboxes === checkedCheckboxes);
}

function loadStatistics() {
    $.ajax({
        url: '<?= site_url('api/members/statistics') ?>',
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            $('#totalMembers').text(response.data.total);
            $('#activeMembers').text(response.data.active);
            $('#monthlyMembers').text(response.data.monthly);
            $('#totalSavings').text(formatCurrency(response.data.total_savings));
        }
    });
}

function viewMember(id) {
    currentMemberId = id;
    
    $.ajax({
        url: `<?= site_url('api/members') ?>/${id}`,
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            const member = response.data;
            
            let content = `
                <div class="row">
                    <div class="col-md-4 text-center">
                        ${member.photo ? `<img src="${base_url('uploads/members/' + member.photo)}" class="img-fluid rounded mb-3">` : '<div class="avatar-lg bg-secondary rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"><span class="text-white fs-2">' + member.name.charAt(0) + '</span></div>'}
                        <h6>${member.member_number}</h6>
                        ${getStatusBadge(member.status)}
                    </div>
                    <div class="col-md-8">
                        <h5 class="mb-3">Informasi Pribadi</h5>
                        <table class="table table-sm">
                            <tr>
                                <td width="150">Nama Lengkap:</td>
                                <td><strong>${member.name}</strong></td>
                            </tr>
                            <tr>
                                <td>NIK:</td>
                                <td><code>${member.nik}</code></td>
                            </tr>
                            <tr>
                                <td>Tanggal Lahir:</td>
                                <td>${formatDate(member.birth_date)}</td>
                            </tr>
                            <tr>
                                <td>Alamat:</td>
                                <td>${member.address}</td>
                            </tr>
                            <tr>
                                <td>Telepon:</td>
                                <td>${member.phone}</td>
                            </tr>
                            <tr>
                                <td>Email:</td>
                                <td>${member.email}</td>
                            </tr>
                            <tr>
                                <td>Tanggal Gabung:</td>
                                <td>${formatDate(member.join_date)}</td>
                            </tr>
                        </table>
                        
                        <h6 class="mb-3 mt-4">Informasi Keuangan</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h6>Total Simpanan</h6>
                                        <h4 class="text-success">${formatCurrency(member.total_savings || 0)}</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h6>Total Pinjaman</h6>
                                        <h4 class="text-info">${formatCurrency(member.total_loans || 0)}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            
            $('#memberDetailContent').html(content);
            $('#memberDetailModal').modal('show');
        },
        error: function(xhr) {
            Swal.fire('Error', 'Gagal memuat detail anggota', 'error');
        }
    });
}

function editMember(id) {
    window.location.href = `<?= site_url('members/edit') ?>/${id}`;
}

function deleteMember(id) {
    confirmAction('Apakah Anda yakin ingin menghapus anggota ini?', function() {
        $.ajax({
            url: `<?= site_url('api/members') ?>/${id}`,
            type: 'DELETE',
            dataType: 'json',
            success: function(response) {
                showSuccess('Anggota berhasil dihapus');
                loadMembers();
                loadStatistics();
            },
            error: function(xhr) {
                Swal.fire('Error', 'Gagal menghapus anggota', 'error');
            }
        });
    });
}

function viewSavings(id) {
    window.location.href = `<?= site_url('savings/member') ?>/${id}`;
}

function viewLoans(id) {
    window.location.href = `<?= site_url('loans/member') ?>/${id}`;
}

function exportMembers() {
    const search = $('#searchMember').val();
    const status = $('#filterStatus').val();
    const date = $('#filterDate').val();
    
    const params = new URLSearchParams({ search, status, date });
    window.open(`<?= site_url('api/members/export') ?>?${params.toString()}`, '_blank');
}

function importMembers() {
    window.location.href = '<?= site_url('members/import') ?>';
}

function printMembers() {
    window.print();
}

function resetFilters() {
    $('#searchMember').val('');
    $('#filterStatus').val('');
    $('#filterDate').val('');
    $('#filterLimit').val('10');
    loadMembers();
}

function bulkEdit() {
    if (selectedMembers.length === 0) return;
    
    // Implement bulk edit functionality
    Swal.fire('Info', 'Fitur bulk edit akan segera tersedia', 'info');
}

function bulkExport() {
    if (selectedMembers.length === 0) return;
    
    const params = new URLSearchParams({ ids: selectedMembers.join(',') });
    window.open(`<?= site_url('api/members/export') ?>?${params.toString()}`, '_blank');
}

function bulkDelete() {
    if (selectedMembers.length === 0) return;
    
    confirmAction(`Apakah Anda yakin ingin menghapus ${selectedMembers.length} anggota?`, function() {
        $.ajax({
            url: '<?= site_url('api/members/bulk-delete') ?>',
            type: 'POST',
            data: { ids: selectedMembers },
            dataType: 'json',
            success: function(response) {
                showSuccess(`${selectedMembers.length} anggota berhasil dihapus`);
                selectedMembers = [];
                loadMembers();
                loadStatistics();
            },
            error: function(xhr) {
                Swal.fire('Error', 'Gagal menghapus anggota', 'error');
            }
        });
    });
}

function formatNumber(num) {
    return new Intl.NumberFormat('id-ID').format(num);
}
</script>
<?= $this->endSection() ?>
```

## 3. API Routes Configuration

#### 3.1 Routes (`/app/Config/Routes.php`)
```php
<?php

namespace Config;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

// Load the system's routing file first, so that the app and ENVIRONMENT
// can override as needed.
if (is_file(SYSTEMPATH . 'Config/Routes.php')) {
    require SYSTEMPATH . 'Config/Routes.php';
}

/*
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(true);

/*
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// We get a performance increase by specifying the default
// route since we don't have to scan directories.
$routes->get('/', 'Home::index');

// Authentication routes
$routes->group('auth', ['namespace' => 'App\Controllers'], function($routes) {
    $routes->get('login', 'AuthController::login');
    $routes->post('login', 'AuthController::doLogin');
    $routes->get('logout', 'AuthController::logout');
    $routes->get('register', 'AuthController::register');
    $routes->post('register', 'AuthController::doRegister');
    $routes->get('verify/(:num)', 'AuthController::verify/$1');
    $routes->get('forgot-password', 'AuthController::forgotPassword');
    $routes->post('forgot-password', 'AuthController::doForgotPassword');
    $routes->get('reset-password/(:any)', 'AuthController::resetPassword/$1');
    $routes->post('reset-password', 'AuthController::doResetPassword');
});

// Dashboard route
$routes->get('dashboard', 'DashboardController::index', ['filter' => 'auth']);

// Tenant routes (Super Admin only)
$routes->group('tenants', ['namespace' => 'App\Controllers', 'filter' => 'auth:super_admin'], function($routes) {
    $routes->get('/', 'TenantController::index');
    $routes->get('create', 'TenantController::create');
    $routes->post('create', 'TenantController::store');
    $routes->get('(:num)', 'TenantController::show/$1');
    $routes->get('(:num)/edit', 'TenantController::edit/$1');
    $routes->put('(:num)', 'TenantController::update/$1');
    $routes->delete('(:num)', 'TenantController::delete/$1');
    $routes->get('(:num)/verify', 'TenantController::verify/$1');
    $routes->post('(:num)/approve', 'TenantController::approve/$1');
    $routes->post('(:num)/suspend', 'TenantController::suspend/$1');
});

// Member routes
$routes->group('members', ['namespace' => 'App\Controllers', 'filter' => 'auth'], function($routes) {
    $routes->get('/', 'MemberController::index');
    $routes->get('create', 'MemberController::create');
    $routes->post('create', 'MemberController::store');
    $routes->get('(:num)', 'MemberController::show/$1');
    $routes->get('(:num)/edit', 'MemberController::edit/$1');
    $routes->put('(:num)', 'MemberController::update/$1');
    $routes->delete('(:num)', 'MemberController::delete/$1');
    $routes->get('import', 'MemberController::import');
    $routes->post('import', 'MemberController::doImport');
    $routes->get('export', 'MemberController::export');
    $routes->get('profile', 'MemberController::profile');
    $routes->put('profile', 'MemberController::updateProfile');
});

// Savings routes
$routes->group('savings', ['namespace' => 'App\Controllers', 'filter' => 'auth'], function($routes) {
    $routes->get('/', 'SavingsController::index');
    $routes->get('create', 'SavingsController::create');
    $routes->post('create', 'SavingsController::store');
    $routes->get('(:num)', 'SavingsController::show/$1');
    $routes->get('(:num)/edit', 'SavingsController::edit/$1');
    $routes->put('(:num)', 'SavingsController::update/$1');
    $routes->delete('(:num)', 'SavingsController::delete/$1');
    $routes->get('member/(:num)', 'SavingsController::memberSavings/$1');
    $routes->get('balance/(:num)', 'SavingsController::balance/$1');
    $routes->get('report', 'SavingsController::report');
});

// Loan routes
$routes->group('loans', ['namespace' => 'App\Controllers', 'filter' => 'auth'], function($routes) {
    $routes->get('/', 'LoanController::index');
    $routes->get('create', 'LoanController::create');
    $routes->post('create', 'LoanController::store');
    $routes->get('(:num)', 'LoanController::show/$1');
    $routes->get('(:num)/edit', 'LoanController::edit/$1');
    $routes->put('(:num)', 'LoanController::update/$1');
    $routes->delete('(:num)', 'LoanController::delete/$1');
    $routes->put('(:num)/approve', 'LoanController::approve/$1');
    $routes->put('(:num)/reject', 'LoanController::reject/$1');
    $routes->put('(:num)/disburse', 'LoanController::disburse/$1');
    $routes->get('(:num)/schedule', 'LoanController::schedule/$1');
    $routes->get('member/(:num)', 'LoanController::memberLoans/$1');
});

// Installment routes
$routes->group('installments', ['namespace' => 'App\Controllers', 'filter' => 'auth'], function($routes) {
    $routes->get('/', 'InstallmentController::index');
    $routes->get('(:num)', 'InstallmentController::show/$1');
    $routes->post('(:num)/pay', 'InstallmentController::pay/$1');
    $routes->get('(:num)/receipt', 'InstallmentController::receipt/$1');
    $routes->get('reminder', 'InstallmentController::reminder');
    $routes->get('overdue', 'InstallmentController::overdue');
});

// Accounting routes
$routes->group('accounting', ['namespace' => 'App\Controllers', 'filter' => 'auth'], function($routes) {
    $routes->get('journal', 'AccountingController::journal');
    $routes->post('journal', 'AccountingController::createJournal');
    $routes->get('ledger', 'AccountingController::ledger');
    $routes->get('trial-balance', 'AccountingController::trialBalance');
    $routes->get('income-statement', 'AccountingController::incomeStatement');
    $routes->get('balance-sheet', 'AccountingController::balanceSheet');
    $routes->get('cash-flow', 'AccountingController::cashFlow');
    $routes->get('close-book', 'AccountingController::closeBook');
    $routes->post('close-book', 'AccountingController::doCloseBook');
});

// Report routes
$routes->group('reports', ['namespace' => 'App\Controllers', 'filter' => 'auth'], function($routes) {
    $routes->get('members', 'ReportController::members');
    $routes->get('savings', 'ReportController::savings');
    $routes->get('loans', 'ReportController::loans');
    $routes->get('financial', 'ReportController::financial');
    $routes->get('annual', 'ReportController::annual');
    $routes->get('shu', 'ReportController::shu');
    $routes->get('rat', 'ReportController::rat');
});

// API routes
$routes->group('api', ['namespace' => 'App\Controllers\Api'], function($routes) {
    // Authentication API
    $routes->post('auth/login', 'AuthApiController::login');
    $routes->post('auth/logout', 'AuthApiController::logout');
    $routes->post('auth/refresh', 'AuthApiController::refresh');
    $routes->get('auth/profile', 'AuthApiController::profile');
    
    // Tenant API
    $routes->get('tenants', 'TenantApiController::index');
    $routes->post('tenants', 'TenantApiController::store');
    $routes->get('tenants/(:num)', 'TenantApiController::show/$1');
    $routes->put('tenants/(:num)', 'TenantApiController::update/$1');
    $routes->delete('tenants/(:num)', 'TenantApiController::delete/$1');
    
    // Member API
    $routes->get('members', 'MemberApiController::index');
    $routes->post('members', 'MemberApiController::store');
    $routes->get('members/(:num)', 'MemberApiController::show/$1');
    $routes->put('members/(:num)', 'MemberApiController::update/$1');
    $routes->delete('members/(:num)', 'MemberApiController::delete/$1');
    $routes->get('members/statistics', 'MemberApiController::statistics');
    $routes->get('members/export', 'MemberApiController::export');
    $routes->post('members/import', 'MemberApiController::import');
    $routes->post('members/bulk-delete', 'MemberApiController::bulkDelete');
    
    // Savings API
    $routes->get('savings', 'SavingsApiController::index');
    $routes->post('savings', 'SavingsApiController::store');
    $routes->get('savings/(:num)', 'SavingsApiController::show/$1');
    $routes->put('savings/(:num)', 'SavingsApiController::update/$1');
    $routes->delete('savings/(:num)', 'SavingsApiController::delete/$1');
    $routes->get('savings/balance/(:num)', 'SavingsApiController::balance/$1');
    $routes->get('savings/member/(:num)', 'SavingsApiController::memberSavings/$1');
    
    // Loan API
    $routes->get('loans', 'LoanApiController::index');
    $routes->post('loans', 'LoanApiController::store');
    $routes->get('loans/(:num)', 'LoanApiController::show/$1');
    $routes->put('loans/(:num)', 'LoanApiController::update/$1');
    $routes->delete('loans/(:num)', 'LoanApiController::delete/$1');
    $routes->put('loans/(:num)/approve', 'LoanApiController::approve/$1');
    $routes->put('loans/(:num)/reject', 'LoanApiController::reject/$1');
    $routes->put('loans/(:num)/disburse', 'LoanApiController::disburse/$1');
    $routes->get('loans/(:num)/schedule', 'LoanApiController::schedule/$1');
    
    // Installment API
    $routes->get('installments', 'InstallmentApiController::index');
    $routes->post('installments/(:num)/pay', 'InstallmentApiController::pay/$1');
    $routes->get('installments/(:num)/receipt', 'InstallmentApiController::receipt/$1');
    $routes->get('installments/reminder', 'InstallmentApiController::reminder');
    
    // Accounting API
    $routes->get('accounting/journal', 'AccountingApiController::journal');
    $routes->post('accounting/journal', 'AccountingApiController::createJournal');
    $routes->get('accounting/ledger', 'AccountingApiController::ledger');
    $routes->get('accounting/trial-balance', 'AccountingApiController::trialBalance');
    $routes->get('accounting/income-statement', 'AccountingApiController::incomeStatement');
    $routes->get('accounting/balance-sheet', 'AccountingApiController::balanceSheet');
    $routes->get('accounting/cash-flow', 'AccountingApiController::cashFlow');
    
    // Report API
    $routes->get('reports/members', 'ReportApiController::members');
    $routes->get('reports/savings', 'ReportApiController::savings');
    $routes->get('reports/loans', 'ReportApiController::loans');
    $routes->get('reports/financial', 'ReportApiController::financial');
    $routes->get('reports/annual', 'ReportApiController::annual');
});

/*
 * --------------------------------------------------------------------
 * Additional Routing
 * --------------------------------------------------------------------
 *
 * There will often be times that you need additional routing and you
 * need it to be able to override any defaults in this file. Environment
 * based routes is one such time. require() additional route files here
 * to make that happen.
 *
 * You will have access to the $routes object within that file without
 * needing to reload it.
 */
if (is_file(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}
```

## 4. Database Migrations

#### 4.1 Create Tenants Table Migration
```php
<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTenantsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 5,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'name' => [
                'type' => 'VARCHAR',
                'constraint' => '200',
                'null' => false,
            ],
            'legal_number' => [
                'type' => 'VARCHAR',
                'constraint' => '50',
                'null' => false,
                'unique' => true,
            ],
            'type' => [
                'type' => "ENUM('produksi','konsumsi','pemasaran','simpan_pinjam','jasa')",
                'null' => false,
                'default' => 'simpan_pinjam',
            ],
            'established_date' => [
                'type' => 'DATE',
                'null' => false,
            ],
            'initial_capital' => [
                'type' => 'DECIMAL',
                'constraint' => '15,2',
                'null' => false,
                'default' => 0.00,
            ],
            'address' => [
                'type' => 'TEXT',
                'null' => false,
            ],
            'phone' => [
                'type' => 'VARCHAR',
                'constraint' => '20',
                'null' => false,
            ],
            'email' => [
                'type' => 'VARCHAR',
                'constraint' => '100',
                'null' => false,
                'unique' => true,
            ],
            'website' => [
                'type' => 'VARCHAR',
                'constraint' => '100',
                'null' => true,
            ],
            'status' => [
                'type' => "ENUM('pending','active','suspended')",
                'null' => false,
                'default' => 'pending',
            ],
            'registration_number' => [
                'type' => 'VARCHAR',
                'constraint' => '50',
                'null' => true,
                'unique' => true,
            ],
            'verified_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'documents' => [
                'type' => 'JSON',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'TIMESTAMP',
                'null' => false,
                'default' => 'CURRENT_TIMESTAMP',
            ],
            'updated_at' => [
                'type' => 'TIMESTAMP',
                'null' => false,
                'default' => 'CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP',
            ],
        ]);
        
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('status');
        $this->forge->addKey('legal_number');
        $this->forge->addKey('registration_number');
        $this->forge->createTable('tenants');
    }

    public function down()
    {
        $this->forge->dropTable('tenants');
    }
}
```

## 5. Security & Validation

#### 5.1 Validation Rules (Custom)
```php
<?php

namespace App\Validation;

use CodeIgniter\Validation\Rules;

class CustomRules
{
    /**
     * Validate Indonesian NIK (ID Number)
     */
    public function validate_nik(string $str, string &$error = null): bool
    {
        // Check length (16 digits)
        if (!preg_match('/^[0-9]{16}$/', $str)) {
            $error = 'NIK harus 16 digit angka';
            return false;
        }
        
        // Basic validation for province code (01-94)
        $provinceCode = substr($str, 0, 2);
        if ($provinceCode < 1 || $provinceCode > 94) {
            $error = 'Kode provinsi tidak valid';
            return false;
        }
        
        return true;
    }
    
    /**
     * Validate cooperative registration number
     */
    public function validate_registration_number(string $str, string &$error = null): bool
    {
        // Format: KOP-YYYY-XXXXXX
        if (!preg_match('/^KOP-\d{4}-\d{6}$/', $str)) {
            $error = 'Format nomor registrasi tidak valid (KOP-YYYY-XXXXXX)';
            return false;
        }
        
        return true;
    }
    
    /**
     * Validate member number
     */
    public function validate_member_number(string $str, string &$error = null): bool
    {
        // Format: KOP-XXXX-XXXX
        if (!preg_match('/^KOP-\d{4}-\d{4}$/', $str)) {
            $error = 'Format nomor anggota tidak valid (KOP-XXXX-XXXX)';
            return false;
        }
        
        return true;
    }
    
    /**
     * Validate loan amount according to cooperative rules
     */
    public function validate_loan_amount(string $str, string &$error = null, array $data = []): bool
    {
        $amount = floatval($str);
        $memberId = $data['member_id'] ?? null;
        
        if (!$memberId) {
            $error = 'ID anggota diperlukan';
            return false;
        }
        
        // Get member's total savings
        $memberModel = new \App\Models\Member();
        $member = $memberModel->find($memberId);
        
        if (!$member) {
            $error = 'Anggota tidak ditemukan';
            return false;
        }
        
        $savingsModel = new \App\Models\Savings();
        $totalSavings = $savingsModel->getMemberTotalSavings($memberId);
        
        // Loan amount should not exceed 3x total savings
        if ($amount > ($totalSavings * 3)) {
            $error = 'Jumlah pinjaman maksimal 3x total simpanan';
            return false;
        }
        
        return true;
    }
    
    /**
     * Validate interest rate according to regulations
     */
    public function validate_interest_rate(string $str, string &$error = null): bool
    {
        $rate = floatval($str);
        
        // Maximum interest rate according to Bank Indonesia regulations
        if ($rate > 24) {
            $error = 'Suku bunga maksimal 24% per tahun';
            return false;
        }
        
        if ($rate < 0) {
            $error = 'Suku bunga tidak boleh negatif';
            return false;
        }
        
        return true;
    }
}
```

## 6. File Structure Summary

```
/app
├── Controllers/
│   ├── TenantController.php
│   ├── MemberController.php
│   ├── SavingsController.php
│   ├── LoanController.php
│   ├── InstallmentController.php
│   ├── AccountingController.php
│   ├── ReportController.php
│   ├── DashboardController.php
│   ├── AuthController.php
│   └── Api/
│       ├── TenantApiController.php
│       ├── MemberApiController.php
│       ├── SavingsApiController.php
│       ├── LoanApiController.php
│       ├── InstallmentApiController.php
│       ├── AccountingApiController.php
│       ├── ReportApiController.php
│       └── AuthApiController.php
├── Models/
│   ├── Tenant.php
│   ├── User.php
│   ├── Member.php
│   ├── Savings.php
│   ├── Loan.php
│   ├── Installment.php
│   ├── JournalEntry.php
│   ├── AuditLog.php
│   └── Setting.php
├── Views/
│   ├── templates/
│   │   └── layout.php
│   ├── tenants/
│   │   ├── index.php
│   │   ├── create.php
│   │   ├── edit.php
│   │   └── show.php
│   ├── members/
│   │   ├── index.php
│   │   ├── create.php
│   │   ├── edit.php
│   │   ├── show.php
│   │   └── import.php
│   ├── savings/
│   ├── loans/
│   ├── installments/
│   ├── accounting/
│   ├── reports/
│   ├── dashboard/
│   ├── auth/
│   └── emails/
│       ├── tenant_verification.php
│       ├── member_welcome.php
│       ├── loan_approval.php
│       └── monthly_statement.php
├── Database/Migrations/
│   ├── CreateTenantsTable.php
│   ├── CreateUsersTable.php
│   ├── CreateMembersTable.php
│   ├── CreateSavingsTable.php
│   ├── CreateLoansTable.php
│   ├── CreateInstallmentsTable.php
│   ├── CreateJournalEntriesTable.php
│   └── CreateAuditLogsTable.php
├── Validation/
│   └── CustomRules.php
└── Helpers/
    └── koperasi_helper.php

/assets
├── css/
│   └── custom.css
├── js/
│   └── custom.js
├── images/
│   └── favicon.ico
└── uploads/
    ├── tenants/
    ├── members/
    ├── documents/
    └── reports/

/writable
├── uploads/
│   ├── tenants/
│   ├── members/
│   ├── documents/
│   └── temp/
├── logs/
└── cache/
```

## 7. Compliance Checklist

### UU No. 25 Tahun 1992 Compliance:
- ✅ **Pasal 5**: Minimal 20 anggota untuk pendirian
- ✅ **Pasal 6**: Buku daftar anggota terstruktur
- ✅ **Pasal 8**: Simpanan pokok dan wajib terintegrasi
- ✅ **Pasal 21**: Rapat Anggota sebagai kekuasaan tertinggi
- ✅ **Pasal 23**: Perubahan Anggaran Dasar melalui RAT
- ✅ **Pasal 24**: Pengurus dipilih dari dan oleh anggota
- ✅ **Pasal 28**: Pembukuan tertib dan teratur
- ✅ **Pasal 29**: Kewajiban pembukuan
- ✅ **Pasal 30**: Tahun buku 1 Januari - 31 Desember

### Technical Compliance:
- ✅ Multi-tenant architecture
- ✅ Role-based access control
- ✅ Audit trail untuk semua transaksi
- ✅ Data validation sesuai regulasi
- ✅ Reporting untuk kepatuhan
- ✅ Security best practices
- ✅ Responsive design untuk mobile
- ✅ RESTful API untuk integrasi
- ✅ File management dengan backup
- ✅ Email notifications otomatis

Spesifikasi CRUD ini dirancang untuk memenuhi semua persyaratan hukum dan teknis sesuai UU No. 25 Tahun 1992 tentang Perkoperasian, dengan implementasi yang komprehensif dari frontend hingga backend.