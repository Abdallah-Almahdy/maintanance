@extends('layouts.app')

@section('page_title')
    فئات الاصناف
@endsection

@section('title')
    المعلومات
@endsection

@section('link')
    <a href="{{ route('items_types.index') }}">فئات الاصناف</a>
@endsection
@section('section')
    تعديل
@endsection


@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card ">
                <div class="card-header  ">
                    <h5 class="text-center"> تعديل فئة الصنف ({{ $data['name'] }})</h5>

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
                          action="{{ route('items_types.update', $data['id']) }}">
                        @csrf
                        @method('PUT')
                        <div class="row col-md-12">

                            <div class="form-group col-md-4">
                                <label for="name">الاسم</label>
                                <input type="text"
                                       class="form-control"
                                       id="name"
                                       name="name"
                                       value="{{ $data['name'] }}"
                                       placeholder="ادخل الاسم">

                                @error('name')
                                <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-group col-md-4">
                                <label for="active">حالة التفعيل</label>
                                <select class="form-control" name="active" id="active">
                                    <option @if($data['active'] === 1) selected @endif value="1">مفعل</option>
                                    <option @if($data['active'] === 0) selected @endif  value="0">معطل</option>
                                </select>


                                @error('active')
                                <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>

                        <!-- /.card-body -->
                        <div class="text-center mb-2">

                            <button type="submit" class="btn justify-content-center  text-center btn-primary">تعديل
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
