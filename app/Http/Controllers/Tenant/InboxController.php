<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/**
 * Single messages sent to one person, such as notices from the system. They are read only.
 */
class InboxController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        Gate::authorize('viewAny', Conversation::class);

        $user = $request->user();
        $unreadOnly = $request->query('filter') === 'unread';

        $messages = Message::query()
            ->inbox($user)
            ->with(['sender', 'related'])
            ->when($unreadOnly, fn ($query) => $query->whereNull('read_at'))
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        if ($messages->isEmpty() && $messages->currentPage() > 1) {
            return redirect($messages->url($messages->lastPage()));
        }

        return view('tenant.messages.inbox.index', [
            'messages' => $messages,
            'unreadOnly' => $unreadOnly,
            'total' => Message::query()->inbox($user)->count(),
            'unread' => Message::query()->inbox($user)->whereNull('read_at')->count(),
        ]);
    }

    public function show(Message $message): View
    {
        Gate::authorize('view', $message);

        if (! $message->read_at) {
            $message->update(['read_at' => now()]);
        }

        return view('tenant.messages.inbox.show', ['message' => $message->load(['sender', 'related'])]);
    }

    /**
     * Marks a message as unread again, or as read.
     */
    public function update(Request $request, Message $message): RedirectResponse
    {
        Gate::authorize('update', $message);

        $read = $request->boolean('read');
        $message->update(['read_at' => $read ? ($message->read_at ?? now()) : null]);

        return redirect()->route('tenant.messages.inbox')->with('status', $read ? 'Marked as read.' : "\"{$message->subject}\" is marked as unread.");
    }

    public function markAllRead(Request $request): RedirectResponse
    {
        Gate::authorize('viewAny', Conversation::class);

        $count = Message::query()->inbox($request->user())->whereNull('read_at')->update(['read_at' => now()]);

        return redirect()->route('tenant.messages.inbox')->with('status', $count ? "Marked {$count} ".str('message')->plural($count).' as read.' : 'Everything was already read.');
    }
}
