<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hero_slides', function (Blueprint $table) {
            $table->string('kicker', 120)->nullable()->after('title');
            $table->text('description')->nullable()->after('kicker');
            $table->string('cta_label', 80)->nullable()->after('description');
            $table->string('cta_target', 160)->nullable()->after('cta_label');
        });

        Schema::table('unit_types', function (Blueprint $table) {
            $table->boolean('is_featured')->default(false)->after('order');
        });
    }

    public function down(): void
    {
        Schema::table('hero_slides', function (Blueprint $table) {
            $table->dropColumn(['kicker', 'description', 'cta_label', 'cta_target']);
        });

        Schema::table('unit_types', function (Blueprint $table) {
            $table->dropColumn('is_featured');
        });
    }
};
