@extends('layouts.app')


@section('page_title')
    العملاء
@endsection

@section('title')
    المعلومات
@endsection


@section('link')
    <a href="{{ route('customers.index') }}">العملاء</a>
@endsection
@section('css_scripts')
    <!-- Select2 -->
    <link rel="stylesheet" href=" {{asset('plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }} ">
    <link rel="stylesheet" href=" {{asset('plugins/select2/css/select2.min.css') }} ">

@endsection
@section('section')
    عرض
@endsection


@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card ">
                <div class="card-header  ">
                    <h5 class="card-title">جدول العملاء</h5>
                    <div class="card-tools pr-4 d-flex justify-content-between">
                        <a href="{{ route('customers.create') }}" class="btn btn-sm btn-success ml-3"> اضافة</a>

                        <select class="form-control select2" name="customer"
                                id="customer">
                            <option value=""> بحث باسم العميل</option>
                            @foreach($customeres as $customer )
                                <option
                                    @if($customer['idTwo'] ==  $customer['id']) selected
                                    @endif
                                    value="{{ $customer['id'] }}">{{ $customer['name'] }}</option>
                            @endforeach
                        </select>
                        </select>
                        @error('customer')
                        <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    <input type="hidden" id="token_search" value="{{ csrf_token() }}">
                    <input type="hidden" id="customer_search_url"
                           value="{{ route('customers_search') }}">
                    <input type="hidden" id="customer_reload_url"
                           value="{{ route('customers_reload') }}">
                </div>
                <!-- /.card-header -->
                <div class="item_search_div">

                    @if(!empty($data) && count($data) > 0)
                        <div class="card-body table-responsive p-0">

                            <table class="table table-hover table-bordered">
                                <thead class="bg-gradient-info">
                                <tr>
                                    <th>مسلسل</th>
                                    <th>اسم العميل</th>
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
                                                  action="{{ route('customers.destroy',$info['id']) }}">
                                                @method('DELETE')
                                                @csrf
                                                <button id="delete"
                                                        class="btn-danger     are_you_sure btn btn-sm">
                                                    <i class="fa fa-trash" aria-hidden="true"></i> حذف
                                                </button>
                                            </form>
                                            <a href="{{ route('customers.edit', $info['id']) }}"
                                               class="btn-warning d-inline btn btn-sm"><i class="fa  fa-edit"
                                                                                          aria-hidden="true"></i> تعديل</a>
                                            <a href="{{ route('customers.show', $info['id']) }}"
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

                            <div class="d-flex mt-3">

                                {{ $data->links() }}
                            </div>

                        </div>
                    @else
                        <div class="alert alert-warning "> عفوا لا توجد بيانات لعرضها</div>
                    @endif
                    <!-- /.card-body -->
                </div>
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
    {{--my scripts--}}
    {{-- // item search script--}}
    <script src="{{asset('js/customer_search.js') }}"></script>
    <script !src="">
        $(document).ready(function () {
            $('.are_you_sure').click(function (e) {
                alert('هل انت متأكد؟');
            });
        });

    </script>
@endsection
