<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Appointment;

class AdminController extends Controller
{
    // 1️⃣ Lister tous les tickets pour le dashboard
    public function appointments()
    {
        $appointments = Appointment::with('operation', 'user')
            ->orderBy('appointment_date')
            ->orderBy('queue_position')
            ->get();

        return response()->json($appointments);
    }

    // 2️⃣ Mettre à jour le statut d’un ticket
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:waiting,called,done'
        ]);

        $appointment = Appointment::findOrFail($id);
        $appointment->status = $request->status;
        $appointment->save();

        return response()->json($appointment);
    }
}