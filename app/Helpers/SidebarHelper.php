<?php

if (!function_exists('sidebarMenuData')) {
    function sidebarMenuData()
    {
        return [
            ['label' => 'Data Gambar', 'route' => 'galeri.data'],
            ['label' => 'Data Kegiatan', 'route' => 'data.event'],
            ['label' => 'Data Mahasiswa', 'route' => 'data'],
            ['label' => 'Data Angota KKO', 'route' => 'data.kko'],
            ['label' => 'Penerimaan Angota KKO', 'route' => 'penerimaan.kko'],
            ['label' => 'Penerimaan Magang', 'route' => 'penerimaan.magang'],
        ];
    }
}

if (!function_exists('sidebarManajer')) {
    function sidebarManajer()
    {
        return [
            // ['label' => 'Dashboard Data', 'route' => 'dashboard.data'],
            // ['label' => 'Data Mahasiswa', 'route' => 'mahasiswa.index'],
            // ['label' => 'Data Anggota KKO', 'route' => 'kko.index'],
            // ['label' => 'Penerimaan KKO', 'route' => 'kko.penerimaan'],
        ];
    }
}
