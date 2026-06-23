@extends('layouts.app')

@section('content')
    <div class="" style="margin-top: 120px; margin-bottom: 100px;">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h2 class="fw-bold text-dark" style="letter-spacing: 1px">Lịch sử đơn hàng của bạn</h2>
            </div>
        </div>

        <!-- Filter Buttons -->
        <div class="mb-4 text-center">
            <a href="{{ route('orderHistory') }}" class="btn btn-outline-secondary btn-sm mx-3 rounded-pill">Tất cả</a>
            <a href="{{ route('orders.filter', 1) }}" class="btn btn-warning btn-sm mx-3 rounded-pill">Chờ xác nhận</a>
            <a href="{{ route('orders.filter', 2) }}" class="btn btn-info btn-sm mx-3 rounded-pill">Chờ lấy hàng</a>
            <a href="{{ route('orders.filter', 3) }}" class="btn btn-primary btn-sm mx-3 rounded-pill">Đang lấy hàng</a>
            <a href="{{ route('orders.filter', 4) }}" class="btn btn-info btn-sm mx-3 rounded-pill">Đang vận chuyển</a>
            <a href="{{ route('orders.filter', 5) }}" class="btn btn-success btn-sm mx-3 rounded-pill">Giao thành công</a>
            <a href="{{ route('orders.filter', 6) }}" class="btn btn-danger btn-sm mx-3 rounded-pill">Đã hủy</a>
        </div>

        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-uppercase" style="font-size: 0.8rem; letter-spacing: 0.5px;">                   
                            <tr>
                                <th class="px-6 ps-4">Mã đơn</th>
                                <th class="px-6 ps-4">Sản phẩm</th>
                                <th class="px-6 py-4 text-right">Tổng tiền</th>
                                <th class="px-6 ps-4">Ngày đặt</th>
                                <th class="px-6 ps-4">Trạng thái</th>
                                <th class="px-6 py-4 text-center">Hành động</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                        @foreach($orders as $order)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 font-bold">#{{ $order->order_code ?? $order->id }}</td>
                                <td class="px-6 py-4">
                                    <div class="fw-medium">{{ $order->orderItems->first()?->productVariant?->product?->product_name ?? 'N/A' }}</div>
                                    @if($order->orderItems->count() > 1)
                                        <small class="text-muted">+{{ $order->orderItems->count() - 1 }} sản phẩm khác</small>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right font-medium">{{ number_format($order->total_amount) }} VNĐ</td>
                                <td class="text-muted" style="font-size: 0.9rem;">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                <td class="px-6 py-4">
                                    @php
                                        $statusClass = match($order->status_id) {
                                            1 => 'bg-warning',
                                            2,3 => 'bg-info',
                                            4 => 'bg-primary',
                                            5 => 'bg-success',
                                            6 => 'bg-danger',
                                            default => 'bg-secondary'
                                        };
                                    @endphp
                                    <span class="badge {{ $statusClass }} px-2 py-1 text-[10px] uppercase bg-gray-100">
                                        {{ $order->status->status_name }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <a href="{{ route('orderDetail', $order) }}" class="btn btn-success btn-sm rounded-pill px-3">
                                        <i class="fa-solid fa-eye"></i> Chi tiết
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="mt-4 d-flex justify-content-center">
            {{ $orders->links() }}
        </div>
    </div>
@endsection
