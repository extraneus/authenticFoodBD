@extends('layouts.app')

@section('content')
<link href="{{ asset('css/order-history.css') }}" rel="stylesheet">

<div class="order-history-container">
    <h1 class="order-history-header">
        <span>My Order History</span>
        <svg xmlns="http://www.w3.org/2000/svg" class="order-history-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
        </svg>
    </h1>

    @if (auth()->check())
    @if (count($orders) != 0)
    <div class="order-list">
        @foreach ($orders as $order)
        <div class="order-item">
            <div class="order-info">
                <p class="order-info-item">
                    <span class="order-info-label">Order ID:</span> {{ $order->id }}
                </p>
                <p class="order-info-item">
                    <span class="order-info-label">Date:</span> {{ date_format(date_create($order->date), 'jS F Y') }}
                </p>
                <p class="order-info-item">
                    <span class="order-info-label">Type:</span> <span class="capitalize">{{ $order->type }}</span>
                </p>
                <p class="order-info-item">
                    <span class="order-info-label">Total:</span> RM{{ number_format((float)$order->total, 2, '.', '') }}
                </p>
                <button onclick="remove_form_action('{{ $order->id }}')" type="button" class="delete-btn openRemoveModal">
                    Delete Order
                </button>
            </div>
            <div class="order-food-list">
                @foreach ($order->food as $food)
                <div class="food-item">
                    <img class="food-image" src="{{ $food->picture }}" alt="{{ $food->name }}">
                    <div class="food-details">
                        <h5 class="food-name">{{ $food->name }}</h5>
                        <p class="food-info">Quantity: <b>{{ $food->pivot->quantity }}</b></p>
                        <p class="food-info">Price: <b class="food-price">RM{{ number_format((float)($food->price * $food->pivot->quantity), 2, '.', '') }}</b>
                            <span class="food-unit-price">[RM{{ number_format((float)$food->price, 2, '.', '') }} per unit]</span>
                        </p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endforeach
    </div>

    <!-- Remove Order Modal -->
    <div class="modal" id="remove-modal">
        <div class="modal-overlay"></div>
        <div class="modal-content">
            <div class="modal-body">
                <div class="flex items-start">
                    <div class="flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100">
                        <svg xmlns="http://www.w3.org/2000/svg" class="modal-icon" fill="none" viewBox="-3.5 -3 31 31" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                    </div>
                    <div class="ml-4">
                        <h3 class="modal-title">Are you sure you want to delete this order from your order history?</h3>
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

    <!-- Payment Processing Modal -->
    <div class="modal" id="payment-modal">
        <div class="modal-overlay"></div>
        <div class="modal-content">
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
        <div class="modal-content">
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
    @else
    <p class="empty-message">
        Your order history is empty.
    </p>
    @endif
    @else
    <p class="empty-message">
        You must be logged in to view your order history.
    </p>
    @endif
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

        $('.openPaymentModal').on('click', function(e) {
            $('#payment-modal').css('display', 'flex');
            setTimeout(function() {
                $('#payment-modal').css('display', 'none');
                showPaymentSuccess();
            }, 3000);
        });

        function showPaymentSuccess() {
            $('#payment-success-modal').css('display', 'flex');
            setTimeout(function() {
                $('#payment-success-modal').css('display', 'none');
            }, 3000);
        }
    });

    function remove_form_action(order_id) {
        $('#remove_form').attr('action', '/order/' + order_id);
    }
</script>
@endsection