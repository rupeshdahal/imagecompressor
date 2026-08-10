<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class SiteSetting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'group',
        'label',
        'description',
        'field_type',
        'field_options',
        'is_encrypted',
        'sort_order',
    ];

    protected $casts = [
        'is_encrypted' => 'boolean',
    ];

    public function getValueAttribute($value): ?string
    {
        if ($value === null) {
            return null;
        }

        if ($this->is_encrypted) {
            try {
                return Crypt::decryptString($value);
            } catch (\Exception $e) {
                return null;
            }
        }

        return $value;
    }

    public function setValueAttribute($value): void
    {
        if ($value === null || $value === '') {
            $this->attributes['value'] = null;
            return;
        }

        if ($this->is_encrypted) {
            $this->attributes['value'] = Crypt::encryptString($value);
        } else {
            $this->attributes['value'] = $value;
        }
    }

    public function getFieldOptionsAttribute($value): ?array
    {
        if (!$value) {
            return null;
        }

        return json_decode($value, true);
    }

    public function setFieldOptionsAttribute($value): void
    {
        if (is_array($value)) {
            $this->attributes['field_options'] = json_encode($value);
        } else {
            $this->attributes['field_options'] = $value;
        }
    }

    public static function get(string $key, $default = null)
    {
        $setting = static::where('key', $key)->first();
        return $setting?->value ?? $default;
    }

    public static function set(string $key, $value): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => $value],
        );
    }

    public static function getGroup(string $group): \Illuminate\Database\Eloquent\Collection
    {
        return static::where('group', $group)->orderBy('sort_order')->get();
    }

    public static function getAllGrouped(): \Illuminate\Database\Eloquent\Collection
    {
        return static::orderBy('group')->orderBy('sort_order')->get()->groupBy('group');
    }
}
