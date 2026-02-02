<?php

namespace App\Http\Controllers\admin;

use Exception;
use App\Models\User;
use App\Models\items;
use App\Models\customeres;
use App\Models\items_names;
use App\Models\items_types;
use Termwind\Components\Dd;
use App\Models\items_owners;
use App\Models\transactions;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\customersRequest;
use App\Models\maintenance_centers;
use App\Models\transactions_names;

class customersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = customeres::select()->orderBy('id', 'DESC')->paginate(11);
        $customeres = customeres::select('id', 'name')->where(['active' => 1])->get();

        return view('admin.customers.index', [
            'data' => $data,
            'customeres' => $customeres
        ]);
    }

    public function customer_reload()
    {
        $data = customeres::select()->orderBy('id', 'DESC')->paginate(11);

        return view('admin.customers.customer_reload', ['data' => $data,]);
    }

    public function customer_search(Request $request)
    {
        $data = customeres::select('*')->where(['id' => $request->customer])->orderBy('id', 'DESC')->paginate(11);

        return view('admin.customers.customer_search', ['data' => $data,]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(customersRequest $request)
    {
        try {

            $data = [
                'name' => $request->name,
                'address' => $request->address,
                'phone_num' => $request->phone_num,
                'active' => $request->active,
                'created_at' => date('Y-m-d H:i:s'),
                'added_by' => auth()->user()->id,
            ];
            $item = customeres::select('*')->where(['name' => $data['name'], 'address' => $data['address'], 'active' => 1])->first();
            if ($item) {
                return redirect()->route('customers.index')->with(['error' => 'عفوا هذا العميل موجود بالفعل']);
            }

            customeres::create($data);
            return redirect()->route('customers.index')->with(['success' => 'تم الاضافة بنجاح']);
        } catch (Exception $ex) {
            return redirect()->route('customers.index')->with(['error' => 'عفوا حدث خطأ ما' . $ex]);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.customers.create');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            // customer data
            $item = customeres::find($id);

            // customer items
            $customer_items = items_owners::select('*')->where(['customer_id' => $id, 'item_active' => 1])->get();
            $items = [];
            $item['updated_by'] = User::where(['id' => $item['updated_by']])->value('name');
            $item['added_by'] = User::where(['id' => $item['added_by']])->value('name');
            foreach ($customer_items as $key => $value) {
                $check = items::find($value->item_id);
                ($check) ? $items[] = $check : 0; // problom here
            }
            foreach ($items as $item) {
                if (isset($item['item_name_id']) && isset($item['item_type_id'])) {
                    $item['name'] = items_names::where(['id' => $item['item_name_id']])->value('name');
                    $item['type'] = items_types::where(['id' => $item['item_type_id']])->value('name');
                }
            }

            // customer transactions
            $maintenance_centers = maintenance_centers::select('id', 'name')->where(['active' => 1])->get();
            $customers = customeres::select('name', 'id')->where(['active' => 1])->get();
            $transactions = transactions::select('*')->where('customer_id', $id)->get();

            foreach ($transactions as $item) {
                $item['customer_name'] = customeres::where(['id' => $item['customer_id']])->value('name');
                if ($item['transaction_type'] === 1) {
                    $item['type'] = 'صادر';
                } elseif ($item['transaction_type'] === 2) {
                    $item['type'] = 'وارد';
                }
                $item['transaction_name'] = transactions_names::where(['id' => $item['transaction_name']])->value('name');
                $item['maintenance_center_name'] = maintenance_centers::where(['id' => $item['maintenance_center']])->value('name');
                $item['model'] = items::where(['id' => $item['item_id']])->value('model');
                $item['item_name_id'] = items::where(['id' => $item['item_id']])->value('item_name_id');
                $item['item_name'] = items_names::where(['id' => $item['item_name_id']])->value('name');
            }




            // return & error handling
            if (!$item) {
                return redirect()->route('customers.index')->with(['error' => 'عفوا حدث خطأ ما']);
            }
            return view('admin.customers.show', [
                'data' => $item,
                'customer_items' => $customer_items,
                'items' => $items,
                'transactions' => $transactions,
                'maintenance_centers' => $maintenance_centers,
                'customers' => $customers,
            ]);
        } catch (Exception $ex) {
            return redirect()->route('customers.index')->with(['error' => 'عفوا حدث خطأ ما' . $ex]);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        try {
            $item = customeres::find($id);
            if (!$item) {
                return redirect()->route('customers.index')->with(['error' => 'عفوا حدث خطأ ما']);
            }

            return view('admin.customers.edit', ['data' => $item]);
        } catch (Exception $ex) {
            return redirect()->route('customers.index')->with(['error' => 'عفوا حدث خطأ ما' . $ex]);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(customersRequest $request, string $id)
    {
        try {

            $dataToUpdate = [
                'name' => $request->name,
                'address' => $request->address,
                'phone_num' => $request->phone_num,
                'active' => $request->active,
                'updated_at' => date('Y-m-d H:i:s'),
                'updated_by' => auth()->user()->id,
            ];
            $itemExist = customeres::find($id);
            if (!$itemExist) {
                return redirect()->back()->with(['error' => 'عفوا هذا العميل غير موجود'])->withInput();
            }
            $item = customeres::where(['id' => $id])->update($dataToUpdate);
            if (!$item) {
                return redirect()->route('customers.index')->with(['error' => 'عفوا حدث خطأ ما']);
            }

            return redirect()->route('customers.index')->with(['success' => 'تم التعديل بنجاح']);
        } catch (Exception $ex) {
            return redirect()->route('customers.index')->with(['error' => 'عفوا حدث خطأ ما' . $ex]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $item = customeres::find($id);
            if (!$item) {
                return redirect()->route('customers.index')->with(['error' => 'عفوا حدث خطأ ما']);
            }
            $item->delete();
            return redirect()->route('customers.index')->with(['success' => 'تم الحذف بنجاح']);
        } catch (Exception $ex) {
            return redirect()->route('customers.index')->with(['error' => 'عفوا حدث خطأ ما' . $ex]);
        }
    }
}
