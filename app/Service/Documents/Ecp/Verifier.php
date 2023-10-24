<?php

namespace App\Service\Documents\Ecp;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class Verifier
{
    /**
     *
     * Валидация подписи
     * ВАЖНО: Для валидации открепленной подписи рядом с оригинальным файлом должен лежать его подписанный хеш с расширением .sgn.
     *
     * @param string      $sigLocation      - Можно передать как абсолютный так и путь относительно local storage
     * @param string|null $originalLocation - Можно передать как абсолютный так и путь относительно local storage. Можно не указывать, если уверены, что файл именуется так же как в $sigLocation, без расширения .sig
     *
     * @return bool
     */
    public function verify(string $sigLocation, ?string $originalLocation = null): bool
    {

        if ($this->verifyAttached($sigLocation)) {
            return true;
        }

        if ($this->verifyDetached($sigLocation, $originalLocation)) {
            return true;
        }

        return false;
    }

    /**
     * Верификация прикрепленной подписи
     *
     * @param string $sigPath
     *
     * @return bool
     */
    public function verifyAttached(string $sigPath): bool
    {
        if (config('ecp.all_certificates_valid')) {
            return config('ecp.all_certificates_valid');
        }

        $sigLocation = Str::of($sigPath)->after('app/');

        $disk = Storage::disk('local');
        if (!$disk->exists($sigLocation)) {
            Log::error('Верификация прикрепленной подписи. Файл отсутсвует ' . $sigLocation);
            return false;
        }
        $file_path = addcslashes($disk->path($sigLocation), '() "');
        $command = config('ecp.cryptcp.bin') . ' -verify -errchain -f ' . $file_path . ' ' . $file_path;
        $result = exec($command);

        Log::debug(sprintf('Результат валидации прикрепленной подписи %s: %s', $sigPath, $result));

        return $result == '[ErrorCode: 0x00000000]';
    }

    /**
     * Для валидации открепленной подписи указываем месторасположение оригинального файла
     * Подписанный хеш должен лежать в той же папки с .sgn расширением
     *
     * @param string $sigPath
     * @param string|null $originalPath
     *
     * @return bool
     */
    public function verifyDetached(string $sigPath, ?string $originalPath = null): bool
    {
        if (config('ecp.all_certificates_valid')) {
            return config('ecp.all_certificates_valid');
        }

        # Если в $originalPath передали null в качестве параметра, пробуем вычислить путь до оригинального файла из sigLocation
        if ($originalPath === null) {
            $originalPath = Str::of($sigPath)->before('.sig');
        }

        $disk = Storage::disk('local');

        $originalLocation = Str::of($originalPath)->after('app/');
        $sigLocation = Str::of($sigPath)->after('app/');

        if (!$disk->exists($originalLocation)) {
            Log::warning(
                'Верификация открепленной подписи ' . $sigPath . '. Оригинальный файл не найден',
                compact('sigPath', 'originalPath')
            );
            return false;
        }

        $dirPath = File::dirname($disk->path($originalLocation));
        $command = config('ecp.cryptcp.bin') . ' -vsignf -errchain -f "' . $disk->path($sigLocation) . '"  -dir "' . $dirPath . '" "' . $disk->path($originalLocation) . '"';
        $result = exec($command);

        Log::debug(
            sprintf('Результат валидации открепленной подписи %s: %s', $sigPath, $result) . PHP_EOL,
            compact('originalPath')
        );

        return $result === '[ErrorCode: 0x00000000]';
    }
}
