@if(!empty($data) && count($data) > 0)
    <div class="card-body table-responsive p-0">
        <table class="table table-hover table-bordered">
            <thead class="bg-gradient-info">
            <tr>
                <th>مسلسل</th>
                <th>الماركة</th>
                <th>فئة الصنف</th>
                <th>الموديل</th>
                <th>السيريال</th>
                <th>اسم العميل</th>
                <th>حالة التعفيل</th>

                <th>خيارات</th>
            </tr>
            </thead>
            <tbody>


            @foreach($data as $info)
                @if($info->active && $info->id)
                    <tr>
                        <td>{{$loop->iteration}}</td>
                        <td>{{ $info->name }}</td>
                        <td>{{ $info->type }}</td>
                        <td>{{ $info->model }}</td>
                        <td>{{ $info->serial }}</td>


                        @if($info->customer_name)
                            <td>{{ $info->customer_name }}</td>
                        @else
                            <td>-</td>
                        @endif


                        <td> @if($info->active === 1)
                                مفعل
                            @elseif($info->active === 0)
                                غير مفعل
                            @else
                                غير معروف
                            @endif</td>

                        @if($info->item_id)
                            <td>
                                <form method="POST" class="d-inline"
                                      action="{{ route('items.destroy',$info->item_id) }}">
                                    @method('DELETE')
                                    @csrf
                                    <button id="delete"
                                            class="btn-danger   are_you_sure btn btn-sm">
                                        <i class="fa fa-trash" aria-hidden="true"></i> حذف
                                    </button>
                                </form>
                                <a href="{{ route('items.edit', $info->item_id) }}"
                                   class="btn-warning d-inline btn btn-sm"><i class="fa  fa-edit"
                                                                              aria-hidden="true"></i> تعديل</a>
                                <br>
                                <br>
                                <a href="{{ route('items.show', $info->item_id) }}"
                                   class="btn-info d-inline btn btn-sm"><i class="fa fa-eye"
                                                                           aria-hidden="true"></i> عرض</a>
                                <a href="{{ route('printItemaBarcode', $info->item_id) }}"
                                   class="btn-primary d-inline btn btn-sm"><i class="fa fa-print"
                                                                              aria-hidden="true"></i> طباعة</a>

                            </td>
                        @else
                            <td>
                                <form method="POST" class="d-inline"
                                      action="{{ route('items.destroy',$info->id) }}">
                                    @method('DELETE')
                                    @csrf
                                    <button id="delete"
                                            class="btn-danger   are_you_sure btn btn-sm">
                                        <i class="fa fa-trash" aria-hidden="true"></i> حذف
                                    </button>
                                </form>
                                <a href="{{ route('items.edit', $info->id) }}"
                                   class="btn-warning d-inline btn btn-sm"><i class="fa  fa-edit"
                                                                              aria-hidden="true"></i> تعديل</a>
                                <br>
                                <br>
                                <a href="{{ route('items.show', $info->id) }}"
                                   class="btn-info d-inline btn btn-sm"><i class="fa fa-eye"
                                                                           aria-hidden="true"></i> عرض</a>
                                <a href="{{ route('printItemaBarcode', $info->id) }}"
                                   class="btn-primary d-inline btn btn-sm"><i class="fa fa-print"
                                                                              aria-hidden="true"></i> طباعة</a>

                            </td>
                        @endif
                    </tr>
                @endif
            @endforeach

            </tbody>
        </table>
       
    </div>
@else
    <div class="alert alert-warning "> عفوا لا توجد بيانات لعرضها</div>
@endif
