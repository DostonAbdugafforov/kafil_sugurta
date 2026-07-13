<?php

namespace App\Filament\Resources\JobApplications\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class JobApplicationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextInput::make('full_name')
                    ->label('Ism-familiya')
                    ->disabled(),

                TextInput::make('email')
                    ->label('Email')
                    ->disabled(),

                TextInput::make('phone')
                    ->label('Telefon')
                    ->disabled(),

                TextInput::make('position')
                    ->label('Qiziqtirgan lavozim')
                    ->disabled(),

                Textarea::make('message')
                    ->label("O'zi haqida")
                    ->disabled()
                    ->columnSpanFull(),

                TextInput::make('resume_path')
                    ->label('Rezyume fayli (nomi)')
                    ->disabled()
                    ->helperText('Faylni yuklab olish uchun ro\'yxatdagi "Yuklab olish" tugmasidan foydalaning.'),

                Toggle::make('is_read')
                    ->label("Ko'rib chiqildi"),

            ]);
    }
}