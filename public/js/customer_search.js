$(document).ready(function () {
    // hide and show div
    const customer = $('#customer');

    customer.change(() => {
        make_search();
        if (customer.val() === '') {
            reload_page();
        }
    });

    //  ajax call
    function make_search() {
        const token_search = $("#token_search").val();
        const customer_search_url = $('#customer_search_url').val();

        jQuery.ajax({
            url: customer_search_url,
            type: 'post',
            dataType: 'html',
            cache: false,
            data: {
                customer: customer.val(),
                "_token": token_search,
            },
            success: function (data) {
                $('.item_search_div').html(data);
            },
            error: function () {
                alert('error')
            }
        });
    }

    function reload_page() {
        const token_search = $("#token_search").val();
        const customer_reload_url = $('#customer_reload_url').val();

        jQuery.ajax({
            url: customer_reload_url,
            type: 'post',
            dataType: 'html',
            cache: false,
            data: {
                "_token": token_search,
            },
            success: function (data) {
                $('.item_search_div').html(data);
            },
            error: function () {
                alert('error')
            }
        });
    }


});

