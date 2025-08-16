<?php
// Initialize cart array in session
if (session('cart') == null) {
    session()->put('cart', array());
}
?>

@extends('layouts.app')

@section('content')
<link href="{{ asset('css/home.css') }}" rel="stylesheet">

<div class="message-modal" id="message-modal" data-object="{{ Session::get('unauthorized')}}">
    <div class="message-content">
        <p id="message-content" class="message-text"></p>
        <button type="button" class="close-btn" id="close">×</button>
    </div>
</div>

<div class="home-container">
    <div class="filter-section">
        <div class="filter-row">
            <span class="filter-title">Filter By:</span>
            <div class="filter-option">
                <a href="/home">All</a>
            </div>
            <div class="filter-option">
                <a href="../home/italian">Italian</a>
            </div>
            <div class="filter-option">
                <a href="../home/chinese">Chinese</a>
            </div>
            <div class="filter-option">
                <a href="../home/japanese">Japanese</a>
            </div>
            <div class="filter-option">
                <a href="../home/indian">Indian</a>
            </div>
            <div class="filter-option">
                <a href="../home/middle_east">Middle East</a>
            </div>
            <div class="filter-option">
                <a href="../home/korean">Korean</a>
            </div>
        </div>

        <div class="filter-row">
            <span class="filter-title">Order By:</span>
            <div class="filter-option">
                <a href="{{url()->current().'?asc=true'}}">Lowest</a>
            </div>
            <div class="filter-option">
                <a href="{{url()->current().'?asc=false'}}">Highest</a>
            </div>
        </div>
    </div>
</div>

<div class="food-grid">
    @foreach($foods as $data)
    <div class="food-card">
        <a href="../food/{{$data['id']}}">
            <img class="food-image" src="{{$data['picture']}}" alt="{{$data['name']}}">
            <div class="food-details">
                <div class="food-name">{{$data['name']}}</div>
                <p class="food-price">
                    TK {{$data['price']}}
                </p>
            </div>
        </a>
    </div>
    @endforeach
</div>

<div class="pagination-container">
    {{$foods->appends(request()->input())->links()}}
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
        const modal = document.getElementById('message-modal');
        const content = document.getElementById('message-content');
        const closeBtn = document.getElementById('close');

        if (modal.dataset.object != '') {
            modal.style.display = 'flex';
            content.innerHTML = modal.dataset.object
        }

        closeBtn.addEventListener('click', function(e) {
            modal.style.display = 'none';
        })
    })
</script>
@endsection