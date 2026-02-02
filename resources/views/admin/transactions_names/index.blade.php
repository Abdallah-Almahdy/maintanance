@extends('layouts.app')


@section('page_title')
    اسماء الحركات
@endsection

@section('title')
    المعلومات
@endsection


@section('link')
    <a href="{{ route('maintenance_center.index') }}">اسماء الحركات</a>
@endsection

@section('section')
    عرض
@endsection


@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card ">
                <div class="card-header  ">
                    <h5 class="text-center">جدول اسماء الحركات</h5>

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
                @if(!empty($data) && count($data) > 0)
                    <div class="card-body table-responsive p-0">

                        <table class="table table-hover table-bordered">
                            <thead class="bg-gradient-info">
                            <tr>
                                <th>كود الحركة</th>
                                <th>اسم الحركة</th>
                                <th>حالة التعفيل</th>
                            </tr>
                            </thead>
                            <tbody>

                            @foreach($data as $info)

                                <tr>
                                    <td>{{$info['id']}}</td>
                                    <td>{{ $info['name'] }}</td>
                                    <td> @if($info['active'] === 1)
                                            مفعلة
                                        @elseif($info['active'] === 0)
                                            غير مفعلة
                                        @else
                                            غير معروف
                                        @endif</td>


                                </tr>

                            @endforeach

                            </tbody>
                        </table>

                    </div>
                @else
                    <div class="alert alert-warning "> عفوا لا توجد بيانات لعرضها</div>
                @endif
                <!-- /.card-body -->
            </div>
            <!-- /.card -->
        </div>
    </div>
@endsection
