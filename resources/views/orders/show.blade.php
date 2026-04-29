@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto py-10">
    <h1 class="text-2xl font-semibold mb-6">Order #{{ $order->id }}</h1>

    <div class="bg-white shadow sm:rounded-lg p-6">
        <div class="mb-4">
            <strong>Date:</strong> {{ $order->created_at->format('Y-m-d H:i') }}<br>
            <strong>Status:</strong> {{ ucfirst($order->status) }}
        </div>

        <div class="mb-4">
            <h2 class="font-medium">Items</h2>
            <ul class="divide-y divide-gray-200">
                @foreach($order->items as $item)
                <li class="py-3 flex justify-between">
                    <div>
                        <div class="text-sm font-medium text-gray-900">{{ $item->book?->title ?? '—' }}</div>
                        <div class="text-sm text-gray-500">Qty: {{ $item->quantity }}</div>
                    </div>
                    <div class="text-sm text-gray-900">{{ number_format($item->unit_price * $item->quantity, 2) }}</div>
                </li>
                @endforeach
            </ul>
        </div>

        <div class="text-right mt-4">
            <strong>Total:</strong> {{ number_format($order->total, 2) }}
        </div>
        @if(auth()->check() && $order->user_id === auth()->id() && $order->status === 'pending')
        <div class="mt-4 text-right">
            <form method="POST" action="{{ route('orders.cancel', $order) }}">
                @csrf
                <button type="submit" class="inline-block px-4 py-2 bg-red-600 text-white rounded">Cancel Order</button>
            </form>
        </div>
        @endif
    </div>
</div>
@endsection
