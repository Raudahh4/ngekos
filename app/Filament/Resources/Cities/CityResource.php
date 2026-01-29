<?php

namespace App\Filament\Resources\Cities;

use App\Models\City;
use App\Filament\Resources\Cities\Pages\ListCities;
use App\Filament\Resources\Cities\Pages\CreateCity;
use App\Filament\Resources\Cities\Pages\EditCity;
use App\Filament\Resources\Cities\Schemas\CityForm;
use App\Filament\Resources\Cities\Tables\CitiesTable;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class CityResource extends Resource
{
    protected static ?string $model = City::class;

    // Icon sidebar
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-map-pin';

    // Form Create & Edit
    public static function form(Schema $schema): Schema
    {
        return $schema->schema(
            CityForm::make()
        );
    }

    // Table List
    public static function table(Table $table): Table
    {
        return CitiesTable::configure($table);
    }

    // Routing Pages
    public static function getPages(): array
 {
    return [
        'index'  => ListCities::route('/'),
        'create' => CreateCity::route('/create'),
        'edit'   => EditCity::route('/{record}/edit'),
    ];
  }
}
