<?php

namespace App\Filament\Resources\Branches\Schemas;

use App\Enums\BranchPhoneType;
use App\Models\Restaurant;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class BranchForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('معلومات عامة')
                    ->schema([
                        Select::make('restaurant_id')
                            ->label('المطعم')
                            ->options(
                                fn () => Restaurant::query()
                                    ->orderBy('id')
                                    ->get()
                                    ->mapWithKeys(fn (Restaurant $restaurant) => [$restaurant->id => $restaurant->name]),
                            )
                            ->default(fn () => Restaurant::query()->value('id'))
                            ->required(),
                        TextInput::make('name')
                            ->label('اسم الفرع')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('slug')
                            ->label('المعرف (Slug)')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('address_text')
                            ->label('العنوان')
                            ->required(),
                        TextInput::make('city')
                            ->label('المدينة')
                            ->required(),
                        TextInput::make('latitude')
                            ->label('خط العرض')
                            ->numeric()
                            ->required()
                            ->step('any'),
                        TextInput::make('longitude')
                            ->label('خط الطول')
                            ->numeric()
                            ->required()
                            ->step('any'),
                        TextInput::make('google_maps_url')
                            ->label('رابط خرائط جوجل')
                            ->url()
                            ->columnSpanFull(),
                        Toggle::make('is_main')
                            ->label('الفرع الرئيسي')
                            ->helperText('تفعيل هذا الخيار سيلغي صفة الرئيسي عن باقي الفروع.'),
                        Toggle::make('is_active')
                            ->label('نشط')
                            ->default(true),
                        TextInput::make('sort_order')
                            ->label('الترتيب')
                            ->numeric()
                            ->default(0),
                    ])
                    ->columns(2),

                Section::make('أرقام التواصل')
                    ->schema([
                        Repeater::make('phones')
                            ->relationship('phones')
                            ->label('أرقام الهاتف')
                            ->schema([
                                TextInput::make('phone_number')
                                    ->label('رقم الهاتف')
                                    ->required()
                                    ->maxLength(30),
                                Select::make('type')
                                    ->label('النوع')
                                    ->options(BranchPhoneType::class)
                                    ->default(BranchPhoneType::Mobile),
                                Toggle::make('is_primary')
                                    ->label('رئيسي'),
                                TextInput::make('sort_order')
                                    ->label('الترتيب')
                                    ->numeric()
                                    ->default(0),
                            ])
                            ->columns(4)
                            ->defaultItems(0)
                            ->addActionLabel('إضافة رقم'),
                    ]),

                Section::make('ساعات العمل')
                    ->schema([
                        Repeater::make('workingHours')
                            ->relationship('workingHours')
                            ->label('الفترات')
                            ->schema([
                                Select::make('day_of_week')
                                    ->label('اليوم')
                                    ->options([
                                        0 => 'الأحد',
                                        1 => 'الإثنين',
                                        2 => 'الثلاثاء',
                                        3 => 'الأربعاء',
                                        4 => 'الخميس',
                                        5 => 'الجمعة',
                                        6 => 'السبت',
                                    ])
                                    ->required(),
                                TextInput::make('shift_number')
                                    ->label('رقم الفترة')
                                    ->numeric()
                                    ->minValue(1)
                                    ->default(1)
                                    ->required(),
                                TimePicker::make('opening_time')
                                    ->label('وقت الفتح')
                                    ->seconds(false),
                                TimePicker::make('closing_time')
                                    ->label('وقت الإغلاق')
                                    ->seconds(false)
                                    ->helperText('إذا كان قبل وقت الفتح فهذا يعني أن الدوام يمتد بعد منتصف الليل.'),
                                Toggle::make('is_closed')
                                    ->label('مغلق طوال اليوم'),
                            ])
                            ->columns(3)
                            ->defaultItems(0)
                            ->addActionLabel('إضافة فترة')
                            ->collapsible(),
                    ]),
            ]);
    }
}
