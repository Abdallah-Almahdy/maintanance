@if(isset($data))
    @foreach($data as $item)

        <div class="card">
            <div class="card-header bg-gradient-teal">
                <h3 class="text-end">المعلومات</h3>

            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                    <tr class="bg-gradient-blue">
                        <th>الفئة</th>
                        <th>الماركة</th>
                        <th>الموديل</th>
                        <th> العميل المالك</th>
                        <th>الحالة</th>
                        <th>تاريخ الحالة</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td>{{$item['type']}}</td>
                        <td>{{$item['name']}}</td>
                        <td>{{$item['model']}}</td>

                        @if($item['owner'])
                            <td>{{$item['owner']}}</td>
                        @else
                            <td>
                                <a href="{{route('items.edit', $item['id'])}}"
                                   class="btn  mr-1 btn-sm btn-success"
                                   target="_blank">

                                    تحديد المالك
                                </a>
                            </td>
                        @endif

                        @if($item['state'])
                            <td>{{$item['state']}}</td>
                        @else
                            <td>-</td>
                        @endif


                        @if($item['state_date'])
                            <td>
                                {{date('Y-m-d',strtotime($item['state_date'])) }}
                                ,
                                {{date(' h:i  a ',strtotime($item['state_date'])) }}
                                بواسطة {{ $item['added_by_transaction']}}
                            </td>
                        @else
                            <td>-</td>
                        @endif


                    </tr>

                    </tbody>

                </table>
                <div class="mt-3 ">

                    <div class="item_info_btn align-items-center justify-center d-flex">

                        <p>
                            تفاصيل الصنف:
                            <button type="button" class="btn  mr-1 btn-info" data-toggle="modal"
                                    data-target="#modal-item-lg">
                                <i class="fa fa-eye"
                                   aria-hidden="true"></i>
                            </button>
                        </p>
                        @if( !empty(($owner_id)) )

                            <p>
                                تفاصيل العميل:
                                <button type="button" class="btn  mr-1 btn-info" data-toggle="modal"
                                        data-target="#modal-customer-lg">
                                    <i class="fa fa-eye"
                                       aria-hidden="true"></i>
                                </button>
                            </p>
                        @endif
                        <p>
                            اخر حركات الصنف:
                            <button type="button" class="btn  mr-1 btn-info" data-toggle="modal"
                                    data-target="#modal-transaction-lg">
                                <i class="fa fa-eye"
                                   aria-hidden="true"></i>
                            </button>
                        </p>

                    </div>
                </div>
            </div>
            <!-- /.card-body -->
        </div>
        <!-- /.card -->
        {{--         موديل معلومات الصنف--}}
        <div class="modal fade" id="modal-item-lg">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">تفاصيل اضافية للصنف</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12">
                                <div class="card ">
                                    <div class="card-header  ">
                                        <h5 class="text-center"> معلومات الصنف ({{ $item['name'] }})</h5>

                                    </div>
                                    <!-- /.card-header -->
                                    <div class="card-body table-responsive p-0">
                                        @if(!empty($item) )
                                            <table class="table  table-bordered table-hover">

                                                <tbody>
                                                <tr>
                                                    <td width="200px">الاسم</td>
                                                    <td>{{ $item['name'] }}</td>
                                                </tr>
                                                <tr>
                                                    <td width="200px">الفئة</td>
                                                    <td>{{ $item['type'] }}</td>

                                                </tr>
                                                <tr>
                                                    <td width="200px">الكود</td>
                                                    <td>{{ $item['code'] }}</td>

                                                </tr>
                                                <tr>
                                                    <td width="200px">الموديل</td>
                                                    <td>{{ $item['model'] }}</td>

                                                </tr>
                                                <tr>
                                                    <td width="200px">السيريال</td>
                                                    <td>{{ $item['serial'] }}</td>

                                                </tr>
                                                <tr>
                                                    <td width="200px">حالة التفعيل</td>
                                                    @if($item['active'] == 1)
                                                        <td>مفعل</td>
                                                    @elseif($item['active'] == 0)
                                                        <td>معطل</td>
                                                    @else
                                                        <td>-</td>
                                                    @endif
                                                </tr>
                                                <tr>
                                                    <td width="200px">الصورة</td>
                                                    @if($item['photo'] )
                                                        <td><img id="" width="200px" class="m-3"
                                                                 src="{{url('imgs' .'/'. $item['photo']) }}"/></td>
                                                    @else
                                                        <td>-</td>
                                                    @endif
                                                </tr>
                                                <tr>
                                                    <td width="200px">تاريخ الاضافة</td>
                                                    <td>
                                                        {{date('Y-m-d',strtotime($item['created_at'])) }}
                                                        ,
                                                        {{date(' h:i  a ',strtotime($item['created_at'])) }}
                                                        <br>
                                                        بواسطة {{ $item['added_by_item']}}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td width="200px">تاريخ التحديث</td>


                                                    @if($item['updated_at'])
                                                        <td>
                                                            {{date('Y-m-d',strtotime($item['updated_at'])) }}
                                                            ,
                                                            {{date(' h:i  a ',strtotime($item['updated_at'])) }}
                                                            <br>
                                                            بواسطة {{ $item['updated_by']}}

                                                        </td>
                                                    @else
                                                        <td>

                                                            <a href="{{ route('items.edit', $item['id']) }}"
                                                               target="_blank"
                                                               class="btn-warning d-inline btn btn-sm"><i
                                                                    class="fa  fa-edit"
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

                    </div>
                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-danger" data-dismiss="modal">اغلاق</button>

                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        {{--         موديل معلومات المالك\العميل--}}
        <div class="modal fade" id="modal-customer-lg">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">تفاصيل اضافية للعميل</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12">
                                <div class="card ">
                                    <div class="card-header  ">
                                        @if( !empty(($owner_id)) )

                                            @foreach($owner_data as $data_of_owner) @endforeach
                                            <h5 class="text-center"> معلومات العميل ({{ $data_of_owner['name'] }})</h5>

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
                                        <table class="table  table-bordered table-hover">

                                            <tbody>
                                            <tr>
                                                <td width="200px">الاسم</td>
                                                <td>{{ $data_of_owner['name'] }}</td>
                                            </tr>
                                            <tr>
                                                <td width="200px">العنوان</td>
                                                <td>{{ $data_of_owner['address'] }}</td>

                                            </tr>
                                            <tr>
                                                <td width="200px">رقم التليفون</td>
                                                @if($data_of_owner['phone_num'])
                                                    <td>{{ $data_of_owner['phone_num'] }}</td>
                                                @else
                                                    <td>-</td>
                                                @endif
                                            </tr>
                                            <tr>
                                                <td width="200px">تاريخ الاضافة</td>
                                                <td>
                                                    {{date('Y-m-d',strtotime($data_of_owner['created_at'])) }}
                                                    ,
                                                    {{date(' h:i  a ',strtotime($data_of_owner['created_at'])) }}
                                                    <br>
                                                    بواسطة {{ $data_of_owner['added_by']}}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td width="200px">تاريخ التحديث</td>


                                                @if($data_of_owner['updated_at'])
                                                    <td>
                                                        {{date('Y-m-d',strtotime($data_of_owner['updated_at'])) }}
                                                        ,
                                                        {{date(' h:i  a ',strtotime($data_of_owner['updated_at'])) }}
                                                        <br>
                                                        بواسطة {{ $data_of_owner['updated_by']}}
                                                        <a href="{{ route('customers.edit', $data_of_owner['id']) }}"
                                                           class="btn-warning d-inline btn btn-sm"><i
                                                                class="fa  fa-edit"
                                                                aria-hidden="true"></i> تعديل</a>
                                                    </td>
                                                @else
                                                    <td>

                                                        <a href="{{ route('customers.edit', $data_of_owner['id']) }}"
                                                           target="_blank"
                                                           class="btn-warning d-inline btn btn-sm"><i
                                                                class="fa  fa-edit"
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

                    </div>
                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-danger" data-dismiss="modal">اغلاق</button>

                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        {{--         موديل اخر حركات للصنف--}}
        <div class="modal fade" id="modal-transaction-lg">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">اخر حركات للصنف</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12">
                                <div class="card ">
                                    <div class="card-header  ">
                                        @if(!empty($transactions) && count($transactions) > 0)
                                            <div class="card-body table-responsive p-0">

                                                <table class="table table-hover table-bordered">
                                                    <thead class="bg-gradient-info">
                                                    <tr>
                                                        <th>مسلسل</th>
                                                        <th>نوع الحركة</th>
                                                        <th>اسم الحركة</th>
                                                        <th> الصنف</th>
                                                        <th> مركز الصيانة</th>
                                                        <th>اسم العميل</th>
                                                        <th>خيارات</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    @php
                                                        $i = 1;
                                                    @endphp
                                                    @foreach($transactions as $transaction)

                                                        <tr>
                                                            <td>{{$i}}</td>
                                                            <td>{{ $transaction['name'] }}</td>
                                                            <td>{{ $transaction['type'] }}</td>
                                                            <td>{{ $transaction['serial'] }}</td>
                                                            @if($transaction['maintenance_center_name'])
                                                                <td>{{ $transaction['maintenance_center_name']  }}</td>
                                                            @else
                                                                <td>-</td>
                                                            @endif
                                                            @if($transaction['customer_name'])
                                                                <td>{{ $transaction['customer_name']  }}</td>
                                                            @else
                                                                <td>-</td>
                                                            @endif


                                                            <td>
                                                                <a href="{{ route('transactions.info', $transaction['id']) }}"
                                                                   target="_blank"
                                                                   type="button"
                                                                   id="getTransactionInfo"
                                                                   class="btn btn-default btn-sm btn-warning b">

                                                                    <i class="fa fa-eye" style="color: navy"
                                                                       aria-hidden="true"></i>
                                                                    عرض التفاصيل
                                                                </a>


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

                                <!-- /.card-body -->
                            </div>
                            <!-- /.card -->
                        </div>

                    </div>
                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-danger" data-dismiss="modal">اغلاق</button>

                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>

    @endforeach
@endif
