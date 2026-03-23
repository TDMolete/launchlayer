<?php
// config/menu.php
return [
    'admin' => [
        [
            'label' => 'Dashboard',
            'icon' => 'fas fa-chart-line',
            'url' => '/admin/index.php',
            'active_pattern' => 'admin/index'
        ],
        [
            'label' => 'Metrics',
            'icon' => 'fas fa-chart-bar',
            'url' => '/admin/metrics.php',
            'active_pattern' => 'admin/metrics'
        ],
        [
            'label' => 'Plans',
            'icon' => 'fas fa-tag',
            'url' => '/admin/plans.php',
            'active_pattern' => 'admin/plans'
        ],
        [
            'label' => 'Users',
            'icon' => 'fas fa-users',
            'url' => '/admin/users.php',
            'active_pattern' => 'admin/users'
        ],
        [
            'label' => 'Settings',
            'icon' => 'fas fa-cog',
            'url' => '/admin/settings.php',
            'active_pattern' => 'admin/settings'
        ],
        [
            'label' => 'Logout',
            'icon' => 'fas fa-sign-out-alt',
            'url' => '/auth/logout.php',
            'active_pattern' => null
        ],
    ],
    'customer' => [
        [
            'label' => 'Dashboard',
            'icon' => 'fas fa-tachometer-alt',
            'url' => '/app/dashboard.php',
            'active_pattern' => 'app/dashboard'
        ],
        [
            'label' => 'Shop',
            'icon' => 'fas fa-shopping-cart',
            'url' => '/billing/plans.php',
            'active_pattern' => 'billing/plans'
        ],
        [
            'label' => 'Integrations',
            'icon' => 'fas fa-plug',
            'url' => '/app/integrations.php',
            'active_pattern' => 'app/integrations'
        ],
        [
            'label' => 'Profile',
            'icon' => 'fas fa-user',
            'url' => '/app/profile.php',
            'active_pattern' => 'app/profile'
        ],
        [
            'label' => 'Settings',
            'icon' => 'fas fa-cog',
            'url' => '/app/settings.php',
            'active_pattern' => 'app/settings'
        ],
        [
            'label' => 'Logout',
            'icon' => 'fas fa-sign-out-alt',
            'url' => '/auth/logout.php',
            'active_pattern' => null
        ],
    ],
];
