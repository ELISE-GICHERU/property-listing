<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            foreach (['phone', 'whatsapp_number', 'facebook', 'instagram', 'tiktok'] as $col) {
                if (!Schema::hasColumn('users', $col)) {
                    $table->string($col)->nullable();
                }
            }
            
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['phone', 'whatsapp_number', 'facebook', 'instagram', 'tiktok']);
        });
    }
};
