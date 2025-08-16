@extends('layouts.app')

@section('content')
<link href="{{ asset('css/food_details.css') }}" rel="stylesheet">

<div class="food-detail-container">
    <div class="food-card">
        <div class="food-image-container">
            <img src="{{ $food['picture'] }}" alt="{{ $food['name'] }}" class="food-image xl:rounded-l-lg">
        </div>
        <div class="food-info">
            <div class="food-content">
                <h1 class="food-title">{{ $food['name'] }}</h1>
                <h1 class="food-price">TK {{ $food['price'] }}</h1>
                <p class="food-description">{{ $food['description'] }}</p>
            </div>
            <div class="food-actions">
                <div>
                    <h1 class="quantity-label">Quantity</h1>
                    <div class="quantity-control">
                        <button class="quantity-btn" id="minusBtn">-</button>
                        <p class="quantity-display" id="qty" data-object="{{ json_encode($food) }}">1</p>
                        <button class="quantity-btn" id="plusBtn">+</button>
                    </div>
                </div>
                <button id="addCartBtn" class="add-to-cart-btn">Add to Cart</button>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    function docReady(fn) {
        if (document.readyState === "complete" || document.readyState === "interactive") {
            fn;
        } else {
            document.addEventListener("DOMContentLoaded", fn);
        }
    }

    docReady(() => {
        const plusBtn = document.getElementById('plusBtn');
        const minusBtn = document.getElementById('minusBtn');
        const qty = document.getElementById('qty');
        const addCartBtn = document.getElementById('addCartBtn');
        const csrf = document.querySelector("meta[name='csrf-token']");

        plusBtn.addEventListener('click', function() {
            qty.innerHTML = Number(qty.innerHTML) + 1;
        });

        minusBtn.addEventListener('click', function() {
            if (Number(qty.innerHTML) > 1) {
                qty.innerHTML = Number(qty.innerHTML) - 1;
            }
        });

        addCartBtn.addEventListener('click', function(e) {
            e.target.disabled = true;
            addToCart();
        });

        async function addToCart() {
            const data = {
                ...JSON.parse(qty.dataset.object),
                quantity: qty.innerHTML,
                _token: csrf.getAttribute('content'),
            };

            try {
                const response = await fetch('../addToCart', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf.getAttribute('content')
                    },
                    body: JSON.stringify(data)
                });

                const result = await response.json();
                window.location.href = '..' + result.route;
            } catch (error) {
                console.error('Error:', error);
                addCartBtn.disabled = false;
            }
        }
    });
</script>
@endsection