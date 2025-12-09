<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddOtpToUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * menambahkan kolom otp dan otp_expired_at ke tabel users
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {

            // Kode OTP dikirim ke email
            $table->string('otp')->nullable()->after('remember_token');

            // Waktu expired OTP (contoh: 10 menit)
            $table->timestamp('otp_expired_at')->nullable()->after('otp');
        });
    }

    /**
     * Reverse the migrations.
     *
     * menghapus kolom otp dan otp_expired_at jika rollback
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['otp', 'otp_expired_at']);
        });
    }
}
