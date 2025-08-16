@extends('layouts.app')

@section('content')
<link href="{{ asset('css/useredit.css') }}" rel="stylesheet">

<div class="user-edit-container">
    <form action="/user/edit" method="POST" class="user-edit-form">
        @csrf
        <div class="form-section">
            <div class="form-content">
                <div class="form-group">
                    <label for="name" class="form-label">Name</label>
                    <input required type="text" name="name" id="name"
                        class="form-input @error('name') is-invalid @enderror"
                        value="{{ old('name', $user['name']) }}"
                        placeholder="Your name">
                    @error('name')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <input required type="email" name="email" id="email"
                        class="form-input @error('email') is-invalid @enderror"
                        value="{{ old('email', $user['email']) }}"
                        placeholder="example@email.com">
                    @error('email')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="address" class="form-label">Address</label>
                    <textarea required name="address" id="address" rows="3"
                        class="form-input form-textarea @error('address') is-invalid @enderror"
                        placeholder="Your address">{{ old('address', $user['address']) }}</textarea>
                    @error('address')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                </div>
            </div>
            <div class="form-footer">
                <button type="submit" class="form-submit">Save</button>
            </div>
        </div>
    </form>
</div>
@endsection