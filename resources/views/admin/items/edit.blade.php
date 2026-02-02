@extends('layouts.app')

@section('page_title')
    تعديل صنف
@endsection

@section('title')
    الاصناف
@endsection

@section('css_scripts')
    <!-- Select2 -->
    <link rel="stylesheet" href=" {{asset('plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }} ">
    <link rel="stylesheet" href=" {{asset('plugins/select2/css/select2.min.css') }} ">
@endsection

@section('link')
    <a href="{{ route('items.index') }}">كارت الصنف</a>
@endsection

@section('section')
    تعديل
@endsection


@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card ">
                <div class="card-header  ">

                    <h5 class="text-center"> تعديل الصنف ({{ $data['name'] }})</h5>

                </div>
                <!-- /.card-header -->
                <div class="card-body table-responsive p-0">

                    <form role="form"
                          method="POST"
                          action="{{ route('items.update', $data['id']) }}"
                          enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div id="reload_ajax_div">
                            <button id="barcode" class="d-none"></button>
                            <div class="row col-md-12">


                                <div class="form-group col-md-4">
                                    <label for="item_name_id select2">ماركة الصنف </label>
                                    <button id="add_item_name_btn" data-toggle="modal"
                                            data-target="#modal-default-name"
                                            class="btn btn-sm btn-success">+
                                    </button>
                                    <select class="form-control select2" name="item_name_id" id="item_name_id">
                                        <option value="" selected>اختر</option>
                                        @foreach($items_names as $item_name)
                                            <option
                                                @if($data['item_name_id'] ==  $item_name['id']) selected
                                                @endif value="{{ $item_name['id'] }}">{{ $item_name['name'] }}</option>
                                        @endforeach
                                    </select>
                                    @error('item_name_id')
                                    <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                </div>

                                <input
                                    style="visibility: hidden"
                                    type="text"
                                    class="form-control d-none  "
                                    id="item_id"
                                    name="item_id"
                                    value="{{$item['id'] }}">


                                <div class="form-group col-md-4">
                                    <label for="item_type_id">فئة الصنف</label>
                                    <button id="add_item_type_btn" data-toggle="modal"
                                            data-target="#modal-default-type"
                                            class="btn btn-sm btn-success">+
                                    </button>
                                    <select class="form-control select2" name="item_type_id" id="item_type_id">
                                        <option value="">اختر</option>
                                        @foreach($items_types as $item_type )
                                            <option @if($data['item_type_id'] ==  $item_type['id']) selected
                                                    @endif value="{{ $item_type['id'] }}">{{ $item_type['name'] }}</option>
                                        @endforeach
                                    </select>
                                    @error('item_type_id')
                                    <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="form-group col-md-4">
                                    <label for="model">الموديل</label>
                                    <input type="text"
                                           class="form-control"
                                           id="model"
                                           name="model"
                                           value="{{ old('model', $data['model']) }}"
                                           placeholder="ادخل الموديل">

                                    @error('model')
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


                                <div class="form-group  visually-hidden p-3 col-md-5">
                                </div>
                                <div class="form-group border border-b-2 p-3 col-md-5">
                                    {{--                                    <img id="previewImg" width="200px" class="m-3"--}}
                                    {{--                                         src="{{ asset('public/imgs') .'/'. $data['photo'] }}"/>--}}

                                    <img id="previewImg" width="200px" class="m-3"
                                         src="{{url('imgs' .'/'. $data['photo']) }}"/>
                                    <label for="photo">الصورة (اختياري) </label>
                                    <input type="file"
                                           class="form-control"
                                           id="photo"
                                           name="photo"
                                           value="{{ $data['photo'] }}"
                                           placeholder=" ادخل رقم التلفون"
                                           onchange="previewFile(this);">
                                    @error('photo')
                                    <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                </div>

                            </div>

                            <div class="row col-md-12 p-0 d-flex justify-content-center">

                                <div class="col-6">
                                    <div class="card">
                                        <div class="card-header ">
                                            <h5 class="text-center"> ربط الصنف بعميل</h5>

                                            {{--                    <div class="card-tools">--}}
                                            {{--                        <div class="input-group input-group-sm" style="width: 150px;">--}}
                                            {{--                            <input type="text" name="table_search" class="form-control float-right" placeholder="Search">--}}

                                            {{--                            <div class="input-group-append">--}}
                                            {{--                                <button type="submit" class="btn btn-default"><i class="fas fa-search"></i></button>--}}
                                            {{--                            </div>--}}
                                            {{--                        </div>--}}
                                            {{--                    </div>--}}
                                        </div>
                                        <!-- /.card-header -->
                                        <div class="card-body table-responsive p-5">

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
                                    </div>
                                    <!-- /.card-body -->
                                </div>
                                <!-- /.card -->
                            </div>
                        </div>


                        <!-- /.card-body -->
                        <div class="text-center mb-2">

                            <button type="submit" class="btn justify-content-center  text-center btn-primary">تحديث
                            </button>
                        </div>
                    </form>
                </div>

            </div>
            <!-- /.card-body -->
        </div>
        <!-- /.card -->
    </div>

    </div>


    <div class="modal fade modal_item_name" id="modal-default-name">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">اضافة اسم صنف جديد</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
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
                            <button type="submit" id="make_item_name" class="btn text-center btn-primary">تعديل
                            </button>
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
    <div class="modal fade modal_item_type" id="modal-default-type">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">اضافة اسم فئة جديد</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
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
                            <button type="submit" id="make_item_type" class="btn text-center btn-primary">انشاء
                            </button>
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
@endsection


@section('js_scripts')
    <!-- Select2 -->
    <script src="{{asset('plugins/select2/js/select2.full.min.js') }}"></script>
    {{--    my scripts--}}
    <script src="{{asset('js/add_item_name.js') }}"></script>
    <script>
        $(() => {
            $('.select2').select2({
                theme: 'bootstrap4'
            })
        })
        $('#model').focus();

        function previewFile(input) {
            var file = $("input[type=file]").get(0).files[0];

            if (file) {
                var reader = new FileReader();

                reader.onload = function () {
                    $("#previewImg").attr("src", reader.result);
                }

                reader.readAsDataURL(file);
            }
        }
    </script>
@endsection
