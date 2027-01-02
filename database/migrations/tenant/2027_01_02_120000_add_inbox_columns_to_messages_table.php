<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Single messages for one person's inbox, like notices from the system: no chat, usually no sender.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->unsignedBigInteger('conversation_id')->nullable()->change();
            $table->foreignId('recipient_id')->nullable()->after('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('subject', 200)->nullable()->after('recipient_id');
            $table->timestamp('read_at')->nullable()->after('related_id');

            $table->index(['recipient_id', 'read_at']);
        });
    }

    public function down(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->dropIndex(['recipient_id', 'read_at']);
            $table->dropConstrainedForeignId('recipient_id');
            $table->dropColumn(['subject', 'read_at']);
        });
    }
};
