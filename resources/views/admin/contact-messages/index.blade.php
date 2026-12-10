@extends('admin.layout')

@section('title', 'Contact Messages')
@section('page-title', 'Contact Messages')

@section('content')
    <div class="admin-card">
        <div class="admin-table-wrap">
            <table class="admin-table admin-contact-table" aria-label="Contact form submissions">
                <thead>
                    <tr>
                        <th scope="col">Name</th>
                        <th scope="col">Email</th>
                        <th scope="col">Phone</th>
                        <th scope="col">Subject</th>
                        <th scope="col">Message</th>
                        <th scope="col">Received (IST)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($messages as $message)
                        <tr>
                            <td>{{ $message->name }}</td>
                            <td>{{ $message->email }}</td>
                            <td>{{ $message->phone ?: '—' }}</td>
                            <td>{{ $message->subject }}</td>
                            <td class="admin-contact-message">{{ $message->message }}</td>
                            <td>
                                <time datetime="{{ $message->created_at->toAtomString() }}">
                                    {{ $message->created_at->timezone('Asia/Kolkata')->format('j M Y, g:i A') }}
                                </time>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="admin-empty-table">No contact messages yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($messages->hasPages())
        <div class="admin-pagination">
            {{ $messages->links('components.store.pagination') }}
        </div>
    @endif
@endsection
