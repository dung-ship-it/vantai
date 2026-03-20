<?php

namespace App\Filament\Resources\Customers\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class CustomerInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('company_name'),
                TextEntry::make('short_name')
                    ->placeholder('-'),
                TextEntry::make('customer_code'),
                TextEntry::make('tax_code')
                    ->placeholder('-'),
                TextEntry::make('legal_address')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('invoice_address')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('legal_representative')
                    ->placeholder('-'),
                TextEntry::make('representative_title')
                    ->placeholder('-'),
                TextEntry::make('primary_contact_name')
                    ->placeholder('-'),
                TextEntry::make('primary_contact_phone')
                    ->placeholder('-'),
                TextEntry::make('primary_contact_email')
                    ->placeholder('-'),
                TextEntry::make('bank_name')
                    ->placeholder('-'),
                TextEntry::make('bank_account_number')
                    ->placeholder('-'),
                TextEntry::make('bank_branch')
                    ->placeholder('-'),
                TextEntry::make('payment_terms')
                    ->numeric(),
                TextEntry::make('billing_cycle'),
                TextEntry::make('billing_day')
                    ->numeric()
                    ->placeholder('-'),
                IconEntry::make('is_active')
                    ->boolean(),
                TextEntry::make('note')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('created_by')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('updated_by')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
