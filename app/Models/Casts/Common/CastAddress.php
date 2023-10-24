<?php

namespace App\Models\Casts\Common;

use App\Models\Base\Address;
use ClassTransformer\ClassTransformer;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;

class CastAddress implements CastsAttributes
{
    /**
     * @param \Illuminate\Database\Eloquent\Model $model
     * @param string                              $key
     * @param mixed                               $value
     * @param array                               $attributes
     *
     * @return \App\Models\Base\Address
     * @throws \ClassTransformer\Exceptions\ClassNotFoundException
     */
    public function get($model, string $key, $value, array $attributes): Address
    {
        if ($value instanceof Address) {
            return $value;
        }
        
        $result = $value;
        if (gettype($value) === 'string') {
            $result = json_decode($value, true);
            if (!is_array($result) && mb_strlen($value) > 0) {
                $result = ['strOrigin' => $value, 'str' => $value];
            }
        }
        
        return ClassTransformer::transform(Address::class, $result ? : []);
    }
    
    /**
     * @param \Illuminate\Database\Eloquent\Model $model
     * @param string                              $key
     * @param mixed                               $value
     * @param array                               $attributes
     *
     * @return string
     * @throws \ClassTransformer\Exceptions\ClassNotFoundException
     * @throws \ReflectionException
     */
    public function set($model, string $key, $value, array $attributes): string
    {
        if ($value instanceof Address) {
            return json_encode($value->toArray(), JSON_UNESCAPED_UNICODE) ?? '{}';
        }
        
        if (gettype($value) === 'string') {
            $address = ClassTransformer::transform(Address::class, ['strOrigin' => $value, 'str' => $value]);
            return json_encode($address->toArray(), JSON_UNESCAPED_UNICODE) ?? '{}';
        }
        
        return json_encode((array)$value, JSON_UNESCAPED_UNICODE) ?? '{}';
    }
}
