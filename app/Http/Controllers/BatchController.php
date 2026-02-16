<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
 
use App\Models\Batch;
use App\Models\User;
// use Illuminate\Support\Facades\Auth;

use App\Services\CardMapperService;
use App\Services\PdfGeneratorService;
use Illuminate\Support\Facades\Auth;

class BatchController extends Controller
{
    private $cardMapper;
    private $pdfGenerator;
    
    public function __construct(
        CardMapperService $cardMapper,
        PdfGeneratorService $pdfGenerator
    ) {
        $this->cardMapper = $cardMapper;
        $this->pdfGenerator = $pdfGenerator;
    }

    /**
     * عرض جميع الـ Batches
     */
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


    /**
     * صفحة رفع ملف جديد
     */
  public function create()
{
$user = Auth::user();
/** @var \App\Models\User $user */
$remainingCards = $user->getRemainingCards();
if ($remainingCards === null) {
    $remainingCards = 'غير محدود';
}

    return view('batches.create', [
        'remainingCards' => $remainingCards
    ]);
}


    /**
     * رفع الملف ومعالجته
     */
    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:pdf,csv,txt|max:10240', // 10MB
            'batch_name' => 'nullable|string|max:255',
        ]);
        
        $user = Auth::user();
        
        try {
            $batch = $this->cardMapper->processFile(
                $user, 
                $request->file('file'),
                $request->batch_name
            );
            
            return redirect()->route('batches.show', $batch->id)
                           ->with('success', "تم إنشاء {$batch->cards_count} بطاقة بنجاح!");
                           
        } catch (\Exception $e) {
            return redirect()->back()
                           ->with('error', $e->getMessage())
                           ->withInput();
        }
    }

    /**
     * عرض تفاصيل Batch
     */
    public function show($id)
    {
        $user = Auth::user();
        $batch = Batch::where('user_id', $user->id)->findOrFail($id);
        
        $cards = $batch->cards()->paginate(50);
$stats = $this->cardMapper->getBatchStats($batch);

// إذا المفتاح غير موجود، اضبط قيمة افتراضية
$stats['unused_cards'] = $stats['unused_cards'] ?? 0;

return view('batches.show', compact('batch', 'cards', 'stats'));
    }

    /**
     * توليد PDF للطباعة
     */
    public function print($id)
    {
        $user = Auth::user();
        $batch = Batch::where('user_id', $user->id)->findOrFail($id);
        
        // الحصول على إعدادات الطباعة
        $settings = $user->printSettings;
        
        if (!$settings) {
            return redirect()->back()
                           ->with('error', 'يجب تكوين إعدادات الطباعة أولاً');
        }
        
        if (!$settings->background_image) {
            return redirect()->back()
                           ->with('error', 'يجب رفع صورة خلفية البطاقة أولاً');
        }
        
        try {
            $pdfPath = $this->pdfGenerator->generate($batch, $settings);
            
            return response()->download(storage_path('app/public/' . $pdfPath));
            
        } catch (\Exception $e) {
            return redirect()->back()
                           ->with('error', 'فشل توليد PDF: ' . $e->getMessage());
        }
    }

    /**
     * حذف Batch
     */
    public function destroy($id)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $batch = Batch::where('user_id', $user->id)->findOrFail($id);
        
        $cardsCount = $batch->cards_count;
        
        $batch->delete();
        
        // تحديث عداد البطاقات
        $user->decrementCardsUsed($cardsCount);
        
        return redirect()->route('batches.index')
                       ->with('success', 'تم حذف الـ Batch بنجاح');
    }
}
