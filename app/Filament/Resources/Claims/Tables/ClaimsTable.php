<?php

namespace App\Filament\Resources\Claims\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;

class ClaimsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('full_name')
                    ->label("F.I.Sh")
                    ->searchable(),

                TextColumn::make('phone')
                    ->label("Telefon"),

                TextColumn::make('policy_number')
                    ->label("Polis raqami"),

                TextColumn::make('insurance_type')
                    ->label("Sug'urta turi"),

                TextColumn::make('incident_date')
                    ->label("Voqea sanasi")
                    ->date(),

                IconColumn::make('is_read')
                    ->label("O'qilgan")
                    ->boolean(),

                TextColumn::make('created_at')
                    ->label("Yaratilgan")
                    ->dateTime(),

            ])
            ->defaultSort('created_at', 'desc');
    }
}