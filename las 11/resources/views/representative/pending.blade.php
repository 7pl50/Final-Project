<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>بانتظار التفعيل</title>
    <style>
        body {
            background-color: #eeeff1;
            font-family: 'Tajawal', sans-serif;
            text-align: center;
            padding: 100px;
        }
        .box {
            background: white;
            padding: 30px;
            border-radius: 12px;
            display: inline-block;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .spinner {
            margin: 20px auto;
            border: 6px solid #ccc;
            border-top: 6px solid #1a237e;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            0% {transform: rotate(0deg);}
            100% {transform: rotate(360deg);}
        }
    </style>
</head>
<body>
    <div class="box">
        <h2>يتم مراجعة حسابك من قبل الإدارة</h2>
        <div class="spinner"></div>
        <p>يرجى الانتظار حتى يتم تفعيل الحساب.</p>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    setInterval(function () {
        $.ajax({
            url: "{{ route('representative.checkActivation') }}",
            method: "GET",
            success: function(response) {
                if (response.is_active) {
                    // إظهار رسالة نجاح
                    const message = document.createElement('div');
                    message.textContent = '✅ تم تفعيل حسابك بنجاح! سيتم نقلك الآن لإدخال معلومات الجامعة...';
                    message.style.position = 'fixed';
                    message.style.top = '20px';
                    message.style.left = '50%';
                    message.style.transform = 'translateX(-50%)';
                    message.style.backgroundColor = '#4CAF50';
                    message.style.color = '#fff';
                    message.style.padding = '15px';
                    message.style.borderRadius = '8px';
                    message.style.zIndex = 9999;
                    document.body.appendChild(message);

                    // الانتظار ثانيتين قبل التوجيه
                    setTimeout(function () {
                        window.location.href = "{{ route('university_form') }}";
                    }, 2000);
                } else if (response.is_rejected) {
                    window.location.href = "{{ route('representative.rejected') }}";
                }
            },
            error: function(xhr) {
                console.error("فشل في الاتصال بالخادم:", xhr);
            }
        });
    }, 5000); // يتم التحقق كل 5 ثواني
</script>



</body>
</html>
