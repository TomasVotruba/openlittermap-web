<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddDrugsToDrugs extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('drugs', function (Blueprint $table): void {
            $table->integer('baggie')->unsigned()->nullable();
            $table->integer('crack_pipes')->unsigned()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('drugs', function (Blueprint $table): void {
            $table->dropColumn('baggie');
            $table->dropColumn('crack_pipes');
        });
    }
}
