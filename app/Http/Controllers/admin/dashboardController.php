<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\customeres;
use App\Models\items;
use App\Models\items_names;
use App\Models\items_types;
use App\Models\maintenance_centers;
use App\Models\transactions;
use App\Models\transactions_names;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class dashboardController extends Controller
{
    public function index()
    {
        $maintenance_centers = maintenance_centers::select('id', 'name')->where(['active' => 1])->get();
        $customers = customeres::select('name', 'id')->where(['active' => 1])->get();

//        $data = transactions::all()->whereDate('created_at', Carbon::today())->sortByDesc('id');
        $data = transactions::whereDate('created_at', Carbon::today())->get()->sortByDesc('id');
        foreach ($data as $item) {
            $item['customer_name'] = customeres::where(['id' => $item['customer_id']])->value('name');
            if ($item['transaction_type'] === 1) {
                $item['type'] = 'صادر';
            } elseif ($item['transaction_type'] === 2) {
                $item['type'] = 'وارد';
            }
            $item['name'] = transactions_names::where(['id' => $item['transaction_name']])->value('name');
            $item['maintenance_center_name'] = maintenance_centers::where(['id' => $item['maintenance_center']])->value('name');
            $item['model'] = items::where(['id' => $item['item_id']])->value('model');
            $item['item_name_id'] = items::where(['id' => $item['item_id']])->value('item_name_id');
            $item['item_name'] = items_names::where(['id' => $item['item_name_id']])->value('name');
        }

        $dataItems = items::whereDate('created_at', Carbon::today())->get()->sortByDesc('id');
        foreach ($dataItems as $item) {
            $item['name'] = items_names::where(['id' => $item['item_name_id']])->value('name');
            $item['type'] = items_types::where(['id' => $item['item_type_id']])->value('name');
        }
        return view('dashboard', [
            'data' => $data,
            'maintenance_centers' => $maintenance_centers,
            'customers' => $customers,
            'dataItems' => $dataItems,

        ]);

    }
}
