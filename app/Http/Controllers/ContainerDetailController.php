<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContainerDetail;
use App\Models\Container;

class ContainerDetailController extends Controller
{
    // 显示某个 container 的详情
    public function index($containerId)
    {
        $container = Container::with('details.material')->findOrFail($containerId);
        return view('containers.details.index', compact('container'));
    }

    // 添加 detail
    public function store(Request $request, $containerId)
    {
        $request->validate([
            'material_id' => 'required|exists:materials,id',
            'qty' => 'required|integer|min:1',
            'location' => 'nullable|string',
        ]);

        ContainerDetail::create([
            'container_id' => $containerId,
            'material_id' => $request->material_id,
            'qty' => $request->qty,
            'location' => $request->location,
        ]);

        return redirect()->route('containers.details.index', $containerId)
            ->with('success', 'Detail added successfully!');
    }

    // 删除 detail
    public function destroy($id)
    {
        $detail = ContainerDetail::findOrFail($id);
        $containerId = $detail->container_id;
        $detail->delete();

        return redirect()->route('containers.details.index', $containerId)
            ->with('success', 'Detail deleted successfully!');
    }
}

