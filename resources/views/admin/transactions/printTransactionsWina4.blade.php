<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title> طباعة فاتورة صيانة </title>
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <link rel="stylesheet" href="{{ asset('assets/admin/css/bootstrap_rtl-v4.2.1/bootstrap.min.css')}}">
    <style>
        td {
            font-size: 15px !important;
            text-align: center;
        }
    </style>
<body style="padding-top: 10px;font-family: tahoma;">
<img style="width: 50px; height: 50px; border-radius: 10px;"
     src="{{ asset('imgs/agaslogo-02.png')}}" alt="agas">
<table cellspacing="0" style="width: 70%; margin-bottom: 15px; float: right;  border: 1px dashed black " dir="rtl">
    <tr>
        <td style="padding: 5px; text-align: right; margin-bottom: 15px;font-weight: bold;"> نوع الفاتورة
            <span style="margin-right: 10px;">/صيانة</span>
        </td>
    </tr>
    <tr>
        <td style="padding: 5px; text-align: right;font-weight: bold;"> اسم العميل <span
                style="margin-right: 10px;">/ {{ $data['customer_name']}}</span></td>
    </tr>
    <tr>
        <td style="padding: 5px; text-align: right;font-weight: bold;"> بواسطة <span
                style="margin-right: 10px;">/ {{ $data['added_by']}}</span></td>
    </tr>
</table>
<br>
<table style="width: 30%;float: right;  margin-right: 5px;" dir="rtl">
    <tr>
        <td style="text-align: center;padding: 5px;">  <span style=" display: inline-block;
               width: 200px;
               height: 30px;
               text-align: center;
               background: yellow !important;
               border: 1px solid black; border-radius: 15px;font-weight: bold;">فاتورة صيانة </span></td>
    </tr>
    <tr>
        <td style="text-align: center;padding: 5px;font-weight: bold;">  <span style=" display: inline-block;
               width: 200px;
               height: 30px;
               text-align: center;
               color: red;
               border: 1px solid black; "> رقم : {{ $data['fatorah_serial'] }} </span></td>
    </tr>
    <tr>
        <td style="text-align: center;padding: 5px;">  <span style=" display: inline-block;
               width: 200px;
               height: 30px;
               text-align: center;
               color: blue;
               border: 1px solid blue;font-weight: bold; ">كاش</span></td>
    </tr>
</table>

<table dir="rtl" border="1" style="width: 98%; margin: 0 auto;" id="example2" cellpadding="1" cellspacing="0"
       aria-describedby="example2_info">
    <tr style="background-color: gainsboro">
        <td width="200px" style="font-weight: bold;">العطل</td>
        <td><p>  {{ $data->cause_reason }}</p></td>
    </tr>
    <tr>
        <td style="font-weight: bold;">ملخص ما تم عملة</td>
        <td><p>  {{ $data->fix_summry }}</p></td>
    </tr>
    @if(!@empty($sales_invoices_details) and count($sales_invoices_details)>0)
        @php $i=1; $totalItems=0; @endphp
        @foreach($sales_invoices_details as $info)
            <tr>
                <td>
                    {{ $i }}
                </td>
                <td>
                    {{ $info->item_code }}
                </td>
                <td>
                    {{ $info->item_name }}
                    @if($info->is_normal_orOther>1)
                        :?>
                        ( ملاحظة هذا
                        @if($info->is_normal_orOther==2)
                            بونص
                        @elseif($info->is_normal_orOther==3)
                            دعاية
                        @elseif($info->is_normal_orOther==4)
                            هالك
                        @else
                            لم يحدد
                        @endif?>
                        )
                    @endif
                </td>
                <td>
                    {{$info->uom_name  }}
                </td>
                <td>
                    {{$info->quantity*1  }}
                </td>
                <td>
                    {{$info->unit_price*1  }}
                </td>
                <td>
                    {{$info->total_price*1  }}
                </td>
                <td>
                    {{$info->store_name  }}
                </td>
            </tr>
                <?php $i++; endforeach; ?>
            <tr>
                <td colspan="8" style="color:brown !important"><br> اجمالي الاصناف
                        <?= $data['total_cost_items'] * 1 ?> جنيه فقط لاغير
                </td>
            </tr>
            @endif
</table>
<br>
<table dir="rtl" border="1" style="width: 98%; margin: 0 auto;" id="example2" cellpadding="1" cellspacing="0"
       aria-describedby="example2_info">
    <tr>
        <td style="font-weight: bold;">تكلفة الصيانة</td>
        <td style="font-weight: bold;">الشحن</td>
        <td style="font-weight: bold;">اجمالي الفاتورة</td>
    </tr>
    <tr>
        <td>{{$data['maintenance_expensive']*(1)}}</td>
        <td>{{$data['shiping_in_expensive'] + $data['shiping_out_expensive']}} </td>
        <td>{{ $data["expensive_totlal"]*(1)}} </td>
    </tr>
</table>

@php

    echo DNS1D::getBarcodeSVG('4445645656', 'C39');
  echo DNS2D::getBarcodeHTML('4445645656', 'QRCODE');
  echo DNS2D::getBarcodePNGPath('4445645656', 'PDF417');
  echo DNS2D::getBarcodeSVG('4445645656', 'DATAMATRIX');
  echo '<img src="data:image/png;base64,' . DNS2D::getBarcodePNG('4', 'PDF417') . '" alt="barcode"   />';
@endphp


<p style="position: fixed;
         padding: 10px 10px 0px 10px;
         bottom: 0;
         width: 100%;
         /* Height of the footer*/
         text-align: center;font-size: 16px; font-weight: bold;
         "> +20 109 622 2296 </p>
<script>
    window.print();

</script>
</body>
</html>
