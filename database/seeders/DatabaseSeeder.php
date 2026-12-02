<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\TaxTrackerRetailRecord;
use App\Models\TaxTrackerRetailParty;
use App\Models\TaxTrackerRetailCash;
use App\Models\TaxTrackerRetailCrew;
use App\Models\TaxTrackerRetailSupply;
use App\Models\TaxTrackerRetailDiary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Pebblelane Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6600000042',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@tax-tracker-retail.test'],
            [
                'name' => 'Hana Nguyen Pebblelane',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+66000000421',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@tax-tracker-retail.test'],
            [
                'name' => 'Kenji Tran Pebblelane',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+66000000422',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Pebblelane',
            'legal_name' => 'Pebblelane Tax Tracker Retail',
            'tagline' => 'Tax Tracker Retail in Bangkok',
            'brand_color' => '#1d4ed8',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Thailand',
            'city' => 'Bangkok',
            'currency' => 'THB',
            'address' => '142 Sukhumvit, Bangkok, Thailand',
            'timezone' => 'Asia/Bangkok',
            'locale' => 'th_TH',
            'company_phone' => '+6600000042',
            'company_email' => 'hello@tax-tracker-retail.test',
            'whatsapp' => '6600000042',
            'service_area' => 'Bangkok, Thailand',
            'tax_name' => 'VAT',
            'tax_rate' => '7',
            'invoice_prefix' => 'PEBB-0042',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                TaxTrackerRetailRecord::query()->updateOrCreate(
            ['counter_name' => 'Tax Tracker Retail record 1 · Hana Nguyen · Pebblelane'],
            [
                'counter_name' => 'Tax Tracker Retail record 1 · Hana Nguyen · Pebblelane',
                'sku_code' => 'Bangkok SKU 1',
                'aisle_code' => 'Bangkok Aisle 1',
                'sold_on' => '2026-12-16',
                'money_amount' => 838.00,
                'tax_amount' => 838.00
            ]
        );
        TaxTrackerRetailRecord::query()->updateOrCreate(
            ['counter_name' => 'Tax Tracker Retail record 2 · Kenji Tran · Pebblelane'],
            [
                'counter_name' => 'Tax Tracker Retail record 2 · Kenji Tran · Pebblelane',
                'sku_code' => 'Bangkok SKU 2',
                'aisle_code' => 'Bangkok Aisle 2',
                'sold_on' => '2026-12-17',
                'money_amount' => 862.00,
                'tax_amount' => 862.00
            ]
        );
        TaxTrackerRetailRecord::query()->updateOrCreate(
            ['counter_name' => 'Tax Tracker Retail record 3 · Mei Nguyen · Pebblelane'],
            [
                'counter_name' => 'Tax Tracker Retail record 3 · Mei Nguyen · Pebblelane',
                'sku_code' => 'Bangkok SKU 3',
                'aisle_code' => 'Bangkok Aisle 3',
                'sold_on' => '2026-12-18',
                'money_amount' => 886.00,
                'tax_amount' => 886.00
            ]
        );
        TaxTrackerRetailRecord::query()->updateOrCreate(
            ['counter_name' => 'Tax Tracker Retail record 4 · Sora Tran · Pebblelane'],
            [
                'counter_name' => 'Tax Tracker Retail record 4 · Sora Tran · Pebblelane',
                'sku_code' => 'Bangkok SKU 4',
                'aisle_code' => 'Bangkok Aisle 4',
                'sold_on' => '2026-12-19',
                'money_amount' => 910.00,
                'tax_amount' => 910.00
            ]
        );
        TaxTrackerRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'Tax Tracker Retail party 1 · Minh Nguyen · Pebblelane'],
            [
                'shopper_name' => 'Tax Tracker Retail party 1 · Minh Nguyen · Pebblelane',
                'loyalty_code' => 'Bangkok Loyalty code 1',
                'visit_count' => 44,
                'preferred_aisle' => 'Bangkok Preferred aisle 1',
                'due_on' => '2026-12-16',
                'quantity_count' => 44
            ]
        );
        TaxTrackerRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'Tax Tracker Retail party 2 · Aya Tran · Pebblelane'],
            [
                'shopper_name' => 'Tax Tracker Retail party 2 · Aya Tran · Pebblelane',
                'loyalty_code' => 'Bangkok Loyalty code 2',
                'visit_count' => 49,
                'preferred_aisle' => 'Bangkok Preferred aisle 2',
                'due_on' => '2026-12-17',
                'quantity_count' => 49
            ]
        );
        TaxTrackerRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'Tax Tracker Retail party 3 · Wei Nguyen · Pebblelane'],
            [
                'shopper_name' => 'Tax Tracker Retail party 3 · Wei Nguyen · Pebblelane',
                'loyalty_code' => 'Bangkok Loyalty code 3',
                'visit_count' => 54,
                'preferred_aisle' => 'Bangkok Preferred aisle 3',
                'due_on' => '2026-12-18',
                'quantity_count' => 54
            ]
        );
        TaxTrackerRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'Tax Tracker Retail party 4 · Haruto Tran · Pebblelane'],
            [
                'shopper_name' => 'Tax Tracker Retail party 4 · Haruto Tran · Pebblelane',
                'loyalty_code' => 'Bangkok Loyalty code 4',
                'visit_count' => 59,
                'preferred_aisle' => 'Bangkok Preferred aisle 4',
                'due_on' => '2026-12-19',
                'quantity_count' => 59
            ]
        );
        TaxTrackerRetailCash::query()->updateOrCreate(
            ['money_title' => 'Tax Tracker Retail cash 1 · Linh Nguyen · Pebblelane'],
            [
                'money_title' => 'Tax Tracker Retail cash 1 · Linh Nguyen · Pebblelane',
                'payer_name' => 'Linh Nguyen',
                'money_state' => 'draft',
                'receipt_sent' => true,
                'late_fee' => 860.00,
                'approved_flag' => true
            ]
        );
        TaxTrackerRetailCash::query()->updateOrCreate(
            ['money_title' => 'Tax Tracker Retail cash 2 · Jiwoo Tran · Pebblelane'],
            [
                'money_title' => 'Tax Tracker Retail cash 2 · Jiwoo Tran · Pebblelane',
                'payer_name' => 'Jiwoo Tran',
                'money_state' => 'sent',
                'receipt_sent' => false,
                'late_fee' => 884.00,
                'approved_flag' => false
            ]
        );
        TaxTrackerRetailCash::query()->updateOrCreate(
            ['money_title' => 'Tax Tracker Retail cash 3 · An Nguyen · Pebblelane'],
            [
                'money_title' => 'Tax Tracker Retail cash 3 · An Nguyen · Pebblelane',
                'payer_name' => 'An Nguyen',
                'money_state' => 'partial',
                'receipt_sent' => true,
                'late_fee' => 908.00,
                'approved_flag' => true
            ]
        );
        TaxTrackerRetailCash::query()->updateOrCreate(
            ['money_title' => 'Tax Tracker Retail cash 4 · Riku Tran · Pebblelane'],
            [
                'money_title' => 'Tax Tracker Retail cash 4 · Riku Tran · Pebblelane',
                'payer_name' => 'Riku Tran',
                'money_state' => 'paid',
                'receipt_sent' => false,
                'late_fee' => 932.00,
                'approved_flag' => false
            ]
        );
        TaxTrackerRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'Tax Tracker Retail crew 1 · Hana Nguyen Pebblelane · Pebblelane'],
            [
                'crew_name' => 'Tax Tracker Retail crew 1 · Hana Nguyen Pebblelane · Pebblelane',
                'shift_name' => 'open',
                'hourly_rate' => 871.00,
                'hired_on' => '2026-12-16',
                'review_on' => '2026-12-16',
                'language_name' => 'Hana Nguyen Pebblelane'
            ]
        );
        TaxTrackerRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'Tax Tracker Retail crew 2 · Kenji Tran Pebblelane · Pebblelane'],
            [
                'crew_name' => 'Tax Tracker Retail crew 2 · Kenji Tran Pebblelane · Pebblelane',
                'shift_name' => 'mid',
                'hourly_rate' => 895.00,
                'hired_on' => '2026-12-17',
                'review_on' => '2026-12-17',
                'language_name' => 'Kenji Tran Pebblelane'
            ]
        );
        TaxTrackerRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'Tax Tracker Retail crew 3 · Mei Nguyen Pebblelane · Pebblelane'],
            [
                'crew_name' => 'Tax Tracker Retail crew 3 · Mei Nguyen Pebblelane · Pebblelane',
                'shift_name' => 'close',
                'hourly_rate' => 919.00,
                'hired_on' => '2026-12-18',
                'review_on' => '2026-12-18',
                'language_name' => 'Mei Nguyen Pebblelane'
            ]
        );
        TaxTrackerRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'Tax Tracker Retail crew 4 · Sora Tran Pebblelane · Pebblelane'],
            [
                'crew_name' => 'Tax Tracker Retail crew 4 · Sora Tran Pebblelane · Pebblelane',
                'shift_name' => 'night',
                'hourly_rate' => 943.00,
                'hired_on' => '2026-12-19',
                'review_on' => '2026-12-19',
                'language_name' => 'Sora Tran Pebblelane'
            ]
        );
        TaxTrackerRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'Tax Tracker Retail supply 1 · Minh Nguyen Pebblelane · Pebblelane'],
            [
                'supplier_name' => 'Tax Tracker Retail supply 1 · Minh Nguyen Pebblelane · Pebblelane',
                'sku_code' => 'Bangkok Supplier SKU 1',
                'last_cost' => 882.00,
                'lead_days' => 44,
                'next_delivery' => '2026-12-16',
                'preferred' => true
            ]
        );
        TaxTrackerRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'Tax Tracker Retail supply 2 · Aya Tran Pebblelane · Pebblelane'],
            [
                'supplier_name' => 'Tax Tracker Retail supply 2 · Aya Tran Pebblelane · Pebblelane',
                'sku_code' => 'Bangkok Supplier SKU 2',
                'last_cost' => 906.00,
                'lead_days' => 49,
                'next_delivery' => '2026-12-17',
                'preferred' => false
            ]
        );
        TaxTrackerRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'Tax Tracker Retail supply 3 · Wei Nguyen Pebblelane · Pebblelane'],
            [
                'supplier_name' => 'Tax Tracker Retail supply 3 · Wei Nguyen Pebblelane · Pebblelane',
                'sku_code' => 'Bangkok Supplier SKU 3',
                'last_cost' => 930.00,
                'lead_days' => 54,
                'next_delivery' => '2026-12-18',
                'preferred' => true
            ]
        );
        TaxTrackerRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'Tax Tracker Retail supply 4 · Haruto Tran Pebblelane · Pebblelane'],
            [
                'supplier_name' => 'Tax Tracker Retail supply 4 · Haruto Tran Pebblelane · Pebblelane',
                'sku_code' => 'Bangkok Supplier SKU 4',
                'last_cost' => 954.00,
                'lead_days' => 59,
                'next_delivery' => '2026-12-19',
                'preferred' => false
            ]
        );
        TaxTrackerRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'Tax Tracker Retail diary 1 · Linh Nguyen Pebblelane · Pebblelane'],
            [
                'entry_title' => 'Tax Tracker Retail diary 1 · Linh Nguyen Pebblelane · Pebblelane',
                'happened_at' => '2026-12-16 08:15:00',
                'location_name' => 'Linh Nguyen Pebblelane',
                'witness_name' => 'Linh Nguyen Pebblelane',
                'attachment_ref' => 'Bangkok File reference 1',
                'cost_impact' => 893.00
            ]
        );
        TaxTrackerRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'Tax Tracker Retail diary 2 · Jiwoo Tran Pebblelane · Pebblelane'],
            [
                'entry_title' => 'Tax Tracker Retail diary 2 · Jiwoo Tran Pebblelane · Pebblelane',
                'happened_at' => '2026-12-17 09:15:00',
                'location_name' => 'Jiwoo Tran Pebblelane',
                'witness_name' => 'Jiwoo Tran Pebblelane',
                'attachment_ref' => 'Bangkok File reference 2',
                'cost_impact' => 917.00
            ]
        );
        TaxTrackerRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'Tax Tracker Retail diary 3 · An Nguyen Pebblelane · Pebblelane'],
            [
                'entry_title' => 'Tax Tracker Retail diary 3 · An Nguyen Pebblelane · Pebblelane',
                'happened_at' => '2026-12-18 10:15:00',
                'location_name' => 'An Nguyen Pebblelane',
                'witness_name' => 'An Nguyen Pebblelane',
                'attachment_ref' => 'Bangkok File reference 3',
                'cost_impact' => 941.00
            ]
        );
        TaxTrackerRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'Tax Tracker Retail diary 4 · Riku Tran Pebblelane · Pebblelane'],
            [
                'entry_title' => 'Tax Tracker Retail diary 4 · Riku Tran Pebblelane · Pebblelane',
                'happened_at' => '2026-12-19 11:15:00',
                'location_name' => 'Riku Tran Pebblelane',
                'witness_name' => 'Riku Tran Pebblelane',
                'attachment_ref' => 'Bangkok File reference 4',
                'cost_impact' => 965.00
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'tax-tracker-retail-open'],
            [
                'title' => 'How Pebblelane opens Tax Tracker Retail',
                'excerpt' => 'In Bangkok, Pebblelane runs Tax Tracker Retail as the daily book of the shop, from the first quote to the paid invoice.',
                'body' => 'Pebblelane in Bangkok runs Tax Tracker Retail from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'tax-tracker-retail-monday'],
            [
                'title' => 'Tax Tracker Retail Monday checklist',
                'category' => 'retail',
                'body' => 'Open Tax Tracker Retail, then Money · Pebblelane, then Diary · Pebblelane. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
