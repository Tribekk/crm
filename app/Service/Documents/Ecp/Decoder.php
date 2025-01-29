<?php

namespace App\Service\Documents\Ecp;

class Decoder
{
    /**
     * Снятие подписи с подписанного файла
     *
     * @param string $file_path
     * @param string $output_file_path
     *
     * @return void
     */
    public function delSignFromFile(string $file_path, string $output_file_path): void
    {
        $command = config('ecp.cryptcp.bin') . ' -verify -nochain -f ' . $file_path . ' ' . $file_path . ' ' . $output_file_path;
        exec($command);
    }
}
