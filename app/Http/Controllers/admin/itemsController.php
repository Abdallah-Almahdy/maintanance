<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\itemsRequest;
use App\Http\Requests\updateItemsRequest;
use App\Models\customeres;
use App\Models\items;
use App\Models\items_names;
use App\Models\items_owners;
use App\Models\items_types;
use App\Models\maintenance_centers;
use App\Models\transactions;
use App\Models\transactions_names;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class itemsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = items::select()->orderBy('id', 'DESC')->paginate(11);
        $items_names = items_names::select('id', 'name')->where(['active' => 1])->get();
        $customers = customeres::select('name', 'id')->where(['active' => 1])->get();


        foreach ($data as $item) {
            $item['name'] = items_names::where(['id' => $item['item_name_id']])->value('name');
            $item['type'] = items_types::where(['id' => $item['item_type_id']])->value('name');

            $ownerId = items_owners::where(['item_id' => $item['id'], 'item_active' => 1])->get();
            for ($i = 0; $i < count($ownerId); $i++) {
                if ($i == 0) {
                    $item['customer_name'] = customeres::where(['id' => $ownerId[$i]['customer_id']])->value('name') ?? null;
                    $item['customer_id'] = customeres::where(['id' => $ownerId[$i]['customer_id']])->value('id') ?? null;
                }
            }
        }

        return view('admin.items.index', [
            'data' => $data,
            'items_names' => $items_names,
            'customers' => $customers,
        ]);
    }

    public function index_reload()
    {
        $data = items::all()->sortByDesc('id');
        foreach ($data as $item) {
            $item['name'] = items_names::where(['id' => $item['item_name_id']])->value('name');
            $item['type'] = items_types::where(['id' => $item['item_type_id']])->value('name');
            $ownerId = items_owners::where(['item_id' => $item['id'], 'item_active' => 1])->get();
            for ($i = 0; $i < count($ownerId); $i++) {
                if ($i == 0) {
                    $item['customer_name'] = customeres::where(['id' => $ownerId[$i]['customer_id']])->value('name') ?? null;
                }
            }
        }
        return view('admin.items.index_reload', ['data' => $data,]);
    }

    public function item_search(Request $request)
    {
        $data = items::select('*')->where(['serial' => $request->serial])->orderBy('id', 'DESC')->get();


        if ($request->item_name) {
            $data = items::select('*')->where(['item_name_id' => $request->item_name])->orderBy('id', 'DESC')->get();
            foreach ($data as $dota) {
                $customerID = items_owners::where(['item_id' => $dota->id, 'item_active' => 1])->value('customer_id');

                $dota['customer_name'] = customeres::where(['id' => $customerID, 'active' => 1])->value('name');
            }
        }


        if ($request->serial && $request->item_name) {
            $data = items::select('*')->where(['serial' => $request->serial])->where(['item_name_id' => $request->item_name])->orderBy('id', 'DESC')->get();
        }

        if (!$request->customer_id) {
            foreach ($data as $item) {
                $item['name'] = items_names::where(['id' => $item['item_name_id']])->value('name');
                $item['type'] = items_types::where(['id' => $item['item_type_id']])->value('name');
            }
        }

        if ($request->customer_id) {
            $data = items_owners::select('*')->where(['customer_id' => $request->customer_id, 'item_active' => 1])->orderBy('id', 'DESC')->get();
            //            dd($data);
            foreach ($data as $itemTwo) {
                //                $check = items::find($itemTwo->item_id);
                $item_name_id = items::where(['id' => $itemTwo['item_id']])->value('item_name_id');
                $item_type_id = items::where(['id' => $itemTwo['item_id']])->value('item_type_id');
                $itemTwo['name'] = items_names::where(['id' => $item_name_id])->value('name');
                $itemTwo['type'] = items_types::where(['id' => $item_type_id])->value('name');
                $itemTwo['model'] = items::where(['id' => $itemTwo['item_id']])->value('model');
                $itemTwo['serial'] = items::where(['id' => $itemTwo['item_id']])->value('serial');
                $itemTwo['active'] = items::where(['id' => $itemTwo['item_id']])->value('active');
                $itemTwo['customer_name'] = customeres::where(['id' => $itemTwo['customer_id']])->value('name');
            }
        }
        if ($request->customer_id && $request->item_name) {


            $data = DB::select("
            SELECT *
            FROM items INNER JOIN items_owners
            ON items.id = items_owners.item_id AND items.item_name_id = $request->item_name AND items_owners.customer_id = $request->customer_id;
            ");

            foreach ($data as $item) {
                $item->name = items_names::where(['id' => $item->item_name_id])->value('name');
                $item->type = items_types::where(['id' => $item->item_type_id])->value('name');
                $item->customer_name = customeres::where(['id' => $item->customer_id])->value('name');
            }
            //

        }


        return view('admin.items.item_search', ['data' => $data]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(itemsRequest $request)
    {
        try {

            $chekExistItem = items::where(['serial' => $request->serial])->first();
            if ($chekExistItem) {
                return redirect()->route('items.index')->with(['error' => 'هذا الصنف موجود بالفعل']);
            }

            $serial = items::select(['serial'])->get()->last();
            $code = items::select(['code'])->get()->last();

            if ($request->photo != null) {
                $imageName = time() . '.' . $request->photo->extension();
                $request->photo->move(public_path('imgs'), $imageName);
            }

            $data = [
                'item_type_id' => $request->item_type_id,
                'item_name_id' => $request->item_name_id,
                'model' => $request->model,
                'serial' => $request->serial,
                'active' => $request->active,
                'created_at' => date('Y-m-d H:i:s'),
                'added_by' => auth()->user()->id,
            ];


            $item_type = items_types::where(['id' => $request->item_type_id, 'active' => 1])->value('id');
            $item_name = items_names::where(['id' => $request->item_name_id, 'active' => 1])->value('id');
            $customer_id = customeres::where(['id' => $request->customer_id, 'active' => 1])->value('id');

            if ($item_type == null) {
                $dataType = [
                    'name' => $request->item_type_id,
                    'active' => 1,
                    'created_at' => date('Y-m-d H:i:s'),
                    'added_by' => auth()->user()->id,
                ];
                items_types::create($dataType);

                $chekType = items_types::where(['name' => $request->item_type_id, 'active' => 1])->value('id');
                $data['item_type_id'] = $chekType;
            }

            if ($customer_id == null) {
                $dataCustomer = [
                    'name' => $request->customer_id,
                    'active' => 1,
                    'created_at' => date('Y-m-d H:i:s'),
                    'added_by' => auth()->user()->id,
                ];
                customeres::create($dataCustomer);

                $chekCustomer = customeres::where(['name' => $request->customer_id, 'active' => 1])->value('id');
                $data['customer_id'] = $chekCustomer;
            }


            if ($item_name == null) {
                $dataName = [
                    'name' => $request->item_name_id,
                    'active' => 1,
                    'created_at' => date('Y-m-d H:i:s'),
                    'added_by' => auth()->user()->id,
                ];
                items_names::create($dataName);


                $chekName = items_names::where(['name' => $request->item_name_id, 'active' => 1])->value('id');
                $data['item_name_id'] = $chekName;
            }

            //

            if ($request->photo) {
                $data['photo'] = $imageName;
            }
            if (!$request->serial) {
                if ($serial) {
                    $data['serial'] = rand();
                } else {
                    $data['serial'] = 1;
                }
            }
            if ($code) {
                $data['code'] = $code['code'] + 1;
            } else {
                $data['code'] = 1;
            }
            $chekExisTransaction = transactions::where(['serial' => $data['serial']])->orderBy('id', 'desc')->first();
            items::create($data);
            // دور علي مالك الصنف
            $id = items::where(['serial' => $data['serial'], 'active' => 1])->value('id');
            $chekExistOwner = items_owners::where(['item_id' => $id])->orderBy('id', 'desc')->first();
            if ($chekExistOwner) {
                return redirect()->route('items.index')->with(['error' => 'عفوا هذا  الصنف موجود مسبقا ']);
            } else {
                $ownerData = [
                    'item_id' => $id,
                    'item_active' => 1,
                    'created_at' => date('Y-m-d H:i:s'),
                    'added_by' => auth()->user()->id,
                ];

                $customer_name = customeres::where(['name' => $request->customer_id, 'active' => 1])->value('id');

                if ($customer_name) {
                    $ownerData['customer_id'] = $customer_name;
                } else {
                    $ownerData['customer_id'] = $request->customer_id;
                }

                items_owners::create($ownerData);
            }
            // دور علي الصنف في الحركات
            if ($chekExisTransaction) {
                return redirect()->route('items.index')->with(['error' => 'عفوا هذا  الصنف موجود مسبقا ']);
            } else {
                if ($request->transaction_name) {

                    $transactionData = [
                        'transaction_name' => $request->transaction_name,
                        'cause' => $request->cause,
                        'cause_reason' => $request->cause_reason,
                        'price' => $request->price,
                        'item_id' => $id,
                        'maintenance_center' => $request->maintenance_center,
                        'created_at' => date('Y-m-d H:i:s'),
                        'added_by' => auth()->user()->id,
                    ];

                    if ($customer_name) {
                        $transactionData['customer_id'] = $customer_name;
                    } else {
                        $transactionData['customer_id'] = $request->customer_id;
                    }


                    if (!$request->expensive_totlal) {

                        $transactionData['expensive_totlal'] = +$transactionData['price'];
                    }
                    $transactionData['serial'] = items::where(['id' => $id])->value('serial');


                    $transaction_code = transactions::where(['item_id' => $id])->value('transaction_code');
                    if ($transaction_code) {
                        $transactionData['transaction_code'] = $transaction_code + 1;
                    } else {

                        $transactionData['transaction_code'] = 1;
                    }

                    if ($request->transaction_name == 1 || $request->transaction_name == 2) {
                        $transactionData['transaction_type'] = 2;
                        $transactionData['fatorah_serial'] = 'in-200' . $transactionData['transaction_code'];
                        $transactionData['reciver'] = auth()->user()->id;
                    } elseif ($request->transaction_name == 6 || $request->transaction_name == 7) {
                        $transactionData['transaction_type'] = 1;
                        $transactionData['fatorah_serial'] = 'out-100' . $transactionData['transaction_code'];
                        $transactionData['sender'] = auth()->user()->id;
                    }

                    transactions::create($transactionData);
                }
            }

            //

            return redirect()->route('items.index')->with(['success' => 'تم الاضافة بنجاح']);
        } catch (Exception $ex) {
            return redirect()->route('items.index')->with(['error' => 'عفوا حدث خطأ ما' . $ex]);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {


        $check = items_names::select('name', 'id')->where(['active' => 1])->get();
        $items_names = items_names::select('name', 'id')->where(['active' => 1])->get();
        $items_types = items_types::select('name', 'id')->where(['active' => 1])->get();
        $customers = customeres::select('name', 'id')->where(['active' => 1])->get();
        $maintenance_centers = maintenance_centers::select('id', 'name')->where(['active' => 1])->get();

        foreach ($items_names as $item_name) {
            $item_name['item_id'] = items::where(['item_name_id' => $item_name['id']])->value('id');
        }


        return view('admin.items.create', [
            'items_names' => $items_names,
            'items_types' => $items_types,
            'customers' => $customers,
            'maintenance_centers' => $maintenance_centers,
        ]);
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $item = items::find($id);
            $item['updated_by'] = User::where(['id' => $item['updated_by']])->value('name');
            $item['added_by'] = User::where(['id' => $item['added_by']])->value('name');
            $item['name'] = items_names::where(['id' => $item['item_name_id']])->value('name');
            $item['type'] = items_types::where(['id' => $item['item_type_id']])->value('name');

            $item['last_transaction'] = transactions::where(['item_id' => $item->id])->get()->last();
            if ($item['last_transaction'] != null) {
                $item['last_transaction_name'] = transactions_names::find($item['last_transaction']->transaction_name)->name ?? 'لا يوجد حركة';
            }

            $item['owner_id'] = items_owners::where(['item_id' => $item['id']])->latest()->value('customer_id');
            if ($item['owner_id']) {
                $item['owner_name'] = customeres::where(['id' => $item['owner_id']])->latest()->value('name');
            }

            if (!$item) {
                return redirect()->route('items.index')->with(['error' => 'عفوا حدث خطأ ما']);
            }
            return view('admin.items.show', ['data' => $item]);
        } catch (Exception $ex) {
            return redirect()->route('items.index')->with(['error' => 'عفوا حدث خطأ ما' . $ex]);
        }
    }


    public function printItemaBarcode($id)
    {
        $item = items::find($id);

        if (empty($item)) {
            return redirect()->back()->with(['error' => 'عفوا غير قادر علي الوصول للبيانات المطلوبة']);
        }
        return view('admin.items.printItemaBarcode', [
            'data' => $item
        ]);
    }

    public function printItemCard($id)
    {
        $item = items::find($id);



        $item['name'] = items_names::where(['id' => $item->item_name_id])->value('name');
        $item['type'] = items_types::where(['id' => $item->item_type_id])->value('name');


        $item['last_transaction'] = transactions::where(['item_id' => $item->id])->get()->last();
        if ($item['last_transaction'] != null) {
            $item['last_transaction_name'] = transactions_names::find($item['last_transaction']->transaction_name)->name ?? 'لا يوجد حركة';
        }

        $item['owner_id'] = items_owners::where(['item_id' => $item['id']])->latest()->value('customer_id');
        if ($item['owner_id']) {
            $item['owner_name'] = customeres::where(['id' => $item['owner_id']])->latest()->value('name');
        }



        if (empty($item)) {
            return redirect()->back()->with(['error' => 'عفوا غير قادر علي الوصول للبيانات المطلوبة']);
        }


        return view('admin.items.printItemCard', [
            'data' => $item
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        try {
            $items_names = items_names::select('name', 'id')->where(['active' => 1])->get();
            $items_types = items_types::select('name', 'id')->where(['active' => 1])->get();
            $item = items::find($id);
            $item['name'] = items_names::where(['id' => $item['item_name_id']])->value('name');
            $customers = customeres::select('name', 'id')->where(['active' => 1])->get();

            $item['owner_id'] = items_owners::where(['item_id' => $item['id']])->value('customer_id');
            foreach ($customers as $customer) {
                if ($item['owner_id']) {

                    $customer['idTwo'] = items_owners::where(['item_id' => $id, 'customer_id' => $customer['id']])->latest()->value('customer_id');
                }
            }

            if (!$item) {
                return redirect()->route('items.index')->with(['error' => 'عفوا حدث خطأ ما']);
            }
            return view('admin.items.edit', [
                'data' => $item,
                'items_names' => $items_names,
                'items_types' => $items_types,
                'customers' => $customers,
                'item' => $item,
            ]);
        } catch (Exception $ex) {
            return redirect()->route('items.index')->with(['error' => 'عفوا حدث خطأ ما' . $ex]);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(updateItemsRequest $request, string $id)
    {
        try {


            $photo = items::where(['photo' => $request->photo])->value('photo');
            $dataToUpdate = [
                'item_name_id' => $request->item_name_id,
                'model' => $request->model,
                'item_type_id' => $request->item_type_id,
                'active' => $request->active,
                'updated_at' => date('Y-m-d H:i:s'),
                'updated_by' => auth()->user()->id,
            ];

            //
            $item_type = items_types::where(['id' => $request->item_type_id, 'active' => 1])->value('id');
            $item_name = items_names::where(['id' => $request->item_name_id, 'active' => 1])->value('id');

            if ($item_type == null) {
                $dataType = [
                    'name' => $request->item_type_id,
                    'active' => 1,
                    'created_at' => date('Y-m-d H:i:s'),
                    'added_by' => auth()->user()->id,
                ];
                items_types::create($dataType);

                $chekType = items_types::where(['name' => $request->item_type_id, 'active' => 1])->value('id');
                $dataToUpdate['item_type_id'] = $chekType;
            }

            if ($item_name == null) {
                $dataName = [
                    'name' => $request->item_name_id,
                    'active' => 1,
                    'created_at' => date('Y-m-d H:i:s'),
                    'added_by' => auth()->user()->id,
                ];
                items_names::create($dataName);


                $chekName = items_names::where(['name' => $request->item_name_id, 'active' => 1])->value('id');
                $dataToUpdate['item_name_id'] = $chekName;
            }
            //
            if ($request->photo) {
                if ($photo != $request->photo) {
                    if ($request->photo != null) {
                        $imageName = time() . '.' . $request->photo->extension();
                        $request->photo->move(public_path('imgs'), $imageName);
                        $dataToUpdate['photo'] = $imageName;
                    }
                }
            }


            $item = items::where(['id' => $id])->update($dataToUpdate);
            if (!$item) {
                return redirect()->route('items.index')->with(['error' => 'عفوا حدث خطأ ما']);
            }


            if ($request->customer_id !== null) {
                $chekExistItemOwner = items_owners::select('id', 'customer_id', 'item_id')->where(['customer_id' => $request->customer_id, 'item_id' => $request->item_id])->first();


                if ($chekExistItemOwner === null) {

                    //                create
                    $items_owners_data = [
                        'customer_id' => $request->customer_id,
                        'item_id' => $request->item_id,
                        'item_active' => 1,
                        'created_at' => date('Y-m-d H:i:s'),
                        'added_by' => auth()->user()->id,
                    ];


                    $item_owner = items_owners::create($items_owners_data);
                    if (!$item_owner) {
                        return redirect()->route('items.index')->with(['error' => 'عفوا حدث خطأ ما']);
                    }
                } elseif ($chekExistItemOwner) {
                    $items_owners_data_update = [
                        'customer_id' => $request->customer_id,
                        'updated_at' => date('Y-m-d H:i:s'),
                        'updated_by' => auth()->user()->id,
                    ];

                    $item_owner_update = items_owners::where(['customer_id' => $chekExistItemOwner->customer_id, 'item_id' => $chekExistItemOwner->item_id])->first()->update($items_owners_data_update);
                    if (!$item_owner_update) {
                        return redirect()->route('items.index')->with(['error' => 'عفوا حدث خطأ ما']);
                    }
                }
                //                update


            }
            return redirect()->route('items.index')->with(['success' => 'تم التعديل بنجاح']);
        } catch (Exception $ex) {
            return redirect()->route('items.index')->with(['error' => 'عفوا حدث خطأ ما' . $ex]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $item = items::find($id);
            if (!$item) {
                return redirect()->route('items.index')->with(['error' => 'عفوا حدث خطأ ما']);
            }
            $item->delete();
            return redirect()->route('items.index')->with(['success' => 'تم الحذف بنجاح']);
        } catch (Exception $ex) {
            return redirect()->route('items.index')->with(['error' => 'عفوا حدث خطأ ما' . $ex]);
        }
    }
}
