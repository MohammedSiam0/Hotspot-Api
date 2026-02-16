<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Card;
use App\Models\ApiKey;

class CardVerificationController extends Controller
{
    /**
     * التحقق من البطاقة وإرجاع البيانات الأصلية
     * 
     * POST /api/verify
     * Headers: Authorization: Bearer {api_key}
     * Body: {"random_username": "12345", "random_password": "67890"}
     */
    public function verify(Request $request)
    {
        // التحقق من API Key
        $apiKeyModel = $this->validateApiKey($request);
        
        if (!$apiKeyModel) {
            return response()->json([
                'success' => false,
                'message' => 'API Key غير صالح أو معطل',
            ], 401);
        }
        
        // Validation
        $request->validate([
            'random_username' => 'required|string',
            'random_password' => 'required|string',
        ]);
        
        // البحث عن البطاقة
        $card = Card::where('user_id', $apiKeyModel->user_id)
                   ->byRandomCredentials(
                       $request->random_username,
                       $request->random_password
                   )
                   ->first();
        
        if (!$card) {
            return response()->json([
                'success' => false,
                'message' => 'البطاقة غير موجودة أو البيانات غير صحيحة',
            ], 404);
        }
        
        // تسجيل استخدام البطاقة
        if ($card->status === 'unused') {
            $card->markAsUsed($request->ip());
        }
        
        // تسجيل استخدام API Key
        $apiKeyModel->recordUsage();
        
        // إرجاع البيانات الأصلية
        return response()->json([
            'success' => true,
            'message' => 'تم التحقق بنجاح',
            'data' => [
                'original_username' => $card->original_username,
                'original_password' => $card->original_password,
                'random_username' => $card->random_username,
                'random_password' => $card->random_password,
                'status' => $card->status,
                'was_used' => $card->isUsed(),
                'used_at' => $card->used_at?->toDateTimeString(),
            ],
        ], 200);
    }

    /**
     * التحقق السريع - يرجع فقط البيانات الأصلية
     * 
     * POST /api/quick-verify
     */
    public function quickVerify(Request $request)
    {
        // التحقق من API Key
        $apiKeyModel = $this->validateApiKey($request);
        
        if (!$apiKeyModel) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 401);
        }
        
        $request->validate([
            'random_username' => 'required|string',
            'random_password' => 'required|string',
        ]);
        
        $card = Card::where('user_id', $apiKeyModel->user_id)
                   ->byRandomCredentials(
                       $request->random_username,
                       $request->random_password
                   )
                   ->first();
        
        if (!$card) {
            return response()->json([
                'success' => false,
            ], 404);
        }
        
        // تسجيل استخدام البطاقة
        if ($card->status === 'unused') {
            $card->markAsUsed($request->ip());
        }
        
        $apiKeyModel->recordUsage();
        
        return response()->json([
            'success' => true,
            'username' => $card->original_username,
            'password' => $card->original_password,
        ], 200);
    }

    /**
     * فحص حالة البطاقة
     * 
     * POST /api/check-status
     */
    public function checkStatus(Request $request)
    {
        $apiKeyModel = $this->validateApiKey($request);
        
        if (!$apiKeyModel) {
            return response()->json(['success' => false], 401);
        }
        
        $request->validate([
            'random_username' => 'required|string',
        ]);
        
        $card = Card::where('user_id', $apiKeyModel->user_id)
                   ->where('random_username', $request->random_username)
                   ->first();
        
        if (!$card) {
            return response()->json([
                'success' => false,
                'message' => 'البطاقة غير موجودة',
            ], 404);
        }
        
        return response()->json([
            'success' => true,
            'status' => $card->status,
            'is_used' => $card->isUsed(),
            'used_at' => $card->used_at?->toDateTimeString(),
        ], 200);
    }

    /**
     * التحقق من صحة API Key
     * 
     * @param Request $request
     * @return ApiKey|null
     */
    private function validateApiKey($request)
    {
        $apiKey = $request->header('Authorization');
        
        if (!$apiKey) {
            return null;
        }
        
        // إزالة "Bearer " من البداية
        $apiKey = str_replace('Bearer ', '', $apiKey);
        
        $apiKeyModel = ApiKey::where('api_key', $apiKey)
                            ->active()
                            ->first();
        
        return $apiKeyModel;
    }
}
