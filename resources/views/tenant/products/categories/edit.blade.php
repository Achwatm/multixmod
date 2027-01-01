@extends('tenant.layouts.app')

@section('title', "Edit {$category->name}")

@push('styles')
    @vite(['resources/css/manage/base.css', 'resources/css/manage/people.css', 'resources/css/tenant/products.css'])
@endpush

@section('content')
    <a href="{{ route('tenant.products.categories.index') }}" class="back"><x-icon name="back" class="i" /> Categories</a>

    <div class="page-head">
        <div>
            <h1>Edit category</h1>
            <p class="muted">Rename the category. Its products stay in it.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('tenant.products.categories.update', $category) }}" class="card form-card">
        @csrf
        @method('PUT')

        <div class="field">
            <label for="name">Name</label>
            <input id="name" type="text" name="name" value="{{ old('name', $category->name) }}" required maxlength="100" autocomplete="off">
            @error('name') <div class="error">{{ $message }}</div> @enderror
            @error('slug') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-actions" style="margin-top: 8px">
            <button type="submit" class="btn">Save changes</button>
            <a href="{{ route('tenant.products.categories.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
@endsection
