<?php

namespace App\Filament\Resources\Adverties\Pages;

use App\Filament\Resources\Adverties\AdvertiesResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditAdverties extends EditRecord
{
    protected static string $resource = AdvertiesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
