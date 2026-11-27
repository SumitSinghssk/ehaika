<?php

namespace Database\Seeders;

use App\Helpers\Settings;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class EthaikaSiteSeeder extends Seeder
{
    public function run(): void
    {
        $setting = Setting::firstOrCreate(['key' => 'basic_settings'], ['value' => []]);

        Storage::disk('local')->put('ethaika-seed-backup-'.now()->format('Ymd-His').'.json', json_encode([
            'basic_settings' => $setting->value,
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

        $value = (array) $setting->value;
        if (blank($value['app_name'] ?? null) || $value['app_name'] === 'Laravel') {
            $value['app_name'] = 'Ethaika';
        }
        if (empty($value['social_links'])) {
            $value['social_links'] = [['platform' => 'LinkedIn', 'url' => 'https://www.linkedin.com/company/ethaika/']];
        }
        $setting->value = $value;
        $setting->save();

        Settings::flush();
    }
}
