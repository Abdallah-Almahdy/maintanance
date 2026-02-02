@extends('layouts.app')

@section('page_title')
    الاصناف
@endsection

@section('title')
    الاصناف
@endsection

@section('link')
    <a href="{{ route('items.index') }}">
        الاصناف </a>
@endsection
@section('css_scripts')
    <!-- Select2 -->
    <link rel="stylesheet" href=" {{ asset('plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }} ">
    <link rel="stylesheet" href=" {{ asset('plugins/select2/css/select2.min.css') }} ">
@endsection

@section('section')
    عرض
@endsection


@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card ">

                <div class="card-header">
                    <h5 class="card-title">جدول الاصناف</h5>
                    <a href="{{ route('items.create') }}" class="float-left btn btn-sm btn-success"> اضافة</a>
                    {{-- serach --}}
                    <div class="ml-4 card-tools d-flex justify-content-around ">

                        <input type="text" name="item_search" id="item_search" class="ml-3 form-control"
                            placeholder=" بحث بالسيريال" />


                        {{-- @dd($items_names) --}}
                        <div style="width: 100%;" class="ml-3 form-group ">
                            <select class="form-control select2" name="item_name" id="item_name">
                                <option value=""> بحث باسم الماركة</option>
                                @foreach ($items_names as $item_name)
                                    <option value="{{ $item_name['id'] }}">{{ $item_name['name'] }}</option>
                                @endforeach
                            </select>
                            @error('item_name')
                                <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>


                        <div style="width: 100%;" class="ml-3 form-group ">

                            <select class="form-control select2" name="customer_id" id="customer_id">
                                <option value=""> بحث باسم العميل</option>
                                @foreach ($customers as $customer)
                                    <option value="{{ $customer['id'] }}">{{ $customer['name'] }}</option>
                                @endforeach
                            </select>
                            @error('customer_id')
                                <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>


                    </div>
                    <input type="hidden" id="token_search" value="{{ csrf_token() }}">
                    <input type="hidden" id="item_search_url" value="{{ route('item_search') }}">
                    <input type="hidden" id="index_reload_url" value="{{ route('index_reload') }}">

                </div>
                <!-- /.card-header -->
                <div class="item_search_div">

                    @if (!empty($data) && count($data) > 0)
                        <div class="p-0 card-body table-responsive">

                            <table class="table table-hover table-bordered">
                                <thead class="bg-gradient-info">
                                    <tr>
                                        <th>مسلسل</th>
                                        <th>الماركة</th>
                                        <th>فئة الصنف</th>
                                        <th>الموديل</th>
                                        <th>السيريال</th>
                                        <th colspan='2'> اسم العميل وكوده</th>
                                        <th>حالة التعفيل</th>

                                        <th>خيارات</th>
                                        <th> طباعة</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $i = 1;
                                    @endphp
                                    @foreach ($data as $info)
                                        <tr>
                                            <td>{{ $i }}</td>
                                            <td>{{ $info['name'] }}</td>
                                            <td>{{ $info['type'] }}</td>
                                            <td>{{ $info['model'] }}</td>
                                            <td>{{ $info['serial'] }}</td>
                                            @if ($info['customer_name'])
                                                <td>
                                                    {{ $info['customer_name'] }}
                                                </td>
                                                <td>

                                                    ({{ $info['customer_id'] }})
                                                </td>
                                            @else
                                                <td>لا يوجد مالك للصنف</td>
                                            @endif
                                            <td>
                                                @if ($info['active'] === 1)
                                                    <div class="d-flex justify-content-center mt-3 align-items-center">

                                                        <div style="width: 20px; height: 20px;"
                                                            class="bg-success align-self-center rounded-circle "></div>
                                                    </div>
                                                @elseif($info['active'] === 0)
                                                    <div class="d-flex justify-content-center mt-3 align-items-center">

                                                        <div style="width: 20px; height: 20px;"
                                                            class="bg-danger align-self-center rounded-circle "></div>
                                                    </div>
                                                @else
                                                    غير معروف
                                                @endif
                                            </td>


                                            <td>
                                                <form method="POST" class="d-inline"
                                                    action="{{ route('items.destroy', $info['id']) }}">
                                                    @method('DELETE')
                                                    @csrf
                                                    <button id="delete" class="btn-danger are_you_sure btn btn-sm">
                                                        <i class="fa fa-trash" aria-hidden="true"></i>حذف
                                                    </button>
                                                </form>
                                                <br>
                                                <a href="{{ route('items.edit', $info['id']) }}"
                                                    class="btn-warning d-inline btn btn-sm"><i class="fa fa-edit"
                                                        aria-hidden="true"></i> تعديل</a>

                                                <a href="{{ route('items.show', $info['id']) }}"
                                                    class="btn-info d-inline btn btn-sm"><i class="fa fa-eye"
                                                        aria-hidden="true"></i>عرض</a>
                                            </td>

                                            <td>
                                                <a href="{{ route('printItemaBarcode', $info['id']) }}"
                                                    class=" btn-primary d-inline btn btn-sm"><i class="fa fa-print"
                                                        aria-hidden="true"></i> سيريال</a>

                                                <a href="{{ route('printItemCard', $info['id']) }}"
                                                    class="btn-primary d-inline btn btn-sm"><i class="fa fa-print"
                                                        aria-hidden="true"></i>كارت حركة </a>

                                            </td>
                                        </tr>
                                        @php
                                            $i++;
                                        @endphp
                                    @endforeach

                                </tbody>
                            </table>

                            <div class="mt-3 d-flex">

                                {{ $data->links() }}
                            </div>
                        </div>
                    @else
                        <div class="alert alert-warning "> عفوا لا توجد بيانات لعرضها</div>
                    @endif
                </div>

                <!-- /.card-body -->
            </div>
            <!-- /.card -->
        </div>
    </div>
@endsection


@section('js_scripts')
    <!-- Select2 -->
    <script src="{{ asset('plugins/select2/js/select2.full.min.js') }}"></script>
    <script>
        $(() => {
            $('.select2').select2({
                theme: 'bootstrap4'
            })
        })
    </script>
    {{-- my scripts --}}
    {{-- // item search script --}}
    <script src="{{ asset('js/item_search.js') }}"></script>
@endsection
