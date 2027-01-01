<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddGhostnetsToCoastal extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('coastal', function (Blueprint $table): void {
            $table->unsignedInteger('ghost_nets')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('coastal', function (Blueprint $table): void {
            $table->dropColumn('ghost_nets');
        });
    }
}
