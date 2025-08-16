@extends('layouts.app')

@section('content')
<link href="{{ asset('css/cart.css') }}" rel="stylesheet">

<?php
if (session('cart') == null) {
    session()->put('cart', array());
}

$total = 0.0;
if (!empty(session('cart'))) {
    foreach (session('cart') as $key => $value) {
        $total += ($value['price'] * $value['quantity']);
    }
}
?>

<div class="cart-container">
    <h1 class="cart-header">
        <div class="cart-title">
            <span class="mr-5">My Cart</span>
            <svg xmlns="http://www.w3.org/2000/svg" class="cart-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
        </div>
        @if (!empty(session('cart')))
        <div class="cart-total">
            <span>Total: TK{{ number_format((float)$total, 2, '.', '') }}</span>
        </div>
        @endif
    </h1>

    @if (count(session('cart')) != 0)
    <div class="cart-items">
        @foreach (session('cart') as $food)
        <div class="cart-item">
            <div class="cart-item-content">
                <img class="cart-item-image" src="{{ $food['picture'] }}" alt="{{ $food['name'] }}">
                <div class="cart-item-details">
                    <h5 class="cart-item-name">{{ $food['name'] }}</h5>
                    <p class="cart-item-info">Quantity: <span class="cart-item-quantity">{{ $food['quantity'] }}</span></p>
                    <p class="cart-item-info">Price: <span class="cart-item-price">TK{{ number_format((float)($food['price'] * $food['quantity']), 2, '.', '') }}</span>
                        <span class="cart-item-unit-price">[TK{{ number_format((float)$food['price'], 2, '.', '') }} per unit]</span>
                    </p>
                </div>
                <div class="cart-item-actions">
                    <button onclick="remove_form_action({{ $food['id'] }})" type="button" class="remove-btn openRemoveModal">
                        Remove
                    </button>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="flex justify-center">
        <button type="button" class="place-order-btn openOrderModal">
            Place Order
        </button>
    </div>
    @else
    <p class="cart-empty">
        Your cart is empty.
    </p>
    @endif
</div>

<!-- Remove item modal -->
<div class="modal" id="remove-modal">
    <div class="modal-overlay"></div>
    <div class="modal-content">
        <div class="modal-body">
            <div class="flex items-start">
                <div class="flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-red-600" fill="none" viewBox="-3.5 -3 31 31" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-medium text-gray-900">Are you sure you want to remove this item from your order?</h3>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <form name="remove_form" id="remove_form" method="POST">
                @csrf
                @method('DELETE')
                <button type="button" class="btn btn-secondary closeRemoveModal">Cancel</button>
                <button type="submit" class="btn btn-primary">Confirm</button>
            </form>
        </div>
    </div>
</div>

<!-- Place Order Modal -->
<div class="modal" id="order-modal">
    <div class="modal-overlay"></div>
    <div class="order-modal-content">
        <button class="order-modal-close closeOrderModal">×</button>
        <div class="order-modal-header">Place Order</div>
        <form method="POST" action="/cart/placeorder" class="order-modal-body" name="place-order-form" id="place-order-form">
            @csrf
            <div class="mb-4">
                <label class="form-label">Order Type:</label>
                <div class="order-type-options">
                    <div><label><input type="radio" name="type" id="pickupType" value="pickup" onclick="showAddressField()" checked> Pickup</label></div>
                    <div><label><input type="radio" name="type" id="deliveryType" value="delivery" onclick="showAddressField()"> Delivery</label></div>
                </div>
            </div>
            <div class="hidden" id="address_div">
                <label class="form-label" for="address">Address:</label>
                @if(Auth::user())
                <textarea rows="3" class="form-textarea" id="address" name="address">{{ Auth::user()->address }}</textarea>
                @endif
                <span class="error-message" id="addresserr"></span>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary closeOrderModal">Close</button>
                <button type="button" class="btn btn-primary openPaymentModal">Proceed to Payment</button>
            </div>
        </form>
    </div>
</div>

<!-- Payment Processing Modal -->
<div class="modal" id="payment-modal">
    <div class="modal-overlay"></div>
    <div class="payment-modal-content">
        <div class="modal-body text-center">
            <div class="flex justify-center pb-4">
                <svg role="status" class="payment-spinner" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="currentColor" />
                    <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="currentFill" />
                </svg>
            </div>
            <h3 class="text-lg font-normal text-gray-500">Payment is being processed.</h3>
        </div>
    </div>
</div>

<!-- Payment Success Modal -->
<div class="modal" id="payment-success-modal">
    <div class="modal-overlay"></div>
    <div class="payment-modal-content">
        <div class="modal-body text-center">
            <div class="flex justify-center pb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="payment-success-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <h3 class="success-message">Payment successful!</h3>
        </div>
    </div>
</div>

<div class="spacer"></div>

<script type="text/javascript">
    $(document).ready(function() {
        $('.openRemoveModal').on('click', function(e) {
            $('#remove-modal').css('display', 'flex');
        });

        $('.closeRemoveModal').on('click', function(e) {
            $('#remove-modal').css('display', 'none');
        });

        $('.openOrderModal').on('click', function(e) {
            $('#order-modal').css('display', 'flex');
        });

        $('.closeOrderModal').on('click', function(e) {
            $('#order-modal').css('display', 'none');
        });

        $('.openPaymentModal').on('click', function(e) {
            if (document.getElementById('deliveryType').checked) {
                if (validateForm()) {
                    processPayment();
                }
            } else {
                processPayment();
            }
        });

        function processPayment() {
            $('#payment-modal').css('display', 'flex');
            setTimeout(function() {
                $('#payment-modal').css('display', 'none');
                showPaymentSuccess();
            }, 3000);
        }

        function showPaymentSuccess() {
            $('#payment-success-modal').css('display', 'flex');
            setTimeout(function() {
                $('#payment-success-modal').css('display', 'none');
                submitOrderForm();
            }, 2000);
        }

        function submitOrderForm() {
            $('#place-order-form').submit();
        }
    });

    function validateForm() {
        const address = document.getElementById('address');
        const errorElement = document.getElementById('addresserr');

        if (address && address.value.trim() === '') {
            errorElement.textContent = "Delivery address cannot be empty";
            return false;
        }

        errorElement.textContent = "";
        return true;
    }

    function remove_form_action(food_id) {
        $('#remove_form').attr('action', '/cart/remove/' + food_id);
    }

    function showAddressField() {
        const addressDiv = $('#address_div');
        const addressField = $('#address');

        if (document.getElementById('deliveryType').checked) {
            addressDiv.removeClass('hidden');
            addressField.prop('required', true);
        } else {
            addressDiv.addClass('hidden');
            addressField.prop('required', false);
        }
    }
</script>
@endsection