<?php

$dashboard = ['label' => 'Dashboard', 'icon' => 'fa-solid fa-chart-pie fa-fw', 'route' => 'dashboard'];
$setting = ['label' => 'Settings', 'icon' => 'fa-solid fa-gear fa-fw', 'route' => 'setting.index', 'roles' => ['admin']];
$user = ['label' => 'Users', 'icon' => 'fa-solid fa-users fa-fw', 'route' => 'user.index', 'roles' => ['admin']];

return [
    'sidebar' => [
        'workspace' => ['items' => [$dashboard]],
        'administration' => ['items' => [$setting, $user], 'roles' => ['admin']],
    ],
];
