<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ProfessionalTimesheetRecord;
use App\Models\ProfessionalTimesheetParty;
use App\Models\ProfessionalTimesheetCash;
use App\Models\ProfessionalTimesheetCrew;
use App\Models\ProfessionalTimesheetSupply;
use App\Models\ProfessionalTimesheetDiary;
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
                'name' => 'Swiftfield Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+23400000675',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@professional-timesheet.test'],
            [
                'name' => 'Amara Osei Swiftfield',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+234000006751',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@professional-timesheet.test'],
            [
                'name' => 'Chika Boateng Swiftfield',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+234000006752',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Swiftfield',
            'legal_name' => 'Swiftfield Professional Timesheet',
            'tagline' => 'Professional Timesheet in Lagos',
            'brand_color' => '#9a3412',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Nigeria',
            'city' => 'Lagos',
            'currency' => 'NGN',
            'address' => '775 Adeola Odeku, Lagos, Nigeria',
            'timezone' => 'Africa/Lagos',
            'locale' => 'en_NG',
            'company_phone' => '+23400000675',
            'company_email' => 'hello@professional-timesheet.test',
            'whatsapp' => '23400000675',
            'service_area' => 'Lagos, Nigeria',
            'tax_name' => 'VAT',
            'tax_rate' => '7.5',
            'invoice_prefix' => 'SWIF-0675',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ProfessionalTimesheetRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Timesheet record 1 · Amara Osei Swiftfield · Swiftfield'],
            [
                'matter_code' => 'Professional Timesheet record 1 · Amara Osei Swiftfield · Swiftfield',
                'opened_on' => '2026-12-01',
                'hours_logged' => 3265.00,
                'reference_code' => 'Lagos Reference 1',
                'tax_amount' => 3265.00,
                'balance_due' => 3265.00
            ]
        );
        ProfessionalTimesheetRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Timesheet record 2 · Chika Boateng Swiftfield · Swiftfield'],
            [
                'matter_code' => 'Professional Timesheet record 2 · Chika Boateng Swiftfield · Swiftfield',
                'opened_on' => '2026-12-02',
                'hours_logged' => 3289.00,
                'reference_code' => 'Lagos Reference 2',
                'tax_amount' => 3289.00,
                'balance_due' => 3289.00
            ]
        );
        ProfessionalTimesheetRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Timesheet record 3 · Kwame Osei Swiftfield · Swiftfield'],
            [
                'matter_code' => 'Professional Timesheet record 3 · Kwame Osei Swiftfield · Swiftfield',
                'opened_on' => '2026-12-03',
                'hours_logged' => 3313.00,
                'reference_code' => 'Lagos Reference 3',
                'tax_amount' => 3313.00,
                'balance_due' => 3313.00
            ]
        );
        ProfessionalTimesheetRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Timesheet record 4 · Amina Boateng Swiftfield · Swiftfield'],
            [
                'matter_code' => 'Professional Timesheet record 4 · Amina Boateng Swiftfield · Swiftfield',
                'opened_on' => '2026-12-04',
                'hours_logged' => 3337.00,
                'reference_code' => 'Lagos Reference 4',
                'tax_amount' => 3337.00,
                'balance_due' => 3337.00
            ]
        );
        ProfessionalTimesheetParty::query()->updateOrCreate(
            ['account_name' => 'Professional Timesheet party 1 · Jelani Osei Swiftfield · Swiftfield'],
            [
                'account_name' => 'Professional Timesheet party 1 · Jelani Osei Swiftfield · Swiftfield',
                'contact_name' => 'Jelani Osei Swiftfield',
                'owner_name' => 'Jelani Osei Swiftfield',
                'location_name' => 'Jelani Osei Swiftfield',
                'approved_flag' => true,
                'external_ref' => 'Lagos External reference 1'
            ]
        );
        ProfessionalTimesheetParty::query()->updateOrCreate(
            ['account_name' => 'Professional Timesheet party 2 · Zuri Boateng Swiftfield · Swiftfield'],
            [
                'account_name' => 'Professional Timesheet party 2 · Zuri Boateng Swiftfield · Swiftfield',
                'contact_name' => 'Zuri Boateng Swiftfield',
                'owner_name' => 'Zuri Boateng Swiftfield',
                'location_name' => 'Zuri Boateng Swiftfield',
                'approved_flag' => false,
                'external_ref' => 'Lagos External reference 2'
            ]
        );
        ProfessionalTimesheetParty::query()->updateOrCreate(
            ['account_name' => 'Professional Timesheet party 3 · Kofi Osei Swiftfield · Swiftfield'],
            [
                'account_name' => 'Professional Timesheet party 3 · Kofi Osei Swiftfield · Swiftfield',
                'contact_name' => 'Kofi Osei Swiftfield',
                'owner_name' => 'Kofi Osei Swiftfield',
                'location_name' => 'Kofi Osei Swiftfield',
                'approved_flag' => true,
                'external_ref' => 'Lagos External reference 3'
            ]
        );
        ProfessionalTimesheetParty::query()->updateOrCreate(
            ['account_name' => 'Professional Timesheet party 4 · Ayo Boateng Swiftfield · Swiftfield'],
            [
                'account_name' => 'Professional Timesheet party 4 · Ayo Boateng Swiftfield · Swiftfield',
                'contact_name' => 'Ayo Boateng Swiftfield',
                'owner_name' => 'Ayo Boateng Swiftfield',
                'location_name' => 'Ayo Boateng Swiftfield',
                'approved_flag' => false,
                'external_ref' => 'Lagos External reference 4'
            ]
        );
        ProfessionalTimesheetCash::query()->updateOrCreate(
            ['payer_name' => 'Professional Timesheet cash 1 · Imani Osei Swiftfield · Swiftfield'],
            [
                'payer_name' => 'Professional Timesheet cash 1 · Imani Osei Swiftfield · Swiftfield',
                'issued_on' => '2026-12-01',
                'chase_on' => '2026-12-01',
                'late_fee' => 3287.00,
                'approved_flag' => true,
                'money_note' => 'Professional Timesheet cash 1 · Imani Osei Swiftfield · Swiftfield is a professional services row for Swiftfield in Lagos, Nigeria. The amount on this row is 3287.00 NGN. It belongs on the Money · Swiftfield book and is not reused by another application.'
            ]
        );
        ProfessionalTimesheetCash::query()->updateOrCreate(
            ['payer_name' => 'Professional Timesheet cash 2 · Thabo Boateng Swiftfield · Swiftfield'],
            [
                'payer_name' => 'Professional Timesheet cash 2 · Thabo Boateng Swiftfield · Swiftfield',
                'issued_on' => '2026-12-02',
                'chase_on' => '2026-12-02',
                'late_fee' => 3311.00,
                'approved_flag' => false,
                'money_note' => 'Professional Timesheet cash 2 · Thabo Boateng Swiftfield · Swiftfield is a professional services row for Swiftfield in Lagos, Nigeria. The amount on this row is 3311.00 NGN. It belongs on the Money · Swiftfield book and is not reused by another application.'
            ]
        );
        ProfessionalTimesheetCash::query()->updateOrCreate(
            ['payer_name' => 'Professional Timesheet cash 3 · Nia Osei Swiftfield · Swiftfield'],
            [
                'payer_name' => 'Professional Timesheet cash 3 · Nia Osei Swiftfield · Swiftfield',
                'issued_on' => '2026-12-03',
                'chase_on' => '2026-12-03',
                'late_fee' => 3335.00,
                'approved_flag' => true,
                'money_note' => 'Professional Timesheet cash 3 · Nia Osei Swiftfield · Swiftfield is a professional services row for Swiftfield in Lagos, Nigeria. The amount on this row is 3335.00 NGN. It belongs on the Money · Swiftfield book and is not reused by another application.'
            ]
        );
        ProfessionalTimesheetCash::query()->updateOrCreate(
            ['payer_name' => 'Professional Timesheet cash 4 · Sefu Boateng Swiftfield · Swiftfield'],
            [
                'payer_name' => 'Professional Timesheet cash 4 · Sefu Boateng Swiftfield · Swiftfield',
                'issued_on' => '2026-12-04',
                'chase_on' => '2026-12-04',
                'late_fee' => 3359.00,
                'approved_flag' => false,
                'money_note' => 'Professional Timesheet cash 4 · Sefu Boateng Swiftfield · Swiftfield is a professional services row for Swiftfield in Lagos, Nigeria. The amount on this row is 3359.00 NGN. It belongs on the Money · Swiftfield book and is not reused by another application.'
            ]
        );
        ProfessionalTimesheetCrew::query()->updateOrCreate(
            ['role_title' => 'Professional Timesheet crew 1 · Amara Osei Swiftfield · Swiftfield'],
            [
                'role_title' => 'Professional Timesheet crew 1 · Amara Osei Swiftfield · Swiftfield',
                'hourly_rate' => 3298.00,
                'phone_no' => 'Lagos Phone 1',
                'station_name' => 'Amara Osei Swiftfield',
                'badge_code' => 'Lagos Badge 1',
                'emergency_name' => 'Amara Osei Swiftfield'
            ]
        );
        ProfessionalTimesheetCrew::query()->updateOrCreate(
            ['role_title' => 'Professional Timesheet crew 2 · Chika Boateng Swiftfield · Swiftfield'],
            [
                'role_title' => 'Professional Timesheet crew 2 · Chika Boateng Swiftfield · Swiftfield',
                'hourly_rate' => 3322.00,
                'phone_no' => 'Lagos Phone 2',
                'station_name' => 'Chika Boateng Swiftfield',
                'badge_code' => 'Lagos Badge 2',
                'emergency_name' => 'Chika Boateng Swiftfield'
            ]
        );
        ProfessionalTimesheetCrew::query()->updateOrCreate(
            ['role_title' => 'Professional Timesheet crew 3 · Kwame Osei Swiftfield · Swiftfield'],
            [
                'role_title' => 'Professional Timesheet crew 3 · Kwame Osei Swiftfield · Swiftfield',
                'hourly_rate' => 3346.00,
                'phone_no' => 'Lagos Phone 3',
                'station_name' => 'Kwame Osei Swiftfield',
                'badge_code' => 'Lagos Badge 3',
                'emergency_name' => 'Kwame Osei Swiftfield'
            ]
        );
        ProfessionalTimesheetCrew::query()->updateOrCreate(
            ['role_title' => 'Professional Timesheet crew 4 · Amina Boateng Swiftfield · Swiftfield'],
            [
                'role_title' => 'Professional Timesheet crew 4 · Amina Boateng Swiftfield · Swiftfield',
                'hourly_rate' => 3370.00,
                'phone_no' => 'Lagos Phone 4',
                'station_name' => 'Amina Boateng Swiftfield',
                'badge_code' => 'Lagos Badge 4',
                'emergency_name' => 'Amina Boateng Swiftfield'
            ]
        );
        ProfessionalTimesheetSupply::query()->updateOrCreate(
            ['item_name' => 'Professional Timesheet supply 1 · Jelani Osei Swiftfield · Swiftfield'],
            [
                'item_name' => 'Professional Timesheet supply 1 · Jelani Osei Swiftfield · Swiftfield',
                'pack_qty' => 47,
                'lead_days' => 47,
                'min_order' => 47,
                'quality_ok' => true,
                'supply_note' => 'Professional Timesheet supply 1 · Jelani Osei Swiftfield · Swiftfield is a professional services row for Swiftfield in Lagos, Nigeria. The amount on this row is 3309.00 NGN. It belongs on the Suppliers · Professional Timesheet book and is not reused by another application.'
            ]
        );
        ProfessionalTimesheetSupply::query()->updateOrCreate(
            ['item_name' => 'Professional Timesheet supply 2 · Zuri Boateng Swiftfield · Swiftfield'],
            [
                'item_name' => 'Professional Timesheet supply 2 · Zuri Boateng Swiftfield · Swiftfield',
                'pack_qty' => 52,
                'lead_days' => 52,
                'min_order' => 52,
                'quality_ok' => false,
                'supply_note' => 'Professional Timesheet supply 2 · Zuri Boateng Swiftfield · Swiftfield is a professional services row for Swiftfield in Lagos, Nigeria. The amount on this row is 3333.00 NGN. It belongs on the Suppliers · Professional Timesheet book and is not reused by another application.'
            ]
        );
        ProfessionalTimesheetSupply::query()->updateOrCreate(
            ['item_name' => 'Professional Timesheet supply 3 · Kofi Osei Swiftfield · Swiftfield'],
            [
                'item_name' => 'Professional Timesheet supply 3 · Kofi Osei Swiftfield · Swiftfield',
                'pack_qty' => 57,
                'lead_days' => 57,
                'min_order' => 57,
                'quality_ok' => true,
                'supply_note' => 'Professional Timesheet supply 3 · Kofi Osei Swiftfield · Swiftfield is a professional services row for Swiftfield in Lagos, Nigeria. The amount on this row is 3357.00 NGN. It belongs on the Suppliers · Professional Timesheet book and is not reused by another application.'
            ]
        );
        ProfessionalTimesheetSupply::query()->updateOrCreate(
            ['item_name' => 'Professional Timesheet supply 4 · Ayo Boateng Swiftfield · Swiftfield'],
            [
                'item_name' => 'Professional Timesheet supply 4 · Ayo Boateng Swiftfield · Swiftfield',
                'pack_qty' => 62,
                'lead_days' => 62,
                'min_order' => 62,
                'quality_ok' => false,
                'supply_note' => 'Professional Timesheet supply 4 · Ayo Boateng Swiftfield · Swiftfield is a professional services row for Swiftfield in Lagos, Nigeria. The amount on this row is 3381.00 NGN. It belongs on the Suppliers · Professional Timesheet book and is not reused by another application.'
            ]
        );
        ProfessionalTimesheetDiary::query()->updateOrCreate(
            ['owner_name' => 'Professional Timesheet diary 1 · Imani Osei Swiftfield · Swiftfield'],
            [
                'owner_name' => 'Professional Timesheet diary 1 · Imani Osei Swiftfield · Swiftfield',
                'entry_body' => 'Professional Timesheet diary 1 · Imani Osei Swiftfield · Swiftfield is a professional services row for Swiftfield in Lagos, Nigeria. The amount on this row is 3320.00 NGN. It belongs on the Diary · Swiftfield book and is not reused by another application.',
                'severity' => 'info',
                'public_flag' => true,
                'next_step' => 'Lagos Next step 1',
                'happened_on' => '2026-12-01'
            ]
        );
        ProfessionalTimesheetDiary::query()->updateOrCreate(
            ['owner_name' => 'Professional Timesheet diary 2 · Thabo Boateng Swiftfield · Swiftfield'],
            [
                'owner_name' => 'Professional Timesheet diary 2 · Thabo Boateng Swiftfield · Swiftfield',
                'entry_body' => 'Professional Timesheet diary 2 · Thabo Boateng Swiftfield · Swiftfield is a professional services row for Swiftfield in Lagos, Nigeria. The amount on this row is 3344.00 NGN. It belongs on the Diary · Swiftfield book and is not reused by another application.',
                'severity' => 'watch',
                'public_flag' => false,
                'next_step' => 'Lagos Next step 2',
                'happened_on' => '2026-12-02'
            ]
        );
        ProfessionalTimesheetDiary::query()->updateOrCreate(
            ['owner_name' => 'Professional Timesheet diary 3 · Nia Osei Swiftfield · Swiftfield'],
            [
                'owner_name' => 'Professional Timesheet diary 3 · Nia Osei Swiftfield · Swiftfield',
                'entry_body' => 'Professional Timesheet diary 3 · Nia Osei Swiftfield · Swiftfield is a professional services row for Swiftfield in Lagos, Nigeria. The amount on this row is 3368.00 NGN. It belongs on the Diary · Swiftfield book and is not reused by another application.',
                'severity' => 'act',
                'public_flag' => true,
                'next_step' => 'Lagos Next step 3',
                'happened_on' => '2026-12-03'
            ]
        );
        ProfessionalTimesheetDiary::query()->updateOrCreate(
            ['owner_name' => 'Professional Timesheet diary 4 · Sefu Boateng Swiftfield · Swiftfield'],
            [
                'owner_name' => 'Professional Timesheet diary 4 · Sefu Boateng Swiftfield · Swiftfield',
                'entry_body' => 'Professional Timesheet diary 4 · Sefu Boateng Swiftfield · Swiftfield is a professional services row for Swiftfield in Lagos, Nigeria. The amount on this row is 3392.00 NGN. It belongs on the Diary · Swiftfield book and is not reused by another application.',
                'severity' => 'stop',
                'public_flag' => false,
                'next_step' => 'Lagos Next step 4',
                'happened_on' => '2026-12-04'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'professional-timesheet-open'],
            [
                'title' => 'How Swiftfield opens Professional Timesheet',
                'excerpt' => 'Swiftfield keeps Professional Timesheet on one screen so a professional services team in Lagos can see jobs, stock, and cash together.',
                'body' => 'Swiftfield in Lagos runs Professional Timesheet from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'professional-timesheet-monday'],
            [
                'title' => 'Professional Timesheet Monday checklist',
                'category' => 'professional services',
                'body' => 'Open Professional Timesheet, then Money · Swiftfield, then Diary · Swiftfield. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
