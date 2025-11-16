@extends('layouts.app')

@section('content')
<div class="container">
    <h2>✏️ Sửa thông tin sách</h2>
    <form method="POST" action="{{ route('saches.update', $sach->id) }}">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Tên sách</label>
            <input type="text" name="ten_sach" class="form-control" value="{{ $sach->ten_sach }}" required>
        </div>
        <div class="mb-3">
            <label>Tác giả</label>
            <input type="text" name="tac_gia" class="form-control" value="{{ $sach->tac_gia }}" required>
        </div>
        <div class="mb-3">
            <label>Thể loại</label>
            <input type="text" name="the_loai" class="form-control" value="{{ $sach->the_loai }}">
        </div>
        <div class="mb-3">
            <label>Năm xuất bản</label>
            <input type="number" name="nam_xuat_ban" class="form-control" value="{{ $sach->nam_xuat_ban }}">
        </div>
        <div class="mb-3">
            <label>Số lượng</label>
            <input type="number" name="so_luong" class="form-control" value="{{ $sach->so_luong }}">
        </div>
        <button type="submit" class="btn btn-primary">Cập nhật</button>
        <a href="{{ route('saches.index') }}" class="btn btn-secondary">Hủy</a>
    </form>
</div>
@endsection
