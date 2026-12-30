@extends('staff.layouts.app')

@section('title', "Edit {$module->name}")

@push('styles')
    @include('partials.manage.styles')
    @include('partials.manage.people-styles')
    @include('staff.modules.partials.styles')
@endpush

@section('content')
    <a href="{{ route('admin.modules.show', $module) }}" class="back"><x-icon name="back" class="i" /> {{ $module->name }}</a>

    <div class="page-head">
        <div>
            <h1>Edit module</h1>
            <p class="muted">Change the name and description shown to staff. The model is set by developers.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.modules.update', $module) }}" class="card form-card">
        @csrf
        @method('PUT')

        <div class="field">
            <label for="name">Name</label>
            <input id="name" type="text" name="name" value="{{ old('name', $module->name) }}" required maxlength="255" autocomplete="off">
            @error('name') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label for="description">Description</label>
            <textarea id="description" name="description" maxlength="1000" rows="4">{{ old('description', $module->description) }}</textarea>
            @error('description') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label>Model</label>
            <div class="readonly-value"><code class="db">{{ $module->model }}</code></div>
            <div class="field-hint">The model can't be changed here.</div>
        </div>

        <div class="form-actions" style="margin-top: 8px">
            <button type="submit" class="btn">Save changes</button>
            <a href="{{ route('admin.modules.show', $module) }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
@endsection
