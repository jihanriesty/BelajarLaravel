<x-app-layout>
    <div class="bg-[#f6f1eb] min-h-screen py-12">
        <div class="max-w-6xl mx-auto px-6">

            <h1 class="text-2xl font-light mb-10 tracking-wide">Pesanan Saya</h1>

            <div class="bg-white shadow-sm">
                <table class="w-full text-sm">
                    <thead class="border-b">
                        <tr class="text-left">
                            <th class="p-4">Order ID</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-b">
                            <td class="p-4">#ORD001</td>
                            <td>10 Feb 2026</td>
                            <td>Rp 599.000</td>
                            <td class="text-green-600">Selesai</td>
                        </tr>

                        <tr>
                            <td class="p-4">#ORD002</td>
                            <td>12 Feb 2026</td>
                            <td>Rp 299.000</td>
                            <td class="text-yellow-600">Diproses</td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>
