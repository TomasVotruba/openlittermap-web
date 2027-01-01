<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class ChangeAlcoholPlasticCupsName extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('alcohol', function (Blueprint $table): void {
            $table->renameColumn('plastic_cups', 'alcohol_plastic_cups');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('alcohol', function (Blueprint $table): void {
            //
        });
    }
}
