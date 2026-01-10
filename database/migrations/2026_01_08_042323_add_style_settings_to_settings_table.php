<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Insert additional style settings
        $settings = [
            ['key' => 'logo_size', 'value' => '80', 'group' => 'surat'], // in pixels
            ['key' => 'paper_size', 'value' => 'A4', 'group' => 'surat'], // A4, Letter, Legal
            ['key' => 'font_size', 'value' => '12', 'group' => 'surat'], // in pt
        ];

        foreach ($settings as $setting) {
            \DB::table('settings')->insert(array_merge($setting, [
                'type' => 'string',
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }

    public function down(): void
    {
        \DB::table('settings')->whereIn('key', ['logo_size', 'paper_size', 'font_size'])->delete();
    }
};
