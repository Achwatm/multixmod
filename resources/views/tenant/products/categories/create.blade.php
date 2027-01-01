@extends('tenant.layouts.app')

@section('title', 'New category')

@push('styles')
    @vite(['resources/css/manage/base.css', 'resources/css/manage/people.css', 'resources/css/tenant/products.css'])
@endpush

@section('content')
    <a href="{{ route('tenant.products.categories.index') }}" class="back"><x-icon name="back" class="i" /> Categories</a>

    <div class="page-head">
        <div>
            <h1>New category</h1>
            <p class="muted">Add a category to group your products.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('tenant.products.categories.store') }}" class="card form-card">
        @csrf

        <div class="field">
            <label for="name">Name</label>
            <input id="name" type="text" name="name" value="{{ old('name', $category->name) }}" required maxlength="100" autocomplete="off">
            @error('name') <div class="error">{{ $message }}</div> @enderror
            @error('slug') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-actions" style="margin-top: 8px">
            <button type="submit" class="btn">Create category</button>
            <a href="{{ route('tenant.products.categories.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
@endsection
