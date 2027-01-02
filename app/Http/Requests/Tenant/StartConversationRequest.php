<?php

namespace App\Http\Requests\Tenant;

use App\Http\Requests\Concerns\ValidatesRelatedRecord;
use App\Models\Conversation;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StartConversationRequest extends FormRequest
{
    use ValidatesRelatedRecord;

    public function authorize(): bool
    {
        return (bool) $this->user()?->can('viewAny', Conversation::class);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'recipient_id' => ['required', 'integer', Rule::in(Conversation::recipientsFor($this->user())->modelKeys())],
            'body' => ['required', 'string', 'max:5000'],
            ...$this->relatedRules(),
        ];
    }

    /**
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [$this->validateRelated(...)];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return ['recipient_id.in' => 'Choose someone you can send messages to.'];
    }
}
