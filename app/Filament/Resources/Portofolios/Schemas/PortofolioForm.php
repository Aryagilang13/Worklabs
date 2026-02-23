<?php

namespace App\Filament\Resources\Portofolios\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class PortofolioForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->live(debounce: 250)
                    ->maxLength(255)
                    ->afterStateUpdated(fn(Set $set, ?string $state) => $set('slug', Str::slug($state))),
                TextInput::make('slug')
                    ->readOnly(),
                Select::make('category_id')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('type')
                    ->options([
                        'web' => 'Web',
                        'video' => 'Video',
                        'design' => 'Design',
                        'photo' => 'Photo'
                    ])
                    ->required(),
                FileUpload::make('thumbnail')
                    ->directory('thumbnail')
                    ->image()
                    ->openable()
                    ->reorderable()
                    ->appendFiles()
                    ->required(),
                Textarea::make('description')
                    ->required()
                    ->columnSpanFull(),
                FileUpload::make('galery')
                    ->directory('thumbnail')
                    ->image()
                    ->openable()
                    ->multiple()
                    ->reorderable()
                    ->appendFiles(),
                TextInput::make('path_url')
                    ->url(),
                Repeater::make('keypoint')
                    ->relationship()
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->columnSpan(2)
                    ])
                    ->reorderable()
                    ->collapsible()
                    ->columns(2)
                    ->addActionLabel('Add Keypoint'),
            ]);
    }
}
