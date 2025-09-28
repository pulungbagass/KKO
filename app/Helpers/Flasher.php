<?php

namespace App\Helpers;

class Flasher
{
    public static function set(string $pesan, string $aksi, string $tipe): void
    {
        session()->flash('flash', compact('pesan', 'aksi', 'tipe'));
    }

    public static function render(): string
    {
        $flash = session('flash');
        if (!is_array($flash) || !isset($flash['pesan'], $flash['aksi'], $flash['tipe'])) return '';

        $config = [
            'success' => [
                'bg' => 'bg-green-50',
                'text' => 'text-green-700',
                'border' => 'border-green-200',
                'ring' => 'ring-green-100',
            ],
            'warning' => [
                'bg' => 'bg-yellow-50',
                'text' => 'text-yellow-700',
                'border' => 'border-yellow-200',
                'ring' => 'ring-yellow-100',
            ],
            'error' => [
                'bg' => 'bg-red-50',
                'text' => 'text-red-700',
                'border' => 'border-red-200',
                'ring' => 'ring-red-100',
            ],
            'danger' => [
                'bg' => 'bg-rose-50',
                'text' => 'text-rose-700',
                'border' => 'border-rose-200',
                'ring' => 'ring-rose-100',
            ],
        ];

        $cfg = $config[$flash['tipe']] ?? $config['success'];

        return '
        <div id="flashAlert" class="relative flex items-center justify-center gap-3 ' . $cfg['bg'] . ' ' . $cfg['text'] . ' ' . $cfg['border'] . ' rounded-lg px-4 py-2 shadow-sm ring-1 ' . $cfg['ring'] . '">
            <button onclick="document.getElementById(\'flashAlert\').remove()" class="absolute top-2 right-3 ' . $cfg['text'] . ' hover:opacity-80 text-lg font-bold">&times;</button>
            <span> <strong>' . htmlspecialchars($flash['pesan']) . '</strong> ' . htmlspecialchars($flash['aksi']) . '</span>
        </div>';
    }
}
