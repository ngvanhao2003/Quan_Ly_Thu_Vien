@extends('layouts.app')

@section('content')
<div class="container">
    <h2>➕ Thêm sách mới</h2>
    <form method="POST" action="{{ route('saches.store') }}">
        @csrf
        <div class="mb-3">
            <label>Tên sách</label>
            <input type="text" name="ten_sach" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Tác giả</label>
            <input type="text" name="tac_gia" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Thể loại</label>
            <input type="text" name="the_loai" class="form-control">
        </div>
        <div class="mb-3">
            <label>Năm xuất bản</label>
            <input type="number" name="nam_xuat_ban" class="form-control">
        </div>
        <div class="mb-3">
            <label>Số lượng</label>
            <input type="number" name="so_luong" class="form-control" value="1">
        </div>
        <button type="submit" class="btn btn-success">Lưu</button>
        <a href="{{ route('saches.index') }}" class="btn btn-secondary">Hủy</a>
    </form>
</div>
@endsection
