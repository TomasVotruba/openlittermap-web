<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddBatteriesToOthers2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('others', function (Blueprint $table): void {
            $table->integer('batteries')->unsigned()->nullable();
            $table->integer('elec_small')->unsigned()->nullable();
            $table->integer('elec_large')->unsigned()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('others', function (Blueprint $table): void {
            //
        });
    }
}
