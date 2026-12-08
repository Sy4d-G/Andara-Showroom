<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('showroom_settings', function (Blueprint $table) {
            $table->string('tagline')->nullable()->after('nama_showroom');
            $table->text('maps_embed_url')->nullable()->after('jam_operasional');
            $table->string('instagram_url')->nullable()->after('maps_embed_url');
            $table->string('facebook_url')->nullable()->after('instagram_url');
            $table->string('tiktok_url')->nullable()->after('facebook_url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('showroom_settings', function (Blueprint $table) {
            $table->dropColumn([
                'tagline',
                'maps_embed_url',
                'instagram_url',
                'facebook_url',
                'tiktok_url',
            ]);
        });
    }
};
