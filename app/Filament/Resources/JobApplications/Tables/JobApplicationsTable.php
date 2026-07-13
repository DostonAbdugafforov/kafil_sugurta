<?php

namespace App\Filament\Resources\JobApplications\Tables;

use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class JobApplicationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                IconColumn::make('is_read')
                    ->label('')
                    ->boolean()
                    ->trueIcon('heroicon-o-envelope-open')
                    ->falseIcon('heroicon-o-envelope')
                    ->trueColor('gray')
                    ->falseColor('danger'),

                TextColumn::make('full_name')
                    ->label('Ism-familiya')
                    ->searchable()
                    ->weight('bold'),

                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->copyable(),

                TextColumn::make('phone')
                    ->label('Telefon'),

                TextColumn::make('position')
                    ->label('Lavozim')
                    ->searchable(),

                TextColumn::make('created_at')
                    ->label('Yuborilgan sana')
                    ->dateTime('d.m.Y H:i')
                    ->sortable(),
            ])
            ->filters([
                TernaryFilter::make('is_read')
                    ->label('Holati')
                    ->placeholder("Barchasi")
                    ->trueLabel("Ko'rib chiqilgan")
                    ->falseLabel('Yangi'),
            ])
            ->recordActions([
                Action::make('download')
                    ->label('Yuklab olish')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->url(fn ($record) => $record->resume_url)
                    ->openUrlInNewTab(),


                DeleteAction::make(),
            ]);
    }
}