@extends('layouts.app')

@section('content')
<link href="{{ asset('css/food-edit.css') }}" rel="stylesheet">

<div class="edit-container">
    <form action="/food/{{$food['id']}}" method="POST" class="edit-form">
        @csrf
        @method('PUT')
        <div class="form-section">
            <div class="form-content">
                <div class="form-group">
                    <label for="name" class="form-label">Food Name</label>
                    <input required type="text" name="name" id="name"
                        class="form-input @error('name') is-invalid @enderror"
                        value="{{ old('name', $food['name']) }}"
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
                        placeholder="Tasty cheeseburger with pickles">{{ old('description', $food['description']) }}</textarea>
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
                        value="{{ old('price', $food['price']) }}"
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
                        <option value="italian" {{ old('type', $food['type']) == 'italian' ? 'selected' : '' }}>Italian</option>
                        <option value="chinese" {{ old('type', $food['type']) == 'chinese' ? 'selected' : '' }}>Chinese</option>
                        <option value="japanese" {{ old('type', $food['type']) == 'japanese' ? 'selected' : '' }}>Japanese</option>
                        <option value="indian" {{ old('type', $food['type']) == 'indian' ? 'selected' : '' }}>Indian</option>
                        <option value="middle_east" {{ old('type', $food['type']) == 'middle_east' ? 'selected' : '' }}>Middle East</option>
                        <option value="korean" {{ old('type', $food['type']) == 'korean' ? 'selected' : '' }}>Korean</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="picture" class="form-label">Food Photo Link</label>
                    <input required type="text" name="picture" id="picture"
                        class="form-input @error('picture') is-invalid @enderror"
                        value="{{ old('picture', $food['picture']) }}"
                        placeholder="https://example.com/image.jpg">
                    @error('picture')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                </div>

                <div class="form-group text-right">
                    <button type="submit" class="form-submit">Update</button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection