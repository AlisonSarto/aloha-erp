<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label(__('products.fields.name'))
                    ->required()
                    ->maxLength(255),
                TextInput::make('code')
                    ->label(__('products.fields.code'))
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                Textarea::make('description')
                    ->label(__('products.fields.description'))
                    ->columnSpanFull(),
                TextInput::make('price')
                    ->label(__('products.fields.price'))
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->step('0.01'),
                Toggle::make('is_active')
                    ->label(__('products.fields.active'))
                    ->default(true)
                    ->required(),
            ]);
    }
}
