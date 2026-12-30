@extends('staff.layouts.app')

@section('title', "Edit {$theme->name}")

@push('styles')
    @include('staff.tenants.partials.styles')
    @include('staff.themes.partials.styles')
@endpush

@section('content')
    <a href="{{ route('admin.themes.show', $theme) }}" class="back"><x-icon name="back" class="i" /> {{ $theme->name }}</a>

    <div class="page-head">
        <div>
            <h1>Edit theme</h1>
            <p class="muted">Every tenant using this theme sees the changes on its next page load. Leave a color empty to use the default.</p>
        </div>
    </div>

    @include('staff.themes.partials.form', [
        'action' => route('admin.themes.update', $theme),
        'method' => 'PUT',
        'submit' => 'Save changes',
        'cancel' => route('admin.themes.show', $theme),
    ])
@endsection
