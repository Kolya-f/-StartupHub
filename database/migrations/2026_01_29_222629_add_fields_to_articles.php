<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('articles', function (Blueprint $table) {
            // Перевіряємо та додаємо category_id
            if (!Schema::hasColumn('articles', 'category_id')) {
                $table->foreignId('category_id')->nullable()->after('user_id')
                    ->constrained()->onDelete('set null');
            }
            
            // Перевіряємо та додаємо author_name
            if (!Schema::hasColumn('articles', 'author_name')) {
                $table->string('author_name')->nullable()->after('category_id');
            }
            
            // Перевіряємо та додаємо author_role
            if (!Schema::hasColumn('articles', 'author_role')) {
                $table->string('author_role')->nullable()->after('author_name');
            }
            
            // Перевіряємо та додаємо author_photo
            if (!Schema::hasColumn('articles', 'author_photo')) {
                $table->string('author_photo')->nullable()->after('author_role');
            }
            
            // Перевіряємо та додаємо hero_image
            if (!Schema::hasColumn('articles', 'hero_image')) {
                $table->string('hero_image')->nullable()->after('cover_image');
            }
            
            // Перевіряємо та додаємо reading_time
            if (!Schema::hasColumn('articles', 'reading_time')) {
                $table->integer('reading_time')->nullable()->after('excerpt');
            }
            
            // Перевіряємо та додаємо status
            if (!Schema::hasColumn('articles', 'status')) {
                $table->string('status')->default('draft')->after('is_featured');
            }
            
            // Перевіряємо та додаємо meta поля
            if (!Schema::hasColumn('articles', 'meta_title')) {
                $table->string('meta_title')->nullable()->after('excerpt');
            }
            
            if (!Schema::hasColumn('articles', 'meta_description')) {
                $table->text('meta_description')->nullable()->after('meta_title');
            }
            
            if (!Schema::hasColumn('articles', 'meta_keywords')) {
                $table->text('meta_keywords')->nullable()->after('meta_description');
            }
        });
    }

    public function down()
    {
        Schema::table('articles', function (Blueprint $table) {
            $columns = [
                'category_id', 'author_name', 'author_role', 'author_photo',
                'hero_image', 'reading_time', 'status', 'meta_title',
                'meta_description', 'meta_keywords'
            ];
            
            foreach ($columns as $column) {
                if (Schema::hasColumn('articles', $column)) {
                    $table->dropColumn($column);
                }
            }
            
            if (Schema::hasColumn('articles', 'category_id')) {
                $table->dropForeign(['category_id']);
            }
        });
    }
};
