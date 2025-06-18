<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('faqs', function (Blueprint $table) {
            $table->enum('type', ['admin_created', 'guest_question'])->default('admin_created');
            $table->enum('status', ['draft', 'published', 'archived'])->default('published');
            $table->string('guest_email')->nullable();
            $table->boolean('is_visible')->default(true);
        });
    }

    public function down()
    {
        Schema::table('faqs', function (Blueprint $table) {
            $table->dropColumn(['type', 'status', 'guest_email', 'is_visible']);
        });
    }
};