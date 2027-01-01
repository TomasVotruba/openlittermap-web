<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeDogshitTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('dogshit', function (Blueprint $table): void {
            $table->unsignedInteger('poo')->nullable();
            $table->unsignedInteger('poo_in_bag')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('dogshit', function (Blueprint $table): void {
            $table->dropColumn('poo');
            $table->dropColumn('poo_in_bag');
        });
    }
}
