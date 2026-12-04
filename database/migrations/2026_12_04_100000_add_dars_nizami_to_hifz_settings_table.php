<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hifz_settings', function (Blueprint $table) {
            $table->string('dars_nizami_heading')->nullable()->after('body');
            $table->text('dars_nizami_body')->nullable()->after('dars_nizami_heading');
        });
    }

    public function down(): void
    {
        Schema::table('hifz_settings', function (Blueprint $table) {
            $table->dropColumn(['dars_nizami_heading', 'dars_nizami_body']);
        });
    }
};
