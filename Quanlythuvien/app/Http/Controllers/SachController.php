<?php

namespace App\Http\Controllers;

use App\Models\Sach;
use Illuminate\Http\Request;

class SachController extends Controller
{
    // Hiển thị danh sách sách
    public function index(Request $request)
    {
        $search = $request->input('q');
        $filterTheLoai = $request->input('the_loai');

        $query = Sach::query();

        // Tìm kiếm theo tên hoặc tác giả
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('ten_sach', 'like', '%' . $search . '%')
                  ->orWhere('tac_gia', 'like', '%' . $search . '%');
            });
        }

        // Lọc theo thể loại
        if (!empty($filterTheLoai)) {
            $query->where('the_loai', $filterTheLoai);
        }

        // Phân trang
        $saches = $query->orderBy('id', 'desc')
                        ->paginate(5)
                        ->appends($request->query());

        // Lấy danh sách thể loại unique
        $theloais = Sach::select('the_loai')->distinct()->pluck('the_loai');

        return view('saches.index', compact('saches', 'theloais'));
    }

    // Hiển thị form thêm mới
    public function create()
    {
        return view('saches.create');
    }

    // Lưu sách mới
    public function store(Request $request)
    {
        $request->validate([
            'ten_sach' => 'required',
            'tac_gia' => 'required',
            'the_loai' => 'nullable',
            'nam_xuat_ban' => 'nullable|integer',
            'so_luong' => 'nullable|integer',
        ]);

        Sach::create($request->all());
        return redirect()->route('saches.index')->with('success', 'Thêm sách thành công!');
    }

    // Hiển thị form sửa
    public function edit(Sach $sach)
    {
        return view('saches.edit', compact('sach'));
    }

    // Cập nhật sách
    public function update(Request $request, Sach $sach)
    {
        $request->validate([
            'ten_sach' => 'required',
            'tac_gia'  => 'required',
        ]);

        $sach->update($request->all());
        return redirect()->route('saches.index')->with('success', 'Cập nhật sách thành công!');
    }

    // Xóa sách
    public function destroy(Sach $sach)
    {
        $sach->delete();
        return redirect()->route('saches.index')->with('success', 'Xóa sách thành công!');
    }
}
