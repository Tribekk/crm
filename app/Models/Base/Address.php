<?php

declare(strict_types=1);

namespace App\Models\Base;

use App\Models\Base\Traits\ArrayableDTO;
use ClassTransformer\ClassTransformer;
use ClassTransformer\Exceptions\ClassNotFoundException;
use Illuminate\Contracts\Support\Arrayable;
use ReflectionClass;
use ReflectionException;
use ReflectionNamedType;
use function is_array;
use function is_object;

/**
 * Class Address
 *
 * @package App\Models\Base
 * @author  yzen.dev
 */
class Address implements Arrayable
{
    use ArrayableDTO;

    /**
     * Оригинальная строка
     *
     * @var null|string
     */
    public ?string $strOrigin = null;
    /**
     * Адрес форматом КЛАДР 9 запятых
     *
     * @var null|string
     */
    public ?string $strKLADRFormat = null;
    /**
     * Адрес строкой
     *
     * @var null|string
     */
    public ?string $str = null;

    /**
     * ОКАТО
     *
     * @var null|string
     */
    public ?string $okato = null;

    /**
     * Страна
     *
     * @var null|string
     */
    public ?string $country = null;
    /**
     * Код КЛАДР
     *
     * @var null|string
     */
    public ?string $kladr = null;
    /**
     * Почтовый индекс
     *
     * @var null|string
     */
    public ?string $postcode = null;
    /**
     * Регион
     *
     * @var null|AddressPoint
     */
    public ?AddressPoint $region = null;
    /**
     * Город
     *
     * @var null|AddressPoint
     */
    public ?AddressPoint $city = null;
    /**
     * Населенный пункт (село, деревня, и т.д.)
     *
     * @var null|AddressPoint
     */
    public ?AddressPoint $settlement = null;
    /**
     * Район
     *
     * @var null|AddressPoint
     */
    public ?AddressPoint $district = null;
    /**
     * Улица
     *
     * @var null|AddressPoint
     */
    public ?AddressPoint $street = null;
    /**
     * Дом
     *
     * @var null|AddressPoint
     */
    public ?AddressPoint $house = null;
    /**
     * Корпус
     *
     * @var null|AddressPoint
     */
    public ?AddressPoint $bulk = null;
    /**
     * Помещение (квартира, офис, и т.д.)
     *
     * @var null|AddressPoint
     */
    public ?AddressPoint $flat = null;

    /**
     * Маркер того, является ли адрес верифицированным (не введенным вручную).
     * По-умолчанию флаг выставляем в true
     * Сбрасываем в false, в случае если клиент руками ввел адрес в Анкете при подаче.
     * Не используем по умолчанию false, тк адрес может прийти из миллиона источников(наследование, yorobot, dadata, kontur),
     * Услжоняются условия определения, введен он вручную или нет
     *
     * @var bool
     */
    public bool $isVerified = true;

    /**
     * @param mixed $data
     *
     * @return void
     * @throws ClassNotFoundException
     * @throws ReflectionException
     */
    public function transform(mixed $data): void
    {
        if (is_object($data)) {
            $this->isVerified = $data->isVerified ?? true;
        }

        if (is_array($data)) {
            $this->isVerified = $data['isVerified'] ?? true;
        }

        $refInstance = new ReflectionClass(self::class);

        foreach ($data as $key => $value) {
            if (!$refInstance->hasProperty($key)) {
                continue;
            }
            $propertyClass = $refInstance->getProperty($key);
            /** @var ReflectionNamedType $propertyClassType */
            $propertyClassType = $propertyClass->getType();

            if (in_array($propertyClassType->getName(), ['int', 'float', 'string', 'bool'])) {
                $this->{$key} = $value;
            } else {
                if ($value instanceof AddressPoint) {
                    $this->{$key} = $value;
                } elseif (is_array($value)) {
                    $this->{$key} = ClassTransformer::transform(AddressPoint::class, $value);
                }
            }
        }
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->str ?: $this->strOrigin ?: $this->strKLADRFormat ?: '';
    }

}
