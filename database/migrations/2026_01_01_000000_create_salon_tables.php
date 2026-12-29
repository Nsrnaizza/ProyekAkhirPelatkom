<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', fn (Blueprint $t) => $t->string('role')->default('user'));
        Schema::create('services', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->text('description');
            $t->unsignedInteger('price');
            $t->unsignedSmallInteger('duration'); // menit
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
        Schema::create('bookings', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('service_id')->constrained()->restrictOnDelete();
            $t->date('date');
            $t->string('time', 5);
            $t->unsignedInteger('total');
            $t->string('status')->default('menunggu');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('services');
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('role'));
    }
};
