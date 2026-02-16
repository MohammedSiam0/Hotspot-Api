<?php

namespace App\Services;

use App\Models\User;
use App\Models\Batch;
use App\Models\Card;
use App\Services\RandomGeneratorService;
use App\Services\FileParserService;
use Illuminate\Support\Facades\DB;


class CardMapperService
{
    private $randomGenerator;
    private $fileParser;
    
    public function __construct(
        RandomGeneratorService $randomGenerator,
        FileParserService $fileParser
    ) {
        $this->randomGenerator = $randomGenerator;
        $this->fileParser = $fileParser;
    }

    /**
     * معالجة الملف وإنشاء البطاقات
     * 
     * @param User $user
     * @param \Illuminate\Http\UploadedFile $file
     * @param string|null $batchName
     * @return Batch
     */
    public function processFile($user, $file, $batchName = null)
    {
        // التحقق من صحة الملف
        $this->fileParser->validate($file);
        
        // حفظ الملف
        $filePath = $file->store('uploads', 'public');
        $fullPath = storage_path('app/public/' . $filePath);
        $extension = $file->getClientOriginalExtension();
        
        // استخراج البيانات
        $credentials = $this->fileParser->parse($fullPath, $extension);
        
        if (empty($credentials)) {
            throw new \Exception('لم يتم العثور على بيانات صالحة في الملف');
        }
        
        $cardsCount = count($credentials);
        
        // التحقق من الحد المسموح للمستخدم
        // if (!$user->canCreateCards($cardsCount)) {
        //     throw new \Exception("تجاوزت الحد المسموح. لديك {$user->getRemainingCards()} بطاقة متبقية فقط");
        // }
        if (!$user->canCreateCards($credentials)) {
    throw new \Exception("Cards limit exceeded.");
}

        
        // الحصول على إعدادات الطباعة
        $settings = $user->printSettings ?? null;
        $randomLength = $settings ? $settings->random_length : 5;
        
        // التحقق من توفر مساحة كافية
        if (!$this->randomGenerator->hasEnoughSpace($randomLength, $user->id, $cardsCount)) {
            $suggestedLength = $this->randomGenerator->suggestLength($cardsCount);
            throw new \Exception("عدد الأرقام ({$randomLength}) غير كافٍ. يُنصح باستخدام {$suggestedLength} أرقام على الأقل");
        }
        
        // إنشاء Batch
        $batch = Batch::create([
            'user_id' => $user->id,
            'batch_name' => $batchName ?? 'Batch ' . now()->format('Y-m-d H:i'),
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $filePath,
            'cards_count' => $cardsCount,
        ]);
        
        // إنشاء البطاقات
        DB::transaction(function () use ($user, $batch, $credentials, $randomLength) {
            $cards = [];
            
            foreach ($credentials as $credential) {
                $randomUsername = $this->randomGenerator->generateUniqueUsername($randomLength, $user->id);
                $randomPassword = $this->randomGenerator->generateRandomPassword($randomLength);
                
                $cards[] = [
                    'user_id' => $user->id,
                    'batch_id' => $batch->id,
                    'original_username' => $credential['username'],
                    'original_password' => $credential['password'],
                    'random_username' => $randomUsername,
                    'random_password' => $randomPassword,
                    'status' => 'unused',
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            
            // إدراج دفعة واحدة للأداء
            Card::insert($cards);
            
            // تحديث عداد البطاقات للمستخدم
            $user->incrementCardsUsed(count($cards));
        });
        
        return $batch;
    }

    /**
     * الحصول على إحصائيات Batch
     * 
     * @param Batch $batch
     * @return array
     */
    public function getBatchStats($batch)
    {
        return [
            'total' => $batch->cards_count,
            'unused' => $batch->getUnusedCardsCount(),
            'used' => $batch->getUsedCardsCount(),
            'percentage_used' => $batch->cards_count > 0 
                ? round(($batch->getUsedCardsCount() / $batch->cards_count) * 100, 2)
                : 0,
        ];
    }
}
