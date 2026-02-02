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


    $('#submit').click((e) => {
        const item_name_id = $('#item_name_id').val();
        if (item_name_id === '') {
            myAlert(e, 'info', item_name_id, 'الرجاء اختيار ماركة الصنف');
        }
        const item_type_id = $('#item_type_id').val();
        if (item_type_id === '') {
            myAlert(e, 'info', item_type_id, 'الرجاء اختيار فئة الصنف ');
        }
        const model = $('#model').val();
        if (model === '') {
            myAlert(e, 'info', model, 'الرجاء ادخال موديل الصنف ');
        }
        const active = $('#active').val();
        if (active === '') {
            myAlert(e, 'info', active, 'الرجاء  اختيار حالة الصنف ');
        }
        const transaction_name = $('#transaction_name').val();
        if (transaction_name === '') {
            myAlert(e, 'info', transaction_name, 'الرجاء  اختيار اسم الحركة ');
        } else if (transaction_name === '2') {
            const maintenance_center = $('#maintenance_center').val();
            if (maintenance_center === '') {
                myAlert(e, 'info', maintenance_center, 'الرجاء  اختيار مركز الصيانة ');
            }
        }


        const cause = $('#cause').find(":selected").val();
        const price = $('#price').val();
        const cause_reason = $('#cause_reason').val();
        if (cause === '') {
            myAlert(e, 'info', cause, 'الرجاء  اختيار السبب  ');
        } else if (cause === '1') {
            if (cause_reason === '') {
                myAlert(e, 'info', cause_reason, 'الرجاء  ادخال وصف العطل ');
            }
        } else if (cause === '2') {
            if (price === '') {
                myAlert(e, 'info', price, 'الرجاء  ادخال تكلفة الشراء   ');
            }
        } else if (cause === '3') {
            if (cause_reason2 === '') {
                myAlert(e, 'info', cause_reason2, 'الرجاء  ادخال وصف العطل ');
            }
        }

    });


});
