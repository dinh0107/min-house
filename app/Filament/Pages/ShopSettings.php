<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

/**
 * @property-read Schema $form
 */
class ShopSettings extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static ?string $navigationLabel = 'Nội dung Website & Zalo';

    protected static ?string $title = 'Chỉnh sửa toàn bộ nội dung Website';

    protected static ?int $navigationSort = 4;

    /**
     * @var array<string, mixed>|null
     */
    public ?array $data = [];

    public function mount(): void
    {
        $settings = Setting::resolved();
        $settings['min_order_qty'] = (int) ($settings['min_order_qty'] ?? 10);
        $settings['min_order_amount'] = (int) ($settings['min_order_amount'] ?? 2000000);

        $this->form->fill($settings);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('WebsiteContentTabs')
                    ->columnSpanFull()
                    ->tabs([
                        Tab::make('Thương hiệu & Zalo')
                            ->icon(Heroicon::OutlinedChatBubbleLeftRight)
                            ->schema([
                                Section::make('Thông tin chung & Header')
                                    ->columns(2)
                                    ->schema([
                                        TextInput::make('site_name')
                                            ->label('Tên shop')
                                            ->required()
                                            ->maxLength(120),
                                        TextInput::make('brand_badge')
                                            ->label('Nhãn nhỏ cạnh tên shop')
                                            ->maxLength(40)
                                            ->placeholder('Sỉ Only'),
                                        TextInput::make('site_tagline')
                                            ->label('Khẩu hiệu (Tagline / Tiêu đề tab)')
                                            ->maxLength(200)
                                            ->columnSpanFull(),
                                        TextInput::make('announce_text')
                                            ->label('Thanh thông báo trên cùng')
                                            ->maxLength(220)
                                            ->columnSpanFull(),
                                    ]),

                                Section::make('Kênh Zalo chốt đơn sỉ & Định mức')
                                    ->columns(2)
                                    ->schema([
                                        TextInput::make('zalo_phone')
                                            ->label('Số Zalo nhận đơn sỉ')
                                            ->required()
                                            ->maxLength(30)
                                            ->helperText('Tự động tạo link https://zalo.me/{số}.'),
                                        TextInput::make('zalo_url')
                                            ->label('Link Zalo OA / Nhóm sỉ tuỳ chỉnh (không bắt buộc)')
                                            ->url()
                                            ->maxLength(255)
                                            ->placeholder('https://zalo.me/g/...'),
                                        TextInput::make('min_order_qty')
                                            ->label('Tổng SL tối thiểu / đơn sỉ')
                                            ->numeric()
                                            ->required()
                                            ->minValue(2)
                                            ->suffix('cái'),
                                        TextInput::make('min_order_amount')
                                            ->label('Hoặc tổng giá trị tối thiểu')
                                            ->numeric()
                                            ->required()
                                            ->minValue(0)
                                            ->suffix('₫'),
                                    ]),
                            ]),

                        Tab::make('Trang chủ & Hero')
                            ->icon(Heroicon::OutlinedHome)
                            ->schema([
                                Section::make('Khối giới thiệu đầu trang (Hero)')
                                    ->columns(2)
                                    ->schema([
                                        TextInput::make('hero_eyebrow')
                                            ->label('Dòng nhãn nhỏ trên tiêu đề')
                                            ->maxLength(100),
                                        TextInput::make('hero_title')
                                            ->label('Tiêu đề lớn (H1)')
                                            ->required()
                                            ->maxLength(180),
                                        Textarea::make('hero_subtitle')
                                            ->label('Đoạn mô tả Hero')
                                            ->rows(2)
                                            ->maxLength(400)
                                            ->columnSpanFull(),
                                        TextInput::make('hero_cta_primary')
                                            ->label('Chữ nút chính (Xem mẫu)')
                                            ->maxLength(60),
                                        TextInput::make('hero_cta_zalo')
                                            ->label('Chữ nút Zalo Hero')
                                            ->maxLength(60),
                                        FileUpload::make('hero_image')
                                            ->label('Ảnh Lookbook Hero')
                                            ->image()
                                            ->disk(fn (): string => (string) config('filesystems.media_disk', 'public_root'))
                                            ->visibility('public')
                                            ->directory('uploads/banners')
                                            ->maxSize(3072)
                                            ->columnSpanFull(),
                                        Repeater::make('hero_metrics')
                                            ->label('3 chỉ số nổi bật dưới nút Hero')
                                            ->addActionLabel('+ Thêm chỉ số')
                                            ->columns(2)
                                            ->maxItems(3)
                                            ->columnSpanFull()
                                            ->schema([
                                                TextInput::make('title')->label('Con số / Tiêu đề')->required()->maxLength(40),
                                                TextInput::make('subtitle')->label('Mô tả ngắn')->required()->maxLength(60),
                                            ]),
                                    ]),

                                Section::make('Tiêu đề các mục trên Trang chủ')
                                    ->columns(2)
                                    ->schema([
                                        TextInput::make('cat_eyebrow')->label('Nhãn nhỏ mục Danh mục')->maxLength(80),
                                        TextInput::make('cat_heading')->label('Tiêu đề mục Danh mục')->maxLength(120),
                                        TextInput::make('catalog_eyebrow')->label('Nhãn nhỏ mục Bảng mẫu')->maxLength(80),
                                        TextInput::make('catalog_heading')->label('Tiêu đề mục Bảng mẫu')->maxLength(120),
                                        TextInput::make('card_zalo_label')->label('Chữ nút Zalo trên mỗi thẻ sản phẩm')->maxLength(60),
                                    ]),
                            ]),

                        Tab::make('Quy trình nhập sỉ')
                            ->icon(Heroicon::OutlinedQueueList)
                            ->schema([
                                Section::make('Khối xanh rêu giới thiệu quy trình sỉ')
                                    ->columns(2)
                                    ->schema([
                                        TextInput::make('manifesto_title')->label('Nhãn nhỏ (Eyebrow)')->maxLength(180),
                                        TextInput::make('b2b_heading')->label('Tiêu đề khối quy trình')->maxLength(180),
                                        Textarea::make('manifesto_subtitle')->label('Mô tả ngắn')->rows(2)->maxLength(350)->columnSpanFull(),
                                        TextInput::make('b2b_cta_label')->label('Chữ nút Zalo trong khối')->maxLength(80),
                                        Repeater::make('b2b_steps')
                                            ->label('Các bước đặt sỉ (01, 02, 03...)')
                                            ->addActionLabel('+ Thêm bước')
                                            ->columns(3)
                                            ->columnSpanFull()
                                            ->schema([
                                                TextInput::make('num')->label('Số bước')->required()->maxLength(10)->placeholder('01'),
                                                TextInput::make('title')->label('Tiêu đề bước')->required()->maxLength(100),
                                                TextInput::make('desc')->label('Nội dung mô tả')->required()->maxLength(220),
                                            ]),
                                    ]),
                            ]),

                        Tab::make('Trang chi tiết & Bảng Size')
                            ->icon(Heroicon::OutlinedDocumentText)
                            ->schema([
                                Section::make('Nội dung trang chi tiết sản phẩm')
                                    ->columns(2)
                                    ->schema([
                                        TextInput::make('pdp_zalo_label')->label('Chữ nút Zalo chính')->maxLength(80),
                                        TextInput::make('pdp_return_note')->label('Ghi chú đổi trả lỗi')->maxLength(120),
                                        TextInput::make('pdp_specs_eyebrow')->label('Nhãn nhỏ phần Quy cách')->maxLength(80),
                                        TextInput::make('pdp_specs_heading')->label('Tiêu đề phần Quy cách')->maxLength(120),
                                        Textarea::make('pdp_policy_lines')
                                            ->label('Danh sách quy định đóng sỉ & vận chuyển (mỗi dòng 1 ý)')
                                            ->rows(4)
                                            ->columnSpanFull(),
                                        TextInput::make('related_eyebrow')->label('Nhãn nhỏ mục Mẫu cùng danh mục')->maxLength(80),
                                        TextInput::make('related_heading')->label('Tiêu đề mục Mẫu cùng danh mục')->maxLength(120),
                                    ]),

                                Section::make('Bảng thông số Size')
                                    ->columns(2)
                                    ->schema([
                                        TextInput::make('size_chart_eyebrow')->label('Nhãn nhỏ bảng Size')->maxLength(80),
                                        TextInput::make('size_chart_heading')->label('Tiêu đề bảng Size')->maxLength(120),
                                        Repeater::make('size_chart')
                                            ->label('Các dòng Size (S, M, L, XL...)')
                                            ->addActionLabel('+ Thêm dòng Size')
                                            ->columns(5)
                                            ->columnSpanFull()
                                            ->schema([
                                                TextInput::make('size')->label('Size')->required()->maxLength(20),
                                                TextInput::make('weight')->label('Cân nặng (kg)')->required()->maxLength(30),
                                                TextInput::make('bust')->label('Ngực (cm)')->required()->maxLength(30),
                                                TextInput::make('waist')->label('Eo (cm)')->required()->maxLength(30),
                                                TextInput::make('hip')->label('Mông (cm)')->required()->maxLength(30),
                                            ]),
                                    ]),
                            ]),

                        Tab::make('Chân trang (Footer)')
                            ->icon(Heroicon::OutlinedBars3BottomLeft)
                            ->schema([
                                Section::make('Nội dung Footer')
                                    ->columns(2)
                                    ->schema([
                                        Textarea::make('footer_about')
                                            ->label('Đoạn giới thiệu / cam kết bán sỉ ở Footer')
                                            ->rows(3)
                                            ->maxLength(400)
                                            ->columnSpanFull(),
                                        TextInput::make('footer_cat_heading')->label('Tiêu đề cột Danh mục')->maxLength(80),
                                        TextInput::make('footer_policy_heading')->label('Tiêu đề cột Chính sách sỉ')->maxLength(80),
                                        Textarea::make('footer_policy_lines')
                                            ->label('Các dòng Chính sách lấy sỉ ở Footer (mỗi dòng 1 ý)')
                                            ->rows(4)
                                            ->columnSpanFull(),
                                        TextInput::make('footer_copyright')
                                            ->label('Dòng bản quyền cuối trang')
                                            ->maxLength(200)
                                            ->columnSpanFull(),
                                    ]),
                            ]),
                    ]),
            ])
            ->statePath('data');
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                Form::make([EmbeddedSchema::make('form')])
                    ->id('shop-settings-form')
                    ->livewireSubmitHandler('save')
                    ->footer([
                        Actions::make([
                            Action::make('save')
                                ->label('Lưu toàn bộ nội dung')
                                ->submit('save'),
                        ]),
                    ]),
            ]);
    }

    public function save(): void
    {
        $state = $this->form->getState();
        $state['hotline'] = (string) ($state['zalo_phone'] ?? '');
        $state['min_order_qty'] = (string) ((int) ($state['min_order_qty'] ?? 10));
        $state['min_order_amount'] = (string) ((int) ($state['min_order_amount'] ?? 2000000));
        $state['hero_image'] = (string) ($state['hero_image'] ?: 'images/fashion/hero-lookbook.jpg');

        Setting::setMany($state);

        Notification::make()
            ->title('Đã lưu toàn bộ nội dung website thành công.')
            ->success()
            ->send();
    }
}
