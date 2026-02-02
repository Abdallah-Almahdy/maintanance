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

@section('section')
    عرض
@endsection


@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card ">
                <div class="card-header  ">
                    <h5 class="card-title">جدول مالك الصنف</h5>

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
                                <th>اسم العميل</th>
                                <th>ماركة الصنف</th>
                                <th>موديل الصنف</th>
                                <th>حالة تفعيل الصنف</th>
                                <th>تاريخ الاضافة</th>
                                <th>تاريخ التحديث</th>
                            </tr>
                            </thead>
                            <tbody>
                            @php
                                $i = 1;
                            @endphp
                            @foreach($data as $info)

                                <tr>
                                    <td>{{$i}}</td>
                                    <td>{{ $info['customer_name'] }}</td>
                                    <td>{{ $info['item_name'] }}</td>
                                    <td>{{ $info['item_model'] }}</td>
                                    <td> @if($info['item_active'] === 1)
                                            مفعل
                                        @elseif($info['item_active'] === 0)
                                            غير مفعل
                                        @else
                                            غير معروف
                                        @endif</td>
                                    <td>
                                        {{date('Y-m-d',strtotime($info['created_at'])) }}
                                        <br>
                                        {{date(' h:i  a ',strtotime($info['created_at'])) }}
                                    </td>
                                    @if( !empty($info['updated_at']))
                                        <td>

                                            {{date('Y-m-d',strtotime($info['updated_at'])) }}
                                            <br>
                                            {{date(' h:i  a ',strtotime($info['updated_at'])) }}
                                        </td>
                                    @else
                                        <td>
                                            -
                                        </td>
                                    @endif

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
