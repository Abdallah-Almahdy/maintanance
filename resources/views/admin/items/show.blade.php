@extends('layouts.app')

@section('page_title')
    ({{ $data['name'] }}) معلومات الصنف
@endsection

@section('title')
    الاصناف
@endsection

@section('link')
    <a href="{{ route('items.index') }}">الاصناف </a>
@endsection

@section('section')
    عرض
@endsection


@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card ">
                <div class="card-header  ">
                    <h5 class="text-center"> معلومات الصنف ({{ $data['name'] }})</h5>

                    {{--                    <div class="card-tools"> --}}
                    {{--                        <div class="input-group input-group-sm" style="width: 150px;"> --}}
                    {{--                            <input type="text" name="table_search" class="form-control float-right" placeholder="Search"> --}}

                    {{--                            <div class="input-group-append"> --}}
                    {{--                                <button type="submit" class="btn btn-default"><i class="fas fa-search"></i></button> --}}
                    {{--                            </div> --}}
                    {{--                        </div> --}}
                    {{--                    </div> --}}
                </div>
                <!-- /.card-header -->
                <div class="card-body table-responsive p-0">
                    @if (!empty($data))
                        <table class="table  table-bordered table-hover">

                            <tbody>
                                <tr>
                                    <td width="200px">الاسم</td>
                                    <td>{{ $data['name'] }}</td>
                                </tr>
                                <tr>
                                    <td width="200px">الفئة</td>
                                    <td>{{ $data['type'] }}</td>

                                </tr>
                                <tr>
                                    <td width="200px">الكود</td>
                                    <td>{{ $data['code'] }}</td>

                                </tr>
                                <tr>
                                    <td width="200px">الموديل</td>
                                    <td>{{ $data['model'] }}</td>

                                </tr>
                                <tr>
                                    <td width="200px">السيريال</td>
                                    <td>{{ $data['serial'] }}</td>

                                </tr>
                                <tr>
                                    <td width="200px">حالة التفعيل</td>
                                    @if ($data['active'] == 1)
                                        <td>مفعل</td>
                                    @elseif($data['active'] == 0)
                                        <td>معطل</td>
                                    @else
                                        <td>-</td>
                                    @endif
                                </tr>
                                <tr>
                                    <td width="200px">اخر حركة للصنف</td>
                                    <td>{{ $data['last_transaction_name'] ?? 'الصنف ليس لة حركة' }}</td>

                                </tr>
                                <tr>
                                    <td width="200px">الصورة</td>
                                    @if ($data['photo'])
                                        <td><img id="" width="200px" class="m-3"
                                                src="{{ url('imgs' . '/' . $data['photo']) }}" /></td>
                                    @else
                                        <td>-</td>
                                    @endif
                                </tr>
                                <tr>
                                    <td width="200px">المالك</td>
                                    <td>{{ $data['owner_name'] ?? 'الصنف ليس له مالك' }}
                                        ({{ $data['owner_id'] ?? null }}) </td>

                                </tr>
                                <tr>
                                    <td width="200px">تاريخ الاضافة</td>
                                    <td>
                                        {{ date('Y-m-d', strtotime($data['created_at'])) }}
                                        ,
                                        {{ date(' h:i  a ', strtotime($data['created_at'])) }}
                                        <br>
                                        بواسطة {{ $data['added_by'] }}
                                    </td>
                                </tr>
                                <tr>
                                    <td width="200px">تاريخ التحديث</td>


                                    @if ($data['updated_at'])
                                        <td>
                                            {{ date('Y-m-d', strtotime($data['updated_at'])) }}
                                            ,
                                            {{ date(' h:i  a ', strtotime($data['updated_at'])) }}
                                            <br>
                                            بواسطة {{ $data['updated_by'] }}
                                            <a href="{{ route('items.edit', $data['id']) }}"
                                                class="btn-warning d-inline btn btn-sm"><i class="fa  fa-edit"
                                                    aria-hidden="true"></i> تعديل</a>
                                        </td>
                                    @else
                                        <td>

                                            <a href="{{ route('items.edit', $data['id']) }}"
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
