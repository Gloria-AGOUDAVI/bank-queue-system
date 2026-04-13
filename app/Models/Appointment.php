<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'operation_id',
        'agency_id',
        'ticket_number',
        'queue_position',
        'appointment_date',
        'appointment_time',
        'status'
    ];

    // 🔥 POSITION DYNAMIQUE (PAR AGENCE)
    public function getDynamicPosition()
    {
        return self::where('appointment_date', $this->appointment_date)
            ->where('agency_id', $this->agency_id)
            ->whereNotIn('status', ['done', 'cancelled'])
            ->where(function ($query) {
                $query->where('appointment_time', '<', $this->appointment_time)
                      ->orWhere(function ($q) {
                          $q->where('appointment_time', $this->appointment_time)
                            ->where('id', '<', $this->id);
                      });
            })
            ->count() + 1;
    }

    // 🔥 TEMPS D'ATTENTE RÉEL (SOMME DES DURÉES)
    public function getEstimatedWaitTime()
    {
        $appointmentsBefore = self::where('appointment_date', $this->appointment_date)
            ->where('agency_id', $this->agency_id)
            ->whereNotIn('status', ['done', 'cancelled'])
            ->where(function ($query) {
                $query->where('appointment_time', '<', $this->appointment_time)
                      ->orWhere(function ($q) {
                          $q->where('appointment_time', $this->appointment_time)
                            ->where('id', '<', $this->id);
                      });
            })
            ->with('operation')
            ->get();

        $totalMinutes = 0;

        foreach ($appointmentsBefore as $appt) {
            if ($appt->operation) {
                $totalMinutes += $appt->operation->duration_minutes;
            }
        }

        return $totalMinutes;
    }

    // 🔥 C'EST TON TOUR
    public function isNow()
    {
        return $this->status == 'waiting' &&
               $this->appointment_date == date('Y-m-d') &&
               $this->appointment_time <= date('H:i:s') &&
               $this->getDynamicPosition() == 1;
    }

    // 🔥 ARRIVE BIENTÔT
    public function isSoon()
    {
        if ($this->appointment_date != date('Y-m-d') || $this->status != 'waiting') {
            return false;
        }

        $now = strtotime(date('H:i:s'));
        $appt = strtotime($this->appointment_time);

        return ($appt - $now) <= (15 * 60) && ($appt - $now) > 0;
    }

    // 🔥 MESSAGE INTELLIGENT
    public function getStatusMessage()
    {
        if ($this->isNow()) {
            return "🔔 C’est votre tour !";
        }

        if ($this->isSoon()) {
            return "⏳ Votre tour arrive bientôt";
        }

        return "⏱ Temps estimé : " . $this->getEstimatedWaitTime() . " min";
    }

    // RELATIONS
    public function operation()
    {
        return $this->belongsTo(Operation::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function agency()
    {
        return $this->belongsTo(Agency::class);
    }
}