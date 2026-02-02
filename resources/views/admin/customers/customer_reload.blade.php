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
