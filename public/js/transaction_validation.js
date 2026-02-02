function myAlert(e, type, item, message) {
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-start',
        showConfirmButton: false,
        icon: 'info',
        padding: '25px',
        timer: 5000,
        color: '#fff',
    });
    Toast.fire({
        type: `${type}`,
        title: `ㅤ${message}`
    })
    e.preventDefault()
    return false;


}

$(document).ready(function () {

    // const transaction_name = $('#transaction_name').find(":selected").val();

    $('#submit').click((e) => {
        const transaction_type = $('#transaction_type').val();
        const transaction_name = $('#transaction_name').val();
        const item_name_id = $('#item_name_id').val();
        const cause = $('#cause').val();
        const cause_reason = $('#cause_reason').val();
        const fixed = $('#fixed').prop('checked');
        const mandob = $('#mandob').val();
        const price = $('#price').val();
        const fix_summry = $('#fix_summry').val();
        const maintenance_expensive = $('#maintenance_expensive').val();
        const shiping_in_expensive = $('#shiping_in_expensive').val();
        const shiping_out_expensive = $('#shiping_out_expensive').val();

        switch (cause) {
            case '':
                myAlert(e, 'info', cause, ' السبب مطلوب');
                break;
            case '1':
                if (cause_reason === '') {
                    myAlert(e, 'info', cause_reason, 'وصف العطل مطلوب');
                }
                break;
            case '2':
                if (price === '') {
                    myAlert(e, 'info', price, '  تكلفة الشراء مطلوبة');
                }
                break;
            case '3':
                if (fix_summry === '') {
                    myAlert(e, 'info', fix_summry, '   ملخص الصيانة مطلوب');
                }
                break;

        }


        if (transaction_name === '') {
            myAlert(e, 'info', transaction_name, 'اسم الحركة مطلوب');

        }
        if (transaction_type === '') {
            myAlert(e, 'info', transaction_type, 'نوع الحركة مطلوب');

        }
        if (transaction_type === '') {
            myAlert(e, 'info', transaction_type, 'نوع الحركة مطلوب');

        }
        if (mandob === '') {
            myAlert(e, 'info', mandob, 'اسم المندوب مطلوب');

        }
        if (item_name_id === '') {
            myAlert(e, 'info', item_name_id, 'الصنف  مطلوب');
        }

        if (fixed) {
            if (shiping_in_expensive === '') {
                myAlert(e, 'info', shiping_in_expensive, 'تكلفة الشحن (وارد) مطلوبة');
            }
            if (maintenance_expensive === '') {
                myAlert(e, 'info', maintenance_expensive, 'تكلفة الصيانة مطلوبة ');
            }

            if (shiping_out_expensive === '') {
                myAlert(e, 'info', shiping_out_expensive, 'تكلفة الشحن (صادر) مطلوبة');
            }
        }


    });


});
