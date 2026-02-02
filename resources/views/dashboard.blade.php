@extends('layouts.app')

@section('title')
    الرئيسية
@endsection
@section('link')
    <a href="#">الرئيسية</a>
@endsection

@section('css_scripts')
    <style>
        .button {
            border-radius: 4px;
            border: none;
            color: #FFFFFF;
            text-align: center;
            font-size: 28px;
            padding: 20px;
            transition: all 0.5s;
            cursor: pointer;
            margin: 5px;
        }


        .button span {
            cursor: pointer;
            display: inline-block;
            position: relative;

            transition: 0.2s;
        }

        .button span:after {
            content: '\2b';
            position: absolute;
            opacity: 0;
            top: 0;
            right: -20px;
            font-size: 30px;
            transition: 0.2s;
        }

        .button_transactions span:after {
            content: '\00bb';
            position: absolute;
            transform: rotate(180deg);
            opacity: 0;
            top: 0;
            right: -20px;
            padding-bottom: 6px;
            font-size: 30px;
            transition: 0.2s;
        }

        .button:hover span {
            padding-right: 25px;
        }

        .button:hover span:after {
            opacity: 1;
            right: 0;
        }
    </style>

@endsection
@section('section')
    الرئيسية
@endsection


@section('content')
    <div class="d-flex justify-content-center mb-3 align-items-center">

        <a href="{{ route('transactions.create') }}"
           class="button  button_transactions -white btn-lg bg-gradient-orange"
           target="_blank"><span>عمل حركة </span></a>
        <a href="{{ route('items.create') }}" target="_blank" class="button btn-lg btn-success"><span>إضافة صنف </span></a>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card ">
                <div class="card-header  ">
                    <h5 class="card-title"><a href="{{ route('transactions.create') }}" target="_blank"
                        >جدول الحركات</a></h5>
                    <h3>حركات اليوم</h3>


                    {{--serach--}}


                </div>
                <!-- /.card-header -->
                <div class="transaction_search_div">

                    @if(!empty($data) && count($data) > 0)
                        <div class="card-body  table-responsive  p-0" style="height: 300px;">

                            <table class="table   table-head-fixed table-bordered">
                                <thead>
                                <tr>
                                    <th>مسلسل</th>
                                    <th>نوع الحركة</th>
                                    <th>اسم الحركة</th>
                                    <th> الصنف</th>
                                    <th> ماركة الصنف</th>
                                    <th> موديل الصنف</th>
                                    <th> مركز الصيانة</th>
                                    <th>اسم العميل</th>
                                    <th>خيارات</th>
                                </tr>
                                </thead>
                                <tbody>
                                @php
                                    $i = 1;
                                @endphp
                                @foreach($data as $info)

                                    <tr>
                                        <td>{{$i}}</td>
                                        <td>{{ $info['name'] }}</td>
                                        <td>{{ $info['type'] }}</td>
                                        <td>{{ $info['serial'] }}</td>
                                        <td>{{ $info['item_name'] }}</td>
                                        <td>{{ $info['model'] }}</td>
                                        @if($info['maintenance_center_name'])
                                            <td>{{ $info['maintenance_center_name']  }}</td>
                                        @else
                                            <td>-</td>
                                        @endif
                                        @if($info['customer_name'])
                                            <td>{{ $info['customer_name']  }}</td>
                                        @else
                                            <td>-</td>
                                        @endif


                                        <td>
                                            <a href="{{ route('transactions.info', $info['id']) }}" target="_blank"
                                               type="button"
                                               id="getTransactionInfo"
                                               class="btn btn-default btn-sm btn-warning b"
                                            >

                                                <i class="fa fa-eye" style="color: navy" aria-hidden="true"></i>
                                                عرض التفاصيل
                                            </a>
                                            @if($info['transaction_name'] == 2)
                                                <a type="button" class="btn btn-default btn-sm btn-success b"
                                                   target="_blank"
                                                   href="{{ route('printTransactionsWina4', $info['id']) }}"> طباعة
                                                    الفاتورة</a>

                                            @endif
                                        </td>
                                    </tr>
                                    @php
                                        $i++;
                                    @endphp
                                @endforeach

                                </tbody>
                            </table>

                        </div>
                    @else
                        <div class="alert alert-warning ">لم يتم عمل حركات اليوم</div>
                    @endif
                </div>

                <!-- /.card-body -->
            </div>
            <!-- /.card -->
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card ">


                <div class="card-header">
                    <h5 class="card-title"><a href="{{ route('items.index') }}" target="_blank"
                        >جدول الاصناف</a></h5>
                    <h3>الأصناف المضافة اليوم</h3>


                </div>
                <!-- /.card-header -->
                <div class="item_search_div">

                    @if(!empty($dataItems) && count($dataItems) > 0)
                        <div class="card-body table-responsive p-0" style="height: 300px;">

                            <table class="table table-head-fixed  table-bordered">
                                <thead>
                                <tr>
                                    <th>مسلسل</th>
                                    <th>الماركة</th>
                                    <th>فئة الصنف</th>
                                    <th>الموديل</th>
                                    <th>السيريال</th>
                                    <th>كود الصنف</th>
                                    <th>حالة التعفيل</th>

                                    <th>خيارات</th>
                                </tr>
                                </thead>
                                <tbody>
                                @php
                                    $i = 1;
                                @endphp
                                @foreach($dataItems as $info)

                                    <tr>
                                        <td>{{$i}}</td>
                                        <td>{{ $info['name'] }}</td>
                                        <td>{{ $info['type'] }}</td>
                                        <td>{{ $info['model'] }}</td>
                                        <td>{{ $info['serial'] }}</td>
                                        <td>{{ $info['code'] }}</td>
                                        <td> @if($info['active'] === 1)
                                                مفعل
                                            @elseif($info['active'] === 0)
                                                غير مفعل
                                            @else
                                                غير معروف
                                            @endif</td>


                                        <td>
                                            <form method="POST" class="d-inline"
                                                  action="{{ route('items.destroy',$info['id']) }}">
                                                @method('DELETE')
                                                @csrf
                                                <button id="delete"
                                                        class="btn-danger   are_you_sure btn btn-sm">
                                                    <i class="fa fa-trash" aria-hidden="true"></i> حذف
                                                </button>
                                            </form>
                                            <a target="_blank" href="{{ route('items.edit', $info['id']) }}"
                                               class="btn-warning d-inline btn btn-sm"><i class="fa  fa-edit"
                                                                                          aria-hidden="true"></i>
                                                تعديل</a>
                                            <a target="_blank" href="{{ route('items.show', $info['id']) }}"
                                               class="btn-info d-inline btn btn-sm"><i class="fa fa-eye"
                                                                                       aria-hidden="true"></i>
                                                عرض</a>

                                        </td>
                                    </tr>
                                    @php
                                        $i++;
                                    @endphp
                                @endforeach

                                </tbody>
                            </table>

                        </div>
                    @else
                        <div class="alert alert-warning ">لم يتم اضافه اصناف اليوم</div>

                    @endif
                </div>

                <!-- /.card-body -->
            </div>
            <!-- /.card -->
        </div>
    </div>

@endsection
