<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddNewItemsToSmoking extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('smoking', function (Blueprint $table): void {
            $table->integer('vape_pen')->unsigned()->nullable();
            $table->integer('vape_oil')->unsigned()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('smoking', function (Blueprint $table): void {
            //
        });
    }
}
