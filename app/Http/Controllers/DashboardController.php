<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Batch;
use App\Models\Card;
use App\Models\ApiKey;

class DashboardController extends Controller
{
  
    public function index()
    {
        // $user = Auth::user();
        
        // $stats = [
        //     'total_users' => \App\Models\User::where('role', 'user')->count(),
        //     'total_batches' => \App\Models\Batch::count(),
        //     'total_cards' => \App\Models\Card::count(),
        //     'total_services' => \App\Models\Service::count(),
        //     'active_users' => \App\Models\User::where('role', 'user')->where('is_active', true)->count(),
        // ];
        
        // return view('admin.dashboard', compact('stats'));


}
 public function index()
    {
        $user = Auth::user();

        // ===== إحصائيات عامة =====
        $totalBatches = Batch::where('user_id', $user->id)->count();
        $totalCards   = Card::where('user_id', $user->id)->count();
        $unusedCards  = Card::where('user_id', $user->id)
                            ->where('status', 'unused')
                            ->count();
        $usedCards    = Card::where('user_id', $user->id)
                            ->where('status', 'used')
                            ->count();

        $cardsLimit   = $user->cards_limit ?? 0;
        $cardsUsed    = $user->cards_used ?? 0;
        $cardsRemaining = $user->getRemainingCards() ?? 0;

        $usagePercentage = $cardsLimit > 0
            ? round(($cardsUsed / $cardsLimit) * 100, 2)
            : 0;

        $stats = [
            'total_batches'    => $totalBatches,
            'total_cards'      => $totalCards,
            'unused_cards'     => $unusedCards,
            'used_cards'       => $usedCards,
            'cards_limit'      => $cardsLimit,
            'cards_used'       => $cardsUsed,
            'cards_remaining'  => $cardsRemaining,
            'usage_percentage' => $usagePercentage,
        ];

        // ===== آخر المجموعات =====
        $recentBatches = Batch::where('user_id', $user->id)
                              ->latest()
                              ->take(5)
                              ->get();

        // ===== API Stats =====
        $totalKeys   = $user->apiKeys()->count();
        $activeKeys  = $user->apiKeys()->where('status', 'active')->count();
        $totalRequests = $user->apiKeys()->sum('requests_count'); // تأكد أن العمود موجود

        $apiStats = [
            'total_keys'      => $totalKeys,
            'active_keys'     => $activeKeys,
            'total_requests'  => $totalRequests,
        ];

        return view('dashboard', compact('stats', 'recentBatches', 'apiStats'));
    }

}
