<?php

namespace App\Filament\Pharmacist\Resources\Generics\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class GenericForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                Textarea::make('uses')
                    ->default(null)
                    ->columnSpanFull(),
                Textarea::make('benefits')
                    ->default(null)
                    ->columnSpanFull(),
                Textarea::make('side_effects')
                    ->default(null)
                    ->columnSpanFull(),
                Toggle::make('habit_forming')
                    ->required(),
                TextInput::make('dosage_form')
                    ->default(null),
                Textarea::make('how_it_works')
                    ->default(null)
                    ->columnSpanFull(),
                FileUpload::make('image')
                    ->image(),
            ]);
    }
}
