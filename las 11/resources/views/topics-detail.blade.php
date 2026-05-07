@extends('layouts.app')

@section('title', $university->name)

@section('content') 
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" integrity="sha512-xXxXxXxXx" crossorigin="anonymous" referrerpolicy="no-referrer" />

@php
    $representative = auth('representative')->user();
@endphp

<body id="top">
<main>
    <!-- Header -->
    <header class="site-header d-flex flex-column justify-content-center align-items-center" style="padding: 79px 0 20px 0;">
        <div class="container">
            <div class="row justify-content-center align-items-center">
                <div class="col-lg-5 col-12 mb-5">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="{{ route('index') }}" style="color: #ADD8E6;">الرئيسية</a>
                            </li>
                        </ol>
                    </nav>
                    <h2 class="text-white">{{ $university->name }}</h2>

                    <div class="d-flex align-items-center flex-wrap mt-2 gap-3">
                        <h4 class="text-white" style="font-size: 18px;">
                            @if($university->type === 'حكومية')
                                <i class="fas fa-landmark" title="جامعة حكومية"></i>
                            @elseif($university->type === 'خاصة')
                                <i class="fas fa-university" title="جامعة خاصة"></i>
                            @else
                                <i class="fas fa-school" title="جامعة"></i>
                            @endif
                            {{ $university->type }}
                        </h4>

                        @if($university->location)
                            <h4 class="text-white" style="font-size: 18px;">
                                <i class="fas fa-map-marker-alt" style="margin-right: 8px;"></i>
                                {{ $university->location }}
                            </h4>
                        @endif
                    </div>

                    <div class="d-flex align-items-center mt-5">
                        <a href="#topics-detail" class="btn custom-btn custom-border-btn smoothscroll me-2">أقرا أكثر</a>



                        {{-- تحقق من أن الممثل هو صاحب هذه الجامعة --}}
@if(auth('representative')->check() && auth('representative')->user()->university_id === $university->id)
    <a href="{{ route('university.edit', $university->id) }}"
       class="btn custom-btn custom-border-btn smoothscroll"
       style="margin-right: 10px;"
       title="تعديل بيانات الجامعة">
        <i class="fas fa-pen"></i>
    </a>
@endif





                    </div>
                </div>

                <div class="col-lg-5 col-12 d-flex justify-content-center align-items-center">
                    <div class="topics-detail-block bg-white shadow-lg text-center">
                        @if($university->logo)
                            <img src="{{ asset('storage/'.$university->logo) }}" class="topics-detail-block-image img-fluid mx-auto d-block" alt="Logo" style="max-width: 150px;">
                        @else
                            <img src="{{ asset('images/topics/undraw_Remote_design_team_re_urdx.png') }}" class="topics-detail-block-image img-fluid mx-auto d-block" style="max-width: 120px;">
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Description -->
    <section class="topics-detail-section" id="topics-detail" style="padding: 30px 0;">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-12 m-auto">
                    <h3 class="mb-4">وصف عن الجامعة</h3>
                    <p>{{ $university->description ?? 'لا يوجد وصف لهذه الجامعة' }}</p>

                    @if($university->location)
                        <div class="mt-5 text-center">
                            <h5 class="mb-3">
                                <i class="fas fa-map-marker-alt" style="color: black; margin-right: 8px;"></i>
                                الموقع الجغرافي
                            </h5>
                            <a href="{{ url('/') }}#section_3?highlight={{ $university->id }}" 
                               class="btn custom-btn custom-border-btn"
                               style="background-color: #003366; color: white; border-radius: 30px;">
                               عرض الموقع على الخريطة
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

  <!-- Faculties -->
<section class="pt-2 pb-1">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 col-12 m-auto custom-block bg-white shadow-lg p-4">
                <h3 class="mb-4 text-center">اختر الكلية</h3>
                <select id="collegeFilter" class="form-select custom-select" style="padding-right: 30px;">
                    <option value="none">اختر كلية</option>
                    <option value="all">الكل</option>
                    @foreach($university->faculties as $faculty)
                        <option value="faculty-{{ $faculty->id }}">{{ $faculty->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
</section>

<!-- Departments -->
<section style="padding: 30px 0;">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-12 text-center" id="topicsHeader" style="display: none;">
                <h3 class="mb-4">التخصصات</h3>
            </div>

            <div class="col-lg-8 col-12 mt-3 mx-auto" id="topicsSection" style="display: none;">
                @foreach($university->faculties as $faculty)
                    <div id="faculty-{{ $faculty->id }}" class="specialties-group" style="display: none;">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-3 text-center">{{ $faculty->name }}</h5>
                            @if(auth('representative')->check() && auth('representative')->user()->university_id === $university->id)
                                <form action="{{ route('faculty.delete', $faculty->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm" title="حذف الكلية" style="border: none; background-color: transparent; color: #555; font-size: 12px; font-weight: bold; padding: 0; cursor: pointer;">
                                        X
                                    </button>
                                </form>
                            @endif
                        </div>
                        @foreach($faculty->departments as $department)
                            <div class="custom-block custom-block-topics-listing bg-white shadow-lg mb-4">
                                <div class="d-flex justify-content-between">
                                    <div class="d-flex">
                                        <img src="{{ $department->logo ? asset('storage/' . $department->logo) : asset('images/topics/undraw_Remote_design_team_re_urdx.png') }}" class="custom-block-image img-fluid" alt="Department Logo">
                                        <div class="custom-block-topics-listing-info d-flex flex-column ms-3">
                                            <div>
                                                <h5 class="mb-2">{{ $department->name }}</h5>
                                                @if($department->description)
                                                    <p style="margin-bottom: 0;">{{ $department->description }}</p>
                                                @else
                                                    <p style="margin-bottom: 0; color: #999;">لا يوجد وصف لهذا التخصص</p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    @if(auth('representative')->check() && auth('representative')->user()->university_id === $university->id)
                                        <form action="{{ route('department.delete', $department->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm d-flex align-items-center" title="حذف التخصص" style="border: none; background-color: transparent; color: #555; font-size: 12px; font-weight: bold; padding: 0; cursor: pointer;">
                                                X
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>









    <!-- Social Links -->
    <div class="col-lg-8 col-12 m-auto text-center mt-2">
        <h5 class="mb-4" style="font-size: 30px; color: #003366;">
            <i class="fas fa-address-book" style="margin-left: 4px; color: #003366;"></i>
            معلومات التواصل
        </h5>

        <div class="social-links">
            @if($university->website)
                <a href="{{ $university->website }}" target="_blank" class="social-icon">
                    <i class="fas fa-globe website-icon"></i>
                    <span>الموقع الإلكتروني</span>
                </a>
            @endif
            @if($university->whatsapp)
                <a href="https://wa.me/{{ $university->whatsapp }}" target="_blank" class="social-icon">
                    <i class="fab fa-whatsapp whatsapp-icon"></i>
                    <span>واتساب</span>
                </a>
            @endif
            @if($university->facebook)
                <a href="{{ $university->facebook }}" target="_blank" class="social-icon">
                    <i class="fab fa-facebook facebook-icon"></i>
                    <span>فيسبوك</span>
                </a>
            @endif
            @if($university->instagram)
                <a href="{{ $university->instagram }}" target="_blank" class="social-icon">
                    <i class="fab fa-instagram instagram-icon"></i>
                    <span>إنستاجرام</span>
                </a>
            @endif
        </div>
    </div>

    <!-- Script to handle the filter logic -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const collegeFilter = document.getElementById('collegeFilter');
        const topicsSection = document.getElementById('topicsSection');
        const topicsHeader = document.getElementById('topicsHeader');

        collegeFilter.addEventListener('change', function() {
            const selectedValue = collegeFilter.value;
            let facultiesVisible = false;

            // Hide all faculty sections
            document.querySelectorAll('.specialties-group').forEach(function(faculty) {
                faculty.style.display = 'none';
            });

            // Show topics header if there are topics
            if (selectedValue !== 'none') {
                topicsSection.style.display = 'block';
                topicsHeader.style.display = 'block';
            } else {
                topicsSection.style.display = 'none';
                topicsHeader.style.display = 'none';
            }

            // Show selected faculty's departments
            if (selectedValue === 'all') {
                document.querySelectorAll('.specialties-group').forEach(function(faculty) {
                    faculty.style.display = 'block';
                });
            } else if (selectedValue.startsWith('faculty-')) {
                const facultyId = selectedValue.split('-')[1];
                const facultyElement = document.getElementById(`faculty-${facultyId}`);
                if (facultyElement) {
                    facultyElement.style.display = 'block';
                }
            }
        });
    });
</script><br><br><br>
</main>
</body>
@endsection
