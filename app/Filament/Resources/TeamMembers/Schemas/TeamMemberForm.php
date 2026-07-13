<?php

namespace App\Filament\Resources\TeamMembers\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TeamMemberForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextInput::make('name')
                    ->label('F.I.Sh.')
                    ->required(),

                TextInput::make('role')
                    ->label('Lavozimi')
                    ->required(),

                TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->required(),

                FileUpload::make('photo')
                    ->label('Rasm (ixtiyoriy)')
                    ->image()
                    ->disk('public')
                    ->directory('team')
                    ->visibility('public')
                    ->helperText("Rasm yuklanmasa, ismning bosh harflari (masalan \"DA\") ko'rsatiladi."),

                TextInput::make('order')
                    ->label("Tartib raqami")
                    ->numeric()
                    ->default(0)
                    ->helperText('Kichik raqam — sahifada yuqoriroqda chiqadi.'),

            ]);
    }
}