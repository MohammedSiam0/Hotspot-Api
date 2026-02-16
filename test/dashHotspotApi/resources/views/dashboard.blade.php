<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Hotspot Card Manager</title>
<style>
* {
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 20px;
    margin: 0;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
}

h2 {
    color: #fff;
    text-align: center;
    margin-bottom: 30px;
    font-size: 2em;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
}

.box {
    background: #fff;
    padding: 25px;
    margin-bottom: 20px;
    border-radius: 12px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

.box h3 {
    margin-top: 0;
    color: #667eea;
    border-bottom: 2px solid #667eea;
    padding-bottom: 10px;
}

button {
    background: #667eea;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 14px;
    transition: background 0.3s;
}

button:hover {
    background: #5568d3;
}

input[type="file"],
input[type="number"],
input[type="color"] {
    margin: 5px 0;
    padding: 8px;
    border: 1px solid #ddd;
    border-radius: 4px;
    width: 100%;
    max-width: 300px;
}

#designer {
    position: relative;
    display: inline-block;
    border: 2px solid #667eea;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
}

#designer img {
    display: block;
    max-width: 600px;
    width: 100%;
}

.draggable {
    position: absolute;
    cursor: move;
    font-weight: bold;
    padding: 5px;
    background: rgba(255,255,255,0.8);
    border: 1px dashed #667eea;
    border-radius: 3px;
    user-select: none;
}

.draggable:hover {
    background: rgba(255,255,255,0.95);
}

.error-box {
    background: #fee;
    padding: 15px;
    border: 1px solid #c33;
    border-radius: 6px;
    margin-bottom: 15px;
}

.error-box ul {
    margin: 0;
    padding-left: 20px;
}

.error-box li {
    color: #c33;
}

.success-box {
    background: #dfd;
    padding: 15px;
    border: 1px solid #3c3;
    border-radius: 6px;
    margin-bottom: 15px;
    color: #060;
}

.controls {
    margin-top: 15px;
    padding: 15px;
    background: #f9f9f9;
    border-radius: 6px;
}

.control-group {
    margin: 10px 0;
}

.control-group label {
    display: inline-block;
    width: 120px;
    font-weight: bold;
}

.btn-group {
    margin-top: 15px;
}

.btn-group button,
.btn-group a {
    margin-left: 10px;
}

.btn-secondary {
    background: #6c757d;
}

.btn-secondary:hover {
    background: #5a6268;
}
</style>
</head>
<body>

<div class="container">
    <h2>🎴 نظام إدارة بطاقات Hotspot</h2>

    @if ($errors->any())
    <div class="error-box">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    @if(session('success'))
    <div class="success-box">
        ✅ {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="error-box">
        ❌ {{ session('error') }}
    </div>
    @endif

    {{-- رفع صورة القالب --}}
    <div class="box">
        <h3>📤 رفع صورة القالب</h3>
        <form method="POST" action="{{ route('upload.template') }}" enctype="multipart/form-data">
            @csrf
            <input type="file" name="background_image" accept="image/*" required>
            <br><br>
            <button type="submit">رفع الصورة</button>
        </form>
    </div>

    {{-- رفع CSV/PDF --}}
    <div class="box">
        <h3>📋 رفع ملف البطاقات الأصلية (CSV/PDF)</h3>
        <form method="POST" action="{{ route('upload.csv') }}" enctype="multipart/form-data">
            @csrf
            <input type="file" name="csv_file" accept=".csv,.txt,.pdf" required>
            <br><br>
            <button type="submit">رفع الملف</button>
        </form>
    </div>

    {{-- توليد بطاقات --}}
    <div class="box">
        <h3>⚙️ توليد البطاقات للطباعة</h3>
        <form method="POST" action="{{ route('generate.cards') }}">
            @csrf
            <div class="control-group">
                <label>عدد الأرقام العشوائية:</label>
                <input type="number" name="digits_count" value="4" min="1" max="8" required>
            </div>
            <div class="control-group">
                <label>عدد البطاقات في الصفحة:</label>
                <input type="number" name="cards_per_page" value="10" min="1" max="50" required>
            </div>
            <br>
            <button type="submit">🎲 توليد وربط البطاقات</button>
        </form>
    </div>

    {{-- المصمم / معاينة البطاقة --}}
    @if($template && session('preview'))
    <div class="box">
        <h3>🎨 تصميم البطاقة</h3>
        <p style="color: #666; margin-bottom: 15px;">اسحب النصوص لتحديد موقعها على البطاقة</p>
        
        <div id="designer">
            <img src="{{ asset('storage/'.$template->background_image) }}" id="templateImage">
            <div id="usernameText" class="draggable"
                 data-field="username"
                 style="left:{{$template->username_x}}px; top:{{$template->username_y}}px;
                        font-size:{{$template->username_font_size}}px; color:{{$template->username_color}};">
                {{ session('preview')->generated_username }}
            </div>
            <div id="passwordText" class="draggable"
                 data-field="password"
                 style="left:{{$template->password_x}}px; top:{{$template->password_y}}px;
                        font-size:{{$template->password_font_size}}px; color:{{$template->password_color}};">
                {{ session('preview')->generated_password }}
            </div>
        </div>

        <div class="controls">
            <h4>تنسيق اسم المستخدم</h4>
            <div class="control-group">
                <label>حجم الخط:</label>
                <input type="number" id="usernameFontSize" value="{{$template->username_font_size}}" min="8" max="72">
            </div>
            <div class="control-group">
                <label>اللون:</label>
                <input type="color" id="usernameColor" value="{{$template->username_color}}">
            </div>

            <h4>تنسيق كلمة المرور</h4>
            <div class="control-group">
                <label>حجم الخط:</label>
                <input type="number" id="passwordFontSize" value="{{$template->password_font_size}}" min="8" max="72">
            </div>
            <div class="control-group">
                <label>اللون:</label>
                <input type="color" id="passwordColor" value="{{$template->password_color}}">
            </div>
        </div>

        <div class="btn-group">
            <button onclick="saveDesign()">💾 حفظ التصميم</button>
            <a href="{{ route('print') }}" target="_blank"><button type="button" class="btn-secondary">🖨️ طباعة البطاقات</button></a>
        </div>
    </div>
    @endif
</div>

<script>
// متغيرات التحكم في السحب
let selectedElement = null;
let offsetX = 0;
let offsetY = 0;

// تفعيل السحب للعناصر
document.querySelectorAll('.draggable').forEach(el => {
    el.addEventListener('mousedown', startDrag);
});

function startDrag(e) {
    selectedElement = e.target;
    const rect = selectedElement.getBoundingClientRect();
    const parentRect = document.getElementById('designer').getBoundingClientRect();
    
    offsetX = e.clientX - rect.left;
    offsetY = e.clientY - rect.top;
    
    document.addEventListener('mousemove', drag);
    document.addEventListener('mouseup', stopDrag);
    
    e.preventDefault();
}

function drag(e) {
    if (!selectedElement) return;
    
    const parentRect = document.getElementById('designer').getBoundingClientRect();
    
    let newX = e.clientX - parentRect.left - offsetX;
    let newY = e.clientY - parentRect.top - offsetY;
    
    // منع الخروج خارج الحدود
    newX = Math.max(0, Math.min(newX, parentRect.width - selectedElement.offsetWidth));
    newY = Math.max(0, Math.min(newY, parentRect.height - selectedElement.offsetHeight));
    
    selectedElement.style.left = newX + 'px';
    selectedElement.style.top = newY + 'px';
}

function stopDrag() {
    document.removeEventListener('mousemove', drag);
    document.removeEventListener('mouseup', stopDrag);
    selectedElement = null;
}

// تحديث حجم الخط واللون
document.getElementById('usernameFontSize').addEventListener('input', function() {
    document.getElementById('usernameText').style.fontSize = this.value + 'px';
});

document.getElementById('usernameColor').addEventListener('input', function() {
    document.getElementById('usernameText').style.color = this.value;
});

document.getElementById('passwordFontSize').addEventListener('input', function() {
    document.getElementById('passwordText').style.fontSize = this.value + 'px';
});

document.getElementById('passwordColor').addEventListener('input', function() {
    document.getElementById('passwordText').style.color = this.value;
});

// حفظ التصميم
function saveDesign() {
    const usernameEl = document.getElementById('usernameText');
    const passwordEl = document.getElementById('passwordText');
    
    const data = {
        username_x: parseInt(usernameEl.style.left),
        username_y: parseInt(usernameEl.style.top),
        username_font_size: parseInt(document.getElementById('usernameFontSize').value),
        username_color: document.getElementById('usernameColor').value,
        password_x: parseInt(passwordEl.style.left),
        password_y: parseInt(passwordEl.style.top),
        password_font_size: parseInt(document.getElementById('passwordFontSize').value),
        password_color: document.getElementById('passwordColor').value
    };
    
    fetch('{{ route('save.template') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(result => {
        if (result.status === 'ok') {
            alert('✅ تم حفظ التصميم بنجاح!');
        } else {
            alert('❌ حدث خطأ أثناء الحفظ');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('❌ حدث خطأ أثناء الحفظ');
    });
}
</script>

</body>
</html>
