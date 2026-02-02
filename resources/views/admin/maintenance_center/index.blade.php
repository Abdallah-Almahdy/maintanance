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
    عرض
@endsection


@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card ">
                <div class="card-header  ">
                    <h5 class="card-title">جدول مركز صيانة</h5>
                    <a href="{{ route('maintenance_center.create') }}" class="btn btn-sm btn-success"> اضافة</a>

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
                                <th>مسلسل</th>
                                <th>اسم المركز</th>
                                <th>العنوان</th>
                                <th>رقم التلفون</th>
                                <th>حالة التعفيل</th>
                                {{--                                <th>تاريخ الاضافة</th>--}}
                                {{--                                <th>تاريخ التحديث</th>--}}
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
                                    <td>{{ $info['address'] }}</td>
                                    <td>
                                        @if($info['phone_num'])
                                            {{ $info['phone_num'] }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td> @if($info['active'] === 1)
                                            مفعل
                                        @elseif($info['active'] === 0)
                                            غير مفعل
                                        @else
                                            غير معروف
                                        @endif</td>


                                    {{--                                    <td>--}}
                                    {{--                                        {{date('Y-m-d',strtotime($info['created_at'])) }}--}}
                                    {{--                                        <br>--}}
                                    {{--                                        {{date(' h:i  a ',strtotime($info['created_at'])) }}--}}
                                    {{--                                    </td>--}}
                                    {{--                                    @if( !empty($info['updated_at']))--}}
                                    {{--                                        <td>--}}

                                    {{--                                            {{date('Y-m-d',strtotime($info['updated_at'])) }}--}}
                                    {{--                                            <br>--}}
                                    {{--                                            {{date(' h:i  a ',strtotime($info['updated_at'])) }}--}}
                                    {{--                                        </td>--}}
                                    {{--                                    @else--}}
                                    {{--                                        <td>--}}
                                    {{--                                            ---}}
                                    {{--                                        </td>--}}
                                    {{--                                    @endif--}}
                                    <td>
                                        <form method="POST" class="d-inline"
                                              action="{{ route('maintenance_center.destroy',$info['id']) }}">
                                            @method('DELETE')
                                            @csrf
                                            <button id="delete"
                                                    class="btn-danger     are_you_sure btn btn-sm">
                                                <i class="fa fa-trash" aria-hidden="true"></i> حذف
                                            </button>
                                        </form>
                                        <a href="{{ route('maintenance_center.edit', $info['id']) }}"
                                           class="btn-warning d-inline btn btn-sm"><i class="fa  fa-edit"
                                                                                      aria-hidden="true"></i> تعديل</a>
                                        <a href="{{ route('maintenance_center.show', $info['id']) }}"
                                           class="btn-info d-inline btn btn-sm"><i class="fa fa-eye"
                                                                                   aria-hidden="true"></i> عرض</a>

                                    </td>
                                </tr>
                                @php
                                    $i++;
                                @endphp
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

@section('js_scripts')
    <!-- SweetAlert2 -->
    <script src="{{asset('plugins/sweetalert2/sweetalert2.min.js') }}"></script>
    <script src="{{asset('plugins/toastr/toastr.min.js') }}"></script>
    <script src="{{asset('js/customer.js') }}"></script>
    <!-- Toastr -->
    <script !src="">
        $(document).ready(function () {
            $('.are_you_sure').click(function (e) {
                alert('هل انت متأكد؟');
            });
        });

    </script>
@endsection
