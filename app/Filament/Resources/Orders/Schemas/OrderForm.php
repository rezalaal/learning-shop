<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('user_id')
                    ->required()
                    ->numeric(),
                TextInput::make('payment_type')
                    ->required(),
                TextInput::make('items_count')
                    ->required()
                    ->numeric(),
                TextInput::make('sum_price')
                    ->required()
                    ->numeric(),
                TextInput::make('status'),
            ]);
    }
}
