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
                Section::make('General')
                    ->schema([
                        Select::make('restaurant_id')
                            ->label('Restaurant')
                            ->options(
                                fn () => Restaurant::query()
                                    ->orderBy('id')
                                    ->get()
                                    ->mapWithKeys(fn (Restaurant $restaurant) => [$restaurant->id => $restaurant->name]),
                            )
                            ->default(fn () => Restaurant::query()->value('id'))
                            ->required(),
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('slug')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('address_text')
                            ->required(),
                        TextInput::make('city')
                            ->required(),
                        TextInput::make('latitude')
                            ->numeric()
                            ->required()
                            ->step('any'),
                        TextInput::make('longitude')
                            ->numeric()
                            ->required()
                            ->step('any'),
                        TextInput::make('google_maps_url')
                            ->url()
                            ->columnSpanFull(),
                        Toggle::make('is_main')
                            ->label('Main branch')
                            ->helperText('Setting this on will unset the main flag on all other branches.'),
                        Toggle::make('is_active')
                            ->default(true),
                        TextInput::make('sort_order')
                            ->numeric()
                            ->default(0),
                    ])
                    ->columns(2),

                Section::make('Contact phones')
                    ->schema([
                        Repeater::make('phones')
                            ->relationship('phones')
                            ->label('Phone numbers')
                            ->schema([
                                TextInput::make('phone_number')
                                    ->label('Phone number')
                                    ->required()
                                    ->maxLength(30),
                                Select::make('type')
                                    ->options(BranchPhoneType::class)
                                    ->default(BranchPhoneType::Mobile),
                                Toggle::make('is_primary')
                                    ->label('Primary'),
                                TextInput::make('sort_order')
                                    ->numeric()
                                    ->default(0),
                            ])
                            ->columns(4)
                            ->defaultItems(0)
                            ->addActionLabel('Add phone'),
                    ]),

                Section::make('Working hours')
                    ->schema([
                        Repeater::make('workingHours')
                            ->relationship('workingHours')
                            ->label('Shifts')
                            ->schema([
                                Select::make('day_of_week')
                                    ->options([
                                        0 => 'Sunday',
                                        1 => 'Monday',
                                        2 => 'Tuesday',
                                        3 => 'Wednesday',
                                        4 => 'Thursday',
                                        5 => 'Friday',
                                        6 => 'Saturday',
                                    ])
                                    ->required(),
                                TextInput::make('shift_number')
                                    ->label('Shift')
                                    ->numeric()
                                    ->minValue(1)
                                    ->default(1)
                                    ->required(),
                                TimePicker::make('opening_time')
                                    ->label('Opens')
                                    ->seconds(false),
                                TimePicker::make('closing_time')
                                    ->label('Closes')
                                    ->seconds(false)
                                    ->helperText('Earlier than opening means it crosses midnight.'),
                                Toggle::make('is_closed')
                                    ->label('Closed all day'),
                            ])
                            ->columns(3)
                            ->defaultItems(0)
                            ->addActionLabel('Add shift')
                            ->collapsible(),
                    ]),
            ]);
    }
}
