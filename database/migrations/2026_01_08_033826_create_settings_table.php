<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('type')->default('string'); // string, text, boolean, file
            $table->string('group')->default('general');
            $table->timestamps();
        });

        // Insert default settings for letter template
        $defaults = [
            ['key' => 'nama_rt', 'value' => 'RT 05', 'group' => 'surat'],
            ['key' => 'nama_rw', 'value' => 'RW 02', 'group' => 'surat'],
            ['key' => 'nama_kelurahan', 'value' => 'Kelurahan Contoh', 'group' => 'surat'],
            ['key' => 'nama_kecamatan', 'value' => 'Kecamatan Sampel', 'group' => 'surat'],
            ['key' => 'nama_kota', 'value' => 'Kota Contoh', 'group' => 'surat'],
            ['key' => 'alamat_sekretariat', 'value' => 'Jl. Mawar No. 12, Kode Pos 12345', 'group' => 'surat'],
            ['key' => 'nama_penandatangan', 'value' => 'Bapak Ketua RT', 'group' => 'surat'],
            ['key' => 'jabatan_penandatangan', 'value' => 'Ketua RT 05 RW 02', 'group' => 'surat'],
            ['key' => 'font_type', 'value' => 'Times New Roman', 'group' => 'surat'],
            ['key' => 'logo_surat', 'value' => null, 'type' => 'file', 'group' => 'surat'],
            ['key' => 'logo_size', 'value' => '80', 'group' => 'surat'], // in pixels
            ['key' => 'paper_size', 'value' => 'A4', 'group' => 'surat'], // A4, Letter, Legal
            ['key' => 'font_size', 'value' => '12', 'group' => 'surat'], // in pt
        ];

        foreach ($defaults as $setting) {
            \DB::table('settings')->insert(array_merge($setting, [
                'type' => $setting['type'] ?? 'string',
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
