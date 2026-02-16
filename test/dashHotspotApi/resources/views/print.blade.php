<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>طباعة البطاقات</title>
<style>
@media print {
    @page {
        size: A4;
        margin: 10mm;
    }
    d:\files\dashboard.blade.php
    .no-print {
        display: none !important;
    }
    
    .page-break {
        page-break-after: always;
    }
}

* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    font-family: Arial, sans-serif;
    background: #f0f0f0;
}

.no-print {
    background: #667eea;
    color: white;
    padding: 15px;
    text-align: center;
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    z-index: 1000;
    box-shadow: 0 2px 5px rgba(0,0,0,0.2);
}

.no-print button {
    background: white;
    color: #667eea;
    border: none;
    padding: 10px 30px;
    margin: 0 5px;
    border-radius: 5px;
    cursor: pointer;
    font-weight: bold;
}

.no-print button:hover {
    background: #f0f0f0;
}

.container {
    margin-top: 70px;
    padding: 20px;
}

.page {
    background: white;
    width: 210mm;
    min-height: 297mm;
    margin: 20px auto;
    padding: 15mm;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}

.cards-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 10mm;
}

.card-wrapper {
    position: relative;
    width: 100%;
    border: 1px dashed #ccc;
    page-break-inside: avoid;
}

.card-wrapper img {
    width: 100%;
    display: block;
}

.card-content {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
}

.username-text,
.password-text {
    position: absolute;
    font-weight: bold;
    white-space: nowrap;
}

@media print {
    body {
        background: white;
    }
    
    .container {
        margin-top: 0;
        padding: 0;
    }
    
    .page {
        margin: 0;
        box-shadow: none;
        page-break-after: always;
    }
    
    .page:last-child {
        page-break-after: auto;
    }
}
</style>
</head>
<body>

<div class="no-print">
    <h2>معاينة الطباعة - {{ $cards->count() }} بطاقة</h2>
    <button onclick="window.print()">🖨️ طباعة</button>
    <button onclick="window.close()">❌ إغلاق</button>
</div>

<div class="container">
    @php
        $chunks = $cards->chunk($cardsPerPage);
        $pageNumber = 1;
    @endphp

    @foreach($chunks as $pageCards)
    <div class="page {{ !$loop->last ? 'page-break' : '' }}">
        <div class="cards-grid">
            @foreach($pageCards as $card)
            <div class="card-wrapper">
                <img src="{{ asset('storage/'.$template->background_image) }}" alt="Card Template">
                <div class="card-content">
                    <div class="username-text"
                         style="left: {{ $template->username_x }}px;
                                top: {{ $template->username_y }}px;
                                font-size: {{ $template->username_font_size }}px;
                                color: {{ $template->username_color }};">
                        {{ $card->generated_username }}
                    </div>
                    <div class="password-text"
                         style="left: {{ $template->password_x }}px;
                                top: {{ $template->password_y }}px;
                                font-size: {{ $template->password_font_size }}px;
                                color: {{ $template->password_color }};">
                        {{ $card->generated_password }}
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div style="text-align: center; margin-top: 10px; color: #999; font-size: 10px;" class="no-print">
            صفحة {{ $pageNumber++ }} من {{ $chunks->count() }}
        </div>
    </div>
    @endforeach
</div>

</body>
</html>
