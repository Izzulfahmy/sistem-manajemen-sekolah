<?php // app/Filament/Widgets/PenilaianWidget.php
namespace App\Filament\Widgets;

use App\Models\Penilaian;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Filament\Forms;

class PenilaianWidget extends BaseWidget {
    protected static ?int $sort = 3;
    protected int | string | array $columnSpan = 'full';
    protected static ?string $heading = 'Ketentuan Penilaian';

    public function table(Table $table): Table {
        return $table
            ->query(Penilaian::query()->orderBy('predikat'))
            ->paginated(false)
            ->columns([
                Tables\Columns\TextColumn::make('predikat'),
                Tables\Columns\TextColumn::make('rentang_nilai'),
                Tables\Columns\TextColumn::make('deskripsi')->wrap(),
            ])
            ->actions([
                Tables\Actions\EditAction::make()->form([
                    Forms\Components\TextInput::make('rentang_nilai')->required(),
                    Forms\Components\Textarea::make('deskripsi')->required(),
                ]),
            ]);
    }
}