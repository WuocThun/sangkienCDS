<x-app-layout>
    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="mb-6">
                <h1 class="text-2xl font-bold text-green-800">
                    QUẢN LÝ HẠCH TOÁN TGSX
                </h1>

                <p class="text-gray-500 mt-1">
                    Nhập liệu và theo dõi tình hình tăng gia sản xuất
                </p>
            </div>

            @if(session('success'))
                <div class="mb-4 rounded-lg bg-green-100 p-4 text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-4 rounded-lg bg-red-100 p-4 text-red-700">
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- FORM NHẬP LIỆU --}}
            <div class="bg-white rounded-xl shadow p-6 mb-6">

                <h2 class="text-lg font-semibold mb-5 text-gray-800">
                    THÊM SỐ LIỆU TGSX
                </h2>

                <form method="POST" action="{{ route('tgsx.store') }}">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                        <div>
                            <label class="block text-sm font-medium mb-1">
                                Ngày tháng
                            </label>

                            <input type="date"
                                name="entry_date"
                                value="{{ old('entry_date', now()->format('Y-m-d')) }}"
                                required
                                class="w-full rounded-lg border-gray-300">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1">
                                Nội dung
                            </label>

                            <input type="text"
                                name="content"
                                value="{{ old('content') }}"
                                placeholder="Ví dụ: Rau cải"
                                required
                                class="w-full rounded-lg border-gray-300">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1">
                                Đơn vị tính
                            </label>

                            <input type="text"
                                name="unit_name"
                                value="{{ old('unit_name') }}"
                                placeholder="kg, bó, con..."
                                class="w-full rounded-lg border-gray-300">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1">
                                Đơn giá
                            </label>

                            <input type="number"
                                name="unit_price"
                                value="{{ old('unit_price', 0) }}"
                                min="0"
                                step="0.01"
                                required
                                class="w-full rounded-lg border-gray-300">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1">
                                Số lượng
                            </label>

                            <input type="number"
                                name="quantity"
                                value="{{ old('quantity', 0) }}"
                                min="0"
                                step="0.001"
                                required
                                class="w-full rounded-lg border-gray-300">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1">
                                Thành tiền
                            </label>

                            <input type="text"
                                id="amount_display"
                                readonly
                                class="w-full rounded-lg bg-gray-100 border-gray-300">
                        </div>

                    </div>

                    <div class="mt-6 border-t pt-5">
                        <h3 class="font-semibold text-gray-800 mb-4">
                            THÔNG TIN PHÂN BỔ
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

                            <div>
                                <label class="block text-sm mb-1">
                                    SL nhập trạm chế biến, bếp ăn
                                </label>
                                <input type="number"
                                    name="processing_quantity"
                                    step="0.001"
                                    min="0"
                                    value="{{ old('processing_quantity', 0) }}"
                                    class="w-full rounded-lg border-gray-300">
                            </div>

                            <div>
                                <label class="block text-sm mb-1">
                                    Thành tiền nhập trạm
                                </label>
                                <input type="number"
                                    name="processing_amount"
                                    step="0.01"
                                    min="0"
                                    value="{{ old('processing_amount', 0) }}"
                                    class="w-full rounded-lg border-gray-300">
                            </div>

                            <div>
                                <label class="block text-sm mb-1">
                                    SL sử dụng khác
                                </label>
                                <input type="number"
                                    name="other_quantity"
                                    step="0.001"
                                    min="0"
                                    value="{{ old('other_quantity', 0) }}"
                                    class="w-full rounded-lg border-gray-300">
                            </div>

                            <div>
                                <label class="block text-sm mb-1">
                                    Thành tiền sử dụng khác
                                </label>
                                <input type="number"
                                    name="other_amount"
                                    step="0.01"
                                    min="0"
                                    value="{{ old('other_amount', 0) }}"
                                    class="w-full rounded-lg border-gray-300">
                            </div>

                        </div>
                    </div>

                    <div class="mt-5">
                        <label class="block text-sm font-medium mb-1">
                            Ghi chú
                        </label>

                        <textarea name="note"
                            rows="2"
                            class="w-full rounded-lg border-gray-300"
                            placeholder="Nhập ghi chú nếu có">{{ old('note') }}</textarea>
                    </div>

                    <div class="mt-5 flex justify-end">
                        <button type="submit"
                            class="bg-green-700 hover:bg-green-800 text-white px-6 py-3 rounded-lg font-semibold">
                            LƯU SỐ LIỆU
                        </button>
                    </div>

                </form>
            </div>

            {{-- DANH SÁCH SỐ LIỆU --}}
            <div class="bg-white rounded-xl shadow p-6">

                <h2 class="text-lg font-semibold mb-4">
                    DANH SÁCH SỐ LIỆU ĐÃ NHẬP
                </h2>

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
                                        {{ $entry->entry_date->format('d/m/Y') }}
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
                                        {{ number_format((float)$entry->amount, 0, ',', '.') }}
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

    <script>
        const price = document.querySelector('[name="unit_price"]');
        const quantity = document.querySelector('[name="quantity"]');
        const amount = document.getElementById('amount_display');

        function calculateAmount() {
            const total = (Number(price.value) || 0) *
                          (Number(quantity.value) || 0);

            amount.value = new Intl.NumberFormat('vi-VN').format(total);
        }

        price.addEventListener('input', calculateAmount);
        quantity.addEventListener('input', calculateAmount);

        calculateAmount();
    </script>
</x-app-layout>