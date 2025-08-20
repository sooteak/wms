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
        // Validate uploaded file: must be CSV
        $request->validate([
            'file' => 'required|mimes:csv,txt|max:2048' // 最大 2MB
        ]);

        $file = $request->file('file');
        $results = []; // 用于记录每行的处理结果

        if (($handle = fopen($file->getRealPath(), 'r')) !== false) {
            $headerSkipped = false;

            while (($row = fgetcsv($handle, 1000, ',')) !== false) {
                if (!$headerSkipped) {
                    $headerSkipped = true; // skip the first header row
                    continue;
                }

                $code = $row[0] ?? null;
                $name = $row[1] ?? null;
                $description = $row[2] ?? null;
                $uom = $row[3] ?? null;

                // Check required fields
                if (!$code || !$name || !$uom) {
                    $results[] = "Row skipped: missing required fields (code, name, or uom)";
                    continue;
                }

                // Update description if code exists, otherwise create new record
                $material = MaterialDetail::updateOrCreate(
                    ['code' => $code],
                    [
                        'name' => $name,       // only used if creating
                        'uom' => $uom,         // only used if creating
                        'description' => $description
                    ]
                );

                if ($material->wasRecentlyCreated) {
                    $results[] = "Row created: $code";
                } else {
                    $results[] = "Row updated (description only): $code";
                }
            }

            fclose($handle);
        }

        // Redirect back with results
        return redirect()->route('material-details.index')
            ->with('import_results', $results)
            ->with('success', 'CSV processed successfully!');
    }

    public function edit($id)
    {
        $detail = MaterialDetail::findOrFail($id);
        return view('material_details.edit', compact('detail'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'description' => 'nullable|string|max:255',
        ]);

        $detail = MaterialDetail::findOrFail($id);
        $detail->update([
            'description' => $request->description,
        ]);

        return redirect()->route('material-details.index')
            ->with('success', 'Material detail updated successfully!');
    }

    public function destroy($id)
    {
        $detail = MaterialDetail::findOrFail($id);

        // 检查是否有关联的 material_lists
        if ($detail->lists()->exists()) {
            return redirect()->route('material-details.index')
                ->with('error', 'Cannot delete this detail because it is used in Material Lists.');
        }

        $detail->delete();

        return redirect()->route('material-details.index')
            ->with('success', 'Material detail deleted successfully!');
    }
}
