<?php
/**
 * Input Validation Helper
 */
class Validator
{
    private array $errors = [];
    private array $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public static function make(array $data): self
    {
        return new self($data);
    }

    public function required(string $field, string $label = ''): self
    {
        $label = $label ?: ucfirst(str_replace('_', ' ', $field));
        if (!isset($this->data[$field]) || trim((string)$this->data[$field]) === '') {
            $this->errors[$field] = "$label is required";
        }
        return $this;
    }

    public function email(string $field, string $label = ''): self
    {
        $label = $label ?: ucfirst(str_replace('_', ' ', $field));
        if (isset($this->data[$field]) && !empty($this->data[$field])) {
            if (!filter_var($this->data[$field], FILTER_VALIDATE_EMAIL)) {
                $this->errors[$field] = "$label must be a valid email address";
            }
        }
        return $this;
    }

    public function minLength(string $field, int $min, string $label = ''): self
    {
        $label = $label ?: ucfirst(str_replace('_', ' ', $field));
        if (isset($this->data[$field]) && strlen((string)$this->data[$field]) < $min) {
            $this->errors[$field] = "$label must be at least $min characters";
        }
        return $this;
    }

    public function maxLength(string $field, int $max, string $label = ''): self
    {
        $label = $label ?: ucfirst(str_replace('_', ' ', $field));
        if (isset($this->data[$field]) && strlen((string)$this->data[$field]) > $max) {
            $this->errors[$field] = "$label must not exceed $max characters";
        }
        return $this;
    }

    public function numeric(string $field, string $label = ''): self
    {
        $label = $label ?: ucfirst(str_replace('_', ' ', $field));
        if (isset($this->data[$field]) && !empty($this->data[$field]) && !is_numeric($this->data[$field])) {
            $this->errors[$field] = "$label must be a number";
        }
        return $this;
    }

    public function min(string $field, float $min, string $label = ''): self
    {
        $label = $label ?: ucfirst(str_replace('_', ' ', $field));
        if (isset($this->data[$field]) && is_numeric($this->data[$field]) && (float)$this->data[$field] < $min) {
            $this->errors[$field] = "$label must be at least $min";
        }
        return $this;
    }

    public function max(string $field, float $max, string $label = ''): self
    {
        $label = $label ?: ucfirst(str_replace('_', ' ', $field));
        if (isset($this->data[$field]) && is_numeric($this->data[$field]) && (float)$this->data[$field] > $max) {
            $this->errors[$field] = "$label must not exceed $max";
        }
        return $this;
    }

    public function in(string $field, array $values, string $label = ''): self
    {
        $label = $label ?: ucfirst(str_replace('_', ' ', $field));
        if (isset($this->data[$field]) && !empty($this->data[$field]) && !in_array($this->data[$field], $values)) {
            $this->errors[$field] = "$label must be one of: " . implode(', ', $values);
        }
        return $this;
    }

    public function date(string $field, string $label = ''): self
    {
        $label = $label ?: ucfirst(str_replace('_', ' ', $field));
        if (isset($this->data[$field]) && !empty($this->data[$field])) {
            $d = DateTime::createFromFormat('Y-m-d', $this->data[$field]);
            if (!$d || $d->format('Y-m-d') !== $this->data[$field]) {
                $this->errors[$field] = "$label must be a valid date (YYYY-MM-DD)";
            }
        }
        return $this;
    }

    public function time(string $field, string $label = ''): self
    {
        $label = $label ?: ucfirst(str_replace('_', ' ', $field));
        if (isset($this->data[$field]) && !empty($this->data[$field])) {
            if (!preg_match('/^([01]\d|2[0-3]):([0-5]\d)(:[0-5]\d)?$/', $this->data[$field])) {
                $this->errors[$field] = "$label must be a valid time (HH:MM)";
            }
        }
        return $this;
    }

    public function unique(string $field, string $table, string $column = null, ?int $exceptId = null, string $label = ''): self
    {
        $label = $label ?: ucfirst(str_replace('_', ' ', $field));
        $column = $column ?: $field;
        if (isset($this->data[$field]) && !empty($this->data[$field])) {
            $db = Database::getInstance();
            $sql = "SELECT COUNT(*) FROM `$table` WHERE `$column` = ?";
            $params = [$this->data[$field]];
            if ($exceptId) {
                $sql .= " AND `id` != ?";
                $params[] = $exceptId;
            }
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            if ($stmt->fetchColumn() > 0) {
                $this->errors[$field] = "$label already exists";
            }
        }
        return $this;
    }

    public function fails(): bool
    {
        return !empty($this->errors);
    }

    public function passes(): bool
    {
        return empty($this->errors);
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function validate(): void
    {
        if ($this->fails()) {
            Response::validationError($this->errors);
        }
    }

    /**
     * Sanitize input data
     */
    public static function sanitize(mixed $value): mixed
    {
        if (is_array($value)) {
            return array_map([self::class, 'sanitize'], $value);
        }
        if (is_string($value)) {
            return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
        }
        return $value;
    }

    /**
     * Get sanitized input value
     */
    public static function input(string $key, $default = null): mixed
    {
        $data = json_decode(file_get_contents('php://input'), true) ?? [];
        $merged = array_merge($_GET, $_POST, $data);
        $value = $merged[$key] ?? $default;
        return self::sanitize($value);
    }

    /**
     * Get all sanitized input
     */
    public static function all(): array
    {
        $data = json_decode(file_get_contents('php://input'), true) ?? [];
        $merged = array_merge($_GET, $_POST, $data);
        return self::sanitize($merged);
    }

    /**
     * Get body input (JSON)
     */
    public static function body(): array
    {
        $data = json_decode(file_get_contents('php://input'), true) ?? [];
        return self::sanitize($data);
    }
}
