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
                    <h5 class="text-center"> معلومات مركز الصيانة ({{ $data['name'] }})</h5>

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
                    @if(!empty($data) )
                        <table class="table  table-bordered table-hover">

                            <tbody>
                            <tr>
                                <td width="200px">الاسم</td>
                                <td>{{ $data['name'] }}</td>
                            </tr>
                            <tr>
                                <td width="200px">العنوان</td>
                                <td>{{ $data['address'] }}</td>

                            </tr>
                            <tr>
                                <td width="200px">رقم التليفون</td>
                                @if($data['phone_num'])
                                    <td>{{ $data['phone_num'] }}</td>
                                @else
                                    <td>-</td>
                                @endif
                            </tr>
                            <tr>
                                <td width="200px">تاريخ الاضافة</td>
                                <td>
                                    {{date('Y-m-d',strtotime($data['created_at'])) }}
                                    ,
                                    {{date(' h:i  a ',strtotime($data['created_at'])) }}
                                    <br>
                                    بواسطة {{ $data['added_by']}}
                                </td>
                            </tr>
                            <tr>
                                <td width="200px">تاريخ التحديث</td>


                                @if($data['updated_at'])
                                    <td>
                                        {{date('Y-m-d',strtotime($data['updated_at'])) }}
                                        ,
                                        {{date(' h:i  a ',strtotime($data['updated_at'])) }}
                                        <br>
                                        بواسطة {{ $data['updated_by']}}
                                        <a href="{{ route('customers.edit', $data['id']) }}"
                                           class="btn-warning d-inline btn btn-sm"><i class="fa  fa-edit"
                                                                                      aria-hidden="true"></i> تعديل</a>
                                    </td>
                                @else
                                    <td>

                                        <a href="{{ route('customers.edit', $data['id']) }}"
                                           class="btn-warning d-inline btn btn-sm"><i class="fa  fa-edit"
                                                                                      aria-hidden="true"></i> تعديل</a>
                                    </td>
                                @endif
                            </tr>

                            </tbody>
                        </table>

                    @else
                        <div class="alert alert-warning "> عفوا لا توجد بيانات لعرضها</div>
                    @endif
                </div>
            </div>
            <!-- /.card-body -->
        </div>
        <!-- /.card -->
    </div>
@endsection
