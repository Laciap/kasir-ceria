<?php

namespace App\Filament\Resources\SubCategories\Pages;

use Filament\Actions\EditAction;
use App\Filament\Resources\SubCategories\SubCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewSubCategory extends ViewRecord
{
    protected static string $resource = SubCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
