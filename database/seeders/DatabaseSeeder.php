<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\WeeklySchoolReviewRecord;
use App\Models\WeeklySchoolReviewParty;
use App\Models\WeeklySchoolReviewCash;
use App\Models\WeeklySchoolReviewCrew;
use App\Models\WeeklySchoolReviewSupply;
use App\Models\WeeklySchoolReviewDiary;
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
                'name' => 'Pioneerroom Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+9100000370',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@weekly-school-review.test'],
            [
                'name' => 'Amina Ali Pioneerroom',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+91000003701',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@weekly-school-review.test'],
            [
                'name' => 'Yusuf Akter Pioneerroom',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+91000003702',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Pioneerroom',
            'legal_name' => 'Pioneerroom Weekly School Review',
            'tagline' => 'Weekly School Review in Mumbai',
            'brand_color' => '#0e7490',
            'logo_path' => 'brand/logo.svg',
            'country' => 'India',
            'city' => 'Mumbai',
            'currency' => 'INR',
            'address' => '470 Linking Road, Mumbai, India',
            'timezone' => 'Asia/Kolkata',
            'locale' => 'en_IN',
            'company_phone' => '+9100000370',
            'company_email' => 'hello@weekly-school-review.test',
            'whatsapp' => '9100000370',
            'service_area' => 'Mumbai, India',
            'tax_name' => 'GST',
            'tax_rate' => '18',
            'invoice_prefix' => 'PION-0370',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                WeeklySchoolReviewRecord::query()->updateOrCreate(
            ['student_code' => 'Weekly School Review record 1 · Amina Ali Pioneerroom · Pioneerroom'],
            [
                'student_code' => 'Weekly School Review record 1 · Amina Ali Pioneerroom · Pioneerroom',
                'course_name' => 'Amina Ali Pioneerroom',
                'session_on' => '2026-12-20',
                'present_flag' => true,
                'window_end' => '2026-12-20 08:15:00',
                'condition_note' => 'Weekly School Review record 1 · Amina Ali Pioneerroom · Pioneerroom is a education row for Pioneerroom in Mumbai, India. The amount on this row is 2270.00 INR. It belongs on the Weekly School Review book and is not reused by another application.'
            ]
        );
        WeeklySchoolReviewRecord::query()->updateOrCreate(
            ['student_code' => 'Weekly School Review record 2 · Yusuf Akter Pioneerroom · Pioneerroom'],
            [
                'student_code' => 'Weekly School Review record 2 · Yusuf Akter Pioneerroom · Pioneerroom',
                'course_name' => 'Yusuf Akter Pioneerroom',
                'session_on' => '2026-12-21',
                'present_flag' => false,
                'window_end' => '2026-12-21 09:15:00',
                'condition_note' => 'Weekly School Review record 2 · Yusuf Akter Pioneerroom · Pioneerroom is a education row for Pioneerroom in Mumbai, India. The amount on this row is 2294.00 INR. It belongs on the Weekly School Review book and is not reused by another application.'
            ]
        );
        WeeklySchoolReviewRecord::query()->updateOrCreate(
            ['student_code' => 'Weekly School Review record 3 · Noor Ali Pioneerroom · Pioneerroom'],
            [
                'student_code' => 'Weekly School Review record 3 · Noor Ali Pioneerroom · Pioneerroom',
                'course_name' => 'Noor Ali Pioneerroom',
                'session_on' => '2026-12-22',
                'present_flag' => true,
                'window_end' => '2026-12-22 10:15:00',
                'condition_note' => 'Weekly School Review record 3 · Noor Ali Pioneerroom · Pioneerroom is a education row for Pioneerroom in Mumbai, India. The amount on this row is 2318.00 INR. It belongs on the Weekly School Review book and is not reused by another application.'
            ]
        );
        WeeklySchoolReviewRecord::query()->updateOrCreate(
            ['student_code' => 'Weekly School Review record 4 · Farid Akter Pioneerroom · Pioneerroom'],
            [
                'student_code' => 'Weekly School Review record 4 · Farid Akter Pioneerroom · Pioneerroom',
                'course_name' => 'Farid Akter Pioneerroom',
                'session_on' => '2026-12-23',
                'present_flag' => false,
                'window_end' => '2026-12-23 11:15:00',
                'condition_note' => 'Weekly School Review record 4 · Farid Akter Pioneerroom · Pioneerroom is a education row for Pioneerroom in Mumbai, India. The amount on this row is 2342.00 INR. It belongs on the Weekly School Review book and is not reused by another application.'
            ]
        );
        WeeklySchoolReviewParty::query()->updateOrCreate(
            ['learner_name' => 'Weekly School Review party 1 · Hana Ali Pioneerroom · Pioneerroom'],
            [
                'learner_name' => 'Weekly School Review party 1 · Hana Ali Pioneerroom · Pioneerroom',
                'guardian_name' => 'Hana Ali Pioneerroom',
                'attendance_pct' => 12,
                'active_student' => true,
                'account_name' => 'Hana Ali Pioneerroom',
                'balance_due' => 2281.00
            ]
        );
        WeeklySchoolReviewParty::query()->updateOrCreate(
            ['learner_name' => 'Weekly School Review party 2 · Imran Akter Pioneerroom · Pioneerroom'],
            [
                'learner_name' => 'Weekly School Review party 2 · Imran Akter Pioneerroom · Pioneerroom',
                'guardian_name' => 'Imran Akter Pioneerroom',
                'attendance_pct' => 17,
                'active_student' => false,
                'account_name' => 'Imran Akter Pioneerroom',
                'balance_due' => 2305.00
            ]
        );
        WeeklySchoolReviewParty::query()->updateOrCreate(
            ['learner_name' => 'Weekly School Review party 3 · Sadia Ali Pioneerroom · Pioneerroom'],
            [
                'learner_name' => 'Weekly School Review party 3 · Sadia Ali Pioneerroom · Pioneerroom',
                'guardian_name' => 'Sadia Ali Pioneerroom',
                'attendance_pct' => 22,
                'active_student' => true,
                'account_name' => 'Sadia Ali Pioneerroom',
                'balance_due' => 2329.00
            ]
        );
        WeeklySchoolReviewParty::query()->updateOrCreate(
            ['learner_name' => 'Weekly School Review party 4 · Rahim Akter Pioneerroom · Pioneerroom'],
            [
                'learner_name' => 'Weekly School Review party 4 · Rahim Akter Pioneerroom · Pioneerroom',
                'guardian_name' => 'Rahim Akter Pioneerroom',
                'attendance_pct' => 27,
                'active_student' => false,
                'account_name' => 'Rahim Akter Pioneerroom',
                'balance_due' => 2353.00
            ]
        );
        WeeklySchoolReviewCash::query()->updateOrCreate(
            ['currency_code' => 'Weekly School Review cash 1 · Lamia Ali Pioneerroom · Pioneerroom'],
            [
                'currency_code' => 'Weekly School Review cash 1 · Lamia Ali Pioneerroom · Pioneerroom',
                'late_fee' => 2292.00,
                'due_on' => '2026-12-20',
                'net_amount' => 2292.00,
                'method_name' => 'cash',
                'receipt_sent' => true
            ]
        );
        WeeklySchoolReviewCash::query()->updateOrCreate(
            ['currency_code' => 'Weekly School Review cash 2 · Kabir Akter Pioneerroom · Pioneerroom'],
            [
                'currency_code' => 'Weekly School Review cash 2 · Kabir Akter Pioneerroom · Pioneerroom',
                'late_fee' => 2316.00,
                'due_on' => '2026-12-21',
                'net_amount' => 2316.00,
                'method_name' => 'card',
                'receipt_sent' => false
            ]
        );
        WeeklySchoolReviewCash::query()->updateOrCreate(
            ['currency_code' => 'Weekly School Review cash 3 · Nusrat Ali Pioneerroom · Pioneerroom'],
            [
                'currency_code' => 'Weekly School Review cash 3 · Nusrat Ali Pioneerroom · Pioneerroom',
                'late_fee' => 2340.00,
                'due_on' => '2026-12-22',
                'net_amount' => 2340.00,
                'method_name' => 'transfer',
                'receipt_sent' => true
            ]
        );
        WeeklySchoolReviewCash::query()->updateOrCreate(
            ['currency_code' => 'Weekly School Review cash 4 · Tariq Akter Pioneerroom · Pioneerroom'],
            [
                'currency_code' => 'Weekly School Review cash 4 · Tariq Akter Pioneerroom · Pioneerroom',
                'late_fee' => 2364.00,
                'due_on' => '2026-12-23',
                'net_amount' => 2364.00,
                'method_name' => 'credit',
                'receipt_sent' => false
            ]
        );
        WeeklySchoolReviewCrew::query()->updateOrCreate(
            ['station_name' => 'Weekly School Review crew 1 · Amina Ali Pioneerroom · Pioneerroom'],
            [
                'station_name' => 'Weekly School Review crew 1 · Amina Ali Pioneerroom · Pioneerroom',
                'badge_code' => 'Mumbai Badge 1',
                'emergency_name' => 'Amina Ali Pioneerroom',
                'hourly_rate' => 2303.00,
                'hired_on' => '2026-12-20',
                'hours_week' => 12
            ]
        );
        WeeklySchoolReviewCrew::query()->updateOrCreate(
            ['station_name' => 'Weekly School Review crew 2 · Yusuf Akter Pioneerroom · Pioneerroom'],
            [
                'station_name' => 'Weekly School Review crew 2 · Yusuf Akter Pioneerroom · Pioneerroom',
                'badge_code' => 'Mumbai Badge 2',
                'emergency_name' => 'Yusuf Akter Pioneerroom',
                'hourly_rate' => 2327.00,
                'hired_on' => '2026-12-21',
                'hours_week' => 17
            ]
        );
        WeeklySchoolReviewCrew::query()->updateOrCreate(
            ['station_name' => 'Weekly School Review crew 3 · Noor Ali Pioneerroom · Pioneerroom'],
            [
                'station_name' => 'Weekly School Review crew 3 · Noor Ali Pioneerroom · Pioneerroom',
                'badge_code' => 'Mumbai Badge 3',
                'emergency_name' => 'Noor Ali Pioneerroom',
                'hourly_rate' => 2351.00,
                'hired_on' => '2026-12-22',
                'hours_week' => 22
            ]
        );
        WeeklySchoolReviewCrew::query()->updateOrCreate(
            ['station_name' => 'Weekly School Review crew 4 · Farid Akter Pioneerroom · Pioneerroom'],
            [
                'station_name' => 'Weekly School Review crew 4 · Farid Akter Pioneerroom · Pioneerroom',
                'badge_code' => 'Mumbai Badge 4',
                'emergency_name' => 'Farid Akter Pioneerroom',
                'hourly_rate' => 2375.00,
                'hired_on' => '2026-12-23',
                'hours_week' => 27
            ]
        );
        WeeklySchoolReviewSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Weekly School Review supply 1 · Hana Ali Pioneerroom · Pioneerroom'],
            [
                'warehouse_name' => 'Weekly School Review supply 1 · Hana Ali Pioneerroom · Pioneerroom',
                'pack_qty' => 12,
                'lead_days' => 12,
                'min_order' => 12,
                'contract_until' => '2026-12-20',
                'quality_ok' => true
            ]
        );
        WeeklySchoolReviewSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Weekly School Review supply 2 · Imran Akter Pioneerroom · Pioneerroom'],
            [
                'warehouse_name' => 'Weekly School Review supply 2 · Imran Akter Pioneerroom · Pioneerroom',
                'pack_qty' => 17,
                'lead_days' => 17,
                'min_order' => 17,
                'contract_until' => '2026-12-21',
                'quality_ok' => false
            ]
        );
        WeeklySchoolReviewSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Weekly School Review supply 3 · Sadia Ali Pioneerroom · Pioneerroom'],
            [
                'warehouse_name' => 'Weekly School Review supply 3 · Sadia Ali Pioneerroom · Pioneerroom',
                'pack_qty' => 22,
                'lead_days' => 22,
                'min_order' => 22,
                'contract_until' => '2026-12-22',
                'quality_ok' => true
            ]
        );
        WeeklySchoolReviewSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Weekly School Review supply 4 · Rahim Akter Pioneerroom · Pioneerroom'],
            [
                'warehouse_name' => 'Weekly School Review supply 4 · Rahim Akter Pioneerroom · Pioneerroom',
                'pack_qty' => 27,
                'lead_days' => 27,
                'min_order' => 27,
                'contract_until' => '2026-12-23',
                'quality_ok' => false
            ]
        );
        WeeklySchoolReviewDiary::query()->updateOrCreate(
            ['owner_name' => 'Weekly School Review diary 1 · Lamia Ali Pioneerroom · Pioneerroom'],
            [
                'owner_name' => 'Weekly School Review diary 1 · Lamia Ali Pioneerroom · Pioneerroom',
                'closed_flag' => true,
                'witness_name' => 'Lamia Ali Pioneerroom',
                'attachment_ref' => 'Mumbai File reference 1',
                'cost_impact' => 2325.00,
                'next_step' => 'Mumbai Next step 1'
            ]
        );
        WeeklySchoolReviewDiary::query()->updateOrCreate(
            ['owner_name' => 'Weekly School Review diary 2 · Kabir Akter Pioneerroom · Pioneerroom'],
            [
                'owner_name' => 'Weekly School Review diary 2 · Kabir Akter Pioneerroom · Pioneerroom',
                'closed_flag' => false,
                'witness_name' => 'Kabir Akter Pioneerroom',
                'attachment_ref' => 'Mumbai File reference 2',
                'cost_impact' => 2349.00,
                'next_step' => 'Mumbai Next step 2'
            ]
        );
        WeeklySchoolReviewDiary::query()->updateOrCreate(
            ['owner_name' => 'Weekly School Review diary 3 · Nusrat Ali Pioneerroom · Pioneerroom'],
            [
                'owner_name' => 'Weekly School Review diary 3 · Nusrat Ali Pioneerroom · Pioneerroom',
                'closed_flag' => true,
                'witness_name' => 'Nusrat Ali Pioneerroom',
                'attachment_ref' => 'Mumbai File reference 3',
                'cost_impact' => 2373.00,
                'next_step' => 'Mumbai Next step 3'
            ]
        );
        WeeklySchoolReviewDiary::query()->updateOrCreate(
            ['owner_name' => 'Weekly School Review diary 4 · Tariq Akter Pioneerroom · Pioneerroom'],
            [
                'owner_name' => 'Weekly School Review diary 4 · Tariq Akter Pioneerroom · Pioneerroom',
                'closed_flag' => false,
                'witness_name' => 'Tariq Akter Pioneerroom',
                'attachment_ref' => 'Mumbai File reference 4',
                'cost_impact' => 2397.00,
                'next_step' => 'Mumbai Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'weekly-school-review-open'],
            [
                'title' => 'How Pioneerroom opens Weekly School Review',
                'excerpt' => 'In Mumbai, Pioneerroom runs Weekly School Review as the daily book of the campus, from the first quote to the paid invoice.',
                'body' => 'Pioneerroom in Mumbai runs Weekly School Review from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'weekly-school-review-monday'],
            [
                'title' => 'Weekly School Review Monday checklist',
                'category' => 'education',
                'body' => 'Open Weekly School Review, then Money · Pioneerroom, then Diary · Pioneerroom. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
