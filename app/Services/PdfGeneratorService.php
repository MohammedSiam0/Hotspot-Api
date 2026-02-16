<?php

namespace App\Services;

use App\Models\Batch;
use App\Models\PrintSetting;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Storage;

class PdfGeneratorService
{
    /**
     * Generate PDF from batch
     *
     * @param Batch $batch
     * @param array|null $settings
     * @return string Path to generated PDF
     * @throws \Exception
     */
    public function generate(Batch $batch, $settings = null)
    {
        try {
            $pdf = app('dompdf.wrapper');
            
            $html = $this->generateHtml($batch, $settings);
            
            $pdf->loadHTML($html);
            $pdf->setPaper('A4', 'portrait');
            
            $filename = 'batch_' . $batch->id . '_' . time() . '.pdf';
            $path = 'pdfs/' . $filename;
            
            Storage::disk('public')->put($path, $pdf->output());
            
            // Save the PDF path to batch
            $batch->update(['pdf_path' => $path]);
            
            return $path;
        } catch (\Exception $e) {
            throw new \Exception('فشل في إنشاء ملف PDF: ' . $e->getMessage());
        }
    }

    /**
     * Generate HTML for PDF
     *
     * @param Batch $batch
     * @param array|null $settings
     * @return string
     */
    private function generateHtml(Batch $batch, $settings = null)
    {
        $cards = $batch->cards;
        $setting = $settings ? new PrintSetting($settings) : $batch->printSetting ?? new PrintSetting();

        $html = <<<HTML
<!DOCTYPE html>
<html dir="rtl">
<head>
    <meta charset="UTF-8">
    <style>
        body {
            margin: 0;
            padding: 10px;
            font-family: Arial, sans-serif;
            background: #f5f5f5;
        }
        .card {
            width: {$setting->card_width}mm;
            height: {$setting->card_height}mm;
            border: 1px solid #ddd;
            margin: 5mm;
            padding: 5mm;
            background: white;
            display: inline-block;
            page-break-inside: avoid;
            position: relative;
            box-sizing: border-box;
        }
        .card-content {
            font-size: 10pt;
            line-height: 1.4;
        }
        .card-header {
            text-align: center;
            font-weight: bold;
            margin-bottom: 5mm;
            border-bottom: 1px solid #ccc;
            padding-bottom: 3mm;
        }
        .card-row {
            margin: 2mm 0;
        }
        .username {
            color: #01579b;
            font-weight: bold;
        }
        .password {
            color: #d32f2f;
            font-weight: bold;
        }
        .qr-code {
            position: absolute;
            bottom: 5mm;
            left: 5mm;
            width: 20mm;
            height: 20mm;
        }
    </style>
</head>
<body>
HTML;

        foreach ($cards as $card) {
            $qrData = json_encode([
                'username' => $card->username,
                'password' => $card->password,
                'batch_id' => $batch->id
            ]);
            
            $qrCode = QrCode::format('png')
                ->size(100)
                ->generate($qrData);
            $qrBase64 = base64_encode($qrCode);

            $html .= <<<HTML
    <div class="card">
        <div class="card-header">بيانات الدخول</div>
        <div class="card-content">
            <div class="card-row">
                <span class="username">اسم المستخدم:</span>
                <span>{$card->username}</span>
            </div>
            <div class="card-row">
                <span class="password">كلمة المرور:</span>
                <span>{$card->password}</span>
            </div>
        </div>
        <img src="data:image/png;base64,{$qrBase64}" class="qr-code" alt="QR Code">
    </div>
HTML;
        }

        $html .= <<<HTML
</body>
</html>
HTML;

        return $html;
    }

    /**
     * Get batch statistics for PDF
     *
     * @param Batch $batch
     * @return array
     */
    public function getBatchStats(Batch $batch)
    {
        return [
            'total_cards' => $batch->cards_count ?? $batch->cards()->count(),
            'created_at' => $batch->created_at->format('Y-m-d H:i:s'),
            'user_name' => $batch->user->name ?? 'Unknown',
            'status' => $batch->status,
            'pdf_path' => $batch->pdf_path ?? null
        ];
    }
}
