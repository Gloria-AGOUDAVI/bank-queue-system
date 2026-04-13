<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            // Ajouter appointment_date avant appointment_time
            if (!Schema::hasColumn('appointments', 'appointment_date')) {
                $table->date('appointment_date')->after('operation_id');
            }

            // Ajouter appointment_time si manquant
            if (!Schema::hasColumn('appointments', 'appointment_time')) {
                $table->time('appointment_time')->after('appointment_date');
            }

            // Ajouter agency_id si manquant
            if (!Schema::hasColumn('appointments', 'agency_id')) {
                $table->foreignId('agency_id')->constrained()->cascadeOnDelete()->after('operation_id');
            }

            // Ajouter ticket_number si manquant
            if (!Schema::hasColumn('appointments', 'ticket_number')) {
                $table->string('ticket_number')->after('agency_id');
            }

            // Ajouter queue_position si manquant
            if (!Schema::hasColumn('appointments', 'queue_position')) {
                $table->integer('queue_position')->after('ticket_number');
            }

            // Ajouter status si manquant
            if (!Schema::hasColumn('appointments', 'status')) {
                $table->string('status')->default('waiting')->after('queue_position');
            }
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn(['appointment_date', 'appointment_time', 'agency_id', 'ticket_number', 'queue_position', 'status']);
        });
    }
};