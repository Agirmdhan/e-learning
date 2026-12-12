
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assignment_reminders', function (Blueprint $table) {
            $table->id();

            $table->foreignId('assignment_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('reminder_type', 10);
            $table->dateTime('remind_at');
            $table->timestamp('sent_at')->nullable();

            $table->timestamps();

            $table->unique(
                ['assignment_id', 'user_id', 'reminder_type'],
                'assignment_reminder_unique'
            );

            $table->index(['sent_at', 'remind_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assignment_reminders');
    }
};
