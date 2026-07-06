<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class DBSeeder extends Seeder
{
    public function run(): void
    {
        // Tắt FK để truncate an toàn (kể cả khi sau này bạn bật FK)
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        // Xoá dữ liệu theo thứ tự phụ thuộc
        DB::table('student_roles')->truncate();
        DB::table('attendances')->truncate();
        DB::table('posts')->truncate();
        DB::table('topics')->truncate();
        DB::table('contacts')->truncate();
        DB::table('notifications')->truncate();
        DB::table('menus')->truncate();
        DB::table('socials')->truncate();
        DB::table('social_icons')->truncate();
        DB::table('activities')->truncate();
        DB::table('students')->truncate();
        DB::table('users')->truncate();
        DB::table('roles')->truncate();
        DB::table('setting')->truncate();

        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $now = Carbon::now();

        // 1) Users
        DB::table('users')->insert([
            [
                'name' => 'Admin',
                'email' => 'admin@example.com',
                'password' => bcrypt('password'),
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Editor',
                'email' => 'editor@example.com',
                'password' => bcrypt('password'),
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // 2) Roles
        $roles = [
            ['name' => 'Bí thư',      'point' => 15],
            ['name' => 'Phó bí thư',  'point' => 12],
            ['name' => 'Lớp trưởng',  'point' => 10],
            ['name' => 'Lớp phó',     'point' => 8],
            ['name' => 'CTV',         'point' => 5],
        ];
        DB::table('roles')->insert($roles);
        $roleRows = DB::table('roles')->get()->keyBy('name');

        // 3) Topics
        $topicSeed = [
            ['name' => 'Thông báo',   'slug' => Str::slug('Thông báo')],
            ['name' => 'Sự kiện',     'slug' => Str::slug('Sự kiện')],
            ['name' => 'Tuyển dụng',  'slug' => Str::slug('Tuyển dụng')],
        ];
        foreach ($topicSeed as &$t) {
            $t['description'] = fake()->sentence(8);
            $t['status'] = true;
            $t['created_at'] = $now;
            $t['updated_at'] = $now;
        }
        DB::table('topics')->insert($topicSeed);
        $topics = DB::table('topics')->get();

        // 4) Posts
        $posts = [];
        foreach ($topics as $topic) {
            for ($i = 1; $i <= 3; $i++) {
                $title = $topic->name . ' #' . $i;
                $posts[] = [
                    'topic_id'     => $topic->id,
                    'title'        => $title,
                    'slug'         => Str::slug($title) . '-' . Str::random(4),
                    'image'        => null,
                    'content'      => fake()->paragraphs(3, true),
                    'description'  => fake()->sentence(12),
                    'status'       => true,
                    'created_at'   => $now,
                    'updated_at'   => $now,
                ];
            }
        }
        DB::table('posts')->insert($posts);

        // 5) Activities
        $activitySeed = [];
        for ($i = 1; $i <= 6; $i++) {
            $activitySeed[] = [
                'activity_name' => 'Hoạt động ' . $i,
                'description'   => fake()->sentence(10),
                'point'         => rand(3, 15),
                'status'        => true,
                'created_at'    => $now,
                'updated_at' => $now,
            ];
        }
        DB::table('activities')->insert($activitySeed);
        $activities = DB::table('activities')->get();

        // 6) Students — mã SV là CHUỖI số 10 ký tự (VD 2123110308); lớp dạng CCQ2311I
        $classesSuffix = ['I', 'K', 'M', 'N', 'P'];
        $students = [];
        $basePrefixes = ['2123', '2124', '2223']; // tuỳ biến prefix niên khoá
        for ($i = 1; $i <= 20; $i++) {
            $prefix = $basePrefixes[array_rand($basePrefixes)];      // 4 ký tự đầu
            $middle = str_pad((string)rand(10, 29), 2, '0', STR_PAD_LEFT); // 2 ký tự giữa
            $tail   = str_pad((string)rand(1000, 9999), 4, '0', STR_PAD_LEFT); // 4 ký tự cuối
            $studentCode = $prefix . $middle . $tail;                // tổng 10 ký tự số

            // Lớp: CCQ + (2311/2411) + suffix
            $term = ['2311', '2411'][array_rand(['2311', '2411'])];
            $class = 'CCQ' . $term . $classesSuffix[array_rand($classesSuffix)];

            $students[] = [
                'student_code'   => $studentCode, // LƯU DƯỚI DẠNG STRING
                'full_name'      => fake()->name(),
                'class'          => $class,
                'activity_point' => 0,
                'created_at'     => $now,
                'updated_at'     => $now,
            ];
        }
        DB::table('students')->insert($students);
        $studentRows = DB::table('students')->get();

        // =========================
        // 7) Attendances — student_code là STRING (đã đổi migration)
        // =========================
        $attendances = [];
        foreach ($studentRows as $st) {
            $joinActs = $activities->random(rand(2, 4));
            foreach ($joinActs as $act) {
                $attendances[] = [
                    'student_code' => $st->student_code, // STRING
                    'activity_id'  => $act->id,
                    'location'     => fake()->city(),
                    'status'       => true,
                    'created_at'   => $now,
                    'updated_at'   => $now,
                ];
            }
        }
        DB::table('attendances')->insert($attendances);

        // =========================
        // 8) Cập nhật điểm ngẫu nhiên cho sinh viên
        // =========================
        foreach ($studentRows as $st) {
            DB::table('students')
                ->where('student_code', $st->student_code)
                ->update(['activity_point' => rand(10, 100)]);
        }

        // 8) Contacts (tạo kèm 1 reply)
        $contacts = [];
        for ($i = 1; $i <= 6; $i++) {
            $contacts[] = [
                'full_name'  => fake()->name(),
                'email'      => fake()->safeEmail(),
                'phone'      => rand(0, 1) ? fake()->numerify('09########') : null,
                'message'    => fake()->sentences(2, true),
                'status'     => (bool)rand(0, 1),
                'reply_id'   => null,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }
        DB::table('contacts')->insert($contacts);

        $firstContact = DB::table('contacts')->orderBy('id')->first();
        if ($firstContact) {
            $replyId = DB::table('contacts')->insertGetId([
                'full_name'  => 'Hỗ trợ viên',
                'email'      => 'support@example.com',
                'phone'      => null,
                'message'    => 'Cảm ơn bạn, chúng tôi đã nhận được thông tin.',
                'status'     => true,
                'reply_id'   => null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            DB::table('contacts')->where('id', $firstContact->id)->update(['reply_id' => $replyId]);
        }

        // 9) Menus
        $menuNewsId = DB::table('menus')->insertGetId([
            'title'      => 'Tin tức',
            'link'       => '/tin-tuc',
            'icon'       => 'newspaper',
            'position'   => 2,
            'parent_id'  => null,
            'status'     => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        DB::table('menus')->insert([
            [
                'title'      => 'Trang chủ',
                'link'       => '/',
                'icon'       => 'home',
                'position'   => 1,
                'parent_id'  => null,
                'status'     => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title'      => 'Sự kiện',
                'link'       => '/tin-tuc/su-kien',
                'icon'       => null,
                'position'   => 1,
                'parent_id'  => $menuNewsId,
                'status'     => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title'      => 'Thông báo',
                'link'       => '/tin-tuc/thong-bao',
                'icon'       => null,
                'position'   => 2,
                'parent_id'  => $menuNewsId,
                'status'     => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // 10) Notifications
        $notis = [];
        for ($i = 1; $i <= 5; $i++) {
            $notis[] = [
                'title'      => 'Thông báo #' . $i,
                'content'    => fake()->paragraphs(2, true),
                'link'       => rand(0, 1) ? '/tin-tuc/thong-bao' : null,
                'status'     => (bool)rand(0, 1),
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }
        DB::table('notifications')->insert($notis);

        // 11) Setting (cột đúng tên: mateImage)
        DB::table('setting')->insert([
            'title'            => 'FIT - HITC',
            'email'            => 'contact@fit-hitc.edu.vn',
            'phone'            => '0283xxxxxxx',
            'hotline'          => '0909xxxxxx',
            'address'          => '12 Nguyễn Văn B, TP.HCM',
            'logo'             => '/images/logo.png',
            'favicon'          => '/images/favicon.ico',
            'metaTitle'        => 'Hệ thống FIT-HITC',
            'metaDescription'  => 'Hệ thống quản lý hoạt động & thông báo',
            'metaKeywords'     => 'FIT,HITC,sinh viên,hoạt động',
            'mateImage'        => '/images/og.png',
            'created_at'       => $now,
            'updated_at' => $now,
        ]);

        // 12) Social Icons & Socials
        DB::table('social_icons')->insert([
            ['name' => 'Facebook', 'link' => 'https://facebook.com', 'icon' => 'fa-brands fa-facebook'],
            ['name' => 'YouTube',  'link' => 'https://youtube.com',  'icon' => 'fa-brands fa-youtube'],
            ['name' => 'TikTok',   'link' => 'https://tiktok.com',   'icon' => 'fa-brands fa-tiktok'],
        ]);
        $iconRows = DB::table('social_icons')->get()->keyBy('name');

        DB::table('socials')->insert([
            [
                'title'      => 'Fanpage Khoa',
                'social_id'  => $iconRows['Facebook']->id ?? 1,
                'username'   => 'fit.hitc.official',
                'status'     => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title'      => 'Kênh YouTube',
                'social_id'  => $iconRows['YouTube']->id ?? 2,
                'username'   => 'fit-hitc',
                'status'     => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // 13) Student Roles — student_code là STRING
        $studentRoles = [];
        foreach ($studentRows as $st) {
            $take = rand(0, 2);
            if ($take === 0) continue;

            $randRoles = $roleRows->random($take);
            foreach ($randRoles as $r) {
                $studentRoles[] = [
                    'role_id'      => $r->id,
                    'student_code' => $st->student_code, // STRING
                    'email'        => fake()->safeEmail(),
                    'phone'        => fake()->numerify('09########'),
                    'status'       => true,
                    'created_at'   => $now,
                    'updated_at'   => $now,
                ];
            }
        }
        DB::table('student_roles')->insert($studentRoles);
    }
}
