<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
// 👇 TAMBAHKAN BARIS INI (PENTING!)
use App\Models\Car; 

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        if ($user->role === 'admin') {
            $cars = Car::latest()->get();
        } else {
            $cars = Car::latest()->get();
        }

        return view('dashboard', compact('cars'));
    }
}