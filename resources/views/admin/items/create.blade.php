@extends('layouts.app')

@section('page_title')
    اضافة صنف
@endsection

@section('title')
    الاصناف
@endsection

@section('css_scripts')
    <!-- Select2 -->
    <link rel="stylesheet" href=" {{asset('plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }} ">
    <link rel="stylesheet" href=" {{asset('plugins/select2/css/select2.min.css') }} ">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href=" {{asset('plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css') }} ">

@endsection

@section('link')
    <a href="{{ route('items.index') }}">كارت الصنف</a>
@endsection

@section('section')
    إضافة
@endsection


@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card ">
                <div class="card-header  ">

                    <h5 class="text-center"> إضافة صنف</h5>

                </div>
                <!-- /.card-header -->
                <div class="card-body table-responsive p-0">

                    <form role="form"
                          method="POST"
                          action="{{ route('items.store') }}"
                          enctype="multipart/form-data">
                        @csrf
                        <div id="reload_ajax_div">
                            <button id="barcode" class="d-none"></button>
                            <div class="row col-md-12">

                                <div class="form-group col-md-4">
                                    <label for="item_name_id">ماركة الصنف </label>
                                    <button id="add_item_name_btn" data-toggle="modal"
                                            data-target="#modal-default-name"
                                            class="btn btn-sm btn-success"
                                    >+
                                    </button>
                                    <select class="form-control select2" name="item_name_id" id="item_name_id">
                                        <option value="" selected>اختر</option>
                                        @foreach($items_names as $item_name)
                                            <option
                                                value="{{ $item_name['id'] }}">{{ $item_name['name'] }}</option>
                                        @endforeach
                                    </select>
                                    @error('item_name_id')
                                    <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="form-group item_type_select col-md-4">
                                    <label for="item_type_id">فئة الصنف</label>
                                    <button id="add_item_type_btn" data-toggle="modal"
                                            data-target="#modal-default-type"
                                            class="btn btn-sm btn-success">+
                                    </button>
                                    <select class="form-control select2" name="item_type_id" id="item_type_id">
                                        <option value="">اختر</option>
                                        @foreach($items_types as $item_type )
                                            <option value="{{ $item_type['id'] }}">{{ $item_type['name'] }}</option>
                                        @endforeach
                                    </select>
                                    @error('item_type_id')
                                    <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                </div>


                                <div class="form-group col-md-4">
                                    <label for="active">حالة التفعيل</label>
                                    <select class="form-control" name="active" id="active">
                                        <option value="1" selected>مفعل</option>
                                        <option value="0">معطل</option>
                                    </select>


                                    @error('active')
                                    <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="form-group col-md-4">
                                    <label for="model">الموديل</label>
                                    <input type="text"
                                           class="form-control"
                                           id="model"
                                           name="model"
                                           value="{{ old('model') }}"
                                           placeholder="ادخل الموديل">

                                    @error('model')
                                    <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="form-group col-md-4">
                                    <label for="serial">السيريال (سيضاف تلقائيا في حاله عدم الاضافة)</label>
                                    <input type="text"
                                           class="form-control"
                                           id="serial"
                                           name="serial"
                                           value="{{ old('serial') }}"
                                           placeholder="ادخل السيريال">

                                    @error('serial')
                                    <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                </div>


                                <div class="form-group border border-b-2 p-3 col-md-5">
                                    <img id="previewImg" width="200px" alt="error" class="m-3" src=""/>
                                    <label for="photo">الصورة (اختياري) </label>
                                    <input type="file"
                                           class="form-control"
                                           id="photo"
                                           name="photo"
                                           placeholder=" ادخل رقم التلفون"
                                           onchange="previewFile(this);">
                                    @error('photo')
                                    <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div class="row col-md-12">

                                    <div class="form-group col-md-4">
                                        <label for="customer_id">مالك الصنف </label>

                                        <button id="add_new_customer_btn" data-toggle="modal"
                                                data-target="#modal-default-customer"
                                                class="btn btn-sm btn-success">+
                                        </button>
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
                                    <div class="form-group  my_transaction_name  col-md-6">
                                        <label for="transaction_name">اسم الحركة </label>
                                        <select class="form-control  select2" name="transaction_name"
                                                id="transaction_name">
                                            <option value="">اختر</option>
                                            <option value="1">من عميل اللي المكتب</option>
                                            <option value="2">من مركز صيانة اللي المكتب</option>
                                            );
                                        </select>
                                        @error('transaction_name')
                                        <p class="text-danger">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="form-group d-none cause col-md-4">
                                        <label for="cause">السبب </label>
                                        <select class="form-control" name="cause" id="cause">
                                            <option value="">اختر</option>
                                            <option id="fault" value="1">عطل</option>
                                            <option id="buy" value="2">شراء</option>
                                            <option id="maintaince" value="3">صيانة</option>
                                        </select>
                                        @error('cause')
                                        <p class="text-danger">{{ $message }}</p>
                                        @enderror
                                    </div>


                                    <div class="form-group d-none cause_reason col-md-12">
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

                                    <div class="form-group d-none price col-md-4">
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


                                    <div
                                        class="form-group invisible maintenance_center col-md-4">
                                        <label for="maintenance_center">مركز الصيانة </label>
                                        <a target="_blank" href="{{route('maintenance_center.create')}}"
                                           class="btn btn-sm btn-info">+</a>
                                        <select class="form-control select2"
                                                name="maintenance_center"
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

                                </div>
                            </div>


                            <!-- /.card-body -->
                            <div class="text-center mb-2">

                                <button type="submit" id="submit"
                                        class="btn justify-content-center  text-center btn-primary">انشاء
                                </button>
                            </div>
                        </div>

                    </form>
                </div>
                <!-- /.card-body -->
            </div>
            <!-- /.card -->
        </div>
    </div>

    {{--modals--}}
    <div class="modal fade modal_item_name " id="modal-default-name">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">اضافة ماركة جديدة</h4>
                    <button type="button" class="close_item_name" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row items_names_div  col-md-12">

                        <div class="form-group col-md-12">
                            <label for="name_item_name">الاسم</label>
                            <input type="text"
                                   class="form-control"
                                   id="name_item_name"
                                   name="name_item_name"
                                   placeholder="ادخل الاسم">

                            @error('name_item_name')
                            <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group d-none col-md-6">
                            <label for="active_item_name">حالة التفعيل</label>
                            <select class="form-control " name="active_item_name" id="active_item_name">
                                <option value="1" selected>مفعل</option>
                                <option value="0">معطل</option>
                            </select>


                            @error('active_item_name')
                            <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="text-center d-flex justify-content-center">

                        </div>
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    {{--                    <button type="button" class="btn btn-default" data-dismiss="modal">اغلاق</button>--}}
                    {{--                    <button type="button" class="btn btn-primary">حفظ</button>--}}
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <div class="modal fade modal_new_customer " id="modal-default-customer">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">اضافة عميل جديد</h4>
                    <button type="button" class="close_new_customer" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row items_names_div  col-md-12">

                        <div class="form-group col-md-12">
                            <label for="customer_name">الاسم</label>
                            <input type="text"
                                   class="form-control"
                                   id="customer_name"
                                   name="customer_name"
                                   placeholder="ادخل الاسم">

                            @error('customer_name')
                            <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>


                        <div class="text-center d-flex justify-content-center">

                        </div>
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    {{--                    <button type="button" class="btn btn-default" data-dismiss="modal">اغلاق</button>--}}
                    {{--                    <button type="button" class="btn btn-primary">حفظ</button>--}}
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <div class="modal fade modal_item_type " id="modal-default-type">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">اضافة اسم فئة جديد</h4>
                    <button type="button" class="close_item_type" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row items_names_div  col-md-12">

                        <div class="form-group col-md-12">
                            <label for="name_item_type">الاسم</label>
                            <input type="text"
                                   class="form-control"
                                   id="name_item_type"
                                   name="name_item_type"
                                   placeholder="ادخل الاسم">

                        </div>

                        <div class="form-group d-none col-md-6">
                            <label for="active_item_type">حالة التفعيل</label>
                            <select class="form-control " name="active_item_type" id="active_item_type">
                                <option value="1" selected>مفعل</option>
                                <option value="0">معطل</option>
                            </select>

                        </div>

                        <div class="text-center d-flex justify-content-center">

                        </div>
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    {{--                    <button type="button" class="btn btn-default" data-dismiss="modal">اغلاق</button>--}}
                    {{--                    <button type="button" class="btn btn-primary">حفظ</button>--}}
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <!-- /.modal -->

@endsection

@section('js_scripts')
    <!-- Select2 -->
    <script src="{{asset('plugins/select2/js/select2.full.min.js') }}"></script>
    <!-- SweetAlert2 -->
    <script src="{{asset('plugins/sweetalert2/sweetalert2.min.js') }}"></script>

    {{--    my scripts--}}
    <script src="{{asset('js/add_item_name.js') }}"></script>
    <script src="{{asset('js/items_form_validation.js') }}"></script>  {{--> validation --}}
    <script src="{{asset('js/item_transaction.js') }}"></script>  {{--> item_transaction --}}
    <script>


        $(() => {
            $('.select2').select2({
                theme: 'bootstrap4'
            })
        })
        $('#serial').focus();
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-left',
            showConfirmButton: false,
            timer: 3000
        });

        $('.swalDefaultInfo').click(function () {
            Toast.fire({
                type: 'info',
                title: ` ㅤ  املي الفورم يا جحش `
            })
        });

        // image preview
        function previewFile(input) {
            let file = $("input[type=file]").get(0).files[0];

            if (file) {
                let reader = new FileReader();

                reader.onload = function () {
                    $("#previewImg").attr("src", reader.result);
                }

                reader.readAsDataURL(file);
            }
        }
    </script>
@endsection
