<?php

namespace App\Filament\Resources\Products\Tables;

use App\Models\Product;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('id', 'desc')
            ->columns([
                ImageColumn::make('image')
                    ->label('Ảnh')
                    ->getStateUsing(fn (Product $record): string => $record->imageUrl())
                    ->imageWidth(44)
                    ->imageHeight(66),
                TextColumn::make('name')
                    ->label('Mẫu sản phẩm')
                    ->description(fn (Product $record): string => 'SKU: '.$record->sku)
                    ->searchable(['name', 'sku'])
                    ->wrap()
                    ->weight('semibold'),
                TextColumn::make('category.name')
                    ->label('Danh mục')
                    ->badge()
                    ->color('gray'),
                TextColumn::make('price')
                    ->label('Giá sỉ')
                    ->formatStateUsing(fn (Product $record): string => "Từ {$record->minimumOrderQty()}c: ".Product::formatVnd($record->price))
                    ->description(function (Product $record): ?string {
                        $extra = array_slice($record->pricingTiers(), 1);
                        if ($extra === []) {
                            return null;
                        }

                        return implode(' · ', array_map(
                            fn (array $t): string => "{$t['min_qty']}c: ".Product::formatVnd($t['price']),
                            $extra,
                        ));
                    })
                    ->sortable(),
                TextColumn::make('stock')
                    ->label('Kho')
                    ->sortable()
                    ->color(fn (Product $record): string => $record->stock < $record->minimumOrderQty() ? 'danger' : 'success'),
                IconColumn::make('is_active')
                    ->label('Hiện')
                    ->boolean(),
            ])
            ->filters([
                SelectFilter::make('category_id')
                    ->label('Danh mục')
                    ->relationship('category', 'name'),
                TernaryFilter::make('is_active')
                    ->label('Trạng thái hiển thị'),
            ])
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
