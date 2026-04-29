@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-10">
    <h1 class="text-2xl font-semibold mb-6">Order #{{ $order->id }}</h1>

    <div class="bg-white shadow sm:rounded-lg p-6">
        <div class="mb-4">
            <strong>Customer:</strong> {{ $order->user?->name ?? '—' }} <br>
            <strong>Email:</strong> {{ $order->user?->email ?? '—' }} <br>
            <strong>Status:</strong> {{ ucfirst($order->status) }}
            <div class="mt-2">
                <form method="POST" action="{{ route('admin.orders.update', $order) }}">
                    @csrf
                    @method('PATCH')
                    <label for="status" class="sr-only">Status</label>
                    <select name="status" id="status" class="border rounded px-2 py-1">
                        @foreach(['pending','processing','shipped','completed','cancelled'] as $s)
                            <option value="{{ $s }}" {{ $order->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                    <button class="ml-2 inline-block px-3 py-1 bg-indigo-600 text-white rounded">Update</button>
                </form>
            </div>
        </div>

        <div class="mb-4">
            <h2 class="font-medium">Shipping Address</h2>
            <p class="text-sm text-gray-700">{{ $order->shipping_address ?? '—' }}</p>
        </div>

        <div>
            <h2 class="font-medium mb-2">Items</h2>
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Book</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Qty</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Unit</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($order->items as $item)
                    <tr>
                        <td class="px-4 py-2">{{ $item->book?->title ?? '—' }}</td>
                        <td class="px-4 py-2">{{ $item->quantity }}</td>
                        <td class="px-4 py-2">{{ number_format($item->unit_price, 2) }}</td>
                        <td class="px-4 py-2">{{ number_format($item->quantity * $item->unit_price, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4 text-right">
            <strong>Total:</strong> {{ number_format($order->total, 2) }}
        </div>
    </div>
</div>
@endsection
