<div class="col-12">
    <div class="card ">
        <div class="card-header  ">
            <h5 class="text-center"> معلومات الحركة </h5>
        </div>
        <!-- /.card-header -->
        <div class="card-body table-responsive p-0">
            @if(!empty($data) )
                <table class="table  table-bordered table-hover">

                    <tbody>
                    <tr>
                        <td width="200px">نوع الحركة</td>
                        @if( $data['transactions_type'] == 1)
                            <td>صادر</td>

                        @elseif($data['transactions_type'] == 2)
                            <td>وارد</td>
                        @endif
                    </tr>
                    <tr>
                        <td width="200px">اسم الحركة</td>
                        <td>{{ $data['transactions_name'] }}</td>

                    </tr>
                    <tr>
                        <td width="200px"> سيريال الصنف</td>
                        <td>
                            {{ $data['serial'] }}
                            <a target="_blank" class="btn btn-sm btn-info"
                               href="{{ route('items.show', $data['item_id']) }}"> <i
                                    class="fa fa-eye"
                                    aria-hidden="true"></i> </a>
                        </td>

                    </tr>
                    <tr>
                        <td width="200px">سبب الحركة</td>
                        @if( $data['cause'] == 1)
                            <td>عطل</td>

                        @elseif($data['cause'] == 2)
                            <td>شراء</td>
                        @elseif($data['cause'] == 2)
                            <td>صيانة</td>
                        @elseif($data['cause'] == 4)
                            <td>بيع</td>
                        @endif

                    </tr>
                    <tr>
                        <td width="200px">مركز الصيانة</td>
                        <td>{{ $data['maintenance_center_name'] }}</td>

                    </tr>
                    <tr>
                        <td width="200px"> وصف العطل</td>
                        <td>{{ $data['cause_reason'] }}</td>

                    </tr>
                    <tr>
                        <td width="200px"> تكلفة الصيانة</td>
                        <td>{{ $data['maintenance_expensive'] }}</td>

                    </tr>
                    @if($data['reciver_name'])
                        <tr>
                            <td width="200px"> اسم المستلم</td>
                            <td>{{ $data['reciver_name'] }}</td>

                        </tr>
                    @endif

                    @if($data['sender_name'])
                        <tr>
                            <td width="200px"> اسم المرسل</td>
                            <td>{{ $data['sender_name'] }}</td>

                        </tr>
                    @endif


                    <tr>
                        <td width="200px"> ملخص الصيانة</td>
                        <td>{{ $data['fix_summry'] }}</td>

                    </tr>
                    <tr>
                        <td width="200px">
                            تكلفة الشراء
                        </td>
                        <td>{{ $data['price'] }}</td>

                    </tr>
                    <tr>
                        <td width="200px"> تكلفة الشحن (وارد)</td>
                        <td>{{ $data['shiping_in_expensive'] }}</td>

                    </tr>
                    <tr>
                        <td width="200px"> تكلفة الشحن (صادر)</td>
                        <td>{{ $data['shiping_out_expensive'] }}</td>

                    </tr>
                    <tr>
                        <td width="200px">التكلفة الكلية</td>
                        <td>{{ $data['expensive_totlal'] }}</td>

                    </tr>
                    <tr>
                        <td width="200px">اسم المندوب</td>
                        <td>{{ $data['mandob_name'] }}</td>

                    </tr>

                    <tr>
                        <td width="200px">تاريخ الاضافة</td>
                        <td>
                            {{date('Y-m-d',strtotime($data['created_at'])) }}
                            ,
                            {{date(' h:i  a ',strtotime($data['created_at'])) }}
                            <br>
                            بواسطة {{ $data['added_by']}}
                        </td>
                    </tr>


                    </tbody>
                </table>

            @else
                <div class="alert alert-warning "> عفوا لا توجد بيانات لعرضها</div>
            @endif
        </div>
    </div>
    <!-- /.card-body -->
</div>
<!-- /.card -->
