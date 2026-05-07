@extends('layouts.app')
@section('title','Home page')
@section('content')       
<!-- القسم الرئيسي -->
<section class="hero-section d-flex justify-content-center align-items-center" id="section_1">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-4">
                <h1 class="text-white">الدليل الإلكتروني للجامعات</h1>
                <h6 class="text-white">منصة للبحث عن جامعات حضرموت</h6>
            </div>

            <div class="col-lg-8 col-12 mx-auto">
                <form method="get" class="custom-form mt-4 pt-2 mb-3 position-relative" role="search">
                    <div class="input-group input-group-lg align-items-center">
                        <span class="input-group-text bi-search" id="basic-addon1"></span>
                        <input name="keyword" type="search" class="form-control" id="keyword" placeholder="أبحث عن جامعة ..." aria-label="Search">

                        <!-- زر دائري مرتب -->
                        <button type="button" class="btn btn-light border rounded-circle me-2" 
                                data-bs-toggle="modal" data-bs-target="#advancedSearchModal"
                                style="width: 42px; height: 42px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-sliders"></i>
                        </button>
                    </div>

                    <!-- قائمة عرض نتائج البحث -->
                   <ul id="searchResults" class="list-group bg-white shadow p-0"
    style="display: none; width: 90%; max-height: 200px; overflow-y: auto; border-radius: 8px; 
    position: absolute; left: 50%; transform: translateX(-50%); top: 100%; z-index: 1000;"></ul>

                </form>
            </div>
        </div>
    </div>
</section>

<!-- نافذة البحث المتقدم -->
<div class="modal fade" id="advancedSearchModal" tabindex="-1" aria-labelledby="advancedSearchModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <!-- عنوان في اليسار، وزر الإغلاق في اليمين -->
            <div class="modal-header d-flex justify-content-between align-items-center">
                <!-- الزر على اليمين -->
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>

                <!-- النص على اليسار -->
                <h5 class="modal-title ms-auto" id="advancedSearchModalLabel">البحث المتقدم</h5>
            </div>

            <div class="modal-body">
                <form method="GET" action="{{ route('advanced.search') }}">
                    <div class="mb-3">
                        <label for="university" class="form-label">اسم الجامعة</label>
                        <input type="text" class="form-control" id="university" name="university" placeholder="أدخل اسم الجامعة">
                    </div>

                    <div class="mb-3">
                        <label for="specialty" class="form-label">التخصص</label>
                        <input type="text" class="form-control" id="specialty" name="specialty" placeholder="أدخل اسم التخصص">
                    </div>

                    <div class="mb-3">
                        <label for="location" class="form-label">الموقع الجغرافي</label>
                        <input type="text" class="form-control" id="location" name="location" placeholder="مثال:  المساكن ">
                    </div>

                    <div class="mb-3">
                        <label for="type" class="form-label">نوع الجامعة</label>
                        <select class="form-select" id="type" name="type">
                            <option value="">اختر النوع</option>
                            <option value="حكومية">حكومية</option>
                            <option value="خاصة">خاصة</option>
                        </select>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-sm btn-primary px-4 py-2">بحث</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>








<section class="featured-section">
    <div class="container">
        <div class="row justify-content-center">

            <div class="col-lg-4 col-12 mb-4 mb-lg-0">
                <div class="custom-block bg-white shadow-lg">
                    <!-- استخدم div بدلاً من a -->
                    <div class="d-flex">
                        <div>
                            <h5 class="mb-2">أستكشف الجامعات </h5>
                            <p class="mb-0">  
                                أستعد للإنطلاق في مسيرتك الجامعية بثقة ، منصة مسار توفر لك كل ماتحتاجه من معلومات عن جامعات حضرموت في مكان واحد</p>
                        </div>
                        <span class="badge bg-design rounded-pill ms-auto">14</span>
                    </div>
            
                    <!-- الصورة تبقى كما هي -->
                    <img src="images/topics/IMG_4522-scaled.jpg" class="img-fluid w-100" alt="">
                </div>
            </div>
            
            

            <div class="col-lg-6 col-12">
    <div class="custom-block custom-block-overlay">
        <div class="d-flex flex-column h-100">
            <!-- اجعل الصورة تملأ المربع بالكامل باستخدام w-100 و h-100 -->
            <img src="images\topics\Capture442.PNG" class="custom-block-image img-fluid w-100 h-100 " alt="">

            <!-- إزالة كافة العناصر غير الصورة مثل "Learn More" والأيقونات -->
            <div class="section-overlay" style="opacity: 0.3;"></div>
        </div>
    </div>
</div>

            

        </div>
    </div>
</section>



<section class="explore-section section-padding" id="section_2">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h3 class="mb-4">  من هنا تبدأ رحلتك الجامعية-استعرض الجامعات </h3>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row">
            <ul class="nav nav-tabs" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="universities-tab" data-bs-toggle="tab"
                            data-bs-target="#universities-tab-pane" type="button" role="tab"
                            aria-controls="universities-tab-pane" aria-selected="true">الجامعات
                    </button>
                </li>
            </ul>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade show active" id="universities-tab-pane" role="tabpanel"
                         aria-labelledby="universities-tab" tabindex="0">
                        <div class="position-relative">
                            <button class="scroll-btn scroll-left" aria-label="Scroll left">
                                <i class="bi bi-chevron-left"></i>
                            </button>

                            <div class="horizontal-scroll-wrapper d-flex flex-nowrap overflow-auto px-2"
                                 id="scrollContainer">
                                @foreach($universities as $university)
                                    <a href="{{ route('university.show', $university->id) }}"
                                       class="text-decoration-none text-dark" style="width: 33.33%;">
                                        <div class="university-card me-3 flex-shrink-0 h-100">
                                            <div class="custom-block bg-white h-100 p-3">
                                                <div class="d-flex flex-column justify-content-between h-100">
                                                    <div class="d-flex align-items-center justify-content-start logo-text-wrapper mb-0">
                                                        @if($university->logo)
                                                            <img src="{{ asset('storage/' . $university->logo) }}"class="custom-block-image logo"
                                                                 class="custom-block-image me-3"
                                                        
                                                                 alt="Logo of {{ $university->name }}"
                                                                 loading="lazy">
                                                        @endif
                                                        <div class="university-info">
                                                            <h5 class="mb-0">{{ $university->name }}</h5>
                                                        </div>
                                                    </div>
                                                    <div class="university-description">
                                                        <p class="description mb-0 text-dark">
                                                            {{ Str::limit(strip_tags($university->description), 100) }}
                                                            <span class="read-more text-primary"
                                                                  onclick="toggleDescription('{{ $university->id }}')">
                                                                المزيد...
                                                            </span>
                                                            <span class="full-description"
                                                                  id="full-description-{{ $university->id }}"
                                                                  style="display:none;">
                                                                {{ strip_tags($university->description) }}
                                                            </span>
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                @endforeach
                            </div>

                            <button class="scroll-btn scroll-right" aria-label="Scroll right">
                                <i class="bi bi-chevron-right"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


            
            
            
<!-- سكشن الخريطة -->
<section class="map-section section-padding" id="section_3">
    <div class="container">
        <h3 class="mb-4"> تجوّل بين الجامعات مباشرة على الخريطة </h3>
        <div id="map"></div>
    </div>
</section>

<!-- Leaflet CSS -->
<link rel="stylesheet" href="{{ asset('leaflet/leaflet.css') }}">

<!-- تنسيق الخريطة -->
<style>
    #map {
        height: 500px;
        width: 100%;
        border-radius: 15px;
        margin-top: 20px;
    }
</style>

<!-- سكريبتات -->
<script src="{{ asset('leaflet/leaflet.js') }}"></script>
<script src="{{ asset('js/jquery.min.js') }}"></script>
<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('js/jquery.sticky.js') }}"></script>
<script src="{{ asset('js/click-scroll.js') }}"></script>
<script src="{{ asset('js/custom.js') }}"></script>

<!-- جلب بيانات الجامعات من PHP -->
<script>
    const universities = @json($universities);
</script>

<!-- كود Leaflet مع التمرير التلقائي والضغط المزدوج -->
<script>
    // إنشاء الخريطة
    var map = L.map('map').setView([15.0, 48.0], 6); // وسط اليمن تقريباً

    // بلاطة الخريطة
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '© OpenStreetMap'
    }).addTo(map);

    // استخراج قيمة من الرابط
    function getQueryParam(param) {
        const url = window.location.href;
        const queryIndex = url.indexOf('?');
        if (queryIndex === -1) return null;

        const queryString = url.slice(queryIndex + 1);
        const params = new URLSearchParams(queryString);
        return params.get(param);
    }

    // تخزين الماركرات حسب ID الجامعة
    const markers = {};
    universities.forEach(function (university) {
        if (university.latitude && university.longitude) {
            const marker = L.marker([university.latitude, university.longitude])
                .addTo(map)
                .bindPopup(university.name);

            // عند الضغط مرتين على الماركر، انتقل لصفحة تفاصيل الجامعة
            marker.on('dblclick', function () {
                window.location.href = `/universities/${university.id}`;
            });

            markers[university.id] = marker;
        }
    });

    // بعد تحميل الصفحة: تحقق من highlight ثم مرر وافتح الماركر
    window.addEventListener('load', function () {
        const highlightId = getQueryParam('highlight');

        if (highlightId && markers[highlightId]) {
            const marker = markers[highlightId];

            // تمرير تلقائي إلى الخريطة
            const mapSection = document.getElementById("section_3");
            mapSection.scrollIntoView({ behavior: "smooth", block: "start" });

            // فتح الـ popup وتقريب الخريطة
            marker.openPopup();
            map.setView(marker.getLatLng(), 12);
        }
    });
</script>


   

            <section class="faq-section section-padding" id="section_4">
                <div class="container">
                    <div class="row">

                        <div class="col-lg-6 col-12">
                            <h2 class="mb-4">الأسئلة الشائعة</h2>
                        </div>

                        <div class="clearfix"></div>

                        <div class="col-lg-5 col-12">
                            <img src="images\topics\Questions-amico.png" class="img-fluid" alt="FAQs">
                        </div>

                        <div class="col-lg-6 col-12 m-auto">
                            <div class="accordion" id="accordionExample">
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingOne">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                        ما الهدف من منصة مسار؟
                                        </button>
                                    </h2>

                                    <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                         تهدف المنصة إلى مساعدة الطلاب على اكتشاف التخصصات المتوفرة في الجامعات المعتمدة بمحافظة حضرموت، لتسهيل اتخاذ قرارات تعليمية مبنية على معلومات دقيقة ومحدّثة.<strong></strong>
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingTwo">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                        كيف  يمكنني البحث عن التخصصات بسهولة؟
                                    </button>
                                    </h2>

                                    <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            توفر المنصة أداة للبحث المتقدم تتيح تصفية التخصصات حسب اسم الجامعة، موقعها، نوع التخصص، وهل الجامعة حكومية أو خاصة، مما يسهل الوصول للمعلومات المطلوبة.
                                            <strong></strong> 
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingThree">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                        هل  يمكنني التواصل مع الجامعات من خلال المنصة؟
                                    </button>
                                    </h2>

                                    <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            لا تتيح المنصة تواصلاً مباشراً، لكنها تعرض معلومات الاتصال الرسمية لكل جامعة لتتمكن من التواصل معها بسهولة.
                                         <code>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </section>


<section class="contact-section section-bg" id="section_5" dir="rtl" style="padding-top: 20px; padding-bottom: 20px;">
    <div class="container">
        <div class="row align-items-center">
            <!-- الصورة في الجهة اليسرى -->
            <div class="col-lg-6 col-12 text-end" style="display: flex; justify-content: flex-start; align-items: center; padding-top: 10px;">
                <img src="images/topics/flat-design-illustration-customer-support.png" alt="" style="max-width: 100%; height: auto;">
            </div>

            <!-- محتوى التواصل (نص) -->
            <div class="col-lg-6 col-md-8 col-12 text-end" style="padding-bottom: 10px; text-align: right; direction: rtl;">
                <h2 class="mb-3" style="margin-bottom: 10px;">تواصل معنا</h2>
                <h4 class="mb-3" style="margin-bottom: 8px;">منصة دليل الجامعات – تواصل معنا</h4>
                <p class="mb-2" style="line-height: 1.4; margin-bottom: 6px;">
                    نحن هنا لمساعدتك في العثور على الجامعة المناسبة لك بسهولة. لا تتردد في التواصل معنا لأي استفسار أو دعم يتعلق بمنصتنا.
                </p>
                <hr style="margin: 8px 0;">

                <!-- الهاتف -->
                <p class="d-flex align-items-center mb-1" style="gap: 0.5rem; margin-bottom: 5px;">
                    <span>الهاتف:</span>
                    <a href="tel:967735022837" class="site-footer-link">
                        967735022837
                    </a>
                </p>

             <!-- الانستقرام -->
<p class="d-flex align-items-center mb-2" style="gap: 0.5rem; margin-bottom: 5px;">
    <span>انستقرام:</span>
    <a href="https://www.instagram.com/masar.eguide" target="_blank" class="site-footer-link" rel="noopener noreferrer">
        @masar.eguide
    </a>
</p>

            </div>
        </div>
    </div>
</section>









<script>
    const keywordInput = document.getElementById("keyword");
    const searchResults = document.getElementById("searchResults");

    keywordInput.addEventListener("input", function () {
        const keyword = this.value.trim();

        if (keyword.length >= 2) {
            fetch(`/search-universities?keyword=${encodeURIComponent(keyword)}`)
                .then(response => response.json())
                .then(data => {
                    searchResults.innerHTML = '';
                    searchResults.style.display = 'block';

                    if (data.length === 0) {
                        searchResults.innerHTML = '<li class="list-group-item">لا توجد نتائج</li>';
                        return;
                    }

                    data.forEach(item => {
                        const li = document.createElement('li');
                        li.classList.add('list-group-item');
                        li.style.cursor = 'pointer';
                        li.textContent = item.name;

                        li.addEventListener('click', () => {
                            window.location.href = `/university/${item.id}`;
                        });

                        searchResults.appendChild(li);
                    });
                });
        } else {
            searchResults.innerHTML = '';
            searchResults.style.display = 'none';
        }
    });

    // إخفاء القائمة عند الضغط خارج مربع البحث
    document.addEventListener('click', function (event) {
        if (!keywordInput.contains(event.target) && !searchResults.contains(event.target)) {
            searchResults.style.display = 'none';
        }
    });
</script>


            