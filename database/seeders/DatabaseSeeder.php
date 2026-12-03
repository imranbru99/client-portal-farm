<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ClientPortalFarmRecord;
use App\Models\ClientPortalFarmParty;
use App\Models\ClientPortalFarmCash;
use App\Models\ClientPortalFarmCrew;
use App\Models\ClientPortalFarmSupply;
use App\Models\ClientPortalFarmDiary;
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
                'name' => 'Pioneerpost Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+35300000520',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@client-portal-farm.test'],
            [
                'name' => 'Elena Horvat Pioneerpost',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+353000005201',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@client-portal-farm.test'],
            [
                'name' => 'Jonas Silva Pioneerpost',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+353000005202',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Pioneerpost',
            'legal_name' => 'Pioneerpost Client Portal Farm',
            'tagline' => 'Client Portal Farm in Dublin',
            'brand_color' => '#0f766e',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Ireland',
            'city' => 'Dublin',
            'currency' => 'EUR',
            'address' => '620 Grafton Street, Dublin, Ireland',
            'timezone' => 'Europe/Dublin',
            'locale' => 'en_IE',
            'company_phone' => '+35300000520',
            'company_email' => 'hello@client-portal-farm.test',
            'whatsapp' => '35300000520',
            'service_area' => 'Dublin, Ireland',
            'tax_name' => 'VAT',
            'tax_rate' => '23',
            'invoice_prefix' => 'PION-0520',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ClientPortalFarmRecord::query()->updateOrCreate(
            ['field_code' => 'Client Portal Farm record 1 · Elena Horvat Pioneerpost · Pioneerpost'],
            [
                'field_code' => 'Client Portal Farm record 1 · Elena Horvat Pioneerpost · Pioneerpost',
                'crop_name' => 'Elena Horvat Pioneerpost',
                'irrigated' => true,
                'handler_name' => 'Elena Horvat Pioneerpost',
                'tax_amount' => 320.00,
                'sequence_no' => 72
            ]
        );
        ClientPortalFarmRecord::query()->updateOrCreate(
            ['field_code' => 'Client Portal Farm record 2 · Jonas Silva Pioneerpost · Pioneerpost'],
            [
                'field_code' => 'Client Portal Farm record 2 · Jonas Silva Pioneerpost · Pioneerpost',
                'crop_name' => 'Jonas Silva Pioneerpost',
                'irrigated' => false,
                'handler_name' => 'Jonas Silva Pioneerpost',
                'tax_amount' => 344.00,
                'sequence_no' => 77
            ]
        );
        ClientPortalFarmRecord::query()->updateOrCreate(
            ['field_code' => 'Client Portal Farm record 3 · Ines Horvat Pioneerpost · Pioneerpost'],
            [
                'field_code' => 'Client Portal Farm record 3 · Ines Horvat Pioneerpost · Pioneerpost',
                'crop_name' => 'Ines Horvat Pioneerpost',
                'irrigated' => true,
                'handler_name' => 'Ines Horvat Pioneerpost',
                'tax_amount' => 368.00,
                'sequence_no' => 82
            ]
        );
        ClientPortalFarmRecord::query()->updateOrCreate(
            ['field_code' => 'Client Portal Farm record 4 · Hugo Silva Pioneerpost · Pioneerpost'],
            [
                'field_code' => 'Client Portal Farm record 4 · Hugo Silva Pioneerpost · Pioneerpost',
                'crop_name' => 'Hugo Silva Pioneerpost',
                'irrigated' => false,
                'handler_name' => 'Hugo Silva Pioneerpost',
                'tax_amount' => 392.00,
                'sequence_no' => 87
            ]
        );
        ClientPortalFarmParty::query()->updateOrCreate(
            ['account_name' => 'Client Portal Farm party 1 · Greta Horvat Pioneerpost · Pioneerpost'],
            [
                'account_name' => 'Client Portal Farm party 1 · Greta Horvat Pioneerpost · Pioneerpost',
                'contact_name' => 'Greta Horvat Pioneerpost',
                'credit_ok' => true,
                'approved_flag' => true,
                'source_name' => 'Greta Horvat Pioneerpost',
                'sequence_no' => 72
            ]
        );
        ClientPortalFarmParty::query()->updateOrCreate(
            ['account_name' => 'Client Portal Farm party 2 · Luca Silva Pioneerpost · Pioneerpost'],
            [
                'account_name' => 'Client Portal Farm party 2 · Luca Silva Pioneerpost · Pioneerpost',
                'contact_name' => 'Luca Silva Pioneerpost',
                'credit_ok' => false,
                'approved_flag' => false,
                'source_name' => 'Luca Silva Pioneerpost',
                'sequence_no' => 77
            ]
        );
        ClientPortalFarmParty::query()->updateOrCreate(
            ['account_name' => 'Client Portal Farm party 3 · Freya Horvat Pioneerpost · Pioneerpost'],
            [
                'account_name' => 'Client Portal Farm party 3 · Freya Horvat Pioneerpost · Pioneerpost',
                'contact_name' => 'Freya Horvat Pioneerpost',
                'credit_ok' => true,
                'approved_flag' => true,
                'source_name' => 'Freya Horvat Pioneerpost',
                'sequence_no' => 82
            ]
        );
        ClientPortalFarmParty::query()->updateOrCreate(
            ['account_name' => 'Client Portal Farm party 4 · Mateo Silva Pioneerpost · Pioneerpost'],
            [
                'account_name' => 'Client Portal Farm party 4 · Mateo Silva Pioneerpost · Pioneerpost',
                'contact_name' => 'Mateo Silva Pioneerpost',
                'credit_ok' => false,
                'approved_flag' => false,
                'source_name' => 'Mateo Silva Pioneerpost',
                'sequence_no' => 87
            ]
        );
        ClientPortalFarmCash::query()->updateOrCreate(
            ['money_title' => 'Client Portal Farm cash 1 · Clara Horvat Pioneerpost · Pioneerpost'],
            [
                'money_title' => 'Client Portal Farm cash 1 · Clara Horvat Pioneerpost · Pioneerpost',
                'issued_on' => '2026-12-08',
                'due_on' => '2026-12-08',
                'tax_amount' => 342.00,
                'money_state' => 'draft',
                'late_fee' => 342.00
            ]
        );
        ClientPortalFarmCash::query()->updateOrCreate(
            ['money_title' => 'Client Portal Farm cash 2 · Soren Silva Pioneerpost · Pioneerpost'],
            [
                'money_title' => 'Client Portal Farm cash 2 · Soren Silva Pioneerpost · Pioneerpost',
                'issued_on' => '2026-12-09',
                'due_on' => '2026-12-09',
                'tax_amount' => 366.00,
                'money_state' => 'sent',
                'late_fee' => 366.00
            ]
        );
        ClientPortalFarmCash::query()->updateOrCreate(
            ['money_title' => 'Client Portal Farm cash 3 · Petra Horvat Pioneerpost · Pioneerpost'],
            [
                'money_title' => 'Client Portal Farm cash 3 · Petra Horvat Pioneerpost · Pioneerpost',
                'issued_on' => '2026-12-10',
                'due_on' => '2026-12-10',
                'tax_amount' => 390.00,
                'money_state' => 'partial',
                'late_fee' => 390.00
            ]
        );
        ClientPortalFarmCash::query()->updateOrCreate(
            ['money_title' => 'Client Portal Farm cash 4 · Nolan Silva Pioneerpost · Pioneerpost'],
            [
                'money_title' => 'Client Portal Farm cash 4 · Nolan Silva Pioneerpost · Pioneerpost',
                'issued_on' => '2026-12-11',
                'due_on' => '2026-12-11',
                'tax_amount' => 414.00,
                'money_state' => 'paid',
                'late_fee' => 414.00
            ]
        );
        ClientPortalFarmCrew::query()->updateOrCreate(
            ['crew_name' => 'Client Portal Farm crew 1 · Elena Horvat Pioneerpost · Pioneerpost'],
            [
                'crew_name' => 'Client Portal Farm crew 1 · Elena Horvat Pioneerpost · Pioneerpost',
                'shift_name' => 'open',
                'hourly_rate' => 353.00,
                'review_on' => '2026-12-08',
                'crew_note' => 'Client Portal Farm crew 1 · Elena Horvat Pioneerpost · Pioneerpost is a agriculture row for Pioneerpost in Dublin, Ireland. The amount on this row is 353.00 EUR. It belongs on the Crew · Dublin book and is not reused by another application.',
                'emergency_name' => 'Elena Horvat Pioneerpost'
            ]
        );
        ClientPortalFarmCrew::query()->updateOrCreate(
            ['crew_name' => 'Client Portal Farm crew 2 · Jonas Silva Pioneerpost · Pioneerpost'],
            [
                'crew_name' => 'Client Portal Farm crew 2 · Jonas Silva Pioneerpost · Pioneerpost',
                'shift_name' => 'mid',
                'hourly_rate' => 377.00,
                'review_on' => '2026-12-09',
                'crew_note' => 'Client Portal Farm crew 2 · Jonas Silva Pioneerpost · Pioneerpost is a agriculture row for Pioneerpost in Dublin, Ireland. The amount on this row is 377.00 EUR. It belongs on the Crew · Dublin book and is not reused by another application.',
                'emergency_name' => 'Jonas Silva Pioneerpost'
            ]
        );
        ClientPortalFarmCrew::query()->updateOrCreate(
            ['crew_name' => 'Client Portal Farm crew 3 · Ines Horvat Pioneerpost · Pioneerpost'],
            [
                'crew_name' => 'Client Portal Farm crew 3 · Ines Horvat Pioneerpost · Pioneerpost',
                'shift_name' => 'close',
                'hourly_rate' => 401.00,
                'review_on' => '2026-12-10',
                'crew_note' => 'Client Portal Farm crew 3 · Ines Horvat Pioneerpost · Pioneerpost is a agriculture row for Pioneerpost in Dublin, Ireland. The amount on this row is 401.00 EUR. It belongs on the Crew · Dublin book and is not reused by another application.',
                'emergency_name' => 'Ines Horvat Pioneerpost'
            ]
        );
        ClientPortalFarmCrew::query()->updateOrCreate(
            ['crew_name' => 'Client Portal Farm crew 4 · Hugo Silva Pioneerpost · Pioneerpost'],
            [
                'crew_name' => 'Client Portal Farm crew 4 · Hugo Silva Pioneerpost · Pioneerpost',
                'shift_name' => 'night',
                'hourly_rate' => 425.00,
                'review_on' => '2026-12-11',
                'crew_note' => 'Client Portal Farm crew 4 · Hugo Silva Pioneerpost · Pioneerpost is a agriculture row for Pioneerpost in Dublin, Ireland. The amount on this row is 425.00 EUR. It belongs on the Crew · Dublin book and is not reused by another application.',
                'emergency_name' => 'Hugo Silva Pioneerpost'
            ]
        );
        ClientPortalFarmSupply::query()->updateOrCreate(
            ['supplier_name' => 'Client Portal Farm supply 1 · Greta Horvat Pioneerpost · Pioneerpost'],
            [
                'supplier_name' => 'Client Portal Farm supply 1 · Greta Horvat Pioneerpost · Pioneerpost',
                'sku_code' => 'Dublin Supplier SKU 1',
                'last_cost' => 364.00,
                'contact_name' => 'Greta Horvat Pioneerpost',
                'contract_until' => '2026-12-08',
                'tax_number' => 'Dublin Tax number 1'
            ]
        );
        ClientPortalFarmSupply::query()->updateOrCreate(
            ['supplier_name' => 'Client Portal Farm supply 2 · Luca Silva Pioneerpost · Pioneerpost'],
            [
                'supplier_name' => 'Client Portal Farm supply 2 · Luca Silva Pioneerpost · Pioneerpost',
                'sku_code' => 'Dublin Supplier SKU 2',
                'last_cost' => 388.00,
                'contact_name' => 'Luca Silva Pioneerpost',
                'contract_until' => '2026-12-09',
                'tax_number' => 'Dublin Tax number 2'
            ]
        );
        ClientPortalFarmSupply::query()->updateOrCreate(
            ['supplier_name' => 'Client Portal Farm supply 3 · Freya Horvat Pioneerpost · Pioneerpost'],
            [
                'supplier_name' => 'Client Portal Farm supply 3 · Freya Horvat Pioneerpost · Pioneerpost',
                'sku_code' => 'Dublin Supplier SKU 3',
                'last_cost' => 412.00,
                'contact_name' => 'Freya Horvat Pioneerpost',
                'contract_until' => '2026-12-10',
                'tax_number' => 'Dublin Tax number 3'
            ]
        );
        ClientPortalFarmSupply::query()->updateOrCreate(
            ['supplier_name' => 'Client Portal Farm supply 4 · Mateo Silva Pioneerpost · Pioneerpost'],
            [
                'supplier_name' => 'Client Portal Farm supply 4 · Mateo Silva Pioneerpost · Pioneerpost',
                'sku_code' => 'Dublin Supplier SKU 4',
                'last_cost' => 436.00,
                'contact_name' => 'Mateo Silva Pioneerpost',
                'contract_until' => '2026-12-11',
                'tax_number' => 'Dublin Tax number 4'
            ]
        );
        ClientPortalFarmDiary::query()->updateOrCreate(
            ['entry_title' => 'Client Portal Farm diary 1 · Clara Horvat Pioneerpost · Pioneerpost'],
            [
                'entry_title' => 'Client Portal Farm diary 1 · Clara Horvat Pioneerpost · Pioneerpost',
                'happened_at' => '2026-12-08 08:15:00',
                'follow_up_on' => '2026-12-08',
                'severity' => 'info',
                'next_step' => 'Dublin Next step 1',
                'diary_note' => 'Client Portal Farm diary 1 · Clara Horvat Pioneerpost · Pioneerpost is a agriculture row for Pioneerpost in Dublin, Ireland. The amount on this row is 375.00 EUR. It belongs on the Diary · Pioneerpost book and is not reused by another application.'
            ]
        );
        ClientPortalFarmDiary::query()->updateOrCreate(
            ['entry_title' => 'Client Portal Farm diary 2 · Soren Silva Pioneerpost · Pioneerpost'],
            [
                'entry_title' => 'Client Portal Farm diary 2 · Soren Silva Pioneerpost · Pioneerpost',
                'happened_at' => '2026-12-09 09:15:00',
                'follow_up_on' => '2026-12-09',
                'severity' => 'watch',
                'next_step' => 'Dublin Next step 2',
                'diary_note' => 'Client Portal Farm diary 2 · Soren Silva Pioneerpost · Pioneerpost is a agriculture row for Pioneerpost in Dublin, Ireland. The amount on this row is 399.00 EUR. It belongs on the Diary · Pioneerpost book and is not reused by another application.'
            ]
        );
        ClientPortalFarmDiary::query()->updateOrCreate(
            ['entry_title' => 'Client Portal Farm diary 3 · Petra Horvat Pioneerpost · Pioneerpost'],
            [
                'entry_title' => 'Client Portal Farm diary 3 · Petra Horvat Pioneerpost · Pioneerpost',
                'happened_at' => '2026-12-10 10:15:00',
                'follow_up_on' => '2026-12-10',
                'severity' => 'act',
                'next_step' => 'Dublin Next step 3',
                'diary_note' => 'Client Portal Farm diary 3 · Petra Horvat Pioneerpost · Pioneerpost is a agriculture row for Pioneerpost in Dublin, Ireland. The amount on this row is 423.00 EUR. It belongs on the Diary · Pioneerpost book and is not reused by another application.'
            ]
        );
        ClientPortalFarmDiary::query()->updateOrCreate(
            ['entry_title' => 'Client Portal Farm diary 4 · Nolan Silva Pioneerpost · Pioneerpost'],
            [
                'entry_title' => 'Client Portal Farm diary 4 · Nolan Silva Pioneerpost · Pioneerpost',
                'happened_at' => '2026-12-11 11:15:00',
                'follow_up_on' => '2026-12-11',
                'severity' => 'stop',
                'next_step' => 'Dublin Next step 4',
                'diary_note' => 'Client Portal Farm diary 4 · Nolan Silva Pioneerpost · Pioneerpost is a agriculture row for Pioneerpost in Dublin, Ireland. The amount on this row is 447.00 EUR. It belongs on the Diary · Pioneerpost book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'client-portal-farm-open'],
            [
                'title' => 'How Pioneerpost opens Client Portal Farm',
                'excerpt' => 'For agriculture in Dublin, Pioneerpost uses Client Portal Farm instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Pioneerpost in Dublin runs Client Portal Farm from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'client-portal-farm-monday'],
            [
                'title' => 'Client Portal Farm Monday checklist',
                'category' => 'agriculture',
                'body' => 'Open Client Portal Farm, then Money · Pioneerpost, then Diary · Pioneerpost. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
