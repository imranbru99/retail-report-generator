<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RetailReportGeneratorRecord;
use App\Models\RetailReportGeneratorParty;
use App\Models\RetailReportGeneratorCash;
use App\Models\RetailReportGeneratorCrew;
use App\Models\RetailReportGeneratorSupply;
use App\Models\RetailReportGeneratorDiary;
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
                'name' => 'Yarrowlane Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+97700000050',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@retail-report-generator.test'],
            [
                'name' => 'Amina Ali Yarrowlane',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+977000000501',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@retail-report-generator.test'],
            [
                'name' => 'Yusuf Akter Yarrowlane',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+977000000502',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Yarrowlane',
            'legal_name' => 'Yarrowlane Retail Report Generator',
            'tagline' => 'Retail Report Generator in Kathmandu',
            'brand_color' => '#14532d',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Nepal',
            'city' => 'Kathmandu',
            'currency' => 'NPR',
            'address' => '150 Durbar Marg, Kathmandu, Nepal',
            'timezone' => 'Asia/Kathmandu',
            'locale' => 'ne_NP',
            'company_phone' => '+97700000050',
            'company_email' => 'hello@retail-report-generator.test',
            'whatsapp' => '97700000050',
            'service_area' => 'Kathmandu, Nepal',
            'tax_name' => 'VAT',
            'tax_rate' => '13',
            'invoice_prefix' => 'YARR-0050',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                RetailReportGeneratorRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Report Generator record 1 · Amina Ali · Yarrowlane'],
            [
                'counter_name' => 'Retail Report Generator record 1 · Amina Ali · Yarrowlane',
                'sku_code' => 'Kathmandu SKU 1',
                'aisle_code' => 'Kathmandu Aisle 1',
                'taxable_item' => true,
                'opened_on' => '2026-12-24',
                'sequence_no' => 52
            ]
        );
        RetailReportGeneratorRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Report Generator record 2 · Yusuf Akter · Yarrowlane'],
            [
                'counter_name' => 'Retail Report Generator record 2 · Yusuf Akter · Yarrowlane',
                'sku_code' => 'Kathmandu SKU 2',
                'aisle_code' => 'Kathmandu Aisle 2',
                'taxable_item' => false,
                'opened_on' => '2026-12-25',
                'sequence_no' => 57
            ]
        );
        RetailReportGeneratorRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Report Generator record 3 · Noor Ali · Yarrowlane'],
            [
                'counter_name' => 'Retail Report Generator record 3 · Noor Ali · Yarrowlane',
                'sku_code' => 'Kathmandu SKU 3',
                'aisle_code' => 'Kathmandu Aisle 3',
                'taxable_item' => true,
                'opened_on' => '2026-12-26',
                'sequence_no' => 62
            ]
        );
        RetailReportGeneratorRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Report Generator record 4 · Farid Akter · Yarrowlane'],
            [
                'counter_name' => 'Retail Report Generator record 4 · Farid Akter · Yarrowlane',
                'sku_code' => 'Kathmandu SKU 4',
                'aisle_code' => 'Kathmandu Aisle 4',
                'taxable_item' => false,
                'opened_on' => '2026-12-27',
                'sequence_no' => 67
            ]
        );
        RetailReportGeneratorParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Report Generator party 1 · Hana Ali · Yarrowlane'],
            [
                'shopper_name' => 'Retail Report Generator party 1 · Hana Ali · Yarrowlane',
                'loyalty_code' => 'Kathmandu Loyalty code 1',
                'visit_count' => 52,
                'last_visit_on' => '2026-12-24',
                'opted_in' => true,
                'phone_no' => 'Kathmandu Phone 1'
            ]
        );
        RetailReportGeneratorParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Report Generator party 2 · Imran Akter · Yarrowlane'],
            [
                'shopper_name' => 'Retail Report Generator party 2 · Imran Akter · Yarrowlane',
                'loyalty_code' => 'Kathmandu Loyalty code 2',
                'visit_count' => 57,
                'last_visit_on' => '2026-12-25',
                'opted_in' => false,
                'phone_no' => 'Kathmandu Phone 2'
            ]
        );
        RetailReportGeneratorParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Report Generator party 3 · Sadia Ali · Yarrowlane'],
            [
                'shopper_name' => 'Retail Report Generator party 3 · Sadia Ali · Yarrowlane',
                'loyalty_code' => 'Kathmandu Loyalty code 3',
                'visit_count' => 62,
                'last_visit_on' => '2026-12-26',
                'opted_in' => true,
                'phone_no' => 'Kathmandu Phone 3'
            ]
        );
        RetailReportGeneratorParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Report Generator party 4 · Rahim Akter · Yarrowlane'],
            [
                'shopper_name' => 'Retail Report Generator party 4 · Rahim Akter · Yarrowlane',
                'loyalty_code' => 'Kathmandu Loyalty code 4',
                'visit_count' => 67,
                'last_visit_on' => '2026-12-27',
                'opted_in' => false,
                'phone_no' => 'Kathmandu Phone 4'
            ]
        );
        RetailReportGeneratorCash::query()->updateOrCreate(
            ['money_title' => 'Retail Report Generator cash 1 · Lamia Ali · Yarrowlane'],
            [
                'money_title' => 'Retail Report Generator cash 1 · Lamia Ali · Yarrowlane',
                'issued_on' => '2026-12-24',
                'due_on' => '2026-12-24',
                'tax_amount' => 1012.00,
                'currency_code' => 'Kathmandu Currency 1',
                'late_fee' => 1012.00
            ]
        );
        RetailReportGeneratorCash::query()->updateOrCreate(
            ['money_title' => 'Retail Report Generator cash 2 · Kabir Akter · Yarrowlane'],
            [
                'money_title' => 'Retail Report Generator cash 2 · Kabir Akter · Yarrowlane',
                'issued_on' => '2026-12-25',
                'due_on' => '2026-12-25',
                'tax_amount' => 1036.00,
                'currency_code' => 'Kathmandu Currency 2',
                'late_fee' => 1036.00
            ]
        );
        RetailReportGeneratorCash::query()->updateOrCreate(
            ['money_title' => 'Retail Report Generator cash 3 · Nusrat Ali · Yarrowlane'],
            [
                'money_title' => 'Retail Report Generator cash 3 · Nusrat Ali · Yarrowlane',
                'issued_on' => '2026-12-26',
                'due_on' => '2026-12-26',
                'tax_amount' => 1060.00,
                'currency_code' => 'Kathmandu Currency 3',
                'late_fee' => 1060.00
            ]
        );
        RetailReportGeneratorCash::query()->updateOrCreate(
            ['money_title' => 'Retail Report Generator cash 4 · Tariq Akter · Yarrowlane'],
            [
                'money_title' => 'Retail Report Generator cash 4 · Tariq Akter · Yarrowlane',
                'issued_on' => '2026-12-27',
                'due_on' => '2026-12-27',
                'tax_amount' => 1084.00,
                'currency_code' => 'Kathmandu Currency 4',
                'late_fee' => 1084.00
            ]
        );
        RetailReportGeneratorCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Report Generator crew 1 · Amina Ali Yarrowlane · Yarrowlane'],
            [
                'crew_name' => 'Retail Report Generator crew 1 · Amina Ali Yarrowlane · Yarrowlane',
                'shift_name' => 'open',
                'phone_no' => 'Kathmandu Phone 1',
                'hired_on' => '2026-12-24',
                'hours_week' => 52,
                'badge_code' => 'Kathmandu Badge 1'
            ]
        );
        RetailReportGeneratorCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Report Generator crew 2 · Yusuf Akter Yarrowlane · Yarrowlane'],
            [
                'crew_name' => 'Retail Report Generator crew 2 · Yusuf Akter Yarrowlane · Yarrowlane',
                'shift_name' => 'mid',
                'phone_no' => 'Kathmandu Phone 2',
                'hired_on' => '2026-12-25',
                'hours_week' => 57,
                'badge_code' => 'Kathmandu Badge 2'
            ]
        );
        RetailReportGeneratorCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Report Generator crew 3 · Noor Ali Yarrowlane · Yarrowlane'],
            [
                'crew_name' => 'Retail Report Generator crew 3 · Noor Ali Yarrowlane · Yarrowlane',
                'shift_name' => 'close',
                'phone_no' => 'Kathmandu Phone 3',
                'hired_on' => '2026-12-26',
                'hours_week' => 62,
                'badge_code' => 'Kathmandu Badge 3'
            ]
        );
        RetailReportGeneratorCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Report Generator crew 4 · Farid Akter Yarrowlane · Yarrowlane'],
            [
                'crew_name' => 'Retail Report Generator crew 4 · Farid Akter Yarrowlane · Yarrowlane',
                'shift_name' => 'night',
                'phone_no' => 'Kathmandu Phone 4',
                'hired_on' => '2026-12-27',
                'hours_week' => 67,
                'badge_code' => 'Kathmandu Badge 4'
            ]
        );
        RetailReportGeneratorSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Report Generator supply 1 · Hana Ali Yarrowlane · Yarrowlane'],
            [
                'supplier_name' => 'Retail Report Generator supply 1 · Hana Ali Yarrowlane · Yarrowlane',
                'sku_code' => 'Kathmandu Supplier SKU 1',
                'last_cost' => 1034.00,
                'min_order' => 52,
                'quality_ok' => true,
                'supply_note' => 'Retail Report Generator supply 1 · Hana Ali Yarrowlane · Yarrowlane is a retail row for Yarrowlane in Kathmandu, Nepal. The amount on this row is 1034.00 NPR. It belongs on the Suppliers · Retail Report Generator book and is not reused by another application.'
            ]
        );
        RetailReportGeneratorSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Report Generator supply 2 · Imran Akter Yarrowlane · Yarrowlane'],
            [
                'supplier_name' => 'Retail Report Generator supply 2 · Imran Akter Yarrowlane · Yarrowlane',
                'sku_code' => 'Kathmandu Supplier SKU 2',
                'last_cost' => 1058.00,
                'min_order' => 57,
                'quality_ok' => false,
                'supply_note' => 'Retail Report Generator supply 2 · Imran Akter Yarrowlane · Yarrowlane is a retail row for Yarrowlane in Kathmandu, Nepal. The amount on this row is 1058.00 NPR. It belongs on the Suppliers · Retail Report Generator book and is not reused by another application.'
            ]
        );
        RetailReportGeneratorSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Report Generator supply 3 · Sadia Ali Yarrowlane · Yarrowlane'],
            [
                'supplier_name' => 'Retail Report Generator supply 3 · Sadia Ali Yarrowlane · Yarrowlane',
                'sku_code' => 'Kathmandu Supplier SKU 3',
                'last_cost' => 1082.00,
                'min_order' => 62,
                'quality_ok' => true,
                'supply_note' => 'Retail Report Generator supply 3 · Sadia Ali Yarrowlane · Yarrowlane is a retail row for Yarrowlane in Kathmandu, Nepal. The amount on this row is 1082.00 NPR. It belongs on the Suppliers · Retail Report Generator book and is not reused by another application.'
            ]
        );
        RetailReportGeneratorSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Report Generator supply 4 · Rahim Akter Yarrowlane · Yarrowlane'],
            [
                'supplier_name' => 'Retail Report Generator supply 4 · Rahim Akter Yarrowlane · Yarrowlane',
                'sku_code' => 'Kathmandu Supplier SKU 4',
                'last_cost' => 1106.00,
                'min_order' => 67,
                'quality_ok' => false,
                'supply_note' => 'Retail Report Generator supply 4 · Rahim Akter Yarrowlane · Yarrowlane is a retail row for Yarrowlane in Kathmandu, Nepal. The amount on this row is 1106.00 NPR. It belongs on the Suppliers · Retail Report Generator book and is not reused by another application.'
            ]
        );
        RetailReportGeneratorDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Report Generator diary 1 · Lamia Ali Yarrowlane · Yarrowlane'],
            [
                'entry_title' => 'Retail Report Generator diary 1 · Lamia Ali Yarrowlane · Yarrowlane',
                'happened_at' => '2026-12-24 08:15:00',
                'follow_up_on' => '2026-12-24',
                'attachment_ref' => 'Kathmandu File reference 1',
                'minutes_spent' => 52,
                'next_step' => 'Kathmandu Next step 1'
            ]
        );
        RetailReportGeneratorDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Report Generator diary 2 · Kabir Akter Yarrowlane · Yarrowlane'],
            [
                'entry_title' => 'Retail Report Generator diary 2 · Kabir Akter Yarrowlane · Yarrowlane',
                'happened_at' => '2026-12-25 09:15:00',
                'follow_up_on' => '2026-12-25',
                'attachment_ref' => 'Kathmandu File reference 2',
                'minutes_spent' => 57,
                'next_step' => 'Kathmandu Next step 2'
            ]
        );
        RetailReportGeneratorDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Report Generator diary 3 · Nusrat Ali Yarrowlane · Yarrowlane'],
            [
                'entry_title' => 'Retail Report Generator diary 3 · Nusrat Ali Yarrowlane · Yarrowlane',
                'happened_at' => '2026-12-26 10:15:00',
                'follow_up_on' => '2026-12-26',
                'attachment_ref' => 'Kathmandu File reference 3',
                'minutes_spent' => 62,
                'next_step' => 'Kathmandu Next step 3'
            ]
        );
        RetailReportGeneratorDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Report Generator diary 4 · Tariq Akter Yarrowlane · Yarrowlane'],
            [
                'entry_title' => 'Retail Report Generator diary 4 · Tariq Akter Yarrowlane · Yarrowlane',
                'happened_at' => '2026-12-27 11:15:00',
                'follow_up_on' => '2026-12-27',
                'attachment_ref' => 'Kathmandu File reference 4',
                'minutes_spent' => 67,
                'next_step' => 'Kathmandu Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'retail-report-generator-open'],
            [
                'title' => 'How Yarrowlane opens Retail Report Generator',
                'excerpt' => 'In Kathmandu, Yarrowlane runs Retail Report Generator as the daily book of the shop, from the first quote to the paid invoice.',
                'body' => 'Yarrowlane in Kathmandu runs Retail Report Generator from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'retail-report-generator-monday'],
            [
                'title' => 'Retail Report Generator Monday checklist',
                'category' => 'retail',
                'body' => 'Open Retail Report Generator, then Money · Yarrowlane, then Diary · Yarrowlane. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
