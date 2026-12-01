<?php

namespace App\Filament\Resources\ContactMessages\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ContactMessageInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('تفاصيل الرسالة')
                    ->schema([
                        TextEntry::make('name')
                            ->label('الاسم'),
                        TextEntry::make('email')
                            ->label('البريد الإلكتروني')
                            ->copyable(),
                        TextEntry::make('phone')
                            ->label('رقم الهاتف')
                            ->placeholder('—'),
                        TextEntry::make('subject')
                            ->label('الموضوع')
                            ->placeholder('—'),
                        TextEntry::make('created_at')
                            ->label('تاريخ الإرسال')
                            ->dateTime(),
                        TextEntry::make('message')
                            ->label('الرسالة')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }
}
