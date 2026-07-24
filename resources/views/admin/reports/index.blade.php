@extends('layouts.admin')

@section('title', 'Reports')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h2 class="text-2xl font-bold">Reports</h2>
    <div class="flex gap-2">
        <a href="{{ route('admin.reports.export', ['type' => 'orders', 'format' => 'csv']) }}"
           class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-200 transition-colors">
            Export Orders CSV
        </a>
        <a href="{{ route('admin.reports.export', ['type' => 'products', 'format' => 'csv']) }}"
           class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-200 transition-colors">
            Export Products CSV
        </a>
    </div>
</div>

<!-- Period Filter -->
<div class="bg-white rounded-2xl p-4 mb-6">
    <div class="flex gap-2">
        @foreach(['daily' => 'Daily', 'weekly' => 'Weekly', 'monthly' => 'Monthly', 'yearly' => 'Yearly'] as $key => $label)
            <a href="{{ route('admin.reports.index', ['period' => $key]) }}"
               class="px-4 py-2 rounded-lg text-sm font-medium transition-colors {{ $period === $key ? 'bg-black text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-2xl p-6">
        <p class="text-sm text-gray-500">Total Revenue</p>
        <p class="text-2xl font-bold mt-1">${{ number_format($stats['total_revenue'], 2) }}</p>
    </div>
    <div class="bg-white rounded-2xl p-6">
        <p class="text-sm text-gray-500">Total Orders</p>
        <p class="text-2xl font-bold mt-1">{{ number_format($stats['total_orders']) }}</p>
    </div>
    <div class="bg-white rounded-2xl p-6">
        <p class="text-sm text-gray-500">Avg Order Value</p>
        <p class="text-2xl font-bold mt-1">${{ number_format($stats['avg_order_value'] ?? 0, 2) }}</p>
    </div>
    <div class="bg-white rounded-2xl p-6">
        <p class="text-sm text-gray-500">New Customers</p>
        <p class="text-2xl font-bold mt-1">{{ number_format($stats['total_customers']) }}</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Top Products -->
    <div class="bg-white rounded-2xl p-6">
        <h3 class="text-lg font-bold mb-4">Top Products</h3>
        <div class="space-y-3">
            @forelse($topProducts as $product)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-gray-200 rounded-lg overflow-hidden">
                            @if($product->images->count())
                                <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" alt="" class="w-full h-full object-cover">
                            @endif
                        </div>
                        <div>
                            <p class="font-medium text-sm">{{ $product->name }}</p>
                            <p class="text-xs text-gray-500">${{ number_format($product->price, 2) }}</p>
                        </div>
                    </div>
                    <span class="text-sm font-medium">{{ $product->order_items_count }} sold</span>
                </div>
            @empty
                <p class="text-gray-500 text-center py-4">No data available</p>
            @endforelse
        </div>
    </div>

    <!-- Top Customers -->
    <div class="bg-white rounded-2xl p-6">
        <h3 class="text-lg font-bold mb-4">Top Customers</h3>
        <div class="space-y-3">
            @forelse($topCustomers as $customer)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center">
                            <span class="text-sm font-medium text-gray-600">{{ substr($customer->name, 0, 1) }}</span>
                        </div>
                        <div>
                            <p class="font-medium text-sm">{{ $customer->name }}</p>
                            <p class="text-xs text-gray-500">{{ $customer->email }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-medium text-sm">${{ number_format($customer->orders_sum_total ?? 0, 2) }}</p>
                        <p class="text-xs text-gray-500">{{ $customer->orders_count }} orders</p>
                    </div>
                </div>
            @empty
                <p class="text-gray-500 text-center py-4">No data available</p>
            @endforelse
        </div>
    </div>

    <!-- Sales Chart -->
    <div class="bg-white rounded-2xl p-6">
        <h3 class="text-lg font-bold mb-4">Sales Over Time</h3>
        <div class="h-64">
            <canvas id="salesChart"></canvas>
        </div>
    </div>

    <!-- Low Stock -->
    <div class="bg-white rounded-2xl p-6">
        <h3 class="text-lg font-bold mb-4">Low Stock Products</h3>
        <div class="space-y-3">
            @forelse($lowStockProducts as $product)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div>
                        <p class="font-medium text-sm">{{ $product->name }}</p>
                        <p class="text-xs text-gray-500">SKU: {{ $product->sku }}</p>
                    </div>
                    <span class="px-2 py-1 text-xs rounded-full {{ $product->stock <= 5 ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800' }}">
                        {{ $product->stock }} left
                    </span>
                </div>
            @empty
                <p class="text-gray-500 text-center py-4">All products well stocked</p>
            @endforelse
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('salesChart');
    if (ctx) {
        const data = @json($salesData);
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: data.map(d => d.date),
                datasets: [{
                    label: 'Revenue',
                    data: data.map(d => d.revenue),
                    borderColor: '#000',
                    backgroundColor: 'rgba(0,0,0,0.1)',
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: value => '$' + value
                        }
                    }
                }
            }
        });
    }
</script>
@endsection
