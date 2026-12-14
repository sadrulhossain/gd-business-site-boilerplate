<?php

namespace App\Http\Requests\Api\V1;

use App\Models\NavItem;
use App\Support\Bilingual;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreNavItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', NavItem::class) ?? false;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            ...Bilingual::rules([
                'label' => ['required', 'string', 'max:100'],
            ]),
            'target' => ['required', Rule::in(NavItem::TARGETS)],
            'url' => ['nullable', 'string', 'max:255', 'required_if:target,custom'],
            'sort_order' => ['sometimes', 'integer', 'min:0', 'max:65535'],
            'is_visible' => ['sometimes', 'boolean'],
            'show_in_footer' => ['sometimes', 'boolean'],
        ];
    }
}
