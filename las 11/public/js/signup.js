$(document).ready(function() {
    // حفظ التبويب النشط عند تغيير التبويبات
    $('a[data-toggle="tab"]').on('click', function() {
        localStorage.setItem('activeTab', $(this).attr('href'));
    });

    // استرجاع التبويب النشط عند تحميل الصفحة
    var activeTab = localStorage.getItem('activeTab') || $('#myTab').data('active-tab');

    if (activeTab) {
        $('#myTab a[href="' + activeTab + '"]').tab('show');
    }

    // عند التفاعل مع الحقول داخل كل نموذج، إزالة رسالة الخطأ
    $('.register-form input').on('focus', function() {
        $(this).removeClass('is-invalid');
        $(this).next('.invalid-feedback').fadeOut();
    });
    $(document).ready(function() {
    $(".toggle-password").click(function() {
        let input = $($(this).attr("toggle"));
        let icon = $(this).find("i");

        if (input.attr("type") === "password") {
            input.attr("type", "text");
            icon.removeClass("fa-eye").addClass("fa-eye-slash");
        } else {
            input.attr("type", "password");
            icon.removeClass("fa-eye-slash").addClass("fa-eye");
        }
    });
});

});