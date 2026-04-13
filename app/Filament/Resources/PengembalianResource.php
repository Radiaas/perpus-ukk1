<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PengembalianResource\Pages;
use App\Models\Pengembalian;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PengembalianResource extends Resource
{
    protected static ?string $model = Pengembalian::class;
    protected static ?string $navigationGroup = 'Transaksi';
    protected static ?string $navigationIcon = 'heroicon-o-arrow-path-rounded-square';

    public static function form(Form $form): Form
    {
        return $form->schema([
            \Filament\Forms\Components\Select::make('peminjaman_id')
                ->relationship('peminjaman', 'kode_peminjaman')->required()->label('Kode Peminjaman'),
            \Filament\Forms\Components\Hidden::make('admin_id')->default(auth()->id()),
            \Filament\Forms\Components\DatePicker::make('tanggal_kembali_aktual')->default(now())->required(),
            \Filament\Forms\Components\TextInput::make('keterlambatan')->numeric()->default(0)->label('Keterlambatan (Hari)'),
            \Filament\Forms\Components\TextInput::make('denda_dibayar')->numeric()->default(0)->prefix('Rp'),
            \Filament\Forms\Components\Select::make('kondisi_buku')
                ->options(['baik' => 'Baik', 'rusak' => 'Rusak', 'hilang' => 'Hilang'])->required(),
            \Filament\Forms\Components\Textarea::make('catatan')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            \Filament\Tables\Columns\TextColumn::make('peminjaman.kode_peminjaman')->label('Kode Peminjaman'),
            \Filament\Tables\Columns\TextColumn::make('tanggal_kembali_aktual')->date()->label('Tanggal Kembali'),
            \Filament\Tables\Columns\TextColumn::make('kondisi_buku')->badge(),
            \Filament\Tables\Columns\TextColumn::make('denda_dibayar')->money('idr')->label('Denda Dibayar'),
        ])
        ->filters([
            Tables\Filters\SelectFilter::make('kondisi_buku')->options(['baik' => 'Baik', 'rusak' => 'Rusak', 'hilang' => 'Hilang']),
        ])
        ->actions([Tables\Actions\EditAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPengembalians::route('/'),
            'create' => Pages\CreatePengembalian::route('/create'),
            'edit' => Pages\EditPengembalian::route('/{record}/edit'),
        ];
    }
}