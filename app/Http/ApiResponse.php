<?php

namespace App\Http;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Response;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Class ApiResponse
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class ApiResponse extends JsonResponse
{
    /**
     * @var bool
     */
    public static $log = false;

    /**
     * @return void
     */
    public static function enableLog()
    {
        ApiResponse::$log = true;
    }

    /**
     * @param string $message
     *
     * @return JsonResponse
     */
    public static function forbidden(string $message = 'Отсутствует доступ к данному действию'): JsonResponse
    {
        return self::response(status: 403, message: $message);
    }

    /**
     * @param $status
     * @param $content
     * @param $errors
     * @param $message
     *
     * @return JsonResponse
     */
    public static function response($status, $content = null, $errors = null, $message = null): JsonResponse
    {
        $responseData = [
            'x-pid' => PROCESS_UUID,
        ];

        /**
         * Добавляем блок данных только при их наличии
         */
        if (!empty($content)) {
            $responseData['data'] = $content;
        }

        if (!empty($errors)) {
            $responseData['errors'] = $errors;
        }

        /**
         * Добавляем блок ошибок только при их наличии
         */
        if (!empty($message)) {
            $responseData['message'] = $message;
        }

        if (self::$log) {
            Log::debug('Response: ', [
                'status' => $status,
                'body' => $responseData,
            ]);
        }

        return response()->json(
            $responseData,
            $status,
            [
                'Content-Type' => 'application/json;charset=UTF-8',
                'Charset' => 'utf-8',
            ],
            JSON_UNESCAPED_UNICODE
        );
    }

    /**
     * @param string $message
     *
     * @return JsonResponse
     */
    public static function unauthorized(string $message = 'Сессия не авторизована'): JsonResponse
    {
        return self::response(status: 401, message: $message);
    }

    /**
     * @param        $errors
     * @param string $message
     *
     * @return JsonResponse
     */
    public static function badRequest($errors = [], string $message = 'Ошибка входных параметров'): JsonResponse
    {
        return self::response(status: 400, message: $message, errors: $errors);
    }

    /**
     * @param string $message
     *
     * @return JsonResponse
     */
    public static function notFound(string $message = 'Страница не найдена'): JsonResponse
    {
        return self::response(status: 404, message: $message);
    }

    /**
     * @param string $message
     *
     * @return JsonResponse
     */
    public static function tooManyRequests(string $message = 'Превышено количество запросов'): JsonResponse
    {
        return self::response(status: 429, message: $message);
    }

    /**
     * @param string $message
     *
     * @return JsonResponse
     */
    public static function serverError(string $message = 'Возникла внутренняя ошибка! Пожалуйста, обратитесь к администратору, чтобы мы смогли быстрее решить эту проблему.'): JsonResponse
    {
        return self::response(status: 500, message: $message);
    }

    /**
     * @param null $content
     * @param string|null $message
     *
     * @return JsonResponse
     */
    public static function success($content = null, string $message = null): JsonResponse
    {
        return self::response(status: 200, content: $content, message: $message);
    }

    /**
     * @return JsonResponse
     */
    public static function noContent(): JsonResponse
    {
        return self::response(status: 204);
    }

    /**
     * @param        $file
     * @param null   $name
     * @param array  $headers
     * @param string $disposition
     *
     * @return BinaryFileResponse
     */
    public static function download($file, $name = null, array $headers = [], $disposition = 'attachment'): BinaryFileResponse
    {
        return Response::download($file, $name, array_merge(['x-pid' => PROCESS_UUID], $headers), $disposition);
    }

}
