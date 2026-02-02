<div class="form-group my_item_name col-md-12">
    <label for="item_name_id">الصنف </label>
    <a target="_blank" href="{{route('items.create')}}"
       class="btn btn-sm btn-info">+</a>
    <select class="form-control select2" name="item_name_id" id="item_name_id">
        <option value="" selected>اختر</option>

        @foreach($items as $item_id)
            @if($item_id['serial'])
                <option
                    value="{{ $item_id['item_id'] }}">{{ $item_id['item_name'] }}
                    -{{ $item_id['item_type'] }}</option>
            @endif

        @endforeach
    </select>
    @error('item_name_id')
    <p class="text-danger">{{ $message }}</p>
    @enderror
</div>


<!-- Select2 -->
<link rel="stylesheet" href=" {{asset('plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }} ">
<link rel="stylesheet" href=" {{asset('plugins/select2/css/select2.min.css') }} ">
<!-- Select2 -->
<script src="{{asset('plugins/select2/js/select2.full.min.js') }}"></script>
<!-- SweetAlert2 -->
<script src="{{asset('plugins/sweetalert2/sweetalert2.min.js') }}"></script>
<script>

    $(() => {
        $('.select2').select2({
            theme: 'bootstrap4'
        })
    })
</script>
{{--my scripts--}}
{{-- // main script--}}
<script src="{{asset('js/transactions.js') }}"></script>
{{-- // item info ajax call script --}}
<script src="{{asset('js/item_info.js') }}"></script>
{{-- // validation script --}}
<script src="{{asset('js/transaction_validation.js') }}"></script>
{{-- // getItemsFromCustomerId script --}}
<script src="{{asset('js/getItemsFromCustomerId.js') }}"></script>

