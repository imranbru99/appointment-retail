<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\AppointmentRetailRecord;
use App\Models\AppointmentRetailParty;
use App\Models\AppointmentRetailCash;
use App\Models\AppointmentRetailCrew;
use App\Models\AppointmentRetailSupply;
use App\Models\AppointmentRetailDiary;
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
                'name' => 'Fieldworks Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5600000058',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@appointment-retail.test'],
            [
                'name' => 'Mateo Fernandes Fieldworks',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+56000000581',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@appointment-retail.test'],
            [
                'name' => 'Sofia Ibarra Fieldworks',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+56000000582',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Fieldworks',
            'legal_name' => 'Fieldworks Appointment Retail',
            'tagline' => 'Appointment Retail in Santiago',
            'brand_color' => '#0e7490',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Chile',
            'city' => 'Santiago',
            'currency' => 'CLP',
            'address' => '158 Avenida Providencia, Santiago, Chile',
            'timezone' => 'America/Santiago',
            'locale' => 'es_CL',
            'company_phone' => '+5600000058',
            'company_email' => 'hello@appointment-retail.test',
            'whatsapp' => '5600000058',
            'service_area' => 'Santiago, Chile',
            'tax_name' => 'IVA',
            'tax_rate' => '19',
            'invoice_prefix' => 'FIEL-0058',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                AppointmentRetailRecord::query()->updateOrCreate(
            ['visit_title' => 'Appointment Retail record 1 · Mateo Fernandes Fieldworks · Fieldworks'],
            [
                'visit_title' => 'Appointment Retail record 1 · Mateo Fernandes Fieldworks · Fieldworks',
                'booked_for' => '2026-12-05 08:15:00',
                'duration_min' => 60,
                'visit_state' => 'requested',
                'reminder_sent' => true,
                'floor_note' => 'Appointment Retail record 1 · Mateo Fernandes Fieldworks · Fieldworks is a retail row for Fieldworks in Santiago, Chile. The amount on this row is 1142.00 CLP. It belongs on the Appointment Retail book and is not reused by another application.'
            ]
        );
        AppointmentRetailRecord::query()->updateOrCreate(
            ['visit_title' => 'Appointment Retail record 2 · Sofia Ibarra Fieldworks · Fieldworks'],
            [
                'visit_title' => 'Appointment Retail record 2 · Sofia Ibarra Fieldworks · Fieldworks',
                'booked_for' => '2026-12-06 09:15:00',
                'duration_min' => 65,
                'visit_state' => 'confirmed',
                'reminder_sent' => false,
                'floor_note' => 'Appointment Retail record 2 · Sofia Ibarra Fieldworks · Fieldworks is a retail row for Fieldworks in Santiago, Chile. The amount on this row is 1166.00 CLP. It belongs on the Appointment Retail book and is not reused by another application.'
            ]
        );
        AppointmentRetailRecord::query()->updateOrCreate(
            ['visit_title' => 'Appointment Retail record 3 · Camila Fernandes Fieldworks · Fieldworks'],
            [
                'visit_title' => 'Appointment Retail record 3 · Camila Fernandes Fieldworks · Fieldworks',
                'booked_for' => '2026-12-07 10:15:00',
                'duration_min' => 70,
                'visit_state' => 'done',
                'reminder_sent' => true,
                'floor_note' => 'Appointment Retail record 3 · Camila Fernandes Fieldworks · Fieldworks is a retail row for Fieldworks in Santiago, Chile. The amount on this row is 1190.00 CLP. It belongs on the Appointment Retail book and is not reused by another application.'
            ]
        );
        AppointmentRetailRecord::query()->updateOrCreate(
            ['visit_title' => 'Appointment Retail record 4 · Andre Ibarra Fieldworks · Fieldworks'],
            [
                'visit_title' => 'Appointment Retail record 4 · Andre Ibarra Fieldworks · Fieldworks',
                'booked_for' => '2026-12-08 11:15:00',
                'duration_min' => 75,
                'visit_state' => 'missed',
                'reminder_sent' => false,
                'floor_note' => 'Appointment Retail record 4 · Andre Ibarra Fieldworks · Fieldworks is a retail row for Fieldworks in Santiago, Chile. The amount on this row is 1214.00 CLP. It belongs on the Appointment Retail book and is not reused by another application.'
            ]
        );
        AppointmentRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'Appointment Retail party 1 · Lucia Fernandes Fieldworks · Fieldworks'],
            [
                'shopper_name' => 'Appointment Retail party 1 · Lucia Fernandes Fieldworks · Fieldworks',
                'loyalty_code' => 'Santiago Loyalty code 1',
                'visit_count' => 60,
                'last_visit_on' => '2026-12-05',
                'city_name' => 'Lucia Fernandes Fieldworks',
                'reference_code' => 'Santiago Reference 1'
            ]
        );
        AppointmentRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'Appointment Retail party 2 · Diego Ibarra Fieldworks · Fieldworks'],
            [
                'shopper_name' => 'Appointment Retail party 2 · Diego Ibarra Fieldworks · Fieldworks',
                'loyalty_code' => 'Santiago Loyalty code 2',
                'visit_count' => 65,
                'last_visit_on' => '2026-12-06',
                'city_name' => 'Diego Ibarra Fieldworks',
                'reference_code' => 'Santiago Reference 2'
            ]
        );
        AppointmentRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'Appointment Retail party 3 · Valentina Fernandes Fieldworks · Fieldworks'],
            [
                'shopper_name' => 'Appointment Retail party 3 · Valentina Fernandes Fieldworks · Fieldworks',
                'loyalty_code' => 'Santiago Loyalty code 3',
                'visit_count' => 70,
                'last_visit_on' => '2026-12-07',
                'city_name' => 'Valentina Fernandes Fieldworks',
                'reference_code' => 'Santiago Reference 3'
            ]
        );
        AppointmentRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'Appointment Retail party 4 · Noah Ibarra Fieldworks · Fieldworks'],
            [
                'shopper_name' => 'Appointment Retail party 4 · Noah Ibarra Fieldworks · Fieldworks',
                'loyalty_code' => 'Santiago Loyalty code 4',
                'visit_count' => 75,
                'last_visit_on' => '2026-12-08',
                'city_name' => 'Noah Ibarra Fieldworks',
                'reference_code' => 'Santiago Reference 4'
            ]
        );
        AppointmentRetailCash::query()->updateOrCreate(
            ['money_title' => 'Appointment Retail cash 1 · Isabella Fernandes Fieldworks · Fieldworks'],
            [
                'money_title' => 'Appointment Retail cash 1 · Isabella Fernandes Fieldworks · Fieldworks',
                'issued_on' => '2026-12-05',
                'net_amount' => 1164.00,
                'tax_amount' => 1164.00,
                'method_name' => 'cash',
                'reference_code' => 'Santiago Reference 1'
            ]
        );
        AppointmentRetailCash::query()->updateOrCreate(
            ['money_title' => 'Appointment Retail cash 2 · Leo Ibarra Fieldworks · Fieldworks'],
            [
                'money_title' => 'Appointment Retail cash 2 · Leo Ibarra Fieldworks · Fieldworks',
                'issued_on' => '2026-12-06',
                'net_amount' => 1188.00,
                'tax_amount' => 1188.00,
                'method_name' => 'card',
                'reference_code' => 'Santiago Reference 2'
            ]
        );
        AppointmentRetailCash::query()->updateOrCreate(
            ['money_title' => 'Appointment Retail cash 3 · Maya Fernandes Fieldworks · Fieldworks'],
            [
                'money_title' => 'Appointment Retail cash 3 · Maya Fernandes Fieldworks · Fieldworks',
                'issued_on' => '2026-12-07',
                'net_amount' => 1212.00,
                'tax_amount' => 1212.00,
                'method_name' => 'transfer',
                'reference_code' => 'Santiago Reference 3'
            ]
        );
        AppointmentRetailCash::query()->updateOrCreate(
            ['money_title' => 'Appointment Retail cash 4 · Owen Ibarra Fieldworks · Fieldworks'],
            [
                'money_title' => 'Appointment Retail cash 4 · Owen Ibarra Fieldworks · Fieldworks',
                'issued_on' => '2026-12-08',
                'net_amount' => 1236.00,
                'tax_amount' => 1236.00,
                'method_name' => 'credit',
                'reference_code' => 'Santiago Reference 4'
            ]
        );
        AppointmentRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'Appointment Retail crew 1 · Mateo Fernandes Fieldworks · Fieldworks'],
            [
                'crew_name' => 'Appointment Retail crew 1 · Mateo Fernandes Fieldworks · Fieldworks',
                'shift_name' => 'open',
                'phone_no' => 'Santiago Phone 1',
                'skill_name' => 'Mateo Fernandes Fieldworks',
                'badge_code' => 'Santiago Badge 1',
                'language_name' => 'Mateo Fernandes Fieldworks'
            ]
        );
        AppointmentRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'Appointment Retail crew 2 · Sofia Ibarra Fieldworks · Fieldworks'],
            [
                'crew_name' => 'Appointment Retail crew 2 · Sofia Ibarra Fieldworks · Fieldworks',
                'shift_name' => 'mid',
                'phone_no' => 'Santiago Phone 2',
                'skill_name' => 'Sofia Ibarra Fieldworks',
                'badge_code' => 'Santiago Badge 2',
                'language_name' => 'Sofia Ibarra Fieldworks'
            ]
        );
        AppointmentRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'Appointment Retail crew 3 · Camila Fernandes Fieldworks · Fieldworks'],
            [
                'crew_name' => 'Appointment Retail crew 3 · Camila Fernandes Fieldworks · Fieldworks',
                'shift_name' => 'close',
                'phone_no' => 'Santiago Phone 3',
                'skill_name' => 'Camila Fernandes Fieldworks',
                'badge_code' => 'Santiago Badge 3',
                'language_name' => 'Camila Fernandes Fieldworks'
            ]
        );
        AppointmentRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'Appointment Retail crew 4 · Andre Ibarra Fieldworks · Fieldworks'],
            [
                'crew_name' => 'Appointment Retail crew 4 · Andre Ibarra Fieldworks · Fieldworks',
                'shift_name' => 'night',
                'phone_no' => 'Santiago Phone 4',
                'skill_name' => 'Andre Ibarra Fieldworks',
                'badge_code' => 'Santiago Badge 4',
                'language_name' => 'Andre Ibarra Fieldworks'
            ]
        );
        AppointmentRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'Appointment Retail supply 1 · Lucia Fernandes Fieldworks · Fieldworks'],
            [
                'supplier_name' => 'Appointment Retail supply 1 · Lucia Fernandes Fieldworks · Fieldworks',
                'sku_code' => 'Santiago Supplier SKU 1',
                'lead_days' => 60,
                'contract_until' => '2026-12-05',
                'supply_note' => 'Appointment Retail supply 1 · Lucia Fernandes Fieldworks · Fieldworks is a retail row for Fieldworks in Santiago, Chile. The amount on this row is 1186.00 CLP. It belongs on the Suppliers · Appointment Retail book and is not reused by another application.',
                'tax_number' => 'Santiago Tax number 1'
            ]
        );
        AppointmentRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'Appointment Retail supply 2 · Diego Ibarra Fieldworks · Fieldworks'],
            [
                'supplier_name' => 'Appointment Retail supply 2 · Diego Ibarra Fieldworks · Fieldworks',
                'sku_code' => 'Santiago Supplier SKU 2',
                'lead_days' => 65,
                'contract_until' => '2026-12-06',
                'supply_note' => 'Appointment Retail supply 2 · Diego Ibarra Fieldworks · Fieldworks is a retail row for Fieldworks in Santiago, Chile. The amount on this row is 1210.00 CLP. It belongs on the Suppliers · Appointment Retail book and is not reused by another application.',
                'tax_number' => 'Santiago Tax number 2'
            ]
        );
        AppointmentRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'Appointment Retail supply 3 · Valentina Fernandes Fieldworks · Fieldworks'],
            [
                'supplier_name' => 'Appointment Retail supply 3 · Valentina Fernandes Fieldworks · Fieldworks',
                'sku_code' => 'Santiago Supplier SKU 3',
                'lead_days' => 70,
                'contract_until' => '2026-12-07',
                'supply_note' => 'Appointment Retail supply 3 · Valentina Fernandes Fieldworks · Fieldworks is a retail row for Fieldworks in Santiago, Chile. The amount on this row is 1234.00 CLP. It belongs on the Suppliers · Appointment Retail book and is not reused by another application.',
                'tax_number' => 'Santiago Tax number 3'
            ]
        );
        AppointmentRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'Appointment Retail supply 4 · Noah Ibarra Fieldworks · Fieldworks'],
            [
                'supplier_name' => 'Appointment Retail supply 4 · Noah Ibarra Fieldworks · Fieldworks',
                'sku_code' => 'Santiago Supplier SKU 4',
                'lead_days' => 75,
                'contract_until' => '2026-12-08',
                'supply_note' => 'Appointment Retail supply 4 · Noah Ibarra Fieldworks · Fieldworks is a retail row for Fieldworks in Santiago, Chile. The amount on this row is 1258.00 CLP. It belongs on the Suppliers · Appointment Retail book and is not reused by another application.',
                'tax_number' => 'Santiago Tax number 4'
            ]
        );
        AppointmentRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'Appointment Retail diary 1 · Isabella Fernandes Fieldworks · Fieldworks'],
            [
                'entry_title' => 'Appointment Retail diary 1 · Isabella Fernandes Fieldworks · Fieldworks',
                'happened_at' => '2026-12-05 08:15:00',
                'entry_body' => 'Appointment Retail diary 1 · Isabella Fernandes Fieldworks · Fieldworks is a retail row for Fieldworks in Santiago, Chile. The amount on this row is 1197.00 CLP. It belongs on the Diary · Fieldworks book and is not reused by another application.',
                'witness_name' => 'Isabella Fernandes Fieldworks',
                'public_flag' => true,
                'diary_note' => 'Appointment Retail diary 1 · Isabella Fernandes Fieldworks · Fieldworks is a retail row for Fieldworks in Santiago, Chile. The amount on this row is 1197.00 CLP. It belongs on the Diary · Fieldworks book and is not reused by another application.'
            ]
        );
        AppointmentRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'Appointment Retail diary 2 · Leo Ibarra Fieldworks · Fieldworks'],
            [
                'entry_title' => 'Appointment Retail diary 2 · Leo Ibarra Fieldworks · Fieldworks',
                'happened_at' => '2026-12-06 09:15:00',
                'entry_body' => 'Appointment Retail diary 2 · Leo Ibarra Fieldworks · Fieldworks is a retail row for Fieldworks in Santiago, Chile. The amount on this row is 1221.00 CLP. It belongs on the Diary · Fieldworks book and is not reused by another application.',
                'witness_name' => 'Leo Ibarra Fieldworks',
                'public_flag' => false,
                'diary_note' => 'Appointment Retail diary 2 · Leo Ibarra Fieldworks · Fieldworks is a retail row for Fieldworks in Santiago, Chile. The amount on this row is 1221.00 CLP. It belongs on the Diary · Fieldworks book and is not reused by another application.'
            ]
        );
        AppointmentRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'Appointment Retail diary 3 · Maya Fernandes Fieldworks · Fieldworks'],
            [
                'entry_title' => 'Appointment Retail diary 3 · Maya Fernandes Fieldworks · Fieldworks',
                'happened_at' => '2026-12-07 10:15:00',
                'entry_body' => 'Appointment Retail diary 3 · Maya Fernandes Fieldworks · Fieldworks is a retail row for Fieldworks in Santiago, Chile. The amount on this row is 1245.00 CLP. It belongs on the Diary · Fieldworks book and is not reused by another application.',
                'witness_name' => 'Maya Fernandes Fieldworks',
                'public_flag' => true,
                'diary_note' => 'Appointment Retail diary 3 · Maya Fernandes Fieldworks · Fieldworks is a retail row for Fieldworks in Santiago, Chile. The amount on this row is 1245.00 CLP. It belongs on the Diary · Fieldworks book and is not reused by another application.'
            ]
        );
        AppointmentRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'Appointment Retail diary 4 · Owen Ibarra Fieldworks · Fieldworks'],
            [
                'entry_title' => 'Appointment Retail diary 4 · Owen Ibarra Fieldworks · Fieldworks',
                'happened_at' => '2026-12-08 11:15:00',
                'entry_body' => 'Appointment Retail diary 4 · Owen Ibarra Fieldworks · Fieldworks is a retail row for Fieldworks in Santiago, Chile. The amount on this row is 1269.00 CLP. It belongs on the Diary · Fieldworks book and is not reused by another application.',
                'witness_name' => 'Owen Ibarra Fieldworks',
                'public_flag' => false,
                'diary_note' => 'Appointment Retail diary 4 · Owen Ibarra Fieldworks · Fieldworks is a retail row for Fieldworks in Santiago, Chile. The amount on this row is 1269.00 CLP. It belongs on the Diary · Fieldworks book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'appointment-retail-open'],
            [
                'title' => 'How Fieldworks opens Appointment Retail',
                'excerpt' => 'In Santiago, Fieldworks runs Appointment Retail as the daily book of the shop, from the first quote to the paid invoice.',
                'body' => 'Fieldworks in Santiago runs Appointment Retail from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'appointment-retail-monday'],
            [
                'title' => 'Appointment Retail Monday checklist',
                'category' => 'retail',
                'body' => 'Open Appointment Retail, then Money · Fieldworks, then Diary · Fieldworks. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
