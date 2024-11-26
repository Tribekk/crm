<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Setting
 *
 * @property string      $name
 * @property string|null $value
 *
 * @package App\Models
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class Setting extends Model
{
    protected $table = 'settings';

    protected $fillable = [
        'name',
        'value',
    ];

    /**
     * @param string $name
     *
     * @return null|string
     */
    public static function getSetting(string $name): null|string
    {
        $setting = Setting::where('name', $name)->first();
        return empty($setting) ? null : $setting->value;
    }
}
