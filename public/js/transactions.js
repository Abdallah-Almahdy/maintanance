$(document).ready(function () {
    //  auto open select2
    setTimeout(function () {
        $('#item_name_id').select2('open');

    }, 200);


    const transaction_type = $('#transaction_type');
    const transaction_name = $('#transaction_name');
    const my_item_name = $('.my_item_name');


    const my_transaction_name = $('.my_transaction_name');
    // my_transaction_name.hide();
    // my_item_name.hide();

    // transaction_name.attr('class', 'd-none');

    const transaction_in = $('<option value="" selected>اختر</option>  ' +
        ' <option\n' +
        '            value="1">من عميل اللي المكتب</option>\n' +
        '        <option\n' +
        '            value="2">من مركز صيانة اللي المكتب</option>');

    const transaction_out = $('<option value="" selected>اختر</option>  ' +
        ' <option\n' +
        '            value="6">من المكتب الي عميل</option>\n' +
        '        <option\n' +
        '            value="7">من المكتب اللي مركز صيانة</option>');

    transaction_type.on('change', () => {
        switch (transaction_type.val()) {
            case '1':
                my_transaction_name.show();
                my_item_name.show();
                $('#buy').hide();
                $('#maintaince').hide();
                price.hide();
                transaction_name.html(transaction_out);
                break;
            case '2':
                my_transaction_name.show();
                my_item_name.show();
                $('#buy').show();
                $('#maintaince').show();

                price.hide();

                transaction_name.html(transaction_in);
                break;
            case '3':
                alert('استبدال');

                break;

        }

    });


//     show and hide on select cause
    const cause_div = $('.cause');
    const cause = $('#cause');
    const cause_reason = $('.cause_reason');
    const price = $('.price');
    const fixed = $('.fixed');
    const fix_summry = $('.fix_summry');
    const maintenance_expensive = $('.maintenance_expensive');
    const shiping_in_expensive = $('.shiping_in_expensive');
    const shiping_out_expensive = $('.shiping_out_expensive');
    const expensive_totlal = $('.expensive_totlal');
    const fixed_value = $('#fixed');
    const maintenance_center = $('.maintenance_center');
    const salePrice = $('.salePrice');
    const customer_saled_to = $('.customer_saled_to');
    const customer_id = $('.customer_id');


    cause_div.hide();
    maintenance_center.hide();
    cause_reason.hide();
    price.hide();
    maintenance_expensive.hide();
    fixed.hide();
    fix_summry.hide();
    shiping_in_expensive.hide();
    shiping_out_expensive.hide();
    expensive_totlal.hide();
    salePrice.hide();
    customer_saled_to.hide();


    const maintaince = $('#maintaince');
    const fault = $('#fault');
    const buy = $('#buy');
    transaction_name.on('change', () => {
        switch (transaction_name.val()) {
            case '1':
                maintaince.show();
                buy.show();
                fault.show();
                cause_div.show();
                maintenance_center.hide();

                salePrice.hide();
                customer_saled_to.hide();

                break;
            case '2':
                maintaince.hide();
                fault.show();
                cause_div.show();
                maintenance_center.show();


                buy.show();
                break;
            case '6':

                fault.show()
                cause_div.show();
                maintaince.hide();
                buy.hide();
                maintenance_center.hide();

                break;
            case '7':
                cause_div.show();
                fault.show()
                maintaince.hide();
                shiping_out_expensive.show();
                buy.hide();
                fixed.hide();
                maintenance_center.show();

                break;

        }
    });
    //
    fixed_value.on('change', () => {

        if (fixed_value.is(':checked')) {
            fix_summry.show();
            shiping_in_expensive.show();
            shiping_out_expensive.show();
            expensive_totlal.show();
            maintenance_expensive.show();

        } else {
            fix_summry.hide();
            shiping_in_expensive.hide();
            shiping_out_expensive.hide();
            expensive_totlal.hide();
        }
    });


    cause.on('change', () => {
        switch (cause.val()) {
            case '1':
                price.hide();
                fixed.show();
                if (transaction_name.val() === '7') {
                    fixed.hide();
                }
                if (transaction_name.val() === '1') {
                    fixed.hide();
                }
                cause_reason.show();

                break;
            case '2':
                maintenance_expensive.hide();
                fix_summry.hide();
                shiping_in_expensive.hide();
                shiping_out_expensive.hide();
                expensive_totlal.hide();
                fixed.hide();
                cause_reason.hide();
                maintenance_expensive.hide();
                cause_reason.hide();
                price.show();
                break;
            case '3':
                price.hide();
                fix_summry.show();
                break;
            case '4':
                salePrice.show();
                customer_saled_to.show();
                break;

            default:
                break;
        }

    });


});
