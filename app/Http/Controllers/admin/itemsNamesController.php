<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\customersRequest;
use App\Http\Requests\itemsNamesRequest;
use App\Http\Requests\itemsTypesRequest;
use App\Models\customeres;
use App\Models\items_names;
use App\Models\items_types;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;

class itemsNamesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = items_names::all()->sortByDesc('id');
        return view('admin.items_names.index', ['data' => $data]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(itemsNamesRequest $request)
    {
        try {

            $data = [
                'name' => $request->name,
                'active' => $request->active,
                'created_at' => date('Y-m-d H:i:s'),
                'added_by' => auth()->user()->id,
            ];
            $item = items_names::select('*')->where(['name' => $data['name'], 'active' => 1])->first();
            if ($item) {
                return redirect()->route('items_names.index')->with(['error' => 'عفوا هذا العميل موجود بالفعل']);
            }

            items_names::create($data);
            return redirect()->route('items_names.index')->with(['success' => 'تم الاضافة بنجاح']);
        } catch (Exception $ex) {
            return redirect()->route('items_names.index')->with(['error' => 'عفوا حدث خطأ ما' . $ex]);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.items_names.create');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $item = items_names::find($id);
            $item['updated_by'] = User::where(['id' => $item['updated_by']])->value('name');
            $item['added_by'] = User::where(['id' => $item['added_by']])->value('name');
            if (!$item) {
                return redirect()->route('items_names.index')->with(['error' => 'عفوا حدث خطأ ما']);
            }
            return view('admin.items_names.show', ['data' => $item]);

        } catch (Exception $ex) {
            return redirect()->route('items_names.index')->with(['error' => 'عفوا حدث خطأ ما' . $ex]);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        try {
            $item = items_names::find($id);
            if (!$item) {
                return redirect()->route('items_names.index')->with(['error' => 'عفوا حدث خطأ ما']);
            }

            return view('admin.items_names.edit', ['data' => $item]);

        } catch (Exception $ex) {
            return redirect()->route('items_names.index')->with(['error' => 'عفوا حدث خطأ ما' . $ex]);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(itemsNamesRequest $request, string $id)
    {
        try {

            $dataToUpdate = [
                'name' => $request->name,
                'active' => $request->active,
                'updated_at' => date('Y-m-d H:i:s'),
                'updated_by' => auth()->user()->id,
            ];
            $itemExist = items_names::find($id);
            if (!$itemExist) {
                return redirect()->back()->with(['error' => 'عفوا هذا العميل غير موجود'])->withInput();
            }
            $item = items_names::where(['id' => $id])->update($dataToUpdate);
            if (!$item) {
                return redirect()->route('items_names.index')->with(['error' => 'عفوا حدث خطأ ما']);

            }

            return redirect()->route('items_names.index')->with(['success' => 'تم التعديل بنجاح']);
        } catch (Exception $ex) {
            return redirect()->route('items_names.index')->with(['error' => 'عفوا حدث خطأ ما' . $ex]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $item = items_names::find($id);
            if (!$item) {
                return redirect()->route('items_names.index')->with(['error' => 'عفوا حدث خطأ ما']);
            }
            $item->delete();
            return redirect()->route('items_names.index')->with(['success' => 'تم الحذف بنجاح']);

        } catch (Exception $ex) {
            return redirect()->route('items_names.index')->with(['error' => 'عفوا حدث خطأ ما' . $ex]);
        }
    }
}
