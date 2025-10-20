<?php

namespace App\Filament\Resources\Adverties\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Flex;



class AdvertiesForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Fieldset::make('تبلیغات')
                    ->columns([
                        'default' => 1,
                        'md' => 1,
                        'xl' => 1,
                    ])
                    ->schema([
                        Flex::make([
                            TextInput::make('title')
                                ->required()
                                ->grow(),
                            SpatieMediaLibraryFileUpload::make('image')
                                ->image()
                                ->collection('images')
                                ->conversion(conversion: 'preview')
                        ])->from('md')
                        
                    ])->columnSpanFull()
            ]);
    }
}
