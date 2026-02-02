$(document).ready(function () {


    const transaction_name = $('#transaction_name');
    const buy = $('#buy');
    const fault = $('#fault');
    const maintaince = $('#maintaince');
    const causeDiv = $('.cause');
    const maintenance_center = $('.maintenance_center');

    // تعديل بناءاً  علي اسم الحركة
    transaction_name.on('change', () => {
        switch (transaction_name.val()) {
            case '1': // من عميل
                // اظهر السبب
                causeDiv.removeClass('d-none');
                $('.cause option:eq(0)').prop('selected', true).change();
                // اخفي مركز الصيانة
                maintenance_center.addClass('invisible');
                // اختيارات السبب
                fault.show();
                maintaince.show();
                buy.show();
                break;
            case '2': // من مركز صيانة
                // اظهر السبب
                causeDiv.removeClass('d-none');
                $('.cause option:eq(0)').prop('selected', true).change();
                // اظهر مركز الصيانة
                maintenance_center.removeClass('invisible');
                // اختيارات السبب
                fault.hide();
                maintaince.hide();
                break;
            default:
                price.addClass('d-none');
                cause_reason.addClass('d-none');
                fault.hide();
                maintaince.hide();
                causeDiv.addClass('d-none');
                maintenance_center.addClass('invisible');
        }
    });


    const cause = $('#cause');
    const price = $('.price');
    const cause_reason = $('.cause_reason');

    // تعديل بناءاً  علي نوع السبب
    cause.on('change', () => {
        switch (cause.val()) {
            case '1': // عطل
                price.addClass('d-none');
                cause_reason.removeClass('d-none');
                break;
            case '2': // شراء
                price.removeClass('d-none');
                cause_reason.addClass('d-none');
                break;
            case '3': // صيانة
                price.addClass('d-none');
                cause_reason.removeClass('d-none');
                break;
            default:
                price.addClass('d-none');
                cause_reason.addClass('d-none');
        }
    });


});
