<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Operation;

class OperationController extends Controller
{
    // Retourne toutes les opérations
    public function index()
    {
        $operations = Operation::all(); // récupère toutes les opérations de la DB
        return response()->json($operations);
    }
}