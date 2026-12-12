<?php
use Illuminate\Database\Migrations\Migration; use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void {Schema::create('company_profiles',function(Blueprint $t){$t->id();$t->string('name');$t->string('tagline')->nullable();$t->longText('about')->nullable();$t->longText('vision')->nullable();$t->longText('mission')->nullable();$t->text('address')->nullable();$t->string('phone')->nullable();$t->string('email')->nullable();$t->string('logo')->nullable();$t->timestamps();});}
 public function down():void{Schema::dropIfExists('company_profiles');}
};