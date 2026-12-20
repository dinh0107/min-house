<?php

namespace App\Filament\Resources\VisitorLocations\Tables;

use App\Models\VisitorLocation;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class VisitorLocationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('id', 'desc')
            ->columns([
                TextColumn::make('created_at')
                    ->label('Thời gian')
                    ->dateTime('d/m/Y H:i:s')
                    ->sortable(),
                TextColumn::make('address')
                    ->label('Khu vực / Địa chỉ')
                    ->placeholder('Chỉ lưu toạ độ GPS')
                    ->searchable()
                    ->wrap(),
                TextColumn::make('latitude')
                    ->label('Toạ độ (Lat, Lng)')
                    ->formatStateUsing(fn (VisitorLocation $record): string => number_format($record->latitude, 5).', '.number_format($record->longitude, 5))
                    ->description(fn (VisitorLocation $record): ?string => $record->accuracy ? "Sai số ±{$record->accuracy}m" : null),
                TextColumn::make('page_url')
                    ->label('Trang xem')
                    ->limit(35)
                    ->color('gray'),
                TextColumn::make('ip_address')
                    ->label('IP')
                    ->searchable()
                    ->color('gray'),
            ])
            ->recordActions([
                Action::make('maps')
                    ->label('Xem bản đồ')
                    ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                    ->url(fn (VisitorLocation $record): string => $record->mapsUrl(), shouldOpenInNewTab: true),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
