@extends('layouts.app')

@section('page_title')
    انشاء حركة
@endsection

@section('title')
    الحركات
@endsection


@section('css_scripts')
    <!-- Select2 -->
    <link rel="stylesheet" href=" {{asset('plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }} ">
    <link rel="stylesheet" href=" {{asset('plugins/select2/css/select2.min.css') }} ">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href=" {{asset('plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css') }} ">

@endsection
@section('link')
    <a href="{{ route('items.index') }}">كارت الحركة</a>
@endsection

@section('section')
    إنشاء
@endsection


@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card ">
                <div class="card-header  ">

                    <h5 class="text-center"> إنشاء حركة</h5>

                    <input type="hidden" id="token_search" value="{{ csrf_token() }}">
                    <input type="hidden" id="item_info_url"
                           value="{{ route('itemInfo') }}">
                    <input type="hidden" id="last_transaction_url"
                           value="{{ route('last_transaction') }}">
                    <input type="hidden" id="getItemsFromCustomerId_url"
                           value="{{ route('getItemsFromCustomerId') }}">

                </div>
                <!-- /.card-header -->
                <div class="card-body table-responsive p-0">

                    <form role="form"
                          method="POST"
                          action="{{ route('transactions.store') }}">
                        @csrf
                        <input type="file" name="" id="">
                        <div id="reload_ajax_div">
                            <button id="barcode" class="d-none"></button>
                            <div class="row col-md-12">

                                <div class="getItemsFromCustomerId_div col-md-6">

                                    <div class="form-group my_item_name col-md-12">
                                        <label for="item_name_id">الصنف </label>
                                        <a target="_blank" href="{{route('items.create')}}"
                                           class="btn btn-sm btn-info">+</a>
                                        <select class="form-control select2" name="item_name_id" id="item_name_id">
                                            <option value="" selected>اختر</option>

                                            @foreach($items as $item_id)

                                                <option
                                                    value="{{ $item_id['id'] }}">{{ $item_id['serial'] }}</option>
                                            @endforeach
                                        </select>
                                        @error('item_name_id')
                                        <p class="text-danger">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <div class="form-group customer_id col-md-4">
                                    <label for="customer_id">اسم العميل</label>
                                    <select class="form-control select2" name="customer_id"
                                            id="customer_id">
                                        <option value="">اختر</option>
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
                                <div class="form-group col-md-12" id="item_info">


                                    <!-- /.card-body -->
                                </div>
                                <!-- /.card -->


                            </div>
                            <div class="row col-md-12">

                                <div class="form-group transaction_type col-md-6">
                                    <label for="transaction_type">نوع الحركة </label>
                                    <select class="form-control" name="transaction_type" id="transaction_type">
                                        <option value="">اختر</option>
                                        <option id="out" value="1">صادر</option>
                                        <option id="in" value="2">وارد</option>
                                        <option value="3">استبدال</option>
                                    </select>


                                    @error('transaction_type')
                                    <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="form-group  my_transaction_name  col-md-6">
                                    <label for="transaction_name">اسم الحركة </label>
                                    <select class="form-control  select2" name="transaction_name" id="transaction_name">
                                        <option value="" selected>اختر</option>
                                        <option value="1">من عميل اللي المكتب</option>
                                        <option value="2">من مركز صيانة اللي المكتب</option>
                                        <option value="6">من المكتب الي عميل</option>
                                        <option value="7">من المكتب اللي مركز صيانة</option>


                                    </select>
                                    @error('transaction_name')
                                    <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                </div>


                                <div class="form-group cause col-md-4">
                                    <label for="cause">السبب </label>

                                    <select class="form-control" name="cause" id="cause">
                                        <option value="">اختر</option>
                                        <option id="fault" value="1">عطل</option>
                                        <option id="buy" value="2">شراء</option>
                                        <option id="maintaince" value="3">صيانة</option>
                                        <option id="sale" value="4">بيع</option>
                                    </select>
                                    @error('cause')
                                    <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div class="form-group maintenance_center col-md-4">
                                    <label for="maintenance_center">مركز الصيانة </label>
                                    <a target="_blank" href="{{route('maintenance_center.create')}}"
                                       class="btn btn-sm btn-info">+</a>
                                    <select class="form-control select2" name="maintenance_center"
                                            id="maintenance_center">
                                        <option value="" selected>اختر</option>

                                        @foreach($maintenance_centers as $maintenance_center)

                                            <option
                                                value="{{ $maintenance_center['id'] }}">{{ $maintenance_center['name'] }}</option>
                                        @endforeach
                                    </select>
                                    @error('maintenance_center')
                                    <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                </div>


                                <div class="form-group cause_reason col-md-12">
                                    <label for="cause_reason">وصف العطل</label>
                                    <textarea id="cause_reason"
                                              class="form-control"
                                              rows="6"
                                              cols="12"
                                              name="cause_reason">{{old('cause_reason')}}</textarea>
                                    @error('cause_reason')
                                    <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="form-group price col-md-4">
                                    <label for="price">تكلفة الشراء</label>
                                    <input type="text"
                                           class="form-control"
                                           id="price"
                                           name="price"
                                           value="{{ old('price') }}"
                                           oninput="this.value=this.value.replace(/[^0-9]/g,'')"
                                           placeholder="ادخل المبلغ">
                                    @error('price')
                                    <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                </div>


                                <div class="form-group salePrice col-md-4">
                                    <label for="salePrice">سعر البيع </label>
                                    <input type="text"
                                           class="form-control"
                                           id="salePrice"
                                           name="salePrice"
                                           value="{{ old('salePrice') }}"
                                           oninput="this.value=this.value.replace(/[^0-9]/g,'')"
                                           placeholder="ادخل المبلغ">
                                    @error('salePrice')
                                    <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                </div>


                                <div
                                    class="form-group fixed  col-md-12 mb-5 mt-auto mb-auto  ">
                                    <label for="fixed">تم الاصلاح </label>
                                    <input id="fixed"
                                           name="fixed"
                                           class="m-3"
                                           type="checkbox"/>

                                    @error('fixed')
                                    <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="form-group fix_summry col-md-12">
                                    <label for="fix_summry">ملخص الصيانة</label>
                                    <textarea id="fix_summry"
                                              rows="6"
                                              cols="12"
                                              class="form-control"
                                              name="fix_summry">{{old('fix_summry')}}</textarea>
                                    @error('fix_summry')
                                    <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="form-group  maintenance_expensive col-md-4">
                                    <label for="maintenance_expensive">تكلفة الصيانة</label>
                                    <input type="text"
                                           class="form-control expensive_totlalVal ex"
                                           id="maintenance_expensive"
                                           name="maintenance_expensive"
                                           oninput="this.value=this.value.replace(/[^0-9]/g,'')"
                                           placeholder="ادخل المبلغ">
                                    @error('maintenance_expensive')
                                    <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="form-group  shiping_in_expensive col-md-3">
                                    <label for="shiping_in_expensive">تكلفة الشحن (وارد)</label>
                                    <input type="text"
                                           class="form-control expensive_totlalVal ex"
                                           id="shiping_in_expensive"
                                           name="shiping_in_expensive"
                                           oninput="this.value=this.value.replace(/[^0-9]/g,'')"
                                           placeholder="ادخل المبلغ">
                                    @error('shiping_in_expensive')
                                    <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="form-group  shiping_out_expensive col-md-3">
                                    <label for="shiping_out_expensive">تكلفة الشحن (صادر)</label>
                                    <input type="text"
                                           class="form-control expensive_totlalVal ex"
                                           id="shiping_out_expensive"
                                           name="shiping_out_expensive"
                                           oninput="this.value=this.value.replace(/[^0-9]/g,'')"
                                           placeholder="ادخل المبلغ">
                                    @error('shiping_out_expensive')
                                    <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="form-group  expensive_totlal col-md-2">
                                    <label for="expensive_totlal">التكلفة الكلية </label>
                                    <input type="text"
                                           class="form-control ex"
                                           id="expensive_totlal"
                                           name="expensive_totlal"
                                           oninput="this.value=this.value.replace(/[^0-9]/g,'')"
                                           placeholder="0"
                                           readonly>
                                    @error('expensive_totlal')
                                    <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                </div>


                            </div>

                        </div>

                        <!-- /.card-body -->
                        <div class="text-center mb-2">

                            <button type="submit" id="submit"
                                    class="btn justify-content-center  text-center btn-primary">انشاء
                            </button>
                        </div>

                    </form>
                </div>
                <!-- /.card-body -->
            </div>
            <!-- /.card -->
        </div>
    </div>

@endsection




@section('js_scripts')
    <!-- Select2 -->
    <script src="{{asset('plugins/select2/js/select2.full.min.js') }}"></script>
    <!-- SweetAlert2 -->
    <script src="{{asset('plugins/sweetalert2/sweetalert2.min.js') }}"></script>
    <script>

        $(() => {
            $('.select2').select2({
                theme: 'bootstrap4'
            })
        })
    </script>
    {{--my scripts--}}
    {{-- // main script--}}
    <script src="{{asset('js/transactions.js') }}"></script>
    {{-- // item info ajax call script --}}
    <script src="{{asset('js/item_info.js') }}"></script>
    {{-- // validation script --}}
    <script src="{{asset('js/transaction_validation.js') }}"></script>
    {{-- // getItemsFromCustomerId script --}}
    <script src="{{asset('js/getItemsFromCustomerId.js') }}"></script>

@endsection
