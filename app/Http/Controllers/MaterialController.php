<?php

namespace App\Http\Controllers;

use App\Models\Material;
use Illuminate\Http\Request;

class MaterialController extends Controller
{
    public function index()
    {
        $materials = Material::paginate(10);
        return view('materials.index', compact('materials'));
    }

    public function create()
    {
        return view('materials.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'material_code' => 'required|unique:materials',
            'name' => 'required',
            'qty' => 'required|integer|min:1',
            'uom' => 'required'
        ]);

        Material::create($request->all());

        return redirect()->route('materials.index')->with('success', 'Material created successfully.');
    }

    public function edit(Material $material)
    {
        return view('materials.edit', compact('material'));
    }

    public function update(Request $request, Material $material)
    {
        $request->validate([
            'material_code' => 'required|unique:materials,material_code,' . $material->id,
            'name' => 'required',
            'qty' => 'required|integer|min:1',
            'uom' => 'required'
        ]);

        $material->update($request->all());

        return redirect()->route('materials.index')->with('success', 'Material updated successfully.');
    }


    public function destroy(Material $material)
    {
        $material->delete();
        return redirect()->route('materials.index')->with('success', 'Material deleted successfully.');
    }

    // public function importCsv(Request $request)
    // {
    //     // Validate uploaded file: must be CSV
    //     $request->validate([
    //         'file' => 'required|mimes:csv,txt|max:2048' // 最大 2MB
    //     ]);

    //     $file = $request->file('file');
    //     $results = []; // 用于记录每行的处理结果

    //     if (($handle = fopen($file->getRealPath(), 'r')) !== false) {
    //         $headerSkipped = false;

    //         while (($row = fgetcsv($handle, 1000, ',')) !== false) {
    //             if (!$headerSkipped) {
    //                 $headerSkipped = true; // skip the first header row
    //                 continue;
    //             }

    //             $code = $row[0] ?? null;
    //             $name = $row[1] ?? null;
    //             $description = $row[2] ?? null;
    //             $uom = $row[3] ?? null;

    //             // Check required fields
    //             if (!$code || !$name || !$uom) {
    //                 $results[] = "Row skipped: missing required fields (code, name, or uom)";
    //                 continue;
    //             }

    //             // Update description if code exists, otherwise create new record
    //             $material = Material::updateOrCreate(
    //                 ['material_code' => $code],
    //                 [
    //                     'name' => $name,       // only used if creating
    //                     'uom' => $uom,         // only used if creating
    //                     'description' => $description
    //                 ]
    //             );

    //             if ($material->wasRecentlyCreated) {
    //                 $results[] = "Row created: $code";
    //             } else {
    //                 $results[] = "Row updated (description only): $code";
    //             }
    //         }

    //         fclose($handle);
    //     }

    //     // Redirect back with results
    //     return redirect()->route('materials.index')
    //         ->with('import_results', $results)
    //         ->with('success', 'CSV processed successfully!');
    // }

    public function importCsv(Request $request)
    {
        // Validate uploaded file: must be CSV
        $request->validate([
            'file' => 'required|mimes:csv,txt|max:2048'
        ]);

        $file = $request->file('file');
        $results = [];
        $successCount = 0;
        $errorCount = 0;

        if (($handle = fopen($file->getRealPath(), 'r')) !== false) {
            $headerSkipped = false;

            while (($row = fgetcsv($handle, 1000, ',')) !== false) {
                if (!$headerSkipped) {
                    $headerSkipped = true; // skip header row
                    continue;
                }

                $code = $row[0] ?? null;
                $name = $row[1] ?? null;
                $description = $row[2] ?? null;
                $qty = $row[3] ?? null;
                $uom = $row[4] ?? null;

                // Check required fields
                if (!$code || !$name || !$uom) {
                    $results[] = "Row skipped: missing required fields (code, name, description, or uom)";
                    $errorCount++;
                    continue;
                }

                $material = \App\Models\Material::updateOrCreate(
                    ['material_code' => $code],
                    [
                        'name' => $name,
                        'uom' => $uom,
                        'qty' => (int) $qty,
                        'description' => $description
                    ]
                );

                if ($material->wasRecentlyCreated) {
                    $results[] = "Row created: $code";
                    $successCount++;
                } else {
                    $results[] = "Row updated: $code";
                    $successCount++;
                }
            }

            fclose($handle);
        }

        // Decide message type
        if ($successCount > 0) {
            return redirect()->route('materials.index')
                ->with('import_results', $results)
                ->with('success', "CSV processed: $successCount success, $errorCount errors.");
        } else {
            return redirect()->route('materials.index')
                ->with('import_results', $results)
                ->with('error', "CSV import failed: $errorCount errors, no rows imported.");
        }
    }
}
