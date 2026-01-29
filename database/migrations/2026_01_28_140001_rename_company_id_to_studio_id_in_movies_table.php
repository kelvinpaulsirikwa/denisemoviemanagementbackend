<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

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
            $table->dropForeign(['company_id']);
        });
        
        DB::statement('ALTER TABLE movies CHANGE company_id studio_id INT NOT NULL');
        
        Schema::table('movies', function (Blueprint $table) {
            $table->foreign('studio_id')->references('id')->on('studios')->onDelete('cascade');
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
            $table->dropForeign(['studio_id']);
        });
        
        DB::statement('ALTER TABLE movies CHANGE studio_id company_id INT NOT NULL');
        
        Schema::table('movies', function (Blueprint $table) {
            $table->foreign('company_id')->references('id')->on('studios')->onDelete('cascade');
        });
    }
};
