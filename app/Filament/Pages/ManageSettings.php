<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use UnitEnum;

class ManageSettings extends Page
{
    protected string $view = 'filament.pages.manage-settings';

    protected static string|UnitEnum|null $navigationGroup = 'System';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-cog-6-tooth';

    public ?array $data = [];

    public static function getNavigationLabel(): string
    {
        return __('filament.pages.manage_settings');
    }

    public static function getNavigationGroup(): string|UnitEnum|null
    {
        return __('filament.groups.system');
    }

    public function getTitle(): string
    {
        return __('filament.pages.manage_settings');
    }

    public function getHeading(): string
    {
        return __('filament.pages.manage_settings');
    }

    public function mount(): void
    {
        $this->form->fill(Setting::pluck('value', 'key')->toArray());
    }

    public function defaultForm(Schema $schema): Schema
    {
        return $schema
            ->statePath('data');
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('site_name')
                ->label(__('filament.fields.site_name'))
                ->required(),
            FileUpload::make('site_logo')
                ->label(__('filament.fields.site_logo'))
                ->disk('public')
                ->directory('settings')
                ->image()
                ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                ->maxSize(2048),
            FileUpload::make('hero_image')
                ->label(__('filament.fields.hero_image'))
                ->disk('public')
                ->directory('settings')
                ->image()
                ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                ->maxSize(2048),
            FileUpload::make('contact_image')
                ->label(__('filament.fields.contact_image'))
                ->disk('public')
                ->directory('settings')
                ->image()
                ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                ->maxSize(2048),
        ]);
    }

    public function save(): void
    {
        $data = $this->form->getState();
        $oldImagePaths = [];

        foreach (['site_logo', 'hero_image', 'contact_image'] as $key) {
            $newPath = $data[$key] ?? null;
            $oldSetting = Setting::where('key', $key)->first();
            $oldPath = $oldSetting?->value;

            if (is_string($newPath) && $newPath !== $oldPath) {
                $oldImagePaths[$key] = $oldPath;
            }

            if ($newPath === null || $newPath === '') {
                unset($data[$key]);
            }
        }

        DB::transaction(function () use ($data): void {
            foreach ($data as $key => $value) {
                Setting::updateOrCreate(
                    ['key' => $key],
                    ['value' => is_array($value) ? json_encode($value) : $value],
                );
            }
        });

        Cache::forget('settings');

        foreach ($oldImagePaths as $oldPath) {
            if ($oldPath && Storage::disk('public')->exists($oldPath)) {
                Storage::disk('public')->delete($oldPath);
            }
        }

        Notification::make()
            ->title(__('filament.notifications.settings_updated'))
            ->success()
            ->send();
    }
}
