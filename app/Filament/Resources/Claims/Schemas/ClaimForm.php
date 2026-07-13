<?php

namespace App\Filament\Resources\Claims\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ClaimForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextInput::make('full_name')
                    ->label("F.I.Sh")
                    ->required(),

                TextInput::make('phone')
                    ->label("Telefon")
                    ->required(),

                TextInput::make('policy_number')
                    ->label("Polis raqami")
                    ->required(),

                DatePicker::make('incident_date')
                    ->label("Voqea sanasi")
                    ->required(),

                TextInput::make('insurance_type')
                    ->label("Sug'urta turi")
                    ->required(),

                Textarea::make('description')
                    ->label("Voqea tavsifi")
                    ->columnSpanFull()
                    ->required(),

                FileUpload::make('attachments')
                    ->label("Fayllar")
                    ->multiple()
                    ->directory('claims')
                    ->disk('public'),

                Toggle::make('is_read')
                    ->label("O'qilgan"),

            ]);
    }
}