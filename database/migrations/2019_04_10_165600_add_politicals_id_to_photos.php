<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddPoliticalsIdToPhotos extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('photos', function (Blueprint $table): void {
            $table->integer('political_id')->unsigned()->nullable();
            $table->foreign('political_id')->references('id')->on('politicals')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('photos', function (Blueprint $table): void {
            $table->dropForeign(['political_id']);
            $table->dropColumn('political_id');
        });
    }
}
