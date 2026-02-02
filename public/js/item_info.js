$(document).ready(function () {
    // hide and show div
    const item_info = $('#item_info');
    const transaction_type = $('.transaction_type');
    const mandob = $('.mandob');
    const state = $('#state').val();

    // total
    const maintenance_expensiveVal = $('#maintenance_expensive');
    const shiping_in_expensiveVal = $('#shiping_in_expensive');
    const shiping_out_expensiveVal = $('#shiping_out_expensive');
    const expensive_totlalVal = $('#expensive_totlal');

    expensive_totlalVal.val(Number(shiping_in_expensiveVal.val() + shiping_out_expensiveVal.val() + maintenance_expensiveVal.val()));

    $('.expensive_totlalVal').on('input', function () {
            expensive_totlalVal.val(new Intl.NumberFormat().format(Number(Number(shiping_in_expensiveVal.val()) + Number(shiping_out_expensiveVal.val()) + Number(maintenance_expensiveVal.val()))));
        }
    );

    const item_name_id = $('#item_name_id');
    item_info.hide();
    mandob.hide();
    transaction_type.hide();

    item_name_id.on('change', () => {
        if (item_name_id.val() !== '') {
            item_info.show()
            make_search()
        } else if (item_name_id.val() === '') {
            item_info.hide();

        } else {
            alert('error')
        }

    });

    //  ajax call
    function make_search() {
        const token_search = $("#token_search").val();
        const item_name_id_value = $("#item_name_id").val();
        const item_info_url = $('#item_info_url').val();

        jQuery.ajax({
            url: item_info_url,
            type: 'post',
            dataType: 'html',
            cache: false,
            data: {
                id: item_name_id_value,
                "_token": token_search,
            },
            success: function (data) {
                $("#item_info").html(data);
                mandob.show();
                transaction_type.show();
                last_transaction()
                // $("#ajax_responce_search_div").html(data);
            },
            error: function () {
                alert('error')
            }
        });
    }

    function last_transaction() {
        const token_search = $("#token_search").val();
        const item_name_id_value = $("#item_name_id").val();
        const my_transaction_name = $(".my_transaction_name");
        const last_transaction_url = $('#last_transaction_url').val();
        const out_el = $('#out');
        const in_el = $('#in');
        const fault = $('#fault');
        const maintaince = $('#maintaince');
        const buy = $('#buy');
        const cause = $('.cause');
        // تظبيط مركز الصيانه
        const maintenance_center = $('.maintenance_center');

        jQuery.ajax({
            url: last_transaction_url,
            type: 'post',
            dataType: 'html',
            cache: false,
            data: {
                id: item_name_id_value,
                "_token": token_search,
            },
            success: function (data) {
                // old item
                if (data) {
                    // vars
                    in_el.hide();
                    out_el.show();
                    const parsedData = JSON.parse(data);
                    // لو اخر حركة صادر
                    if (parsedData.transaction_type === 1) {
                        // لو اخر حركه صادر لمركز صيانه هنحول الحركه لوارد مركز صيانه مع السبب = عطل
                        if (parsedData.transaction_name === 7) {
                            out_el.hide();
                            in_el.show();
                            fault.show();
                            cause.show();
                            my_transaction_name.show();
                            $('.shiping_out_expensive').show();


                            $('#transaction_type option[value=2]').attr('selected', 'selected').change();


                            $('#transaction_type option[value=3]').attr('disabled', 'disabled').attr('style', 'background-color:#e9ecef');
                            $('#transaction_name option[value=1]').attr('disabled', 'disabled').attr('style', 'background-color:#e9ecef');
                            $('#cause option[value=2]').attr('disabled', 'disabled').attr('style', 'background-color:#e9ecef');


                            $('#transaction_name option[value=2]').attr('selected', 'selected').change();
                            $('#cause option[value=1]').attr('selected', 'selected').change();


                            $('#cause_reason').attr('readonly', 'readonly').change();
                            $('#shiping_out_expensive').attr('readonly', 'readonly').change();


                            $("#maintenance_center > option").each(function () {
                                if ($(this).val() == parsedData.maintenance_center) {
                                    $(this).attr('selected', 'selected').change();

                                }
                            });
                        }
                        // لو اخر حركه صادر للعميل  هنحول الحركه لوارد مركز صيانه مع السبب = عطل
                        if (parsedData.transaction_name === 6) {
                            $('#transaction_type option[value=2]').attr('selected', 'selected').change();
                            $('#transaction_name option[value=1]').attr('selected', 'selected').change();
                        }
                        // لو اخر حركة وارد
                    } else if (parsedData.transaction_type === 2) {
                        //  لو اخر حركة وارد من كتب لعميل هنعمل ايه
                        if (parsedData.transaction_name === 1) {
                            in_el.hide();
                            fault.show();
                            cause.show();
                            out_el.show();
                            my_transaction_name.show();
                            $('#transaction_type option[value=1]').attr('selected', 'selected').change();


                        }
                        //  لو اخر حركة وارد من كتب لعميل هنعمل ايه
                        if (parsedData.transaction_name === 2) {
                            in_el.hide();
                            fault.show();
                            cause.show();
                            out_el.show();
                            my_transaction_name.show();
                            $('#transaction_type option[value=1]').attr('selected', 'selected').change();


                        }
                    }
                    if (parsedData.cause_reason) {
                        $('#cause_reason').val(parsedData.cause_reason);

                    }
                    if (parsedData.fix_summry) {
                        $('#fix_summry').val(parsedData.fix_summry);

                    }
                    if (parsedData.fixed) {
                        $('#fixed').attr('checked', 'checked').change();

                    }
                    if (parsedData.shiping_in_expensive) {
                        $('#shiping_in_expensive').val(parsedData.shiping_in_expensive);
                    }
                    if (parsedData.shiping_out_expensive) {
                        $('#shiping_out_expensive').val(parsedData.shiping_out_expensive);
                    }
                    if (parsedData.expensive_totlal) {
                        $('#expensive_totlal').val(parsedData.expensive_totlal);
                    }
                    if (parsedData.mandob) {
                        $('#expensive_totlal').val(parsedData.expensive_totlal);
                    }


                    // new item
                } else {
                    in_el.show();
                    out_el.hide();
                    fault.hide();

                    $('#transaction_type option[value=2]').attr('selected', 'selected').change();


                }


            },
            error: function () {
                alert('error')
            }
        });
    }


});

