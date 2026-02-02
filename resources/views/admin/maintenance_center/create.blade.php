@extends('layouts.app')


@section('page_title')
    مراكز الصيانة
@endsection

@section('title')
    المعلومات
@endsection


@section('link')
    <a href="{{ route('maintenance_center.index') }}">مراكز الصيانة</a>
@endsection

@section('section')
    إضافة
@endsection


@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card ">
                <div class="card-header  ">
                    <h5 class="text-center"> إضافة مراكز صيانة</h5>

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
                          action="{{ route('maintenance_center.store') }}">
                        @csrf
                        <div class="row col-md-12">

                            <div class="form-group col-md-4">
                                <label for="name">الاسم</label>
                                <input type="name"
                                       class="form-control"
                                       id="name"
                                       name="name"
                                       placeholder="ادخل الاسم">

                                @error('name')
                                <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-group col-md-4">
                                <label for="address">العنوان</label>
                                <input type="text"
                                       class="form-control"
                                       id="address"
                                       name="address"
                                       placeholder="ادخل العنوان">

                                @error('address')
                                <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-group col-md-4">
                                <label for="phone_num">رقم التلفون</label>
                                <input type="text"
                                       class="form-control"
                                       id="phone_num"
                                       name="phone_num"
                                       oninput="this.value=value.replace(/[^0-9]/g,'')"
                                       placeholder=" ادخل رقم التلفون">

                                @error('phone_num')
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
