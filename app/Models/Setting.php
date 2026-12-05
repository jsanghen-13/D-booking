<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'key',
        'value',
    ];

    /** Setting::read('app_contact_email', 'none') returns the stored text or the default. */
    public static function read(string $key, ?string $default = null): ?string
    {
        return static::where('key', $key)->value('value') ?? $default;
    }

    /** Creates the setting if it does not exist, otherwise updates it. */
    public static function write(string $key, ?string $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
    }

    /** True when the stored value is 1, true, yes or on. */
    public static function isOn(string $key, bool $default = false): bool
    {
        $value = static::read($key);

        if ($value === null) {
            return $default;
        }

        return in_array(strtolower($value), ['1', 'true', 'yes', 'on'], true);
    }
}
