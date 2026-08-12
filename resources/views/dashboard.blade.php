@extends('layouts.mainLayout')

@section('contect')
    <div class="page-header">
        <div>
            <h2 class="page-title">Dashboard</h2>
            <p class="page-subtitle">Overview of your store.</p>
        </div>
    </div>

    <div class="grid md:grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
        <div class="table-card" style="padding: 20px;">
            <p class="text-xs text-secondary">Products</p>
            <p class="text-2xl font-semibold text-white mt-1">{{ $stats['products'] }}</p>
        </div>
        <div class="table-card" style="padding: 20px;">
            <p class="text-xs text-secondary">Categories</p>
            <p class="text-2xl font-semibold text-white mt-1">{{ $stats['categories'] }}</p>
        </div>
        <div class="table-card" style="padding: 20px;">
            <p class="text-xs text-secondary">Brands</p>
            <p class="text-2xl font-semibold text-white mt-1">{{ $stats['brands'] }}</p>
        </div>
        <div class="table-card" style="padding: 20px;">
            <p class="text-xs text-secondary">Tags</p>
            <p class="text-2xl font-semibold text-white mt-1">{{ $stats['tags'] }}</p>
        </div>
        <div class="table-card" style="padding: 20px;">
            <p class="text-xs text-secondary">Out of Stock</p>
            <p class="text-2xl font-semibold text-rose-400 mt-1">{{ $stats['out_of_stock'] }}</p>
        </div>
    </div>

    <div class="table-card">
        <div class="card-body">
            <h3 class="text-lg font-semibold text-white mb-3">Recent Products</h3>
            <table class="data-table" style="width: 100%;">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Added</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentProducts as $product)
                        <tr>
                            <td>{{ $product->name }}</td>
                            <td>${{ number_format($product->regular_price, 2) }}</td>
                            <td>{{ ucfirst($product->status) }}</td>
                            <td class="text-secondary text-xs">{{ $product->created_at->diffForHumans() }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-secondary">No products yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
