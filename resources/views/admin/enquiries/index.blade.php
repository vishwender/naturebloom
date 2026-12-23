@extends('admin.layout')
@section('title', 'WhatsApp Enquiries')
@section('page-title', 'WhatsApp Enquiries')
@section('content')
    <div class="admin-card enquiry-panel">
        <p class="enquiry-note">
            <i data-lucide="message-circle" aria-hidden="true"></i>
            Carts are saved before WhatsApp opens. Match the ID with an incoming message to confirm receipt.
        </p>
        <form method="get" action="{{ route('admin.enquiries.index') }}" class="admin-catalog-filters">
            <div class="admin-search-bar">
                <div>
                    <i data-lucide="search" aria-hidden="true"></i>
                    <input type="search" name="reference" value="{{ request('reference') }}" placeholder="Search by enquiry ID" aria-label="Enquiry ID" maxlength="24">
                </div>
            </div>
            <select name="status" aria-label="Filter by status" class="admin-filter-select">
                <option value="">All statuses</option>
                @foreach (['pending', 'confirmed', 'cancelled'] as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
            <div class="admin-filter-actions">
                <button class="btn btn-primary">Search</button>
                <a class="btn enquiry-secondary" href="{{ route('admin.enquiries.index') }}">Clear</a>
            </div>
        </form>
        <div class="admin-table-wrap">
            <table class="admin-table" aria-label="WhatsApp cart enquiries">
                <thead>
                    <tr><th>Enquiry</th><th>Customer</th><th>Requested items</th><th>Status</th><th>Order</th></tr>
                </thead>
                <tbody>
                    @forelse ($enquiries as $enquiry)
                        <tr class="enquiry-row">
                            <td data-label="Enquiry"><strong>{{ $enquiry->reference }}</strong><span class="admin-table-secondary">{{ $enquiry->created_at->timezone('Asia/Kolkata')->format('j M Y, g:i A') }} IST</span></td>
                            <td data-label="Customer"><strong>{{ $enquiry->customer_name ?: 'Guest' }}</strong><span class="admin-table-secondary">{{ $enquiry->phone ?: 'No phone provided' }}</span></td>
                            <td data-label="Requested items">
                                @foreach ($enquiry->items as $item)
                                    <div class="enquiry-item"><span>{{ $item['name'] }} @if ($item['variant_name'])({{ $item['variant_name'] }})@endif</span> <b>× {{ $item['quantity'] }}</b></div>
                                @endforeach
                            </td>
                            @if ($enquiry->order)
                                <td data-label="Status"><span class="order-status-badge status-confirmed">Confirmed</span></td>
                                <td data-label="Order"><a class="enquiry-link" href="{{ route('admin.orders.show', $enquiry->order) }}">{{ $enquiry->order->order_number }}</a></td>
                            @else
                                <td data-label="Status">
                                    <form class="enquiry-status" action="{{ route('admin.enquiries.update', $enquiry) }}" method="post">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" aria-label="Status for {{ $enquiry->reference }}" class="order-status-badge">
                                            @foreach (['pending', 'confirmed', 'cancelled'] as $status)
                                                <option value="{{ $status }}" @selected($enquiry->status === $status)>{{ ucfirst($status) }}</option>
                                            @endforeach
                                        </select>
                                        <button class="btn enquiry-secondary">Save</button>
                                    </form>
                                </td>
                                <td data-label="Order">
                                    @if ($enquiry->canConvert())
                                        <a class="enquiry-link" href="{{ route('admin.enquiries.convert', $enquiry) }}">Convert to order <i data-lucide="arrow-right" aria-hidden="true"></i></a>
                                    @else
                                        —
                                    @endif
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr><td colspan="5" class="admin-empty-table">No enquiries found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if ($enquiries->hasPages())
        <div class="admin-pagination">{{ $enquiries->links('components.store.pagination') }}</div>
    @endif
@endsection
