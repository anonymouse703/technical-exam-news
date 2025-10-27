<?php

namespace App\Filament\Resources\Sources\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;

class SourceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
            ]);
    }
}
