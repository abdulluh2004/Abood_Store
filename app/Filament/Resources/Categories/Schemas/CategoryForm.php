<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Toggle;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name_ar')
                    ->label(__('filament.fields.name_ar'))
                    ->required()
                    ->minLength(3)
                    ->maxLength(50),
                TextInput::make('name_en')
                    ->label(__('filament.fields.name_en'))
                    ->required()
                    ->minLength(3)
                    ->maxLength(50),
                TextInput::make('slug')
                    ->label(__('filament.fields.slug'))
                    ->required()
                    ->minLength(2)
                    ->maxLength(50)
                    ->unique('categories', 'slug', ignoreRecord: true),
                Textarea::make('description_ar')
                    ->label(__('filament.fields.description_ar'))
                    ->required()
                    ->minLength(10)
                    ->maxLength(300)
                    ->columnSpanFull(),
                Textarea::make('description_en')
                    ->label(__('filament.fields.description_en'))
                    ->required()
                    ->minLength(10)
                    ->maxLength(300)
                    ->columnSpanFull(),
                FileUpload::make('image')
                    ->label(__('filament.fields.image'))
                    ->disk('public')
                    ->directory('categories')
                    ->image()
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                    ->maxSize(2048)
                    ->required(fn (string $operation): bool => $operation === 'create'),
                Toggle::make('is_showing')->label(__('filament.fields.is_showing')),
                Toggle::make('is_popular')->label(__('filament.fields.is_popular')),
                TextInput::make('meta_title_ar')
                    ->label(__('filament.fields.meta_title_ar'))
                    ->required()
                    ->minLength(3)
                    ->maxLength(30),
                TextInput::make('meta_title_en')
                    ->label(__('filament.fields.meta_title_en'))
                    ->required()
                    ->minLength(3)
                    ->maxLength(30),
                Textarea::make('meta_description_ar')
                    ->label(__('filament.fields.meta_description_ar'))
                    ->required()
                    ->minLength(10)
                    ->maxLength(300)
                    ->columnSpanFull(),
                Textarea::make('meta_description_en')
                    ->label(__('filament.fields.meta_description_en'))
                    ->required()
                    ->minLength(10)
                    ->maxLength(300)
                    ->columnSpanFull(),
            ]);
    }
}
