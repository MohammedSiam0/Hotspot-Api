<?php

namespace App\Services;

use App\Models\Card;
use Illuminate\Support\Facades\DB;

class RandomGeneratorService
{
    /**
     * توليد رقم عشوائي فريد لـ Username
     * 
     * @param int $length طول الرقم
     * @param int $userId معرف المستخدم
     * @param int $maxAttempts أقصى عدد محاولات
     * @return string
     * @throws \Exception
     */
    public function generateUniqueUsername($length, $userId, $maxAttempts = 100)
    {
        $attempts = 0;
        
        do {
            $number = $this->generateRandomNumber($length);
            $attempts++;
            
            if ($attempts > $maxAttempts) {
                throw new \Exception("فشل توليد رقم فريد بعد {$maxAttempts} محاولة. قد تحتاج لزيادة طول الرقم.");
            }
            
            $exists = Card::where('random_username', $number)
                         ->where('user_id', $userId)
                         ->exists();
                         
        } while ($exists);
        
        return $number;
    }

    /**
     * توليد رقم عشوائي لـ Password
     * لا يشترط أن يكون فريداً لأن Username هو المفتاح الأساسي
     * 
     * @param int $length طول الرقم
     * @return string
     */
    public function generateRandomPassword($length)
    {
        return $this->generateRandomNumber($length);
    }

    /**
     * توليد رقم عشوائي آمن
     * 
     * @param int $length
     * @return string
     */
    private function generateRandomNumber($length)
    {
        // استخدام random_int للأمان العالي
        $min = pow(10, $length - 1);
        $max = pow(10, $length) - 1;
        
        $number = random_int($min, $max);
        
        return str_pad($number, $length, '0', STR_PAD_LEFT);
    }

    /**
     * التحقق من توفر مساحة كافية للتوليد
     * 
     * @param int $length
     * @param int $userId
     * @param int $cardsToGenerate
     * @return bool
     */
    public function hasEnoughSpace($length, $userId, $cardsToGenerate)
    {
        // إجمالي الاحتمالات الممكنة
        $totalPossible = pow(10, $length);
        
        // عدد البطاقات الحالية للمستخدم
        $currentCards = Card::where('user_id', $userId)->count();
        
        // نسبة الاستخدام المتوقعة
        $expectedUsage = ($currentCards + $cardsToGenerate) / $totalPossible;
        
        // لا نسمح بتجاوز 70% من المساحة لتجنب التضارب
        return $expectedUsage < 0.7;
    }

    /**
     * اقتراح طول مناسب للأرقام
     * 
     * @param int $cardsCount
     * @return int
     */
    public function suggestLength($cardsCount)
    {
        // نضمن أن المساحة كافية مع هامش أمان
        $needed = $cardsCount * 3; // 3x للأمان
        $length = strlen((string)$needed);
        
        return max(5, $length); // الحد الأدنى 5 أرقام
    }
}
