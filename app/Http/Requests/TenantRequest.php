<?php

namespace App\Http\Requests;

use App\Models\Tenant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TenantRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Por enquanto, permite acesso para usuários autenticados
        // TODO: Implementar verificação de permissões específicas
        return Auth::check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $tenantId = $this->route('tenant')?->id;

        return [
            'name' => ['required', 'string', 'max:255'],
            'domain' => [
                'nullable',
                'string',
                'regex:/^[a-zA-Z0-9]([a-zA-Z0-9\-]{0,61}[a-zA-Z0-9])?(\.[a-zA-Z0-9]([a-zA-Z0-9\-]{0,61}[a-zA-Z0-9])?)*$/',
                Rule::unique('tenants', 'domain')->ignore($tenantId),
            ],
            'subdomain' => [
                'nullable',
                'string',
                'alpha_dash',
                'max:63',
                Rule::unique('tenants', 'subdomain')->ignore($tenantId),
            ],
            'slug' => [
                'sometimes',
                'string',
                'alpha_dash',
                'max:255',
                Rule::unique('tenants', 'slug')->ignore($tenantId),
            ],
            'plan' => [
                'required',
                'string',
                Rule::in(array_keys(Tenant::PLANS)),
            ],
            'modules' => ['nullable', 'array'],
            'modules.max_users' => ['nullable', 'integer', 'min:-1'],
            'modules.support' => ['nullable', 'string', Rule::in(['email', 'priority', 'dedicated'])],
            'modules.custom_branding' => ['nullable', 'boolean'],
            'modules.api_access' => ['nullable', 'boolean'],
            'modules_analytics'         => ['nullable', 'boolean'],
            'modules_api_access'        => ['nullable', 'boolean'],
            'modules_advanced_features' => ['nullable', 'boolean'],
            'metadata' => ['nullable', 'array'],
            'is_active' => ['boolean'],
            'plan_expires_at' => ['nullable', 'date', 'after:now'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.required'             => 'Company name is required.',
            'domain.regex'              => 'Domain must have a valid format.',
            'domain.unique'             => 'This domain is already in use by another tenant.',
            'subdomain.alpha_dash'      => 'Subdomain may only contain letters, numbers, dashes and underscores.',
            'subdomain.unique'          => 'This subdomain is already in use by another tenant.',
            'slug.alpha_dash'           => 'Slug may only contain letters, numbers, dashes and underscores.',
            'slug.unique'               => 'This slug is already in use by another tenant.',
            'plan.required'             => 'Plan is required.',
            'plan.in'                   => 'The selected plan is invalid.',
            'modules.max_users.min'     => 'Max users must be -1 (unlimited) or a positive number.',
            'modules.support.in'        => 'Support type must be: email, priority, or dedicated.',
            'plan_expires_at.after'     => 'Plan expiration date must be in the future.',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Generate slug from name if not provided
        if (empty($this->slug) && !empty($this->name)) {
            $this->merge([
                'slug' => Str::slug($this->name),
            ]);
        }

        // Generate subdomain from slug if not provided
        if (empty($this->subdomain) && !empty($this->slug)) {
            $this->merge([
                'subdomain' => $this->slug,
            ]);
        }

        // Set default modules based on plan
        if (!empty($this->plan) && empty($this->modules)) {
            $defaultModules = Tenant::DEFAULT_MODULES[$this->plan] ?? [];
            $this->merge([
                'modules' => $defaultModules,
            ]);
        }
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            // Ensure at least domain or subdomain is provided
            if (empty($this->domain) && empty($this->subdomain)) {
                $validator->errors()->add('domain', 'Você deve fornecer um domínio ou subdomínio.');
            }

            // Validate modules against plan limits
            if (!empty($this->plan) && !empty($this->modules)) {
                $this->validatePlanModules($validator);
            }
        });
    }

    /**
     * Validate modules against plan constraints.
     */
    private function validatePlanModules($validator): void
    {
        $planModules = Tenant::DEFAULT_MODULES[$this->plan] ?? [];
        
        // Check if requested modules exceed plan limits
        foreach ($this->modules as $module => $value) {
            if (!isset($planModules[$module])) {
                continue;
            }

            // Check numeric limits
            if (is_numeric($value) && is_numeric($planModules[$module])) {
                if ($planModules[$module] !== -1 && $value > $planModules[$module]) {
                    $validator->errors()->add(
                        "modules.{$module}",
                        "O valor para {$module} excede o limite do plano {$this->plan}."
                    );
                }
            }

            // Check boolean modules
            if (is_bool($value) && is_bool($planModules[$module])) {
                if ($value && !$planModules[$module]) {
                    $validator->errors()->add(
                        "modules.{$module}",
                        "O módulo {$module} não está disponível no plano {$this->plan}."
                    );
                }
            }
        }
    }
}
