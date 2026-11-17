<?php
/**
 * Validator — Simple form validation
 * Developed by Islam Turfent islamturfent@gmail.com or helybar@yahoo.com
 *
 * Usage:
 *   $v = new Validator();
 *   if ($v->validate($_POST, ['email' => 'required|email', 'name' => 'required|min:2'])) {
 *       // valid
 *   } else {
 *       $errors = $v->errors();
 *   }
 */
class Validator
{
    private array $errors = [];

    /**
     * Validate $data against $rules.
     * Rules are pipe-separated: 'required|email|min:5|max:255'
     *
     * @param array<string,mixed>  $data
     * @param array<string,string> $rules
     * @param array<string,string> $labels  Custom field display names
     */
    public function validate(array $data, array $rules, array $labels = []): bool
    {
        $this->errors = [];

        foreach ($rules as $field => $ruleString) {
            $ruleList = explode('|', $ruleString);
            $value    = $data[$field] ?? null;
            $label    = $labels[$field] ?? ucfirst(str_replace('_', ' ', $field));

            foreach ($ruleList as $rule) {
                $param = null;
                if (str_contains($rule, ':')) {
                    [$rule, $param] = explode(':', $rule, 2);
                }

                $error = $this->applyRule($rule, $field, $value, $param, $label, $data);
                if ($error) {
                    $this->errors[$field][] = $error;
                    break; // Stop at first error per field
                }
            }
        }

        return empty($this->errors);
    }

    private function applyRule(
        string $rule, string $field, mixed $value,
        ?string $param, string $label, array $data
    ): ?string {
        $empty = ($value === null || $value === '');

        return match ($rule) {
            'required' => $empty
                ? "{$label} is required."
                : null,

            'required_if' => (($data[explode(',', $param)[0]] ?? null) == (explode(',', $param)[1] ?? null)) && $empty
                ? "{$label} is required."
                : null,

            'email' => !$empty && !filter_var($value, FILTER_VALIDATE_EMAIL)
                ? "{$label} must be a valid email address."
                : null,

            'min' => !$empty && mb_strlen((string) $value) < (int) $param
                ? "{$label} must be at least {$param} characters."
                : null,

            'max' => !$empty && mb_strlen((string) $value) > (int) $param
                ? "{$label} must not exceed {$param} characters."
                : null,

            'min_value' => !$empty && (float) $value < (float) $param
                ? "{$label} must be at least {$param}."
                : null,

            'max_value' => !$empty && (float) $value > (float) $param
                ? "{$label} must not exceed {$param}."
                : null,

            'numeric' => !$empty && !is_numeric($value)
                ? "{$label} must be a number."
                : null,

            'integer' => !$empty && filter_var($value, FILTER_VALIDATE_INT) === false
                ? "{$label} must be a whole number."
                : null,

            'date' => !$empty && !strtotime((string) $value)
                ? "{$label} must be a valid date."
                : null,

            'date_after' => !$empty && strtotime((string) $value) <= strtotime($data[$param] ?? 'now')
                ? "{$label} must be after {$param}."
                : null,

            'in' => !$empty && !in_array($value, explode(',', $param), true)
                ? "{$label} must be one of: " . implode(', ', explode(',', $param)) . '.'
                : null,

            'confirmed' => ($value !== ($data[$field . '_confirmation'] ?? null))
                ? "{$label} confirmation does not match."
                : null,

            'unique' => null, // Handled in controller (requires DB check)

            'url' => !$empty && !filter_var($value, FILTER_VALIDATE_URL)
                ? "{$label} must be a valid URL."
                : null,

            'alpha_num' => !$empty && !ctype_alnum((string) $value)
                ? "{$label} must contain only letters and numbers."
                : null,

            default => null,
        };
    }

    /** Return all errors as ['field' => ['error1', ...]] */
    public function errors(): array
    {
        return $this->errors;
    }

    /** Return first error for a field (or null) */
    public function first(string $field): ?string
    {
        return $this->errors[$field][0] ?? null;
    }

    /** Check if any errors exist */
    public function fails(): bool
    {
        return !empty($this->errors);
    }

    /** Store errors in session for use after redirect */
    public function flashErrors(): void
    {
        $_SESSION['_validation_errors'] = $this->errors;
        $_SESSION['_old_input']         = $_POST;
    }

    /** Get flashed validation errors (clears them) */
    public static function getFlashedErrors(): array
    {
        $errors = $_SESSION['_validation_errors'] ?? [];
        unset($_SESSION['_validation_errors']);
        return $errors;
    }

    /** Get old POST input (after redirect) */
    public static function old(string $field, mixed $default = ''): mixed
    {
        $old = $_SESSION['_old_input'] ?? null;
        if ($old !== null) {
            unset($_SESSION['_old_input']);
            return $old[$field] ?? $default;
        }
        return $default;
    }
}
