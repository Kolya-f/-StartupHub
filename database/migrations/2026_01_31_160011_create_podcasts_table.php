<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('podcasts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->text('excerpt')->nullable();
            $table->string('category');
            $table->string('audio_url');
            $table->string('image_url')->nullable();
            $table->integer('duration'); // в секундах
            $table->integer('episode_number');
            $table->string('host_name');
            $table->string('guest_name');
            $table->string('guest_title')->nullable();
            $table->integer('listens')->default(0);
            $table->integer('likes')->default(0);
            $table->date('published_at');
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_trending')->default(false);
            $table->json('tags')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('podcasts');
    }
};
