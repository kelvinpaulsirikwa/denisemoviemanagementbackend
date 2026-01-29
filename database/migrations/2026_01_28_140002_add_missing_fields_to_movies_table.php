<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('movies', function (Blueprint $table) {
            $table->date('release_date')->nullable()->after('description');
            $table->integer('duration')->nullable()->after('release_year');
            $table->decimal('rating', 3, 1)->nullable()->after('duration');
            $table->string('poster_url')->nullable()->after('rating');
            $table->string('video_url')->nullable()->after('poster_url');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('movies', function (Blueprint $table) {
            $table->dropColumn(['release_date', 'duration', 'rating', 'poster_url', 'video_url']);
        });
    }
};
