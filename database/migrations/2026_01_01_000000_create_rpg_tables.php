<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('users',function(Blueprint $t){$t->id();$t->string('name');$t->string('email')->unique();$t->string('password');$t->timestamps();});
  Schema::create('player_progress',function(Blueprint $t){$t->foreignId('user_id')->primary()->constrained('users')->cascadeOnDelete();$t->json('state');$t->timestamps();});
  Schema::create('topics',function(Blueprint $t){$t->string('id',40)->primary();$t->unsignedInteger('position');$t->json('metadata');});
  Schema::create('questions',function(Blueprint $t){$t->id();$t->string('topic_id',40);$t->foreign('topic_id')->references('id')->on('topics')->cascadeOnDelete();$t->unsignedInteger('position');$t->unsignedTinyInteger('difficulty');$t->text('question');$t->json('options');$t->unsignedTinyInteger('correct_index');$t->text('explanation');$t->text('hint');$t->unique(['topic_id','position']);});
 }
 public function down(): void {foreach(['questions','topics','player_progress','users'] as $table) Schema::dropIfExists($table);}
};
