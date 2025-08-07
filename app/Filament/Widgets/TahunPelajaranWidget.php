<?php // app/Filament/Widgets/TahunPelajaranWidget.php
namespace App\Filament\Widgets;

use App\Models\TahunPelajaran;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Filament\Forms;

class TahunPelajaranWidget extends BaseWidget {
    protected static ?int $sort = 1;
    protected int | string | array $columnSpan = 'full';
    protected static ?string $heading = 'Manajemen Tahun Pelajaran';

    public function table(Table $table): Table {
        return $table
            ->query(TahunPelajaran::query())
            ->columns([
                Tables\Columns\TextColumn::make('tahun_ajaran')->label('Tahun Pelajaran'),
                Tables\Columns\ToggleColumn::make('is_active')->label('Status Aktif')
                    ->afterStateUpdated(function ($record, $state) {
                        if ($state) {
                            TahunPelajaran::where('id', '!=', $record->id)->update(['is_active' => false]);
                        }
                    }),
            ])
            ->actions([ Tables\Actions\DeleteAction::make() ])
            ->headerActions([
                Tables\Actions\CreateAction::make()->form([ Forms\Components\TextInput::make('tahun_ajaran')->required()->unique() ]),
            ]);
    }
}