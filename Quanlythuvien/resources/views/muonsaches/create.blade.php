@extends('layouts.app')

@section('content')
    <div class="container">
        <h2 class="mb-4">➕ Tạo phiếu mượn</h2>

        <form action="{{ route('muonsaches.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Độc giả</label>
                <select name="docgia_id" class="form-control" required>
                    <option value="">-- Chọn độc giả --</option>
                    @foreach ($docgias as $dg)
                        <option value="{{ $dg->id }}">{{ $dg->ho_ten }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Sách</label>
                <select name="sach_id" class="form-control" required>
                    <option value="">-- Chọn sách --</option>
                    @foreach ($saches as $sach)
                        <option value="{{ $sach->id }}">{{ $sach->ten_sach }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Ngày mượn</label>
                <input type="date" name="ngay_muon" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Ngày trả</label>
                <input type="date" name="ngay_tra" class="form-control">
            </div>

            <button class="btn btn-success">Lưu phiếu mượn</button>
            <a href="{{ route('muonsaches.index') }}" class="btn btn-secondary">Quay lại</a>
        </form>
    </div>
@endsection
