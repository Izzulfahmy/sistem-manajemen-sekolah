<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KelasResource\Pages;
use App\Models\Kelas;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class KelasResource extends Resource
{
    protected static ?string $model = Kelas::class;

    // Pengaturan Menu
    protected static ?string $navigationIcon = 'heroicon-o-presentation-chart-bar';
    protected static ?string $navigationLabel = 'Manajemen Kelas';
    protected static ?string $navigationGroup = 'Akademik';
    protected static ?int $navigationSort = 5; // <-- Urutan ke-4

    // Pengaturan Label Halaman
    protected static ?string $modelLabel = 'Kelas';
    protected static ?string $pluralModelLabel = 'Kelas';


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Kelas')
                    ->schema([
                        Forms\Components\TextInput::make('nama_kelas')
                            ->required()
                            ->unique(ignoreRecord: true),
                        Forms\Components\Select::make('guru_id')
                            ->relationship('waliKelas', 'nama_guru')
                            ->searchable()
                            ->preload()
                            ->label('Wali Kelas')
                            ->required(),
                    ]),

                Forms\Components\Section::make('Jadwal Pelajaran')
                    ->schema([
                        // Ini adalah komponen Repeater untuk input berulang
                        Forms\Components\Repeater::make('jadwals') // <-- Nama relasi di Model Kelas
                            ->relationship()
                            ->schema([
                                Forms\Components\Select::make('pelajaran_id')
                                    ->relationship('pelajaran', 'nama_pelajaran')
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->label('Pelajaran'),
                                Forms\Components\Select::make('guru_id')
                                    ->relationship('guru', 'nama_guru')
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->label('Guru Pengampu'),
                            ])
                            ->columns(2)
                            ->addActionLabel('Tambah Pelajaran')
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama_kelas')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('waliKelas.nama_guru')->label('Wali Kelas')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('jadwals_count')->counts('jadwals')->label('Jumlah Pelajaran'),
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
            'index' => Pages\ListKelas::route('/'),
        ];
    }    
}