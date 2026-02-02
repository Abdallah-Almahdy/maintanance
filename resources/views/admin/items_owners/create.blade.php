@extends('layouts.app')

@section('page_title')
    مالك الصنف
@endsection

@section('title')
    المعلومات
@endsection

@section('link')
    <a href="{{ route('items_owners.index') }}">مالك الصنف</a>
@endsection


@section('css_scripts')
    <!-- Select2 -->
    <link rel="stylesheet" href=" {{asset('plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }} ">
    <link rel="stylesheet" href=" {{asset('plugins/select2/css/select2.min.css') }} ">

@endsection


@section('section')
    إضافة
@endsection


@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card ">
                <div class="card-header  ">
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
                <div class="card-body table-responsive p-0">
                    <form role="form"
                          method="POST"
                          action="{{ route('items_names.store') }}">
                        @csrf
                        <div class="row items_names_div  col-md-12">

                            <div class="form-group item_type_select col-md-4">
                                <label for="customer_id">العميل</label>

                                <select class="form-control select2" name="customer_id" id="customer_id">
                                    <option value="">اختر</option>
                                    @foreach($customers as $customer )
                                        <option value="{{ $customer['id'] }}">{{ $customer['name'] }}</option>
                                    @endforeach
                                </select>
                                @error('customer_id')
                                <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>


                            <div class="form-group col-md-4">
                                <label for="item_name_id">الصنف
                                   
                                    </button>
                                </label>
                                <select class="form-control select2" name="item_name_id" id="item_name_id">
                                    <option value="" selected>اختر</option>

                                    @foreach($items as $item)
                                        <option
                                            value="{{ $item['id'] }}">{{ $item['serial'] }}</option>
                                    @endforeach
                                </select>
                                @error('item_name_id')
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

                        </div>

                        <!-- /.card-body -->
                        <div class="text-center mb-2">

                            <button type="submit" class="btn justify-content-center  text-center btn-primary">انشاء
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

    <script>
        $(() => {
            $('.select2').select2({
                theme: 'bootstrap4'
            })
        })
    </script>
@endsection
