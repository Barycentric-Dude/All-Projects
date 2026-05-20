<?php
// ============================================================
// TRY ERP - Permission Definitions
// ============================================================

return [
    'users' => [
        'label' => 'User Management',
        'permissions' => [
            'users.view' => 'View Users',
            'users.create' => 'Create Users',
            'users.edit' => 'Edit Users',
            'users.delete' => 'Delete Users',
            'users.assign-roles' => 'Assign Roles',
        ],
    ],
    'roles' => [
        'label' => 'Role Management',
        'permissions' => [
            'roles.view' => 'View Roles',
            'roles.create' => 'Create Roles',
            'roles.edit' => 'Edit Roles',
            'roles.delete' => 'Delete Roles',
        ],
    ],
    'entities' => [
        'label' => 'Legal Entities',
        'permissions' => [
            'entities.view' => 'View Entities',
            'entities.create' => 'Create Entities',
            'entities.edit' => 'Edit Entities',
            'entities.delete' => 'Delete Entities',
        ],
    ],
    'accounts' => [
        'label' => 'Chart of Accounts',
        'permissions' => [
            'accounts.view' => 'View Accounts',
            'accounts.create' => 'Create Accounts',
            'accounts.edit' => 'Edit Accounts',
            'accounts.delete' => 'Delete Accounts',
        ],
    ],
    'vouchers' => [
        'label' => 'Vouchers',
        'permissions' => [
            'vouchers.view' => 'View Vouchers',
            'vouchers.create' => 'Create Vouchers',
            'vouchers.edit' => 'Edit Vouchers',
            'vouchers.delete' => 'Delete Vouchers',
            'vouchers.approve' => 'Approve Vouchers',
            'vouchers.post' => 'Post Vouchers',
            'vouchers.reverse' => 'Reverse Vouchers',
        ],
    ],
    'customers' => [
        'label' => 'Customers',
        'permissions' => [
            'customers.view' => 'View Customers',
            'customers.create' => 'Create Customers',
            'customers.edit' => 'Edit Customers',
            'customers.delete' => 'Delete Customers',
        ],
    ],
    'vendors' => [
        'label' => 'Vendors',
        'permissions' => [
            'vendors.view' => 'View Vendors',
            'vendors.create' => 'Create Vendors',
            'vendors.edit' => 'Edit Vendors',
            'vendors.delete' => 'Delete Vendors',
        ],
    ],
    'reports' => [
        'label' => 'Reports',
        'permissions' => [
            'reports.view' => 'View Reports',
            'reports.export' => 'Export Reports',
        ],
    ],
    'settings' => [
        'label' => 'Settings',
        'permissions' => [
            'settings.view' => 'View Settings',
            'settings.edit' => 'Edit Settings',
        ],
    ],
    'dimensions' => [
        'label' => 'Dimensions',
        'permissions' => [
            'dimensions.view' => 'View Dimensions',
            'dimensions.create' => 'Create Dimensions',
            'dimensions.edit' => 'Edit Dimensions',
            'dimensions.delete' => 'Delete Dimensions',
        ],
    ],
    'budgets' => [
        'label' => 'Budget',
        'permissions' => [
            'budgets.view' => 'View Budgets',
            'budgets.create' => 'Create Budgets',
            'budgets.edit' => 'Edit Budgets',
        ],
    ],
    'approvals' => [
        'label' => 'Approvals',
        'permissions' => [
            'approvals.view' => 'View Approvals',
            'approvals.approve' => 'Approve Requests',
        ],
    ],
];
