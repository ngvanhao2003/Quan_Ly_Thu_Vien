<?php

namespace App\Http\Controllers;

use App\Models\DocGia;
use Illuminate\Http\Request;

class DocGiaController extends Controller
{
    // Hiển thị danh sách độc giả
    public function index()
    {
        $docgias = DocGia::orderBy('id', 'desc')->paginate(3);
        return view('docgias.index', compact('docgias'));
    }


    // Hiển thị form thêm mới
    public function create()
    {
        return view('docgias.create');
    }

    // Lưu dữ liệu thêm mới
    public function store(Request $request)
    {
        $request->validate([
            'ho_ten' => 'required|string|max:255',
            'email' => 'required|email|unique:docgias,email',
        ]);

        DocGia::create($request->all());
        return redirect()->route('docgias.index')->with('success', 'Thêm độc giả thành công!');
    }

    // Hiển thị form sửa
    public function edit(DocGia $docgia)
    {
        return view('docgias.edit', compact('docgia'));
    }

    // Cập nhật dữ liệu
    public function update(Request $request, DocGia $docgia)
    {
        $request->validate([
            'ho_ten' => 'required|string|max:255',
            'email' => 'required|email|unique:docgias,email,' . $docgia->id,
        ]);

        $docgia->update($request->all());
        return redirect()->route('docgias.index')->with('success', 'Cập nhật thành công!');
    }

    // Xóa độc giả
    public function destroy(DocGia $docgia)
    {
        $docgia->delete();
        return redirect()->route('docgias.index')->with('success', 'Xóa thành công!');
    }
}
