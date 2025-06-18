<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('contact_information', function (Blueprint $table) {
            if (!Schema::hasColumn('contact_information', 'whatsapp_group_url')) {
                $table->string('whatsapp_group_url')->nullable()->after('tiktok_url');
            }
        });
    }

    public function down()
    {
        Schema::table('contact_information', function (Blueprint $table) {
            $table->dropColumn('whatsapp_group_url');
        });
    }
};