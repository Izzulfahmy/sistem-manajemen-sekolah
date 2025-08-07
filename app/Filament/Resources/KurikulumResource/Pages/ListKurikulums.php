<?php

namespace App\Filament\Resources\KurikulumResource\Pages;

use App\Filament\Resources\KurikulumResource;
use Filament\Resources\Pages\ListRecords;

// <-- TAMBAHKAN TIGA BARIS INI -->
use App\Filament\Widgets\TahunPelajaranWidget;
use App\Filament\Widgets\KurikulumWidget;
use App\Filament\Widgets\PenilaianWidget;

class ListKurikulums extends ListRecords
{
    protected static string $resource = KurikulumResource::class;

    // Hapus tombol "New Kurikulum" di header utama
    protected function getHeaderActions(): array
    {
        return [];
    }

    // Tampilkan widget-widget kita di area konten
    protected function getHeaderWidgets(): array
    {
        return [
            TahunPelajaranWidget::class,
            KurikulumWidget::class,
            PenilaianWidget::class,
        ];
    }
}