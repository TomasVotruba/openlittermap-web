<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddFiltersToSmoking extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('smoking', function (Blueprint $table): void {
            $table->integer('plastic')->unsigned()->nullable();
            $table->integer('filters')->unsigned()->nullable();
            $table->integer('filterbox')->unsigned()->nullable();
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
