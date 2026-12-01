<?php

namespace App\Filament\Resources\HeroSettings\Schemas;

use App\Models\Category;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class HeroSettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('محتوى الواجهة الرئيسية')
                    ->description('الأسطر الثلاثة للعنوان الرئيسي تحمل تنسيقات إبراز مدمجة.')
                    ->schema([
                        Toggle::make('is_active')->label('إظهار الواجهة')->default(true),
                        TextInput::make('badge_text')->label('نص الشارة')->maxLength(150),
                        TextInput::make('headline_line_one')->label('السطر الأول من العنوان')->required()->maxLength(100),
                        TextInput::make('headline_line_two')->label('السطر الثاني من العنوان')->maxLength(100),
                        TextInput::make('headline_line_three')->label('السطر الثالث من العنوان')->maxLength(100),
                        Textarea::make('description')->label('الوصف')->maxLength(1000)->rows(3)->columnSpanFull(),
                    ])->columns(2),
                Section::make('الأزرار')
                    ->schema([
                        TextInput::make('primary_cta_text')->label('نص الزر الرئيسي')->maxLength(60),
                        self::linkField('primary_cta_url', 'رابط الزر الرئيسي'),
                        TextInput::make('secondary_cta_text')->label('نص الزر الثانوي')->maxLength(60),
                        self::linkField('secondary_cta_url', 'رابط الزر الثانوي'),
                    ])->columns(2),
                Section::make('بحث القائمة والأقسام الشائعة')
                    ->schema([
                        Toggle::make('search_enabled')->label('تفعيل البحث')->default(true),
                        TextInput::make('search_placeholder')->label('نص حقل البحث')->maxLength(150),
                        TextInput::make('search_button_text')->label('نص زر البحث')->maxLength(40),
                        TextInput::make('popular_label')->label('عنوان الأقسام الشائعة')->maxLength(100),
                        Repeater::make('popularCategorySelections')
                            ->label('الأقسام الشائعة')
                            ->relationship()
                            ->orderColumn('sort_order')
                            ->schema([
                                Select::make('category_id')
                                    ->label('القسم')
                                    ->options(fn () => Category::query()->active()->ordered()->get()->mapWithKeys(fn (Category $category): array => [$category->id => $category->name]))
                                    ->searchable()->required()->distinct()
                                    ->disableOptionsWhenSelectedInSiblingRepeaterItems(),
                            ])
                            ->maxItems(8)->defaultItems(0)->columnSpanFull()
                            ->addActionLabel('إضافة قسم'),
                    ])->columns(2),
            ]);
    }

    private static function linkField(string $name, string $label): TextInput
    {
        return TextInput::make($name)
            ->label($label)
            ->maxLength(255)
            ->rules(['regex:~^(?:https?://[^\s]+|/(?!/)[^\s]*|#[^\s]*)$~i'])
            ->helperText('استخدم رابط https:// أو مساراً داخل الموقع مثل /menu أو مرساة مثل #contact.');
    }
}
