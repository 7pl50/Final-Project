
@php
    $student = Auth::guard('student')->user();
@endphp


<header>
    <nav class="navbar navbar-expand-lg">
        <div class="container">
             <img src="{{ asset('images\topics\لوقو_رمادي-removebg-preview (1).png') }}" alt=" " style="height: 60px; transform: scale(1.8); transform-origin: left center;">


            <div class="d-lg-none ms-auto me-4">
                <a href="#top" class="navbar-icon bi-person smoothscroll"></a>
            </div>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-lg-5 me-lg-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('index') }}">الرئيسية</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('index') }}#section_2">دليل الجامعات</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('index') }}#section_3">الخريطة</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('index') }}#section_4">الأسئلة الشائعة</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('index') }}#section_5">التواصل</a></li>
                </ul>

                <div class="d-flex align-items-center ms-auto gap-3">
                    <!-- أيقونة المستخدم -->
                    <div class="navbar-icon-container">
                        @if(auth()->guard('student')->check())
                            <a href="{{ route('profile') }}" class="d-flex justify-content-center align-items-center rounded-circle bg-light text-dark" style="width: 40px; height: 40px;" title="ملف الطالب">
                                <i class="bi bi-person-circle fs-5"></i>
                            </a>
                        @elseif(auth()->guard('representative')->check())
                            <a href="{{ route('profile') }}" class="d-flex justify-content-center align-items-center rounded-circle bg-light text-dark" style="width: 40px; height: 40px;" title="ملف الممثل">
                                <i class="bi bi-person-circle fs-5"></i>
                            </a>
                        @else
                            <a href="{{ route('signup') }}" class="d-flex justify-content-center align-items-center rounded-circle bg-light text-dark" style="width: 40px; height: 40px;" title="تسجيل / دخول">
                                <i class="bi bi-person fs-5"></i>
                            </a>
                        @endif
                    </div>

                    <!-- تسجيل دخول الأدمن -->
                    <div class="navbar-icon-container d-none d-lg-block">
                        <a href="{{ route('loginA') }}" class="d-flex justify-content-center align-items-center rounded-circle bg-light text-dark" style="width: 40px; height: 40px;" title="تسجيل دخول الأدمن">
                            <i class="bi bi-shield-lock fs-5"></i>
                        </a>
                    </div>

                    <!-- أيقونة الإشعارات -->
                    <div class="navbar-icon-container position-relative">
                        <a href="javascript:void(0);" class="d-flex justify-content-center align-items-center rounded-circle bg-light text-dark position-relative" style="width: 40px; height: 40px;" onclick="toggleSidebar()" title="الإشعارات">
                            <i class="bi bi-bell fs-5"></i>

                            @if(isset($unreadCount) && $unreadCount > 0)
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                    {{ $unreadCount }}
                                </span>
                            @endif
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </nav>
<!-- الشريط الجانبي للإشعارات -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-header d-flex justify-content-between align-items-center px-3 py-2 mb-0">
 
            <i class="bi-bell notification-icon"></i>
            <span class="header-title">الإشعارات</span>
       
        <button class="close-btn" onclick="toggleSidebar()">×</button>
    </div>

    <hr class="divider my-11">


    @if ($student)
<ul class="list-unstyled px-0 pt-5">

        @foreach ($notifications as $notification)
            @php
                $isRead = $notification->read_at ? 'read' : 'unread';
                $data = $notification->data;
                $redirectUrl = route('university.show', $data['university_id'] ?? '');
                $departments = $data['departments'] ?? [];
                $grouped = collect($departments)->groupBy('faculty');
            @endphp

            <li class="notification {{ $isRead }} mb-2"
                onclick="markAsReadAndRedirect('{{ $notification->id }}', '{{ $redirectUrl }}')"
                style="cursor: pointer;">
<div class="d-flex bg-white shadow-sm rounded-1 p-2 align-items-start" style="min-height: 0px; width: 400px;">


                    <div class="me-2 flex-shrink-0"  style="min-height: 0px; width: 50px;">
                        <img src="{{ asset('storage/' . ($data['university_logo'] ?? 'default-logo.png')) }}"
                             alt="شعار" class="rounded-circle"
                             style="width: 40px; height: 40px;">
                    </div>
                    <div class="flex-grow-1">
                        <!-- اسم الجامعة كعنوان -->
                        <div class="fw-bold small mb-1">{{ $data['university_name'] ?? 'جامعة غير معروفة' }}</div>

                        <!-- محتوى الإشعار -->
                     <div class="text-muted pe-0" style="font-size: 12px; line-height: 1;">

                            تمت إضافة كليات جديدة في
                            <span class="fw-bold">{{ $data['university_name'] ?? 'جامعة غير معروفة' }}</span>
                            وهي:
                            <br>
                            @foreach($grouped as $facultyName => $depts)
                                <div class="mt-1">
                                    • <span class="fw-bold">{{ $facultyName }}</span><br>
                                    @foreach($depts as $dept)
                                        <span style="margin-right: 15px;">- {{ $dept['department_name'] }}</span><br>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>

                        <!-- التاريخ -->
                        <div class="text-muted" style="font-size: 10px;">
                            {{ \Carbon\Carbon::parse($notification->created_at)->locale('ar')->diffForHumans() }}
                        </div>
                    </div>
                </div>
            </li>
        @endforeach
    </ul>
    @else
        <div class="p-3 text-center text-muted" style="font-size: 14px;">
            سجل كطالب لتصلك إشعارات الأقسام والكليات الجديدة.
            <a href="{{ route('representative.register') }}" class="btn btn-sm btn-primary mt-2">سجّل كطالب الآن</a>

        </div>
    @endif
</div>


<!-- سكربت تحديث الحالة كمقروء ثم التوجيه -->
<script>
    function markAsReadAndRedirect(notificationId, redirectUrl) {
        fetch(`/notifications/mark-as-read/${notificationId}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            }
        }).then(response => {
            if (response.ok) {
                window.location.href = redirectUrl;
            }
        });
    }
</script>

</header>
