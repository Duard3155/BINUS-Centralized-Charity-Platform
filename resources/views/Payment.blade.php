@extends('layouts.master')

@section('title', 'Payment - ' . $charity->charity_name . ' - Charity Hub')

@section('content')

@php
    $presets = [50000, 100000, 500000, 1000000];
    $rupiah = fn ($amount) => 'Rp' . number_format($amount, 0, ',', '.');
@endphp

<form
    action="{{ route('charities.pay.store', $charity->charity_id) }}"
    method="POST"
    class="payment-page"
    id="payment-form"
    novalidate
>
    @csrf

    <input type="hidden" name="contributed_fund" id="contributed_fund" value="{{ old('contributed_fund') }}">
    <input type="hidden" name="payment_method" id="payment_method" value="{{ old('payment_method') }}">

    @if ($errors->any())
        <div class="payment-errors">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- YOUR DONATION --}}
    <section class="payment-donation">

        <h2>Your Donation</h2>

        <div class="payment-amounts">

            @foreach ($presets as $preset)
                <button type="button" class="amount-button" data-amount="{{ $preset }}">
                    {{ $rupiah($preset) }}
                </button>
            @endforeach

            <div class="amount-other">
                <span>Rp</span>
                <input
                    type="number"
                    id="amount_other"
                    min="1000"
                    step="1000"
                    placeholder="Other"
                    aria-label="Other donation amount"
                >
            </div>

        </div>

    </section>

    {{-- CONTACT DETAILS, MESSAGE AND PAYMENT METHOD --}}
    <section class="payment-details">

        <div class="payment-column">

            <h2>Your Contact Details</h2>

            <div class="payment-field">
                <label for="first_name">First name*</label>
                <input type="text" id="first_name" name="first_name" value="{{ old('first_name') }}" maxlength="100" required>
            </div>

            <div class="payment-field">
                <label for="last_name">Last name*</label>
                <input type="text" id="last_name" name="last_name" value="{{ old('last_name') }}" maxlength="100" required>
            </div>

            <div class="payment-field">
                <label for="email">Email Address*</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" maxlength="255" required>
            </div>

            <div class="payment-field">
                <label for="phone">Phone Number*</label>
                <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" maxlength="20" required>
            </div>

            <h2 class="payment-subheading">How will you pay ?</h2>

            <div class="payment-methods">

                <button type="button" class="method-button" data-method="credit_card">
                    <svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <rect x="2" y="5" width="20" height="14" rx="2"></rect>
                        <path d="M2 10h20M6 15h4"></path>
                    </svg>
                    Credit/Debit Card
                </button>

                <button type="button" class="method-button" data-method="gopay">
                    <svg viewBox="0 0 24 24" width="26" height="26" aria-hidden="true">
                        <circle cx="12" cy="12" r="10" fill="#00AED6"></circle>
                        <circle cx="12" cy="12" r="4.5" fill="none" stroke="#fff" stroke-width="2"></circle>
                    </svg>
                    Gopay
                </button>

            </div>

        </div>

        <div class="payment-column">

            <h2>Your Message<span class="payment-optional">(Not required)</span></h2>

            <textarea
                name="message"
                id="message"
                maxlength="500"
                class="payment-message"
                aria-label="Your message"
            >{{ old('message') }}</textarea>

            <button type="submit" class="payment-submit">
                DONATE <span id="payment-total"></span>
            </button>

        </div>

    </section>

</form>

<script>
    (function () {
        var amountInput = document.getElementById('contributed_fund');
        var otherInput = document.getElementById('amount_other');
        var methodInput = document.getElementById('payment_method');
        var totalLabel = document.getElementById('payment-total');
        var amountButtons = document.querySelectorAll('.amount-button');
        var methodButtons = document.querySelectorAll('.method-button');

        function formatRupiah(value) {
            return 'Rp' + Number(value).toLocaleString('id-ID');
        }

        function showTotal() {
            totalLabel.textContent = amountInput.value ? '- ' + formatRupiah(amountInput.value) : '';
        }

        function selectPreset(amount) {
            amountInput.value = amount;
            otherInput.value = '';

            amountButtons.forEach(function (button) {
                button.classList.toggle('active', button.dataset.amount === String(amount));
            });

            showTotal();
        }

        amountButtons.forEach(function (button) {
            button.addEventListener('click', function () {
                selectPreset(button.dataset.amount);
            });
        });

        otherInput.addEventListener('input', function () {
            amountInput.value = otherInput.value;

            amountButtons.forEach(function (button) {
                button.classList.remove('active');
            });

            showTotal();
        });

        methodButtons.forEach(function (button) {
            button.addEventListener('click', function () {
                methodInput.value = button.dataset.method;

                methodButtons.forEach(function (other) {
                    other.classList.toggle('active', other === button);
                });
            });
        });

        // Restore the previous choices if the form comes back with errors
        var oldAmount = amountInput.value;

        if (oldAmount) {
            var matchesPreset = Array.prototype.some.call(amountButtons, function (button) {
                return button.dataset.amount === String(parseInt(oldAmount, 10));
            });

            if (matchesPreset) {
                selectPreset(parseInt(oldAmount, 10));
            } else {
                otherInput.value = oldAmount;
                showTotal();
            }
        }

        if (methodInput.value) {
            methodButtons.forEach(function (button) {
                button.classList.toggle('active', button.dataset.method === methodInput.value);
            });
        }
    })();
</script>

@endsection
