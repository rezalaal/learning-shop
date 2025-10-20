<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Models\Category;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('category_id')
                    ->label('دسته بندی')
                    ->options(Category::query()->pluck('title', 'id'))
                    ->searchable(),
                TextInput::make('title')
                    ->label('عنوان محصول')
                    ->required(),
                TextInput::make('price')
                    ->label('قیمت محصول')
                    ->numeric(),
                TextInput::make('description')
                    ->label('توضیحات محصول')
                    ->required(),
                SpatieMediaLibraryFileUpload::make('image')
                    ->image()
                    ->collection('images')
                    ->conversion(conversion: 'preview')
            ]);
    }
}
