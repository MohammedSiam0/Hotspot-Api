<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PrintedCard;
use Illuminate\Routing\Controller as RoutingController;

class CardApiController extends RoutingController
{
    /**
     * التحقق من البطاقة وإرجاع البيانات الأصلية
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function verify(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string'
        ]);

        $username = $request->username;
        $password = $request->password;

        // البحث عن البطاقة المطبوعة
        $printedCard = PrintedCard::where('generated_username', $username)
                                  ->where('generated_password', $password)
                                  ->with('card')
                                  ->first();

        if (!$printedCard) {
            return response()->json([
                'success' => false,
                'message' => 'البطاقة غير موجودة أو البيانات غير صحيحة'
            ], 404);
        }

        // تحديث حالة الاستخدام
        if (!$printedCard->is_used) {
            $printedCard->update([
                'is_used' => true,
                'used_at' => now()
            ]);
        }

        // إرجاع البيانات الأصلية
        return response()->json([
            'success' => true,
            'message' => 'تم التحقق بنجاح',
            'data' => [
                'original_username' => $printedCard->card->original_username,
                'original_password' => $printedCard->card->original_password,
                'generated_username' => $printedCard->generated_username,
                'generated_password' => $printedCard->generated_password,
                'network_code' => $printedCard->card->network->network_code,
                'is_used' => $printedCard->is_used,
                'used_at' => $printedCard->used_at
            ]
        ], 200);
    }

    /**
     * التحقق السريع - يرجع فقط البيانات الأصلية
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function quickVerify(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string'
        ]);

        $printedCard = PrintedCard::where('generated_username', $request->username)
                                  ->where('generated_password', $request->password)
                                  ->with('card')
                                  ->first();

        if (!$printedCard) {
            return response()->json([
                'success' => false
            ], 404);
        }

        return response()->json([
            'success' => true,
            'username' => $printedCard->card->original_username,
            'password' => $printedCard->card->original_password
        ], 200);
    }

    /**
     * فحص حالة البطاقة
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function checkStatus(Request $request)
    {
        $request->validate([
            'username' => 'required|string'
        ]);

        $printedCard = PrintedCard::where('generated_username', $request->username)
                                  ->first();

        if (!$printedCard) {
            return response()->json([
                'success' => false,
                'message' => 'البطاقة غير موجودة'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'is_used' => $printedCard->is_used,
            'used_at' => $printedCard->used_at
        ], 200);
    }
}
