@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">📚 Danh sách độc giả</h2>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="mb-3 text-end">
        <a href="{{ route('docgias.create') }}" class="btn btn-primary">➕ Thêm độc giả</a>
    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Họ tên</th>
                <th>Email</th>
                <th>SĐT</th>
                <th>Địa chỉ</th>
                <th>Ngày sinh</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($docgias as $docgia)
                <tr>
                    <td>{{ $docgia->id }}</td>
                    <td>{{ $docgia->ho_ten }}</td>
                    <td>{{ $docgia->email }}</td>
                    <td>{{ $docgia->so_dien_thoai }}</td>
                    <td>{{ $docgia->dia_chi }}</td>
                    <td>{{ $docgia->ngay_sinh }}</td>
                    <td>
                        <a href="{{ route('docgias.edit', $docgia->id) }}" class="btn btn-warning btn-sm">Sửa</a>
                        <form action="{{ route('docgias.destroy', $docgia->id) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Bạn có chắc muốn xóa?')">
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
        {!! $docgias->links('pagination::bootstrap-4') !!}
    </div>
</div>
@endsection
