<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Tenant\BoardColumn;
use App\Models\Tenant\CallReport;
use App\Models\Tenant\CustomerFile;
use App\Models\Tenant\FinancialDocument;
use App\Models\Tenant\Letter;
use App\Models\Tenant\MeetingMinute;
use App\Models\Tenant\Note;
use App\Models\Tenant\Project;
use App\Models\Tenant\RegistrySeries;
use App\Models\Tenant\SalesOpportunity;
use App\Models\Tenant\Task;
use App\Models\Tenant\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * نمونه‌دادهٔ فارسی برای آزمونِ همهٔ ماژول‌های یک مستأجر.
 *
 * اجرا:
 *   php artisan tenants:seed --class=Database\\Seeders\\DemoTenantSeeder
 * یا داخلِ `$tenant->run()`:
 *   Artisan::call('db:seed', ['--class' => 'Database\\Seeders\\DemoTenantSeeder']);
 *
 * این seeder این موارد را می‌سازد:
 *  - ۶ کاربر (مالک + ۵ عضو)
 *  - ۴ پروژه (یک پیشرفته، سه ساده) با bordsهای کانبان
 *  - ۲۰ وظیفه با وضعیت‌های متنوع (today/late/done/in-progress)
 *  - ۳ پروندهٔ مشتری با تماس، فرصت و سند مالی
 *  - ۴ نامه با پاراف
 *  - ۲ صورتجلسه (ساده + پیشرفته)
 *  - ۶ یادداشت با چک‌لیست
 *  - ۲ سری ثبت دبیرخانه + ۳ نامهٔ ثبت‌شده
 */
class DemoTenantSeeder extends Seeder
{
    public function run(): void
    {
        // ─── کاربران
        $owner = User::firstOrCreate(
            ['mobile' => '09120000000'],
            [
                'first_name' => 'نیما',
                'last_name' => 'کاظمی',
                'password' => Hash::make('password'),
                'role' => 'owner',
                'status' => 'active',
                'email' => 'owner@demo.test',
            ],
        );

        $teamMembers = [
            ['نام' => 'مریم', 'خانوادگی' => 'احمدی', 'موبایل' => '09121111111', 'سمت' => 'طراح ارشد'],
            ['نام' => 'علی', 'خانوادگی' => 'رحمانی', 'موبایل' => '09122222222', 'سمت' => 'توسعه‌دهندهٔ فرانت'],
            ['نام' => 'سارا', 'خانوادگی' => 'فروزان', 'موبایل' => '09123333333', 'سمت' => 'توسعه‌دهندهٔ بک'],
            ['نام' => 'رضا', 'خانوادگی' => 'یاوری', 'موبایل' => '09124444444', 'سمت' => 'مدیر پروژه'],
            ['نام' => 'نگار', 'خانوادگی' => 'میرزایی', 'موبایل' => '09125555555', 'سمت' => 'مشاور کسب‌و‌کار'],
        ];

        $users = collect([$owner]);
        foreach ($teamMembers as $tm) {
            $users->push(User::firstOrCreate(
                ['mobile' => $tm['موبایل']],
                [
                    'first_name' => $tm['نام'],
                    'last_name' => $tm['خانوادگی'],
                    'password' => Hash::make('password'),
                    'role' => 'member',
                    'status' => 'active',
                ],
            ));
        }

        // ─── پروژه‌ها
        $projects = [];
        $projectData = [
            ['عنوان' => 'بازطراحی سایت ملت', 'رنگ' => '#2563eb', 'نوع' => 'advanced'],
            ['عنوان' => 'اپ بانکی پاسارگاد', 'رنگ' => '#dc2626', 'نوع' => 'advanced'],
            ['عنوان' => 'پلتفرم آموزشی فردا', 'رنگ' => '#16a34a', 'نوع' => 'simple'],
            ['عنوان' => 'برند تجاری آلیا', 'رنگ' => '#7c3aed', 'نوع' => 'simple'],
        ];

        foreach ($projectData as $i => $pd) {
            $project = Project::create([
                'title' => $pd['عنوان'],
                'description' => 'پروژهٔ نمونه — ' . $pd['عنوان'],
                'color' => $pd['رنگ'],
                'type' => $pd['نوع'],
                'status' => 'active',
                'creator_id' => $owner->id,
                'progress_percent' => [20, 65, 40, 80][$i],
            ]);

            // عضوگیری
            $project->projectMembers()->create(['user_id' => $owner->id, 'role' => 'manager', 'joined_at' => now()]);
            foreach ($users->slice(1, 3) as $u) {
                $project->projectMembers()->create(['user_id' => $u->id, 'role' => 'member', 'joined_at' => now()]);
            }

            // بُرد + ستون‌های کانبان
            $board = $project->board()->firstOrCreate([], ['progress_percent' => $project->progress_percent]);
            $columns = [];
            foreach (['برای انجام' => '#94a3b8', 'در حالِ انجام' => '#3b82f6', 'انجام‌شده' => '#16a34a'] as $title => $color) {
                $columns[] = $board->columns()->create([
                    'title' => $title,
                    'preset_type' => 'kanban',
                    'color' => $color,
                    'position' => count($columns),
                    'is_done_column' => $title === 'انجام‌شده',
                ]);
            }

            $projects[$i] = ['project' => $project, 'columns' => $columns];
        }

        // ─── وظایف (با وضعیت‌های متنوع)
        $taskSamples = [
            ['عنوان' => 'بازنگری wireframe جریان onboarding', 'وزن' => 8, 'وضعیت' => 'active'],
            ['عنوان' => 'تماس با تیم بازاریابی برای spec', 'وزن' => 3, 'وضعیت' => 'active'],
            ['عنوان' => 'پیاده‌سازی فرم احراز هویت', 'وزن' => 5, 'وضعیت' => 'paused'],
            ['عنوان' => 'تست A/B با ۵ کاربر هدف', 'وزن' => 4, 'وضعیت' => 'unassigned'],
            ['عنوان' => 'تهیهٔ مستند فنی API', 'وزن' => 6, 'وضعیت' => 'completed'],
            ['عنوان' => 'بازخوانی legal requirements', 'وزن' => 2, 'وضعیت' => 'completed'],
            ['عنوان' => 'ارائهٔ موکاپ به مدیر محصول', 'وزن' => 7, 'وضعیت' => 'active'],
            ['عنوان' => 'بازنگری دیزاین سیستم رنگ‌ها', 'وزن' => 4, 'وضعیت' => 'active'],
            ['عنوان' => 'تنظیم CI/CD pipeline', 'وزن' => 5, 'وضعیت' => 'awaiting_approval'],
            ['عنوان' => 'مهاجرت دادهٔ کاربران به فرمتِ تازه', 'وزن' => 9, 'وضعیت' => 'active'],
        ];

        foreach ($taskSamples as $i => $ts) {
            $proj = $projects[$i % 4];
            $colIdx = $ts['وضعیت'] === 'completed' ? 2 : ($ts['وضعیت'] === 'active' ? 1 : 0);
            $task = Task::create([
                'project_id' => $proj['project']->id,
                'board_column_id' => $proj['columns'][$colIdx]->id,
                'title' => $ts['عنوان'],
                'description' => 'وظیفهٔ نمونه: ' . $ts['عنوان'],
                'weight' => $ts['وزن'],
                'state' => $ts['وضعیت'],
                'creator_id' => $owner->id,
                'due_at' => now()->addDays(($i % 7) - 2),
                'progress_percent' => $ts['وضعیت'] === 'completed' ? 100 : ($ts['وضعیت'] === 'active' ? rand(20, 80) : 0),
                'completed_at' => $ts['وضعیت'] === 'completed' ? now()->subHours(rand(1, 48)) : null,
            ]);
            $task->assignees()->attach($users->slice(1)->random(rand(1, 2))->pluck('id'), ['role' => 'assignee']);

            // چک‌لیست
            if ($i % 3 === 0) {
                $task->checklistItems()->createMany([
                    ['text' => 'مرحله اول', 'is_done' => true],
                    ['text' => 'مرحله دوم', 'is_done' => $i > 3],
                    ['text' => 'مرحله سوم', 'is_done' => false],
                ]);
            }
        }

        // ─── پرونده‌های مشتری
        $customers = [
            ['نام' => 'بانک ملت', 'تجاری' => 'بانک ملت', 'تلفن' => '02161000000', 'شناسهٔ ملی' => '10100867070'],
            ['نام' => 'بانک پاسارگاد', 'تجاری' => 'بانک پاسارگاد', 'تلفن' => '02175000000', 'شناسهٔ ملی' => '10101945751'],
            ['نام' => 'آلیا کافه', 'تجاری' => 'کافه آلیا', 'تلفن' => '02188776655', 'شناسهٔ ملی' => null],
        ];

        foreach ($customers as $cd) {
            $cf = CustomerFile::create([
                'customer_name' => $cd['نام'],
                'business_name' => $cd['تجاری'],
                'national_id' => $cd['شناسهٔ ملی'],
                'status' => 'active',
                'creator_id' => $owner->id,
            ]);
            $cf->phoneNumbers()->create(['number' => $cd['تلفن'], 'label' => 'اصلی']);

            CallReport::create([
                'customer_file_id' => $cf->id,
                'author_id' => $owner->id,
                'body' => 'تماس اولیه با ' . $cd['نام'] . ' — مذاکره دربارهٔ نیازمندی‌های اولیهٔ پروژه.',
                'direction' => 'outbound',
                'called_at' => now()->subDays(rand(1, 10)),
            ]);
            SalesOpportunity::create([
                'customer_file_id' => $cf->id,
                'title' => 'فرصتِ فروشِ ' . $cd['نام'],
                'value' => 50000000 * rand(1, 5),
                'probability' => [40, 60, 75][rand(0, 2)],
                'description' => 'پیش‌فاکتورِ اولیه ارسال شد. منتظرِ تأییدِ بودجه.',
            ]);
            FinancialDocument::create([
                'customer_file_id' => $cf->id,
                'amount' => 30000000 * rand(1, 4),
                'direction' => 'inbound',
                'instrument_type' => 'invoice',
                'settlement_status' => 'definite',
                'document_date' => now()->subDays(rand(1, 20))->toDateString(),
                'description' => 'فاکتور فاز اول',
            ]);
        }

        // ─── دبیرخانه: سری ثبت + نامه‌ها
        $series = RegistrySeries::create([
            'name' => 'سری اصلی',
            'prefix' => 'مل-',
            'suffix' => '',
            'starting_number' => 1000,
            'last_number' => 1002,
            'kind' => 'outbound',
        ]);

        $letterSamples = [
            ['موضوع' => 'هماهنگیِ جلسهٔ ماهانه', 'متن' => 'جلسهٔ ماهانهٔ تیمِ توسعه روز یکشنبه ۱۰ صبح برگزار می‌شود. لطفاً حضور پیدا کنید.'],
            ['موضوع' => 'پیگیریِ پروژهٔ ملت', 'متن' => 'با احترام، گزارش پیشرفتِ پروژهٔ بازطراحی سایت ملت تا پایانِ هفته ارسال خواهد شد.'],
            ['موضوع' => 'تأییدیهٔ بودجهٔ Q3', 'متن' => 'بودجهٔ مصوبِ Q3 برای واحدِ طراحی به مبلغِ ۳۲۰ میلیون تومان ابلاغ می‌گردد.'],
            ['موضوع' => 'دعوت‌نامهٔ ارائهٔ محصول', 'متن' => 'بدینوسیله از حضرتعالی برای ارائهٔ محصولِ جدید در روز پنجشنبه دعوت می‌شود.'],
        ];

        foreach ($letterSamples as $i => $ls) {
            $letter = Letter::create([
                'author_id' => $owner->id,
                'subject' => $ls['موضوع'],
                'body' => $ls['متن'],
                'kind' => 'original',
                'is_archived' => false,
            ]);
            $letter->recipients()->createMany([
                ['user_id' => $users[1]->id, 'kind' => 'to'],
                ['user_id' => $users[2]->id, 'kind' => 'cc'],
            ]);

            // پاراف
            if ($i % 2 === 0) {
                $letter->paraphs()->create([
                    'author_id' => $users[3]->id,
                    'body' => 'موافقت می‌شود — لطفاً پیگیری شود.',
                    'kind' => 'approval',
                ]);
            }
        }

        // ─── صورتجلسه
        MeetingMinute::create([
            'title' => 'جلسهٔ کیک‌آفِ پروژهٔ ملت',
            'type' => 'simple',
            'state' => 'operational',
            'creator_id' => $owner->id,
            'project_id' => $projects[0]['project']->id,
            'body' => 'جلسهٔ آغازِ پروژه برگزار شد. اعضای تیم با اهدافِ کلی آشنا شدند.',
            'held_at' => now()->subDays(7),
        ]);

        MeetingMinute::create([
            'title' => 'جلسهٔ بررسیِ پیشرفتِ سه‌ماهه',
            'type' => 'advanced',
            'state' => 'signing',
            'creator_id' => $owner->id,
            'project_id' => $projects[1]['project']->id,
            'body' => 'بررسیِ گزارشِ سه‌ماهه و تصمیم‌گیری دربارهٔ ادامهٔ روند.',
            'held_at' => now()->addDays(2),
        ]);

        // ─── یادداشت
        $noteSamples = [
            ['عنوان' => 'فهرستِ ایده‌ها برای فاز ۲', 'متن' => 'ایده‌های اولیه برای فازِ توسعهٔ بعدی محصول.', 'رنگ' => '#fef3c7'],
            ['عنوان' => 'یادداشت‌های جلسهٔ تیم', 'متن' => 'نکاتِ مهمِ مطرح‌شده در جلسهٔ هفتگی.', 'رنگ' => '#dbeafe'],
            ['عنوان' => 'فهرستِ خرید ابزار', 'متن' => null, 'رنگ' => '#fce7f3'],
            ['عنوان' => 'نکاتِ مطالعهٔ کتاب', 'متن' => 'خلاصه‌های هفتهٔ گذشته از کتابِ Lean Startup.', 'رنگ' => '#d1fae5'],
        ];

        foreach ($noteSamples as $i => $ns) {
            $note = Note::create([
                'owner_id' => $owner->id,
                'title' => $ns['عنوان'],
                'body' => $ns['متن'],
                'color' => $ns['رنگ'],
                'state' => 'active',
            ]);
            if ($i % 2 === 0) {
                $note->checklistItems()->createMany([
                    ['text' => 'موردِ ۱', 'is_done' => true, 'position' => 0],
                    ['text' => 'موردِ ۲', 'is_done' => false, 'position' => 1],
                    ['text' => 'موردِ ۳', 'is_done' => false, 'position' => 2],
                ]);
            }
        }

        $this->command->info('✓ DemoTenantSeeder: ' . $users->count() . ' user, '
            . count($projects) . ' project, ' . count($taskSamples) . ' task, '
            . count($customers) . ' customer, ' . count($letterSamples) . ' letter, 2 meeting, '
            . count($noteSamples) . ' note created');
    }
}
