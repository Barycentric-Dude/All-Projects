<div class="sidebar bg-dark text-white">
    <div class="sidebar-header p-3 border-bottom border-secondary">
        <h5 class="mb-0"><i class="bi bi-calculator-fill me-2"></i>TRY ERP</h5>
    </div>
    <ul class="nav flex-column sidebar-nav p-2">
        <li class="nav-item">
            <a class="nav-link <?= is_active('/dashboard') ?>" href="/dashboard">
                <i class="bi bi-speedometer2 me-2"></i>Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= is_active('/entities') ?>" href="/entities">
                <i class="bi bi-building me-2"></i>Legal Entities
            </a>
        </li>

        <li class="nav-item mt-2">
            <small class="text-secondary px-3">MASTERS</small>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= is_active('/accounts') ?>" href="/accounts">
                <i class="bi bi-book me-2"></i>Chart of Accounts
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= is_active('/customers') ?>" href="/customers">
                <i class="bi bi-people me-2"></i>Customers
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= is_active('/vendors') ?>" href="/vendors">
                <i class="bi bi-truck me-2"></i>Vendors
            </a>
        </li>

        <li class="nav-item mt-2">
            <small class="text-secondary px-3">TRANSACTIONS</small>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= is_active('/vouchers') ?>" href="/vouchers">
                <i class="bi bi-journal-text me-2"></i>Vouchers
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link px-4 small" href="/vouchers/create/JOURNAL">JV - Journal</a>
        </li>
        <li class="nav-item">
            <a class="nav-link px-4 small" href="/vouchers/create/PAYMENT">PV - Payment</a>
        </li>
        <li class="nav-item">
            <a class="nav-link px-4 small" href="/vouchers/create/RECEIPT">RV - Receipt</a>
        </li>
        <li class="nav-item">
            <a class="nav-link px-4 small" href="/vouchers/create/CONTRA">CV - Contra</a>
        </li>
        <li class="nav-item">
            <a class="nav-link px-4 small" href="/vouchers/create/PURCHASE">PC - Purchase</a>
        </li>
        <li class="nav-item">
            <a class="nav-link px-4 small" href="/vouchers/create/SALES">SV - Sales</a>
        </li>

        <li class="nav-item mt-2">
            <small class="text-secondary px-3">REPORTS</small>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= is_active('/reports/trial-balance') ?>" href="/reports/trial-balance">
                <i class="bi bi-list-check me-2"></i>Trial Balance
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= is_active('/reports/profit-loss') ?>" href="/reports/profit-loss">
                <i class="bi bi-graph-up me-2"></i>Profit & Loss
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= is_active('/reports/balance-sheet') ?>" href="/reports/balance-sheet">
                <i class="bi bi-pie-chart me-2"></i>Balance Sheet
            </a>
        </li>

        <li class="nav-item mt-2">
            <small class="text-secondary px-3">SETTINGS</small>
        </li>
        <?php if (isset($permissions) && (in_array('users.view', $permissions))): ?>
        <li class="nav-item">
            <a class="nav-link <?= is_active('/settings/users') ?>" href="/settings/users">
                <i class="bi bi-people-fill me-2"></i>Users
            </a>
        </li>
        <?php endif; ?>
        <?php if (isset($permissions) && (in_array('roles.view', $permissions))): ?>
        <li class="nav-item">
            <a class="nav-link <?= is_active('/settings/roles') ?>" href="/settings/roles">
                <i class="bi bi-shield-lock me-2"></i>Roles
            </a>
        </li>
        <?php endif; ?>
        <li class="nav-item">
            <a class="nav-link <?= is_active('/approvals') ?>" href="/approvals">
                <i class="bi bi-check2-circle me-2"></i>Approvals
            </a>
        </li>
        <li class="nav-item mt-2">
            <small class="text-secondary px-3">BUDGET & BANK</small>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= is_active('/budgets') ?>" href="/budgets">
                <i class="bi bi-pie-chart me-2"></i>Budgets
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= is_active('/banks') ?>" href="/banks">
                <i class="bi bi-bank me-2"></i>Bank Accounts
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= is_active('/dimensions') ?>" href="/dimensions">
                <i class="bi bi-layers me-2"></i>Dimensions
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= is_active('/documents') ?>" href="/documents">
                <i class="bi bi-file-earmark me-2"></i>Documents
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= is_active('/settings') ?>" href="/settings">
                <i class="bi bi-gear me-2"></i>Settings
            </a>
        </li>
    </ul>
</div>
