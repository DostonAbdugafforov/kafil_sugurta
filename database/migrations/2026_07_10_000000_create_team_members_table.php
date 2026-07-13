<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('team_members', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('role');                 // lavozimi, masalan: "Bosh direktor"
            $table->string('email');
            $table->string('photo')->nullable();     // ixtiyoriy: rasm yuklansa shu ishlatiladi, bo'lmasa ism bosh harflari ko'rsatiladi
            $table->unsignedInteger('order')->default(0); // sahifada chiqish tartibi
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('team_members');
    }
};