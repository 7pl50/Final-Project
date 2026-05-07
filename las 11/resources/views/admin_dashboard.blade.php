<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة تحكم الأدمن</title>
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,800" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/admin-dashboard.css') }}">
    <style>
        .btn-doc {
            background-color: #4CAF50;
            color: white;
            padding: 6px 12px;
            text-decoration: none;
            border-radius: 5px;
            font-size: 14px;
        }
    </style>
    <a href="{{ route('index') }}" class="back-arrow"><i class="fas fa-arrow-right"></i> الرجوع للرئيسية</a>
</head>
<body>
    <div class="dashboard-container">
        <header>
            <h1>لوحة تحكم الأدمن</h1>
        </header>

        {{-- إشعار نجاح --}}
        @if(session('success'))
            <div class="alert success-alert">
                {{ session('success') }}
            </div>
        @endif

        {{-- إشعار خطأ --}}
        @if(session('error'))
            <div class="alert error-alert">
                {{ session('error') }}
            </div>
        @endif

        <section class="content">
            <h2>طلبات تفعيل ممثلي الجامعات</h2>

            @if($representatives->isEmpty())
                <p>لا توجد طلبات حالياً.</p>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>الاسم</th>
                            <th>البريد الإلكتروني</th>
                            <th>المستند</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($representatives as $rep)
                            @if(!$rep->is_active)
                                <tr>
                                    <td>{{ $rep->name }}</td>
                                    <td>{{ $rep->email }}</td>
                                    <td>
                                        @if($rep->document_path)
                                        <a href="{{ asset('storage/' . $rep->document_path) }}" target="_blank" class="btn-doc">عرض المستند</a>

@else
    <span>لا يوجد</span>
@endif


                                    </td>
                                    <td>
                                        {{-- زر التفعيل --}}
                                        <form method="POST" action="{{ route('admin.activate', $rep->id) }}" style="display:inline-block">
                                            @csrf
                                            <button type="submit" class="btn-activate">تفعيل</button>
                                        </form>

                                        {{-- زر الرفض (الحذف) --}}
                                        <form method="POST" action="{{ route('admin.reject', $rep->id) }}" style="display:inline-block" onsubmit="return confirm('هل أنت متأكد من رفض هذا الممثل؟');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-reject">رفض</button>
                                        </form>
                                    </td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            @endif
        </section>
    </div>
</body>
</html>
