<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول</title>
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,800" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/loginA.css') }}">
</head>
<body>
    <div class="main-container">
        <!-- القسم الخاص بالصورة -->
        <div class="image-side">
            <!--<i class="fas fa-user-shield admin-icon-big"></i>-->
            <img src="{{ asset('images\topics\WhatsApp_Image_2025-05-13_at_12.09.04_ad98f1a9-removebg-preview.png') }}" alt="Admin Image" class="admin-image">
        </div>

        <!-- القسم الخاص بالفورم -->
        <div class="form-side">
            <form method="POST" action="{{ url('/loginA') }}">
                @csrf
                <h1>تسجيل الدخول الادمين</h1>

                <!-- حقل البريد الإلكتروني -->
                <div class="input-icon-container">
                    <i class="fas fa-envelope input-icon"></i>
                    <input type="email" name="email" placeholder="البريد الإلكتروني" value="{{ old('email') }}" required/>
                </div>
                @error('email')
                    <span class="error-message">{{ $message }}</span>
                @enderror

                <!-- حقل كلمة المرور -->
                <div class="input-icon-container">
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password" name="password" placeholder="كلمة المرور" required/>
                </div>
                @error('password')
                    <span class="error-message">{{ $message }}</span>
                @enderror

                <br>
                <button type="submit">تسجيل الدخول</button>
            </form>
        </div>
    </div>
</body>
</html>
