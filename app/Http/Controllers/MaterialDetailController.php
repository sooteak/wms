<?php

namespace App\Http\Controllers;

use App\Models\MaterialDetail;
use Illuminate\Http\Request;

class MaterialDetailController extends Controller
{
    public function index()
    {
        $details = MaterialDetail::all();
        return view('material_details.index', compact('details'));
    }

    public function importCsv(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt'
        ]);

        if (($handle = fopen($request->file('file')->getRealPath(), 'r')) !== false) {
            $isHeader = true;

            while (($row = fgetcsv($handle, 1000, ',')) !== false) {
                if ($isHeader) {
                    $isHeader = false; // 跳过第一行表头
                    continue;
                }

                MaterialDetail::create([
                    'code'        => $row[0],
                    'name'        => $row[1] ?? null,
                    'description' => $row[2] ?? null,
                    'uom'         => $row[3] ?? null,
                ]);
            }

            fclose($handle);
        }

        return redirect()->route('material-details.index')
            ->with('success', 'CSV import success！');
    }
}
