<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
       Schema::table('users', function (Blueprint $table) {
    if (!Schema::hasColumn('users', 'role')) {
        $table->string('role')->default('user');
    }

    if (!Schema::hasColumn('users', 'plan')) {
      // أفضل طريقة للحفظ على كل شيء متوافق:
$table->string('plan', 50)->nullable()->default('basic');

    }

    if (!Schema::hasColumn('users', 'cards_limit')) {
        $table->integer('cards_limit')->default(0);
    }

    if (!Schema::hasColumn('users', 'cards_used')) {
        $table->integer('cards_used')->default(0);
    }

    if (!Schema::hasColumn('users', 'is_active')) {
        $table->boolean('is_active')->default(true);
    }
});

    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'plan', 'cards_limit', 'cards_used', 'is_active']);
        });
    }
};
