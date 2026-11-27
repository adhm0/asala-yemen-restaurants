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
                Section::make('Hero content')
                    ->description('Use the language switcher for Arabic and English. The three headline lines have built-in emphasis styles.')
                    ->schema([
                        Toggle::make('is_active')->label('Show hero')->default(true),
                        TextInput::make('badge_text')->maxLength(150),
                        TextInput::make('headline_line_one')->required()->maxLength(100),
                        TextInput::make('headline_line_two')->maxLength(100),
                        TextInput::make('headline_line_three')->maxLength(100),
                        Textarea::make('description')->maxLength(1000)->rows(3)->columnSpanFull(),
                    ])->columns(2),
                Section::make('Buttons')
                    ->schema([
                        TextInput::make('primary_cta_text')->maxLength(60),
                        self::linkField('primary_cta_url'),
                        TextInput::make('secondary_cta_text')->maxLength(60),
                        self::linkField('secondary_cta_url'),
                    ])->columns(2),
                Section::make('Menu search & popular categories')
                    ->schema([
                        Toggle::make('search_enabled')->default(true),
                        TextInput::make('search_placeholder')->maxLength(150),
                        TextInput::make('search_button_text')->maxLength(40),
                        TextInput::make('popular_label')->maxLength(100),
                        Repeater::make('popularCategorySelections')
                            ->label('Popular categories')
                            ->relationship()
                            ->orderColumn('sort_order')
                            ->schema([
                                Select::make('category_id')
                                    ->label('Category')
                                    ->options(fn () => Category::query()->active()->ordered()->get()->mapWithKeys(fn (Category $category): array => [$category->id => $category->name]))
                                    ->searchable()->required()->distinct()
                                    ->disableOptionsWhenSelectedInSiblingRepeaterItems(),
                            ])
                            ->maxItems(8)->defaultItems(0)->columnSpanFull()
                            ->addActionLabel('Add category'),
                    ])->columns(2),
            ]);
    }

    private static function linkField(string $name): TextInput
    {
        return TextInput::make($name)
            ->maxLength(255)
            ->rules(['regex:~^(?:https?://[^\s]+|/(?!/)[^\s]*|#[^\s]*)$~i'])
            ->helperText('Use an https:// link, a site path such as /menu, or an anchor such as #contact.');
    }
}
