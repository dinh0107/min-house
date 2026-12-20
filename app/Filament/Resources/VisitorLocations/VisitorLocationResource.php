<?php

namespace App\Filament\Resources\VisitorLocations;

use App\Filament\Resources\VisitorLocations\Pages\ListVisitorLocations;
use App\Filament\Resources\VisitorLocations\Tables\VisitorLocationsTable;
use App\Models\VisitorLocation;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class VisitorLocationResource extends Resource
{
    protected static ?string $model = VisitorLocation::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMapPin;

    protected static ?string $navigationLabel = 'Vị trí khách truy cập';

    protected static ?string $modelLabel = 'Vị trí truy cập';

    protected static ?string $pluralModelLabel = 'Vị trí khách truy cập';

    protected static ?int $navigationSort = 5;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return VisitorLocationsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListVisitorLocations::route('/'),
        ];
    }
}
