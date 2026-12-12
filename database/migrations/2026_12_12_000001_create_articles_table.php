<?php
use Illuminate\Database\Migrations\Migration; use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void {Schema::create('articles',function(Blueprint $t){$t->id();$t->string('title');$t->string('slug')->unique();$t->string('excerpt')->nullable();$t->longText('content');$t->string('image')->nullable();$t->date('published_at')->nullable();$t->boolean('is_published')->default(false);$t->timestamps();});}
 public function down():void{Schema::dropIfExists('articles');}
};