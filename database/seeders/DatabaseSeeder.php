<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\FranchiseManagerRecord;
use App\Models\FranchiseManagerParty;
use App\Models\FranchiseManagerCash;
use App\Models\FranchiseManagerCrew;
use App\Models\FranchiseManagerSupply;
use App\Models\FranchiseManagerDiary;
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
                'name' => 'Summitwest Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6000000960',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@franchise-manager.test'],
            [
                'name' => 'Hana Pham Summitwest',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+60000009601',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@franchise-manager.test'],
            [
                'name' => 'Kenji Tan Summitwest',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+60000009602',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Summitwest',
            'legal_name' => 'Summitwest Franchise Manager',
            'tagline' => 'Franchise Manager in Penang',
            'brand_color' => '#3f6212',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Malaysia',
            'city' => 'Penang',
            'currency' => 'MYR',
            'address' => '1060 George Town, Penang, Malaysia',
            'timezone' => 'Asia/Kuala_Lumpur',
            'locale' => 'en_MY',
            'company_phone' => '+6000000960',
            'company_email' => 'hello@franchise-manager.test',
            'whatsapp' => '6000000960',
            'service_area' => 'Penang, Malaysia',
            'tax_name' => 'SST',
            'tax_rate' => '8',
            'invoice_prefix' => 'SUMM-0960',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                FranchiseManagerRecord::query()->updateOrCreate(
            ['job_title' => 'Franchise Manager record 1 · Hana Pham Summitwest · Summitwest'],
            [
                'job_title' => 'Franchise Manager record 1 · Hana Pham Summitwest · Summitwest',
                'booked_for' => '2026-12-16 08:15:00',
                'due_on' => '2026-12-16',
                'desk_note' => 'Franchise Manager record 1 · Hana Pham Summitwest · Summitwest is a local business row for Summitwest in Penang, Malaysia. The amount on this row is 3880.00 MYR. It belongs on the Franchise Manager book and is not reused by another application.',
                'balance_due' => 3880.00,
                'condition_note' => 'Franchise Manager record 1 · Hana Pham Summitwest · Summitwest is a local business row for Summitwest in Penang, Malaysia. The amount on this row is 3880.00 MYR. It belongs on the Franchise Manager book and is not reused by another application.'
            ]
        );
        FranchiseManagerRecord::query()->updateOrCreate(
            ['job_title' => 'Franchise Manager record 2 · Kenji Tan Summitwest · Summitwest'],
            [
                'job_title' => 'Franchise Manager record 2 · Kenji Tan Summitwest · Summitwest',
                'booked_for' => '2026-12-17 09:15:00',
                'due_on' => '2026-12-17',
                'desk_note' => 'Franchise Manager record 2 · Kenji Tan Summitwest · Summitwest is a local business row for Summitwest in Penang, Malaysia. The amount on this row is 3904.00 MYR. It belongs on the Franchise Manager book and is not reused by another application.',
                'balance_due' => 3904.00,
                'condition_note' => 'Franchise Manager record 2 · Kenji Tan Summitwest · Summitwest is a local business row for Summitwest in Penang, Malaysia. The amount on this row is 3904.00 MYR. It belongs on the Franchise Manager book and is not reused by another application.'
            ]
        );
        FranchiseManagerRecord::query()->updateOrCreate(
            ['job_title' => 'Franchise Manager record 3 · Mei Pham Summitwest · Summitwest'],
            [
                'job_title' => 'Franchise Manager record 3 · Mei Pham Summitwest · Summitwest',
                'booked_for' => '2026-12-18 10:15:00',
                'due_on' => '2026-12-18',
                'desk_note' => 'Franchise Manager record 3 · Mei Pham Summitwest · Summitwest is a local business row for Summitwest in Penang, Malaysia. The amount on this row is 3928.00 MYR. It belongs on the Franchise Manager book and is not reused by another application.',
                'balance_due' => 3928.00,
                'condition_note' => 'Franchise Manager record 3 · Mei Pham Summitwest · Summitwest is a local business row for Summitwest in Penang, Malaysia. The amount on this row is 3928.00 MYR. It belongs on the Franchise Manager book and is not reused by another application.'
            ]
        );
        FranchiseManagerRecord::query()->updateOrCreate(
            ['job_title' => 'Franchise Manager record 4 · Sora Tan Summitwest · Summitwest'],
            [
                'job_title' => 'Franchise Manager record 4 · Sora Tan Summitwest · Summitwest',
                'booked_for' => '2026-12-19 11:15:00',
                'due_on' => '2026-12-19',
                'desk_note' => 'Franchise Manager record 4 · Sora Tan Summitwest · Summitwest is a local business row for Summitwest in Penang, Malaysia. The amount on this row is 3952.00 MYR. It belongs on the Franchise Manager book and is not reused by another application.',
                'balance_due' => 3952.00,
                'condition_note' => 'Franchise Manager record 4 · Sora Tan Summitwest · Summitwest is a local business row for Summitwest in Penang, Malaysia. The amount on this row is 3952.00 MYR. It belongs on the Franchise Manager book and is not reused by another application.'
            ]
        );
        FranchiseManagerParty::query()->updateOrCreate(
            ['account_name' => 'Franchise Manager party 1 · Minh Pham Summitwest · Summitwest'],
            [
                'account_name' => 'Franchise Manager party 1 · Minh Pham Summitwest · Summitwest',
                'phone_no' => 'Penang Phone 1',
                'city_name' => 'Minh Pham Summitwest',
                'priority_band' => 'low',
                'location_name' => 'Minh Pham Summitwest',
                'balance_due' => 3891.00
            ]
        );
        FranchiseManagerParty::query()->updateOrCreate(
            ['account_name' => 'Franchise Manager party 2 · Aya Tan Summitwest · Summitwest'],
            [
                'account_name' => 'Franchise Manager party 2 · Aya Tan Summitwest · Summitwest',
                'phone_no' => 'Penang Phone 2',
                'city_name' => 'Aya Tan Summitwest',
                'priority_band' => 'normal',
                'location_name' => 'Aya Tan Summitwest',
                'balance_due' => 3915.00
            ]
        );
        FranchiseManagerParty::query()->updateOrCreate(
            ['account_name' => 'Franchise Manager party 3 · Wei Pham Summitwest · Summitwest'],
            [
                'account_name' => 'Franchise Manager party 3 · Wei Pham Summitwest · Summitwest',
                'phone_no' => 'Penang Phone 3',
                'city_name' => 'Wei Pham Summitwest',
                'priority_band' => 'high',
                'location_name' => 'Wei Pham Summitwest',
                'balance_due' => 3939.00
            ]
        );
        FranchiseManagerParty::query()->updateOrCreate(
            ['account_name' => 'Franchise Manager party 4 · Haruto Tan Summitwest · Summitwest'],
            [
                'account_name' => 'Franchise Manager party 4 · Haruto Tan Summitwest · Summitwest',
                'phone_no' => 'Penang Phone 4',
                'city_name' => 'Haruto Tan Summitwest',
                'priority_band' => 'urgent',
                'location_name' => 'Haruto Tan Summitwest',
                'balance_due' => 3963.00
            ]
        );
        FranchiseManagerCash::query()->updateOrCreate(
            ['money_title' => 'Franchise Manager cash 1 · Linh Pham Summitwest · Summitwest'],
            [
                'money_title' => 'Franchise Manager cash 1 · Linh Pham Summitwest · Summitwest',
                'payer_name' => 'Linh Pham Summitwest',
                'net_amount' => 3902.00,
                'tax_amount' => 3902.00,
                'late_fee' => 3902.00,
                'money_note' => 'Franchise Manager cash 1 · Linh Pham Summitwest · Summitwest is a local business row for Summitwest in Penang, Malaysia. The amount on this row is 3902.00 MYR. It belongs on the Money · Summitwest book and is not reused by another application.'
            ]
        );
        FranchiseManagerCash::query()->updateOrCreate(
            ['money_title' => 'Franchise Manager cash 2 · Jiwoo Tan Summitwest · Summitwest'],
            [
                'money_title' => 'Franchise Manager cash 2 · Jiwoo Tan Summitwest · Summitwest',
                'payer_name' => 'Jiwoo Tan Summitwest',
                'net_amount' => 3926.00,
                'tax_amount' => 3926.00,
                'late_fee' => 3926.00,
                'money_note' => 'Franchise Manager cash 2 · Jiwoo Tan Summitwest · Summitwest is a local business row for Summitwest in Penang, Malaysia. The amount on this row is 3926.00 MYR. It belongs on the Money · Summitwest book and is not reused by another application.'
            ]
        );
        FranchiseManagerCash::query()->updateOrCreate(
            ['money_title' => 'Franchise Manager cash 3 · An Pham Summitwest · Summitwest'],
            [
                'money_title' => 'Franchise Manager cash 3 · An Pham Summitwest · Summitwest',
                'payer_name' => 'An Pham Summitwest',
                'net_amount' => 3950.00,
                'tax_amount' => 3950.00,
                'late_fee' => 3950.00,
                'money_note' => 'Franchise Manager cash 3 · An Pham Summitwest · Summitwest is a local business row for Summitwest in Penang, Malaysia. The amount on this row is 3950.00 MYR. It belongs on the Money · Summitwest book and is not reused by another application.'
            ]
        );
        FranchiseManagerCash::query()->updateOrCreate(
            ['money_title' => 'Franchise Manager cash 4 · Riku Tan Summitwest · Summitwest'],
            [
                'money_title' => 'Franchise Manager cash 4 · Riku Tan Summitwest · Summitwest',
                'payer_name' => 'Riku Tan Summitwest',
                'net_amount' => 3974.00,
                'tax_amount' => 3974.00,
                'late_fee' => 3974.00,
                'money_note' => 'Franchise Manager cash 4 · Riku Tan Summitwest · Summitwest is a local business row for Summitwest in Penang, Malaysia. The amount on this row is 3974.00 MYR. It belongs on the Money · Summitwest book and is not reused by another application.'
            ]
        );
        FranchiseManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Franchise Manager crew 1 · Hana Pham Summitwest · Summitwest'],
            [
                'crew_name' => 'Franchise Manager crew 1 · Hana Pham Summitwest · Summitwest',
                'role_title' => 'Penang Role title 1',
                'hired_on' => '2026-12-16',
                'hours_week' => 62,
                'station_name' => 'Hana Pham Summitwest',
                'review_on' => '2026-12-16'
            ]
        );
        FranchiseManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Franchise Manager crew 2 · Kenji Tan Summitwest · Summitwest'],
            [
                'crew_name' => 'Franchise Manager crew 2 · Kenji Tan Summitwest · Summitwest',
                'role_title' => 'Penang Role title 2',
                'hired_on' => '2026-12-17',
                'hours_week' => 67,
                'station_name' => 'Kenji Tan Summitwest',
                'review_on' => '2026-12-17'
            ]
        );
        FranchiseManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Franchise Manager crew 3 · Mei Pham Summitwest · Summitwest'],
            [
                'crew_name' => 'Franchise Manager crew 3 · Mei Pham Summitwest · Summitwest',
                'role_title' => 'Penang Role title 3',
                'hired_on' => '2026-12-18',
                'hours_week' => 72,
                'station_name' => 'Mei Pham Summitwest',
                'review_on' => '2026-12-18'
            ]
        );
        FranchiseManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Franchise Manager crew 4 · Sora Tan Summitwest · Summitwest'],
            [
                'crew_name' => 'Franchise Manager crew 4 · Sora Tan Summitwest · Summitwest',
                'role_title' => 'Penang Role title 4',
                'hired_on' => '2026-12-19',
                'hours_week' => 77,
                'station_name' => 'Sora Tan Summitwest',
                'review_on' => '2026-12-19'
            ]
        );
        FranchiseManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Franchise Manager supply 1 · Minh Pham Summitwest · Summitwest'],
            [
                'supplier_name' => 'Franchise Manager supply 1 · Minh Pham Summitwest · Summitwest',
                'item_name' => 'Minh Pham Summitwest',
                'next_delivery' => '2026-12-16',
                'preferred' => true,
                'quality_ok' => true,
                'tax_number' => 'Penang Tax number 1'
            ]
        );
        FranchiseManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Franchise Manager supply 2 · Aya Tan Summitwest · Summitwest'],
            [
                'supplier_name' => 'Franchise Manager supply 2 · Aya Tan Summitwest · Summitwest',
                'item_name' => 'Aya Tan Summitwest',
                'next_delivery' => '2026-12-17',
                'preferred' => false,
                'quality_ok' => false,
                'tax_number' => 'Penang Tax number 2'
            ]
        );
        FranchiseManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Franchise Manager supply 3 · Wei Pham Summitwest · Summitwest'],
            [
                'supplier_name' => 'Franchise Manager supply 3 · Wei Pham Summitwest · Summitwest',
                'item_name' => 'Wei Pham Summitwest',
                'next_delivery' => '2026-12-18',
                'preferred' => true,
                'quality_ok' => true,
                'tax_number' => 'Penang Tax number 3'
            ]
        );
        FranchiseManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Franchise Manager supply 4 · Haruto Tan Summitwest · Summitwest'],
            [
                'supplier_name' => 'Franchise Manager supply 4 · Haruto Tan Summitwest · Summitwest',
                'item_name' => 'Haruto Tan Summitwest',
                'next_delivery' => '2026-12-19',
                'preferred' => false,
                'quality_ok' => false,
                'tax_number' => 'Penang Tax number 4'
            ]
        );
        FranchiseManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Franchise Manager diary 1 · Linh Pham Summitwest · Summitwest'],
            [
                'entry_title' => 'Franchise Manager diary 1 · Linh Pham Summitwest · Summitwest',
                'happened_on' => '2026-12-16',
                'severity' => 'info',
                'witness_name' => 'Linh Pham Summitwest',
                'cost_impact' => 3935.00,
                'diary_note' => 'Franchise Manager diary 1 · Linh Pham Summitwest · Summitwest is a local business row for Summitwest in Penang, Malaysia. The amount on this row is 3935.00 MYR. It belongs on the Diary · Summitwest book and is not reused by another application.'
            ]
        );
        FranchiseManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Franchise Manager diary 2 · Jiwoo Tan Summitwest · Summitwest'],
            [
                'entry_title' => 'Franchise Manager diary 2 · Jiwoo Tan Summitwest · Summitwest',
                'happened_on' => '2026-12-17',
                'severity' => 'watch',
                'witness_name' => 'Jiwoo Tan Summitwest',
                'cost_impact' => 3959.00,
                'diary_note' => 'Franchise Manager diary 2 · Jiwoo Tan Summitwest · Summitwest is a local business row for Summitwest in Penang, Malaysia. The amount on this row is 3959.00 MYR. It belongs on the Diary · Summitwest book and is not reused by another application.'
            ]
        );
        FranchiseManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Franchise Manager diary 3 · An Pham Summitwest · Summitwest'],
            [
                'entry_title' => 'Franchise Manager diary 3 · An Pham Summitwest · Summitwest',
                'happened_on' => '2026-12-18',
                'severity' => 'act',
                'witness_name' => 'An Pham Summitwest',
                'cost_impact' => 3983.00,
                'diary_note' => 'Franchise Manager diary 3 · An Pham Summitwest · Summitwest is a local business row for Summitwest in Penang, Malaysia. The amount on this row is 3983.00 MYR. It belongs on the Diary · Summitwest book and is not reused by another application.'
            ]
        );
        FranchiseManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Franchise Manager diary 4 · Riku Tan Summitwest · Summitwest'],
            [
                'entry_title' => 'Franchise Manager diary 4 · Riku Tan Summitwest · Summitwest',
                'happened_on' => '2026-12-19',
                'severity' => 'stop',
                'witness_name' => 'Riku Tan Summitwest',
                'cost_impact' => 4007.00,
                'diary_note' => 'Franchise Manager diary 4 · Riku Tan Summitwest · Summitwest is a local business row for Summitwest in Penang, Malaysia. The amount on this row is 4007.00 MYR. It belongs on the Diary · Summitwest book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'franchise-manager-open'],
            [
                'title' => 'How Summitwest opens Franchise Manager',
                'excerpt' => 'Summitwest in Penang: For local business in Penang, Summitwest uses Franchise Manager instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Summitwest in Penang runs Franchise Manager from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'franchise-manager-monday'],
            [
                'title' => 'Franchise Manager Monday checklist',
                'category' => 'local business',
                'body' => 'Open Franchise Manager, then Money · Summitwest, then Diary · Summitwest. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
