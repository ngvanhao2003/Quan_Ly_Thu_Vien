@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>📚 Danh sách sách</h2>

        <!-- Thanh tìm kiếm -->
        <form class="form-inline mb-3 d-flex" method="GET" action="{{ route('saches.index') }}">
            <input
                type="text"
                name="q"
                class="form-control mr-2"
                placeholder="Tìm tên sách hoặc tác giả..."
                value="{{ request('q') }}"
                style="max-width:420px;"
            >
            <button type="submit" class="btn btn-outline-primary mr-2">Tìm</button>

            <a href="{{ route('saches.create') }}" class="btn btn-primary">+ Thêm sách</a>
        </form>
        <!-- /Thanh tìm kiếm -->

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Tên sách</th>
                    <th>Tác giả</th>

                    <!-- Cột Thể loại + icon lọc -->
                    <th>
                        Thể loại
                        <div class="dropdown d-inline">
                            <a class="text-secondary" href="#" data-bs-toggle="dropdown">
                                <i class="bi bi-funnel-fill"></i>
                            </a>

                            <div class="dropdown-menu p-2" style="min-width:220px;">
                                <strong>Lọc theo thể loại</strong>

                                <!-- Nút xem tất cả -->
                                <a class="dropdown-item mt-2"
                                   href="{{ route('saches.index') }}">
                                    Tất cả
                                </a>

                                <!-- Danh sách thể loại từ database -->
                                @foreach ($theloais as $tl)
                                    <a class="dropdown-item"
                                       href="{{ route('saches.index', ['the_loai' => $tl]) }}">
                                        {{ $tl }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </th>
                    <!-- /Cột thể loại -->

                    <th>Năm XB</th>
                    <th>Số lượng</th>
                    <th>Hành động</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($saches as $sach)
                    <tr>
                        <td>{{ $sach->ten_sach }}</td>
                        <td>{{ $sach->tac_gia }}</td>
                        <td>{{ $sach->the_loai }}</td>
                        <td>{{ $sach->nam_xuat_ban }}</td>
                        <td>{{ $sach->so_luong }}</td>

                        <td>
                            <a href="{{ route('saches.edit', $sach->id) }}" class="btn btn-warning btn-sm">Sửa</a>

                            <form action="{{ route('saches.destroy', $sach->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" onclick="return confirm('Xóa sách này?')">
                                    Xóa
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>

        </table>

        <div class="d-flex justify-content-center mt-3">
            {!! $saches->links('pagination::bootstrap-4') !!}
        </div>

    </div>
@endsection
