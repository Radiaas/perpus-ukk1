<?php

namespace App\Livewire;

use Filament\Pages\Auth\Register as BaseRegister; use Filament\Forms\Components\TextInput; use Filament\Forms\Form;

class CustomRegister extends BaseRegister {
    public function form(Form $form): Form {
        return $form->schema([
            TextInput::make('username')->required()->unique('users', 'username'),
            TextInput::make('nama_lengkap')->label('Nama Lengkap')->required(),
            $this->getEmailFormComponent(), $this->getPasswordFormComponent(), $this->getPasswordConfirmationFormComponent(),
        ]);
    }
}