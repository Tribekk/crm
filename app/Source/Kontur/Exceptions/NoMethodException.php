<?php

namespace App\Source\Kontur\Exceptions;

use Exception;

/**
 * Class NoMethodException
 *
 * @package App\SourceFactory\Kontur\Exceptions
 */
class NoMethodException extends Exception
{
    /**
     * @var mixed|string
     */
    public $message;
    
    /**
     * NoMethodException constructor.
     *
     * @param null $message
     * @param null $method
     */
    public function __construct($message = null, $method = null)
    {
        $this->message = $message ?? "Передан неизвестный метод контура [$method]";
    }
    
}
