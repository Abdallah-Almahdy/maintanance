$(document).ready(function () {
    // hide and show div
    const customer_id = $('#customer_id');


    customer_id.change(() => {
        make_search();
        if (customer_id.val() === '') {
            transaction_reload();
        }
    });


    //  ajax call
    function make_search() {
        const token_search = $("#token_search").val();
        const getItemsFromCustomerId_url = $('#getItemsFromCustomerId_url').val();

        jQuery.ajax({
            url: getItemsFromCustomerId_url,
            type: 'post',
            dataType: 'html',
            cache: false,
            data: {
                customer_id: customer_id.val(),
                "_token": token_search,
            },
            success: function (data) {
                $('.getItemsFromCustomerId_div').html(data);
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

