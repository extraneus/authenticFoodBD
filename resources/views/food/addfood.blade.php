@extends('layouts.app')

@section('content')
<link href="{{ asset('css/food_form.css') }}" rel="stylesheet">

<div class="form-container">
    <form action="/food/create" method="POST" class="food-form">
        @csrf
        <div class="form-section">
            <div class="form-content">
                <div class="form-group">
                    <label for="name" class="form-label">Food Name</label>
                    <input required type="text" name="name" id="name"
                        class="form-input @error('name') is-invalid @enderror"
                        placeholder="Cheeseburger">
                    @error('name')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="description" class="form-label">Food Description</label>
                    <textarea required id="description" name="description" rows="3"
                        class="form-input form-textarea @error('description') is-invalid @enderror"
                        placeholder="Tasty cheeseburger with pickles"></textarea>
                    @error('description')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="price" class="form-label">Food Price</label>
                    <input required type="number" name="price" id="price"
                        class="form-input @error('price') is-invalid @enderror"
                        placeholder="20.00" step="0.01">
                    @error('price')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="type" class="form-label">Food Type</label>
                    <select name="type" id="type" class="form-input form-select">
                        <option value="italian">Italian</option>
                        <option value="chinese">Chinese</option>
                        <option value="japanese">Japanese</option>
                        <option value="indian">Indian</option>
                        <option value="middle_east">Middle East</option>
                        <option value="korean">Korean</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="picture" class="form-label">Food Photo Link</label>
                    <input required type="text" name="picture" id="picture"
                        class="form-input @error('picture') is-invalid @enderror"
                        placeholder="https://example.com/image.jpg">
                    @error('picture')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                </div>

                <div class="form-group text-right">
                    <button type="submit" class="form-submit">Add</button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection