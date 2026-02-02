@extends('layouts.app')

@section('page_title')
    معلومات الحركة
@endsection

@section('title')
    الحركات
@endsection

@section('link')
    <a href="{{ route('items.index') }}">تفاصيل الحركة </a>
@endsection


@section('css_scripts')
    <!-- Select2 -->
    <link rel="stylesheet" href=" {{asset('plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }} ">
    <link rel="stylesheet" href=" {{asset('plugins/select2/css/select2.min.css') }} ">

@endsection

@section('section')
    عرض
@endsection


@section('content')
    <div class="row">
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
                                @if( $data['transaction_type'] == 1)
                                    <td>صادر</td>

                                @elseif($data['transaction_type'] == 2)
                                    <td>وارد</td>
                                @endif
                            </tr>
                            <tr>
                                <td width="200px">اسم الحركة</td>
                                <td>{{ $data['transactions_name'] }}</td>

                            </tr>
                            <tr>
                                <td width="200px"> سيريال الصنف</td>
                                @if( $data['item_id'])
                                    <td>
                                        {{ $data['serial'] }}
                                        <a target="_blank" class="btn btn-sm btn-info"
                                           href="{{ route('items.show', $data['item_id']) }}"> <i
                                                class="fa fa-eye"
                                                aria-hidden="true"></i> </a>
                                    </td>
                                @elseif(!$data['item_id'])
                                    <td class="text-danger">
                                        تم حذف الصنف
                                    </td>
                                @endif
                            </tr>
                            <tr>
                                <td width="200px"> ماركة الصنف</td>
                                <td>{{ $data['item_name'] }}</td>

                            </tr>
                            <tr>
                                <td width="200px"> موديل الصنف</td>
                                <td>{{ $data['model'] }}</td>

                            </tr>
                            <tr>
                                <td width="200px">سبب الحركة</td>
                                @if( $data['cause'] == 1)
                                    <td>عطل</td>
                                @elseif($data['cause'] == 2)
                                    <td>شراء</td>
                                @elseif($data['cause'] == 3)
                                    <td>صيانة</td>
                                @elseif($data['cause'] == 4)
                                    <td>شراء</td>
                                @endif

                            </tr>
                            @if($data['maintenance_center_name'])
                                <tr>
                                    <td width="200px">مركز الصيانة</td>
                                    <td>{{ $data['maintenance_center_name'] }}</td>

                                </tr>
                            @endif


                            @if($data['cause'] == 3)
                                <tr>
                                    <td width="200px"> وصف العطل</td>
                                    <td>{{ $data['cause_reason'] }}</td>

                                </tr>
                                @if($data['maintenance_expensive'])
                                    <tr>
                                        <td width="200px"> تكلفة الصيانة</td>
                                        <td>{{ $data['maintenance_expensive'] }}</td>

                                    </tr>
                                @endif

                                @if($data['fix_summry'])
                                    <tr>
                                        <td width="200px"> ملخص الصيانة</td>
                                        <td>{{ $data['fix_summry'] }}</td>

                                    </tr>
                                @endif
                                @if($data['shiping_in_expensive'])
                                    <tr>
                                        <td width="200px"> تكلفة الشحن (وارد)</td>
                                        <td>{{ $data['shiping_in_expensive'] }}</td>

                                    </tr>
                                @endif
                                @if($data['shiping_out_expensive'])

                                    <tr>
                                        <td width="200px"> تكلفة الشحن (صادر)</td>
                                        <td>{{ $data['shiping_out_expensive'] }}</td>

                                    </tr>
                                @endif

                                <tr>
                                    <td width="200px">التكلفة الكلية</td>
                                    <td>{{ $data['expensive_totlal'] }}</td>

                                </tr>
                            @endif

                            @if($data['price'])

                                <tr>
                                    <td width="200px">
                                        تكلفة الشراء
                                    </td>
                                    <td>{{ $data['price'] }}</td>
                                </tr>
                            @endif


                            @if($data['salePrice'])
                                <tr>
                                    <td width="200px">
                                        سعر البيع
                                    </td>
                                    <td>{{ $data['salePrice'] }}</td>

                                </tr>
                            @endif
                            @if($data['mandob_name'])
                                <tr>
                                    <td width="200px">اسم المندوب</td>
                                    <td>{{ $data['mandob_name'] }}</td>

                                </tr>
                            @endif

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
                                <td width="200px">حالة التفعيل</td>
                                @if($data['active'] == 1)
                                    <td>مفعل</td>
                                @elseif($data['active'] == 0)
                                    <td>معطل</td>
                                @else
                                    <td>-</td>
                                @endif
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
                            <tr>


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
    </div>
    </div>

    <div class="modal fade" id="modal-xl">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body row get_transaction_Info_body">

                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">اغلاق</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
@endsection

@section('js_scripts')
    <!-- Select2 -->
    <script src="{{asset('plugins/select2/js/select2.full.min.js') }}"></script>
    <script>
        $(() => {
            $('.select2').select2({
                theme: 'bootstrap4'
            })
        })
    </script>
    {{--my scripts--}}
    {{-- // transaction search script--}}
    <script src="{{asset('js/transaction_search.js') }}"></script>
    {{--    getTransactionInfo--}}
    <script src="{{asset('js/get_transaction_Info.js') }}"></script>
@endsection
