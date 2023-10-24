<?php

namespace App\Source\Kontur\Exceptions;

use Exception;

/**
 * Class KonturNotAvailableException
 *
 * @package App\SourceFactory\Kontur\Exceptions
 */
class KonturNotAvailableException extends Exception
{
    /**
     * @var mixed|string
     */
    public $message;
    
    /**
     * KonturNotAvailableException constructor.
     *
     * @param null $message
     */
    public function __construct($message = null)
    {
        $this->message = $message ?? "Не удалось получить данные из Контура";
    }
    
}
