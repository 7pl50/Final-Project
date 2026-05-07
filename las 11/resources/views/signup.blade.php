<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="{{ asset('css/signup.css') }}" />
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <title>تسجيل</title>


</head>
<body>

<!-- زر الرجوع إلى الصفحة الرئيسية -->
<a href="{{ url('/') }}"
   title="رجوع إلى الصفحة الرئيسية"
   style="position: fixed; top: 20px; right: 20px; z-index: 9999; font-size: 24px; color: #2826a5;">
   <i class="fas fa-arrow-right"></i>
</a>

<div class="container register">
    <div class="row">
        <div class="col-md-3 register-left">
            <h3>مرحبًا بك</h3>
            <p>ابدأ رحلتك الجامعية بكل ثقة, فالمستقبل بين يديك, والطموح دليلك لتحقيق أحلامك, اكتشف إمكانياتك واصنع التميز</p>
            <input type="button" value="تسجيل الدخول" onclick="location.href='{{ route('login') }}'" />
        </div>

        <div class="col-md-9 register-right">
            <ul class="nav nav-tabs nav-justified" id="myTab" role="tablist" data-active-tab="{{ session('activeTab', '#home') }}">
                <li class="nav-item">
                    <a class="nav-link active" id="home-tab" data-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true">طالب</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="profile-tab" data-toggle="tab" href="#profile" role="tab" aria-controls="profile" aria-selected="false">ممثل الجامعة</a>
                </li>
            </ul>

            <div class="tab-content" id="myTabContent">
                <!-- Student Registration Tab -->
                <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                    <h3 class="register-heading">تسجيل كطالب جديد</h3>
                    <form action="{{ route('register.student') }}" method="POST">
                        @csrf
                        <div class="row register-form">
                            <div class="col-md-6">
                                <!-- Last Name Field -->
                                <div class="form-group">
                                    <input type="text" class="form-control @error('last_name') is-invalid @enderror" name="last_name" placeholder="الاسم الأخير" value="{{ old('last_name') }}" required autocomplete="off" />
                                    @error('last_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Password Field -->
                                <div class="form-group position-relative">
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" name="password" id="student_password" placeholder="كلمة المرور" required autocomplete="off" />
                                    <span class="toggle-password" toggle="#student_password"><i class="fa fa-eye"></i></span>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Password Confirmation Field -->
                                <div class="form-group position-relative">
                                    <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror" name="password_confirmation" id="student_password_confirmation" placeholder="تأكيد كلمة المرور" required autocomplete="off" />
                                    <span class="toggle-password" toggle="#student_password_confirmation"><i class="fa fa-eye"></i></span>
                                    @error('password_confirmation')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <!-- First Name Field -->
                                <div class="form-group">
                                    <input type="text" class="form-control @error('first_name') is-invalid @enderror" name="first_name" placeholder="الاسم الأول" value="{{ old('first_name') }}" required autocomplete="off" />
                                    @error('first_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Email Field -->
                                <div class="form-group">
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" placeholder="البريد الإلكتروني" value="{{ old('email') }}" required autocomplete="off" />
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <input type="submit" class="btnRegister" value="تسجيل" />
                            </div>
                        </div>
                    </form>
                </div>

                <!-- University Representative Registration Tab -->
                <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                    <h3 class="register-heading">تسجيل كممثل للجامعة</h3>
                    <form action="{{ route('register.representative') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row register-form">
                            <div class="col-md-6">
                                <!-- Last Name Field -->
                                <div class="form-group">
                                    <input type="text" class="form-control @error('last_name') is-invalid @enderror" name="last_name" placeholder="الاسم الأخير" value="{{ old('last_name') }}" required autocomplete="off" />
                                    @error('last_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Password Field -->
                                <div class="form-group position-relative">
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" name="password" id="rep_password" placeholder="كلمة المرور" required autocomplete="off" />
                                    <span class="toggle-password" toggle="#rep_password"><i class="fa fa-eye"></i></span>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Password Confirmation Field -->
                                <div class="form-group position-relative">
                                    <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror" name="password_confirmation" id="rep_password_confirmation" placeholder="تأكيد كلمة المرور" required autocomplete="off" />
                                    <span class="toggle-password" toggle="#rep_password_confirmation"><i class="fa fa-eye"></i></span>
                                    @error('password_confirmation')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <!-- First Name Field -->
                                <div class="form-group">
                                    <input type="text" class="form-control @error('first_name') is-invalid @enderror" name="first_name" placeholder="الاسم الأول" value="{{ old('first_name') }}" required autocomplete="off" />
                                    @error('first_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Email Field -->
                                <div class="form-group">
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" placeholder="البريد الإلكتروني" value="{{ old('email') }}" required autocomplete="off" />
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- University Document Upload Field -->
                                <div class="form-group">
                                    <label for="university_document">أدخل وثيقتك ليتم التحقق من قبل المسؤول</label>
                                    <input type="file" class="form-control @error('university_document') is-invalid @enderror" name="university_document" id="university_document" accept="application/pdf" required />
                                    @error('university_document')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <input type="submit" class="btnRegister" value="تسجيل" />
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('js/signup.js') }}"></script>
</body>
</html>
