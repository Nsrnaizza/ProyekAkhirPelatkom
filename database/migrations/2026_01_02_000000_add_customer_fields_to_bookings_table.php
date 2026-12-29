<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Menambahkan kolom customer_name, phone, dan note ke tabel bookings
 * (aman dijalankan meskipun kolom sudah ada di database).
 */
return new class extends Migration {
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (! Schema::hasColumn('bookings', 'customer_name')) {
                $table->string('customer_name', 100)->nullable()->after('service_id');
            }
            if (! Schema::hasColumn('bookings', 'phone')) {
                $table->string('phone', 20)->nullable()->after('customer_name');
            }
            if (! Schema::hasColumn('bookings', 'note')) {
                $table->string('note', 200)->nullable()->after('phone');
            }
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $columns = array_filter(
                ['customer_name', 'phone', 'note'],
                fn (string $col) => Schema::hasColumn('bookings', $col)
            );
            if ($columns) {
                $table->dropColumn($columns);
            }
        });
    }
};
