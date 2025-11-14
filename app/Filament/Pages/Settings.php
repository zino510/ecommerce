<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;

class Settings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static ?string $navigationLabel = 'Pengaturan';
    protected static ?string $navigationGroup = 'Sistem';
    protected static ?int $navigationSort = 2;
    protected static string $view = 'filament.pages.settings';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'app_name' => config('app.name'),
            'app_url' => config('app.url'),
            'mail_from' => config('mail.from.address'),
            'items_per_page' => 15,
            'currency' => 'IDR',
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Pengaturan Aplikasi')
                    ->schema([
                        Forms\Components\TextInput::make('app_name')
                            ->label('Nama Aplikasi')
                            ->required(),

                        Forms\Components\TextInput::make('app_url')
                            ->label('URL Aplikasi')
                            ->url()
                            ->required(),

                        Forms\Components\TextInput::make('mail_from')
                            ->label('Email Pengirim')
                            ->email()
                            ->required(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Pengaturan Tampilan')
                    ->schema([
                        Forms\Components\Select::make('items_per_page')
                            ->label('Item Per Halaman')
                            ->options([
                                10 => '10',
                                15 => '15',
                                20 => '20',
                                50 => '50',
                            ])
                            ->required(),

                        Forms\Components\Select::make('currency')
                            ->label('Mata Uang')
                            ->options([
                                'IDR' => 'IDR (Rupiah)',
                                'USD' => 'USD (Dollar)',
                                'SGD' => 'SGD (Singapore Dollar)',
                            ])
                            ->required(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Pengaturan Email')
                    ->schema([
                        Forms\Components\Select::make('mail_mailer')
                            ->label('Mail Driver')
                            ->options([
                                'smtp' => 'SMTP',
                                'log' => 'Log',
                                'array' => 'Array',
                            ])
                            ->required(),

                        Forms\Components\TextInput::make('mail_host')
                            ->label('Mail Host')
                            ->required(),

                        Forms\Components\TextInput::make('mail_port')
                            ->label('Mail Port')
                            ->numeric()
                            ->required(),
                    ])
                    ->columns(2),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        // Save settings logic here
        $this->notify('success', 'Pengaturan berhasil disimpan');
    }
}
