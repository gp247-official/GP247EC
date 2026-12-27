{{--
    Result of the order just placed: paid, waiting for the gateway, not paid yet (with a
    button to pay), cancelled, or settled outside the site.
--}}
@extends($GP247TemplatePath.'.layout')

@section('block_main_content')
@php
    // $orderResult (order, state, canPay) comes with gp247/shop 3.19; before that the page only thanks the shopper.
    $result = $orderResult ?? null;
    $state = $result->state ?? 'offline';
    $done = in_array($state, ['paid', 'offline'], true);
    $orderId = $result->order->id ?? session('orderID');
@endphp
<div class="lg:col-span-12 w-full max-w-2xl mx-auto">
    <div class="card overflow-hidden text-center" data-testid="storefront-order-success" data-state="{{ $state }}">
        <div class="ec-bar px-6 py-10">
            <div class="mx-auto mb-4 flex h-20 w-20 items-center justify-center rounded-full border-4 border-brand-500 bg-white">
                <svg class="w-10 h-10 text-brand-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">@if ($done)<path d="M5 13l4 4L19 7"/>@elseif ($state === 'canceled')<path d="M6 6l12 12M18 6L6 18"/>@else<path d="M12 7v5l3 3M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0"/>@endif</svg>
            </div>
            <h1 class="text-xl sm:text-2xl font-extrabold uppercase tracking-wide text-ink-900">{{ $title }}</h1>
            <p class="mt-2 text-sm text-ink-600">
                @if ($state === 'unpaid')
                    {{ gp247_language_quickly('checkout.unpaid_msg', 'Your order is saved but no payment was received.') }}
                @elseif ($state === 'confirming')
                    {{ gp247_language_quickly('checkout.confirming_msg', 'Thank you! We are waiting for the payment to be confirmed.') }}
                @elseif ($state === 'canceled')
                    {{ gp247_language_quickly('checkout.canceled_msg', 'This order was cancelled. Nothing more is to be paid.') }}
                @else
                    {{ gp247_language_render('checkout.order_success_msg') }}
                @endif
            </p>
        </div>
        <div class="px-6 py-8">
            <p class="inline-block rounded-sm border border-dashed border-brand-400 bg-brand-50 px-4 py-2 text-sm font-semibold text-brand-700">{{ gp247_language_render('checkout.order_success_order_info', ['order_id' => $orderId]) }}</p>
            @if ($result)
                <p class="mt-4 text-sm font-semibold text-ink-900" data-testid="storefront-order-result-total">{{ gp247_language_render('order.totals.total') }}: {{ gp247_currency_render_symbol($result->order->total, $result->order->currency) }}</p>
            @endif
            <div class="mt-6 flex flex-col sm:flex-row justify-center gap-3">
                @if ($result && $result->canPay)
                    <form method="POST" action="{{ gp247_route_front('order.pay') }}">
                        @csrf
                        <button type="submit" class="btn-primary w-full" data-testid="storefront-order-result-pay">{{ gp247_language_quickly('checkout.pay_now', 'Pay now') }}</button>
                    </form>
                @endif
                <a href="{{ gp247_route_front('front.home') }}" class="{{ $result && $result->canPay ? 'btn-outline' : 'btn-primary' }}">{{ gp247_language_quickly('action.continue_shopping', 'Continue shopping') }}</a>
                @if (function_exists('customer') && customer()->user())
                    <a href="{{ gp247_route_front('customer.order_list') }}" class="btn-outline">{{ gp247_language_render('customer.order_history') }}</a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
@endpush

@push('scripts')
@endpush
