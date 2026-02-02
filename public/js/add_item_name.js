$(document).ready(function () {


    $('#barcode').click((e) => {
        e.preventDefault();
    });

    $('#add_item_name_btn').click((e) => {
        e.preventDefault();
        $(this).on('keypress', function (e) {
            $('#name_item_name').trigger('focus');
            if (e.which === 13) {
                $('.close_item_name').click();

            }
        });
    });

    $('#add_new_customer_btn').click((e) => {
        e.preventDefault();
        $(this).on('keypress', function (e) {
            $('#customer_name').trigger('focus');
            if (e.which === 13) {
                $('.close_new_customer').click();

            }
        });
    });

    $('#add_item_type_btn').click((e) => {
        e.preventDefault();
        $(this).on('keypress', function (e) {
            $('#name_item_type').trigger('focus');
            if (e.which === 13) {
                $('.close_item_type').click();
            }
        });
    });

    $('.close_item_name').click((e) => {
        e.preventDefault();
        const name_item_name = $('#name_item_name').val();
        if (name_item_name !== '') {
            const item = $(`<option></option>`).prop('selected', true).text(name_item_name).val(name_item_name);
            item.appendTo($("#item_name_id"));
        }


    });

    $('.close_item_type').click((e) => {
        e.preventDefault();
        const name_item_type = $('#name_item_type').val();
        if (name_item_type !== '') {
            const item = $(`<option></option>`).prop('selected', true).text(name_item_type).val(name_item_type);
            item.appendTo($("#item_type_id"));
        }

    });

    $('.close_new_customer').click((e) => {
        e.preventDefault();
        const customer_name = $('#customer_name').val();
        if (customer_name !== '') {
            const item = $(`<option></option>`).prop('selected', true).text(customer_name).val(customer_name);
            item.appendTo($("#customer_id"));
        }

    });


});
