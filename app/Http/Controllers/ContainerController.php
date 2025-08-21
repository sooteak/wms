<?php

namespace App\Http\Controllers;

use App\Models\Container;
use Illuminate\Http\Request;

class ContainerController extends Controller
{
    // 显示所有 Container
    public function index()
    {
        $containers = Container::orderBy('created_at', 'desc')->get();
        return view('containers.index', compact('containers'));
    }

    // 创建新 Container
    public function create()
    {
        return view('containers.create');
    }

    // 保存新 Container
    public function store(Request $request)
    {
        // 自动生成唯一箱子编号
        $containerCode = 'C' . now()->format('YmdHis') . rand(100, 999);

        Container::create([
            'container_code' => $containerCode,
        ]);

        return redirect()->route('containers.index')
            ->with('success', 'Container created successfully!');
    }

    // 删除 Container
    public function destroy($id)
    {
        $container = Container::findOrFail($id);
        $container->delete();

        return redirect()->route('containers.index')
            ->with('success', 'Container deleted successfully!');
    }
}

