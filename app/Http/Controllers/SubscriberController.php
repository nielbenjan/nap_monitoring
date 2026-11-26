<?php

namespace App\Http\Controllers;

use App\Models\Subscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SubscriberController extends Controller
{
    public function index(Request $request): View
    {
        $subscribers = Subscriber::query()
            ->when($request->filled('search'), fn ($query) => $query->where(function ($q) use ($request) {
                $term = '%'.$request->string('search').'%';
                $q->where('subscriber_name', 'like', $term)
                    ->orWhere('account_no', 'like', $term)
                    ->orWhere('subscriber_phone', 'like', $term);
            }))
            ->latest()->paginate(10)->withQueryString();

        return view('subscribers.index', compact('subscribers'));
    }

    public function create(): View
    {
        return view('subscribers.create', ['subscriber' => new Subscriber()]);
    }

    public function store(Request $request): RedirectResponse
    {
        Subscriber::create($this->validated($request));
        return to_route('subscribers.index')->with('success', 'Nadugang ang subscriber.');
    }

    public function edit(Subscriber $subscriber): View
    {
        return view('subscribers.edit', compact('subscriber'));
    }

    public function update(Request $request, Subscriber $subscriber): RedirectResponse
    {
        $subscriber->update($this->validated($request));
        return to_route('subscribers.index')->with('success', 'Na-update ang subscriber.');
    }

    public function destroy(Subscriber $subscriber): RedirectResponse
    {
        $subscriber->delete();
        return to_route('subscribers.index')->with('success', 'Na-archive ang subscriber.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'account_no' => ['nullable', 'string', 'max:6'],
            'serial_no' => ['nullable', 'string', 'max:50'],
            'subscriber_name' => ['required', 'string', 'max:100'],
            'subscriber_phone' => ['nullable', 'string', 'max:20'],
            'subscriber_email' => ['nullable', 'email', 'max:100'],
            'subscriber_address' => ['nullable', 'string', 'max:255'],
            'activation_date' => ['nullable', 'date'],
            'status' => ['required', 'in:ACTIVE,INACTIVE,SUSPENDED,DISCONNECTED'],
            'subscription_start_date' => ['nullable', 'date'],
            'billing_frequency' => ['required', 'in:monthly,quarterly,semi_annual,annual'],
            'next_billing_date' => ['nullable', 'date'],
            'auto_invoice' => ['sometimes', 'boolean'],
            'outstanding_balance' => ['nullable', 'numeric', 'min:0'],
            'credit_limit' => ['nullable', 'numeric', 'min:0'],
            'payment_terms' => ['required', 'in:prepaid,postpaid'],
        ]);

        $data['auto_invoice'] = $request->boolean('auto_invoice');

        return $data;
    }
}
