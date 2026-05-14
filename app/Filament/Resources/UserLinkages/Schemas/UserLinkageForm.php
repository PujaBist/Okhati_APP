<?php

namespace App\Filament\Resources\UserLinkages\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class UserLinkageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('master_id')
                    ->required()
                    ->numeric(),
                TextInput::make('slave_id')
                    ->required()
                    ->numeric(),
                TextInput::make('relation_type')
                    ->default(null),
                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
