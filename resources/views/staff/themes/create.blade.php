@extends('staff.layouts.app')

@section('title', 'New theme')

@push('styles')
    @include('staff.tenants.partials.styles')
    @include('staff.themes.partials.styles')
@endpush

@section('content')
    <a href="{{ route('admin.themes.index') }}" class="back"><x-icon name="back" class="i" /> Themes</a>

    <div class="page-head">
        <div>
            <h1>New theme</h1>
            <p class="muted">Pick a name and colors. Every color you leave empty uses the platform default.</p>
        </div>
    </div>

    @include('staff.themes.partials.form', [
        'action' => route('admin.themes.store'),
        'submit' => 'Create theme',
        'cancel' => route('admin.themes.index'),
    ])
@endsection
