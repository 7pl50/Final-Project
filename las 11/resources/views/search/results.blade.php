<!DOCTYPE html>
<html lang="ar">

<head>
    <meta charset="UTF-8">
    <title>نتائج البحث المتقدم</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #eeeff1;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        h2 {
            color: #343a40;
            font-weight: bold;
        }

        .university-card {
            background-color: #fff;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            margin-bottom: 20px;
            padding: 20px;
        }

        .university-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.15);
        }

        .university-logo {
            width: 60px;
            height: 60px;
            object-fit: contain;
            margin-left: 15px;
            border-radius: 8px;
            background-color: #f1f1f1;
            padding: 5px;
        }

        .university-name {
            font-size: 1.3rem;
            font-weight: bold;
            color: #212529;
        }

        .university-link {
            display: flex;
            align-items: center;
            text-decoration: none;
            color: inherit;
        }

        .text-center {
            color: #6c757d;
        }
    </style>
</head>

<body dir="rtl">

    <div class="container mt-5">
        <h2 class="mb-4 text-center">نتائج البحث المتقدم</h2>
    
        @if($universities->count() > 0)
            <div class="row">
                @foreach($universities as $university)
                    <div class="col-md-6 col-lg-4">
                        <div class="university-card">
                            <a href="{{ route('university.show', $university->id) }}" class="university-link">
                                @if($university->logo)
                                <img src="{{ asset('storage/' . $university->logo) }}" alt="شعار الجامعة" class="university-logo">

                                @endif
                                <div>
                                    <h5 class="university-name">{{ $university->name }}</h5>
                                    <small class="text-muted">{{ $university->location }}</small>
                                </div>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-center">لا توجد نتائج لبحثك.</p>
        @endif
    
        
    </div>
    

</body>

</html>
