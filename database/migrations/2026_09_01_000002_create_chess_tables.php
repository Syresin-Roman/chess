<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('players', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->unique()->constrained()->nullOnDelete();
            $table->string('last_name', 60);
            $table->string('first_name', 60);
            $table->string('patronymic', 60)->nullable();
            $table->date('birth_date');
            $table->string('city', 80);
            $table->unsignedSmallInteger('rating')->default(1200);
            $table->string('rank', 10)->default('б/р'); // спортивный разряд
            $table->timestamps();
        });

        Schema::create('tournaments', function (Blueprint $table) {
            $table->id();
            $table->string('title', 150);
            $table->string('city', 80);
            $table->string('venue', 150);
            $table->date('start_date');
            $table->date('end_date');
            $table->unsignedTinyInteger('rounds_count')->default(5);
            $table->unsignedTinyInteger('current_round')->default(0);
            $table->string('time_control', 40)->default('15+10');
            $table->string('system', 12)->default('swiss');      // swiss | round_robin
            $table->string('status', 12)->default('planned');    // planned | registration | ongoing | finished
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tournament_id')->constrained()->cascadeOnDelete();
            $table->foreignId('player_id')->constrained()->cascadeOnDelete();
            $table->timestamp('registered_at')->useCurrent();
            $table->unique(['tournament_id', 'player_id']);
        });

        Schema::create('games', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tournament_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('round');
            $table->unsignedTinyInteger('board');
            $table->foreignId('white_id')->constrained('players')->cascadeOnDelete();
            $table->foreignId('black_id')->nullable()->constrained('players')->cascadeOnDelete();
            $table->string('result', 5)->nullable(); // 1-0 | 0-1 | 1/2 | bye
            $table->timestamps();
            $table->unique(['tournament_id', 'round', 'board']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('games');
        Schema::dropIfExists('registrations');
        Schema::dropIfExists('tournaments');
        Schema::dropIfExists('players');
    }
};
