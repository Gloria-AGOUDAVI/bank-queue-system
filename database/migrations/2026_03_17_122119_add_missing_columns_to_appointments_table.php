<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained()->cascadeOnDelete()->after('id');
            $table->foreignId('operation_id')->constrained()->cascadeOnDelete()->after('user_id');
            $table->foreignId('agency_id')->constrained()->cascadeOnDelete()->after('operation_id');
            $table->string('ticket_number')->after('agency_id');
            $table->integer('queue_position')->after('ticket_number');
            $table->time('appointment_time')->after('appointment_date');
            $table->string('status')->default('waiting')->after('queue_position');
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['operation_id']);
            $table->dropForeign(['agency_id']);
            $table->dropColumn([
                'user_id', 'operation_id', 'agency_id', 
                'ticket_number', 'queue_position', 'appointment_time', 'status'
            ]);
        });
    }
};