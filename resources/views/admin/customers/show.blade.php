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

@section('section')
    عرض
@endsection


@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card ">
                <div class="card-header  ">
                    <h5 class="text-center"> معلومات العميل ({{ $data['customer_name'] }})</h5>

                </div>
                <!-- /.card-header -->
                <div class="card-body table-responsive p-0">
                    @if (!empty($data))
                        <table class="table  table-bordered table-hover">

                            <tbody>
                                <tr>
                                    <td width="200px">الاسم</td>
                                    <td>{{ $data['customer_name'] }}</td>
                                </tr>
                                <tr>
                                    <td width="200px">الكود</td>
                                    <td>{{ $data['id'] }}</td>

                                </tr>
                                <tr>
                                    <td width="200px">العنوان</td>
                                    <td>{{ $data['address'] ?? '-' }}</td>

                                </tr>

                                <tr>
                                    <td width="200px">رقم التليفون</td>
                                    @if ($data['phone_num'])
                                        <td>{{ $data['phone_num'] }}</td>
                                    @else
                                        <td>-</td>
                                    @endif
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
            <div class="card ">
                <div class="card-header  ">
                    <h5 class="text-center"> الأصناف </h5>

                </div>
                <!-- /.card-header -->
                @if (!empty($items) && count($items) > 0)
                    <div class="p-0 card-body table-responsive">

                        <table class="table table-hover table-bordered">
                            <thead class="bg-gradient-info">
                                <tr>
                                    <th>مسلسل</th>
                                    <th>الماركة</th>
                                    <th>فئة الصنف</th>
                                    <th>الموديل</th>
                                    <th>السيريال</th>
                                    <th>حالة التعفيل</th>

                                    <th>خيارات</th>
                                    <th> طباعة</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $i = 1;
                                @endphp
                                @foreach ($items as $info)
                                    <tr>
                                        <td>{{ $i }}</td>
                                        <td>{{ $info['name'] }}</td>
                                        <td>{{ $info['type'] }}</td>
                                        <td>{{ $info['model'] }}</td>
                                        <td>{{ $info['serial'] }}</td>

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


                    </div>
                @else
                    <div class="alert alert-warning "> لا يوجد أصناف لهذا العميل </div>
                @endif

            </div>



            <div class="card ">
                <div class="card-header  ">
                    <h5 class="text-center"> الحركات </h5>

                </div>
                <!-- /.card-header -->
                @if (!empty($transactions) && count($transactions) > 0)
                    <div class="card-body table-responsive p-0">

                        <table class="table table-hover table-bordered">
                            <thead class="bg-gradient-info">
                                <tr>
                                    <th>مسلسل</th>
                                    <th>نوع الحركة</th>
                                    <th>اسم الحركة</th>
                                    <th> الصنف</th>
                                    <th> ماركة الصنف</th>
                                    <th> موديل الصنف</th>
                                    <th> مركز الصيانة</th>
                                    <th>اسم العميل</th>
                                    <th>خيارات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $i = 1;
                                @endphp
                                @foreach ($transactions as $info)
                                    <tr>
                                        <td>{{ $i }}</td>
                                        <td>{{ $info['transaction_name'] }}</td>
                                        <td>{{ $info['type'] }}</td>
                                        <td>{{ $info['serial'] }}</td>
                                        <td>{{ $info['item_name'] }}</td>
                                        <td>{{ $info['model'] }}</td>
                                        @if ($info['maintenance_center_name'])
                                            <td>{{ $info['maintenance_center_name'] }}</td>
                                        @else
                                            <td>-</td>
                                        @endif
                                        @if ($info['customer_name'])
                                            <td>{{ $info['customer_name'] }}</td>
                                        @else
                                            <td>-</td>
                                        @endif


                                        <td>
                                            <a href="{{ route('transactions.info', $info['id']) }}" target="_blank"
                                                type="button" id="getTransactionInfo"
                                                class="btn btn-default btn-sm btn-warning b">

                                                <i class="fa fa-eye" style="color: navy" aria-hidden="true"></i>
                                                عرض التفاصيل
                                            </a>

                                            @if ($info['transaction_name'] == 2)
                                                <a type="button" class="btn btn-default btn-sm btn-success b"
                                                    target="_blank"
                                                    href="{{ route('printTransactionsWina4', $info['id']) }}"> طباعة
                                                    الفاتورة</a>
                                            @endif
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

            </div>

        </div>
        <!-- /.card -->
    </div>
@endsection
