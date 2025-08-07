<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PelajaranResource\Pages;
use App\Models\Pelajaran;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PelajaranResource extends Resource
{
    protected static ?string $model = Pelajaran::class;
    
    // ... (pengaturan menu lainnya tetap sama)
    protected static ?string $navigationIcon = 'heroicon-o-book-open';
    protected static ?string $navigationLabel = 'Manajemen Pelajaran';
    protected static ?string $navigationGroup = 'Akademik';
    protected static ?int $navigationSort = 4;
    protected static ?string $modelLabel = 'Pelajaran';
    protected static ?string $pluralModelLabel = 'Pelajaran';

    // --- UBAH METHOD INI ---
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('kode_pelajaran')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                Forms\Components\TextInput::make('nama_pelajaran')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    // --- UBAH METHOD INI JUGA ---
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('kode_pelajaran')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('nama_pelajaran')
                    ->searchable()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
    
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPelajarans::route('/'),
        ];
    }    
}