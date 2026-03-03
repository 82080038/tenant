# Strategi Lengkap Accounting & Reporting untuk Aplikasi Koperasi

## Executive Summary

Panduan komprehensif untuk implementasi sistem akuntansi dan reporting yang compliant dengan standar akuntansi Indonesia (SAK-ETAP), regulasi koperasi, dan kebutuhan bisnis modern. Dokumen ini mencakup jenis-jenis accounting, reporting hierarchy, implementasi teknis, dan best practices.

---

## 1. Accounting System Architecture

### 1.1 Accounting Framework Overview

```
┌─────────────────────────────────────────────────────────────┐
│                    Accounting System Architecture             │
├─────────────────────────────────────────────────────────────┤
│  Transaction Layer  │  Journal Layer  │  Reporting Layer     │
├─────────────────────────────────────────────────────────────┤
│  • Savings         │  • General      │  • Financial         │
│  • Loans           │    Journal       │    Statements        │
│  • Payments        │  • Sub-ledgers  │  • Management        │
│  • Expenses        │  • Trial Balance│    Reports           │
│  • Revenue         │  • Adjustments  │  • Regulatory        │
│  • Assets          │                 │    Reports           │
│  • Liabilities     │                 │  • Operational        │
│  • Equity          │                 │    Reports           │
└─────────────────────────────────────────────────────────────┘
```

### 1.2 Chart of Accounts Structure

#### 1.2.1 Standard COA untuk Koperasi (SAK-ETAP Compliant)
```sql
-- Level 1: Main Categories
-- 1. AKTIVA
-- 2. KEWAJIBAN  
-- 3. MODAL
-- 4. PENDAPATAN
-- 5. BEBAN

-- Level 2: Sub-Categories
-- 1.1 AKTIVA LANCAR
-- 1.2 AKTIVA TETAP
-- 2.1 KEWAJIBAN LANCAR
-- 2.2 KEWAJIBAN JANGKA PANJANG
-- 3.1 MODAL POKOK
-- 3.2 CADANGAN
-- 3.3 SHU TAHUN BERJALAN
-- 4.1 PENDAPATAN USAHA
-- 4.2 PENDAPATAN DI LUAR USAHA
-- 5.1 BEBAN USAHA
-- 5.2 BEBAN DI LUAR USAHA

-- Level 3: Detail Accounts
-- 1.1.1 Kas
-- 1.1.2 Bank
-- 1.1.3 Piutang Anggota
-- 1.1.4 Piutang Lainnya
-- 1.1.5 Persediaan
-- 1.2.1 Peralatan Kantor
-- 1.2.2 Kendaraan Operasional
-- 1.2.3 Gedung Kantor
-- 1.2.4 Akumulasi Penyusutan
-- 2.1.1 Hutang Bank
-- 2.1.2 Hutang Supplier
-- 2.1.3 Simpanan Anggota
-- 2.1.4 Hutang Pajak
-- 2.2.1 Hutang Jangka Panjang
-- 3.1.1 Simpanan Pokok
-- 3.1.2 Modal Disetor
-- 3.2.1 Cadangan Kerugian
-- 3.2.2 Cadangan Umum
-- 3.3.1 SHU Belum Dibagi
-- 3.3.2 SHU Tahun Lalu
-- 4.1.1 Pendapatan Bunga Pinjaman
-- 4.1.2 Pendapatan Jasa Administrasi
-- 4.1.3 Pendapatan Usaha Lainnya
-- 4.2.1 Pendapatan Bunga Bank
-- 4.2.2 Pendapatan Investasi
-- 5.1.1 Beban Bunga Simpanan
-- 5.1.2 Beban Gaji dan Upah
-- 5.1.3 Beban Sewa
-- 5.1.4 Beban Listrik dan Air
-- 5.1.5 Beban Telepon dan Internet
-- 5.1.6 Beban Penyusutan
-- 5.1.7 Beban Administrasi Bank
-- 5.1.8 Beban Pemasaran
-- 5.2.1 Beban Pajak
-- 5.2.2 Beban Kerugian
```

#### 1.2.2 Dynamic COA Management
```php
<?php
// Chart of Accounts Manager
class ChartOfAccountsManager
{
    public static function createStandardCOA($tenantId)
    {
        $standardAccounts = [
            // Aktiva Lancar
            ['code' => '1.1.1', 'name' => 'Kas', 'type' => 'asset', 'normal_balance' => 'debit'],
            ['code' => '1.1.2', 'name' => 'Bank', 'type' => 'asset', 'normal_balance' => 'debit'],
            ['code' => '1.1.3', 'name' => 'Piutang Anggota', 'type' => 'asset', 'normal_balance' => 'debit'],
            ['code' => '1.1.4', 'name' => 'Piutang Lainnya', 'type' => 'asset', 'normal_balance' => 'debit'],
            
            // Simpanan Anggota (Liabilities)
            ['code' => '2.1.1', 'name' => 'Simpanan Pokok', 'type' => 'liability', 'normal_balance' => 'credit'],
            ['code' => '2.1.2', 'name' => 'Simpanan Wajib', 'type' => 'liability', 'normal_balance' => 'credit'],
            ['code' => '2.1.3', 'name' => 'Simpanan Sukarela', 'type' => 'liability', 'normal_balance' => 'credit'],
            
            // Modal
            ['code' => '3.1.1', 'name' => 'Modal Awal', 'type' => 'equity', 'normal_balance' => 'credit'],
            ['code' => '3.2.1', 'name' => 'SHU Tahun Berjalan', 'type' => 'equity', 'normal_balance' => 'credit'],
            
            // Pendapatan
            ['code' => '4.1.1', 'name' => 'Pendapatan Bunga Pinjaman', 'type' => 'revenue', 'normal_balance' => 'credit'],
            ['code' => '4.1.2', 'name' => 'Pendapatan Administrasi', 'type' => 'revenue', 'normal_balance' => 'credit'],
            
            // Beban
            ['code' => '5.1.1', 'name' => 'Beban Bunga Simpanan', 'type' => 'expense', 'normal_balance' => 'debit'],
            ['code' => '5.1.2', 'name' => 'Beban Operasional', 'type' => 'expense', 'normal_balance' => 'debit'],
        ];
        
        foreach ($standardAccounts as $account) {
            self::createAccount($tenantId, $account);
        }
    }
    
    public static function createAccount($tenantId, $accountData)
    {
        $stmt = DatabaseConnectionManager::getTenantConnection($tenantId)->prepare(
            "INSERT INTO chart_of_accounts 
             (tenant_id, code, name, account_type, normal_balance, level, parent_id, is_active) 
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );
        
        $level = count(explode('.', $accountData['code']));
        $parentId = self::getParentAccountId($tenantId, $accountData['code']);
        
        $stmt->execute([
            $tenantId,
            $accountData['code'],
            $accountData['name'],
            $accountData['type'],
            $accountData['normal_balance'],
            $level,
            $parentId,
            true
        ]);
    }
}
```

---

## 2. Jenis-Jenis Accounting System

### 2.1 Core Accounting Modules

#### 2.1.1 General Ledger (Buku Besar)
**Functionality:**
- Central repository untuk semua transaksi keuangan
- Double-entry bookkeeping compliance
- Trial balance generation
- Period closing procedures
- Audit trail maintenance

**Key Features:**
```php
<?php
// General Ledger Manager
class GeneralLedgerManager
{
    public static function recordJournalEntry($tenantId, $journalData)
    {
        $connection = DatabaseConnectionManager::getTenantConnection($tenantId);
        
        // Validate journal entry
        self::validateJournalEntry($journalData);
        
        // Create journal entry header
        $stmt = $connection->prepare(
            "INSERT INTO journal_entries 
             (tenant_id, transaction_number, transaction_date, description, 
              reference_type, reference_id, total_debit, total_credit, status, created_by) 
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        
        $stmt->execute([
            $tenantId,
            $journalData['transaction_number'],
            $journalData['transaction_date'],
            $journalData['description'],
            $journalData['reference_type'] ?? null,
            $journalData['reference_id'] ?? null,
            $journalData['total_debit'],
            $journalData['total_credit'],
            'posted',
            $journalData['created_by']
        ]);
        
        $journalEntryId = $connection->lastInsertId();
        
        // Create journal entry lines
        foreach ($journalData['lines'] as $line) {
            self::createJournalEntryLine($tenantId, $journalEntryId, $line);
        }
        
        // Update account balances
        self::updateAccountBalances($tenantId, $journalData['lines']);
        
        return $journalEntryId;
    }
    
    private static function validateJournalEntry($journalData)
    {
        $totalDebit = 0;
        $totalCredit = 0;
        
        foreach ($journalData['lines'] as $line) {
            $totalDebit += $line['debit_amount'];
            $totalCredit += $line['credit_amount'];
        }
        
        if (abs($totalDebit - $totalCredit) > 0.01) {
            throw new Exception("Journal entry must balance: Debit ($totalDebit) != Credit ($totalCredit)");
        }
        
        if (empty($journalData['lines'])) {
            throw new Exception("Journal entry must have at least one line");
        }
    }
}
```

#### 2.1.2 Sub-Ledgers (Buku Pembantu)
**Types of Sub-Ledgers:**

**A. Savings Sub-Ledger**
```php
<?php
// Savings Sub-Ledger Manager
class SavingsSubLedgerManager
{
    public static function recordSavingsTransaction($tenantId, $transactionData)
    {
        $connection = DatabaseConnectionManager::getTenantConnection($tenantId);
        
        // Record in savings table
        $stmt = $connection->prepare(
            "INSERT INTO savings 
             (tenant_id, member_id, savings_type_id, transaction_number, 
              transaction_date, transaction_type, amount, balance_before, 
              balance_after, description, created_by) 
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        
        $stmt->execute([
            $tenantId,
            $transactionData['member_id'],
            $transactionData['savings_type_id'],
            $transactionData['transaction_number'],
            $transactionData['transaction_date'],
            $transactionData['transaction_type'],
            $transactionData['amount'],
            $transactionData['balance_before'],
            $transactionData['balance_after'],
            $transactionData['description'],
            $transactionData['created_by']
        ]);
        
        $savingsId = $connection->lastInsertId();
        
        // Create corresponding journal entry
        $journalEntry = self::createSavingsJournalEntry($tenantId, $transactionData, $savingsId);
        
        return $savingsId;
    }
    
    private static function createSavingsJournalEntry($tenantId, $transactionData, $savingsId)
    {
        $lines = [];
        
        if ($transactionData['transaction_type'] === 'deposit') {
            // Debit Kas/Bank
            $lines[] = [
                'account_code' => '1.1.1', // Kas
                'debit_amount' => $transactionData['amount'],
                'credit_amount' => 0,
                'description' => 'Setoran ' . $transactionData['member_name']
            ];
            
            // Credit Simpanan
            $lines[] = [
                'account_code' => '2.1.3', // Simpanan Sukarela
                'debit_amount' => 0,
                'credit_amount' => $transactionData['amount'],
                'description' => 'Setoran ' . $transactionData['member_name']
            ];
        } elseif ($transactionData['transaction_type'] === 'withdrawal') {
            // Debit Simpanan
            $lines[] = [
                'account_code' => '2.1.3', // Simpanan Sukarela
                'debit_amount' => $transactionData['amount'],
                'credit_amount' => 0,
                'description' => 'Penarikan ' . $transactionData['member_name']
            ];
            
            // Credit Kas/Bank
            $lines[] = [
                'account_code' => '1.1.1', // Kas
                'debit_amount' => 0,
                'credit_amount' => $transactionData['amount'],
                'description' => 'Penarikan ' . $transactionData['member_name']
            ];
        }
        
        $journalData = [
            'transaction_number' => $transactionData['transaction_number'],
            'transaction_date' => $transactionData['transaction_date'],
            'description' => $transactionData['description'],
            'reference_type' => 'savings',
            'reference_id' => $savingsId,
            'total_debit' => $transactionData['amount'],
            'total_credit' => $transactionData['amount'],
            'lines' => $lines,
            'created_by' => $transactionData['created_by']
        ];
        
        return GeneralLedgerManager::recordJournalEntry($tenantId, $journalData);
    }
}
```

**B. Loans Sub-Ledger**
```php
<?php
// Loans Sub-Ledger Manager
class LoansSubLedgerManager
{
    public static function recordLoanDisbursement($tenantId, $loanData)
    {
        $connection = DatabaseConnectionManager::getTenantConnection($tenantId);
        
        // Update loan status
        $stmt = $connection->prepare(
            "UPDATE loans SET status = 'disbursed', disbursement_date = ?, 
             disbursed_by = ? WHERE id = ?"
        );
        $stmt->execute([
            $loanData['disbursement_date'],
            $loanData['disbursed_by'],
            $loanData['loan_id']
        ]);
        
        // Create journal entry for disbursement
        $journalEntry = self::createLoanDisbursementJournalEntry($tenantId, $loanData);
        
        return $journalEntry;
    }
    
    private static function createLoanDisbursementJournalEntry($tenantId, $loanData)
    {
        $lines = [];
        
        // Debit Piutang Anggota
        $lines[] = [
            'account_code' => '1.1.3', // Piutang Anggota
            'debit_amount' => $loanData['amount'],
            'credit_amount' => 0,
            'description' => 'Pencairan Pinjaman ' . $loanData['member_name']
        ];
        
        // Credit Kas/Bank
        $lines[] = [
            'account_code' => '1.1.1', // Kas
            'debit_amount' => 0,
            'credit_amount' => $loanData['amount'],
            'description' => 'Pencairan Pinjaman ' . $loanData['member_name']
        ];
        
        $journalData = [
            'transaction_number' => $loanData['transaction_number'],
            'transaction_date' => $loanData['disbursement_date'],
            'description' => 'Pencairan pinjaman ' . $loanData['loan_number'],
            'reference_type' => 'loan_disbursement',
            'reference_id' => $loanData['loan_id'],
            'total_debit' => $loanData['amount'],
            'total_credit' => $loanData['amount'],
            'lines' => $lines,
            'created_by' => $loanData['disbursed_by']
        ];
        
        return GeneralLedgerManager::recordJournalEntry($tenantId, $journalData);
    }
    
    public static function recordLoanRepayment($tenantId, $repaymentData)
    {
        $connection = DatabaseConnectionManager::getTenantConnection($tenantId);
        
        // Record installment payment
        $stmt = $connection->prepare(
            "UPDATE installments SET paid_amount = ?, paid_date = ?, 
             status = 'paid', received_by = ? WHERE id = ?"
        );
        $stmt->execute([
            $repaymentData['amount'],
            $repaymentData['payment_date'],
            $repaymentData['received_by'],
            $repaymentData['installment_id']
        ]);
        
        // Create journal entry for repayment
        $journalEntry = self::createLoanRepaymentJournalEntry($tenantId, $repaymentData);
        
        return $journalEntry;
    }
    
    private static function createLoanRepaymentJournalEntry($tenantId, $repaymentData)
    {
        $lines = [];
        
        // Debit Kas/Bank
        $lines[] = [
            'account_code' => '1.1.1', // Kas
            'debit_amount' => $repaymentData['amount'],
            'credit_amount' => 0,
            'description' => 'Angsuran Pinjaman ' . $repaymentData['member_name']
        ];
        
        // Credit Piutang Anggota (Principal)
        $lines[] = [
            'account_code' => '1.1.3', // Piutang Anggota
            'debit_amount' => 0,
            'credit_amount' => $repaymentData['principal_amount'],
            'description' => 'Pokok Angsuran ' . $repaymentData['member_name']
        ];
        
        // Credit Pendapatan Bunga
        if ($repaymentData['interest_amount'] > 0) {
            $lines[] = [
                'account_code' => '4.1.1', // Pendapatan Bunga Pinjaman
                'debit_amount' => 0,
                'credit_amount' => $repaymentData['interest_amount'],
                'description' => 'Bunga Pinjaman ' . $repaymentData['member_name']
            ];
        }
        
        $journalData = [
            'transaction_number' => $repaymentData['transaction_number'],
            'transaction_date' => $repaymentData['payment_date'],
            'description' => 'Angsuran pinjaman ' . $repaymentData['loan_number'],
            'reference_type' => 'loan_repayment',
            'reference_id' => $repaymentData['installment_id'],
            'total_debit' => $repaymentData['amount'],
            'total_credit' => $repaymentData['amount'],
            'lines' => $lines,
            'created_by' => $repaymentData['received_by']
        ];
        
        return GeneralLedgerManager::recordJournalEntry($tenantId, $journalData);
    }
}
```

#### 2.1.3 Fixed Assets Accounting
```php
<?php
// Fixed Assets Manager
class FixedAssetsManager
{
    public static function recordAssetAcquisition($tenantId, $assetData)
    {
        $connection = DatabaseConnectionManager::getTenantConnection($tenantId);
        
        // Record asset
        $stmt = $connection->prepare(
            "INSERT INTO fixed_assets 
             (tenant_id, asset_code, name, category, acquisition_date, 
              acquisition_cost, useful_life, depreciation_method, status) 
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        
        $stmt->execute([
            $tenantId,
            $assetData['asset_code'],
            $assetData['name'],
            $assetData['category'],
            $assetData['acquisition_date'],
            $assetData['acquisition_cost'],
            $assetData['useful_life'],
            $assetData['depreciation_method'],
            'active'
        ]);
        
        $assetId = $connection->lastInsertId();
        
        // Create journal entry
        $journalEntry = self::createAssetAcquisitionJournalEntry($tenantId, $assetData, $assetId);
        
        return $assetId;
    }
    
    private static function createAssetAcquisitionJournalEntry($tenantId, $assetData, $assetId)
    {
        $lines = [];
        
        // Debit Fixed Asset
        $lines[] = [
            'account_code' => self::getAssetAccountCode($assetData['category']),
            'debit_amount' => $assetData['acquisition_cost'],
            'credit_amount' => 0,
            'description' => 'Perolehan ' . $assetData['name']
        ];
        
        // Credit Kas/Bank atau Hutang
        if ($assetData['payment_type'] === 'cash') {
            $lines[] = [
                'account_code' => '1.1.1', // Kas
                'debit_amount' => 0,
                'credit_amount' => $assetData['acquisition_cost'],
                'description' => 'Pembelian ' . $assetData['name']
            ];
        } else {
            $lines[] = [
                'account_code' => '2.1.1', // Hutang
                'debit_amount' => 0,
                'credit_amount' => $assetData['acquisition_cost'],
                'description' => 'Pembelian ' . $assetData['name'] . ' (Kredit)'
            ];
        }
        
        $journalData = [
            'transaction_number' => $assetData['transaction_number'],
            'transaction_date' => $assetData['acquisition_date'],
            'description' => 'Perolehan aset tetap ' . $assetData['name'],
            'reference_type' => 'asset_acquisition',
            'reference_id' => $assetId,
            'total_debit' => $assetData['acquisition_cost'],
            'total_credit' => $assetData['acquisition_cost'],
            'lines' => $lines,
            'created_by' => $assetData['created_by']
        ];
        
        return GeneralLedgerManager::recordJournalEntry($tenantId, $journalData);
    }
    
    public static function calculateMonthlyDepreciation($tenantId, $period)
    {
        $connection = DatabaseConnectionManager::getTenantConnection($tenantId);
        
        // Get all active assets
        $stmt = $connection->prepare(
            "SELECT * FROM fixed_assets WHERE status = 'active' 
             AND acquisition_date <= ?"
        );
        $stmt->execute([$period]);
        $assets = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($assets as $asset) {
            $depreciation = self::calculateAssetDepreciation($asset, $period);
            
            if ($depreciation > 0) {
                self::recordDepreciation($tenantId, $asset, $depreciation, $period);
            }
        }
    }
    
    private static function calculateAssetDepreciation($asset, $period)
    {
        $monthsInUse = self::calculateMonthsInUse($asset['acquisition_date'], $period);
        $totalMonths = $asset['useful_life'] * 12;
        
        if ($monthsInUse >= $totalMonths) {
            return 0; // Asset fully depreciated
        }
        
        switch ($asset['depreciation_method']) {
            case 'straight_line':
                return $asset['acquisition_cost'] / $totalMonths;
                
            case 'declining_balance':
                // Double declining balance
                $rate = 2 / $asset['useful_life'];
                $bookValue = $asset['acquisition_cost'] - ($asset['acquisition_cost'] / $totalMonths * $monthsInUse);
                return min($bookValue * $rate / 12, $asset['acquisition_cost'] / $totalMonths);
                
            default:
                return $asset['acquisition_cost'] / $totalMonths;
        }
    }
}
```

### 2.2 Advanced Accounting Features

#### 2.2.1 SHU (Sisa Hasil Usaha) Calculation
```php
<?php
// SHU Calculation Manager
class SHUCalculationManager
{
    public static function calculateAnnualSHU($tenantId, $year)
    {
        $connection = DatabaseConnectionManager::getTenantConnection($tenantId);
        
        // Get total revenue
        $totalRevenue = self::getTotalRevenue($tenantId, $year);
        
        // Get total expenses
        $totalExpenses = self::getTotalExpenses($tenantId, $year);
        
        // Calculate SHU before tax
        $shuBeforeTax = $totalRevenue - $totalExpenses;
        
        // Calculate tax (if applicable)
        $tax = self::calculateTax($shuBeforeTax);
        
        // Calculate net SHU
        $netSHU = $shuBeforeTax - $tax;
        
        return [
            'total_revenue' => $totalRevenue,
            'total_expenses' => $totalExpenses,
            'shu_before_tax' => $shuBeforeTax,
            'tax' => $tax,
            'net_shu' => $netSHU
        ];
    }
    
    public static function distributeSHU($tenantId, $year, $distributionRules)
    {
        $shuCalculation = self::calculateAnnualSHU($tenantId, $year);
        $netSHU = $shuCalculation['net_shu'];
        
        $connection = DatabaseConnectionManager::getTenantConnection($tenantId);
        
        // Create SHU distribution record
        $stmt = $connection->prepare(
            "INSERT INTO shu_distributions 
             (tenant_id, year, total_shu, jasa_anggota, jasa_modal, 
              dana_pendidikan, dana_sosial, dana_pengembangan, created_at) 
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        
        $jasaAnggota = $netSHU * ($distributionRules['jasa_anggota'] / 100);
        $jasaModal = $netSHU * ($distributionRules['jasa_modal'] / 100);
        $danaPendidikan = $netSHU * ($distributionRules['dana_pendidikan'] / 100);
        $danaSosial = $netSHU * ($distributionRules['dana_sosial'] / 100);
        $danaPengembangan = $netSHU * ($distributionRules['dana_pengembangan'] / 100);
        
        $stmt->execute([
            $tenantId,
            $year,
            $netSHU,
            $jasaAnggota,
            $jasaModal,
            $danaPendidikan,
            $danaSosial,
            $danaPengembangan,
            date('Y-m-d H:i:s')
        ]);
        
        $shuDistributionId = $connection->lastInsertId();
        
        // Distribute jasa anggota to members
        self::distributeJasaAnggota($tenantId, $year, $jasaAnggota, $shuDistributionId);
        
        // Create journal entry for SHU distribution
        self::createSHUDistributionJournalEntry($tenantId, $shuDistributionId, $distributionRules);
        
        return $shuDistributionId;
    }
    
    private static function distributeJasaAnggota($tenantId, $year, $totalJasaAnggota, $shuDistributionId)
    {
        $connection = DatabaseConnectionManager::getTenantConnection($tenantId);
        
        // Get member activity data for the year
        $stmt = $connection->prepare(
            "SELECT m.id, m.member_number, m.name,
                    COALESCE(s.total_savings, 0) as total_savings,
                    COALESCE(l.total_loan_principal, 0) as total_loan_principal,
                    COALESCE(l.total_interest_paid, 0) as total_interest_paid
             FROM members m
             LEFT JOIN (
                 SELECT member_id, SUM(amount) as total_savings
                 FROM savings 
                 WHERE transaction_type = 'deposit' 
                 AND YEAR(transaction_date) = ?
                 GROUP BY member_id
             ) s ON m.id = s.member_id
             LEFT JOIN (
                 SELECT member_id, 
                        SUM(CASE WHEN status IN ('disbursed', 'active', 'completed') THEN amount ELSE 0 END) as total_loan_principal,
                        SUM(CASE WHEN status = 'completed' THEN total_interest ELSE 0 END) as total_interest_paid
                 FROM loans 
                 WHERE YEAR(disbursement_date) <= ?
                 GROUP BY member_id
             ) l ON m.id = l.member_id
             WHERE m.status = 'active'"
        );
        
        $stmt->execute([$year, $year]);
        $members = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Calculate total activity points
        $totalActivityPoints = 0;
        $memberPoints = [];
        
        foreach ($members as $member) {
            $points = ($member['total_savings'] * 0.3) + 
                     ($member['total_loan_principal'] * 0.4) + 
                     ($member['total_interest_paid'] * 0.3);
            
            $memberPoints[$member['id']] = $points;
            $totalActivityPoints += $points;
        }
        
        // Distribute jasa anggota based on activity points
        foreach ($members as $member) {
            if ($totalActivityPoints > 0) {
                $memberShare = ($memberPoints[$member['id']] / $totalActivityPoints) * $totalJasaAnggota;
                
                // Record member SHU
                $stmt = $connection->prepare(
                    "INSERT INTO member_shu 
                     (tenant_id, member_id, shu_distribution_id, year, 
                      activity_points, total_shu, created_at) 
                     VALUES (?, ?, ?, ?, ?, ?, ?)"
                );
                
                $stmt->execute([
                    $tenantId,
                    $member['id'],
                    $shuDistributionId,
                    $year,
                    $memberPoints[$member['id']],
                    $memberShare,
                    date('Y-m-d H:i:s')
                ]);
            }
        }
    }
}
```

#### 2.2.2 Budget Management
```php
<?php
// Budget Management Manager
class BudgetManager
{
    public static function createAnnualBudget($tenantId, $year, $budgetData)
    {
        $connection = DatabaseConnectionManager::getTenantConnection($tenantId);
        
        // Create budget header
        $stmt = $connection->prepare(
            "INSERT INTO budgets 
             (tenant_id, year, total_budget, status, created_by, created_at) 
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        
        $stmt->execute([
            $tenantId,
            $year,
            $budgetData['total_budget'],
            'draft',
            $budgetData['created_by'],
            date('Y-m-d H:i:s')
        ]);
        
        $budgetId = $connection->lastInsertId();
        
        // Create budget details
        foreach ($budgetData['details'] as $detail) {
            $stmt = $connection->prepare(
                "INSERT INTO budget_details 
                 (budget_id, account_code, budgeted_amount, description) 
                 VALUES (?, ?, ?, ?)"
            );
            
            $stmt->execute([
                $budgetId,
                $detail['account_code'],
                $detail['budgeted_amount'],
                $detail['description'] ?? null
            ]);
        }
        
        return $budgetId;
    }
    
    public static function getBudgetVsActual($tenantId, $year, $month = null)
    {
        $connection = DatabaseConnectionManager::getTenantConnection($tenantId);
        
        $dateFilter = $month ? "AND MONTH(je.transaction_date) = $month" : "";
        
        $stmt = $connection->prepare(
            "SELECT 
                bd.account_code,
                coa.name as account_name,
                bd.budgeted_amount,
                COALESCE(SUM(
                    CASE 
                        WHEN coa.normal_balance = 'debit' THEN jel.debit_amount - jel.credit_amount
                        ELSE jel.credit_amount - jel.debit_amount
                    END
                ), 0) as actual_amount,
                bd.budgeted_amount - COALESCE(SUM(
                    CASE 
                        WHEN coa.normal_balance = 'debit' THEN jel.debit_amount - jel.credit_amount
                        ELSE jel.credit_amount - jel.debit_amount
                    END
                ), 0) as variance
            FROM budget_details bd
            JOIN budgets b ON bd.budget_id = b.id
            JOIN chart_of_accounts coa ON bd.account_code = coa.code
            LEFT JOIN journal_entries je ON YEAR(je.transaction_date) = b.year $dateFilter
            LEFT JOIN journal_entry_lines jel ON je.id = jel.journal_entry_id AND jel.account_id = coa.id
            WHERE b.tenant_id = ? AND b.year = ? AND je.status = 'posted'
            GROUP BY bd.account_code, coa.name, bd.budgeted_amount
            ORDER BY coa.name"
        );
        
        $stmt->execute([$tenantId, $year]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
```

---

## 3. Reporting System Architecture

### 3.1 Report Classification

#### 3.1.1 Financial Statements (SAK-ETAP Compliant)
**A. Neraca (Balance Sheet)**
```php
<?php
// Balance Sheet Generator
class BalanceSheetGenerator
{
    public static function generateBalanceSheet($tenantId, $asOfDate)
    {
        $connection = DatabaseConnectionManager::getTenantConnection($tenantId);
        
        // Get account balances as of date
        $stmt = $connection->prepare(
            "SELECT 
                coa.code,
                coa.name,
                coa.account_type,
                coa.normal_balance,
                COALESCE(SUM(
                    CASE 
                        WHEN coa.normal_balance = 'debit' THEN jel.debit_amount - jel.credit_amount
                        ELSE jel.credit_amount - jel.debit_amount
                    END
                ), 0) as balance
            FROM chart_of_accounts coa
            LEFT JOIN journal_entry_lines jel ON coa.id = jel.account_id
            LEFT JOIN journal_entries je ON jel.journal_entry_id = je.id 
                AND je.transaction_date <= ? AND je.status = 'posted'
            WHERE coa.tenant_id = ? AND coa.is_active = true
            GROUP BY coa.id, coa.code, coa.name, coa.account_type, coa.normal_balance
            HAVING balance != 0
            ORDER BY coa.code"
        );
        
        $stmt->execute([$asOfDate, $tenantId]);
        $accountBalances = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Organize by account type
        $balanceSheet = [
            'assets' => [
                'current_assets' => [],
                'non_current_assets' => [],
                'total_assets' => 0
            ],
            'liabilities' => [
                'current_liabilities' => [],
                'non_current_liabilities' => [],
                'total_liabilities' => 0
            ],
            'equity' => [],
            'total_equity' => 0,
            'total_liabilities_equity' => 0
        ];
        
        foreach ($accountBalances as $account) {
            $balance = $account['normal_balance'] === 'debit' ? $account['balance'] : -$account['balance'];
            
            switch ($account['account_type']) {
                case 'asset':
                    if (self::isCurrentAsset($account['code'])) {
                        $balanceSheet['assets']['current_assets'][] = [
                            'code' => $account['code'],
                            'name' => $account['name'],
                            'balance' => $balance
                        ];
                    } else {
                        $balanceSheet['assets']['non_current_assets'][] = [
                            'code' => $account['code'],
                            'name' => $account['name'],
                            'balance' => $balance
                        ];
                    }
                    $balanceSheet['assets']['total_assets'] += $balance;
                    break;
                    
                case 'liability':
                    if (self::isCurrentLiability($account['code'])) {
                        $balanceSheet['liabilities']['current_liabilities'][] = [
                            'code' => $account['code'],
                            'name' => $account['name'],
                            'balance' => $balance
                        ];
                    } else {
                        $balanceSheet['liabilities']['non_current_liabilities'][] = [
                            'code' => $account['code'],
                            'name' => $account['name'],
                            'balance' => $balance
                        ];
                    }
                    $balanceSheet['liabilities']['total_liabilities'] += $balance;
                    break;
                    
                case 'equity':
                    $balanceSheet['equity'][] = [
                        'code' => $account['code'],
                        'name' => $account['name'],
                        'balance' => $balance
                    ];
                    $balanceSheet['total_equity'] += $balance;
                    break;
            }
        }
        
        $balanceSheet['total_liabilities_equity'] = $balanceSheet['total_liabilities'] + $balanceSheet['total_equity'];
        
        return [
            'as_of_date' => $asOfDate,
            'company_info' => self::getCompanyInfo($tenantId),
            'balance_sheet' => $balanceSheet
        ];
    }
    
    private static function isCurrentAsset($accountCode)
    {
        $currentAssetCodes = ['1.1.1', '1.1.2', '1.1.3', '1.1.4', '1.1.5'];
        return in_array(substr($accountCode, 0, 4), $currentAssetCodes);
    }
    
    private static function isCurrentLiability($accountCode)
    {
        $currentLiabilityCodes = ['2.1.1', '2.1.2', '2.1.3', '2.1.4'];
        return in_array(substr($accountCode, 0, 4), $currentLiabilityCodes);
    }
}
```

**B. Laporan Laba Rugi (Income Statement)**
```php
<?php
// Income Statement Generator
class IncomeStatementGenerator
{
    public static function generateIncomeStatement($tenantId, $fromDate, $toDate)
    {
        $connection = DatabaseConnectionManager::getTenantConnection($tenantId);
        
        // Get revenue and expense data
        $stmt = $connection->prepare(
            "SELECT 
                coa.code,
                coa.name,
                coa.account_type,
                coa.normal_balance,
                COALESCE(SUM(
                    CASE 
                        WHEN coa.normal_balance = 'debit' THEN jel.debit_amount - jel.credit_amount
                        ELSE jel.credit_amount - jel.debit_amount
                    END
                ), 0) as amount
            FROM chart_of_accounts coa
            LEFT JOIN journal_entry_lines jel ON coa.id = jel.account_id
            LEFT JOIN journal_entries je ON jel.journal_entry_id = je.id 
                AND je.transaction_date BETWEEN ? AND ? AND je.status = 'posted'
            WHERE coa.tenant_id = ? AND coa.is_active = true 
                AND coa.account_type IN ('revenue', 'expense')
            GROUP BY coa.id, coa.code, coa.name, coa.account_type, coa.normal_balance
            HAVING amount != 0
            ORDER BY coa.code"
        );
        
        $stmt->execute([$fromDate, $toDate, $tenantId]);
        $accountAmounts = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Organize income statement
        $incomeStatement = [
            'revenue' => [
                'operating_revenue' => [],
                'other_revenue' => [],
                'total_revenue' => 0
            ],
            'expenses' => [
                'operating_expenses' => [],
                'other_expenses' => [],
                'total_expenses' => 0
            ],
            'gross_profit' => 0,
            'operating_income' => 0,
            'net_income' => 0
        ];
        
        foreach ($accountAmounts as $account) {
            $amount = $account['normal_balance'] === 'credit' ? $account['amount'] : -$account['amount'];
            
            if ($account['account_type'] === 'revenue') {
                if (self::isOperatingRevenue($account['code'])) {
                    $incomeStatement['revenue']['operating_revenue'][] = [
                        'code' => $account['code'],
                        'name' => $account['name'],
                        'amount' => $amount
                    ];
                } else {
                    $incomeStatement['revenue']['other_revenue'][] = [
                        'code' => $account['code'],
                        'name' => $account['name'],
                        'amount' => $amount
                    ];
                }
                $incomeStatement['revenue']['total_revenue'] += $amount;
            } elseif ($account['account_type'] === 'expense') {
                if (self::isOperatingExpense($account['code'])) {
                    $incomeStatement['expenses']['operating_expenses'][] = [
                        'code' => $account['code'],
                        'name' => $account['name'],
                        'amount' => $amount
                    ];
                } else {
                    $incomeStatement['expenses']['other_expenses'][] = [
                        'code' => $account['code'],
                        'name' => $account['name'],
                        'amount' => $amount
                    ];
                }
                $incomeStatement['expenses']['total_expenses'] += $amount;
            }
        }
        
        $incomeStatement['gross_profit'] = $incomeStatement['revenue']['total_revenue'] - 
                                        array_sum(array_column($incomeStatement['expenses']['operating_expenses'], 'amount'));
        
        $incomeStatement['operating_income'] = $incomeStatement['gross_profit'] - 
                                             array_sum(array_column($incomeStatement['expenses']['other_expenses'], 'amount'));
        
        $incomeStatement['net_income'] = $incomeStatement['operating_income'];
        
        return [
            'period' => [
                'from_date' => $fromDate,
                'to_date' => $toDate
            ],
            'company_info' => self::getCompanyInfo($tenantId),
            'income_statement' => $incomeStatement
        ];
    }
}
```

**C. Laporan Perubahan Modal (Statement of Changes in Equity)**
```php
<?php
// Statement of Changes in Equity Generator
class EquityStatementGenerator
{
    public static function generateEquityStatement($tenantId, $year)
    {
        $connection = DatabaseConnectionManager::getTenantConnection($tenantId);
        
        // Get beginning balance
        $beginningBalance = self::getBeginningEquityBalance($tenantId, $year);
        
        // Get SHU for the year
        $shuCalculation = SHUCalculationManager::calculateAnnualSHU($tenantId, $year);
        
        // Get SHU distribution
        $shuDistribution = self::getSHUDistribution($tenantId, $year);
        
        // Get additional investments and withdrawals
        $investments = self::getAdditionalInvestments($tenantId, $year);
        $withdrawals = self::getWithdrawals($tenantId, $year);
        
        $equityStatement = [
            'beginning_balance' => $beginningBalance,
            'additions' => [
                'net_income' => $shuCalculation['net_shu'],
                'additional_investments' => $investments,
                'total_additions' => $shuCalculation['net_shu'] + $investments
            ],
            'deductions' => [
                'shu_distribution' => $shuDistribution,
                'withdrawals' => $withdrawals,
                'total_deductions' => $shuDistribution + $withdrawals
            ],
            'ending_balance' => 0
        ];
        
        $equityStatement['ending_balance'] = $equityStatement['beginning_balance'] + 
                                           $equityStatement['additions']['total_additions'] - 
                                           $equityStatement['deductions']['total_deductions'];
        
        return [
            'year' => $year,
            'company_info' => self::getCompanyInfo($tenantId),
            'equity_statement' => $equityStatement
        ];
    }
}
```

**D. Laporan Arus Kas (Cash Flow Statement)**
```php
<?php
// Cash Flow Statement Generator
class CashFlowStatementGenerator
{
    public static function generateCashFlowStatement($tenantId, $fromDate, $toDate)
    {
        $connection = DatabaseConnectionManager::getTenantConnection($tenantId);
        
        // Get cash transactions
        $stmt = $connection->prepare(
            "SELECT 
                je.transaction_number,
                je.transaction_date,
                je.description,
                jel.account_code,
                coa.name as account_name,
                CASE 
                    WHEN coa.normal_balance = 'debit' THEN jel.debit_amount - jel.credit_amount
                    ELSE jel.credit_amount - jel.debit_amount
                END as amount,
                coa.account_type
            FROM journal_entries je
            JOIN journal_entry_lines jel ON je.id = jel.journal_entry_id
            JOIN chart_of_accounts coa ON jel.account_id = coa.id
            WHERE je.tenant_id = ? 
                AND je.transaction_date BETWEEN ? AND ? 
                AND je.status = 'posted'
                AND coa.code LIKE '1.1.%' -- Cash and bank accounts
            ORDER BY je.transaction_date"
        );
        
        $stmt->execute([$tenantId, $fromDate, $toDate]);
        $cashTransactions = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Categorize cash flows
        $cashFlowStatement = [
            'operating_activities' => [],
            'investing_activities' => [],
            'financing_activities' => [],
            'net_increase_decrease' => 0,
            'beginning_cash' => self::getBeginningCashBalance($tenantId, $fromDate),
            'ending_cash' => 0
        ];
        
        foreach ($cashTransactions as $transaction) {
            $category = self::categorizeCashFlow($transaction);
            $cashFlowStatement[$category][] = [
                'date' => $transaction['transaction_date'],
                'description' => $transaction['description'],
                'amount' => $transaction['amount']
            ];
        }
        
        // Calculate totals
        $cashFlowStatement['operating_total'] = array_sum(array_column($cashFlowStatement['operating_activities'], 'amount'));
        $cashFlowStatement['investing_total'] = array_sum(array_column($cashFlowStatement['investing_activities'], 'amount'));
        $cashFlowStatement['financing_total'] = array_sum(array_column($cashFlowStatement['financing_activities'], 'amount'));
        
        $cashFlowStatement['net_increase_decrease'] = $cashFlowStatement['operating_total'] + 
                                                     $cashFlowStatement['investing_total'] + 
                                                     $cashFlowStatement['financing_total'];
        
        $cashFlowStatement['ending_cash'] = $cashFlowStatement['beginning_cash'] + 
                                            $cashFlowStatement['net_increase_decrease'];
        
        return [
            'period' => [
                'from_date' => $fromDate,
                'to_date' => $toDate
            ],
            'company_info' => self::getCompanyInfo($tenantId),
            'cash_flow_statement' => $cashFlowStatement
        ];
    }
    
    private static function categorizeCashFlow($transaction)
    {
        // Operating activities: day-to-day operations
        if (in_array($transaction['account_code'], ['1.1.1', '1.1.2'])) { // Cash, Bank
            if (strpos($transaction['description'], 'Simpanan') !== false || 
                strpos($transaction['description'], 'Pinjaman') !== false ||
                strpos($transaction['description'], 'Bunga') !== false) {
                return 'operating_activities';
            }
        }
        
        // Investing activities: purchase/sale of assets
        if (strpos($transaction['description'], 'Aset') !== false ||
            strpos($transaction['description'], 'Peralatan') !== false) {
            return 'investing_activities';
        }
        
        // Financing activities: loans, capital contributions
        if (strpos($transaction['description'], 'Modal') !== false ||
            strpos($transaction['description'], 'Hutang Bank') !== false) {
            return 'financing_activities';
        }
        
        return 'operating_activities'; // Default
    }
}
```

#### 3.1.2 Management Reports
**A. Member Activity Reports**
```php
<?php
// Member Activity Reporter
class MemberActivityReporter
{
    public static function generateMemberActivityReport($tenantId, $fromDate, $toDate, $filters = [])
    {
        $connection = DatabaseConnectionManager::getTenantConnection($tenantId);
        
        // Base query for member activity
        $whereClause = "WHERE m.status = 'active'";
        $params = [$tenantId, $fromDate, $toDate];
        
        if (!empty($filters['member_id'])) {
            $whereClause .= " AND m.id = ?";
            $params[] = $filters['member_id'];
        }
        
        if (!empty($filters['province_id'])) {
            $whereClause .= " AND v.province_id = ?";
            $params[] = $filters['province_id'];
        }
        
        $stmt = $connection->prepare(
            "SELECT 
                m.id,
                m.member_number,
                m.name,
                m.join_date,
                v.name as village_name,
                d.name as district_name,
                r.name as regency_name,
                p.name as province_name,
                COALESCE(savings.total_savings, 0) as total_savings,
                COALESCE(loans.total_loan_amount, 0) as total_loan_amount,
                COALESCE(loans.outstanding_loan, 0) as outstanding_loan,
                COALESCE(loans.paid_installments, 0) as paid_installments,
                COALESCE(shu.total_shu_received, 0) as total_shu_received,
                m.status
            FROM members m
            LEFT JOIN villages v ON m.village_id = v.id
            LEFT JOIN districts d ON v.district_id = d.id
            LEFT JOIN regencies r ON d.regency_id = r.id
            LEFT JOIN provinces p ON r.province_id = p.id
            LEFT JOIN (
                SELECT 
                    member_id,
                    SUM(CASE WHEN transaction_type = 'deposit' THEN amount ELSE -amount END) as total_savings
                FROM savings 
                WHERE transaction_date BETWEEN ? AND ?
                GROUP BY member_id
            ) savings ON m.id = savings.member_id
            LEFT JOIN (
                SELECT 
                    member_id,
                    SUM(amount) as total_loan_amount,
                    SUM(CASE WHEN status IN ('disbursed', 'active') THEN amount ELSE 0 END) as outstanding_loan,
                    COUNT(CASE WHEN status = 'completed' THEN 1 END) as paid_installments
                FROM loans 
                WHERE disbursement_date BETWEEN ? AND ?
                GROUP BY member_id
            ) loans ON m.id = loans.member_id
            LEFT JOIN (
                SELECT 
                    member_id,
                    SUM(total_shu) as total_shu_received
                FROM member_shu 
                WHERE year BETWEEN YEAR(?) AND YEAR(?)
                GROUP BY member_id
            ) shu ON m.id = shu.member_id
            $whereClause
            ORDER BY m.name"
        );
        
        $stmt->execute($params);
        $members = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Calculate summary statistics
        $summary = [
            'total_members' => count($members),
            'active_members' => count(array_filter($members, fn($m) => $m['status'] === 'active')),
            'total_savings' => array_sum(array_column($members, 'total_savings')),
            'total_loans' => array_sum(array_column($members, 'total_loan_amount')),
            'outstanding_loans' => array_sum(array_column($members, 'outstanding_loan')),
            'total_shu_distributed' => array_sum(array_column($members, 'total_shu_received'))
        ];
        
        return [
            'period' => [
                'from_date' => $fromDate,
                'to_date' => $toDate
            ],
            'filters' => $filters,
            'summary' => $summary,
            'members' => $members
        ];
    }
}
```

**B. Loan Portfolio Reports**
```php
<?php
// Loan Portfolio Reporter
class LoanPortfolioReporter
{
    public static function generateLoanPortfolioReport($tenantId, $asOfDate, $filters = [])
    {
        $connection = DatabaseConnectionManager::getTenantConnection($tenantId);
        
        // Get loan portfolio data
        $whereClause = "WHERE l.status IN ('disbursed', 'active', 'completed')";
        $params = [$tenantId, $asOfDate];
        
        if (!empty($filters['loan_type_id'])) {
            $whereClause .= " AND l.loan_type_id = ?";
            $params[] = $filters['loan_type_id'];
        }
        
        if (!empty($filters['risk_category'])) {
            $whereClause .= " AND l.risk_category = ?";
            $params[] = $filters['risk_category'];
        }
        
        $stmt = $connection->prepare(
            "SELECT 
                l.id,
                l.loan_number,
                l.member_id,
                m.name as member_name,
                m.member_number,
                lt.name as loan_type_name,
                l.amount,
                l.interest_rate,
                l.tenure,
                l.disbursement_date,
                l.due_date,
                l.status,
                l.total_interest,
                l.processing_fee,
                COALESCE(paid.total_paid, 0) as total_paid,
                COALESCE(paid.paid_principal, 0) as paid_principal,
                COALESCE(paid.paid_interest, 0) as paid_interest,
                (l.amount + l.total_interest + l.processing_fee - COALESCE(paid.total_paid, 0)) as outstanding_balance,
                DATEDIFF(?, l.due_date) as days_past_due,
                CASE 
                    WHEN DATEDIFF(?, l.due_date) > 90 THEN 'Bad Loan'
                    WHEN DATEDIFF(?, l.due_date) > 30 THEN 'Substandard'
                    WHEN DATEDIFF(?, l.due_date) > 0 THEN 'Special Mention'
                    ELSE 'Performing'
                END as risk_category
            FROM loans l
            JOIN members m ON l.member_id = m.id
            JOIN loan_types lt ON l.loan_type_id = lt.id
            LEFT JOIN (
                SELECT 
                    loan_id,
                    SUM(paid_amount) as total_paid,
                    SUM(principal_amount) as paid_principal,
                    SUM(interest_amount) as paid_interest
                FROM installments 
                WHERE status = 'paid'
                GROUP BY loan_id
            ) paid ON l.id = paid.loan_id
            $whereClause
            ORDER BY l.disbursement_date DESC"
        );
        
        $stmt->execute($params);
        $loans = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Calculate portfolio metrics
        $portfolioMetrics = [
            'total_loans' => count($loans),
            'total_loan_amount' => array_sum(array_column($loans, 'amount')),
            'total_outstanding' => array_sum(array_column($loans, 'outstanding_balance')),
            'performing_loans' => count(array_filter($loans, fn($l) => $l['risk_category'] === 'Performing')),
            'special_mention' => count(array_filter($loans, fn($l) => $l['risk_category'] === 'Special Mention')),
            'substandard' => count(array_filter($loans, fn($l) => $l['risk_category'] === 'Substandard')),
            'bad_loans' => count(array_filter($loans, fn($l) => $l['risk_category'] === 'Bad Loan')),
            'npl_ratio' => 0,
            'average_loan_size' => 0,
            'weighted_average_interest_rate' => 0
        ];
        
        if ($portfolioMetrics['total_loan_amount'] > 0) {
            $portfolioMetrics['npl_ratio'] = ($portfolioMetrics['substandard'] + $portfolioMetrics['bad_loans']) / $portfolioMetrics['total_loans'] * 100;
            $portfolioMetrics['average_loan_size'] = $portfolioMetrics['total_loan_amount'] / $portfolioMetrics['total_loans'];
            
            // Calculate weighted average interest rate
            $totalWeightedRate = 0;
            foreach ($loans as $loan) {
                $totalWeightedRate += $loan['amount'] * $loan['interest_rate'];
            }
            $portfolioMetrics['weighted_average_interest_rate'] = $totalWeightedRate / $portfolioMetrics['total_loan_amount'];
        }
        
        // Aging analysis
        $agingAnalysis = [
            'current' => ['count' => 0, 'amount' => 0],
            '1_30_days' => ['count' => 0, 'amount' => 0],
            '31_60_days' => ['count' => 0, 'amount' => 0],
            '61_90_days' => ['count' => 0, 'amount' => 0],
            'over_90_days' => ['count' => 0, 'amount' => 0]
        ];
        
        foreach ($loans as $loan) {
            $daysPastDue = $loan['days_past_due'];
            $outstanding = $loan['outstanding_balance'];
            
            if ($daysPastDue <= 0) {
                $agingAnalysis['current']['count']++;
                $agingAnalysis['current']['amount'] += $outstanding;
            } elseif ($daysPastDue <= 30) {
                $agingAnalysis['1_30_days']['count']++;
                $agingAnalysis['1_30_days']['amount'] += $outstanding;
            } elseif ($daysPastDue <= 60) {
                $agingAnalysis['31_60_days']['count']++;
                $agingAnalysis['31_60_days']['amount'] += $outstanding;
            } elseif ($daysPastDue <= 90) {
                $agingAnalysis['61_90_days']['count']++;
                $agingAnalysis['61_90_days']['amount'] += $outstanding;
            } else {
                $agingAnalysis['over_90_days']['count']++;
                $agingAnalysis['over_90_days']['amount'] += $outstanding;
            }
        }
        
        return [
            'as_of_date' => $asOfDate,
            'filters' => $filters,
            'portfolio_metrics' => $portfolioMetrics,
            'aging_analysis' => $agingAnalysis,
            'loans' => $loans
        ];
    }
}
```

**C. Savings Analysis Reports**
```php
<?php
// Savings Analysis Reporter
class SavingsAnalysisReporter
{
    public static function generateSavingsAnalysisReport($tenantId, $fromDate, $toDate, $filters = [])
    {
        $connection = DatabaseConnectionManager::getTenantConnection($tenantId);
        
        // Get savings data
        $whereClause = "WHERE s.transaction_date BETWEEN ? AND ?";
        $params = [$tenantId, $fromDate, $toDate];
        
        if (!empty($filters['savings_type_id'])) {
            $whereClause .= " AND s.savings_type_id = ?";
            $params[] = $filters['savings_type_id'];
        }
        
        $stmt = $connection->prepare(
            "SELECT 
                s.id,
                s.transaction_number,
                s.transaction_date,
                s.transaction_type,
                s.amount,
                s.balance_before,
                s.balance_after,
                s.description,
                s.member_id,
                m.name as member_name,
                m.member_number,
                st.name as savings_type_name,
                st.interest_rate,
                s.created_at
            FROM savings s
            JOIN members m ON s.member_id = m.id
            JOIN savings_types st ON s.savings_type_id = st.id
            $whereClause
            ORDER BY s.transaction_date DESC"
        );
        
        $stmt->execute($params);
        $transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Calculate savings metrics
        $savingsMetrics = [
            'total_transactions' => count($transactions),
            'total_deposits' => array_sum(array_column(array_filter($transactions, fn($t) => $t['transaction_type'] === 'deposit'), 'amount')),
            'total_withdrawals' => array_sum(array_column(array_filter($transactions, fn($t) => $t['transaction_type'] === 'withdrawal'), 'amount')),
            'net_savings' => 0,
            'total_interest_earned' => array_sum(array_column(array_filter($transactions, fn($t) => $t['transaction_type'] === 'interest'), 'amount')),
            'active_savers' => 0,
            'average_balance' => 0
        ];
        
        $savingsMetrics['net_savings'] = $savingsMetrics['total_deposits'] - $savingsMetrics['total_withdrawals'];
        
        // Get unique members with transactions
        $activeSavers = array_unique(array_column($transactions, 'member_id'));
        $savingsMetrics['active_savers'] = count($activeSavers);
        
        // Get current balances for all members
        $stmt = $connection->prepare(
            "SELECT 
                member_id,
                MAX(balance_after) as current_balance
            FROM savings 
            WHERE tenant_id = ?
            GROUP BY member_id"
        );
        $stmt->execute([$tenantId]);
        $currentBalances = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if (!empty($currentBalances)) {
            $savingsMetrics['average_balance'] = array_sum(array_column($currentBalances, 'current_balance')) / count($currentBalances);
        }
        
        // Savings type analysis
        $savingsTypeAnalysis = [];
        $stmt = $connection->prepare(
            "SELECT 
                st.id,
                st.name,
                st.interest_rate,
                COUNT(DISTINCT s.member_id) as member_count,
                SUM(CASE WHEN s.transaction_type = 'deposit' THEN s.amount ELSE 0 END) as total_deposits,
                SUM(CASE WHEN s.transaction_type = 'withdrawal' THEN s.amount ELSE 0 END) as total_withdrawals,
                SUM(CASE WHEN s.transaction_type = 'deposit' THEN s.amount ELSE -s.amount END) as net_amount
            FROM savings_types st
            LEFT JOIN savings s ON st.id = s.savings_type_id AND s.transaction_date BETWEEN ? AND ?
            WHERE st.tenant_id = ?
            GROUP BY st.id, st.name, st.interest_rate"
        );
        
        $stmt->execute([$fromDate, $toDate, $tenantId]);
        $savingsTypeAnalysis = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Monthly trend analysis
        $monthlyTrend = [];
        $stmt = $connection->prepare(
            "SELECT 
                DATE_FORMAT(transaction_date, '%Y-%m') as month,
                SUM(CASE WHEN transaction_type = 'deposit' THEN amount ELSE 0 END) as deposits,
                SUM(CASE WHEN transaction_type = 'withdrawal' THEN amount ELSE 0 END) as withdrawals,
                SUM(CASE WHEN transaction_type = 'deposit' THEN amount ELSE -amount END) as net_savings,
                COUNT(DISTINCT member_id) as active_members
            FROM savings 
            WHERE tenant_id = ? AND transaction_date BETWEEN ? AND ?
            GROUP BY DATE_FORMAT(transaction_date, '%Y-%m')
            ORDER BY month"
        );
        
        $stmt->execute([$tenantId, $fromDate, $toDate]);
        $monthlyTrend = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        return [
            'period' => [
                'from_date' => $fromDate,
                'to_date' => $toDate
            ],
            'filters' => $filters,
            'savings_metrics' => $savingsMetrics,
            'savings_type_analysis' => $savingsTypeAnalysis,
            'monthly_trend' => $monthlyTrend,
            'transactions' => $transactions
        ];
    }
}
```

#### 3.1.3 Regulatory Reports
**A. Laporan Tahunan untuk RAT**
```php
<?php
// RAT Report Generator
class RATReportGenerator
{
    public static function generateRATReport($tenantId, $year)
    {
        $connection = DatabaseConnectionManager::getTenantConnection($tenantId);
        
        // Get company information
        $companyInfo = self::getCompanyInfo($tenantId);
        
        // Generate financial statements
        $balanceSheet = BalanceSheetGenerator::generateBalanceSheet($tenantId, "$year-12-31");
        $incomeStatement = IncomeStatementGenerator::generateIncomeStatement($tenantId, "$year-01-01", "$year-12-31");
        $equityStatement = EquityStatementGenerator::generateEquityStatement($tenantId, $year);
        $cashFlowStatement = CashFlowStatementGenerator::generateCashFlowStatement($tenantId, "$year-01-01", "$year-12-31");
        
        // Get SHU calculation and distribution
        $shuCalculation = SHUCalculationManager::calculateAnnualSHU($tenantId, $year);
        $shuDistribution = self::getSHUDistributionDetails($tenantId, $year);
        
        // Get member statistics
        $memberStats = self::getMemberStatistics($tenantId, $year);
        
        // Get operational statistics
        $operationalStats = self::getOperationalStatistics($tenantId, $year);
        
        // Get compliance status
        $complianceStatus = self::getComplianceStatus($tenantId, $year);
        
        return [
            'report_info' => [
                'report_type' => 'Laporan Tahunan RAT',
                'year' => $year,
                'generated_date' => date('Y-m-d H:i:s'),
                'company_info' => $companyInfo
            ],
            'financial_statements' => [
                'balance_sheet' => $balanceSheet,
                'income_statement' => $incomeStatement,
                'equity_statement' => $equityStatement,
                'cash_flow_statement' => $cashFlowStatement
            ],
            'shu_analysis' => [
                'calculation' => $shuCalculation,
                'distribution' => $shuDistribution
            ],
            'member_statistics' => $memberStats,
            'operational_statistics' => $operationalStats,
            'compliance_status' => $complianceStatus
        ];
    }
    
    private static function getMemberStatistics($tenantId, $year)
    {
        $connection = DatabaseConnectionManager::getTenantConnection($tenantId);
        
        $stmt = $connection->prepare(
            "SELECT 
                COUNT(*) as total_members,
                COUNT(CASE WHEN status = 'active' THEN 1 END) as active_members,
                COUNT(CASE WHEN YEAR(join_date) = ? THEN 1 END) as new_members,
                COUNT(CASE WHEN status = 'resigned' AND YEAR(updated_at) = ? THEN 1 END) as resigned_members
            FROM members 
            WHERE tenant_id = ?"
        );
        
        $stmt->execute([$year, $year, $tenantId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    private static function getOperationalStatistics($tenantId, $year)
    {
        $connection = DatabaseConnectionManager::getTenantConnection($tenantId);
        
        $stmt = $connection->prepare(
            "SELECT 
                COUNT(DISTINCT s.member_id) as members_with_savings,
                SUM(CASE WHEN s.transaction_type = 'deposit' THEN s.amount ELSE 0 END) as total_deposits,
                COUNT(DISTINCT l.member_id) as members_with_loans,
                SUM(l.amount) as total_loans_disbursed,
                COUNT(l.id) as total_loans,
                COUNT(CASE WHEN l.status = 'completed' THEN 1 END) as completed_loans
            FROM savings s
            FULL OUTER JOIN loans l ON s.member_id = l.member_id 
                AND YEAR(l.disbursement_date) = ?
            WHERE (s.tenant_id = ? OR l.tenant_id = ?)
                AND (YEAR(s.transaction_date) = ? OR l.tenant_id IS NOT NULL)"
        );
        
        $stmt->execute([$year, $tenantId, $tenantId, $year]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    private static function getComplianceStatus($tenantId, $year)
    {
        $connection = DatabaseConnectionManager::getTenantConnection($tenantId);
        
        // Check minimum members requirement (UU No. 25/1992)
        $stmt = $connection->prepare(
            "SELECT COUNT(*) as member_count FROM members WHERE status = 'active'"
        );
        $stmt->execute();
        $memberCount = $stmt->fetch(PDO::FETCH_ASSOC)['member_count'];
        
        $complianceChecks = [
            'minimum_members' => [
                'required' => 20,
                'actual' => $memberCount,
                'compliant' => $memberCount >= 20
            ],
            'financial_records' => [
                'required' => true,
                'actual' => true, // Assume compliant if system is used
                'compliant' => true
            ],
            'shu_calculated' => [
                'required' => true,
                'actual' => true, // Check if SHU is calculated
                'compliant' => true
            ],
            'rat_scheduled' => [
                'required' => true,
                'actual' => true, // Assume scheduled
                'compliant' => true
            ]
        ];
        
        $overallCompliance = array_reduce($complianceChecks, function($carry, $check) {
            return $carry && $check['compliant'];
        }, true);
        
        return [
            'overall_compliance' => $overallCompliance,
            'checks' => $complianceChecks,
            'recommendations' => $overallCompliance ? [] : [
                'Increase member count to meet minimum requirement',
                'Ensure all financial records are properly maintained',
                'Complete SHU calculation and distribution',
                'Schedule and conduct RAT meeting'
            ]
        ];
    }
}
```

**B. Laporan OJK**
```php
<?php
// OJK Report Generator
class OJKReportGenerator
{
    public static function generateOJKReport($tenantId, $period)
    {
        $connection = DatabaseConnectionManager::getTenantConnection($tenantId);
        
        // Get required OJK data points
        $reportData = [
            'company_profile' => self::getCompanyProfile($tenantId),
            'financial_summary' => self::getFinancialSummary($tenantId, $period),
            'loan_portfolio' => self::getLoanPortfolioSummary($tenantId, $period),
            'savings_summary' => self::getSavingsSummary($tenantId, $period),
            'risk_management' => self::getRiskManagementInfo($tenantId, $period),
            'compliance_indicators' => self::getComplianceIndicators($tenantId, $period)
        ];
        
        return [
            'report_info' => [
                'report_type' => 'Laporan OJK',
                'period' => $period,
                'generated_date' => date('Y-m-d H:i:s'),
                'submission_deadline' => self::getSubmissionDeadline($period)
            ],
            'data' => $reportData
        ];
    }
    
    private static function getFinancialSummary($tenantId, $period)
    {
        $fromDate = $period . '-01-01';
        $toDate = $period . '-12-31';
        
        $incomeStatement = IncomeStatementGenerator::generateIncomeStatement($tenantId, $fromDate, $toDate);
        $balanceSheet = BalanceSheetGenerator::generateBalanceSheet($tenantId, $toDate);
        
        return [
            'total_assets' => $balanceSheet['balance_sheet']['assets']['total_assets'],
            'total_liabilities' => $balanceSheet['balance_sheet']['liabilities']['total_liabilities'],
            'total_equity' => $balanceSheet['balance_sheet']['total_equity'],
            'net_income' => $incomeStatement['income_statement']['net_income'],
            'return_on_assets' => $balanceSheet['balance_sheet']['assets']['total_assets'] > 0 ? 
                ($incomeStatement['income_statement']['net_income'] / $balanceSheet['balance_sheet']['assets']['total_assets']) * 100 : 0,
            'return_on_equity' => $balanceSheet['balance_sheet']['total_equity'] > 0 ? 
                ($incomeStatement['income_statement']['net_income'] / $balanceSheet['balance_sheet']['total_equity']) * 100 : 0
        ];
    }
    
    private static function getLoanPortfolioSummary($tenantId, $period)
    {
        $toDate = $period . '-12-31';
        $loanPortfolio = LoanPortfolioReporter::generateLoanPortfolioReport($tenantId, $toDate);
        
        return [
            'total_loans' => $loanPortfolio['portfolio_metrics']['total_loans'],
            'total_loan_amount' => $loanPortfolio['portfolio_metrics']['total_loan_amount'],
            'outstanding_loans' => $loanPortfolio['portfolio_metrics']['total_outstanding'],
            'npl_ratio' => $loanPortfolio['portfolio_metrics']['npl_ratio'],
            'performing_loans' => $loanPortfolio['portfolio_metrics']['performing_loans'],
            'non_performing_loans' => $loanPortfolio['portfolio_metrics']['substandard'] + $loanPortfolio['portfolio_metrics']['bad_loans']
        ];
    }
    
    private static function getSavingsSummary($tenantId, $period)
    {
        $fromDate = $period . '-01-01';
        $toDate = $period . '-12-31';
        $savingsAnalysis = SavingsAnalysisReporter::generateSavingsAnalysisReport($tenantId, $fromDate, $toDate);
        
        return [
            'total_savings' => $savingsAnalysis['savings_metrics']['net_savings'],
            'active_savers' => $savingsAnalysis['savings_metrics']['active_savers'],
            'average_balance' => $savingsAnalysis['savings_metrics']['average_balance'],
            'savings_types' => $savingsAnalysis['savings_type_analysis']
        ];
    }
}
```

---

## 4. Report Generation and Delivery

### 4.1 Report Generation Engine
```php
<?php
// Report Generation Engine
class ReportGenerationEngine
{
    private static $supportedFormats = ['pdf', 'excel', 'csv', 'json'];
    
    public static function generateReport($tenantId, $reportType, $parameters, $format = 'pdf')
    {
        if (!in_array($format, self::$supportedFormats)) {
            throw new Exception("Unsupported format: $format");
        }
        
        // Get report data
        $reportData = self::getReportData($tenantId, $reportType, $parameters);
        
        // Generate report based on format
        switch ($format) {
            case 'pdf':
                return self::generatePDFReport($reportData, $reportType);
            case 'excel':
                return self::generateExcelReport($reportData, $reportType);
            case 'csv':
                return self::generateCSVReport($reportData, $reportType);
            case 'json':
                return json_encode($reportData, JSON_PRETTY_PRINT);
            default:
                throw new Exception("Unsupported format: $format");
        }
    }
    
    private static function getReportData($tenantId, $reportType, $parameters)
    {
        switch ($reportType) {
            case 'balance_sheet':
                return BalanceSheetGenerator::generateBalanceSheet($tenantId, $parameters['as_of_date']);
            case 'income_statement':
                return IncomeStatementGenerator::generateIncomeStatement($tenantId, $parameters['from_date'], $parameters['to_date']);
            case 'cash_flow':
                return CashFlowStatementGenerator::generateCashFlowStatement($tenantId, $parameters['from_date'], $parameters['to_date']);
            case 'equity_statement':
                return EquityStatementGenerator::generateEquityStatement($tenantId, $parameters['year']);
            case 'member_activity':
                return MemberActivityReporter::generateMemberActivityReport($tenantId, $parameters['from_date'], $parameters['to_date'], $parameters['filters'] ?? []);
            case 'loan_portfolio':
                return LoanPortfolioReporter::generateLoanPortfolioReport($tenantId, $parameters['as_of_date'], $parameters['filters'] ?? []);
            case 'savings_analysis':
                return SavingsAnalysisReporter::generateSavingsAnalysisReport($tenantId, $parameters['from_date'], $parameters['to_date'], $parameters['filters'] ?? []);
            case 'rat_report':
                return RATReportGenerator::generateRATReport($tenantId, $parameters['year']);
            case 'ojk_report':
                return OJKReportGenerator::generateOJKReport($tenantId, $parameters['period']);
            default:
                throw new Exception("Unsupported report type: $reportType");
        }
    }
    
    private static function generatePDFReport($reportData, $reportType)
    {
        // Use PDF library like DomPDF or TCPDF
        $pdf = new DomPDF();
        
        $html = self::generateReportHTML($reportData, $reportType);
        
        $pdf->loadHtml($html);
        $pdf->setPaper('A4', 'portrait');
        $pdf->render();
        
        return $pdf->output();
    }
    
    private static function generateExcelReport($reportData, $reportType)
    {
        // Use PHPExcel or similar library
        $spreadsheet = new Spreadsheet();
        
        self::populateExcelSheet($spreadsheet, $reportData, $reportType);
        
        $writer = new Xlsx($spreadsheet);
        
        ob_start();
        $writer->save('php://output');
        return ob_get_clean();
    }
    
    private static function generateCSVReport($reportData, $reportType)
    {
        $csv = '';
        $delimiter = ',';
        
        // Generate CSV based on report type
        switch ($reportType) {
            case 'member_activity':
                $csv .= "Member Number,Name,Total Savings,Total Loans,SHU Received\n";
                foreach ($reportData['members'] as $member) {
                    $csv .= "{$member['member_number']},{$member['name']},{$member['total_savings']},{$member['total_loan_amount']},{$member['total_shu_received']}\n";
                }
                break;
            // Add other report types as needed
        }
        
        return $csv;
    }
}
```

### 4.2 Scheduled Reports
```php
<?php
// Scheduled Report Manager
class ScheduledReportManager
{
    public static function scheduleReport($tenantId, $reportConfig)
    {
        $connection = DatabaseConnectionManager::getTenantConnection($tenantId);
        
        $stmt = $connection->prepare(
            "INSERT INTO scheduled_reports 
             (tenant_id, report_type, parameters, schedule_type, 
              schedule_config, recipients, format, is_active, created_by) 
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        
        $stmt->execute([
            $tenantId,
            $reportConfig['report_type'],
            json_encode($reportConfig['parameters']),
            $reportConfig['schedule_type'], // daily, weekly, monthly, yearly
            json_encode($reportConfig['schedule_config']),
            json_encode($reportConfig['recipients']),
            $reportConfig['format'],
            true,
            $reportConfig['created_by']
        ]);
        
        return $connection->lastInsertId();
    }
    
    public static function processScheduledReports()
    {
        // Get all scheduled reports due for processing
        $tenants = self::getAllActiveTenants();
        
        foreach ($tenants as $tenant) {
            $connection = DatabaseConnectionManager::getTenantConnection($tenant['id']);
            
            $stmt = $connection->prepare(
                "SELECT * FROM scheduled_reports 
                 WHERE is_active = true 
                 AND (last_run_at IS NULL OR ? >= next_run_at)"
            );
            
            $stmt->execute([date('Y-m-d H:i:s')]);
            $scheduledReports = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            foreach ($scheduledReports as $report) {
                try {
                    self::executeScheduledReport($tenant['id'], $report);
                } catch (Exception $e) {
                    Log::error("Failed to execute scheduled report {$report['id']}: " . $e->getMessage());
                }
            }
        }
    }
    
    private static function executeScheduledReport($tenantId, $report)
    {
        // Generate report
        $reportData = ReportGenerationEngine::generateReport(
            $tenantId,
            $report['report_type'],
            json_decode($report['parameters'], true),
            $report['format']
        );
        
        // Send report to recipients
        $recipients = json_decode($report['recipients'], true);
        
        foreach ($recipients as $recipient) {
            self::sendReportEmail($recipient, $reportData, $report);
        }
        
        // Update last run time
        $connection = DatabaseConnectionManager::getTenantConnection($tenantId);
        $nextRunTime = self::calculateNextRunTime($report);
        
        $stmt = $connection->prepare(
            "UPDATE scheduled_reports SET last_run_at = ?, next_run_at = ? WHERE id = ?"
        );
        
        $stmt->execute([date('Y-m-d H:i:s'), $nextRunTime, $report['id']]);
    }
    
    private static function sendReportEmail($recipient, $reportData, $reportConfig)
    {
        $email = new Email();
        $email->to($recipient);
        $email->subject("Scheduled Report: {$reportConfig['report_type']}");
        $email->message("Please find attached your scheduled report.");
        
        if ($reportConfig['format'] === 'pdf') {
            $email->attach($reportData, "report_{$reportConfig['report_type']}.pdf", 'application/pdf');
        } elseif ($reportConfig['format'] === 'excel') {
            $email->attach($reportData, "report_{$reportConfig['report_type']}.xlsx", 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        }
        
        $email->send();
    }
}
```

---

## 5. Implementation Best Practices

### 5.1 Performance Optimization
```php
<?php
// Report Performance Optimizer
class ReportPerformanceOptimizer
{
    public static function optimizeReportGeneration($tenantId, $reportType, $parameters)
    {
        // Use materialized views for complex reports
        if (self::shouldUseMaterializedView($reportType)) {
            return self::generateFromMaterializedView($tenantId, $reportType, $parameters);
        }
        
        // Use caching for frequently accessed reports
        $cacheKey = self::generateCacheKey($tenantId, $reportType, $parameters);
        
        if ($cachedData = Cache::get($cacheKey)) {
            return $cachedData;
        }
        
        // Generate report and cache result
        $reportData = self::generateReportData($tenantId, $reportType, $parameters);
        
        Cache::put($cacheKey, $reportData, self::getCacheDuration($reportType));
        
        return $reportData;
    }
    
    private static function shouldUseMaterializedView($reportType)
    {
        $materializedViewReports = [
            'balance_sheet',
            'income_statement',
            'loan_portfolio',
            'savings_analysis'
        ];
        
        return in_array($reportType, $materializedViewReports);
    }
    
    public static function createMaterializedViews($tenantId)
    {
        $connection = DatabaseConnectionManager::getTenantConnection($tenantId);
        
        // Create materialized view for balance sheet
        $connection->exec("
            CREATE MATERIALIZED VIEW mv_balance_sheet AS
            SELECT 
                coa.code,
                coa.name,
                coa.account_type,
                coa.normal_balance,
                COALESCE(SUM(
                    CASE 
                        WHEN coa.normal_balance = 'debit' THEN jel.debit_amount - jel.credit_amount
                        ELSE jel.credit_amount - jel.debit_amount
                    END
                ), 0) as balance
            FROM chart_of_accounts coa
            LEFT JOIN journal_entry_lines jel ON coa.id = jel.account_id
            LEFT JOIN journal_entries je ON jel.journal_entry_id = je.id AND je.status = 'posted'
            WHERE coa.tenant_id = $tenantId AND coa.is_active = true
            GROUP BY coa.id, coa.code, coa.name, coa.account_type, coa.normal_balance
        ");
        
        // Create indexes for materialized view
        $connection->exec("CREATE INDEX idx_mv_balance_sheet_code ON mv_balance_sheet(code)");
        $connection->exec("CREATE INDEX idx_mv_balance_sheet_type ON mv_balance_sheet(account_type)");
    }
    
    public static function refreshMaterializedViews($tenantId)
    {
        $connection = DatabaseConnectionManager::getTenantConnection($tenantId);
        
        $views = ['mv_balance_sheet', 'mv_income_statement', 'mv_loan_portfolio'];
        
        foreach ($views as $view) {
            try {
                $connection->exec("REFRESH MATERIALIZED VIEW $view");
            } catch (Exception $e) {
                Log::error("Failed to refresh materialized view $view: " . $e->getMessage());
            }
        }
    }
}
```

### 5.2 Data Validation and Integrity
```php
<?php
// Accounting Data Validator
class AccountingDataValidator
{
    public static function validateJournalEntry($journalData)
    {
        $errors = [];
        
        // Check if journal balances
        $totalDebit = array_sum(array_column($journalData['lines'], 'debit_amount'));
        $totalCredit = array_sum(array_column($journalData['lines'], 'credit_amount'));
        
        if (abs($totalDebit - $totalCredit) > 0.01) {
            $errors[] = "Journal entry does not balance: Debit ($totalDebit) != Credit ($totalCredit)";
        }
        
        // Validate account codes
        foreach ($journalData['lines'] as $line) {
            if (!self::isValidAccountCode($journalData['tenant_id'], $line['account_code'])) {
                $errors[] = "Invalid account code: {$line['account_code']}";
            }
        }
        
        // Validate dates
        if (!self::isValidTransactionDate($journalData['transaction_date'])) {
            $errors[] = "Invalid transaction date: {$journalData['transaction_date']}";
        }
        
        return $errors;
    }
    
    public static function validatePeriodClosing($tenantId, $period)
    {
        $errors = [];
        
        // Check if all transactions for the period are posted
        $connection = DatabaseConnectionManager::getTenantConnection($tenantId);
        
        $stmt = $connection->prepare(
            "SELECT COUNT(*) as unposted_count 
             FROM journal_entries 
             WHERE tenant_id = ? 
                AND YEAR(transaction_date) = ? 
                AND MONTH(transaction_date) = ?
                AND status != 'posted'"
        );
        
        $stmt->execute([$tenantId, date('Y', strtotime($period)), date('m', strtotime($period))]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($result['unposted_count'] > 0) {
            $errors[] = "There are {$result['unposted_count']} unposted transactions for the period";
        }
        
        // Check if required adjusting entries are made
        if (!self::hasRequiredAdjustingEntries($tenantId, $period)) {
            $errors[] = "Required adjusting entries are missing for the period";
        }
        
        return $errors;
    }
    
    public static function performDataIntegrityCheck($tenantId)
    {
        $issues = [];
        
        // Check for orphaned records
        $issues = array_merge($issues, self::checkOrphanedRecords($tenantId));
        
        // Check for data inconsistencies
        $issues = array_merge($issues, self::checkDataInconsistencies($tenantId));
        
        // Check for missing audit trail
        $issues = array_merge($issues, self::checkAuditTrail($tenantId));
        
        return $issues;
    }
    
    private static function checkOrphanedRecords($tenantId)
    {
        $issues = [];
        $connection = DatabaseConnectionManager::getTenantConnection($tenantId);
        
        // Check for journal entry lines without valid journal entries
        $stmt = $connection->prepare(
            "SELECT COUNT(*) as count 
             FROM journal_entry_lines jel
             LEFT JOIN journal_entries je ON jel.journal_entry_id = je.id
             WHERE jel.journal_entry_id IS NOT NULL AND je.id IS NULL"
        );
        
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($result['count'] > 0) {
            $issues[] = "Found {$result['count']} orphaned journal entry lines";
        }
        
        return $issues;
    }
}
```

---

## 6. Security and Compliance

### 6.1 Data Security
```php
<?php
// Report Security Manager
class ReportSecurityManager
{
    public static function checkReportAccess($userId, $tenantId, $reportType)
    {
        $connection = DatabaseConnectionManager::getTenantConnection($tenantId);
        
        // Get user permissions
        $stmt = $connection->prepare(
            "SELECT role FROM users WHERE id = ? AND tenant_id = ?"
        );
        
        $stmt->execute([$userId, $tenantId]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$user) {
            return false;
        }
        
        // Check role-based access
        return self::hasReportPermission($user['role'], $reportType);
    }
    
    private static function hasReportPermission($role, $reportType)
    {
        $permissions = [
            'super_admin' => ['*'], // All reports
            'admin' => ['*'], // All reports
            'bendahara' => [
                'balance_sheet', 'income_statement', 'cash_flow', 
                'equity_statement', 'loan_portfolio', 'savings_analysis'
            ],
            'pengurus' => [
                'balance_sheet', 'income_statement', 'member_activity',
                'loan_portfolio', 'savings_analysis'
            ],
            'anggota' => [
                'member_activity', 'savings_analysis' // Limited to own data
            ]
        ];
        
        $userPermissions = $permissions[$role] ?? [];
        
        return in_array('*', $userPermissions) || in_array($reportType, $userPermissions);
    }
    
    public static function filterReportDataByRole($userId, $tenantId, $reportData, $reportType)
    {
        $connection = DatabaseConnectionManager::getTenantConnection($tenantId);
        
        $stmt = $connection->prepare(
            "SELECT role, member_id FROM users WHERE id = ? AND tenant_id = ?"
        );
        
        $stmt->execute([$userId, $tenantId]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$user || $user['role'] !== 'anggota') {
            return $reportData; // No filtering needed for non-members
        }
        
        // Filter data for member role
        return self::filterForMember($reportData, $reportType, $user['member_id']);
    }
    
    private static function filterForMember($reportData, $reportType, $memberId)
    {
        switch ($reportType) {
            case 'member_activity':
                $reportData['members'] = array_filter($reportData['members'], fn($m) => $m['id'] == $memberId);
                break;
            case 'savings_analysis':
                $reportData['transactions'] = array_filter($reportData['transactions'], fn($t) => $t['member_id'] == $memberId);
                break;
            // Add filtering for other report types as needed
        }
        
        return $reportData;
    }
}
```

### 6.2 Audit Trail
```php
<?php
// Report Audit Trail
class ReportAuditTrail
{
    public static function logReportGeneration($tenantId, $userId, $reportType, $parameters, $format)
    {
        $connection = DatabaseConnectionManager::getTenantConnection($tenantId);
        
        $stmt = $connection->prepare(
            "INSERT INTO report_audit_trail 
             (tenant_id, user_id, report_type, parameters, format, 
              generated_at, ip_address, user_agent) 
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );
        
        $stmt->execute([
            $tenantId,
            $userId,
            $reportType,
            json_encode($parameters),
            $format,
            date('Y-m-d H:i:s'),
            $_SERVER['REMOTE_ADDR'] ?? null,
            $_SERVER['HTTP_USER_AGENT'] ?? null
        ]);
    }
    
    public static function getReportAuditHistory($tenantId, $filters = [])
    {
        $connection = DatabaseConnectionManager::getTenantConnection($tenantId);
        
        $whereClause = "WHERE 1=1";
        $params = [];
        
        if (!empty($filters['user_id'])) {
            $whereClause .= " AND user_id = ?";
            $params[] = $filters['user_id'];
        }
        
        if (!empty($filters['report_type'])) {
            $whereClause .= " AND report_type = ?";
            $params[] = $filters['report_type'];
        }
        
        if (!empty($filters['from_date'])) {
            $whereClause .= " AND generated_at >= ?";
            $params[] = $filters['from_date'];
        }
        
        if (!empty($filters['to_date'])) {
            $whereClause .= " AND generated_at <= ?";
            $params[] = $filters['to_date'];
        }
        
        $stmt = $connection->prepare(
            "SELECT 
                rat.*,
                u.name as user_name,
                u.role
            FROM report_audit_trail rat
            JOIN users u ON rat.user_id = u.id
            $whereClause
            ORDER BY rat.generated_at DESC"
        );
        
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
```

---

## 7. Conclusion and Recommendations

### 7.1 Implementation Recommendations

#### 7.1.1 Phase 1: Core Accounting (Months 1-3)
- Implement double-entry bookkeeping system
- Create standard COA compliant with SAK-ETAP
- Develop core journal entry functionality
- Build basic financial statements (Neraca, Laba Rugi)

#### 7.1.2 Phase 2: Advanced Features (Months 4-6)
- Implement sub-ledgers (savings, loans, fixed assets)
- Develop SHU calculation and distribution
- Create management reports
- Build report generation engine

#### 7.1.3 Phase 3: Regulatory & Optimization (Months 7-9)
- Implement RAT and OJK reporting
- Add performance optimization (materialized views, caching)
- Develop scheduled reports
- Implement audit trail and security

### 7.2 Key Success Factors
1. **Compliance**: Full compliance dengan SAK-ETAP dan regulasi koperasi
2. **Accuracy**: 100% accuracy dalam perhitungan dan reporting
3. **Performance**: Fast report generation (< 30 seconds untuk complex reports)
4. **Security**: Role-based access control dan audit trail
5. **Flexibility**: Customizable reports dan parameters

### 7.3 Technical Considerations
- **Database Design**: Proper indexing dan query optimization
- **Caching Strategy**: Multi-level caching untuk performance
- **Scalability**: Materialized views untuk complex reports
- **Integration**: API untuk third-party reporting tools
- **Backup**: Regular backup untuk financial data

### 7.4 Future Enhancements
- **AI-Powered Analytics**: Predictive analytics untuk financial insights
- **Real-Time Reporting**: Dashboard dengan real-time data
- **Mobile Reporting**: Mobile-optimized report viewing
- **Blockchain Integration**: Immutable audit trail
- **Advanced Visualization**: Interactive charts dan graphs

Dengan implementasi comprehensive accounting dan reporting system ini, aplikasi koperasi akan memiliki foundation yang solid untuk financial management, compliance, dan business intelligence yang mendukung growth dan scalability jangka panjang.
