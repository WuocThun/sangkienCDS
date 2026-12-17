@extends('layouts.app')
@section('title', 'Danh sách TGSX')
@section('content')

    <div class="tgsx-index">

        <div class="tgsx-index-header">
            <h1 class="tgsx-index-title">Danh sách TGSX</h1>
        </div>

        <div class="tgsx-index-content">

            <form method="GET" action="{{ route('tgsx.index') }}" class="tgsx-filter-form">

                <label for="filter_date" class="tgsx-filter-label">
                    Lọc theo ngày:
                </label>

                <input
                    type="date"
                    id="filter_date"
                    name="filter_date"
                    value="{{ request('filter_date') }}"
                    class="tgsx-filter-input"
                >

                <button type="submit" class="tgsx-filter-button">
                    Lọc
                </button>

            </form>

<div class="flex justify-between items-center mb-4">
                    <h2 class="text-lg font-semibold">Danh sách TGSX</h2>
                    <a href="{{ route('tgsx.store') }}"
                       class="bg-green-800 text-white px-4 py-2 rounded hover:bg-green-700">
                        Thêm mới
                    </a>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm border-collapse">

                        <thead class="bg-green-800 text-white">
                            <tr>
                                <th class="p-3 border">Ngày</th>
                                <th class="p-3 border">Nội dung</th>
                                <th class="p-3 border">ĐVT</th>
                                <th class="p-3 border">Đơn giá</th>
                                <th class="p-3 border">Số lượng</th>
                                <th class="p-3 border">Thành tiền</th>
                                <th class="p-3 border">Nhập trạm</th>
                                <th class="p-3 border">Sử dụng khác</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($entries as $entry)
                                <tr class="hover:bg-gray-50">
                                    <td class="p-3 border">
                                        {{ \Carbon\Carbon::parse($entry->entry_date)->format('d/m/Y') }}
                                    </td>

                                    <td class="p-3 border">
                                        {{ $entry->content }}
                                    </td>

                                    <td class="p-3 border">
                                        {{ $entry->unit_name }}
                                    </td>

                                    <td class="p-3 border text-right">
                                        {{ number_format((float)$entry->unit_price, 0, ',', '.') }}
                                    </td>

                                    <td class="p-3 border text-right">
                                        {{ number_format((float)$entry->quantity, 3, ',', '.') }}
                                    </td>

                                    <td class="p-3 border text-right font-semibold">
                                        {{ number_format((float)($entry->amount ?? ((float)$entry->unit_price * (float)$entry->quantity)), 0, ',', '.') }}
                                    </td>

                                    <td class="p-3 border text-right">
                                        {{ number_format((float)$entry->processing_amount, 0, ',', '.') }}
                                    </td>

                                    <td class="p-3 border text-right">
                                        {{ number_format((float)$entry->other_amount, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8"
                                        class="p-6 text-center text-gray-500">
                                        Chưa có dữ liệu TGSX.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                <div class="mt-4">
                    {{ $entries->links() }}
                </div>

            </div>

        </div>
    </div>

@endsection

@push('scripts')
    <script>
        const price = document.querySelector('[name="unit_price"]');
        const quantity = document.querySelector('[name="quantity"]');
        const amount = document.getElementById('amount_display');

        if (price && quantity && amount) {
        function calculateAmount() {
            const total = (Number(price.value) || 0) *
                          (Number(quantity.value) || 0);

            amount.value = new Intl.NumberFormat('vi-VN').format(total);
        }

        price.addEventListener('input', calculateAmount);
        quantity.addEventListener('input', calculateAmount);

        calculateAmount();
        }
    </script>
@endpush