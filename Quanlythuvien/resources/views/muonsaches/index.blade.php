@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">📚 Danh sách phiếu mượn</h2>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="text-end mb-3">
        <a href="{{ route('muonsaches.create') }}" class="btn btn-primary">➕ Tạo phiếu mượn</a>
    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Độc giả</th>
            <th>Sách</th>
            <th>Ngày mượn</th>
            <th>Ngày trả</th>
            <th>Trạng thái</th>
            <th>Hành động</th>
        </tr>
        </thead>

        <tbody>
        @foreach ($muons as $muon)
            <tr>
                <td>{{ $muon->id }}</td>
                <td>{{ $muon->docgia->ho_ten }}</td>
                <td>{{ $muon->sach->ten_sach }}</td>
                <td>{{ $muon->ngay_muon }}</td>
                <td>{{ $muon->ngay_tra ?? 'Chưa trả' }}</td>
                <td>
                    <span class="badge bg-{{ $muon->trang_thai == 'dang_muon' ? 'warning' : 'success' }}">
                        {{ $muon->trang_thai == 'dang_muon' ? 'Đang mượn' : 'Đã trả' }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('muonsaches.edit', $muon->id) }}" class="btn btn-warning btn-sm">Sửa</a>
                    <form action="{{ route('muonsaches.destroy', $muon->id) }}" method="POST"
                          class="d-inline"
                          onsubmit="return confirm('Bạn chắc muốn xóa phiếu mượn này?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Xóa</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>

    </table>

    <div class="d-flex justify-content-center mt-3">
        {!! $muons->links('pagination::bootstrap-4') !!}
    </div>

</div>
@endsection
