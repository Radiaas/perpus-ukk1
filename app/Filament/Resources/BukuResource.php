<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BukuResource\Pages;
use App\Filament\Resources\BukuResource\RelationManagers;
use App\Models\Buku;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class BukuResource extends Resource
{
    protected static ?string $model = Buku::class;

    protected static ?string $navigationGroup = 'Katalog';
    protected static ?string $navigationIcon = 'heroicon-o-book-open';

    public static function form(Form $form): Form
    {
        return $form->schema([
            \Filament\Forms\Components\TextInput::make('kode_buku')
                ->required()
                ->unique(ignoreRecord: true)
                ->default('BK-' . rand(1000, 9999)), // Otomatis ngisi kode buku
            \Filament\Forms\Components\TextInput::make('judul')->required(),
            \Filament\Forms\Components\TextInput::make('penulis')->required(),
            \Filament\Forms\Components\TextInput::make('penerbit')->required(),
            
            // Ini tahun terbit yang tadi lu pasang
            \Filament\Forms\Components\TextInput::make('tahun_terbit')
                ->numeric()
                ->maxValue((int) date('Y')) 
                ->required(),
                
            \Filament\Forms\Components\Select::make('kategori_id')
                ->relationship('kategori', 'nama_kategori')
                ->required()
                ->label('Kategori'),
            \Filament\Forms\Components\TextInput::make('isbn')->label('ISBN'),
            \Filament\Forms\Components\TextInput::make('jumlah_halaman')->numeric(),
            \Filament\Forms\Components\TextInput::make('stok')->numeric()->default(0)->required(),
            \Filament\Forms\Components\TextInput::make('lokasi_rak'),
            \Filament\Forms\Components\FileUpload::make('cover_image')
                ->image()
                ->directory('covers')
                ->columnSpanFull(),
            \Filament\Forms\Components\Textarea::make('deskripsi')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            // Ini yang bikin data lu muncul di tabel:
            \Filament\Tables\Columns\ImageColumn::make('cover_image')
                ->circular()
                ->label('Cover'),
            \Filament\Tables\Columns\TextColumn::make('kode_buku')
                ->searchable()
                ->label('Kode'),
            \Filament\Tables\Columns\TextColumn::make('judul')
                ->searchable()
                ->sortable(),
            \Filament\Tables\Columns\TextColumn::make('penulis')
                ->searchable(),
            \Filament\Tables\Columns\TextColumn::make('kategori.nama_kategori')
                ->label('Kategori')
                ->sortable(),
            \Filament\Tables\Columns\TextColumn::make('stok')
                ->numeric()
                ->sortable()
                ->badge(),
        ])
        ->filters([
            \Filament\Tables\Filters\SelectFilter::make('kategori_id')
                ->relationship('kategori', 'nama_kategori')
                ->label('Filter Kategori'),
        ])
        ->actions([
            \Filament\Tables\Actions\EditAction::make(),
            \Filament\Tables\Actions\DeleteAction::make(),
        ])
        ->bulkActions([
            \Filament\Tables\Actions\BulkActionGroup::make([
                \Filament\Tables\Actions\DeleteBulkAction::make(),
            ]),
        ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBukus::route('/'),
            'create' => Pages\CreateBuku::route('/create'),
            'edit' => Pages\EditBuku::route('/{record}/edit'),
        ];
    }
}
