<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateChannelContentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'channel_id' => 'sometimes|exists:channels,id',
            'content_type' => ['sometimes', 'string', Rule::in(['movie', 'series'])],
            'content_id' => [
                'sometimes',
                'integer',
                function ($attribute, $value, $fail) {
                    $contentType = $this->input('content_type') ?? $this->route('channel_content')?->content_type;
                    $channelId = $this->input('channel_id') ?? $this->route('channel_content')?->channel_id;
                    $channelContent = $this->route('channel_content');

                    // Check if content exists
                    if ($contentType && $contentType === 'movie' && !\App\Models\Movie::where('id', $value)->exists()) {
                        $fail('The selected content_id does not exist for movies.');
                    }
                    if ($contentType && $contentType === 'series' && !\App\Models\Series::where('id', $value)->exists()) {
                        $fail('The selected content_id does not exist for series.');
                    }

                    // Check if content already exists in this channel (excluding current record)
                    if ($channelId && $contentType && $channelContent) {
                        $exists = \App\Models\ChannelContent::where('channel_id', $channelId)
                            ->where('content_type', $contentType)
                            ->where('content_id', $value)
                            ->where('id', '!=', $channelContent->id)
                            ->exists();

                        if ($exists) {
                            $fail('This content is already registered in this channel.');
                        }
                    }
                },
            ],
            'priority' => 'nullable|integer|min:0',
        ];
    }
}


