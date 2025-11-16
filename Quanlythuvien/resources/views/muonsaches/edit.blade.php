@extends('layouts.app')

@section('content')
    <div class="container">
        <h2 class="mb-4">✏️ Sửa phiếu mượn</h2>

        <form action="{{ route('muonsaches.update', $muonsach->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Độc giả</label>
                <select name="docgia_id" class="form-control" required>
                    @foreach ($docgias as $dg)
                        <option value="{{ $dg->id }}" {{ $muonsach->docgia_id == $dg->id ? 'selected' : '' }}>
                            {{ $dg->ho_ten }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Sách</label>
                <select name="sach_id" class="form-control" required>
                    @foreach ($saches as $sach)
                        <option value="{{ $sach->id }}" {{ $muonsach->sach_id == $sach->id ? 'selected' : '' }}>
                            {{ $sach->ten_sach }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Ngày mượn</label>
                <input type="date" name="ngay_muon" class="form-control" value="{{ $muonsach->ngay_muon }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Ngày trả</label>
                <input type="date" name="ngay_tra" class="form-control" value="{{ $muonsach->ngay_tra }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Ghi chú</label>
                <textarea name="ghichu" class="form-control" rows="3">{{ $muonsach->ghichu }}</textarea>
            </div>

            <button class="btn btn-primary">Cập nhật</button>
            <a href="{{ route('muonsaches.index') }}" class="btn btn-secondary">Quay lại</a>
        </form>
    </div>
@endsection
