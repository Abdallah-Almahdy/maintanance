@extends('layouts.app')

@section('page_title')
    الماركات
@endsection

@section('title')
    المعلومات
@endsection

@section('link')
    <a href="{{ route('items_names.index') }}">الماركات</a>
@endsection


@section('section')
    إضافة
@endsection


@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card ">
                <div class="card-header  ">
                    <h5 class="text-center"> إضافة ماركة جديدة</h5>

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

                            <div class="form-group col-md-4">
                                <label for="name">الاسم</label>
                                <input type="text"
                                       class="form-control"
                                       id="name"
                                       name="name"
                                       placeholder="ادخل الاسم">

                                @error('name')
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
