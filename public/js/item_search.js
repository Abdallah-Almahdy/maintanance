$(document).ready(function () {
    // hide and show div
    const item_search = $('#item_search');
    const item_name = $('#item_name');
    const customer_id = $('#customer_id');

    // بحث بالسيريال
    item_search.on('input', () => {
        make_search();
        if (item_search.val() === '') {
            reload_page();
        }
    });

    // بحث باسم الصنف
    item_name.change(() => {
        make_search();
        if (item_name.val() === '') {
            if (customer_id.val() === '') {
                reload_page();
            }
        }
    });

    // بحث بالعميل
    customer_id.change(() => {
        make_search();
        if (item_name.val() === '') {
            if (customer_id.val() === '') {
                reload_page();
            }
        }
    });

    //  ajax call
    function make_search() {
        const token_search = $("#token_search").val();
        const item_search_url = $('#item_search_url').val();
        jQuery.ajax({
            url: item_search_url,
            type: 'post',
            dataType: 'html',
            cache: false,
            data: {
                serial: item_search.val(),
                item_name: item_name.val(),
                customer_id: customer_id.val(),
                "_token": token_search,
            },
            success: function (data) {
                $('.item_search_div').html(data);
            },
            error: function () {
                console.log(item_name.val())
                alert(item_name.val())
                // alert('error')
            }
        });
    }

    function reload_page() {
        const token_search = $("#token_search").val();
        const index_reload_url = $('#index_reload_url').val();

        jQuery.ajax({
            url: index_reload_url,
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

