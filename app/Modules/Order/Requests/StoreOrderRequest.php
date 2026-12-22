<?php

namespace App\Modules\Order\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isUser() ?? false;
    }

    public function rules(): array
    {
        return ['product_id' => ['required', 'integer', Rule::exists('products', 'id')->whereNull('deleted_at')], 'quantity' => 'required|integer|min:1|max:1000000'];
    }
}
