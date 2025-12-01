<?php

namespace App\Http\Controllers;

use App\Models\JenisTiket;
use Illuminate\Http\Request;

class JenisTiketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $jenisTiket = JenisTiket::where('is_active', true)->get();
        
        return response()->json($jenisTiket);
    }
}