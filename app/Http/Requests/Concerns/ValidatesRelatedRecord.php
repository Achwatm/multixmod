<?php

namespace App\Http\Requests\Concerns;

use App\Models\Message;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Validator;

/**
 * The optional order or ticket a message is about, sent as "order:12" or "ticket:3".
 */
trait ValidatesRelatedRecord
{
    private ?Model $relatedRecord = null;

    /**
     * @return array<string, mixed>
     */
    protected function relatedRules(): array
    {
        return ['related' => ['nullable', 'string', 'regex:/^(order|ticket):\d+$/']];
    }

    protected function validateRelated(Validator $validator): void
    {
        if ($validator->errors()->has('related') || ! $this->filled('related')) {
            return;
        }

        $this->relatedRecord = Message::findRelated($this->input('related'));

        if (! $this->relatedRecord || ! $this->user()->can('view', $this->relatedRecord)) {
            $validator->errors()->add('related', 'Choose an order or ticket you can open.');
        }
    }

    /**
     * @return array{related_type?: string, related_id?: int}
     */
    public function relatedAttributes(): array
    {
        return $this->relatedRecord
            ? ['related_type' => $this->relatedRecord->getMorphClass(), 'related_id' => $this->relatedRecord->getKey()]
            : [];
    }
}
