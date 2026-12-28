<?php

namespace App\Filament\Resources\Products\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label(__('products.fields.name'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('code')
                    ->label(__('products.fields.code'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('price')
                    ->label(__('products.fields.price'))
                    ->money('BRL')
                    ->sortable(),
                IconColumn::make('is_active')
                    ->label(__('products.fields.active'))
                    ->boolean(),
            ])
            ->emptyStateHeading(__('products.empty.heading'))
            ->emptyStateDescription(__('products.empty.description'))
            ->filters([
                //
            ])
            ->defaultSort('name')
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
