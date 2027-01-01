<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddMorestuffToOther extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('others', function (Blueprint $table): void {
            $table->integer('washing_up')->unsigned()->nullable();
            $table->integer('hair_tie')->unsigned()->nullable();
            $table->integer('ear_plugs')->unsigned()->nullable();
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
