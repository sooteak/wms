<?php

namespace App\Http\Controllers;

use App\Models\MaterialDetail;
use App\Models\MaterialList;
use Illuminate\Http\Request;

class MaterialListController extends Controller
{
    // Display all Material Lists
    public function index()
    {
        $lists = MaterialList::with('detail')->orderBy('updated_at', 'desc')->get();
        return view('material_lists.index', compact('lists'));
    }

    // Show create form for a Material List linked to a Material Detail
    public function create(Request $request)
    {
        $detail = MaterialDetail::findOrFail($request->detail_id);
        return view('material_lists.create', compact('detail'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'material_detail_id' => 'required|exists:material_details,id',
            'batch_no' => 'required|digits:8',
            'qty' => 'required|integer|min:1',
        ]);

        // 根据用户选择决定是否生成 Barcode
        $barcode = null;
        if ($request->has('generate_barcode') && $request->generate_barcode) {
            $barcode = 'ML' . now()->format('YmdHis') . rand(100, 999);
        }

        // 创建 Material List
        MaterialList::create([
            'material_detail_id' => $request->material_detail_id,
            'batch_no' => $request->batch_no,
            'qty' => $request->qty,
            'barcode' => $barcode,
        ]);

        return redirect()->route('material-lists.index')
            ->with('success', 'Material list created successfully!');
    }


    // Show edit form
    public function edit($id)
    {
        $list = MaterialList::with('detail')->findOrFail($id);
        return view('material_lists.edit', compact('list'));
    }

    // Update a Material List
    public function update(Request $request, $id)
    {
        $request->validate([
            'batch_no' => 'required|digits:8',
            'qty' => 'required|integer|min:1',
        ]);

        $list = MaterialList::findOrFail($id);

        if ($request->has('generate_barcode') && $request->generate_barcode) {
            // 如果勾选，生成新的 Barcode 或保留原有的
            $list->barcode = $list->barcode ?? 'ML' . now()->format('YmdHis') . rand(100, 999);
        } else {
            // 如果取消勾选，就删除 Barcode
            $list->barcode = null;
        }

        $list->batch_no = $request->batch_no;
        $list->qty = $request->qty;

        $list->save();

        return redirect()->route('material-lists.index')
            ->with('success', 'Material list updated successfully!');
    }


    // Delete a Material List
    public function destroy($id)
    {
        $list = MaterialList::findOrFail($id);
        $list->delete();

        return redirect()->route('material-lists.index')
            ->with('success', 'Material list deleted successfully!');
    }
}
