<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>الملف الشخصي</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.materialdesignicons.com/5.4.55/css/materialdesignicons.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        body {
            background: linear-gradient(to bottom, #143d6d, #0b1d3a);
            font-family: 'Tajawal', sans-serif;
            direction: rtl;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 30px;
        }

        .user-card-full {
            border-radius: 20px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.5);
            overflow: hidden;
            width: 100%;
            max-width: 1200px;
        }

        .user-profile {
            background-color: transparent;
            color: white;
            padding: 50px 20px;
            text-align: center;
        }

        .user-profile img {
            border-radius: 15px;
            margin-bottom: 25px;
            width: 120px;
            height: 120px;
        }

        .info-section {
            background-color: #fff;
            padding: 3rem;
            color: #2e2e2e;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .info-section h6 {
            color: #333;
            font-size: 20px;
        }

        .b-b-default {
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
        }

        .text-muted {
            color: #555 !important;
            font-size: 17px;
        }

        .f-w-600 {
            font-weight: 600;
        }

        .btn-custom {
            background-color: #143d6d;
            color: white;
        }

        .btn-custom:hover {
            background-color: #0b1d3a;
            color: white;
        }

        .buttons-row {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin-top: 20px;
        }

        .logout-icon {
            font-size: 30px;
            color: #143d6d;
            cursor: pointer;
            margin-bottom: 20px;
        }

        .logout-icon:hover {
            color: #0b1d3a;
        }
   .initials-circle {
    width: 120px;
    height: 120px;
    background: linear-gradient(135deg, #888888, #555555); /* تدرج رمادي */
    color: white;
    font-size: 52px;
    font-weight: 700;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 25px auto;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3); /* ظل خفيف */
    font-family: 'Tajawal', sans-serif;
    user-select: none;
}

    </style>
</head>
<body>
@php
    
    $user = null;
    $role = null;

    if (Auth::guard('student')->check()) {
        $user = Auth::guard('student')->user();
        $role = 'student';
    } elseif (Auth::guard('representative')->check()) {
        $user = Auth::guard('representative')->user();
        $role = 'representative';
    }
@endphp

<div class="user-card-full row m-0">
    <div class="col-md-4 user-profile">
   @php
    $firstInitial = mb_substr($user->first_name, 0, 1);
    $lastInitial = mb_substr($user->last_name, -1, 1);
@endphp

<div class="initials-circle">
    {{ $firstInitial }}{{ $lastInitial }}
</div> 
<h4 class="f-w-600">{{ $user->first_name }} {{ $user->last_name }}</h4>
        @if($role === 'student')
            <p>طالب</p>
            <i class="mdi mdi-school f-16"></i>
        @elseif($role === 'representative')
            <p>ممثل جامعة</p>
            <i class="mdi mdi-domain f-16"></i>
        @endif
    </div>

    <div class="col-md-8 info-section">
        <div class="d-flex justify-content-between align-items-start mb-4 pb-2 b-b-default">
            <h6 class="f-w-600 mb-0">المعلومات الشخصية</h6>
            <form action="{{ route('logout') }}" method="POST" class="text-center d-flex flex-column align-items-center">
                @csrf
                <button type="submit" class="btn btn-link p-0 m-0 logout-icon" style="text-decoration: none;">
                    <i class="mdi mdi-logout" style="font-size: 24px; color: #143d6d;"></i>
                    <small style="font-size: 11px; color: #143d6d;">تسجيل الخروج</small>
                </button>
            </form>
        </div>

        <div class="row">
            <div class="col-sm-12 mb-4">
                <p class="f-w-600">البريد الإلكتروني</p>
                <h6 class="text-muted f-w-400">{{ $user->email }}</h6>
            </div>
        </div>

        <div class="buttons-row">
            <a href="{{ route('index') }}" class="btn btn-custom">العودة إلى الصفحة الرئيسية</a>
        </div>
    </div>
</div>

</body>
</html>
