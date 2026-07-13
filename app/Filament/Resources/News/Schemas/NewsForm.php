<?php

namespace App\Filament\Resources\News\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class NewsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextInput::make('title')
                    ->label('Sarlavha')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(function ($state, $set) {
                        $set('slug', Str::slug($state));
                    }),

                TextInput::make('slug')
                    ->label('Slug')
                    ->required(),

                TextInput::make('icon')
                    ->label('Ikonka')
                    ->default('fa-newspaper'),

                FileUpload::make('image')
                    ->label('Rasm')
                    ->image()
                    ->disk('public')
                    ->directory('news')
                    ->visibility('public')
                    ->required(),

                Textarea::make('excerpt')
                    ->label('Qisqa matn')
                    ->required()
                    ->columnSpanFull(),

                RichEditor::make('body')
                    ->label('To‘liq matn')
                    ->required()
                    ->columnSpanFull(),

                DatePicker::make('published_at')
                    ->label('Chop etilgan sana')
                    ->required(),

            ]);
    }
}