<?php

namespace App\Http\Controllers;

use App\Models\Container;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;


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
        $serialNo = 'C' . now()->format('YmdHis');

        // 生成 QRCode (GD)
        $qrcode = base64_encode(
            QrCode::format('png')
                ->size(200)
                ->errorCorrection('H')
                ->generate($serialNo, 'gd') // ✅ 使用 GD
        );


        $container = Container::create([
            'serial_no' => $serialNo,
            'location' => $request->location,
            'qrcode' => $qrcode, // 存二维码的 base64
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

    public function print(Request $request)
    {
        $request->validate([
            'selected' => 'required|array',
        ]);

        $containers = Container::whereIn('id', $request->selected)->get();

        // 强制指定 image backend 为 gd
        $pdf = Pdf::setOptions([
            'isRemoteEnabled' => true,
            'isHtml5ParserEnabled' => true,
            'imageBackend' => 'gd',
        ])->loadView('containers.print', compact('containers'));

        return $pdf->download('containers.pdf');
    }
}
