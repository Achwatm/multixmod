<?php

namespace App\Http\Requests\Tenant;

use App\Http\Requests\Concerns\ValidatesRelatedRecord;
use Illuminate\Foundation\Http\FormRequest;

class SendMessageRequest extends FormRequest
{
    use ValidatesRelatedRecord;

    public function authorize(): bool
    {
        return (bool) $this->user()?->can('send', $this->route('conversation'));
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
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
}
