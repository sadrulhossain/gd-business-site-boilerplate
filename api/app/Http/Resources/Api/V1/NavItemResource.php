<?php

namespace App\Http\Resources\Api\V1;

use App\Models\NavItem;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin NavItem */
class NavItemResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'label' => $this->label,
            'label_2nd' => $this->label_2nd,
            'target' => $this->target,
            'url' => $this->url,
            'sort_order' => $this->sort_order,
            'is_visible' => $this->is_visible,
            'show_in_footer' => $this->show_in_footer,
            'updated_at' => $this->updated_at,
        ];
    }
}
