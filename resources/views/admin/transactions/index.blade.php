@extends('layouts.app')

@section('page_title')
    الحركات
@endsection

@section('title')
    الحركات
@endsection

@section('link')
    <a href="{{ route('items.index') }}">الحركات </a>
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
                    <h5 class="card-title">جدول الحركات</h5>
                    <a href="{{ route('transactions.create') }}" class="btn btn-sm btn-success float-left"> اضافة</a>


                    {{--serach--}}
                    <div class="card-tools pr-4 d-flex justify-content-between">

                        <input type="text" name="transaction_search " id="transaction_search" class="form-control  "
                               placeholder="  بحث بسيريال الصنف"/>

                        <div class="form-group table-responsive  col-md-5">

                            <select class="form-control select2" name="customer_id"
                                    id="customer_id">
                                <option value=""> بحث باسم العميل</option>
                                @foreach($customers as $customer )
                                    <option
                                        @if($customer['idTwo'] ==  $customer['id']) selected
                                        @endif
                                        value="{{ $customer['id'] }}">{{ $customer['name'] }}</option>
                                @endforeach
                            </select>
                            @error('customer_id')
                            <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group maintenance_center col-md-4 ">

                            <select class="form-control select2" name="maintenance_center"
                                    id="maintenance_center">
                                <option value="" selected>بحث بمركز الصيانة</option>

                                @foreach($maintenance_centers as $maintenance_center)

                                    <option
                                        value="{{ $maintenance_center['id'] }}">{{ $maintenance_center['name'] }}</option>
                                @endforeach
                            </select>
                            @error('maintenance_center')
                            <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>


                </div>

                <input type="hidden" id="token_search" value="{{ csrf_token() }}">
                <input type="hidden" id="transaction_search_url" value="{{ route('transaction_search') }}">
                <input type="hidden" id="transaction_reload_url" value="{{ route('transaction_reload') }}">
                <input type="hidden" id="get_transaction_info_url" value="{{ route('get_transaction_info') }}">
            </div>
            <!-- /.card-header -->
            <div class="transaction_search_div">

                @if(!empty($data) && count($data) > 0)
                    <div class="card-body table-responsive p-0">

                        <table class="table table-hover table-bordered">
                            <thead class="bg-gradient-info">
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
                                           class="btn btn-default btn-sm btn-warning b">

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
                        <div class="d-flex mt-3">

                            {{ $data->links() }}
                        </div>


                    </div>
                @else
                    <div class="alert alert-warning "> عفوا لا توجد بيانات لعرضها</div>
                @endif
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
