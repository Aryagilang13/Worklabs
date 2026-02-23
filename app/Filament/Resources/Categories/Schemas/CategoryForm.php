<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->afterStateUpdated(fn(Set $set, ?string $state) => $set('slug', Str::slug($state)))
                    ->live(debounce: 250)
                    ->maxLength(255)
                    ->required(),
                TextInput::make('slug')
                    ->readOnly(),
                FileUpload::make('icon')
                    ->directory('categories')
                    ->image()
                    ->openable()
                    ->appendFiles(),
            ]);
    }
}
