<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ApiKey;
use App\Models\Batch;

class ApiKeyController extends Controller
{
   public function index()
{
    $user = Auth::user();

    // آخر 5 مجموعات
    $recentBatches = Batch::where('user_id', $user->id)
                          ->latest()
                          ->take(5)
                          ->get();

    // إحصائيات عامة
    $totalBatches = Batch::where('user_id', $user->id)->count();
    $totalCards = $user->cards()->count();
    $usedCards = $user->cards()->where('status', 'used')->count();
    $unusedCards = $totalCards - $usedCards;
    $cardsLimit = $user->cards_limit ?? 0;
    $cardsUsed = $usedCards;
    $cardsRemaining = $cardsLimit - $cardsUsed;
    $usagePercentage = $cardsLimit > 0 ? round(($cardsUsed / $cardsLimit) * 100) : 0;

    $stats = [
        'total_batches' => $totalBatches,
        'total_cards' => $totalCards,
        'used_cards' => $usedCards,
        'unused_cards' => $unusedCards,
        'cards_used' => $cardsUsed,
        'cards_limit' => $cardsLimit,
        'cards_remaining' => $cardsRemaining,
        'usage_percentage' => $usagePercentage,
    ];

    // إحصائيات API
    $totalKeys = $user->apiKeys()->count();
    $activeKeys = $user->apiKeys()->where('status', 'active')->count();
    $totalRequests = $user->apiKeys()->sum('requests_count'); // لو عندك حقل requests_count

    $apiStats = [
        'total_keys' => $totalKeys,
        'active_keys' => $activeKeys,
        'total_requests' => $totalRequests,
    ];

    return view('dashboard', compact('stats', 'recentBatches', 'apiStats'));
}


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);
        
        $user = Auth::user();
        
        $apiKey = ApiKey::create([
            'user_id' => $user->id,
            'api_key' => ApiKey::generate(),
            'name' => $request->name,
            'status' => 'active',
        ]);
        
        return redirect()->back()
                       ->with('success', 'تم إنشاء API Key جديد')
                       ->with('new_api_key', $apiKey->api_key);
    }

    public function toggle($id)
    {
        $user = Auth::user();
        $apiKey = ApiKey::where('user_id', $user->id)->findOrFail($id);
        
        $newStatus = $apiKey->status === 'active' ? 'inactive' : 'active';
        $apiKey->update(['status' => $newStatus]);
        
        $message = $newStatus === 'active' ? 'تم تفعيل المفتاح' : 'تم تعطيل المفتاح';
        
        return redirect()->back()->with('success', $message);
    }

    public function destroy($id)
    {
        $user = Auth::user();
        $apiKey = ApiKey::where('user_id', $user->id)->findOrFail($id);
        
        $apiKey->delete();
        
        return redirect()->back()->with('success', 'تم حذف المفتاح');
    }
}
