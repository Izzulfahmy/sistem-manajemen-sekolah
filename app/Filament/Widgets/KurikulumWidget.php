<?php // app/Filament/Widgets/KurikulumWidget.php
namespace App\Filament\Widgets;

use App\Models\Kurikulum;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Filament\Forms;

class KurikulumWidget extends BaseWidget {
    protected static ?int $sort = 2;
    protected int | string | array $columnSpan = 'full';
    protected static ?string $heading = 'Manajemen Kurikulum';

    public function table(Table $table): Table {
        return $table
            ->query(Kurikulum::query())
            ->columns([
                Tables\Columns\TextColumn::make('nama_kurikulum'),
                Tables\Columns\TextColumn::make('fase'),
            ])
            ->actions([ Tables\Actions\DeleteAction::make() ])
            ->headerActions([
                Tables\Actions\CreateAction::make()->form([
                    Forms\Components\TextInput::make('nama_kurikulum')->required(),
                    Forms\Components\TextInput::make('fase')->required(),
                ]),
            ]);
    }
}