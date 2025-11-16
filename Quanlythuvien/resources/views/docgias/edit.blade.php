@extends('layouts.app')

@section('content')
    <div class="container">
        <h2 class="mb-4">✏️ Cập nhật thông tin độc giả</h2>

        <form action="{{ route('docgias.update', $docgia->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Họ tên</label>
                <input type="text" name="ho_ten" class="form-control" value="{{ $docgia->ho_ten }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ $docgia->email }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">SĐT</label>
                <input type="text" name="so_dien_thoai" class="form-control" value="{{ $docgia->so_dien_thoai }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Địa chỉ</label>
                <input type="text" name="dia_chi" class="form-control" value="{{ $docgia->dia_chi }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Ngày sinh</label>
                <input type="date" name="ngay_sinh" class="form-control" value="{{ $docgia->ngay_sinh }}">
            </div>

            <button type="submit" class="btn btn-primary">Cập nhật</button>
            <a href="{{ route('docgias.index') }}" class="btn btn-secondary">Quay lại</a>
        </form>
    </div>
@endsection
