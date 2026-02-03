@extends('layouts.storefront')

@section('title', 'Order Complete')

@section('content')
    <div class="sf-card text-center mb-4">
        <h2>Thank you!</h2>
        <p>Your order #{{ $order->id }} has been placed.</p>
        <p>Status: <strong class="text-uppercase">{{ $order->status }}</strong></p>
        <p>Total: <strong>{{ number_format($order->total, 2) }}</strong></p>
        <a href="{{ route('home') }}" class="btn btn-primary sf-btn">Back to Home</a>
    </div>

    <div class="sf-card">
        <h5 class="mb-3">Order Items</h5>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th class="text-end">Price</th>
                        <th class="text-end">Qty</th>
                        <th class="text-end">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($order->items as $item)
                        <tr>
                            <td>{{ $item->product_name }}</td>
                            <td class="text-end">{{ number_format($item->price, 2) }}</td>
                            <td class="text-end">{{ $item->quantity }}</td>
                            <td class="text-end">{{ number_format($item->subtotal, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">No items found.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="2">Status</th>
                        <th colspan="2" class="text-end text-uppercase">{{ $order->status }}</th>
                    </tr>
                    <tr>
                        <th colspan="3" class="text-end">Total</th>
                        <th class="text-end">{{ number_format($order->total, 2) }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
@endsection
