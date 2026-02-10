<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LabSetting extends Model
{
    use HasFactory;

    protected $table = 'lab_settings';

    protected $fillable = [
        'key',
        'value',
        'description'
    ];

    /**
     * Get a setting value by key
     */
    public static function get(string $key, $default = null)
    {
        $setting = self::where('key', $key)->first();
        return $setting ? $setting->value : $default;
    }

    /**
     * Set a setting value
     */
    public static function set(string $key, $value): void
    {
        self::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
    }

    /**
     * Check if take home is allowed
     */
    public static function allowTakeHome(): bool
    {
        return self::get('allow_take_home', 'false') === 'true';
    }

    /**
     * Get max items per borrow
     */
    public static function maxItemsPerBorrow(): int
    {
        return (int) self::get('max_items_per_borrow', 5);
    }

    /**
     * Get max borrow days
     */
    public static function maxBorrowDays(): int
    {
        return (int) self::get('max_borrow_days', 7);
    }

    /**
     * Check if approval is required
     */
    public static function requireApproval(): bool
    {
        return self::get('require_approval', 'true') === 'true';
    }

    /**
     * Get all settings as array
     */
    public static function getAllSettings(): array
    {
        return self::all()->pluck('value', 'key')->toArray();
    }
}
