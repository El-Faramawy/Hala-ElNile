<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class ItalyContactSettingSeeder extends Seeder
{
    public function run(): void
    {
        $setting = Setting::query()->first();

        if ($setting instanceof Setting) {
            $setting->update([
                'italy_phone' => '0039 380 1867 376',
                'italy_whatsapp' => '0039 380 1867 376',
                'italy_email' => 'fayezroaydi24680@gmail.com',
            ]);
        }
    }
}
