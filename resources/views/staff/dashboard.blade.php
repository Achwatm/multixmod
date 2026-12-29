@extends('staff.layouts.app')

@section('title', 'Dashboard')

@section('content')
    @php($staff = auth('staff')->user())
    @php($tenants = $staff->accessibleTenants()->orderBy('name')->get())

    <h1>Welcome, {{ $staff->name }} <span class="badge">{{ ucfirst($staff->role->value) }}</span></h1>

    <div class="card">
        <h2>{{ $staff->isAdmin() ? 'All tenants' : 'Your tenants' }}</h2>

        @if ($staff->isAdmin())
            <p class="muted">As an admin you have access to every tenant.</p>
        @endif

        @if ($tenants->isEmpty())
            <p class="muted">
                {{ $staff->isAdmin() ? 'No tenants have been created yet.' : 'You have not been assigned to any tenants yet.' }}
            </p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Tenant</th>
                        <th>Domain</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($tenants as $tenant)
                        <tr>
                            <td>{{ $tenant->name }}</td>
                            <td class="muted">{{ $tenant->domain }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
