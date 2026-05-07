<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'نموذج الجامعة')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 RTL -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">

    <!-- تنسيقات مخصصة -->
    <style>
        body {
            background-color: #fdfdfd;
            font-family: 'Cairo', sans-serif;
            margin: 0;
            padding-top: 90px;
        }

        header {
            background-color: #ff6fa4;
            color: white;
            padding: 25px;
            text-align: center;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 999;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        .form-label {
            font-weight: bold;
            color: #444;
        }

        .form-control {
            border-radius: 6px;
        }

        .form-section {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.05);
        }

        .horizontal-form .form-group {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }

        .horizontal-form .form-group label {
            width: 180px;
            margin-left: 20px;
            margin-bottom: 0;
            text-align: right;
        }

        .horizontal-form .form-group .form-control {
            flex: 1;
        }

        #logo-preview {
            max-width: 150px;
            margin-top: 10px;
        }

        .submit-btn {
            background-color: #ff6fa4;
            color: white;
            border: none;
            padding: 10px 30px;
            font-weight: bold;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        .submit-btn:hover {
            background-color: #e85a90;
        }
    </style>
</head>
<body>

    <header>
        <h2>نموذج إضافة معلومات الجامعة</h2>
    </header>

    <main class="container">
        @yield('content')
    </main>

</body>
</html>
