<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ressource;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Global Stats
        $totalRessources = Ressource::count();
        $totalUsers = User::count();
        $activeReservations = Reservation::where('statut', 'active')->count();
        
        // Occupation Rate
        $occupationRate = $totalRessources > 0 ? round(($activeReservations / $totalRessources) * 100, 1) : 0;

        // User Specific Stats
        $myReservationsCount = $user->reservations()->count();
        $myPendingReservations = $user->reservations()->where('statut', 'en_attente')->count();
        
        // Recent Reservations (for list)
        if ($user->role === 'admin') {
            $recentReservations = Reservation::with(['utilisateur', 'ressource'])->latest('date_creation')->take(5)->get();
        } elseif ($user->role === 'responsable') {
            $categories = $user->categorieRessources->pluck('id_categorie');
            $recentReservations = Reservation::whereHas('ressource', function($q) use ($categories) {
                $q->whereIn('id_categorie', $categories);
            })->with(['utilisateur', 'ressource'])->latest('date_creation')->take(5)->get();
        } else {
            $recentReservations = $user->reservations()->with('ressource')->latest('date_creation')->take(5)->get();
        }

        // Chart Data (Reservations per month)
        $reservationsPerMonth = Reservation::selectRaw('MONTH(date_debut) as month, COUNT(*) as count')
            ->whereYear('date_debut', date('Y'))
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('count', 'month')
            ->toArray();
            
        // Fill missing months
        $chartData = [];
        for ($i = 1; $i <= 12; $i++) {
            $chartData[] = $reservationsPerMonth[$i] ?? 0;
        }

        return view('dashboard.index', compact(
            'totalRessources', 
            'totalUsers', 
            'activeReservations', 
            'occupationRate',
            'myReservationsCount',
            'myPendingReservations',
            'recentReservations',
            'chartData'
        ));
    }
}
