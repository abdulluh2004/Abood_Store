<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use Filament\Resources\Pages\CreateRecord;

class CreateProduct extends CreateRecord
{
    protected static string $resource = ProductResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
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
}
