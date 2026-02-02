

    <table style="font: bold;margin: 0;border: solid black 1px; direction: rtl;text-align: center;" class="table table-bordered">
        <tr style="border: solid black 1px;background-color: #808080; color:black;">
            <th colspan="3"><strong> AGAS</strong></th>
        </tr>
        <tr style="outline: solid black 1px">
            <td> <strong> العميل: </strong> </td>
            <td><strong>{{ $data->owner_name}}</strong></td>
        </tr>
        <tr style="outline: solid black 1px">
            <td> <strong>الفئة: </td>
            <td><strong>{{ $data->type}}</strong></td>
        </tr>

        <tr style="outline: solid black 1px">
            <td> <strong>الماركة:</strong>  </td>

            <td><strong> {{ $data->name}}</strong></td>
        </tr>
        <tr style="outline: solid black 1px">
            <td> <strong>السيريال:</strong> </td>
            <td><strong>{{ $data->serial}}</strong></td>
        </tr>
        <tr style="outline: solid black 1px">
            <td><strong> الحركة :</strong> </td>
            <td><strong>{{ $data->last_transaction_name}}</strong></td>
        </tr>
        <tr style="outline: solid black 1px">
            <td><strong> التاريخ : </strong></td>
            <td>
                <strong>
                {{
                date('h:i:s a m/d/Y', strtotime($data->last_transaction->created_at))
                }}
                </strong>
                </td>
        </tr>
        <tr style="outline: solid black 1px">
            <td><strong> السبب :</strong> </td>
            <td><strong>{{ $data->last_transaction->cause_reason ?? $data->last_transaction->cause}}</strong></td>
        </tr>
    </table>
    <div>
        {!! DNS1D::getBarcodeSVG("$data->serial", 'C128',1.3,50); !!}
    </div>





<script>
    window.print();
    window.onafterprint = function(){
        history.back();
}

</script>
