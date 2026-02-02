$(document).ready(function () {
    // hide and show div
    const transaction_type = $('#transaction_type');
    const transaction_name = $('#transaction_name');
    const item_type = $('#item_type');
    const item_name = $('#item_name');
    const transaction_date = $('#transaction_date');

    const delete_btn = $('#delete_btn');
    delete_btn.click(() => {
        $(".unselect").each((i, e) => {

            console.log(e);
        })

    })

    const print_btn = $('#printBtn');
    print_btn.click(() => {
        $(".warehouse_filter_div").print({
            noPrintSelector: ".no-print",
            title: 'جرد المخزن',
        });
    })


    transaction_type.change(() => {
        make_search();
        if (transaction_type.val() === '') {
            transaction_reload();
        }
    });
    transaction_name.change(() => {
        make_search()
        if (transaction_name.val() === '') {
            transaction_reload();
        }
    });
    item_type.change(() => {
        make_search();
        if (item_type.val() === '') {
            transaction_reload();
        }
    });
    item_name.change(() => {
        make_search();
        if (item_name.val() === '') {
            transaction_reload();
        }
    });

    if (transaction_date.val() == "") {
        transaction_date.width(29)
    }
    transaction_date.change(() => {
        $('#demo').width(150)
        $('#demo').html(transaction_date.val())

        make_search();
        if (transaction_date.val() === '') {
            transaction_reload();
        }
    });


    //  ajax call
    function make_search() {
        const token_search = $("#token_search").val();
        const warehouse_filter_url = $('#warehouse_filter_url').val();


        jQuery.ajax({
            url: warehouse_filter_url,
            type: 'post',
            dataType: 'html',
            cache: false,
            data: {
                transaction_type: transaction_type.val(),
                transaction_name: transaction_name.val(),
                item_type: item_type.val(),
                item_name: item_name.val(),
                transaction_date: transaction_date.val(),
                "_token": token_search,
            },
            success: function (data) {
                $('.warehouse_filter_div').html(data);
            },
            error: function () {
                alert('error')
            }
        });
    }

    function warehouse_reload() {
        const token_search = $("#token_search").val();
        const warehouse_reload_url = $('#warehouse_filter_url').val();

        jQuery.ajax({
            url: warehouse_reload_url,
            type: 'post',
            dataType: 'html',
            cache: false,
            data: {
                id: getTransactionInfo.val(),
                "_token": token_search,
            },
            success: function (data) {
                $('.warehouse_filter_div').html(data);
            },
            error: function () {
                alert('error')
            }
        });
    }


});

