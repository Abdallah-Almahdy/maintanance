<?php

// look warehouseController filter method
if (!function_exists('show_route')) {
    function item_info(
        $items_names_model,
        $items_types_model,
        $transactions_names_model,
        $items_owners_model,
        $customeres_model,
        $filtered_value,
        $item,)
    {
        if ($filtered_value != null) {

            $item['name'] = $items_names_model::find($item['item_name_id'])->name;
            $item['type'] = $items_types_model::find($item['item_type_id'])->name;

            $item['last_transaction_name'] = $transactions_names_model::find($filtered_value['transaction_name'])->name;

            $ownerId = $items_owners_model::where(['item_id' => $item['id'], 'item_active' => 1])->get();
            for ($i = 0; $i < count($ownerId); $i++) {
                if ($i == 0) {
                    $item['customer_name'] = $customeres_model::where(['id' => $ownerId[$i]['customer_id']])->value('name') ?? null;
                }
            }

        }
    }
}
