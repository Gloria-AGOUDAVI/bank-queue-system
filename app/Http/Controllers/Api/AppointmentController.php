<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\Operation;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class AppointmentController extends Controller
{
    // 1️⃣ Générer un ticket
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'operation_id' => 'required|exists:operations,id',
            'appointment_date' => 'required|date',
            'agency_id' => 'required|exists:agencies,id'
        ]);

        $operation = Operation::findOrFail($request->operation_id);

        // Nombre de rendez-vous pour la même opération et date
        $count = Appointment::where('appointment_date', $request->appointment_date)
                            ->where('operation_id', $request->operation_id)
                            ->count();

        $queuePosition = $count + 1;

        // Génération du ticket
        $ticketNumber = "A-" . str_pad($queuePosition, 3, "0", STR_PAD_LEFT);

        // Estimation du temps
        $estimatedTime = now()->addMinutes($operation->duration_minutes * $count);

        // Création du rendez-vous / ticket
        $appointment = Appointment::create([
            'user_id' => $request->user_id,
            'operation_id' => $request->operation_id,
            'agency_id' => $request->agency_id,
            'ticket_number' => $ticketNumber,
            'queue_position' => $queuePosition,
            'appointment_date' => $request->appointment_date,
            'appointment_time' => now()->format('H:i:s'),
            'estimated_time' => $estimatedTime,
            'status' => 'waiting'
        ]);

        // Génération du QR Code
        $qrCode = QrCode::size(200)->generate(json_encode([
            'ticket' => $ticketNumber,
            'operation' => $operation->name,
            'position' => $queuePosition,
            'estimated_time' => $estimatedTime
        ]));

        return response()->json([
            'appointment' => $appointment,
            'qr_code' => $qrCode
        ]);
    }

    // 2️⃣ Récupérer tous les tickets d'un utilisateur
    public function userAppointments(Request $request)
    {
        $userId = $request->user()->id;
        $appointments = Appointment::with('operation')
            ->where('user_id', $userId)
            ->orderBy('appointment_date')
            ->orderBy('queue_position')
            ->get();

        return response()->json($appointments);
    }

    // 3️⃣ Détails d’un ticket
    public function show($id)
    {
        $appointment = Appointment::with('user', 'operation', 'agency')->findOrFail($id);
        return response()->json($appointment);
    }
}