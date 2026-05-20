<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <a href="<?= url('dashboard') ?>" class="text-white text-decoration-none">
            <i class="bi bi-building"></i>
            <span class="sidebar-text">Society ERP</span>
        </a>
    </div>
    <ul class="sidebar-nav">
        <li class="nav-item">
            <a href="<?= url('dashboard') ?>" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'dashboard') !== false ? 'active' : '' ?>">
                <i class="bi bi-speedometer2"></i> <span class="sidebar-text">Dashboard</span>
            </a>
        </li>

        <?php if (Auth::checkRole(['super_admin'])): ?>
        <li class="nav-section"><span class="sidebar-text">Administration</span></li>
        <li class="nav-item">
            <a href="<?= url('societies') ?>" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'societies') !== false ? 'active' : '' ?>">
                <i class="bi bi-building"></i> <span class="sidebar-text">Societies</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="<?= url('users') ?>" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'users') !== false ? 'active' : '' ?>">
                <i class="bi bi-people"></i> <span class="sidebar-text">Users</span>
            </a>
        </li>
        <?php endif; ?>

        <?php if (Auth::checkRole(['super_admin', 'secretary', 'chairman'])): ?>
        <li class="nav-section"><span class="sidebar-text">Society Management</span></li>
        <li class="nav-item">
            <a href="<?= url('flats') ?>" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'flats') !== false ? 'active' : '' ?>">
                <i class="bi bi-door-open"></i> <span class="sidebar-text">Flats</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="<?= url('owners') ?>" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'owners') !== false ? 'active' : '' ?>">
                <i class="bi bi-person-badge"></i> <span class="sidebar-text">Owners</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="<?= url('tenants') ?>" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'tenants') !== false ? 'active' : '' ?>">
                <i class="bi bi-people"></i> <span class="sidebar-text">Tenants</span>
            </a>
        </li>
        <?php endif; ?>

        <?php if (Auth::checkRole(['super_admin', 'secretary', 'treasurer', 'chairman'])): ?>
        <li class="nav-section"><span class="sidebar-text">Maintenance</span></li>
        <li class="nav-item">
            <a href="<?= url('maintenance/heads') ?>" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'maintenance/heads') !== false ? 'active' : '' ?>">
                <i class="bi bi-list-check"></i> <span class="sidebar-text">Charge Heads</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="<?= url('maintenance/bills') ?>" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'maintenance/bills') !== false ? 'active' : '' ?>">
                <i class="bi bi-receipt"></i> <span class="sidebar-text">Bills</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="<?= url('maintenance/receipts') ?>" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'maintenance/receipts') !== false ? 'active' : '' ?>">
                <i class="bi bi-cash-stack"></i> <span class="sidebar-text">Receipts</span>
            </a>
        </li>
        <?php endif; ?>

        <?php if (Auth::checkRole(['super_admin', 'treasurer', 'chairman'])): ?>
        <li class="nav-section"><span class="sidebar-text">Accounting</span></li>
        <li class="nav-item">
            <a href="#accountingMenu" data-bs-toggle="collapse" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'accounts') !== false ? 'active' : '' ?>">
                <i class="bi bi-book"></i> <span class="sidebar-text">Accounts</span> <i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul class="collapse nav-submenu <?= strpos($_SERVER['REQUEST_URI'], 'accounts') !== false ? 'show' : '' ?>" id="accountingMenu">
                <li><a href="<?= url('accounts/chart') ?>" class="nav-link small">Chart of Accounts</a></li>
                <li><a href="<?= url('accounts/vouchers') ?>" class="nav-link small">Vouchers</a></li>
                <li><a href="<?= url('accounts/trial-balance') ?>" class="nav-link small">Trial Balance</a></li>
                <li><a href="<?= url('accounts/income-expense') ?>" class="nav-link small">Income & Expense</a></li>
                <li><a href="<?= url('accounts/balance-sheet') ?>" class="nav-link small">Balance Sheet</a></li>
            </ul>
        </li>
        <?php endif; ?>

        <?php if (Auth::checkRole(['super_admin', 'secretary', 'chairman'])): ?>
        <li class="nav-item">
            <a href="<?= url('expenses') ?>" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'expenses') !== false ? 'active' : '' ?>">
                <i class="bi bi-cash"></i> <span class="sidebar-text">Expenses</span>
            </a>
        </li>
        <?php endif; ?>

        <?php if (Auth::checkRole(['super_admin', 'secretary', 'chairman'])): ?>
        <li class="nav-section"><span class="sidebar-text">Operations</span></li>
        <li class="nav-item">
            <a href="<?= url('staff') ?>" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'staff') !== false ? 'active' : '' ?>">
                <i class="bi bi-person-workspace"></i> <span class="sidebar-text">Staff</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="<?= url('complaints') ?>" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'complaints') !== false ? 'active' : '' ?>">
                <i class="bi bi-exclamation-triangle"></i> <span class="sidebar-text">Complaints</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="<?= url('notices') ?>" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'notices') !== false ? 'active' : '' ?>">
                <i class="bi bi-megaphone"></i> <span class="sidebar-text">Notices</span>
            </a>
        </li>
        <?php endif; ?>

        <?php if (Auth::checkRole(['super_admin', 'chairman', 'secretary', 'flat_owner', 'tenant'])): ?>
        <li class="nav-section"><span class="sidebar-text">My Services</span></li>
        <?php if (Auth::checkRole(['flat_owner', 'tenant'])): ?>
        <li class="nav-item">
            <a href="<?= url('complaints/create') ?>" class="nav-link">
                <i class="bi bi-plus-circle"></i> <span class="sidebar-text">Raise Complaint</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="<?= url('maintenance/bills') ?>" class="nav-link">
                <i class="bi bi-receipt"></i> <span class="sidebar-text">My Bills</span>
            </a>
        </li>
        <?php endif; ?>
        <?php if (Auth::checkRole(['flat_owner'])): ?>
        <li class="nav-item">
            <a href="<?= url('tenants/create') ?>" class="nav-link">
                <i class="bi bi-person-plus"></i> <span class="sidebar-text">Add Tenant</span>
            </a>
        </li>
        <?php endif; ?>
        <?php endif; ?>

        <?php if (Auth::checkRole(['security'])): ?>
        <li class="nav-section"><span class="sidebar-text">Security</span></li>
        <li class="nav-item">
            <a href="<?= url('visitors') ?>" class="nav-link"><i class="bi bi-people"></i> <span class="sidebar-text">Visitors</span></a>
        </li>
        <li class="nav-item">
            <a href="<?= url('parcels') ?>" class="nav-link"><i class="bi bi-box"></i> <span class="sidebar-text">Parcels</span></a>
        </li>
        <?php endif; ?>

        <?php if (Auth::checkRole(['super_admin', 'chairman', 'secretary', 'treasurer'])): ?>
        <li class="nav-section"><span class="sidebar-text">Reports</span></li>
        <li class="nav-item">
            <a href="<?= url('reports') ?>" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'reports') !== false ? 'active' : '' ?>">
                <i class="bi bi-graph-up"></i> <span class="sidebar-text">Reports</span>
            </a>
        </li>
        <?php endif; ?>
    </ul>
</aside>
