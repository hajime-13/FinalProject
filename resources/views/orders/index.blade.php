<x-app-layout>
    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight mb-0">{{ __('Orders (Order List)') }}</h2>
            <a href="{{ route('orders.create') }}" class="btn btn-primary">Add Order</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                <div class="p-6">
                    <form method="GET" class="row g-2 mb-3">
                        <div class="col-md-6">
                            <input type="text" name="q" class="form-control" placeholder="Search item name..." value="{{ $search }}">
                        </div>
                        <div class="col-md-3">
                            <button class="btn btn-outline-primary w-100">Search</button>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary w-100">Clear</a>
                        </div>
                    </form>

                    <table class="table table-bordered table-striped">
                        <thead class="table-light">
                            <tr>
                                <th>Item Name</th>
                                <th>Quantity</th>
                                <th>Price</th>
                                <th>Created Date</th>
                                <th style="width:160px">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $order)
                                <tr>
                                    <td>{{ $order->item_name }}</td>
                                    <td>{{ $order->quantity }}</td>
                                    <td>{{ number_format((float)$order->price, 2) }}</td>
                                    <td>{{ $order->created_at?->format('Y-m-d') }}</td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('orders.edit', $order) }}" class="btn btn-sm btn-warning">Edit</a>
                                            <form method="POST" action="{{ route('orders.destroy', $order) }}" onsubmit="return confirm('Delete this order?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">No orders found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    {{ $orders->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

