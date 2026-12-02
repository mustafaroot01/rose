<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * حظر المستخدمين: كل صف = مواطن (blocker) حظر مواطناً آخر (blocked).
 * المحظور لا تظهر نباتاته للحاظر في الخريطة ولا في أبطال التشجير.
 * (مطلوب من Apple للتطبيقات التي تعرض محتوى ينشئه المستخدمون — الإرشاد 1.2)
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('citizen_blocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('blocker_id')->constrained('citizens')->cascadeOnDelete();
            $table->foreignId('blocked_id')->constrained('citizens')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['blocker_id', 'blocked_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('citizen_blocks');
    }
};
