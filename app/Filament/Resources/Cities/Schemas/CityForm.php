<?php

namespace App\Filament\Resources\Cities\Schemas;

use Filament\Forms;

class CityForm
{
    public static function make(): array
    {
        return [
            Forms\Components\TextInput::make('name')
                ->label('City Name')
                ->required()
                ->maxLength(255),

            Forms\Components\TextInput::make('slug')
                ->label('Slug')
                ->required()
                ->maxLength(255),

            Forms\Components\FileUpload::make('image')
                ->label('City Image')
                ->image()
                ->disk('public')
                ->directory('cities')
                ->visibility('public')
                ->imagePreviewHeight('100')
                ->required(),
        ];
    }
}
