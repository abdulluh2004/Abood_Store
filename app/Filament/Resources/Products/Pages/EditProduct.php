<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Storage;

class EditProduct extends EditRecord
{
    protected static string $resource = ProductResource::class;

    private ?string $previousImagePath = null;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['name_ar'] = $this->record->getTranslation('name', 'ar');
        $data['name_en'] = $this->record->getTranslation('name', 'en');
        $data['short_description_ar'] = $this->record->getTranslation('short_description', 'ar');
        $data['short_description_en'] = $this->record->getTranslation('short_description', 'en');
        $data['description_ar'] = $this->record->getTranslation('description', 'ar');
        $data['description_en'] = $this->record->getTranslation('description', 'en');
        $data['meta_title_ar'] = $this->record->getTranslation('meta_title', 'ar');
        $data['meta_title_en'] = $this->record->getTranslation('meta_title', 'en');
        $data['meta_description_ar'] = $this->record->getTranslation('meta_description', 'ar');
        $data['meta_description_en'] = $this->record->getTranslation('meta_description', 'en');

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $this->previousImagePath = $this->record->image;
        $data['name'] = ['ar' => $data['name_ar'], 'en' => $data['name_en']];
        $data['short_description'] = [
            'ar' => $data['short_description_ar'],
            'en' => $data['short_description_en'],
        ];
        $data['description'] = [
            'ar' => $data['description_ar'],
            'en' => $data['description_en'],
        ];
        $data['meta_title'] = ['ar' => $data['meta_title_ar'], 'en' => $data['meta_title_en']];
        $data['meta_description'] = [
            'ar' => $data['meta_description_ar'],
            'en' => $data['meta_description_en'],
        ];

        unset(
            $data['name_ar'], $data['name_en'],
            $data['short_description_ar'], $data['short_description_en'],
            $data['description_ar'], $data['description_en'],
            $data['meta_title_ar'], $data['meta_title_en'],
            $data['meta_description_ar'], $data['meta_description_en'],
        );

        $data['is_showing'] = $data['is_showing'] ? '1' : '0';
        $data['is_popular'] = $data['is_popular'] ? '1' : '0';

        return $data;
    }

    protected function afterSave(): void
    {
        $newImagePath = $this->record->image;

        if (
            $this->previousImagePath &&
            $newImagePath !== $this->previousImagePath &&
            Storage::disk('public')->exists($this->previousImagePath)
        ) {
            Storage::disk('public')->delete($this->previousImagePath);
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
