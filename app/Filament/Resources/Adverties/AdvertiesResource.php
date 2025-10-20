<?php

namespace App\Filament\Resources\Adverties;

use App\Filament\Resources\Adverties\Pages\CreateAdverties;
use App\Filament\Resources\Adverties\Pages\EditAdverties;
use App\Filament\Resources\Adverties\Pages\ListAdverties;
use App\Filament\Resources\Adverties\Pages\ViewAdverties;
use App\Filament\Resources\Adverties\Schemas\AdvertiesForm;
use App\Filament\Resources\Adverties\Schemas\AdvertiesInfolist;
use App\Filament\Resources\Adverties\Tables\AdvertiesTable;
use App\Models\Adverties;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AdvertiesResource extends Resource
{
    protected static ?string $model = Adverties::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return AdvertiesForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return AdvertiesInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AdvertiesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAdverties::route('/'),
            'create' => CreateAdverties::route('/create'),
            'view' => ViewAdverties::route('/{record}'),
            'edit' => EditAdverties::route('/{record}/edit'),
        ];
    }
}
