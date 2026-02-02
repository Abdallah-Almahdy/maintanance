@if(!empty($items) && count($items) > 0)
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
                <th> اخر حركة للصنف</th>
                <th>تاريخ الحركة</th>


            </tr>
            </thead>
            <tbody>

            @foreach($items as $info)
                <tr>
                    <td>{{$loop->iteration}}</td>
                    <td>{{ $info['name'] }}</td>
                    <td>{{ $info['type'] }}</td>
                    <td>{{ $info['model'] }}</td>
                    <td>{{ $info['serial'] }}</td>
                    @if($info['customer_name'])
                        <td>{{ $info['customer_name'] }}</td>
                    @else
                        <td>لا يوجد مالك للصنف</td>

                    @endif
                    <td>{{ $info['last_transaction_name'] ?? 'لا يوجد حركة للصنف' }}</td>

                    <td>

                        {{  date('   Y-m-d | a h-i    ',  strtotime($info['created_at'])),}}

                    </td>


                </tr>
            @endforeach

            </tbody>
        </table>

       
    </div>
@else
    <div class="alert alert-warning "> عفوا لا توجد بيانات لعرضها</div>
@endif
