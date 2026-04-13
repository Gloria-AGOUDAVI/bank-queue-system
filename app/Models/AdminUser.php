<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class AdminUser extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'password',
        'agency_id',
    ];

    protected $hidden = [
        'password',
    ];

    // 🔗 Relation avec Agency
    public function agency()
    {
        return $this->belongsTo(Agency::class);
    }
}
