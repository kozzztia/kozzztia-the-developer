<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    /** Ключі, які можна редагувати в адмінці. */
    public const KEYS = [
        'name', 'role', 'headline', 'intro', 'about', 'story', 'hobbies',
        'email', 'telegram', 'github', 'facebook',
    ];

    public $timestamps = false;

    public $incrementing = false;

    protected $primaryKey = 'key';

    protected $keyType = 'string';

    protected $fillable = ['key', 'value'];

    /** @return array<string, string|null> Усі налаштування одним запитом на сторінку. */
    public static function values(): array
    {
        if (! app()->bound('site.settings')) {
            app()->instance('site.settings', array_merge(
                array_fill_keys(self::KEYS, null),
                self::pluck('value', 'key')->all(),
            ));
        }

        return app('site.settings');
    }

    /** @param array<string, string|null> $values */
    public static function store(array $values): void
    {
        foreach (array_intersect_key($values, array_flip(self::KEYS)) as $key => $value) {
            self::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        app()->forgetInstance('site.settings');
    }
}
