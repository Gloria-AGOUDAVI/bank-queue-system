<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\Agency;

class AdminWebController extends Controller
{
    public function index(Request $request)
{
    $admin = Auth::guard('admin')->user();

    $query = Appointment::with(['user','operation','agency']);

    // 🔥 ADMIN NORMAL
    if ($admin->role === 'admin') {
        $query->where('agency_id', $admin->agency_id);
    }

    // 🔥 SUPER ADMIN (filtre dynamique)
    if ($admin->role === 'super_admin' && $request->agency_id) {
        $query->where('agency_id', $request->agency_id);
    }

    if ($request->status) {
        $query->where('status', $request->status);
    }

    if ($request->date) {
        $query->whereDate('appointment_date', $request->date);
    }

    $appointments = $query->get();

    // 🔥 récupérer agences pour le select
    $agencies = Agency::all();

    return view('admin.dashboard', compact('appointments', 'agencies', 'admin'));
}

    public function updateStatus(Request $request, $id)
    {
        $appointment = Appointment::findOrFail($id);

        $appointment->update([
            'status' => $request->status
        ]);

        return redirect()->back()->with('success', 'Statut mis à jour');
    }

    public function cleanup()
    {
        // 📅 Date limite (7 jours en arrière)
        $limitDate = Carbon::now()->subDays(7);

        // 🧹 Suppression
        $deleted = Appointment::where('appointment_date', '<', $limitDate)
            ->delete();

        return redirect()->route('admin.dashboard')
            ->with('success', "$deleted rendez-vous supprimés avec succès");
    }

    public function stats()
    {
        $data = Appointment::selectRaw('operation_id, COUNT(*) as total')
            ->groupBy('operation_id')
            ->with('operation')
            ->get();

        return view('admin.stats', compact('data'));
    }
}