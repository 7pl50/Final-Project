
    // دالة لتحميل صورة الشعار ومعاينتها
    function previewLogo(event) {
        const logoPreview = document.getElementById('logo-preview'); // العنصر الذي يعرض الصورة
        const file = event.target.files[0]; // الملف الذي تم رفعه

        console.log(file); // إضافة هذا السطر للتأكد من وجود الملف

        if (file) {
            const reader = new FileReader(); // قراءة الملف
            reader.onload = function(e) {
                logoPreview.src = e.target.result; // تعيين الصورة في العنصر
                logoPreview.style.display = 'block'; // عرض الصورة بعد التحميل
            };
            reader.readAsDataURL(file); // قراءة الصورة كـ Data URL
        }
    }

    // دالة لتفعيل فتح نافذة اختيار الملف عند الضغط على الزر
    function triggerFileInput() {
        console.log('تم الضغط على الزر');
        document.getElementById('logo').click(); // محاكاة الضغط على input file

    }