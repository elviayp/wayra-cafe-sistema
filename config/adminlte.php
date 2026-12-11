<?php

return [
    'title' => 'Wayra Café',
    'logo' => '<b>Wayra</b> Café',
    'logo_img' => null,
    'logo_img_class' => 'brand-image img-circle elevation-3',
    'logo_img_xl' => null,
    'logo_img_xl_class' => 'brand-image-xs',
    'logo_img_alt' => 'Wayra Café',

    'auth_logo' => [
        'enabled' => false,
        'img_path' => null,
        'alt' => 'Wayra Café',
        'class' => 'brand-image',
        'width' => 400,
        'height' => 100,
    ],

    'layout' => [
        'topnav' => false,
        'topnav_right' => true,
        'sidebar_right' => false,
        'body_class' => 'sidebar-mini layout-fixed layout-navbar-fixed',
    ],

    // ESTA ES LA LÍNEA MÁGICA QUE APAGA EL MODO OSCURO
    'dark_mode' => false, 

    'sidebar' => [
        'collapsed' => false,
        'minified' => false,
        'scrollbar' => true,
        'fixed' => true,
        'skin' => 'light', // Cambiamos a light para que no sea oscuro por defecto
    ],

    'menu' => [
        ['header' => 'OPERACIONES'],
        ['text' => 'Dashboard', 'route' => 'dashboard', 'icon' => 'fas fa-fw fa-tachometer-alt'],
        ['text' => 'Mapa de Mesas', 'route' => 'mesas.index', 'icon' => 'fas fa-fw fa-chair'],
        ['text' => 'Inventario', 'route' => 'inventario.index', 'icon' => 'fas fa-fw fa-boxes'],
        
        ['header' => 'ADMINISTRACIÓN'],
        ['text' => 'Empleados', 'route' => 'empleados.index', 'icon' => 'fas fa-fw fa-users'],
        ['text' => 'Cerrar Sesión', 'route' => 'logout', 'icon' => 'fas fa-fw fa-sign-out-alt', 'method' => 'POST'],
    ],

    'urls' => [
        'dashboard_url' => 'dashboard',
        'logout_url' => 'logout',
        'logout_method' => 'POST',
        'login_url' => 'login',
    ],

    'usermenu' => [
        'enabled' => true,
        'image' => false,
    ],

    'classes' => [
        'body' => ['bg-light'],
    ],

    'plugins' => [
        'fontawesome' => true,
        'bootstrap' => true,
        'adminlte' => true,
    ],
];