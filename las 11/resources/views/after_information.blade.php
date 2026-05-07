<!-- resources/views/success.blade.php -->

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تم حفظ معلومات الجامعة</title>
    <!-- يمكنك إضافة CSS مثل Bootstrap هنا لجعل الصفحة أكثر تنسيقًا -->
</head>
<body>
    <div class="container" style="text-align: center; margin-top: 50px;">
        <h1>تم حفظ معلومات الجامعة بنجاح!</h1>
        <p>تم حفظ البيانات المتعلقة بالجامعة بنجاح. يمكنك الآن المتابعة.</p>
        <a href="{{ route('index') }}" class="btn btn-primary">  الصفحة الرئيسية</a>
    </div>
</body>
</html>
