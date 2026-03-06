<?php

namespace App\Filament\Resources\Brands\Pages;

use App\Filament\Resources\Brands\BrandsResource;
use App\Models\Brand;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditBrands extends EditRecord
{
    protected static string $resource = BrandsResource::class;


  protected function getActions(): array
    {
        return [
            Action::make('visit_website')
                ->icon(Heroicon::ArrowTopRightOnSquare)
                ->color('gray')
                ->tooltip('Open brand website')
                ->url(fn (Brand $record): ?string => $record->website)
                ->openUrlInNewTab()
                ->hidden(fn (Brand $record): bool => blank($record->website)),
            DeleteAction::make(),
        ];
    }
}
