<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Operation;
use App\Models\Agency;
use App\Models\Appointment;

class AppointmentController extends Controller
{
    // 📌 FORMULAIRE
    public function create()
    {
        $operations = Operation::all();
        $agencies = Agency::all();

        return view('user.appointment', compact('operations', 'agencies'));
    }

    // 📌 ENREGISTRER RDV
   public function store(Request $request)
{
    $user = auth()->user();

    if (!$user) {
        return redirect('/login');
    }

    // ✅ VALIDATION
    $request->validate([
        'operation_id' => 'required|exists:operations,id',
        'agency_id' => 'required|exists:agencies,id',
        'appointment_date' => [
            'required',
            'date',
            'after_or_equal:today',
            function ($attribute, $value, $fail) {
                if (date('w', strtotime($value)) == 0) {
                    $fail('La banque est fermée le dimanche.');
                }
            }
        ],
        'time_slot' => 'required'
    ]);

    $operation = Operation::findOrFail($request->operation_id);

    // 🕒 Début et fin de tranche
    $startTime = $request->time_slot;

    // 🔥 IMPORTANT : définir fin de tranche
    $endTime = date('H:i:s', strtotime($startTime) + (2 * 60 * 60)); // +2h

    // 📊 RDV dans la tranche
    $appointments = Appointment::where('appointment_date', $request->appointment_date)
        ->where('agency_id', $request->agency_id)
        ->whereBetween('appointment_time', [$startTime, $endTime])
        ->orderBy('appointment_time')
        ->get();

    // 🧠 Calcul heure automatique
    if ($appointments->isEmpty()) {
        $newTime = $startTime;
    } else {
        $last = $appointments->last();
        $lastOperation = Operation::find($last->operation_id);

        $newTime = date('H:i:s', strtotime($last->appointment_time) + ($lastOperation->duration_minutes * 60));
    }

    // ❌ Vérifier dépassement de tranche
    if ($newTime > $endTime) {
        return back()->with('error', '⛔ Cette tranche est complète. Veuillez choisir une autre tranche.');
    }

    // ❌ Heure passée aujourd’hui
    if ($request->appointment_date == date('Y-m-d')) {
        if ($newTime < date('H:i:s')) {
            return back()->with('error', '⛔ Cette tranche est déjà dépassée.');
        }
    }

    // 📍 Position
    $count = Appointment::where('appointment_date', $request->appointment_date)
        ->where('agency_id', $request->agency_id)
        ->count();

    $queuePosition = $count + 1;

    // 🎟 Ticket
    $ticketNumber = "A-" . str_pad($queuePosition, 3, "0", STR_PAD_LEFT);

    // 💾 CREATE
    $appointment = Appointment::create([
        'user_id' => $user->id,
        'operation_id' => $request->operation_id,
        'agency_id' => $request->agency_id,
        'ticket_number' => $ticketNumber,
        'queue_position' => $queuePosition,
        'appointment_date' => $request->appointment_date,
        'appointment_time' => $newTime,
        'status' => 'waiting'
    ]);

    $appointment->load('operation', 'agency');

    return view('user.ticket', compact('appointment'))
        ->with('success', 'Ticket généré avec succès');
}

    // 📌 HISTORIQUE
    public function history()
    {
        $appointments = Appointment::with('operation', 'agency')
            ->where('user_id', auth()->id())
            ->orderBy('appointment_date', 'desc')
            ->get();

        return view('user.history', compact('appointments'));
    }

    // 📌 ANNULER
    public function cancel($id)
{
    $appointment = Appointment::where('id', $id)
        ->where('user_id', auth()->id())
        ->firstOrFail();

    if ($appointment->status == 'done') {
        return back()->with('error', 'Impossible d’annuler un rendez-vous terminé.');
    }

    $appointment->update([
        'status' => 'cancelled'
    ]);

    return redirect('/mes-tickets')->with('success', 'Rendez-vous annulé avec succès');
}

    // 📌 EDIT
    public function edit($id)
    {
        $appointment = Appointment::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        return view('user.edit', compact('appointment'));
    }

    // 📌 UPDATE
    public function update(Request $request, $id)
    {
        $appointment = Appointment::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $request->validate([
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required'
        ]);

        $appointment->update([
            'appointment_date' => $request->appointment_date,
            'appointment_time' => $request->appointment_time
        ]);

        return redirect('/mes-tickets')->with('success', 'Modifié avec succès');
    }

    // 📌 VOIR TICKET
    public function show($id)
    {
        $appointment = Appointment::with('operation')
            ->where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        return view('user.ticket', compact('appointment'));
    }
}
