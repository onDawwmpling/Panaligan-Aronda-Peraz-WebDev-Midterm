<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('blogs', function (Blueprint $table) {
            if (! Schema::hasColumn('blogs', 'category')) {
                $table->string('category')->nullable();
            }

            $table->string('description')->nullable()->change();
        });

        if (! Schema::hasTable('blog_tag')) {
            Schema::create('blog_tag', function (Blueprint $table) {
                $table->foreignId('blog_id')->constrained('blogs')->cascadeOnDelete();
                $table->unsignedTinyInteger('tag_id');
                $table->primary(['blog_id', 'tag_id']);
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('blog_tag')) {
            Schema::drop('blog_tag');
        }

        if (Schema::hasColumn('blogs', 'category')) {
            Schema::table('blogs', function (Blueprint $table) {
                $table->dropColumn('category');
            });
        }

        DB::table('blogs')->whereNull('description')->update(['description' => '']);

        Schema::table('blogs', function (Blueprint $table) {
            $table->string('description')->nullable(false)->change();
        });
    }
};
