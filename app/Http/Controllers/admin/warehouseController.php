<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\customeres;
use App\Models\items;
use App\Models\items_names;
use App\Models\items_owners;
use App\Models\items_types;
use App\Models\maintenance_centers;
use App\Models\transactions;
use App\Models\User;
use App\Models\transactions_names;
use Exception;
use Illuminate\Http\Request;
use Milon\Barcode\DNS1D;


class warehouseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $maintenance_centers = maintenance_centers::select('id', 'name')->where(['active' => 1])->get();
        $customers = customeres::select('name', 'id')->where(['active' => 1])->get();

//        $data = transactions::select()->orderBy('id', 'DESC')->paginate(11);


        $itmesCount = items::all()->count();
        $maintenance_centersCount = maintenance_centers::all()->count();
        $items_typesCount = items_types::all()->count();
        $items_namesCount = items_names::all()->count();
        $customeresCount = customeres::all()->count();


        $items_in_officeCount = 0;
        $items_with_clientCount = 0;
        $items_in_centerCount = 0;
        $items_doesnt_have_transactionCount = 0;


        foreach (items::all() as $item) {
            $get_last_item_transaction = transactions::where('item_id', $item->id)->get()->last();
            if ($get_last_item_transaction != null) {
                switch ($get_last_item_transaction->transaction_name) {
                    case 1:
                        $items_in_officeCount += 1;
                        break;
                    case 2:
                        $items_in_officeCount += 1;
                        break;
                    case 6:
                        $items_with_clientCount += 1;
                        break;
                    case 7:
                        $items_in_centerCount += 1;
                        break;
                }
            } else {
                $items_doesnt_have_transactionCount += 1;
            }


        }

//        $items_in_officeCount = transactions::where('id', 1)->where('id', 2)->get()->count();

        $data = [
            'الفئات' => $items_typesCount,
            'الماركات' => $items_namesCount,
            'العملاء' => $customeresCount,
            'الأصناف' => $itmesCount,
            'مراكز الصيانة' => $maintenance_centersCount,
        ];

        $dataTrack = [
            'الأصناف داخل المكتب' => $items_in_officeCount,
            'الأصناف عند عميل' => $items_with_clientCount,
            'الأصناف في مركز الصيانة' => $items_in_centerCount,
            'اصناف لها حركة' => $items_in_officeCount + $items_with_clientCount + $items_in_centerCount,
            'اصناف ليها لها حركة' => $items_doesnt_have_transactionCount,
        ];


        $items = items::select()->orderBy('id', 'DESC')->paginate(11);

        foreach ($items as $item) {
            $item['name'] = items_names::where(['id' => $item['item_name_id']])->value('name');
            $item['type'] = items_types::where(['id' => $item['item_type_id']])->value('name');


            $item['last_transaction'] = transactions::where(['item_id' => $item->id])->get()->last();
            if ($item['last_transaction'] != null) {
                $item['last_transaction_name'] = transactions_names::find($item['last_transaction']->transaction_name)->value('name') ?? 'لا يوجد حركة';
            }

            $ownerId = items_owners::where(['item_id' => $item['id'], 'item_active' => 1])->get();
            for ($i = 0; $i < count($ownerId); $i++) {
                if ($i == 0) {
                    $item['customer_name'] = customeres::where(['id' => $ownerId[$i]['customer_id']])->value('name') ?? null;
                }
            }
        }

//        filters
        $items_names_filter = items_names::select('id', 'name')->where(['active' => 1])->get();
        $transaction_names_filter = transactions_names::select('id', 'name')->where(['active' => 1])->get();
        $items_types_filter = items_types::select('id', 'name')->where(['active' => 1])->get();
        $customers = customeres::select('name', 'id')->where(['active' => 1])->get();


        return view('admin.warehouse.index', [
            'data' => $data,
            'maintenance_centers' => $maintenance_centers,
            'customers' => $customers,
            'items_names' => $items_names_filter,
            'items_names_filter' => $items_names_filter,
            'transaction_names_filter' => $transaction_names_filter,
            'items_types_filter' => $items_types_filter,
            'dataTrack' => $dataTrack,
            'items' => $items,
        ]);
    }

    public function warehouse_reload(Request $request)
    {

        $data = items::select()->orderBy('id', 'DESC')->paginate(11);

        return view('admin.warehouse.transaction_reload', [
            'data' => $data,
        ]);
    }


    public function warehouse_filter(Request $request)
    {

        $transaction_type = $request->transaction_type;
        $transaction_name = $request->transaction_name;
        $item_type = $request->item_type;
        $item_name = $request->item_name;
        $transaction_date = $request->transaction_date;

        $items = items::all();

        // single
        if ($transaction_date) {
            $data = [];
            foreach ($items as $item) {
                $filtered_value = transactions::where('item_id', $item->id)->get()->last();
                if ($filtered_value != null) {
                    if (date("Y-m-d", strtotime($filtered_value['created_at'])) == $transaction_date) {
                        item_info(
                            items_names::class,
                            items_types::class,
                            transactions_names::class,
                            items_owners::class,
                            customeres::class,
                            $filtered_value,
                            $item,
                        );
                        array_push($data, $item);
                    }
                }
            }
        }
        if ($transaction_type) {
            $data = [];
            foreach ($items as $item) {
                $filtered_value = transactions::where('item_id', $item->id)->get()->last();
                if ($filtered_value != null) {
                    if ($filtered_value->transaction_type == $transaction_type) {
                        item_info(
                            items_names::class,
                            items_types::class,
                            transactions_names::class,
                            items_owners::class,
                            customeres::class,
                            $filtered_value,
                            $item,
                        );
                        array_push($data, $item);
                    }
                }
            }
        }
        if ($transaction_name) {
            $data = [];
            foreach ($items as $item) {
                $filtered_value = transactions::where('item_id', $item->id)->get()->last();
                if ($filtered_value != null) {
                    if ($filtered_value->transaction_name == $transaction_name) {
                        item_info(
                            items_names::class,
                            items_types::class,
                            transactions_names::class,
                            items_owners::class,
                            customeres::class,
                            $filtered_value,
                            $item,
                        );
                        array_push($data, $item);
                    }
                } else {
                    if ($transaction_name == 'nothing') {
                        $item['name'] = items_names::find($item['item_name_id'])->name;
                        $item['type'] = items_types::find($item['item_type_id'])->name;
                        array_push($data, $item);
                    }
                }
            }
        }
        if ($item_type) {
            $data = [];
            foreach ($items as $item) {
                $filtered_value = transactions::where('item_id', $item->id)->get()->last();
                if ($filtered_value != null) {
                    if ($item->item_type_id == $item_type) {
                        item_info(
                            items_names::class,
                            items_types::class,
                            transactions_names::class,
                            items_owners::class,
                            customeres::class,
                            $filtered_value,
                            $item,
                        );
                        array_push($data, $item);
                    }
                }
            }
        }
        if ($item_name) {
            $data = [];
            foreach ($items as $item) {
                $filtered_value = transactions::where('item_id', $item->id)->get()->last();
                if ($filtered_value != null) {
                    if ($item->item_name_id == $item_name) {
                        item_info(
                            items_names::class,
                            items_types::class,
                            transactions_names::class,
                            items_owners::class,
                            customeres::class,
                            $filtered_value,
                            $item,
                        );
                        array_push($data, $item);
                    }
                }
            }
        }

        // dual
        if ($transaction_name && $item_name) {
            $data = [];
            foreach ($items as $item) {
                $filtered_value = transactions::where('item_id', $item->id)->get()->last();
                if ($filtered_value != null) {
                    if ($filtered_value->transaction_name == $transaction_name && $item->item_name_id == $item_name) {
                        item_info(
                            items_names::class,
                            items_types::class,
                            transactions_names::class,
                            items_owners::class,
                            customeres::class,
                            $filtered_value,
                            $item,
                        );
                        array_push($data, $item);
                    }
                }
                if ($filtered_value == null && $transaction_name == 'nothing' && $item_name) {
                    if ($transaction_name == 'nothing' && $item->item_name_id == $item_name) {
                        item_info(
                            items_names::class,
                            items_types::class,
                            transactions_names::class,
                            items_owners::class,
                            customeres::class,
                            $filtered_value,
                            $item,
                        );
                        array_push($data, $item);
                    }
                }


            }
        }
        if ($transaction_name && $item_type) {
            $data = [];
            foreach ($items as $item) {
                $filtered_value = transactions::where('item_id', $item->id)->get()->last();
                if ($filtered_value != null) {
                    if ($filtered_value->transaction_name == $transaction_name && $item->item_type_id == $item_type) {
                        item_info(
                            items_names::class,
                            items_types::class,
                            transactions_names::class,
                            items_owners::class,
                            customeres::class,
                            $filtered_value,
                            $item,
                        );
                        array_push($data, $item);
                    }
                }
                if ($filtered_value == null && $transaction_name == 'nothing' && $item_type) {
                    if ($transaction_name == 'nothing' && $item->item_type_id == $item_type) {
                        item_info(
                            items_names::class,
                            items_types::class,
                            transactions_names::class,
                            items_owners::class,
                            customeres::class,
                            $filtered_value,
                            $item,
                        );
                        array_push($data, $item);
                    }
                }

            }
        }
        if ($transaction_date && $item_name) {
            $data = [];
            foreach ($items as $item) {
                $filtered_value = transactions::where('item_id', $item->id)->get()->last();
                if ($filtered_value != null) {
                    if (date("Y-m-d", strtotime($filtered_value['created_at'])) == $transaction_date && $item->item_name_id == $item_name) {
                        item_info(
                            items_names::class,
                            items_types::class,
                            transactions_names::class,
                            items_owners::class,
                            customeres::class,
                            $filtered_value,
                            $item,
                        );
                        array_push($data, $item);
                    }
                }
            }
        }
        if ($transaction_date && $item_type) {
            $data = [];
            foreach ($items as $item) {
                $filtered_value = transactions::where('item_id', $item->id)->get()->last();
                if ($filtered_value != null) {
                    if (date("Y-m-d", strtotime($filtered_value['created_at'])) == $transaction_date && $item->item_type_id == $item_type) {
                        item_info(
                            items_names::class,
                            items_types::class,
                            transactions_names::class,
                            items_owners::class,
                            customeres::class,
                            $filtered_value,
                            $item,
                        );
                        array_push($data, $item);
                    }
                }
                if ($filtered_value == null && $transaction_name == 'nothing' && $item_type) {
                    if ($transaction_name == 'nothing' && $item->item_type_id == $item_type) {
                        item_info(
                            items_names::class,
                            items_types::class,
                            transactions_names::class,
                            items_owners::class,
                            customeres::class,
                            $filtered_value,
                            $item,
                        );
                        array_push($data, $item);
                    }
                }

            }
        }
        if ($transaction_date && $transaction_name) {
            $data = [];
            foreach ($items as $item) {
                $filtered_value = transactions::where('item_id', $item->id)->get()->last();
                if ($filtered_value != null) {
                    if ($filtered_value->transaction_name == $transaction_name && date("Y-m-d", strtotime($filtered_value['created_at'])) == $transaction_date) {
                        item_info(
                            items_names::class,
                            items_types::class,
                            transactions_names::class,
                            items_owners::class,
                            customeres::class,
                            $filtered_value,
                            $item,
                        );
                        array_push($data, $item);
                    }
                }
            }
        }
        if ($transaction_date && $transaction_type) {
            $data = [];
            foreach ($items as $item) {
                $filtered_value = transactions::where('item_id', $item->id)->get()->last();
                if ($filtered_value != null) {
                    if ($filtered_value->transaction_type == $transaction_type && date("Y-m-d", strtotime($filtered_value['created_at'])) == $transaction_date) {
                        item_info(
                            items_names::class,
                            items_types::class,
                            transactions_names::class,
                            items_owners::class,
                            customeres::class,
                            $filtered_value,
                            $item,
                        );
                        array_push($data, $item);
                    }
                }
            }
        }


        // triple
        if ($transaction_name && $item_type && $item_name) {
            $data = [];
            foreach ($items as $item) {
                $filtered_value = transactions::where('item_id', $item->id)->get()->last();
                if ($filtered_value != null) {
                    if ($filtered_value->transaction_name == $transaction_name && $item->item_type_id == $item_type && $item->item_name_id == $item_name) {
                        item_info(
                            items_names::class,
                            items_types::class,
                            transactions_names::class,
                            items_owners::class,
                            customeres::class,
                            $filtered_value,
                            $item,
                        );
                        array_push($data, $item);
                    }
                }
                if ($filtered_value == null && $transaction_name == 'nothing' && $item_type && $item_name) {
                    if ($transaction_name == 'nothing' && $item->item_type_id == $item_type && $item->item_name_id == $item_name) {
                        item_info(
                            items_names::class,
                            items_types::class,
                            transactions_names::class,
                            items_owners::class,
                            customeres::class,
                            $filtered_value,
                            $item,
                        );
                        array_push($data, $item);
                    }
                }

            }
        }
        if ($transaction_type && $item_type && $item_name) {
            $data = [];
            foreach ($items as $item) {
                $filtered_value = transactions::where('item_id', $item->id)->get()->last();
                if ($filtered_value != null) {
                    if ($filtered_value->transaction_type == $transaction_type && $item->item_type_id == $item_type && $item->item_name_id == $item_name) {
                        item_info(
                            items_names::class,
                            items_types::class,
                            transactions_names::class,
                            items_owners::class,
                            customeres::class,
                            $filtered_value,
                            $item,
                        );
                        array_push($data, $item);
                    }
                }
            }
        }
        if ($transaction_date && $item_type && $item_name) {
            $data = [];
            foreach ($items as $item) {
                $filtered_value = transactions::where('item_id', $item->id)->get()->last();
                if ($filtered_value != null) {
                    if (date("Y-m-d", strtotime($filtered_value['created_at'])) == $transaction_date && $item->item_type_id == $item_type && $item->item_name_id == $item_name) {
                        item_info(
                            items_names::class,
                            items_types::class,
                            transactions_names::class,
                            items_owners::class,
                            customeres::class,
                            $filtered_value,
                            $item,
                        );
                        array_push($data, $item);
                    }
                }
            }
        }
        if ($transaction_date && $item_type && $transaction_name) {
            $data = [];
            foreach ($items as $item) {
                $filtered_value = transactions::where('item_id', $item->id)->get()->last();
                if ($filtered_value != null) {
                    if (date("Y-m-d", strtotime($filtered_value['created_at'])) == $transaction_date && $item->item_type_id == $item_type && $filtered_value->transaction_name == $transaction_name) {
                        item_info(
                            items_names::class,
                            items_types::class,
                            transactions_names::class,
                            items_owners::class,
                            customeres::class,
                            $filtered_value,
                            $item,
                        );
                        array_push($data, $item);
                    }
                }
            }
        }
        if ($transaction_date && $transaction_name && $item_name) {
            $data = [];
            foreach ($items as $item) {
                $filtered_value = transactions::where('item_id', $item->id)->get()->last();
                if ($filtered_value != null) {
                    if (date("Y-m-d", strtotime($filtered_value['created_at'])) == $transaction_date && $filtered_value->transaction_name == $transaction_name && $item->item_name_id == $item_name) {
                        item_info(
                            items_names::class,
                            items_types::class,
                            transactions_names::class,
                            items_owners::class,
                            customeres::class,
                            $filtered_value,
                            $item,
                        );
                        array_push($data, $item);
                    }
                }
            }
        }

        // quad
        if ($transaction_name && $item_type && $item_name && $transaction_type) {
            $data = [];
            foreach ($items as $item) {
                $filtered_value = transactions::where('item_id', $item->id)->get()->last();
                if ($filtered_value != null) {
                    if ($filtered_value->transaction_name == $transaction_name && $item->item_type_id == $item_type && $item->item_name_id == $item_name && $filtered_value->transaction_type == $transaction_type) {
                        item_info(
                            items_names::class,
                            items_types::class,
                            transactions_names::class,
                            items_owners::class,
                            customeres::class,
                            $filtered_value,
                            $item,
                        );
                        array_push($data, $item);
                    }
                }
            }
        }
        if ($transaction_name && $item_type && $item_name && $transaction_date) {
            $data = [];
            foreach ($items as $item) {
                $filtered_value = transactions::where('item_id', $item->id)->get()->last();
                if ($filtered_value != null) {
                    if ($filtered_value->transaction_name == $transaction_name && $item->item_type_id == $item_type && $item->item_name_id == $item_name && date("Y-m-d", strtotime($filtered_value['created_at'])) == $transaction_date) {
                        item_info(
                            items_names::class,
                            items_types::class,
                            transactions_names::class,
                            items_owners::class,
                            customeres::class,
                            $filtered_value,
                            $item,
                        );
                        array_push($data, $item);
                    }
                }
            }
        }

        // penta
        if ($transaction_name && $item_type && $item_name && $transaction_date && $transaction_type) {
            $data = [];
            foreach ($items as $item) {
                $filtered_value = transactions::where('item_id', $item->id)->get()->last();
                if ($filtered_value != null) {
                    if ($filtered_value->transaction_name == $transaction_name && $item->item_type_id == $item_type && $item->item_name_id == $item_name && date("Y-m-d", strtotime($filtered_value['created_at'])) == $transaction_date && $filtered_value->transaction_type == $transaction_type) {
                        item_info(
                            items_names::class,
                            items_types::class,
                            transactions_names::class,
                            items_owners::class,
                            customeres::class,
                            $filtered_value,
                            $item,
                        );
                        array_push($data, $item);
                    }
                }
            }
        }

        return view('admin.warehouse.warehouse_filter', ['items' => $data]);
    }

    public function item_info(Request $request)
    {


//        item data
        $data = items::select('*')->where(['id' => $request->id])->get();
        $customers = customeres::all()->sortByDesc('id');


//        customer owner data
        $owner_id = items_owners::where(['item_id' => $request->id])->value('customer_id');
        $owner_data = customeres::select('*')->where(['id' => $owner_id])->get();

        foreach ($data as $item) {
            //            الماركة والفئة
            $item['type'] = items_types::where(['id' => $item['item_type_id']])->value('name');
            $item['name'] = items_names::where(['id' => $item['item_name_id']])->value('name');

            //            get owner id and name
            $item['owner_id'] = items_owners::where(['item_id' => $request->id])->value('customer_id');
            $item['owner'] = customeres::where(['id' => $item['owner_id']])->value('name');

            //            get state id, date and name and name of creator from last transactions
            $item['state_id'] = transactions::where(['item_id' => $request->id])->latest()->value('transaction_name');
            $item['state'] = transactions_names::where(['id' => $item['state_id']])->value('name');

            $item['state_date'] = transactions::where(['item_id' => $request->id])->latest()->value('created_at');
            $item['added_by_id'] = transactions::where(['item_id' => $request->id])->latest()->value('added_by');
            $item['added_by_transaction'] = User::where(['id' => $item['added_by_id']])->value('name');
            //              updated by and added by
            $item['updated_by'] = User::where(['id' => $item['updated_by']])->value('name');
            $item['added_by_item'] = User::where(['id' => $item['added_by']])->value('name');


        }

        return view('admin.transactions.item_info', [
            'data' => $data,
            'owner_data' => $owner_data,
            'owner_id' => $owner_id,
            'customers' => $customers,
        ]);


    }

    public function last_transaction(Request $request)
    {

        $chekExisTransaction = transactions::where(['item_id' => $request->id])->orderBy('id', 'desc')->first();
        return $chekExisTransaction;


    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {


            $data = [
                'transaction_type' => $request->transaction_type,
                'transaction_name' => $request->transaction_name,
                'item_id' => $request->item_name_id,
                'cause' => $request->cause,
                'cause_reason' => $request->cause_reason,
                'price' => $request->price,
                'salePrice' => $request->salePrice,
                'maintenance_center' => $request->maintenance_center,
                'fix_summry' => $request->fix_summry,
                'maintenance_expensive' => $request->maintenance_expensive,
                'shiping_in_expensive' => $request->shiping_in_expensive,
                'shiping_out_expensive' => $request->shiping_out_expensive,
                'expensive_totlal' => str_replace(",", "", $request->expensive_totlal),
                'mandob' => $request->mandob,
                'fatorah_serial' => $request->fatorah_serial,
                'created_at' => date('Y-m-d H:i:s'),
                'added_by' => auth()->user()->id,
            ];

            if (!$request->expensive_totlal) {

                $data['expensive_totlal'] = $data['shiping_in_expensive'] + $data['shiping_out_expensive'] + $data['maintenance_expensive'] + $data['price'];
            }
            $data['serial'] = items::where(['id' => $data['item_id']])->value('serial');


            $transaction_code = transactions::where(['item_id' => $request->item_name_id])->value('transaction_code');
            if ($transaction_code) {
                $data['transaction_code'] = $transaction_code + 1;

            } else {

                $data['transaction_code'] = 1;
            }

            if ($request->transaction_name == 1 || $request->transaction_name == 2) {
                $data['transaction_type'] = 2;
                $data['fatorah_serial'] = 'in-200' . $data['transaction_code'];
                $data['reciver'] = auth()->user()->id;

            } elseif ($request->transaction_name == 6 || $request->transaction_name == 7) {
                $data['transaction_type'] = 1;
                $data['fatorah_serial'] = 'out-100' . $data['transaction_code'];
                $data['sender'] = auth()->user()->id;

            }

            if ($request->fixed == 'on') {
                $data['fixed'] = 1;
            } else {
                $data['fixed'] = 0;
            }

            if ($request->customer_id) {
                $data['customer_id'] = $request->customer_id;
            } elseif (!$request->customer_id) {
                $data['customer_id'] = items_owners::where(['item_id' => $request->item_name_id])->value('customer_id');

            }

            transactions::create($data);
            return redirect()->route('transactions.index')->with(['success' => 'تم الاضافة بنجاح']);
        } catch (Exception $ex) {
            return redirect()->route('transactions.index')->with(['error' => 'عفوا حدث خطأ ما' . $ex]);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $transactions_names = transactions_names::select('name', 'id', 'transaction_type')->where(['active' => 1])->get();
        $maintenance_centers = maintenance_centers::select('id', 'name')->where(['active' => 1])->get();
        $customers = customeres::select('name', 'id')->where(['active' => 1])->get();

        $items = items::select('id', 'serial')->where(['active' => 1])->get();

        return view('admin.transactions.create', [
            'transactions_names' => $transactions_names,
            'items' => $items,
            'maintenance_centers' => $maintenance_centers,
            'customers' => $customers,
        ]);
    }

    public function get_transaction_info(Request $request)
    {
        try {
            $item = transactions::find($request->id);
            $item['transactions_type'] = transactions_names::where(['id' => $item['transaction_type']])->value('transaction_type');
            $item['transactions_name'] = transactions_names::where(['id' => $item['transaction_type']])->value('name');
            $item['item_id'] = items::where(['serial' => $item['serial']])->value('id');
            $item['maintenance_center_name'] = maintenance_centers::where(['id' => $item['maintenance_center']])->value('name');
            $item['sender_name'] = User::where(['id' => $item['sender']])->value('name');
            $item['reciver_name'] = User::where(['id' => $item['reciver']])->value('name');
            return view('admin.transactions.show', [
                'data' => $item,
            ]);


//            $item['updated_by'] = User::where(['id' => $item['updated_by']])->value('name');
//            $item['added_by'] = User::where(['id' => $item['added_by']])->value('name');
//            if (!$item) {
//                return redirect()->route('items_types.index')->with(['error' => 'عفوا حدث خطأ ما']);
//            }
//            return view('admin.items_types.show', ['data' => $item]);

        } catch (Exception $ex) {
            return redirect()->route('transactions.index')->with(['error' => 'عفوا حدث خطأ ما' . $ex]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return view('admin.transactions.show');

    }

    public function info(string $id)
    {
        try {
            $item = transactions::find($id);
            $item['transactions_type'] = transactions_names::where(['id' => $item['transaction_type']])->value('transaction_type');
            $item['transactions_name'] = transactions_names::where(['id' => $item['transaction_type']])->value('name');
            $item['item_id'] = items::where(['serial' => $item['serial']])->value('id');
            $item['active'] = items::where(['id' => $item['item_id']])->value('active');
            $item['maintenance_center_name'] = maintenance_centers::where(['id' => $item['maintenance_center']])->value('name');
            $item['mandob_name'] = User::where(['id' => $item['mandob']])->value('name');
            $item['sender_name'] = User::where(['id' => $item['sender']])->value('name');
            $item['reciver_name'] = User::where(['id' => $item['reciver']])->value('name');
            $item['added_by'] = User::where(['id' => $item['added_by']])->value('name');
            if (!$item) {
                return redirect()->route('items_types.index')->with(['error' => 'عفوا حدث خطأ ما']);
            }

            return view('admin.transactions.info', [
                'data' => $item,
            ]);

        } catch (Exception $ex) {
            return redirect()->route('transactions.index')->with(['error' => 'عفوا حدث خطأ ما' . $ex]);
        }

    }


    public function printTransactionsWina4($id)
    {
        $item = transactions::find($id);
        $item['transactions_type'] = transactions_names::where(['id' => $item['transaction_type']])->value('transaction_type');
        $item['transactions_name'] = transactions_names::where(['id' => $item['transaction_type']])->value('name');
        $item['item_id'] = items::where(['serial' => $item['serial']])->value('id');
        $item['active'] = items::where(['id' => $item['item_id']])->value('active');
        $item['maintenance_center_name'] = maintenance_centers::where(['id' => $item['maintenance_center']])->value('name');
        $item['customer_name'] = customeres::where(['id' => $item['customer_id']])->value('name');
        $item['mandob_name'] = User::where(['id' => $item['mandob']])->value('name');
        $item['sender_name'] = User::where(['id' => $item['sender']])->value('name');
        $item['reciver_name'] = User::where(['id' => $item['reciver']])->value('name');
        $item['added_by'] = User::where(['id' => $item['added_by']])->value('name');
        $item['date'] = date('Y-m-d H:i:s');


        if (empty($item)) {
            return redirect()->back()->with(['error' => 'عفوا غير قادر علي الوصول للبيانات المطلوبة']);

        }

        return view('admin.transactions.printTransactionsWina4', [
            'data' => $item
        ]);

    }

    public function getItemsFromCustomerId(Request $request)
    {

        $items = items_owners::select('item_id')->where(['customer_id' => $request->customer_id, 'item_active' => 1])->get();

        foreach ($items as $item) {
            $item['serial'] = items::where(['id' => $item['item_id'], 'active' => 1])->value('serial');
            $item['model'] = items::where(['id' => $item['item_id'], 'active' => 1])->value('model');

            $item['item_type_id'] = items::where(['id' => $item['item_id'], 'active' => 1])->value('item_type_id');
            $item['item_name_id'] = items::where(['id' => $item['item_id'], 'active' => 1])->value('item_name_id');

            $item['item_name'] = items_names::where(['id' => $item['item_name_id'], 'active' => 1])->value('name');
            $item['item_type'] = items_types::where(['id' => $item['item_type_id'], 'active' => 1])->value('name');
        }
//        $items = items::select('id', 'serial')->where(['id' => $items_id['item_id']])->get();


        return view('admin.transactions.getItemsFromCustomerId', [
            'items' => $items,
        ]);

    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {

        return view('admin.transactions.edit');

    }

    public function testbarcode()
    {
        $barcodeImage = 'c:/users/Downloads/Product-Label.jpg';
//        echo '<img src="' . asset('imgs/testbarcode.jpg') . ' ">';
        $barcodeValue = DNS1D::getBarcodeValue(asset('imgs/testbarcode.jpg'), 'UPC-E');
        echo 'Barcode Value: ' . $barcodeValue;

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
