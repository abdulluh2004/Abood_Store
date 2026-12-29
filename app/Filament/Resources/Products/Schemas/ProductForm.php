<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use App\Models\Category;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('category_id')
                    ->label(__('filament.fields.category'))
                    ->options(fn () => Category::all()->mapWithKeys(fn (Category $category): array => [
                        $category->getKey() => $category->getTranslation('name', 'ar').' / '.$category->getTranslation('name', 'en'),
                    ]))
                    ->searchable(),
                TextInput::make('name_ar')
                    ->label(__('filament.fields.name_ar'))
                    ->required()->minLength(3)->maxLength(50),
                TextInput::make('name_en')
                    ->label(__('filament.fields.name_en'))
                    ->required()->minLength(3)->maxLength(50),
                TextInput::make('slug')
                    ->label(__('filament.fields.slug'))
                    ->required()->minLength(2)->maxLength(50)
                    ->unique('products', 'slug', ignoreRecord: true),
                FileUpload::make('image')
                    ->label(__('filament.fields.image'))
                    ->disk('public')
                    ->directory('products')
                    ->image()
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                    ->maxSize(2048)
                    ->required(fn (string $operation): bool => $operation === 'create'),
                Textarea::make('short_description_ar')
                    ->label(__('filament.fields.short_description_ar'))
                    ->required()
                    ->minLength(10)->maxLength(150)
                    ->columnSpanFull(),
                Textarea::make('short_description_en')
                    ->label(__('filament.fields.short_description_en'))
                    ->required()
                    ->minLength(10)->maxLength(150)
                    ->columnSpanFull(),
                Textarea::make('description_ar')
                    ->label(__('filament.fields.description_ar'))
                    ->required()->minLength(10)->maxLength(300)
                    ->columnSpanFull(),
                Textarea::make('description_en')
                    ->label(__('filament.fields.description_en'))
                    ->required()->minLength(10)->maxLength(300)
                    ->columnSpanFull(),
                Toggle::make('is_showing')->label(__('filament.fields.is_showing')),
                Toggle::make('is_popular')->label(__('filament.fields.is_popular')),
                TextInput::make('price')
                    ->label(__('filament.fields.price'))
                    ->required(),
                TextInput::make('selling_price')
                    ->label(__('filament.fields.selling_price'))
                    ->required(),
                TextInput::make('qty')
                    ->label(__('filament.fields.qty'))
                    ->required()->numeric()->integer(),
                TextInput::make('tax')
                    ->label(__('filament.fields.tax'))
                    ->required()->numeric()->integer(),
                TextInput::make('meta_title_ar')
                    ->label(__('filament.fields.meta_title_ar'))
                    ->required()->minLength(3)->maxLength(50),
                TextInput::make('meta_title_en')
                    ->label(__('filament.fields.meta_title_en'))
                    ->required()->minLength(3)->maxLength(50),
                Textarea::make('meta_description_ar')
                    ->label(__('filament.fields.meta_description_ar'))
                    ->required()->minLength(10)->maxLength(300)
                    ->columnSpanFull(),
                Textarea::make('meta_description_en')
                    ->label(__('filament.fields.meta_description_en'))
                    ->required()->minLength(10)->maxLength(300)
                    ->columnSpanFull(),
            ]);
    }
}
