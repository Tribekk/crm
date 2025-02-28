<?php

namespace App\Models\User;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * Class UserWidget
 *
 * @property string $user_id
 * @property string $widget
 * @property int    $size
 * @property int    $priority
 *
 * @package App\Models\User
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class UserWidget extends Model
{
    use HasUuids;

    protected $table = 'user_widgets';

    protected $fillable = [
        'user_id',
        'widget',
        'size',
        'priority',
    ];
}
