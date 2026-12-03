<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\LogisticsAnalyticsRecord;
use App\Models\LogisticsAnalyticsParty;
use App\Models\LogisticsAnalyticsCash;
use App\Models\LogisticsAnalyticsCrew;
use App\Models\LogisticsAnalyticsSupply;
use App\Models\LogisticsAnalyticsDiary;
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
                'name' => 'Quietline Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+9400000465',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@logistics-analytics.test'],
            [
                'name' => 'Amina Akter Quietline',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+94000004651',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@logistics-analytics.test'],
            [
                'name' => 'Yusuf Ali Quietline',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+94000004652',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Quietline',
            'legal_name' => 'Quietline Logistics Analytics',
            'tagline' => 'Logistics Analytics in Colombo',
            'brand_color' => '#6d28d9',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Sri Lanka',
            'city' => 'Colombo',
            'currency' => 'LKR',
            'address' => '565 Galle Road, Colombo, Sri Lanka',
            'timezone' => 'Asia/Colombo',
            'locale' => 'en_LK',
            'company_phone' => '+9400000465',
            'company_email' => 'hello@logistics-analytics.test',
            'whatsapp' => '9400000465',
            'service_area' => 'Colombo, Sri Lanka',
            'tax_name' => 'VAT',
            'tax_rate' => '18',
            'invoice_prefix' => 'QUIE-0465',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                LogisticsAnalyticsRecord::query()->updateOrCreate(
            ['unit_code' => 'Logistics Analytics record 1 · Amina Akter Quietline · Quietline'],
            [
                'unit_code' => 'Logistics Analytics record 1 · Amina Akter Quietline · Quietline',
                'plate_no' => 'Colombo Plate 1',
                'delivered' => true,
                'reference_code' => 'Colombo Reference 1',
                'priority_band' => 'low',
                'renewal_on' => '2026-12-07'
            ]
        );
        LogisticsAnalyticsRecord::query()->updateOrCreate(
            ['unit_code' => 'Logistics Analytics record 2 · Yusuf Ali Quietline · Quietline'],
            [
                'unit_code' => 'Logistics Analytics record 2 · Yusuf Ali Quietline · Quietline',
                'plate_no' => 'Colombo Plate 2',
                'delivered' => false,
                'reference_code' => 'Colombo Reference 2',
                'priority_band' => 'normal',
                'renewal_on' => '2026-12-08'
            ]
        );
        LogisticsAnalyticsRecord::query()->updateOrCreate(
            ['unit_code' => 'Logistics Analytics record 3 · Noor Akter Quietline · Quietline'],
            [
                'unit_code' => 'Logistics Analytics record 3 · Noor Akter Quietline · Quietline',
                'plate_no' => 'Colombo Plate 3',
                'delivered' => true,
                'reference_code' => 'Colombo Reference 3',
                'priority_band' => 'high',
                'renewal_on' => '2026-12-09'
            ]
        );
        LogisticsAnalyticsRecord::query()->updateOrCreate(
            ['unit_code' => 'Logistics Analytics record 4 · Farid Ali Quietline · Quietline'],
            [
                'unit_code' => 'Logistics Analytics record 4 · Farid Ali Quietline · Quietline',
                'plate_no' => 'Colombo Plate 4',
                'delivered' => false,
                'reference_code' => 'Colombo Reference 4',
                'priority_band' => 'urgent',
                'renewal_on' => '2026-12-10'
            ]
        );
        LogisticsAnalyticsParty::query()->updateOrCreate(
            ['account_name' => 'Logistics Analytics party 1 · Hana Akter Quietline · Quietline'],
            [
                'account_name' => 'Logistics Analytics party 1 · Hana Akter Quietline · Quietline',
                'contact_name' => 'Hana Akter Quietline',
                'credit_ok' => true,
                'owner_name' => 'Hana Akter Quietline',
                'due_on' => '2026-12-07',
                'window_start' => '2026-12-07 08:15:00'
            ]
        );
        LogisticsAnalyticsParty::query()->updateOrCreate(
            ['account_name' => 'Logistics Analytics party 2 · Imran Ali Quietline · Quietline'],
            [
                'account_name' => 'Logistics Analytics party 2 · Imran Ali Quietline · Quietline',
                'contact_name' => 'Imran Ali Quietline',
                'credit_ok' => false,
                'owner_name' => 'Imran Ali Quietline',
                'due_on' => '2026-12-08',
                'window_start' => '2026-12-08 09:15:00'
            ]
        );
        LogisticsAnalyticsParty::query()->updateOrCreate(
            ['account_name' => 'Logistics Analytics party 3 · Sadia Akter Quietline · Quietline'],
            [
                'account_name' => 'Logistics Analytics party 3 · Sadia Akter Quietline · Quietline',
                'contact_name' => 'Sadia Akter Quietline',
                'credit_ok' => true,
                'owner_name' => 'Sadia Akter Quietline',
                'due_on' => '2026-12-09',
                'window_start' => '2026-12-09 10:15:00'
            ]
        );
        LogisticsAnalyticsParty::query()->updateOrCreate(
            ['account_name' => 'Logistics Analytics party 4 · Rahim Ali Quietline · Quietline'],
            [
                'account_name' => 'Logistics Analytics party 4 · Rahim Ali Quietline · Quietline',
                'contact_name' => 'Rahim Ali Quietline',
                'credit_ok' => false,
                'owner_name' => 'Rahim Ali Quietline',
                'due_on' => '2026-12-10',
                'window_start' => '2026-12-10 11:15:00'
            ]
        );
        LogisticsAnalyticsCash::query()->updateOrCreate(
            ['money_title' => 'Logistics Analytics cash 1 · Lamia Akter Quietline · Quietline'],
            [
                'money_title' => 'Logistics Analytics cash 1 · Lamia Akter Quietline · Quietline',
                'payer_name' => 'Lamia Akter Quietline',
                'issued_on' => '2026-12-07',
                'tax_amount' => 4097.00,
                'money_state' => 'draft',
                'late_fee' => 4097.00
            ]
        );
        LogisticsAnalyticsCash::query()->updateOrCreate(
            ['money_title' => 'Logistics Analytics cash 2 · Kabir Ali Quietline · Quietline'],
            [
                'money_title' => 'Logistics Analytics cash 2 · Kabir Ali Quietline · Quietline',
                'payer_name' => 'Kabir Ali Quietline',
                'issued_on' => '2026-12-08',
                'tax_amount' => 4121.00,
                'money_state' => 'sent',
                'late_fee' => 4121.00
            ]
        );
        LogisticsAnalyticsCash::query()->updateOrCreate(
            ['money_title' => 'Logistics Analytics cash 3 · Nusrat Akter Quietline · Quietline'],
            [
                'money_title' => 'Logistics Analytics cash 3 · Nusrat Akter Quietline · Quietline',
                'payer_name' => 'Nusrat Akter Quietline',
                'issued_on' => '2026-12-09',
                'tax_amount' => 4145.00,
                'money_state' => 'partial',
                'late_fee' => 4145.00
            ]
        );
        LogisticsAnalyticsCash::query()->updateOrCreate(
            ['money_title' => 'Logistics Analytics cash 4 · Tariq Ali Quietline · Quietline'],
            [
                'money_title' => 'Logistics Analytics cash 4 · Tariq Ali Quietline · Quietline',
                'payer_name' => 'Tariq Ali Quietline',
                'issued_on' => '2026-12-10',
                'tax_amount' => 4169.00,
                'money_state' => 'paid',
                'late_fee' => 4169.00
            ]
        );
        LogisticsAnalyticsCrew::query()->updateOrCreate(
            ['crew_name' => 'Logistics Analytics crew 1 · Amina Akter Quietline · Quietline'],
            [
                'crew_name' => 'Logistics Analytics crew 1 · Amina Akter Quietline · Quietline',
                'role_title' => 'Colombo Role title 1',
                'shift_name' => 'open',
                'review_on' => '2026-12-07',
                'crew_note' => 'Logistics Analytics crew 1 · Amina Akter Quietline · Quietline is a transport row for Quietline in Colombo, Sri Lanka. The amount on this row is 4108.00 LKR. It belongs on the Crew · Colombo book and is not reused by another application.',
                'emergency_name' => 'Amina Akter Quietline'
            ]
        );
        LogisticsAnalyticsCrew::query()->updateOrCreate(
            ['crew_name' => 'Logistics Analytics crew 2 · Yusuf Ali Quietline · Quietline'],
            [
                'crew_name' => 'Logistics Analytics crew 2 · Yusuf Ali Quietline · Quietline',
                'role_title' => 'Colombo Role title 2',
                'shift_name' => 'mid',
                'review_on' => '2026-12-08',
                'crew_note' => 'Logistics Analytics crew 2 · Yusuf Ali Quietline · Quietline is a transport row for Quietline in Colombo, Sri Lanka. The amount on this row is 4132.00 LKR. It belongs on the Crew · Colombo book and is not reused by another application.',
                'emergency_name' => 'Yusuf Ali Quietline'
            ]
        );
        LogisticsAnalyticsCrew::query()->updateOrCreate(
            ['crew_name' => 'Logistics Analytics crew 3 · Noor Akter Quietline · Quietline'],
            [
                'crew_name' => 'Logistics Analytics crew 3 · Noor Akter Quietline · Quietline',
                'role_title' => 'Colombo Role title 3',
                'shift_name' => 'close',
                'review_on' => '2026-12-09',
                'crew_note' => 'Logistics Analytics crew 3 · Noor Akter Quietline · Quietline is a transport row for Quietline in Colombo, Sri Lanka. The amount on this row is 4156.00 LKR. It belongs on the Crew · Colombo book and is not reused by another application.',
                'emergency_name' => 'Noor Akter Quietline'
            ]
        );
        LogisticsAnalyticsCrew::query()->updateOrCreate(
            ['crew_name' => 'Logistics Analytics crew 4 · Farid Ali Quietline · Quietline'],
            [
                'crew_name' => 'Logistics Analytics crew 4 · Farid Ali Quietline · Quietline',
                'role_title' => 'Colombo Role title 4',
                'shift_name' => 'night',
                'review_on' => '2026-12-10',
                'crew_note' => 'Logistics Analytics crew 4 · Farid Ali Quietline · Quietline is a transport row for Quietline in Colombo, Sri Lanka. The amount on this row is 4180.00 LKR. It belongs on the Crew · Colombo book and is not reused by another application.',
                'emergency_name' => 'Farid Ali Quietline'
            ]
        );
        LogisticsAnalyticsSupply::query()->updateOrCreate(
            ['supplier_name' => 'Logistics Analytics supply 1 · Hana Akter Quietline · Quietline'],
            [
                'supplier_name' => 'Logistics Analytics supply 1 · Hana Akter Quietline · Quietline',
                'item_name' => 'Hana Akter Quietline',
                'pack_qty' => 17,
                'next_delivery' => '2026-12-07',
                'min_order' => 17,
                'supply_note' => 'Logistics Analytics supply 1 · Hana Akter Quietline · Quietline is a transport row for Quietline in Colombo, Sri Lanka. The amount on this row is 4119.00 LKR. It belongs on the Suppliers · Logistics Analytics book and is not reused by another application.'
            ]
        );
        LogisticsAnalyticsSupply::query()->updateOrCreate(
            ['supplier_name' => 'Logistics Analytics supply 2 · Imran Ali Quietline · Quietline'],
            [
                'supplier_name' => 'Logistics Analytics supply 2 · Imran Ali Quietline · Quietline',
                'item_name' => 'Imran Ali Quietline',
                'pack_qty' => 22,
                'next_delivery' => '2026-12-08',
                'min_order' => 22,
                'supply_note' => 'Logistics Analytics supply 2 · Imran Ali Quietline · Quietline is a transport row for Quietline in Colombo, Sri Lanka. The amount on this row is 4143.00 LKR. It belongs on the Suppliers · Logistics Analytics book and is not reused by another application.'
            ]
        );
        LogisticsAnalyticsSupply::query()->updateOrCreate(
            ['supplier_name' => 'Logistics Analytics supply 3 · Sadia Akter Quietline · Quietline'],
            [
                'supplier_name' => 'Logistics Analytics supply 3 · Sadia Akter Quietline · Quietline',
                'item_name' => 'Sadia Akter Quietline',
                'pack_qty' => 27,
                'next_delivery' => '2026-12-09',
                'min_order' => 27,
                'supply_note' => 'Logistics Analytics supply 3 · Sadia Akter Quietline · Quietline is a transport row for Quietline in Colombo, Sri Lanka. The amount on this row is 4167.00 LKR. It belongs on the Suppliers · Logistics Analytics book and is not reused by another application.'
            ]
        );
        LogisticsAnalyticsSupply::query()->updateOrCreate(
            ['supplier_name' => 'Logistics Analytics supply 4 · Rahim Ali Quietline · Quietline'],
            [
                'supplier_name' => 'Logistics Analytics supply 4 · Rahim Ali Quietline · Quietline',
                'item_name' => 'Rahim Ali Quietline',
                'pack_qty' => 32,
                'next_delivery' => '2026-12-10',
                'min_order' => 32,
                'supply_note' => 'Logistics Analytics supply 4 · Rahim Ali Quietline · Quietline is a transport row for Quietline in Colombo, Sri Lanka. The amount on this row is 4191.00 LKR. It belongs on the Suppliers · Logistics Analytics book and is not reused by another application.'
            ]
        );
        LogisticsAnalyticsDiary::query()->updateOrCreate(
            ['entry_title' => 'Logistics Analytics diary 1 · Lamia Akter Quietline · Quietline'],
            [
                'entry_title' => 'Logistics Analytics diary 1 · Lamia Akter Quietline · Quietline',
                'happened_on' => '2026-12-07',
                'location_name' => 'Lamia Akter Quietline',
                'follow_up_on' => '2026-12-07',
                'witness_name' => 'Lamia Akter Quietline',
                'diary_note' => 'Logistics Analytics diary 1 · Lamia Akter Quietline · Quietline is a transport row for Quietline in Colombo, Sri Lanka. The amount on this row is 4130.00 LKR. It belongs on the Diary · Quietline book and is not reused by another application.'
            ]
        );
        LogisticsAnalyticsDiary::query()->updateOrCreate(
            ['entry_title' => 'Logistics Analytics diary 2 · Kabir Ali Quietline · Quietline'],
            [
                'entry_title' => 'Logistics Analytics diary 2 · Kabir Ali Quietline · Quietline',
                'happened_on' => '2026-12-08',
                'location_name' => 'Kabir Ali Quietline',
                'follow_up_on' => '2026-12-08',
                'witness_name' => 'Kabir Ali Quietline',
                'diary_note' => 'Logistics Analytics diary 2 · Kabir Ali Quietline · Quietline is a transport row for Quietline in Colombo, Sri Lanka. The amount on this row is 4154.00 LKR. It belongs on the Diary · Quietline book and is not reused by another application.'
            ]
        );
        LogisticsAnalyticsDiary::query()->updateOrCreate(
            ['entry_title' => 'Logistics Analytics diary 3 · Nusrat Akter Quietline · Quietline'],
            [
                'entry_title' => 'Logistics Analytics diary 3 · Nusrat Akter Quietline · Quietline',
                'happened_on' => '2026-12-09',
                'location_name' => 'Nusrat Akter Quietline',
                'follow_up_on' => '2026-12-09',
                'witness_name' => 'Nusrat Akter Quietline',
                'diary_note' => 'Logistics Analytics diary 3 · Nusrat Akter Quietline · Quietline is a transport row for Quietline in Colombo, Sri Lanka. The amount on this row is 4178.00 LKR. It belongs on the Diary · Quietline book and is not reused by another application.'
            ]
        );
        LogisticsAnalyticsDiary::query()->updateOrCreate(
            ['entry_title' => 'Logistics Analytics diary 4 · Tariq Ali Quietline · Quietline'],
            [
                'entry_title' => 'Logistics Analytics diary 4 · Tariq Ali Quietline · Quietline',
                'happened_on' => '2026-12-10',
                'location_name' => 'Tariq Ali Quietline',
                'follow_up_on' => '2026-12-10',
                'witness_name' => 'Tariq Ali Quietline',
                'diary_note' => 'Logistics Analytics diary 4 · Tariq Ali Quietline · Quietline is a transport row for Quietline in Colombo, Sri Lanka. The amount on this row is 4202.00 LKR. It belongs on the Diary · Quietline book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'logistics-analytics-open'],
            [
                'title' => 'How Quietline opens Logistics Analytics',
                'excerpt' => 'Logistics Analytics is the operating desk Quietline uses in Colombo for transport work: customers, stock, money, and the people on the fleet.',
                'body' => 'Quietline in Colombo runs Logistics Analytics from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'logistics-analytics-monday'],
            [
                'title' => 'Logistics Analytics Monday checklist',
                'category' => 'transport',
                'body' => 'Open Logistics Analytics, then Money · Quietline, then Diary · Quietline. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
