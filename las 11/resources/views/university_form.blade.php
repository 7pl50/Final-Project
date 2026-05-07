<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/university_form.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <title>{{ isset($university) ? 'تعديل بيانات الجامعة' : 'إضافة معلومات الجامعة' }}</title>
    <style>
        .header-section {
            background-color: #1a237e;
            padding: 20px;
            border-radius: 8px;
            border: 1px solid #ddd;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            text-align: center;
            color: white;
            position: sticky;
            top: 0;
            z-index: 1000;
            margin-bottom: 30px;
        }

        body {
            background-color: #eef1f5;
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 85%;
            margin: 40px auto;
            padding: 30px;
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .title, h4 {
            color: white;
        }

        .input-icon {
            color: #1976d2 !important;
        }

        .form-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }

        .form-grid .input-group {
            flex: 1 1 calc(50% - 10px);
            min-width: 250px;
        }

        .input-group {
            margin-bottom: 15px;
        }

        .input-group label {
            font-size: 16px;
            color: #555;
            display: block;
        }

        .input-group input,
        .input-group select,
        .input-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        .submit-btn {
            background-color: #003366;
            color: white;
            padding: 15px 25px;
            border: none;
            border-radius: 5px;
            font-size: 18px;
            cursor: pointer;
        }

        .submit-btn:hover {
            background-color: #002244;
        }

        .big-button {
            background-color: #003366;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin-bottom: 10px;
        }

        .big-button:hover {
            background-color: #002244;
        }

        .cancel-button {
            background-color: #e26c6c;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 10px;
        }

        .cancel-button:hover {
            background-color: #e26c6c;
        }

        #logo-preview {
            display: none;
            width: 60px;
            height: 80px;
            border-radius: 8px;
            margin-top: 10px;
            object-fit: contain;
        }

        .input-wrapper {
            position: relative;
            width: 100%;
        }

        .input-group input {
            padding-left: 30px;
        }

        .social-inputs .input-group {
            margin-bottom: 20px;
        }

        .fa-whatsapp { color: #25d366; }
        .fa-facebook { color: #1877f2; }
        .fa-instagram { color: #e1306c; }
    </style>
</head>
<body>
<div class="container">
    <div class="header-section">
        <h2 class="title">{{ isset($university) ? 'تعديل بيانات الجامعة' : 'إضافة معلومات الجامعة' }}</h2>
        <h4>يرجى إدخال معلومات الجامعة</h4>
    </div>

    <form action="{{ isset($university) ? route('university.update', $university->id) : route('representative.saveUniversityInfo') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if(isset($university))
            @method('PUT')
        @endif

        <div class="form-grid">
            <div class="input-group">
                <label for="name">اسم الجامعة</label>
                <input type="text" id="name" name="name" value="{{ old('name', $university->name ?? '') }}" required>
            </div>

            <div class="input-group">
                <label for="type">نوع الجامعة</label>
                <select id="type" name="type" required>
                    <option value="" disabled selected>اختر نوع الجامعة</option>
                    <option value="حكومية" {{ old('type', $university->type ?? '') == 'حكومية' ? 'selected' : '' }}>حكومية</option>
                    <option value="خاصة" {{ old('type', $university->type ?? '') == 'خاصة' ? 'selected' : '' }}>خاصة</option>
                </select>
            </div>

            <div class="input-group">
                <label for="location">الموقع الجغرافي</label>
                <input type="text" id="location" name="location" value="{{ old('location', $university->location ?? '') }}" required>
            </div>
               <div class="input-group">
                <label for="website">الموقع الإلكتروني</label>
                <input type="url" id="website" name="website" value="{{ old('website', $university->website ?? '') }}" required>
            </div>

            <div class="input-group">
                <label for="latitude">دائرة العرض</label>
                <input type="text" id="latitude" name="latitude" value="{{ old('latitude', $university->latitude ?? '') }}" required>
            </div>

            <div class="input-group">
                <label for="longitude">خط الطول</label>
                <input type="text" id="longitude" name="longitude" value="{{ old('longitude', $university->longitude ?? '') }}" required>
            </div>

         
        </div>

        <div class="input-group">
            <label for="description">وصف الجامعة</label>
            <textarea id="description" name="description">{{ old('description', $university->description ?? '') }}</textarea>
        </div>

        <div class="input-group">
            <label for="logo">شعار الجامعة</label>
            <input type="file" id="logo" name="logo" accept="image/*" onchange="previewLogo(event)">
            <img id="logo-preview"
                 src="{{ isset($university) && $university->logo ? asset('storage/universities/' . $university->logo) : '' }}"
                 alt="Logo Preview"
                 style="{{ isset($university) && $university->logo ? 'display: block;' : 'display: none;' }}">
        </div>

        <h3>الكليات</h3>
        <div id="faculties-container"></div>
        <button type="button" class="big-button" onclick="addFaculty()">إضافة كلية</button>

        <h5>شبكات التواصل الاجتماعي</h5>
        <div class="social-inputs">
            <div class="input-group">
                <label for="whatsapp">واتساب</label>
                <div class="input-wrapper">
                    <i class="fab fa-whatsapp input-icon"></i>
                    <input type="text" id="whatsapp" name="whatsapp" placeholder="رقم الواتساب" value="{{ old('whatsapp', $university->whatsapp ?? '') }}">
                </div>
            </div>

            <div class="input-group">
                <label for="facebook">فيسبوك</label>
                <div class="input-wrapper">
                    <i class="fab fa-facebook input-icon"></i>
                    <input type="text" id="facebook" name="facebook" placeholder="رابط الفيسبوك" value="{{ old('facebook', $university->facebook ?? '') }}">
                </div>
            </div>

            <div class="input-group">
                <label for="instagram">إنستجرام</label>
                <div class="input-wrapper">
                    <i class="fab fa-instagram input-icon"></i>
                    <input type="text" id="instagram" name="instagram" placeholder="اسم المستخدم في إنستجرام" value="{{ old('instagram', $university->instagram ?? '') }}">
                </div>
            </div>
        </div>

        <button type="submit" class="submit-btn">{{ isset($university) ? 'تحديث المعلومات' : 'حفظ المعلومات' }}</button>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </form>
</div>

<script>
    let faculties = [];

    function addFaculty(faculty = { name: '', departments: [] }) {
        const index = faculties.length;
        faculties.push({ name: faculty.name, departments: [] });

        const container = document.getElementById('faculties-container');
        const div = document.createElement('div');
        div.className = 'faculty-container';
        div.id = `faculty-${index}`;

        div.innerHTML = `
            <div class="input-group">
                <label>اسم الكلية</label>
                <input type="text" name="faculties[${index}][name]" value="${faculty.name}" required>
            </div>
            <div class="input-group">
                <label>التخصصات</label>
                <div class="departments-container" id="departments-container-${index}"></div>
                <br>
                <button type="button" class="big-button" onclick="addDepartment(${index})">إضافة تخصص</button>
            </div>
          <button type="button" class="cancel-button" onclick="removeFaculty(${index})">إلغاء إضافة الكلية</button><br>

            <hr>
        `;
        container.appendChild(div);
        faculty.departments.forEach((department) => {
            addDepartment(index, department);
        });
    }

    function removeFaculty(index) {
        const element = document.getElementById(`faculty-${index}`);
        if (element) {
            element.remove();
            faculties[index] = null;
        }
    }

    function addDepartment(facultyIndex, department = { name: '', description: '' }) {
        const container = document.getElementById(`departments-container-${facultyIndex}`);
        const departmentIndex = faculties[facultyIndex].departments.length;

        const wrapper = document.createElement('div');
        wrapper.className = 'department-wrapper';
        wrapper.innerHTML = `
            <div class="input-group">
                <label>اسم التخصص</label>
                <input type="text" name="faculties[${facultyIndex}][departments][${departmentIndex}][name]" value="${department.name}" required>
            </div>
            <div class="input-group">
                <label>وصف التخصص</label>
                <textarea name="faculties[${facultyIndex}][departments][${departmentIndex}][description]">${department.description}</textarea>
            </div>
            <div class="input-group">
                <label>شعار التخصص</label>
                <input type="file" name="faculties[${facultyIndex}][departments][${departmentIndex}][logo]" accept="image/*">
            </div>
            <button type="button" class="cancel-button" onclick="this.parentElement.remove()">إلغاء إضافة التخصص</button><br>
        `;
        container.appendChild(wrapper);
        faculties[facultyIndex].departments.push({});
    }

    @if(isset($university) && $university->faculties)
        document.addEventListener('DOMContentLoaded', function () {
            let facultiesData = @json($university->faculties->map(function($faculty) {
                return [
                    'name' => $faculty->name,
                    'departments' => $faculty->departments->map(function($dept) {
                        return [
                            'name' => $dept->name,
                            'description' => $dept->description
                        ];
                    })
                ];
            }));
            facultiesData.forEach((faculty) => {
                addFaculty(faculty);
            });
        });
    @endif

    function previewLogo(event) {
        const reader = new FileReader();
        reader.onload = function () {
            const output = document.getElementById('logo-preview');
            output.src = reader.result;
            output.style.display = 'block';
        };
        reader.readAsDataURL(event.target.files[0]);
    }
</script>
</body>
</html>
