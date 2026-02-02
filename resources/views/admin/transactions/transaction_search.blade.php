@if(!empty($data) && count($data) > 0)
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
            @foreach($data as $info)

                <tr>
                    <td>{{$i}}</td>
                    <td>{{ $info['name'] }}</td>
                    <td>{{ $info['type'] }}</td>
                    <td>{{ $info['serial'] }}</td>
                    @if($info['maintenance_center_name'])
                        <td>{{ $info['maintenance_center_name']  }}</td>
                    @else
                        <td>-</td>
                    @endif
                    @if($info['customer_name'])
                        <td>{{ $info['customer_name']  }}</td>
                    @else
                        <td>-</td>
                    @endif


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
                        <a href="{{ route('transactions.info', $info['id']) }}" target="_blank" type="button"
                           id="getTransactionInfo"
                           class="btn btn-default btn-sm btn-warning b">

                            <i class="fa fa-eye" style="color: navy" aria-hidden="true"></i>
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
