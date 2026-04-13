<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PeminjamanResource\Pages;
use App\Models\Peminjaman;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PeminjamanResource extends Resource
{
    protected static ?string $model = Peminjaman::class;
    protected static ?string $navigationGroup = 'Transaksi';
    protected static ?string $navigationIcon = 'heroicon-o-arrows-right-left';

    protected static ?string $modelLabel = 'Peminjaman';
    protected static ?string $pluralModelLabel = 'Peminjaman';

    public static function form(Form $form): Form
    {
        return $form->schema([
            \Filament\Forms\Components\TextInput::make('kode_peminjaman')
                ->default('PMJ-' . rand(1000, 9999) . date('dmyHis'))->required()->readonly(),
            \Filament\Forms\Components\Select::make('siswa_id')
                ->relationship('siswa', 'nis')->required()->label('Siswa (NIS)'),
            \Filament\Forms\Components\Select::make('buku_id')
                ->relationship('buku', 'judul')->required()->label('Buku'),
            \Filament\Forms\Components\Hidden::make('admin_id')->default(auth()->id()),
            \Filament\Forms\Components\DatePicker::make('tanggal_pinjam')->default(now())->required(),
            \Filament\Forms\Components\DatePicker::make('batas_pengembalian')->default(now()->addDays(7))->required(),
            \Filament\Forms\Components\Select::make('status')
                ->options(['dipinjam' => 'Dipinjam', 'dikembalikan' => 'Dikembalikan', 'terlambat' => 'Terlambat', 'hilang' => 'Hilang'])
                ->default('dipinjam')->required(),
            \Filament\Forms\Components\TextInput::make('denda')->numeric()->default(0),
            \Filament\Forms\Components\Textarea::make('catatan')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            \Filament\Tables\Columns\TextColumn::make('kode_peminjaman')->searchable(),
            \Filament\Tables\Columns\TextColumn::make('siswa.user.nama_lengkap')->label('Siswa'),
            \Filament\Tables\Columns\TextColumn::make('buku.judul')->label('Buku'),
            \Filament\Tables\Columns\TextColumn::make('status')->badge()
                ->color(fn (string $state): string => match ($state) { 'dipinjam' => 'warning', 'dikembalikan' => 'success', 'terlambat' => 'danger', 'hilang' => 'gray' }),
        ])
        ->filters([
            Tables\Filters\SelectFilter::make('status')->options(['dipinjam' => 'Dipinjam', 'dikembalikan' => 'Dikembalikan', 'terlambat' => 'Terlambat', 'hilang' => 'Hilang']),
        ])
        ->actions([Tables\Actions\EditAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPeminjamen::route('/'),
            'create' => Pages\CreatePeminjaman::route('/create'),
            'edit' => Pages\EditPeminjaman::route('/{record}/edit'),
        ];
    }
}