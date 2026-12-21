<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMfaColumnsToUsersTable extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('otp_enabled')->default(false)->after('password');
            $table->enum('mfa_method', ['email', 'app'])->default('email')->after('otp_enabled');
            $table->string('google2fa_secret')->nullable()->after('mfa_method');
            $table->string('otp_code', 6)->nullable()->after('google2fa_secret');
            $table->timestamp('otp_expires_at')->nullable()->after('otp_code');
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'otp_enabled',
                'mfa_method',
                'google2fa_secret',
                'otp_code',
                'otp_expires_at',
            ]);
        });
    }
}