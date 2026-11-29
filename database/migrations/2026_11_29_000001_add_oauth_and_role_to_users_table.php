<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('staff')->after('email');
            $table->string('oauth_provider', 30)->nullable()->after('password');
            $table->string('oauth_id')->nullable()->index()->after('oauth_provider');
            $table->string('avatar')->nullable()->after('oauth_id');
            $table->string('password')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'oauth_provider', 'oauth_id', 'avatar']);
            $table->string('password')->nullable(false)->change();
        });
    }
};
