<?php

namespace App\Filament\Resources\Categories\Pages;

use App\Filament\Resources\Categories\CategoryResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCategory extends CreateRecord
{
    protected static string $resource = CategoryResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['name'] = [
            'ar' => $data['name_ar'],
            'en' => $data['name_en'],
        ];
        $data['description'] = [
            'ar' => $data['description_ar'],
            'en' => $data['description_en'],
        ];
        $data['meta_title'] = [
            'ar' => $data['meta_title_ar'],
            'en' => $data['meta_title_en'],
        ];
        $data['meta_description'] = [
            'ar' => $data['meta_description_ar'],
            'en' => $data['meta_description_en'],
        ];

        unset(
            $data['name_ar'],
            $data['name_en'],
            $data['description_ar'],
            $data['description_en'],
            $data['meta_title_ar'],
            $data['meta_title_en'],
            $data['meta_description_ar'],
            $data['meta_description_en'],
        );

        $data['is_showing'] = $data['is_showing'] ? '1' : '0';
        $data['is_popular'] = $data['is_popular'] ? '1' : '0';

        return $data;
    }
}
