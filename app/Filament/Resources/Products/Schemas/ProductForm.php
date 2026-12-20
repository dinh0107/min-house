<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Support\RawJs;
use Illuminate\Support\Str;

class ProductForm
{
    private static function parseVnd(mixed $value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }
        $digits = preg_replace('/\D+/', '', (string) $value);

        return $digits === '' ? null : (int) $digits;
    }

    private static function formatInputVnd(mixed $value): ?string
    {
        $num = self::parseVnd($value);

        return $num === null ? null : number_format($num, 0, ',', '.');
    }

    public static function configure(Schema $schema): Schema
    {
        $vndMask = RawJs::make("\$money(\$input, ',', '.', 0)");

        return $schema
            ->components([
                Section::make('Thông tin mẫu sỉ')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Tên mẫu sản phẩm')
                            ->required()
                            ->maxLength(180)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug((string) $state))),
                        TextInput::make('sku')
                            ->label('Mã SKU')
                            ->required()
                            ->maxLength(60)
                            ->unique(ignoreRecord: true),
                        Select::make('category_id')
                            ->label('Danh mục sỉ')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload(),
                        TextInput::make('slug')
                            ->label('Đường dẫn (Slug)')
                            ->required()
                            ->maxLength(200)
                            ->unique(ignoreRecord: true),
                        TextInput::make('stock')
                            ->label('Tồn kho sỉ (cái)')
                            ->numeric()
                            ->required()
                            ->default(100)
                            ->minValue(0),
                        TextInput::make('size_range')
                            ->label('Các size có sẵn')
                            ->placeholder('S / M / L hoặc S / M / L / XL hoặc Freesize')
                            ->helperText('Ngăn cách từng size bằng dấu / (hệ thống tự tạo nút chọn size tương ứng ngoài web).')
                            ->maxLength(120),
                        Toggle::make('is_active')
                            ->label('Hiển thị trên website')
                            ->default(true),
                        Toggle::make('is_featured')
                            ->label('Nổi bật (Mẫu sỉ bán chạy #1–#4)')
                            ->default(false),
                    ]),

                Section::make('Giá sỉ & Chiết khấu theo số lượng')
                    ->description('Chỉ cần nhập Giá sỉ cơ bản và Số lượng tối thiểu. Mức giảm giá khi lấy nhiều là tuỳ chọn.')
                    ->columnSpanFull()
                    ->columns(3)
                    ->headerActions([
                        Action::make('autoFillTiers')
                            ->label('Tự tính nhanh (-10% từ 20c, -20% từ 50c)')
                            ->icon(Heroicon::OutlinedSparkles)
                            ->color('gray')
                            ->size('sm')
                            ->action(function (Get $get, Set $set): void {
                                $basePrice = self::parseVnd($get('price')) ?? 0;
                                if ($basePrice <= 0) {
                                    Notification::make()
                                        ->title('Hãy nhập "Giá sỉ cơ bản" trước khi tự tính.')
                                        ->warning()
                                        ->send();

                                    return;
                                }

                                $moq = max(2, (int) ($get('moq') ?: 5));
                                $q2 = max($moq + 15, 20);
                                $q3 = max($q2 + 30, 50);
                                $p2 = (int) (round(($basePrice * 0.90) / 1000) * 1000);
                                $p3 = (int) (round(($basePrice * 0.80) / 1000) * 1000);

                                $set('wholesale_tiers', [
                                    ['min_qty' => $q2, 'price' => self::formatInputVnd($p2)],
                                    ['min_qty' => $q3, 'price' => self::formatInputVnd($p3)],
                                ]);

                                Notification::make()
                                    ->title('Đã tự động điền 2 mức chiết khấu sỉ.')
                                    ->success()
                                    ->send();
                            }),
                    ])
                    ->schema([
                        TextInput::make('price')
                            ->label('Giá sỉ cơ bản')
                            ->required()
                            ->mask($vndMask)
                            ->formatStateUsing(fn ($state) => self::formatInputVnd($state))
                            ->dehydrateStateUsing(fn ($state) => self::parseVnd($state) ?? 0)
                            ->placeholder('295.000')
                            ->suffix('₫ / cái'),

                        TextInput::make('moq')
                            ->label('Lấy tối thiểu')
                            ->numeric()
                            ->required()
                            ->default(5)
                            ->minValue(2)
                            ->suffix('cái'),

                        TextInput::make('compare_price')
                            ->label('Giá lẻ tham khảo (tuỳ chọn)')
                            ->mask($vndMask)
                            ->formatStateUsing(fn ($state) => self::formatInputVnd($state))
                            ->dehydrateStateUsing(fn ($state) => self::parseVnd($state))
                            ->placeholder('650.000')
                            ->suffix('₫ / cái'),

                        Repeater::make('wholesale_tiers')
                            ->label('Giảm giá thêm khi lấy số lượng lớn (tuỳ chọn)')
                            ->addActionLabel('+ Thêm mức giảm giá')
                            ->defaultItems(0)
                            ->reorderable(false)
                            ->columns(2)
                            ->columnSpanFull()
                            ->schema([
                                TextInput::make('min_qty')
                                    ->label('Lấy từ')
                                    ->numeric()
                                    ->required()
                                    ->minValue(3)
                                    ->placeholder('20')
                                    ->suffix('cái trở lên'),
                                TextInput::make('price')
                                    ->label('Giá sỉ giảm còn')
                                    ->required()
                                    ->mask($vndMask)
                                    ->formatStateUsing(fn ($state) => self::formatInputVnd($state))
                                    ->dehydrateStateUsing(fn ($state) => self::parseVnd($state) ?? 0)
                                    ->placeholder('265.000')
                                    ->suffix('₫ / cái'),
                            ]),
                    ]),

                Section::make('Hình ảnh & Mô tả')
                    ->columnSpanFull()
                    ->schema([
                        FileUpload::make('image')
                            ->label('Ảnh sản phẩm tỷ lệ dọc 2:3')
                            ->image()
                            ->disk(fn (): string => (string) config('filesystems.media_disk', 'public_root'))
                            ->visibility('public')
                            ->directory('uploads/products')
                            ->maxSize(2048),
                        TextInput::make('short_description')
                            ->label('Mô tả ngắn')
                            ->maxLength(300),
                        Textarea::make('description')
                            ->label('Mô tả chi tiết & chất liệu vải')
                            ->rows(4),
                    ]),
            ]);
    }
}
