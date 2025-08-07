<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\UserAdminsWidget;
use App\Models\ProfilSekolah;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Cache;

class KelolaProfilSekolah extends Page implements HasForms
{
    use InteractsWithForms;

    public ?array $data = [];

    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';
    protected static ?string $navigationLabel = 'Profil Sekolah';
    protected static ?string $title = 'Profil Sekolah';
    protected static ?int $navigationSort = -1;
    protected static string $view = 'filament.pages.kelola-profil-sekolah';

    public function mount(): void
    {
        $this->form->fill(ProfilSekolah::firstOrNew(['id' => 1])->toArray());
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('nama_sekolah')->required(),
                TextInput::make('npsn')->label('NPSN'),
                Textarea::make('alamat')->required()->columnSpanFull(),
                TextInput::make('kode_pos')->label('Kode Pos'),
                TextInput::make('telepon'),
                TextInput::make('email')->email(),
                TextInput::make('website')->url(),
                Textarea::make('visi_misi')->label('Visi & Misi')->rows(5)->columnSpanFull(),
            ])
            ->columns(2)
            ->statePath('data');
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('save')
                ->label('Simpan Perubahan')
                ->action('save'),
        ];
    }
    
    public function save(): void
    {
        ProfilSekolah::updateOrCreate(['id' => 1], $this->form->getState());
        
        Notification::make()->title('Profil berhasil diperbarui')->success()->send();
            
        Cache::forget('school_brand_name');
    }
    
}