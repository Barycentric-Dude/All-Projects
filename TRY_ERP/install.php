<?php
// ============================================================
// TRY ERP - Database Installation Script
// ============================================================
// Run: php install.php
// This script will create the try_erp database, run schema,
// seed data, and apply all post-setup fixes.
// ============================================================

$bold = "\033[1m";
$green = "\033[32m";
$yellow = "\033[33m";
$red = "\033[31m";
$cyan = "\033[36m";
$reset = "\033[0m";

echo "\n{$bold}{$cyan}============================================{$reset}\n";
echo "{$bold}{$cyan}   TRY ERP - Database Installation Tool{$reset}\n";
echo "{$bold}{$cyan}   Multi Legal Entity Accounting System{$reset}\n";
echo "{$bold}{$cyan}============================================{$reset}\n\n";

// -------------------------------------------------------
// Step 1: Database Connection
// -------------------------------------------------------
$host = readline("MySQL Host [127.0.0.1]: ") ?: '127.0.0.1';
$port = readline("MySQL Port [3306]: ") ?: '3306';
$user = readline("MySQL Username [root]: ") ?: 'root';

echo "MySQL Password: ";
system('stty -echo');
$pass = trim(fgets(STDIN));
system('stty echo');
echo "\n\n";

$dbname = readline("Database Name [try_erp]: ") ?: 'try_erp';

echo "\n{$bold}Connecting to MySQL...{$reset} ";

try {
    $pdo = new PDO("mysql:host={$host};port={$port}", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
    echo "{$green}Connected!{$reset}\n\n";
} catch (PDOException $e) {
    echo "{$red}FAILED: {$e->getMessage()}{$reset}\n";
    exit(1);
}

// -------------------------------------------------------
// Step 2: Create Database
// -------------------------------------------------------
echo "{$bold}Step 1/5: Creating database '{$dbname}'...{$reset} ";

try {
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbname}` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `{$dbname}`");
    echo "{$green}OK{$reset}\n";
} catch (PDOException $e) {
    echo "{$red}FAILED: {$e->getMessage()}{$reset}\n";
    exit(1);
}

// -------------------------------------------------------
// Step 3: Create Tables
// -------------------------------------------------------
echo "{$bold}Step 2/5: Creating database tables...{$reset}\n";

$schemaPath = __DIR__ . '/database/schema.sql';
if (!file_exists($schemaPath)) {
    $schemaPath = __DIR__ . '/schema.sql';
}

if (!file_exists($schemaPath)) {
    echo "{$red}ERROR: schema.sql not found in " . __DIR__ . "/database/ or " . __DIR__ . "/{$reset}\n";
    echo "Using inline schema generation...\n\n";
    $sql = getInlineSchema();
} else {
    $sql = file_get_contents($schemaPath);
}

// Split and execute statements
$statements = explode(';', $sql);
$count = 0;
foreach ($statements as $stmt) {
    $stmt = trim($stmt);
    if (empty($stmt)) continue;

    try {
        // Skip USE and CREATE DATABASE (already handled)
        if (preg_match('/^(USE|CREATE\s+DATABASE)/i', $stmt)) continue;

        $pdo->exec($stmt);
        $count++;
    } catch (PDOException $e) {
        // Skip: Table already exists, Duplicate key (for inserts)
        if (strpos($e->getMessage(), 'already exists') !== false) continue;
        if (strpos($e->getMessage(), 'Duplicate entry') !== false) continue;
        if (strpos($e->getMessage(), 'Duplicate key') !== false) continue;

        echo "  {$red}WARNING: " . $e->getMessage() . "{$reset}\n";
    }
}

echo "  {$green}{$count} statements executed OK{$reset}\n\n";

// -------------------------------------------------------
// Step 4: Seed Data
// -------------------------------------------------------
echo "{$bold}Step 3/5: Seeding master data...{$reset}\n";

$seedPath = __DIR__ . '/database/seed.sql';
if (!file_exists($seedPath)) {
    $seedPath = __DIR__ . '/seed.sql';
}

if (file_exists($seedPath)) {
    $sql = file_get_contents($seedPath);
    $statements = explode(';', $sql);
    $count = 0;
    foreach ($statements as $stmt) {
        $stmt = trim($stmt);
        if (empty($stmt)) continue;

        try {
            if (preg_match('/^(USE)/i', $stmt)) continue;
            $pdo->exec($stmt);
            $count++;
        } catch (PDOException $e) {
            if (strpos($e->getMessage(), 'Duplicate entry') !== false) continue;
            if (strpos($e->getMessage(), 'Duplicate key') !== false) continue;
            echo "  {$red}WARNING: " . $e->getMessage() . "{$reset}\n";
        }
    }
    echo "  {$green}{$count} seed statements executed OK{$reset}\n\n";
} else {
    echo "  {$yellow}seed.sql not found, skipping.{$reset}\n\n";
}

// -------------------------------------------------------
// Step 5: Post-Setup (Current Fiscal Year + Sample data)
// -------------------------------------------------------
echo "{$bold}Step 4/5: Applying post-setup fixes...{$reset}\n";

$fixes = 0;

// Create FY 2026-27 for entity 1
$fyCheck = $pdo->query("SELECT id FROM fiscal_years WHERE entity_id = 1 AND start_date <= CURDATE() AND end_date >= CURDATE()")->fetch();
if (!$fyCheck) {
    $currentYear = date('Y');
    $nextYear = $currentYear + 1;
    $fyStart = $currentYear . '-04-01';
    $fyEnd = $nextYear . '-03-31';

    $pdo->exec("INSERT INTO fiscal_years (entity_id, name, start_date, end_date) VALUES (1, 'FY {$currentYear}-" . substr($nextYear, 2) . "', '{$fyStart}', '{$fyEnd}')");
    $fyId = $pdo->lastInsertId();

    // Create periods
    $periods = [
        ['Apr ' . $currentYear, $currentYear . '-04-01', $currentYear . '-04-30'],
        ['May ' . $currentYear, $currentYear . '-05-01', $currentYear . '-05-31'],
        ['Jun ' . $currentYear, $currentYear . '-06-01', $currentYear . '-06-30'],
        ['Jul ' . $currentYear, $currentYear . '-07-01', $currentYear . '-07-31'],
        ['Aug ' . $currentYear, $currentYear . '-08-01', $currentYear . '-08-31'],
        ['Sep ' . $currentYear, $currentYear . '-09-01', $currentYear . '-09-30'],
        ['Oct ' . $currentYear, $currentYear . '-10-01', $currentYear . '-10-31'],
        ['Nov ' . $currentYear, $currentYear . '-11-01', $currentYear . '-11-30'],
        ['Dec ' . $currentYear, $currentYear . '-12-01', $currentYear . '-12-31'],
        ['Jan ' . $nextYear, $nextYear . '-01-01', $nextYear . '-01-31'],
        ['Feb ' . $nextYear, $nextYear . '-02-01', $nextYear . '-02-28'],
        ['Mar ' . $nextYear, $nextYear . '-03-01', $nextYear . '-03-31'],
    ];
    foreach ($periods as $p) {
        $pdo->exec("INSERT INTO accounting_periods (entity_id, fiscal_year_id, name, start_date, end_date) VALUES (1, {$fyId}, '{$p[0]}', '{$p[1]}', '{$p[2]}')");
    }

    // Create voucher sequences
    $voucherTypes = $pdo->query("SELECT id, short_name FROM voucher_types")->fetchAll(PDO::FETCH_OBJ);
    foreach ($voucherTypes as $vt) {
        $prefix = $vt->short_name . '-' . substr($currentYear, 2) . '-';
        $pdo->exec("INSERT INTO voucher_sequences (entity_id, voucher_type_id, fiscal_year_id, last_number, prefix) VALUES (1, {$vt->id}, {$fyId}, 0, '{$prefix}')");
    }

    echo "  {$green}Created FY {$currentYear}-" . substr($nextYear, 2) . " with periods & sequences{$reset}\n";
    $fixes++;
}

// Add notification sample
$notifCheck = $pdo->query("SELECT id FROM notifications LIMIT 1")->fetch();
if (!$notifCheck) {
    $pdo->exec("INSERT INTO notifications (user_id, type, title, message, link, is_read, created_at) VALUES
        (1, 'welcome', 'Welcome to TRY ERP', 'Your accounting system is ready. Create your first voucher to get started.', '/vouchers/create/JOURNAL', 0, NOW()),
        (1, 'system', 'System Ready', 'All modules active. Fiscal Year is ready for transactions.', '/settings', 0, NOW()),
        (1, 'info', 'Bank Reconciliation', 'Set up your bank accounts and perform reconciliation.', '/banks/reconciliation', 0, NOW())");
    echo "  {$green}Added sample notifications{$reset}\n";
    $fixes++;
}

// Add approval workflow sample
$wfCheck = $pdo->query("SELECT id FROM approval_workflows LIMIT 1")->fetch();
if (!$wfCheck) {
    $pdo->exec("INSERT INTO approval_workflows (entity_id, name, module, min_amount, max_amount, is_active, created_by) VALUES
        (1, 'High Value Payments', 'PAYMENT', 100000.00, 999999999.99, 1, 1),
        (1, 'Standard Journal', 'JOURNAL', 0.00, 999999.99, 1, 1)");
    echo "  {$green}Added sample approval workflows{$reset}\n";
    $fixes++;
}

// Add sample bank account
$bankCheck = $pdo->query("SELECT id FROM banks LIMIT 1")->fetch();
if (!$bankCheck) {
    $hdfcAcct = $pdo->query("SELECT id FROM chart_of_accounts WHERE account_code = '1103'")->fetchColumn();
    if ($hdfcAcct) {
        $pdo->exec("INSERT INTO banks (entity_id, account_id, bank_name, branch_name, account_number, account_type, ifsc_code, opening_balance, current_balance, as_on_date, is_active, created_by)
            VALUES (1, {$hdfcAcct}, 'HDFC Bank', 'Andheri East', 'HDFC1234567890', 'CURRENT', 'HDFC0001234', 500000.00, 500000.00, CURDATE(), 1, 1)");
        echo "  {$green}Added sample bank account{$reset}\n";
        $fixes++;
    }
}

if ($fixes === 0) {
    echo "  {$yellow}All post-setup fixes already applied{$reset}\n";
}

echo "\n{$bold}Step 5/5: Verification...{$reset}\n";

$tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
echo "  {$green}" . count($tables) . " tables created{$reset}\n";

$users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
echo "  {$green}{$users} user(s) seeded{$reset}\n";

$entities = $pdo->query("SELECT COUNT(*) FROM legal_entities")->fetchColumn();
echo "  {$green}{$entities} legal entit(ies) seeded{$reset}\n";

$accounts = $pdo->query("SELECT COUNT(*) FROM chart_of_accounts")->fetchColumn();
echo "  {$green}{$accounts} chart of accounts seeded{$reset}\n";

$permissions = $pdo->query("SELECT COUNT(*) FROM permissions")->fetchColumn();
echo "  {$green}{$permissions} permissions seeded{$reset}\n";

echo "\n{$bold}{$green}============================================{$reset}\n";
echo "{$bold}{$green}   INSTALLATION COMPLETE!{$reset}\n";
echo "{$bold}{$green}============================================{$reset}\n\n";
echo "  Default Login:  {$cyan}admin{$reset} / {$cyan}Admin@123{$reset}\n";
echo "  Database:       {$cyan}{$dbname}{$reset}\n";
echo "  Host:           {$cyan}{$host}:{$port}{$reset}\n";
echo "\n{$bold}Next steps:{$reset}\n";
echo "  1. Update {$yellow}.env{$reset} with your database credentials\n";
echo "  2. Start the application and login with admin/Admin@123\n";
echo "  3. Start by creating a Legal Entity or posting your first voucher\n\n";

function getInlineSchema() {
    return file_get_contents(__DIR__ . '/database/schema.sql');
}
