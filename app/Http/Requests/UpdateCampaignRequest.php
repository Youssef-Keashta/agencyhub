<?php

namespace App\Http\Requests;

use App\Enums\CampaignChannel;
use App\Enums\CampaignStatus;
use App\Support\CurrentTenant;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCampaignRequest extends FormRequest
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
        $tenantID = app(CurrentTenant::class)->id();

        return [
            'client_id' => ['required', 'integer', Rule::exists('clients', 'id')->where('tenant_id', $tenantID)],
            'name' => ['required', 'string', 'max:150'],
            'channel' => ['required', Rule::enum(CampaignChannel::class)],
            'budget' => ['required', 'numeric', 'min:0'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'status' => ['required', Rule::enum(CampaignStatus::class)],
            'notes' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'client_id.required' => 'The client field is required.',
            'client_id.integer' => 'Invalid client.',
            'client_id.exists' => 'The selected client does not exist in your workspace.',
            'name.required' => 'The name field is required.',
            'name.string' => 'The name field must be a string.',
            'name.max' => 'The name field may not be greater than 150 characters.',
            'channel.required' => 'The channel field is required.',
            'channel.enum' => 'The selected channel is invalid.',
            'budget.required' => 'The budget field is required.',
            'budget.numeric' => 'The budget field must be a number.',
            'budget.min' => 'The budget field must be at least 0.',
            'start_date.required' => 'The start date field is required.',
            'start_date.date' => 'The start date field must be a valid date.',
            'end_date.required' => 'The end date field is required.',
            'end_date.date' => 'The end date field must be a valid date.',
            'end_date.after_or_equal' => 'The end date must be a date after or equal to the start date.',
            'status.required' => 'The status field is required.',
            'status.enum' => 'The selected status is invalid.',
            'notes.string' => 'The notes field must be a string.',
        ];
    }
}
