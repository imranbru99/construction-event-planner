<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ConstructionEventPlannerRecord;
use App\Models\ConstructionEventPlannerParty;
use App\Models\ConstructionEventPlannerCash;
use App\Models\ConstructionEventPlannerCrew;
use App\Models\ConstructionEventPlannerSupply;
use App\Models\ConstructionEventPlannerDiary;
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
                'name' => 'Crownyard Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+9200000279',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@construction-event-planner.test'],
            [
                'name' => 'Amina Begum Crownyard',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+92000002791',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@construction-event-planner.test'],
            [
                'name' => 'Yusuf Islam Crownyard',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+92000002792',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Crownyard',
            'legal_name' => 'Crownyard Construction Event Planner',
            'tagline' => 'Construction Event Planner in Karachi',
            'brand_color' => '#9a3412',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Pakistan',
            'city' => 'Karachi',
            'currency' => 'PKR',
            'address' => '379 Shahrah-e-Faisal, Karachi, Pakistan',
            'timezone' => 'Asia/Karachi',
            'locale' => 'en_PK',
            'company_phone' => '+9200000279',
            'company_email' => 'hello@construction-event-planner.test',
            'whatsapp' => '9200000279',
            'service_area' => 'Karachi, Pakistan',
            'tax_name' => 'GST',
            'tax_rate' => '18',
            'invoice_prefix' => 'CROW-0279',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ConstructionEventPlannerRecord::query()->updateOrCreate(
            ['job_code' => 'Construction Event Planner record 1 · Amina Begum Crownyard · Crownyard'],
            [
                'job_code' => 'Construction Event Planner record 1 · Amina Begum Crownyard · Crownyard',
                'site_name' => 'Amina Begum Crownyard',
                'cost_to_date' => 541.00,
                'safe_to_work' => true,
                'window_start' => '2026-12-10 08:15:00',
                'renewal_on' => '2026-12-10'
            ]
        );
        ConstructionEventPlannerRecord::query()->updateOrCreate(
            ['job_code' => 'Construction Event Planner record 2 · Yusuf Islam Crownyard · Crownyard'],
            [
                'job_code' => 'Construction Event Planner record 2 · Yusuf Islam Crownyard · Crownyard',
                'site_name' => 'Yusuf Islam Crownyard',
                'cost_to_date' => 565.00,
                'safe_to_work' => false,
                'window_start' => '2026-12-11 09:15:00',
                'renewal_on' => '2026-12-11'
            ]
        );
        ConstructionEventPlannerRecord::query()->updateOrCreate(
            ['job_code' => 'Construction Event Planner record 3 · Noor Begum Crownyard · Crownyard'],
            [
                'job_code' => 'Construction Event Planner record 3 · Noor Begum Crownyard · Crownyard',
                'site_name' => 'Noor Begum Crownyard',
                'cost_to_date' => 589.00,
                'safe_to_work' => true,
                'window_start' => '2026-12-12 10:15:00',
                'renewal_on' => '2026-12-12'
            ]
        );
        ConstructionEventPlannerRecord::query()->updateOrCreate(
            ['job_code' => 'Construction Event Planner record 4 · Farid Islam Crownyard · Crownyard'],
            [
                'job_code' => 'Construction Event Planner record 4 · Farid Islam Crownyard · Crownyard',
                'site_name' => 'Farid Islam Crownyard',
                'cost_to_date' => 613.00,
                'safe_to_work' => false,
                'window_start' => '2026-12-13 11:15:00',
                'renewal_on' => '2026-12-13'
            ]
        );
        ConstructionEventPlannerParty::query()->updateOrCreate(
            ['account_name' => 'Construction Event Planner party 1 · Hana Begum Crownyard · Crownyard'],
            [
                'account_name' => 'Construction Event Planner party 1 · Hana Begum Crownyard · Crownyard',
                'contact_name' => 'Hana Begum Crownyard',
                'open_balance' => 552.00,
                'account_note' => 'Construction Event Planner party 1 · Hana Begum Crownyard · Crownyard is a construction row for Crownyard in Karachi, Pakistan. The amount on this row is 552.00 PKR. It belongs on the Accounts · Construction Event Planner book and is not reused by another application.',
                'channel_name' => 'Hana Begum Crownyard',
                'balance_due' => 552.00
            ]
        );
        ConstructionEventPlannerParty::query()->updateOrCreate(
            ['account_name' => 'Construction Event Planner party 2 · Imran Islam Crownyard · Crownyard'],
            [
                'account_name' => 'Construction Event Planner party 2 · Imran Islam Crownyard · Crownyard',
                'contact_name' => 'Imran Islam Crownyard',
                'open_balance' => 576.00,
                'account_note' => 'Construction Event Planner party 2 · Imran Islam Crownyard · Crownyard is a construction row for Crownyard in Karachi, Pakistan. The amount on this row is 576.00 PKR. It belongs on the Accounts · Construction Event Planner book and is not reused by another application.',
                'channel_name' => 'Imran Islam Crownyard',
                'balance_due' => 576.00
            ]
        );
        ConstructionEventPlannerParty::query()->updateOrCreate(
            ['account_name' => 'Construction Event Planner party 3 · Sadia Begum Crownyard · Crownyard'],
            [
                'account_name' => 'Construction Event Planner party 3 · Sadia Begum Crownyard · Crownyard',
                'contact_name' => 'Sadia Begum Crownyard',
                'open_balance' => 600.00,
                'account_note' => 'Construction Event Planner party 3 · Sadia Begum Crownyard · Crownyard is a construction row for Crownyard in Karachi, Pakistan. The amount on this row is 600.00 PKR. It belongs on the Accounts · Construction Event Planner book and is not reused by another application.',
                'channel_name' => 'Sadia Begum Crownyard',
                'balance_due' => 600.00
            ]
        );
        ConstructionEventPlannerParty::query()->updateOrCreate(
            ['account_name' => 'Construction Event Planner party 4 · Rahim Islam Crownyard · Crownyard'],
            [
                'account_name' => 'Construction Event Planner party 4 · Rahim Islam Crownyard · Crownyard',
                'contact_name' => 'Rahim Islam Crownyard',
                'open_balance' => 624.00,
                'account_note' => 'Construction Event Planner party 4 · Rahim Islam Crownyard · Crownyard is a construction row for Crownyard in Karachi, Pakistan. The amount on this row is 624.00 PKR. It belongs on the Accounts · Construction Event Planner book and is not reused by another application.',
                'channel_name' => 'Rahim Islam Crownyard',
                'balance_due' => 624.00
            ]
        );
        ConstructionEventPlannerCash::query()->updateOrCreate(
            ['payer_name' => 'Construction Event Planner cash 1 · Lamia Begum Crownyard · Crownyard'],
            [
                'payer_name' => 'Construction Event Planner cash 1 · Lamia Begum Crownyard · Crownyard',
                'reference_code' => 'Karachi Reference 1',
                'chase_on' => '2026-12-10',
                'receipt_sent' => true,
                'late_fee' => 563.00,
                'money_note' => 'Construction Event Planner cash 1 · Lamia Begum Crownyard · Crownyard is a construction row for Crownyard in Karachi, Pakistan. The amount on this row is 563.00 PKR. It belongs on the Money · Crownyard book and is not reused by another application.'
            ]
        );
        ConstructionEventPlannerCash::query()->updateOrCreate(
            ['payer_name' => 'Construction Event Planner cash 2 · Kabir Islam Crownyard · Crownyard'],
            [
                'payer_name' => 'Construction Event Planner cash 2 · Kabir Islam Crownyard · Crownyard',
                'reference_code' => 'Karachi Reference 2',
                'chase_on' => '2026-12-11',
                'receipt_sent' => false,
                'late_fee' => 587.00,
                'money_note' => 'Construction Event Planner cash 2 · Kabir Islam Crownyard · Crownyard is a construction row for Crownyard in Karachi, Pakistan. The amount on this row is 587.00 PKR. It belongs on the Money · Crownyard book and is not reused by another application.'
            ]
        );
        ConstructionEventPlannerCash::query()->updateOrCreate(
            ['payer_name' => 'Construction Event Planner cash 3 · Nusrat Begum Crownyard · Crownyard'],
            [
                'payer_name' => 'Construction Event Planner cash 3 · Nusrat Begum Crownyard · Crownyard',
                'reference_code' => 'Karachi Reference 3',
                'chase_on' => '2026-12-12',
                'receipt_sent' => true,
                'late_fee' => 611.00,
                'money_note' => 'Construction Event Planner cash 3 · Nusrat Begum Crownyard · Crownyard is a construction row for Crownyard in Karachi, Pakistan. The amount on this row is 611.00 PKR. It belongs on the Money · Crownyard book and is not reused by another application.'
            ]
        );
        ConstructionEventPlannerCash::query()->updateOrCreate(
            ['payer_name' => 'Construction Event Planner cash 4 · Tariq Islam Crownyard · Crownyard'],
            [
                'payer_name' => 'Construction Event Planner cash 4 · Tariq Islam Crownyard · Crownyard',
                'reference_code' => 'Karachi Reference 4',
                'chase_on' => '2026-12-13',
                'receipt_sent' => false,
                'late_fee' => 635.00,
                'money_note' => 'Construction Event Planner cash 4 · Tariq Islam Crownyard · Crownyard is a construction row for Crownyard in Karachi, Pakistan. The amount on this row is 635.00 PKR. It belongs on the Money · Crownyard book and is not reused by another application.'
            ]
        );
        ConstructionEventPlannerCrew::query()->updateOrCreate(
            ['phone_no' => 'Construction Event Planner crew 1 · Amina Begum Crownyard · Crownyard'],
            [
                'phone_no' => 'Construction Event Planner crew 1 · Amina Begum Crownyard · Crownyard',
                'station_name' => 'Amina Begum Crownyard',
                'skill_name' => 'Amina Begum Crownyard',
                'language_name' => 'Amina Begum Crownyard',
                'shift_name' => 'open',
                'hourly_rate' => 574.00
            ]
        );
        ConstructionEventPlannerCrew::query()->updateOrCreate(
            ['phone_no' => 'Construction Event Planner crew 2 · Yusuf Islam Crownyard · Crownyard'],
            [
                'phone_no' => 'Construction Event Planner crew 2 · Yusuf Islam Crownyard · Crownyard',
                'station_name' => 'Yusuf Islam Crownyard',
                'skill_name' => 'Yusuf Islam Crownyard',
                'language_name' => 'Yusuf Islam Crownyard',
                'shift_name' => 'mid',
                'hourly_rate' => 598.00
            ]
        );
        ConstructionEventPlannerCrew::query()->updateOrCreate(
            ['phone_no' => 'Construction Event Planner crew 3 · Noor Begum Crownyard · Crownyard'],
            [
                'phone_no' => 'Construction Event Planner crew 3 · Noor Begum Crownyard · Crownyard',
                'station_name' => 'Noor Begum Crownyard',
                'skill_name' => 'Noor Begum Crownyard',
                'language_name' => 'Noor Begum Crownyard',
                'shift_name' => 'close',
                'hourly_rate' => 622.00
            ]
        );
        ConstructionEventPlannerCrew::query()->updateOrCreate(
            ['phone_no' => 'Construction Event Planner crew 4 · Farid Islam Crownyard · Crownyard'],
            [
                'phone_no' => 'Construction Event Planner crew 4 · Farid Islam Crownyard · Crownyard',
                'station_name' => 'Farid Islam Crownyard',
                'skill_name' => 'Farid Islam Crownyard',
                'language_name' => 'Farid Islam Crownyard',
                'shift_name' => 'night',
                'hourly_rate' => 646.00
            ]
        );
        ConstructionEventPlannerSupply::query()->updateOrCreate(
            ['sku_code' => 'Construction Event Planner supply 1 · Hana Begum Crownyard · Crownyard'],
            [
                'sku_code' => 'Construction Event Planner supply 1 · Hana Begum Crownyard · Crownyard',
                'pack_qty' => 11,
                'lead_days' => 11,
                'contact_name' => 'Hana Begum Crownyard',
                'warehouse_name' => 'Hana Begum Crownyard',
                'tax_number' => 'Karachi Tax number 1'
            ]
        );
        ConstructionEventPlannerSupply::query()->updateOrCreate(
            ['sku_code' => 'Construction Event Planner supply 2 · Imran Islam Crownyard · Crownyard'],
            [
                'sku_code' => 'Construction Event Planner supply 2 · Imran Islam Crownyard · Crownyard',
                'pack_qty' => 16,
                'lead_days' => 16,
                'contact_name' => 'Imran Islam Crownyard',
                'warehouse_name' => 'Imran Islam Crownyard',
                'tax_number' => 'Karachi Tax number 2'
            ]
        );
        ConstructionEventPlannerSupply::query()->updateOrCreate(
            ['sku_code' => 'Construction Event Planner supply 3 · Sadia Begum Crownyard · Crownyard'],
            [
                'sku_code' => 'Construction Event Planner supply 3 · Sadia Begum Crownyard · Crownyard',
                'pack_qty' => 21,
                'lead_days' => 21,
                'contact_name' => 'Sadia Begum Crownyard',
                'warehouse_name' => 'Sadia Begum Crownyard',
                'tax_number' => 'Karachi Tax number 3'
            ]
        );
        ConstructionEventPlannerSupply::query()->updateOrCreate(
            ['sku_code' => 'Construction Event Planner supply 4 · Rahim Islam Crownyard · Crownyard'],
            [
                'sku_code' => 'Construction Event Planner supply 4 · Rahim Islam Crownyard · Crownyard',
                'pack_qty' => 26,
                'lead_days' => 26,
                'contact_name' => 'Rahim Islam Crownyard',
                'warehouse_name' => 'Rahim Islam Crownyard',
                'tax_number' => 'Karachi Tax number 4'
            ]
        );
        ConstructionEventPlannerDiary::query()->updateOrCreate(
            ['owner_name' => 'Construction Event Planner diary 1 · Lamia Begum Crownyard · Crownyard'],
            [
                'owner_name' => 'Construction Event Planner diary 1 · Lamia Begum Crownyard · Crownyard',
                'entry_body' => 'Construction Event Planner diary 1 · Lamia Begum Crownyard · Crownyard is a construction row for Crownyard in Karachi, Pakistan. The amount on this row is 596.00 PKR. It belongs on the Diary · Crownyard book and is not reused by another application.',
                'severity' => 'info',
                'attachment_ref' => 'Karachi File reference 1',
                'cost_impact' => 596.00,
                'happened_at' => '2026-12-10 08:15:00'
            ]
        );
        ConstructionEventPlannerDiary::query()->updateOrCreate(
            ['owner_name' => 'Construction Event Planner diary 2 · Kabir Islam Crownyard · Crownyard'],
            [
                'owner_name' => 'Construction Event Planner diary 2 · Kabir Islam Crownyard · Crownyard',
                'entry_body' => 'Construction Event Planner diary 2 · Kabir Islam Crownyard · Crownyard is a construction row for Crownyard in Karachi, Pakistan. The amount on this row is 620.00 PKR. It belongs on the Diary · Crownyard book and is not reused by another application.',
                'severity' => 'watch',
                'attachment_ref' => 'Karachi File reference 2',
                'cost_impact' => 620.00,
                'happened_at' => '2026-12-11 09:15:00'
            ]
        );
        ConstructionEventPlannerDiary::query()->updateOrCreate(
            ['owner_name' => 'Construction Event Planner diary 3 · Nusrat Begum Crownyard · Crownyard'],
            [
                'owner_name' => 'Construction Event Planner diary 3 · Nusrat Begum Crownyard · Crownyard',
                'entry_body' => 'Construction Event Planner diary 3 · Nusrat Begum Crownyard · Crownyard is a construction row for Crownyard in Karachi, Pakistan. The amount on this row is 644.00 PKR. It belongs on the Diary · Crownyard book and is not reused by another application.',
                'severity' => 'act',
                'attachment_ref' => 'Karachi File reference 3',
                'cost_impact' => 644.00,
                'happened_at' => '2026-12-12 10:15:00'
            ]
        );
        ConstructionEventPlannerDiary::query()->updateOrCreate(
            ['owner_name' => 'Construction Event Planner diary 4 · Tariq Islam Crownyard · Crownyard'],
            [
                'owner_name' => 'Construction Event Planner diary 4 · Tariq Islam Crownyard · Crownyard',
                'entry_body' => 'Construction Event Planner diary 4 · Tariq Islam Crownyard · Crownyard is a construction row for Crownyard in Karachi, Pakistan. The amount on this row is 668.00 PKR. It belongs on the Diary · Crownyard book and is not reused by another application.',
                'severity' => 'stop',
                'attachment_ref' => 'Karachi File reference 4',
                'cost_impact' => 668.00,
                'happened_at' => '2026-12-13 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'construction-event-planner-open'],
            [
                'title' => 'How Crownyard opens Construction Event Planner',
                'excerpt' => 'Crownyard\'s Construction Event Planner is the construction record: a customer, a job, a price, and the person who did the work.',
                'body' => 'Crownyard in Karachi runs Construction Event Planner from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'construction-event-planner-monday'],
            [
                'title' => 'Construction Event Planner Monday checklist',
                'category' => 'construction',
                'body' => 'Open Construction Event Planner, then Money · Crownyard, then Diary · Crownyard. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
