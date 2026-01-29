<?php

namespace App\Filament\Resources\BoardingHouses;

use App\Models\BoardingHouse;
use App\Filament\Resources\BoardingHouses\Pages\ListBoardingHouses;
use App\Filament\Resources\BoardingHouses\Pages\CreateBoardingHouse;
use App\Filament\Resources\BoardingHouses\Pages\EditBoardingHouse;
use App\Filament\Resources\BoardingHouses\Schemas\BoardingHouseForm;
use App\Filament\Resources\BoardingHouses\Tables\BoardingHousesTable;
use UnitEnum;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class BoardingHouseResource extends Resource
{
    protected static ?string $model = BoardingHouse::class;

    // ✅ Menu Settings
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-home';
    protected static string|UnitEnum|null $navigationGroup = 'Boarding House Management';
    protected static ?string $navigationLabel = 'Boarding Houses';
    protected static ?int $navigationSort = 1;

    // ✅ Form (Create & Edit)
    public static function form(Schema $schema): Schema
    {
        return BoardingHouseForm::configure($schema);
    }

    // ✅ Table (List)
    public static function table(Table $table): Table
    {
        return BoardingHousesTable::configure($table);
    }

    // ✅ Pages
    public static function getPages(): array
    {
        return [
            'index'  => ListBoardingHouses::route('/'),
            'create' => CreateBoardingHouse::route('/create'),
            'edit'   => EditBoardingHouse::route('/{record}/edit'),
        ];
    }
}
