<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ReviewManagerClinicRecord;
use App\Models\ReviewManagerClinicParty;
use App\Models\ReviewManagerClinicCash;
use App\Models\ReviewManagerClinicCrew;
use App\Models\ReviewManagerClinicSupply;
use App\Models\ReviewManagerClinicDiary;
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
                'name' => 'Lanternandco Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+3300000338',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@review-manager-clinic.test'],
            [
                'name' => 'Elena Lind Lanternandco',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+33000003381',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@review-manager-clinic.test'],
            [
                'name' => 'Jonas Keller Lanternandco',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+33000003382',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Lanternandco',
            'legal_name' => 'Lanternandco Review Manager Clinic',
            'tagline' => 'Review Manager Clinic in Paris',
            'brand_color' => '#14532d',
            'logo_path' => 'brand/logo.svg',
            'country' => 'France',
            'city' => 'Paris',
            'currency' => 'EUR',
            'address' => '438 Rue de Rivoli, Paris, France',
            'timezone' => 'Europe/Paris',
            'locale' => 'fr_FR',
            'company_phone' => '+3300000338',
            'company_email' => 'hello@review-manager-clinic.test',
            'whatsapp' => '3300000338',
            'service_area' => 'Paris, France',
            'tax_name' => 'TVA',
            'tax_rate' => '20',
            'invoice_prefix' => 'LANT-0338',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ReviewManagerClinicRecord::query()->updateOrCreate(
            ['chart_no' => 'Review Manager Clinic record 1 · Elena Lind Lanternandco · Lanternandco'],
            [
                'chart_no' => 'Review Manager Clinic record 1 · Elena Lind Lanternandco · Lanternandco',
                'clinician_name' => 'Elena Lind Lanternandco',
                'fee_amount' => 1662.00,
                'channel_name' => 'Elena Lind Lanternandco',
                'renewal_on' => '2026-12-15',
                'sequence_no' => 70
            ]
        );
        ReviewManagerClinicRecord::query()->updateOrCreate(
            ['chart_no' => 'Review Manager Clinic record 2 · Jonas Keller Lanternandco · Lanternandco'],
            [
                'chart_no' => 'Review Manager Clinic record 2 · Jonas Keller Lanternandco · Lanternandco',
                'clinician_name' => 'Jonas Keller Lanternandco',
                'fee_amount' => 1686.00,
                'channel_name' => 'Jonas Keller Lanternandco',
                'renewal_on' => '2026-12-16',
                'sequence_no' => 75
            ]
        );
        ReviewManagerClinicRecord::query()->updateOrCreate(
            ['chart_no' => 'Review Manager Clinic record 3 · Ines Lind Lanternandco · Lanternandco'],
            [
                'chart_no' => 'Review Manager Clinic record 3 · Ines Lind Lanternandco · Lanternandco',
                'clinician_name' => 'Ines Lind Lanternandco',
                'fee_amount' => 1710.00,
                'channel_name' => 'Ines Lind Lanternandco',
                'renewal_on' => '2026-12-17',
                'sequence_no' => 80
            ]
        );
        ReviewManagerClinicRecord::query()->updateOrCreate(
            ['chart_no' => 'Review Manager Clinic record 4 · Hugo Keller Lanternandco · Lanternandco'],
            [
                'chart_no' => 'Review Manager Clinic record 4 · Hugo Keller Lanternandco · Lanternandco',
                'clinician_name' => 'Hugo Keller Lanternandco',
                'fee_amount' => 1734.00,
                'channel_name' => 'Hugo Keller Lanternandco',
                'renewal_on' => '2026-12-18',
                'sequence_no' => 85
            ]
        );
        ReviewManagerClinicParty::query()->updateOrCreate(
            ['patient_name' => 'Review Manager Clinic party 1 · Greta Lind Lanternandco · Lanternandco'],
            [
                'patient_name' => 'Review Manager Clinic party 1 · Greta Lind Lanternandco · Lanternandco',
                'chart_no' => 'Paris Chart 1',
                'visit_count' => 70,
                'consent_on_file' => true,
                'contact_name' => 'Greta Lind Lanternandco',
                'reference_code' => 'Paris Reference 1'
            ]
        );
        ReviewManagerClinicParty::query()->updateOrCreate(
            ['patient_name' => 'Review Manager Clinic party 2 · Luca Keller Lanternandco · Lanternandco'],
            [
                'patient_name' => 'Review Manager Clinic party 2 · Luca Keller Lanternandco · Lanternandco',
                'chart_no' => 'Paris Chart 2',
                'visit_count' => 75,
                'consent_on_file' => false,
                'contact_name' => 'Luca Keller Lanternandco',
                'reference_code' => 'Paris Reference 2'
            ]
        );
        ReviewManagerClinicParty::query()->updateOrCreate(
            ['patient_name' => 'Review Manager Clinic party 3 · Freya Lind Lanternandco · Lanternandco'],
            [
                'patient_name' => 'Review Manager Clinic party 3 · Freya Lind Lanternandco · Lanternandco',
                'chart_no' => 'Paris Chart 3',
                'visit_count' => 80,
                'consent_on_file' => true,
                'contact_name' => 'Freya Lind Lanternandco',
                'reference_code' => 'Paris Reference 3'
            ]
        );
        ReviewManagerClinicParty::query()->updateOrCreate(
            ['patient_name' => 'Review Manager Clinic party 4 · Mateo Keller Lanternandco · Lanternandco'],
            [
                'patient_name' => 'Review Manager Clinic party 4 · Mateo Keller Lanternandco · Lanternandco',
                'chart_no' => 'Paris Chart 4',
                'visit_count' => 85,
                'consent_on_file' => false,
                'contact_name' => 'Mateo Keller Lanternandco',
                'reference_code' => 'Paris Reference 4'
            ]
        );
        ReviewManagerClinicCash::query()->updateOrCreate(
            ['currency_code' => 'Review Manager Clinic cash 1 · Clara Lind Lanternandco · Lanternandco'],
            [
                'currency_code' => 'Review Manager Clinic cash 1 · Clara Lind Lanternandco · Lanternandco',
                'money_note' => 'Review Manager Clinic cash 1 · Clara Lind Lanternandco · Lanternandco is a healthcare row for Lanternandco in Paris, France. The amount on this row is 1684.00 EUR. It belongs on the Money · Lanternandco book and is not reused by another application.',
                'issued_on' => '2026-12-15',
                'tax_amount' => 1684.00,
                'money_state' => 'draft',
                'chase_on' => '2026-12-15'
            ]
        );
        ReviewManagerClinicCash::query()->updateOrCreate(
            ['currency_code' => 'Review Manager Clinic cash 2 · Soren Keller Lanternandco · Lanternandco'],
            [
                'currency_code' => 'Review Manager Clinic cash 2 · Soren Keller Lanternandco · Lanternandco',
                'money_note' => 'Review Manager Clinic cash 2 · Soren Keller Lanternandco · Lanternandco is a healthcare row for Lanternandco in Paris, France. The amount on this row is 1708.00 EUR. It belongs on the Money · Lanternandco book and is not reused by another application.',
                'issued_on' => '2026-12-16',
                'tax_amount' => 1708.00,
                'money_state' => 'sent',
                'chase_on' => '2026-12-16'
            ]
        );
        ReviewManagerClinicCash::query()->updateOrCreate(
            ['currency_code' => 'Review Manager Clinic cash 3 · Petra Lind Lanternandco · Lanternandco'],
            [
                'currency_code' => 'Review Manager Clinic cash 3 · Petra Lind Lanternandco · Lanternandco',
                'money_note' => 'Review Manager Clinic cash 3 · Petra Lind Lanternandco · Lanternandco is a healthcare row for Lanternandco in Paris, France. The amount on this row is 1732.00 EUR. It belongs on the Money · Lanternandco book and is not reused by another application.',
                'issued_on' => '2026-12-17',
                'tax_amount' => 1732.00,
                'money_state' => 'partial',
                'chase_on' => '2026-12-17'
            ]
        );
        ReviewManagerClinicCash::query()->updateOrCreate(
            ['currency_code' => 'Review Manager Clinic cash 4 · Nolan Keller Lanternandco · Lanternandco'],
            [
                'currency_code' => 'Review Manager Clinic cash 4 · Nolan Keller Lanternandco · Lanternandco',
                'money_note' => 'Review Manager Clinic cash 4 · Nolan Keller Lanternandco · Lanternandco is a healthcare row for Lanternandco in Paris, France. The amount on this row is 1756.00 EUR. It belongs on the Money · Lanternandco book and is not reused by another application.',
                'issued_on' => '2026-12-18',
                'tax_amount' => 1756.00,
                'money_state' => 'paid',
                'chase_on' => '2026-12-18'
            ]
        );
        ReviewManagerClinicCrew::query()->updateOrCreate(
            ['station_name' => 'Review Manager Clinic crew 1 · Elena Lind Lanternandco · Lanternandco'],
            [
                'station_name' => 'Review Manager Clinic crew 1 · Elena Lind Lanternandco · Lanternandco',
                'overtime_ok' => true,
                'badge_code' => 'Paris Badge 1',
                'emergency_name' => 'Elena Lind Lanternandco',
                'shift_name' => 'open',
                'hours_week' => 70
            ]
        );
        ReviewManagerClinicCrew::query()->updateOrCreate(
            ['station_name' => 'Review Manager Clinic crew 2 · Jonas Keller Lanternandco · Lanternandco'],
            [
                'station_name' => 'Review Manager Clinic crew 2 · Jonas Keller Lanternandco · Lanternandco',
                'overtime_ok' => false,
                'badge_code' => 'Paris Badge 2',
                'emergency_name' => 'Jonas Keller Lanternandco',
                'shift_name' => 'mid',
                'hours_week' => 75
            ]
        );
        ReviewManagerClinicCrew::query()->updateOrCreate(
            ['station_name' => 'Review Manager Clinic crew 3 · Ines Lind Lanternandco · Lanternandco'],
            [
                'station_name' => 'Review Manager Clinic crew 3 · Ines Lind Lanternandco · Lanternandco',
                'overtime_ok' => true,
                'badge_code' => 'Paris Badge 3',
                'emergency_name' => 'Ines Lind Lanternandco',
                'shift_name' => 'close',
                'hours_week' => 80
            ]
        );
        ReviewManagerClinicCrew::query()->updateOrCreate(
            ['station_name' => 'Review Manager Clinic crew 4 · Hugo Keller Lanternandco · Lanternandco'],
            [
                'station_name' => 'Review Manager Clinic crew 4 · Hugo Keller Lanternandco · Lanternandco',
                'overtime_ok' => false,
                'badge_code' => 'Paris Badge 4',
                'emergency_name' => 'Hugo Keller Lanternandco',
                'shift_name' => 'night',
                'hours_week' => 85
            ]
        );
        ReviewManagerClinicSupply::query()->updateOrCreate(
            ['sku_code' => 'Review Manager Clinic supply 1 · Greta Lind Lanternandco · Lanternandco'],
            [
                'sku_code' => 'Review Manager Clinic supply 1 · Greta Lind Lanternandco · Lanternandco',
                'contact_name' => 'Greta Lind Lanternandco',
                'min_order' => 70,
                'warehouse_name' => 'Greta Lind Lanternandco',
                'supply_note' => 'Review Manager Clinic supply 1 · Greta Lind Lanternandco · Lanternandco is a healthcare row for Lanternandco in Paris, France. The amount on this row is 1706.00 EUR. It belongs on the Suppliers · Review Manager Clinic book and is not reused by another application.',
                'currency_code' => 'Paris Currency 1'
            ]
        );
        ReviewManagerClinicSupply::query()->updateOrCreate(
            ['sku_code' => 'Review Manager Clinic supply 2 · Luca Keller Lanternandco · Lanternandco'],
            [
                'sku_code' => 'Review Manager Clinic supply 2 · Luca Keller Lanternandco · Lanternandco',
                'contact_name' => 'Luca Keller Lanternandco',
                'min_order' => 75,
                'warehouse_name' => 'Luca Keller Lanternandco',
                'supply_note' => 'Review Manager Clinic supply 2 · Luca Keller Lanternandco · Lanternandco is a healthcare row for Lanternandco in Paris, France. The amount on this row is 1730.00 EUR. It belongs on the Suppliers · Review Manager Clinic book and is not reused by another application.',
                'currency_code' => 'Paris Currency 2'
            ]
        );
        ReviewManagerClinicSupply::query()->updateOrCreate(
            ['sku_code' => 'Review Manager Clinic supply 3 · Freya Lind Lanternandco · Lanternandco'],
            [
                'sku_code' => 'Review Manager Clinic supply 3 · Freya Lind Lanternandco · Lanternandco',
                'contact_name' => 'Freya Lind Lanternandco',
                'min_order' => 80,
                'warehouse_name' => 'Freya Lind Lanternandco',
                'supply_note' => 'Review Manager Clinic supply 3 · Freya Lind Lanternandco · Lanternandco is a healthcare row for Lanternandco in Paris, France. The amount on this row is 1754.00 EUR. It belongs on the Suppliers · Review Manager Clinic book and is not reused by another application.',
                'currency_code' => 'Paris Currency 3'
            ]
        );
        ReviewManagerClinicSupply::query()->updateOrCreate(
            ['sku_code' => 'Review Manager Clinic supply 4 · Mateo Keller Lanternandco · Lanternandco'],
            [
                'sku_code' => 'Review Manager Clinic supply 4 · Mateo Keller Lanternandco · Lanternandco',
                'contact_name' => 'Mateo Keller Lanternandco',
                'min_order' => 85,
                'warehouse_name' => 'Mateo Keller Lanternandco',
                'supply_note' => 'Review Manager Clinic supply 4 · Mateo Keller Lanternandco · Lanternandco is a healthcare row for Lanternandco in Paris, France. The amount on this row is 1778.00 EUR. It belongs on the Suppliers · Review Manager Clinic book and is not reused by another application.',
                'currency_code' => 'Paris Currency 4'
            ]
        );
        ReviewManagerClinicDiary::query()->updateOrCreate(
            ['owner_name' => 'Review Manager Clinic diary 1 · Clara Lind Lanternandco · Lanternandco'],
            [
                'owner_name' => 'Review Manager Clinic diary 1 · Clara Lind Lanternandco · Lanternandco',
                'location_name' => 'Clara Lind Lanternandco',
                'follow_up_on' => '2026-12-15',
                'witness_name' => 'Clara Lind Lanternandco',
                'minutes_spent' => 70,
                'next_step' => 'Paris Next step 1'
            ]
        );
        ReviewManagerClinicDiary::query()->updateOrCreate(
            ['owner_name' => 'Review Manager Clinic diary 2 · Soren Keller Lanternandco · Lanternandco'],
            [
                'owner_name' => 'Review Manager Clinic diary 2 · Soren Keller Lanternandco · Lanternandco',
                'location_name' => 'Soren Keller Lanternandco',
                'follow_up_on' => '2026-12-16',
                'witness_name' => 'Soren Keller Lanternandco',
                'minutes_spent' => 75,
                'next_step' => 'Paris Next step 2'
            ]
        );
        ReviewManagerClinicDiary::query()->updateOrCreate(
            ['owner_name' => 'Review Manager Clinic diary 3 · Petra Lind Lanternandco · Lanternandco'],
            [
                'owner_name' => 'Review Manager Clinic diary 3 · Petra Lind Lanternandco · Lanternandco',
                'location_name' => 'Petra Lind Lanternandco',
                'follow_up_on' => '2026-12-17',
                'witness_name' => 'Petra Lind Lanternandco',
                'minutes_spent' => 80,
                'next_step' => 'Paris Next step 3'
            ]
        );
        ReviewManagerClinicDiary::query()->updateOrCreate(
            ['owner_name' => 'Review Manager Clinic diary 4 · Nolan Keller Lanternandco · Lanternandco'],
            [
                'owner_name' => 'Review Manager Clinic diary 4 · Nolan Keller Lanternandco · Lanternandco',
                'location_name' => 'Nolan Keller Lanternandco',
                'follow_up_on' => '2026-12-18',
                'witness_name' => 'Nolan Keller Lanternandco',
                'minutes_spent' => 85,
                'next_step' => 'Paris Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'review-manager-clinic-open'],
            [
                'title' => 'How Lanternandco opens Review Manager Clinic',
                'excerpt' => 'In Paris, Lanternandco runs Review Manager Clinic as the daily book of the clinic, from the first quote to the paid invoice.',
                'body' => 'Lanternandco in Paris runs Review Manager Clinic from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'review-manager-clinic-monday'],
            [
                'title' => 'Review Manager Clinic Monday checklist',
                'category' => 'healthcare',
                'body' => 'Open Review Manager Clinic, then Money · Lanternandco, then Diary · Lanternandco. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
