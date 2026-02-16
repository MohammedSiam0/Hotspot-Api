<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\Card;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AdminDashboardController extends Controller
{
 
     public function index()
    {
        $totalUsers   = User::where('role', 'user')->count();
        $totalBatches = Batch::count();
        $totalCards   = Card::count();
        $activeUsers  = User::where('is_active', 1)->count();

        // المصفوفة $stats لتتوافق مع الصفحة
        $stats = [
            'total_users'    => $totalUsers,
            'total_batches'  => $totalBatches,
            'total_cards'    => $totalCards,
            'active_users'   => $activeUsers,
            // مثال: عدد البطاقات المستخدمة وغير المستخدمة
            'used_cards'     => Card::where('status', 'used')->count(),
            'unused_cards'   => Card::where('status', 'unused')->count(),
            'cards_limit'    => 1000, // مثال للقيمة الثابتة لكل المستخدم
            'cards_used'     => Card::where('status', 'used')->count(),
            'cards_remaining'=> 1000 - Card::where('status', 'used')->count(),
            'usage_percentage'=> round(Card::where('status', 'used')->count() / 1000 * 100)
        ];

        // آخر المجموعات
        $recentBatches = Batch::orderBy('created_at', 'desc')->take(5)->get();

        // إحصائيات API (مثال)
        $apiStats = [
            'total_keys'    => \App\Models\ApiKey::count(),
            'status'   => \App\Models\ApiKey::where('status', 1)->count(),
            'total_requests'=> \App\Models\ApiKey::sum('requests_count'),
        ];

        return view('admin.dashboard', compact('stats', 'recentBatches', 'apiStats'));
    }
}


