<?php

namespace PsiMikroskil\Laralibs\Http\Traits;

use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;

trait InteractsWithCollection
{
    /**
     * Defines special parameters that require custom processing logic.
     *
     * @var array $special_parameters
     */
    protected array $special_parameters = [];

    /**
     * @inheritDoc
     */
    public function getGroupBy(array $result = []): array
    {
        $groups = $this->validated('group_by', []);
        $groups = is_array($groups) ? $groups : [$groups];
        foreach ($groups as $group) $result[] = $group;
        return $result;
    }

    /**
     * @inheritDoc
     */
    public function getOrderBy(array $result = []): array
    {
        $orders = $this->validated('order_by', []);
        $orders = is_array($orders) ? $orders : [$orders];

        foreach ($orders as $order) {
            @[$field, $value] = explode('|', $order);
            $value = strtolower($value) == "desc" ? "desc" : "asc";
            if ($field != "") $result[$field] = $value;
        }
        return $result;
    }

    /**
     * @inheritDoc
     */
    public function getLimit(?string $default = null): ?string
    {
        return $this->validated('limit', $default ?? config('collection.default_limit', 10));
    }

    /**
     * @inheritDoc
     */
    public function getOffset(?int $default = null): ?int
    {
        return $this->validated('offset', $default ?? 0);
    }

    /**
     * @inheritDoc
     */
    public function getSpecialParameters(): array
    {
        return $this->only($this->special_parameters);
    }

    /**
     * @inheritDoc
     */
    public function getParameters(array $params = []): array
    {
        $reserved_keys = ['group_by', 'order_by', 'offset', 'limit'];
        $validated_filters = Arr::except($this->validated(), $reserved_keys);

        foreach ($validated_filters as $key => $value) {
            $params[str_replace('-', '.', $key)] = $value;
        }

        return $params;
    }

    /**
     * Provides a base set of validation rules for standard collection parameters.
     *
     * These rules are conditionally applied only if the corresponding parameter
     * exists in the request. This method is intended to be merged with the
     * specific rules of the consuming FormRequest.
     *
     * @param array $rules Custom rules from the specific FormRequest to merge with.
     * @return array
     */
    protected function collectionRules(array $rules = []): array
    {
        if ($this->has('group_by')) $rules['group_by'] = ['sometimes'];

        if ($this->has('order_by')) $rules['order_by'] = ['sometimes'];

        if ($this->has('offset')) $rules['offset'] = ['sometimes', 'integer', 'min:0'];

        if ($this->has('limit')) $rules['limit'] = [
            'sometimes',
            Rule::when(
                fn($input) => isset($input->limit) && is_numeric($input->limit),
                ['integer', 'min:1', 'max:100'],
                ['string', 'in:all']
            )
        ];

        return $rules;
    }
}