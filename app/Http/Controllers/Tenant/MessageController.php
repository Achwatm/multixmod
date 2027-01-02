<?php

namespace App\Http\Controllers\Tenant;

use App\Enums\ConversationType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Tenant\SendMessageRequest;
use App\Http\Requests\Tenant\StartConversationRequest;
use App\Http\Requests\Tenant\StoreGroupRequest;
use App\Http\Requests\Tenant\UpdateGroupRequest;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class MessageController extends Controller
{
    /**
     * How many messages a chat shows at once; older ones load with "Show earlier messages".
     */
    private const PAGE = 50;

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Conversation::class);

        return view('tenant.messages.index', ['conversations' => $this->conversations($request->user())]);
    }

    public function create(Request $request): View
    {
        Gate::authorize('viewAny', Conversation::class);

        $user = $request->user();
        $related = Message::findRelated($request->query('related'));

        return view('tenant.messages.create', [
            'conversations' => $this->conversations($user),
            'recipients' => Conversation::recipientsFor($user),
            'members' => User::query()->where('is_active', true)->whereKeyNot($user->id)->orderBy('name')->get(),
            'relatedTypes' => Message::relatedTypes($user),
            'related' => $related && $user->can('view', $related) ? $request->query('related') : null,
            'recipientId' => $request->integer('to') ?: null,
        ]);
    }

    public function store(StartConversationRequest $request): RedirectResponse
    {
        $conversation = DB::connection('tenant')->transaction(function () use ($request) {
            $conversation = Conversation::directBetween($request->user(), User::findOrFail($request->integer('recipient_id')));
            $conversation->messages()->create(['user_id' => $request->user()->id, 'body' => $request->string('body')->trim()->value(), ...$request->relatedAttributes()]);

            return $conversation;
        });

        return redirect()->route('tenant.messages.show', $conversation);
    }

    public function storeGroup(StoreGroupRequest $request): RedirectResponse
    {
        $user = $request->user();

        $conversation = DB::connection('tenant')->transaction(function () use ($request, $user) {
            $conversation = Conversation::create(['type' => ConversationType::Group, 'name' => $request->string('name')->trim()->value(), 'created_by' => $user->id]);
            $conversation->participants()->attach([$user->id, ...$request->input('members')]);
            $conversation->addSystemMessage("{$user->name} created the group.");

            if ($request->filled('message')) {
                $conversation->messages()->create(['user_id' => $user->id, 'body' => $request->string('message')->trim()->value()]);
            }

            return $conversation;
        });

        $conversation->markReadBy($user);

        return redirect()->route('tenant.messages.show', $conversation);
    }

    public function show(Request $request, Conversation $conversation): View
    {
        Gate::authorize('view', $conversation);

        $user = $request->user();
        $before = $request->integer('before') ?: null;

        $messages = $conversation->messages()
            ->with(['sender', 'related'])
            ->when($before, fn ($query) => $query->where('id', '<', $before))
            ->orderByDesc('id')
            ->limit(self::PAGE + 1)
            ->get();

        $hasEarlier = $messages->count() > self::PAGE;
        $messages = $messages->take(self::PAGE)->reverse()->values();

        if (! $before) {
            $conversation->markReadBy($user);
        }

        $conversation->load('participants');

        return view('tenant.messages.show', [
            'conversation' => $conversation,
            'messages' => $messages,
            'hasEarlier' => $hasEarlier,
            'isEarlierPage' => (bool) $before,
            'conversations' => $this->conversations($user),
            'relatedTypes' => Message::relatedTypes($user),
            'addable' => $user->can('manageMembers', $conversation)
                ? User::query()->where('is_active', true)->whereKeyNot($conversation->participants->modelKeys())->orderBy('name')->get()
                : new Collection,
        ]);
    }

    public function send(SendMessageRequest $request, Conversation $conversation): RedirectResponse
    {
        $conversation->messages()->create(['user_id' => $request->user()->id, 'body' => $request->string('body')->trim()->value(), ...$request->relatedAttributes()]);

        return redirect()->route('tenant.messages.show', $conversation);
    }

    public function update(UpdateGroupRequest $request, Conversation $conversation): RedirectResponse
    {
        $user = $request->user();

        DB::connection('tenant')->transaction(function () use ($request, $conversation, $user) {
            if ($request->has('name') && $request->string('name')->trim()->value() !== $conversation->name) {
                $conversation->update(['name' => $request->string('name')->trim()->value()]);
                $conversation->addSystemMessage("{$user->name} renamed the group to {$conversation->name}.");
            }

            if ($request->has('members')) {
                $added = User::query()->whereKey($request->input('members'))->orderBy('name')->get();
                $conversation->participants()->attach($added->modelKeys());
                $conversation->addSystemMessage("{$user->name} added {$added->pluck('name')->join(', ', ' and ')}.");
            }
        });

        $conversation->markReadBy($user);

        return redirect()->route('tenant.messages.show', $conversation);
    }

    /**
     * Removes someone from a group, or lets a member leave it.
     */
    public function removeMember(Request $request, Conversation $conversation, User $member): RedirectResponse
    {
        $user = $request->user();
        $leaving = $member->is($user);

        Gate::authorize($leaving ? 'leave' : 'manageMembers', $conversation);
        abort_unless($conversation->hasParticipant($member), 404);

        DB::connection('tenant')->transaction(function () use ($conversation, $member, $user, $leaving) {
            $conversation->participants()->detach($member->id);
            $conversation->addSystemMessage($leaving ? "{$user->name} left the group." : "{$user->name} removed {$member->name}.");
        });

        if ($leaving) {
            return redirect()->route('tenant.messages')->with('status', "You left {$conversation->name}.");
        }

        $conversation->markReadBy($user);

        return redirect()->route('tenant.messages.show', $conversation);
    }

    /**
     * Orders or tickets for the link dialog, loaded as the user types.
     */
    public function searchRelated(Request $request): JsonResponse
    {
        Gate::authorize('viewAny', Conversation::class);

        return response()->json([
            'data' => Message::searchRelated($request->user(), (string) $request->query('type'), trim((string) $request->query('q'))),
        ]);
    }

    /**
     * The user's chats for the list on the left, the most recent first.
     *
     * @return Collection<int, Conversation>
     */
    private function conversations(User $user): Collection
    {
        return Conversation::query()
            ->visibleTo($user)
            ->withUnreadCount($user)
            ->with(['participants', 'latestMessage.sender'])
            ->orderByRaw('coalesce(last_message_at, created_at) desc')
            ->get();
    }
}
