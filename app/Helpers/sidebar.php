<?php
if(!function_exists('getSidebarMenus')) {
    function getSidebarMenus() {
        return [
            // Projects Module
            [
                'title' => 'Projects',
                'icon' => 'bi-folder',
                'submenus' => [
                    ['title' => 'Add Project', 'route' => 'projects.create'],
                    ['title' => 'Project List', 'route' => 'projects.index']
                ]
            ],

            // Floors Module
            [
                'title' => 'Floors',
                'icon' => 'bi-building',
                'submenus' => [
                    ['title' => 'Add Floor', 'route' => 'floors.create'],
                    ['title' => 'Floor List', 'route' => 'floors.index']
                ]
            ]
        ];
    }
}


