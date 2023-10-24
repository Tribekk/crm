<?php

namespace App\Service\Documents\Ecp;

use Illuminate\Support\Facades\Log;
use RuntimeException;
use App\Service\Ecp\DTO\ExecResult;
use ClassTransformer\ClassTransformer;

/**
 * Class Hash
 *
 * @package App\Service\Hash
 */
class Hash
{
    /**
     * Используемый алгоритм шифрования
     */
    const GR3411_2012_256 = 'GR3411_2012_256';

    const CMD_HASH_FILE = "%cpverify -mk -alg %algorithm '%file_path' 2>&1";
    const CMD_HASH_STRING = 'echo %string | %cpverify -mk -alg %algorithm -stdin 2>&1';

    /**
     * @var null|string
     */
    private ?string $cpVerifyPath;

    /**
     * Hash constructor.
     */
    public function __construct()
    {
        $this->cpVerifyPath = config('ecp.cpverify.bin');
    }

    /**
     *
     * Хешировать строку заданным алгоритмом
     *
     * @param string $content
     * @param string $algorithm
     *
     * @return string
     * @throws \ClassTransformer\Exceptions\ClassNotFoundException
     * @throws \ReflectionException
     */
    public function make(string $content, string $algorithm = self::GR3411_2012_256): string
    {
        $this->validateCpVerifyExists();

        $pairs = [
            '%cpverify' => config('ecp.cpverify.bin'),
            '%algorithm' => $algorithm,
            '%string' => $content,
        ];
        $cmd = strtr(self::CMD_HASH_STRING, $pairs);
        $execResult = $this->executeCmd($cmd);

        if ($execResult->exitCode !== 0 || empty($execResult->output)) {
            throw new RuntimeException(
                'Не удалось определить хеш файла. ' . implode('; ', $execResult->output)
            );
        }

        # Если выполнено успешно, хеш будет первым элементом массива
        return $execResult->output[0];
    }

    /**
     * @param string $path - абсолютный путь
     * @param string $algorithm
     *
     * @return string
     * @throws \ClassTransformer\Exceptions\ClassNotFoundException
     * @throws \ReflectionException
     */
    public function makeFromFile(string $path, string $algorithm = self::GR3411_2012_256): string
    {
        $this->validateCpVerifyExists();

        $pairs = [
            '%cpverify' => config('ecp.cpverify.bin'),
            '%algorithm' => $algorithm,
            '%file_path' => $path,
        ];
        $cmd = strtr(self::CMD_HASH_FILE, $pairs);
        $execResult = $this->executeCmd($cmd);

        if ($execResult->exitCode !== 0 || empty($execResult->output)) {
            throw new RuntimeException(
                'Не удалось определить хеш файла ' . $path . '. ' . implode('; ', $execResult->output)
            );
        }

        # Если выполнено успешно, хеш будет первым элементом массива
        return $execResult->output[0];
    }

    /**
     * Проверка пути к cpverify
     */
    private function validateCpVerifyExists(): void
    {
        if (empty($this->cpVerifyPath)) {
            throw new RuntimeException('Не задан путь до cpverify');
        }
    }

    /**
     * @param string $cmd
     *
     * @return \App\Service\Ecp\DTO\ExecResult
     * @throws \ClassTransformer\Exceptions\ClassNotFoundException
     * @throws \ReflectionException
     */
    private function executeCmd(string $cmd): ExecResult
    {
        ob_start();
        exec($cmd, $output, $exitCode);
        ob_end_clean();

        $result = new ExecResult();
        $result->output = $output;
        $result->exitCode = $exitCode;
        return $result;
    }
}
