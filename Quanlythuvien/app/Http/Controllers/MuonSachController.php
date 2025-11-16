<?php

namespace App\Http\Controllers;

use App\Models\MuonSach;
use App\Models\DocGia;
use App\Models\Sach;
use Illuminate\Http\Request;

class MuonSachController extends Controller
{
    // Hiển thị danh sách phiếu mượn
    public function index()
    {
        $muons = MuonSach::with(['docgia', 'sach'])
                    ->orderBy('id', 'desc')
                    ->paginate(5);

        return view('muonsaches.index', compact('muons'));
    }


    // Form thêm phiếu mượn
    public function create()
    {
        $docgias = DocGia::all();
        $saches = Sach::all();

        return view('muonsaches.create', compact('docgias', 'saches'));
    }

    // Lưu phiếu mượn
    public function store(Request $request)
    {
        $request->validate([
            'docgia_id' => 'required|exists:docgias,id',
            'sach_id' => 'required|exists:saches,id',
            'ngay_muon' => 'required|date',
            'ngay_tra' => 'nullable|date|after_or_equal:ngay_muon',
        ]);

        // Tự động set trạng thái là 'dang_muon' khi tạo mới
        $data = $request->all();
        $data['trang_thai'] = 'dang_muon';

        MuonSach::create($data);

        return redirect()->route('muonsaches.index')->with('success', 'Thêm phiếu mượn thành công!');
    }

    // Form sửa
    public function edit(MuonSach $muonsach)
    {
        $docgias = DocGia::all();
        $saches = Sach::all();

        return view('muonsaches.edit', compact('muonsach', 'docgias', 'saches'));
    }

    // Cập nhật phiếu mượn
    public function update(Request $request, MuonSach $muonsach)
    {
        $request->validate([
            'docgia_id' => 'required|exists:docgias,id',
            'sach_id' => 'required|exists:saches,id',
            'ngay_muon' => 'required|date',
            'ngay_tra' => 'nullable|date|after_or_equal:ngay_muon',
            'trang_thai' => 'required|in:dang_muon,da_tra',  // ✅ Thêm dòng này
        ]);

        $muonsach->update($request->all());

        return redirect()->route('muonsaches.index')->with('success', 'Cập nhật thành công!');
    }

    // Xóa
    public function destroy(MuonSach $muonsach)
    {
        $muonsach->delete();
        return redirect()->route('muonsaches.index')->with('success', 'Xóa phiếu mượn thành công!');
    }
}
