<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SiswaResource\Pages;
use App\Models\Siswa;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SiswaResource extends Resource
{
    protected static ?string $model = Siswa::class;
    protected static ?string $navigationGroup = 'Pengguna';
    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';

    public static function form(Form $form): Form
    {
        return $form->schema([
            \Filament\Forms\Components\Select::make('user_id')
                ->relationship('user', 'nama_lengkap')
                ->required()->label('Nama Lengkap (Akun)'),
            \Filament\Forms\Components\TextInput::make('nis')->required()->unique(ignoreRecord: true),
            \Filament\Forms\Components\TextInput::make('kelas')->required(),
            \Filament\Forms\Components\TextInput::make('jurusan'),
            \Filament\Forms\Components\DatePicker::make('tanggal_lahir'),
            \Filament\Forms\Components\Select::make('status')
                ->options(['aktif' => 'Aktif', 'lulus' => 'Lulus', 'keluar' => 'Keluar'])
                ->default('aktif')->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            \Filament\Tables\Columns\TextColumn::make('nis')->searchable(),
            \Filament\Tables\Columns\TextColumn::make('user.nama_lengkap')->label('Nama')->searchable(),
            \Filament\Tables\Columns\TextColumn::make('kelas')->sortable(),
            \Filament\Tables\Columns\TextColumn::make('status')->badge(),
        ])
        ->filters([
            Tables\Filters\SelectFilter::make('status')->options(['aktif' => 'Aktif', 'lulus' => 'Lulus', 'keluar' => 'Keluar']),
        ])
        ->actions([Tables\Actions\EditAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSiswas::route('/'),
            'create' => Pages\CreateSiswa::route('/create'),
            'edit' => Pages\EditSiswa::route('/{record}/edit'),
        ];
    }
}