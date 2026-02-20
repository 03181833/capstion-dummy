<?php

if (!function_exists('getSidebarMenus')) {
    function getSidebarMenus()
    {
        return [

            // Projects Module
            [
                'title' => 'Projects',
                'icon'  => 'bi-folder',
                'submenus' => [
                    ['title' => 'Add Project',  'route' => 'projects.create'],
                    ['title' => 'Project List', 'route' => 'projects.index'],
                ]
            ],

            // Floors Module
            [
                'title' => 'Floors',
                'icon'  => 'bi-building',
                'submenus' => [
                    ['title' => 'Add Floor',  'route' => 'floors.create'],
                    ['title' => 'Floor List','route' => 'floors.index'],
                ]
            ],

            // Products Module
            [
                'title' => 'Products',
                'icon'  => 'bi-box-seam',
                'submenus' => [
                    ['title' => 'Add Product',  'route' => 'products.create'],
                    ['title' => 'Product List','route' => 'products.index'],
                ]
            ],

            // Inventory Module
            [
    'title' => 'Inventory',
    'icon'  => 'bi-stack',
    'submenus' => [
        ['title' => 'Add Inventory',    'route' => 'inventories.create'],
        ['title' => 'Inventory List',   'route' => 'inventories.index'],
        ['title' => 'Inventory Report (Eloquent)', 'route' => 'inventory.report'],
        ['title' => 'Inventory Report (QB)',        'route' => 'inventory.report.qb'], // ✅ CAPS QB
    ]
],


        ];
    }
}
