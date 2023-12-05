<?php

namespace App\Exceptions;

use Illuminate\Support\Facades\Log;
use Exception;

/**
 * Class DocumentNotDefined
 *
 * @package App\Exceptions
 */
class DocumentNotDefined extends Exception
{
    /** @var null|mixed $code Код ошибки */
    public $code;

    /** @var mixed|string $message Сообщение ошибки */
    public $message;

    /**
     * DocumentNotDefined constructor.
     *
     * @param string|null $message Сообщение ошибки
     * @param null $code Код ошибки
     */
    public function __construct(string $message = null, $code = null)
    {
        $this->code = $code;
        $this->message = $message ?? 'Документ не определён';
        parent::__construct($message);
    }

}
