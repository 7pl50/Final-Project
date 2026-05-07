<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,800" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <title>تسجيل الدخول</title>
</head>
<body>
    <div class="container" id="container">
        <div class="form-container sign-in-container">
            <form method="POST" action="{{ url('/login') }}">
                @csrf
                <h1> تسجيل الدخول</h1><br>

                <!-- حقل البريد الإلكتروني -->
                <div class="input-icon-container">
                    <i class="fas fa-envelope input-icon"></i>
                    <input type="email" name="email" placeholder="البريد الإلكتروني" value="{{ old('email') }}" required/>
                </div>
                <!-- رسالة الخطأ الخاصة بالبريد الإلكتروني -->
                @error('email')
                    <span class="error-message">{{ $message }}</span>
                @enderror

                <!-- حقل كلمة المرور -->
                <div class="input-icon-container">
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password" name="password" placeholder="كلمة المرور" required />
                </div>

                <!-- رسالة الخطأ الخاصة بكلمة المرور (أسفل حقل كلمة المرور) -->
                @error('password')
                    <span class="error-message">{{ $message }}</span>
                @enderror

                <br><br>
                <button type="submit">تسجيل الدخول</button>
            </form>
        </div>
        <div class="overlay-container">
            <div class="overlay">
                <div class="overlay-panel overlay-left">
                    <button class="ghost" id="signIn" style="cursor: pointer;">تسجيل الدخول</button>
                </div>
                <div class="overlay-panel overlay-right">
                    <h1>مرحبًا بعودتك</h1>
                    <p>أدخل تفاصيلك الشخصية وابدأ رحلتك معنا</p>
                    <p>ليس لديك حساب؟</p>
                    <button class="ghost signUpBtn" id="signUp" onclick="window.location.href='{{ route('signup') }}'" style="cursor: pointer;">سجل الان</button>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
