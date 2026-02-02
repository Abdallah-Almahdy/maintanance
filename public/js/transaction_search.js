$(document).ready(function () {
    // hide and show div
    const transaction_search = $('#transaction_search');
    const customer_id = $('#customer_id');
    const maintenance_center = $('#maintenance_center');


    transaction_search.on('input', () => {
        make_search();
        if (transaction_search.val() === '') {
            transaction_reload();
        }
    });
    customer_id.change(() => {
        make_search();
        if (customer_id.val() === '') {
            transaction_reload();
        }
    });
    maintenance_center.change(() => {
        make_search();
        if (maintenance_center.val() === '') {
            transaction_reload();
        }
    });


    //  ajax call
    function make_search() {
        const token_search = $("#token_search").val();
        const transaction_search_url = $('#transaction_search_url').val();


        jQuery.ajax({
            url: transaction_search_url,
            type: 'post',
            dataType: 'html',
            cache: false,
            data: {
                value: transaction_search.val(),
                customer_id: customer_id.val(),
                maintenance_center: maintenance_center.val(),
                "_token": token_search,
            },
            success: function (data) {
                $('.transaction_search_div').html(data);
            },
            error: function () {
                alert('error')
            }
        });
    }

    function transaction_reload() {
        const token_search = $("#token_search").val();
        const transaction_reload_url = $('#transaction_reload_url').val();

        jQuery.ajax({
            url: transaction_reload_url,
            type: 'post',
            dataType: 'html',
            cache: false,
            data: {
                id: getTransactionInfo.val(),
                "_token": token_search,
            },
            success: function (data) {
                $('.transaction_search_div').html(data);
            },
            error: function () {
                alert('error')
            }
        });
    }


});

