<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\PrintSetting;
use App\Models\Card;

class PrintSettingController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $settings = $user->printSettings ?? PrintSetting::make(PrintSetting::getDefaultSettings());
        
        // بطاقة تجريبية للمعاينة
        $sampleCard = Card::where('user_id', $user->id)->latest()->first();
        
        if (!$sampleCard) {
            $sampleCard = (object)[
                'random_username' => '12345',
                'random_password' => '67890',
            ];
        }
        
        // الخيارات المتاحة
        $gridOptions = PrintSetting::getGridOptions();
        $templates = PrintSetting::getTemplates();
        
        return view('settings.print', compact('settings', 'sampleCard', 'gridOptions', 'templates'));
    }

    public function uploadFrontBackground(Request $request)
    {
        $request->validate([
            'front_background_image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);
        
        $user = Auth::user();
        $path = $request->file('front_background_image')->store('backgrounds', 'public');
        
        $settings = $user->printSettings;
        
        if (!$settings) {
            $settings = PrintSetting::create(array_merge(
                PrintSetting::getDefaultSettings(),
                [
                    'user_id' => $user->id,
                    'front_background_image' => $path,
                    'front_template' => 'custom'
                ]
            ));
        } else {
            $settings->update([
                'front_background_image' => $path,
                'front_template' => 'custom'
            ]);
        }
        
        return redirect()->back()->with('success', 'تم رفع صورة الوجه الأمامي بنجاح');
    }

    public function uploadBackBackground(Request $request)
    {
        $request->validate([
            'back_background_image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);
        
        $user = Auth::user();
        $path = $request->file('back_background_image')->store('backgrounds', 'public');
        
        $settings = $user->printSettings ?? PrintSetting::create(array_merge(
            PrintSetting::getDefaultSettings(),
            ['user_id' => $user->id]
        ));
        
        $settings->update([
            'back_background_image' => $path,
            'back_template' => 'custom',
            'has_back' => true
        ]);
        
        return redirect()->back()->with('success', 'تم رفع صورة الوجه الخلفي بنجاح');
    }

    public function update(Request $request)
    {
        $request->validate([
            'cards_per_page' => 'required|integer|min:1|max:90',
            'columns' => 'required|integer|min:1|max:10',
            'rows' => 'required|integer|min:1|max:20',
            'front_template' => 'required|string',
            'username_x' => 'required|integer',
            'username_y' => 'required|integer',
            'username_font_size' => 'required|integer|min:6|max:48',
            'username_font_color' => 'required|string',
            'password_x' => 'required|integer',
            'password_y' => 'required|integer',
            'password_font_size' => 'required|integer|min:6|max:48',
            'password_font_color' => 'required|string',
            'random_length' => 'required|integer|min:4|max:10',
            'enable_qr' => 'boolean',
            'qr_size' => 'nullable|integer|min:10|max:100',
            'qr_ip' => 'nullable|string',
            'qr_on_back' => 'boolean',
            'has_back' => 'boolean',
            'flip_long_edge' => 'boolean',
            'remove_line_code' => 'boolean',
        ]);
        
        $user = Auth::user();
        $settings = $user->printSettings;
        
        $data = $request->only([
            'cards_per_page', 'columns', 'rows', 'front_template',
            'username_x', 'username_y', 'username_font_size', 'username_font_color',
            'password_x', 'password_y', 'password_font_size', 'password_font_color',
            'random_length', 'qr_size', 'qr_ip'
        ]);
        
        // Boolean fields
        $data['enable_qr'] = $request->has('enable_qr');
        $data['qr_on_back'] = $request->has('qr_on_back');
        $data['has_back'] = $request->has('has_back');
        $data['flip_long_edge'] = $request->has('flip_long_edge');
        $data['remove_line_code'] = $request->has('remove_line_code');
        
        if ($request->has('back_template')) {
            $data['back_template'] = $request->back_template;
        }
        
        if (!$settings) {
            $data['user_id'] = $user->id;
            PrintSetting::create($data);
        } else {
            $settings->update($data);
        }
        
        return response()->json([
            'success' => true,
            'message' => 'تم حفظ الإعدادات بنجاح'
        ]);
    }

    public function selectGrid(Request $request)
    {
        $gridKey = $request->grid;
        $gridOptions = PrintSetting::getGridOptions();
        
        if (!isset($gridOptions[$gridKey])) {
            return redirect()->back()->with('error', 'خيار الشبكة غير صالح');
        }
        
        $grid = $gridOptions[$gridKey];
        $user = Auth::user();
        $settings = $user->printSettings;
        
        $data = [
            'cards_per_page' => $grid['cards'],
            'columns' => $grid['cols'],
            'rows' => $grid['rows'],
        ];
        
        if (!$settings) {
            $data['user_id'] = $user->id;
            $data = array_merge(PrintSetting::getDefaultSettings(), $data);
            PrintSetting::create($data);
        } else {
            $settings->update($data);
        }
        
        return redirect()->back()->with('success', "تم تطبيق شبكة {$grid['cards']} بطاقة ({$grid['cols']} × {$grid['rows']})");
    }
}
