<?php

namespace App\Http\Controllers;

use App\Models\MaterialList;
use App\Models\MaterialDetail;
use Illuminate\Http\Request;

class MaterialListController extends Controller
{
    public function index()
    {
        $lists = MaterialList::with('detail')->get();
        return view('material_lists.index', compact('lists'));
    }

    public function create()
    {
        $details = MaterialDetail::all();
        return view('material_lists.create', compact('details'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'material_detail_id' => 'required|exists:material_details,id',
            'batch_no' => 'required|string',
            'qty' => 'required|integer',
            'barcode' => 'required|string',
        ]);

        MaterialList::create($request->all());

        return redirect()->route('material-lists.index')->with('success', 'Material added to list successfully.');
    }
}
