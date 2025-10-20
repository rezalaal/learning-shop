<?php

namespace App\Filament\Resources\Adverties\Pages;

use App\Filament\Resources\Adverties\AdvertiesResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewAdverties extends ViewRecord
{
    protected static string $resource = AdvertiesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
