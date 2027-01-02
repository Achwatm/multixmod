@extends('tenant.layouts.app')

@section('title', 'New message')

@push('styles')
    @vite(['resources/css/manage/base.css', 'resources/css/manage/people.css', 'resources/css/tenant/messages.css'])
@endpush

@section('content')
    @php($canGroup = auth()->user()->can('createGroup', \App\Models\Conversation::class))

    @include('tenant.messages.partials.tabs')

    <div class="chat-app is-open">
        @include('tenant.messages.partials.list')

        <section class="chat-main chat-new">
            <header class="chat-head">
                <a href="{{ route('tenant.messages') }}" class="chat-icon-btn chat-back" aria-label="All chats"><x-icon name="back" class="i" /></a>
                <div class="chat-head-text">
                    <strong>New message</strong>
                    <span>{{ $canGroup ? 'Write to one person, or start a group chat' : 'Write to the team' }}</span>
                </div>
            </header>

            <div class="chat-new-body">
                <form method="POST" action="{{ route('tenant.messages.store') }}" class="chat-new-form">
                    @csrf
                    <h2>Message someone</h2>
                    <p class="muted">If you already have a chat with them, the message is added to it.</p>

                    @if ($recipients->isEmpty())
                        <p class="empty">There is nobody you can write to yet.</p>
                    @else
                        <div class="field">
                            <label for="recipient_id">To</label>
                            <select id="recipient_id" name="recipient_id" required>
                                <option value="">Choose a person</option>
                                @foreach ($recipients->groupBy(fn ($person) => $person->role->value) as $role => $people)
                                    <optgroup label="{{ Str::plural(ucfirst($role)) }}">
                                        @foreach ($people as $person)
                                            <option value="{{ $person->id }}" @selected((string) old('recipient_id', $recipientId) === (string) $person->id)>{{ $person->name }}</option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                            @error('recipient_id') <div class="error">{{ $message }}</div> @enderror
                        </div>
                        <div class="field">
                            <label for="body">Message</label>
                            <textarea id="body" name="body" rows="4" required maxlength="5000" placeholder="Write a message">{{ old('body') }}</textarea>
                            @error('body') <div class="error">{{ $message }}</div> @enderror
                        </div>
                        @if ($relatedOptions)
                            <div class="field">
                                <label for="related">About <span class="optional">optional</span></label>
                                <select id="related" name="related">
                                    <option value="">Not about an order or ticket</option>
                                    @foreach ($relatedOptions as $group => $options)
                                        <optgroup label="{{ $group }}">
                                            @foreach ($options as $optionKey => $optionLabel)
                                                <option value="{{ $optionKey }}" @selected(old('related', $related) === $optionKey)>{{ Str::limit($optionLabel, 70) }}</option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                </select>
                                @error('related') <div class="error">{{ $message }}</div> @enderror
                            </div>
                        @endif
                        <button type="submit" class="btn"><x-icon name="send" class="i" /> Send message</button>
                    @endif
                </form>

                @if ($canGroup)
                    <form method="POST" action="{{ route('tenant.messages.groups.store') }}" class="chat-new-form">
                        @csrf
                        <h2>New group</h2>
                        <p class="muted">A chat for several people. You can add or remove people later.</p>

                        <div class="field">
                            <label for="name">Group name</label>
                            <input id="name" type="text" name="name" value="{{ old('name') }}" required maxlength="120" placeholder="Like: Spring campaign team">
                            @error('name') <div class="error">{{ $message }}</div> @enderror
                        </div>
                        <div class="field">
                            <span class="field-label">People</span>
                            <div class="chat-pick chat-pick-tall">
                                @foreach ($members as $person)
                                    <label class="chat-pick-item">
                                        <input type="checkbox" name="members[]" value="{{ $person->id }}" @checked(in_array((string) $person->id, (array) old('members', []), true))>
                                        @include('tenant.messages.partials.avatar', ['person' => $person, 'size' => 'chat-avatar-sm'])
                                        <span class="chat-person"><strong>{{ $person->name }}</strong><small>{{ ucfirst($person->role->value) }}</small></span>
                                    </label>
                                @endforeach
                            </div>
                            @error('members') <div class="error">{{ $message }}</div> @enderror
                            @error('members.*') <div class="error">{{ $message }}</div> @enderror
                        </div>
                        <div class="field">
                            <label for="group-body">First message <span class="optional">optional</span></label>
                            <textarea id="group-body" name="message" rows="3" maxlength="5000" placeholder="Say what the group is for">{{ old('message') }}</textarea>
                            @error('message') <div class="error">{{ $message }}</div> @enderror
                        </div>
                        <button type="submit" class="btn"><x-icon name="users" class="i" /> Create group</button>
                    </form>
                @endif
            </div>
        </section>
    </div>
@endsection
