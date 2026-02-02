$(document).ready(function () {
    // hide and show div
    $('.getTransactionInfo').each(() => {

            console.log($(this).val())

        }
    );
    console.log(getTransactionInfo)


    getTransactionInfo.on('click', () => {
        make_search();
        // if (transaction_search.val() === '') {
        //     transaction_reload();
        // }
    });


    //  ajax call
    function make_search() {
        const token_search = $("#token_search").val();
        const get_transaction_info_url = $('#get_transaction_info_url').val();


        jQuery.ajax({
            url: get_transaction_info_url,
            type: 'post',
            dataType: 'html',
            cache: false,
            data: {
                id: getTransactionInfo.val(),
                "_token": token_search,
            },
            success: function (data) {
                $('.get_transaction_Info_body').html(data);
            },
            error: function () {
                alert('error')
            }
        });
    }


});

