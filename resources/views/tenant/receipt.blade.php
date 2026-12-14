@extends('layouts.tenant')

@section('title', 'Struk Pembayaran ' . $invoice->invoice_code)

@section('content')
    @php
        $displayRoom = $invoice->contract?->room ?? $room;
        $roomNumber = $displayRoom?->room_number ?? '-';
        $roomType = $displayRoom?->room_type ?? '-';
        $periodLabel = \Carbon\Carbon::create($invoice->period_year, $invoice->period_month, 1)->locale('id')->translatedFormat('F Y');
        $dueDateLabel = $invoice->due_date->locale('id')->translatedFormat('j M Y');
        $paymentDateLabel = $latestPayment?->payment_date
            ? $latestPayment->payment_date->locale('id')->translatedFormat('j M Y, H:i')
            : 'Belum dibayar';
        $paymentMethodLabel = $latestPayment?->payment_method ?? 'Transfer Bank';
        $verifierName = $latestPayment?->verifiedByUser?->name ?? 'Admin koStay';
        $proofUrl = $latestPayment?->proof_file ? asset('storage/' . $latestPayment->proof_file) : null;

        $totalAmount = (float) $invoice->amount_due;
        $roomMonthlyPrice = (float) ($displayRoom?->monthly_price ?? $totalAmount);
        $extraAdjustment = $totalAmount - $roomMonthlyPrice;
    @endphp

    <style>
        @media print {
            body {
                background: #ffffff !important;
                color: #111827 !important;
            }
            aside, header, .no-print, #paymentModal, #sidebarBackdrop {
                display: none !important;
            }
            .lg\:pl-\[16\.5rem\] {
                padding-left: 0 !important;
            }
            main {
                padding: 0 !important;
                max-width: 100% !important;
            }
            .receipt-printable {
                background: #ffffff !important;
                color: #111827 !important;
                border: 1px solid #d1d5db !important;
                box-shadow: none !important;
            }
            .receipt-printable * {
                color: #111827 !important;
                border-color: #d1d5db !important;
                background-color: transparent !important;
            }
        }
    </style>

    <div class="no-print flex flex-wrap items-center justify-between gap-3">
        <div>
            <div class="flex items-center gap-2 text-xs text-kostay-subtext mb-1">
                <a href="{{ route('tenant.invoices.index') }}" class="hover:text-kostay-tertiary transition-colors">Daftar Tagihan</a>
                <span>/</span>
                <a href="{{ route('tenant.invoices.show', $invoice) }}" class="hover:text-kostay-tertiary transition-colors">{{ $invoice->invoice_code }}</a>
                <span>/</span>
                <span class="text-kostay-primary font-semibold">Struk Pembayaran</span>
            </div>
            <h1 class="text-2xl font-extrabold text-white tracking-tight">Struk Pembayaran Digital</h1>
        </div>

        <a
            href="{{ route('tenant.invoices.show', $invoice) }}"
            class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-semibold bg-kostay-surface hover:bg-kostay-cardHover text-kostay-tertiary border border-kostay-cardBorder transition-colors"
        >
            <span aria-hidden="true">&larr;</span>
            <span>Kembali ke Detail Pembayaran</span>
        </a>
    </div>

    <div class="max-w-4xl mx-auto">
        @include('tenant.partials.receipt-card', [
            'receiptCode' => 'STRUK-' . $invoice->invoice_code,
            'invoiceCode' => $invoice->invoice_code,
            'status' => $invoice->status,
            'isDemoMode' => false,
            'tenantName' => $user->name,
            'tenantEmail' => $user->email,
            'tenantPhone' => $user->phone_number,
            'roomNumber' => $roomNumber,
            'roomType' => $roomType,
            'periodLabel' => $periodLabel,
            'dueDateLabel' => $dueDateLabel,
            'paymentDateLabel' => $paymentDateLabel,
            'paymentMethodLabel' => $paymentMethodLabel,
            'verifierName' => $verifierName,
            'roomMonthlyPrice' => $roomMonthlyPrice,
            'extraAdjustment' => $extraAdjustment,
            'totalAmount' => $totalAmount,
            'proofUrl' => $proofUrl,
            'standaloneReceiptUrl' => null,
        ])
    </div>
@endsection
