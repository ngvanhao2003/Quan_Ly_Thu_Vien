@extends('layouts.app')

@section('content')
    <div class="container">
        <h2 class="mb-4">➕ Thêm độc giả mới</h2>

        <form action="{{ route('docgias.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Họ tên</label>
                <input type="text" name="ho_ten" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">SĐT</label>
                <input type="text" name="so_dien_thoai" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Địa chỉ</label>
                <input type="text" name="dia_chi" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Ngày sinh</label>
                <input type="date" name="ngay_sinh" class="form-control">
            </div>

            <button type="submit" class="btn btn-success">Lưu</button>
            <a href="{{ route('docgias.index') }}" class="btn btn-secondary">Quay lại</a>
        </form>
    </div>
@endsection
