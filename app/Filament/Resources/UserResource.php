<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class UserResource extends Resource
{
    protected static ?string $model = User::class;
    protected static ?string $navigationGroup = 'Pengguna';
    protected static ?string $navigationIcon = 'heroicon-o-shield-check';
    protected static ?string $navigationLabel = 'Akun Pengguna';

    public static function form(Form $form): Form
    {
        return $form->schema([
            \Filament\Forms\Components\TextInput::make('username')->required()->unique(ignoreRecord: true),
            \Filament\Forms\Components\TextInput::make('email')->email()->required()->unique(ignoreRecord: true),
            \Filament\Forms\Components\TextInput::make('password')
                ->password()
                ->dehydrated(fn ($state) => filled($state))
                ->required(fn (string $operation): bool => $operation === 'create'),
            \Filament\Forms\Components\Select::make('role')
                ->options(['admin' => 'Admin', 'siswa' => 'Siswa'])
                ->required(),
            \Filament\Forms\Components\TextInput::make('nama_lengkap')->required(),
            \Filament\Forms\Components\TextInput::make('telepon'),
            \Filament\Forms\Components\Textarea::make('alamat')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            \Filament\Tables\Columns\TextColumn::make('nama_lengkap')->searchable(),
            \Filament\Tables\Columns\TextColumn::make('username')->searchable(),
            \Filament\Tables\Columns\TextColumn::make('role')->badge()
                ->color(fn (string $state): string => match ($state) { 'admin' => 'danger', 'siswa' => 'success' }),
        ])
        ->filters([
            Tables\Filters\SelectFilter::make('role')->options(['admin' => 'Admin', 'siswa' => 'Siswa']),
        ])
        ->actions([Tables\Actions\EditAction::make()])
        ->bulkActions([Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}