<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CartEnquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartEnquiryController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'reference' => 'nullable|string|max:24',
            'status' => 'nullable|in:pending,confirmed,cancelled',
        ]);
        $enquiries = CartEnquiry::with('order:id,order_number')
            ->when($filters['reference'] ?? null, fn ($query, string $reference) => $query->where('reference', strtoupper($reference)))
            ->when($filters['status'] ?? null, fn ($query, string $status) => $query->where('status', $status))
            ->latest('id')->paginate(20)->withQueryString();

        return view('admin.enquiries.index', compact('enquiries'));
    }

    public function update(Request $request, CartEnquiry $enquiry): RedirectResponse
    {
        $data = $request->validate(['status' => 'required|in:pending,confirmed,cancelled']);
        $updated = CartEnquiry::whereKey($enquiry)->whereNull('order_id')->update($data);
        if (! $updated && $enquiry->refresh()->order_id) {
            return back()->withErrors(['status' => 'This enquiry already has an order.']);
        }

        return back()->with('success', 'Enquiry status updated.');
    }
}
