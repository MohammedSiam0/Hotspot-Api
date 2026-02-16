<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Network;
use App\Models\Card;
use App\Models\PrintedCard;
use App\Models\Template;
use Illuminate\Routing\Controller;

class CardController extends Controller
{
    // لوحة التحكم
    public function dashboard(){
        $template = Template::first();
        return view('dashboard', compact('template'));
    }

    // رفع قالب الصورة
    public function uploadTemplate(Request $request){
        $request->validate([
            'background_image' => 'required|image|max:2048'
        ]);

        $path = $request->file('background_image')->store('templates', 'public');

        $template = Template::first();
        if(!$template){
            Template::create(['background_image' => $path]);
        }else{
            $template->update(['background_image' => $path]);
        }

        return redirect()->back()->with('success', 'تم رفع القالب');
    }

    // رفع CSV/PDF ومعالجة البيانات
    public function uploadCSV(Request $request){
        $request->validate([
            'csv_file' => 'required|mimes:csv,txt,pdf'
        ]);

        $path = $request->file('csv_file')->store('uploads', 'public');

        $extension = $request->file('csv_file')->getClientOriginalExtension();
        $lines = [];

        if($extension == 'pdf'){
            $parser = new \Smalot\PdfParser\Parser();
            $pdf = $parser->parseFile(storage_path("app/public/".$path));
            $text = $pdf->getText();
            $lines = preg_split("/\r\n|\n|\r/", $text);
        } else {
            $lines = file(storage_path("app/public/".$path), FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        }

        $network = null;
        $imported = 0;

        for($i = 0; $i < count($lines); $i += 3){ 
            $userLine = $lines[$i] ?? null;
            $passLine = $lines[$i+1] ?? null;

            if(!$userLine || !$passLine) continue;

            $username = preg_replace('/[^a-zA-Z0-9]/', '', str_replace('Username ', '', $userLine));
            $password = preg_replace('/[^a-zA-Z0-9]/', '', str_replace('Password ', '', $passLine));

            // آخر 3 أرقام = network code
            $net_code = substr($username, -3);
            $net_code = preg_replace('/[^0-9]/', '', $net_code) ?: '000';

            // أنشئ أو استدعي الشبكة
            if(!$network || $network->network_code != $net_code){
                $network = Network::firstOrCreate(['network_code' => $net_code]);
            }

            // تحقق من عدم وجود البطاقة مسبقاً
            if(!Card::where('original_username', $username)->exists()){
                Card::create([
                    'network_id' => $network->id,
                    'original_username' => $username,
                    'original_password' => $password,
                    'csv_file' => $path
                ]);
                $imported++;
            }
        }

        return redirect()->back()->with('success', "تم رفع الملف ومعالجة {$imported} بطاقة");
    }

    // توليد البطاقات
    public function generateCards(Request $request){
        $request->validate([
            'digits_count' => 'required|integer|min:1|max:8',
            'cards_per_page' => 'required|integer|min:1|max:50'
        ]);

        $digits = $request->digits_count;
        $cards = Card::all();
        
        if($cards->isEmpty()){
            return redirect()->back()->with('error', 'لا توجد بطاقات أصلية. قم برفع ملف CSV أولاً.');
        }

        // حذف البطاقات المطبوعة السابقة
        PrintedCard::truncate();

        $generated = 0;
        foreach($cards as $card){
            // توليد رقم عشوائي فريد
            do {
                $random = rand(pow(10, $digits - 1), pow(10, $digits) - 1);
                $genUsername = $card->original_username . $random;
                $exists = PrintedCard::where('generated_username', $genUsername)->exists();
            } while ($exists);

            PrintedCard::create([
                'card_id' => $card->id,
                'generated_username' => $genUsername,
                'generated_password' => $card->original_password . $random,
                'random_suffix' => $random,
                'digits_count' => $digits
            ]);
            $generated++;
        }

        // إرسال آخر بطاقة للمعاينة
        $preview = PrintedCard::latest()->first();

        return redirect()->back()->with([
            'success' => "تم توليد {$generated} بطاقة",
            'preview' => $preview,
            'cards_per_page' => $request->cards_per_page
        ]);
    }

    // حفظ تصميم المصمم
    public function saveTemplate(Request $request){
        $request->validate([
            'username_x' => 'required|integer',
            'username_y' => 'required|integer',
            'username_font_size' => 'required|integer',
            'username_color' => 'required|string',
            'password_x' => 'required|integer',
            'password_y' => 'required|integer',
            'password_font_size' => 'required|integer',
            'password_color' => 'required|string'
        ]);

        $template = Template::first();
        if(!$template){
            return response()->json(['status' => 'error', 'message' => 'لا يوجد قالب'], 404);
        }

        $template->update($request->only([
            'username_x', 'username_y', 'username_font_size', 'username_color',
            'password_x', 'password_y', 'password_font_size', 'password_color'
        ]));

        return response()->json(['status' => 'ok', 'message' => 'تم حفظ التصميم']);
    }

    // صفحة الطباعة
    public function print(){
        $template = Template::first();
        
        if(!$template){
            return redirect()->route('dashboard')->with('error', 'قم برفع قالب الصورة أولاً');
        }

        $cards = PrintedCard::with('card')->get();
        
        if($cards->isEmpty()){
            return redirect()->route('dashboard')->with('error', 'لا توجد بطاقات للطباعة. قم بتوليد البطاقات أولاً.');
        }

        $cardsPerPage = session('cards_per_page', 10);
        
        return view('print', compact('cards', 'template', 'cardsPerPage'));
    }
}
