@php($manage = auth()->user()->can('manageMembers', $conversation))
<details class="chat-members" @if ($errors->has('members') || $errors->has('members.*') || $errors->has('name')) open @endif>
    <summary class="chat-icon-btn" title="Members" aria-label="Members"><x-icon name="users" class="i" /></summary>
    <div class="chat-panel">
        @if ($manage)
            <form method="POST" action="{{ route('tenant.messages.update', $conversation) }}" class="chat-panel-section">
                @csrf
                @method('PATCH')
                <label for="group-name" class="chat-panel-title">Group name</label>
                <div class="chat-inline">
                    <input id="group-name" type="text" name="name" value="{{ old('name', $conversation->name) }}" required maxlength="120">
                    <button type="submit" class="btn btn-sm btn-secondary">Rename</button>
                </div>
                @error('name') <div class="error">{{ $message }}</div> @enderror
            </form>
        @endif

        <div class="chat-panel-section">
            <p class="chat-panel-title">{{ $conversation->participants->count() }} {{ Str::plural('member', $conversation->participants->count()) }}</p>
            <ul class="chat-people">
                @foreach ($conversation->participants as $member)
                    <li>
                        @include('tenant.messages.partials.avatar', ['person' => $member, 'size' => 'chat-avatar-sm'])
                        <span class="chat-person"><strong>{{ $member->name }}{{ $member->is(auth()->user()) ? ' (you)' : '' }}</strong><small>{{ ucfirst($member->role->value) }}</small></span>
                        @if ($manage && ! $member->is(auth()->user()))
                            <form method="POST" action="{{ route('tenant.messages.members.destroy', [$conversation, $member]) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="chat-remove" title="Remove {{ $member->name }}" aria-label="Remove {{ $member->name }}"><x-icon name="x" class="i" /></button>
                            </form>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>

        @if ($manage)
            <form method="POST" action="{{ route('tenant.messages.update', $conversation) }}" class="chat-panel-section">
                @csrf
                @method('PATCH')
                <p class="chat-panel-title">Add people</p>
                @if ($addable->isEmpty())
                    <p class="muted chat-panel-note">Everyone in the portal is already in this group.</p>
                @else
                    <div class="chat-pick">
                        @foreach ($addable as $person)
                            <label class="chat-pick-item">
                                <input type="checkbox" name="members[]" value="{{ $person->id }}" @checked(in_array((string) $person->id, (array) old('members', []), true))>
                                @include('tenant.messages.partials.avatar', ['person' => $person, 'size' => 'chat-avatar-sm'])
                                <span class="chat-person"><strong>{{ $person->name }}</strong><small>{{ ucfirst($person->role->value) }}</small></span>
                            </label>
                        @endforeach
                    </div>
                    @error('members') <div class="error">{{ $message }}</div> @enderror
                    @error('members.*') <div class="error">{{ $message }}</div> @enderror
                    <button type="submit" class="btn btn-sm">Add to group</button>
                @endif
            </form>
        @endif

        @can('leave', $conversation)
            <form method="POST" action="{{ route('tenant.messages.members.destroy', [$conversation, auth()->user()]) }}" class="chat-panel-section">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-link chat-leave">Leave group</button>
            </form>
        @endcan
    </div>
</details>
