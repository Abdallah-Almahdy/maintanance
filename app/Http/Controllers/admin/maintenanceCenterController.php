<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\maintenanceCenterRequest;
use App\Models\maintenance_centers;
use App\Models\User;
use Exception;

class maintenanceCenterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = maintenance_centers::all()->sortByDesc('id');
        return view('admin.maintenance_center.index', ['data' => $data]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(maintenanceCenterRequest $request)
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
            $item = maintenance_centers::select('*')->where(['name' => $data['name'], 'address' => $data['address'], 'active' => 1])->first();
            if ($item) {
                return redirect()->route('maintenance_center.index')->with(['error' => 'عفوا هذا العميل موجود بالفعل']);
            }

            maintenance_centers::create($data);
            return redirect()->route('maintenance_center.index')->with(['success' => 'تم الاضافة بنجاح']);
        } catch (Exception $ex) {
            return redirect()->route('maintenance_center.index')->with(['error' => 'عفوا حدث خطأ ما' . $ex]);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.maintenance_center.create');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $item = maintenance_centers::find($id);
            $item['updated_by'] = User::where(['id' => $item['updated_by']])->value('name');
            $item['added_by'] = User::where(['id' => $item['added_by']])->value('name');
            if (!$item) {
                return redirect()->route('maintenance_center.index')->with(['error' => 'عفوا حدث خطأ ما']);
            }
            return view('admin.maintenance_center.show', ['data' => $item]);
        } catch (Exception $ex) {
            return redirect()->route('maintenance_center.index')->with(['error' => 'عفوا حدث خطأ ما' . $ex]);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        try {
            $item = maintenance_centers::find($id);
            if (!$item) {
                return redirect()->route('maintenance_center.index')->with(['error' => 'عفوا حدث خطأ ما']);
            }

            return view('admin.maintenance_center.edit', ['data' => $item]);
        } catch (Exception $ex) {
            return redirect()->route('maintenance_center.index')->with(['error' => 'عفوا حدث خطأ ما' . $ex]);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(maintenanceCenterRequest $request, string $id)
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
            $itemExist = maintenance_centers::find($id);
            if (!$itemExist) {
                return redirect()->back()->with(['error' => 'عفوا هذا العميل غير موجود'])->withInput();
            }
            $item = maintenance_centers::where(['id' => $id])->update($dataToUpdate);
            if (!$item) {
                return redirect()->route('maintenance_center.index')->with(['error' => 'عفوا حدث خطأ ما']);
            }

            return redirect()->route('maintenance_center.index')->with(['success' => 'تم التعديل بنجاح']);
        } catch (Exception $ex) {
            return redirect()->route('maintenance_center.index')->with(['error' => 'عفوا حدث خطأ ما' . $ex]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $item = maintenance_centers::find($id);
            if (!$item) {
                return redirect()->route('maintenance_center.index')->with(['error' => 'عفوا حدث خطأ ما']);
            }
            $item->delete();
            return redirect()->route('maintenance_center.index')->with(['success' => 'تم الحذف بنجاح']);
        } catch (Exception $ex) {
            return redirect()->route('maintenance_center.index')->with(['error' => 'عفوا حدث خطأ ما' . $ex]);
        }
    }
}
