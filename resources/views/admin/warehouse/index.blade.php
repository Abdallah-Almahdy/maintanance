@extends('layouts.app')

@section('page_title')
    المخزن
@endsection

@section('title')
    المخزن
@endsection

@section('link')
    <a href="{{ route('items.index') }}">المخزن </a>
@endsection


@section('css_scripts')
    <!-- Select2 -->
    <link rel="stylesheet" href=" {{asset('plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }} ">
    <link rel="stylesheet" href=" {{asset('plugins/select2/css/select2.min.css') }} ">
    <style>
        input[type="date"] {
            background-color: transparent;
            padding: 5px;
            font-family: "Roboto Mono", monospace;
            color: rgba(0, 0, 0, 0.77);
            font-size: 18px;
            border: 1px rgba(0, 0, 0, 0.11) solid;
            outline: none;
            border-radius: 5px;
        }


        ::-webkit-calendar-picker-indicator {
            background-color: #f7f7f7;
            padding: 5px;
            cursor: pointer;
            border-radius: 3px;
        }


    </style>
@endsection

@section('section')
    عرض
@endsection


@section('content')
    <div class="row">


        <div class="col-6">
            <div class="transaction_search_div">

                @if(!empty($data) && count($data) > 0)
                    <div class="card-body table-responsive p-0">

                        <table class="table table-hover table-bordered">
                            <thead class="bg-gradient-info">
                            <tr>
                                <th> العنصر</th>
                                <th> العدد الأجمالي</th>
                            </tr>
                            </thead>
                            <tbody>


                            @foreach($data as $name => $value )
                                <tr>
                                    <td>{{ $name }}</td>
                                    <td>{{ $value }}</td>
                                </tr>

                            @endforeach


                            </tbody>
                        </table>

                    </div>
                @else
                    <div class="alert alert-warning "> عفوا لا توجد بيانات لعرضها</div>
                @endif
            </div>

            <!-- /.card-body -->
        </div>

        <div class="col-6">
            <div class="transaction_search_div">

                @if(!empty($data) && count($data) > 0)
                    <div class="card-body table-responsive p-0">

                        <table class="table table-hover table-bordered">
                            <thead class="bg-gradient-info">
                            <tr>
                                <th> العنصر</th>
                                <th> العدد الأجمالي</th>
                            </tr>
                            </thead>
                            <tbody>


                            @foreach($dataTrack as $name => $value )
                                <tr>
                                    <td>{{ $name }}</td>
                                    <td>{{ $value }}</td>
                                </tr>

                            @endforeach


                            </tbody>
                        </table>

                    </div>
                @else
                    <div class="alert alert-warning "> عفوا لا توجد بيانات لعرضها</div>
                @endif
            </div>

            <!-- /.card-body -->
        </div>

        <div class="col-12 mt-5">
            <div class="card ">

                <div class="card-header">
                    <h5 class="card-title">جدول الاصناف</h5>
                    {{--filter--}}
                    <div class="card-tools d-flex justify-content-around ml-4   ">

                        {{--transaction_type -> بنوع الحركة--}}
                        <div style="width: 100%;" class="form-group ml-3   ">

                            <select class="form-control unselect select2" name="transaction_type"
                                    id="transaction_type">
                                <option value=""> فلترة بنوع الحركة</option>
                                <option value="2">وارد</option>
                                <option value="1">صادر</option>
                            </select>
                            @error('transaction_type')
                            <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        {{--transaction_name -> بأسم الحركة--}}
                        <div style="width: 150%;" class="form-group ml-3  ">

                            <select class="form-control unselect select2" name="transaction_name"
                                    id="transaction_name">
                                <option value=""> فلترة باسم الحركة</option>
                                <option value="nothing"> ليس له حركة</option>
                                @foreach($transaction_names_filter as $transaction_name )
                                    <option
                                        @if($transaction_name['idTwo'] ==  $transaction_name['id']) selected
                                        @endif
                                        value="{{ $transaction_name['id'] }}">{{ $transaction_name['name'] }}</option>
                                @endforeach
                            </select>
                            @error('transaction_name')
                            <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        {{--item_type -> بالفئة--}}
                        <div style="width: 100%;" class="form-group ml-3  ">

                            <select class="form-control unselect select2" name="item_type"
                                    id="item_type">
                                <option value=""> فلترة بالفئة</option>
                                @foreach($items_types_filter as $items_type )
                                    <option
                                        @if($items_type['idTwo'] ==  $items_type['id']) selected
                                        @endif
                                        value="{{ $items_type['id'] }}">{{ $items_type['name'] }}</option>
                                @endforeach
                            </select>
                            @error('customer_id')
                            <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        {{--item_name -> بالماركة--}}
                        <div style="width: 100%;" class="form-group ml-3  ">

                            <select class="form-control unselect select2" name="item_name"
                                    id="item_name">
                                <option value=""> فلترة بالماركة</option>
                                @foreach($items_names_filter as $items_name )
                                    <option
                                        @if($items_name['idTwo'] ==  $items_name['id']) selected
                                        @endif
                                        value="{{ $items_name['id'] }}">{{ $items_name['name'] }}</option>
                                @endforeach
                            </select>
                            @error('item_name')
                            <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        {{--transaction_date -> بتاريخ الحركة--}}
                        <div class="form-group ml-3 ">

                            <div class="form-group d-flex align-items-baseline ">
                                {{--                                <input type="date" id="datepicker-input" class="datepicker-input border"--}}
                                {{--                                       id="transactionDate"--}}
                                {{--                                       name="transaction_date">--}}
                                <input type="date" id="transaction_date" name="transaction_date">

                                <h6 id="demo" class="ml-2"></h6>

                            </div>
                            @error('transaction_date')
                            <p class="text-danger">{{ $message }}</p>
                            @enderror

                        </div>

                        {{--                        <div class=" delete_btn d-flex align-items-baseline ">--}}

                        {{--                            <button id="delete_btn" type="button" style="width: 40px; height: 40px"--}}
                        {{--                                    class="btn btn-sm btn-danger text-center"><span--}}
                        {{--                                    class="fas fa-trash-alt"></span></button>--}}
                        {{--                        </div>--}}


                    </div>
                    <input type="hidden" id="token_search" value="{{ csrf_token() }}">
                    <input type="hidden" id="warehouse_filter_url"
                           value="{{ route('warehouse_filter') }}">
                    <input type="hidden" id="warehouse_reload_url"
                           value="{{ route('warehouse_reload') }}">

                </div>
                <!-- /.card-header -->
                <div class="warehouse_filter_div">

                    @if(!empty($items) && count($items) > 0)
                        <div class="card-body table-responsive p-0">

                            <table class="table table-hover table-bordered">
                                <thead class="bg-gradient-info">
                                <tr>
                                    <th>مسلسل</th>
                                    <th>الماركة</th>
                                    <th>فئة الصنف</th>
                                    <th>الموديل</th>
                                    <th>السيريال</th>
                                    <th>اسم العميل</th>
                                    <th> اخر حركة للصنف</th>
                                    <th>تاريخ الحركة</th>

                                </tr>
                                </thead>
                                <tbody>

                                @foreach($items as $info)

                                    <tr>
                                        <td>{{$loop->iteration}}</td>
                                        <td>{{ $info['name'] }}</td>
                                        <td>{{ $info['type'] }}</td>
                                        <td>{{ $info['model'] }}</td>
                                        <td>{{ $info['serial'] }}</td>
                                        @if($info['customer_name'])
                                            <td>{{ $info['customer_name'] }}</td>
                                        @else
                                            <td>لا يوجد مالك للصنف</td>

                                        @endif

                                        <td>
                                            @if($info['last_transaction_name'])
                                                {{ $info['last_transaction_name'] }}
                                            @else
                                                لا يوجد حركة للصنف
                                            @endif
                                        </td>


                                        <td>

                                            {{  date('   Y-m-d | a h-i    ',  strtotime($info['created_at'])),}}

                                        </td>


                                    </tr>
                                @endforeach

                                </tbody>
                            </table>

                            <div class="d-flex no-print justify-content-between m-3">
                                {{ $items->links() }}


                            </div>
                        </div>
                    @else
                        <div class="alert alert-warning "> عفوا لا توجد بيانات لعرضها</div>
                    @endif
                </div>
                <button id="printBtn" class="btn-warning  btn btn-lg"><i class="fa fa-print"
                                                                         aria-hidden="true"></i>
                    طباعة
                </button>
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
    <script>
        function myFunction() {
            var x = document.getElementById("transaction_date").value;
            console.log(x);
            document.getElementById("demo").innerHTML = x;
        }</script>
    {{-- // transaction search script--}}
    <script src="{{asset('js/warehouse_filter.js') }}"></script>
    {{--    getTransactionInfo--}}
    <script src="{{asset('js/get_transaction_Info.js') }}"></script>
@endsection
