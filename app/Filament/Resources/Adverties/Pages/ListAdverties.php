<?php

namespace App\Filament\Resources\Adverties\Pages;

use App\Filament\Resources\Adverties\AdvertiesResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAdverties extends ListRecords
{
    protected static string $resource = AdvertiesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
