<?php

namespace App\Service\Documents\Ecp;

use App\Models\JSONStructures\Certificate\Info;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class Certificate
{
    /**
     * Получить сертификаты из подписи
     *
     * @param string $sigLocation
     *
     * @return Collection
     */
    public function list(string $sigLocation): Collection
    {
        if (!Storage::disk('local')->exists($sigLocation)) {
            Log::error("ЭЦП. Получение сертификата(ов) для {$sigLocation} невозможно - не найден файл подписи");
            return collect();
        }

        $command = config('ecp.certmgr.bin') . ' -list -f ' . Storage::disk('local')->path($sigLocation);
        exec($command, $output, $exitCode);

        if ($exitCode !== 0) {
            Log::error("ЭЦП. Получение сертификата(ов) для {$sigLocation} произошло с ошибкой", [
                'command' => $command,
                'output' => $output,
                'exitCode' => $exitCode,
            ]);
            return collect();
        }

        return $this->parseList($output);
    }

    /**
     * @param array $output
     *
     * @return Collection
     */
    private function parseList(array $output): Collection
    {
        $items = [];
        $i = 0;
        foreach ($output as $line) {
            if ($line === ($i + 2) . '-------') {
                $i++;
            }
            $items[$i][] = $line;
        }

        $certificates = collect();
        foreach ($items as $item) {
            $certificates->push($this->parseCertificate($item));
        }

        return $certificates;
    }

    /**
     * @param array $output
     *
     * @return Info
     */
    private function parseCertificate(array $output): Info
    {
        $certificate = [];
        foreach ($output as $line) {
            $data = explode(' : ', $line);
            if (count($data) !== 2) {
                continue;
            }
            $certificate[trim($data[0])] = $data[1];
        }

        $certificateDTO = new Info([
            'issuer' => $certificate['Issuer'] ?? '',
            'serial' => $certificate['Serial'] ?? '',
            'subject' => $certificate['Subject'] ?? '',
            'selectValue' => $this->parseSelectValue($certificate),
            'thumbprint' => $certificate['SHA1 Hash'] ?? '',
            'from' => $this->parseDate($certificate['Not valid before']),
            'expiration' => $this->parseDate($certificate['Not valid after']),
        ]);

        Log::debug("certificateDTO", [
            'certificate' => $certificate,
            'certificateDTO' => $certificateDTO,
        ]);

        return $certificateDTO;
    }

    /**
     * @param array $certificate
     *
     * @return string
     */
    private function parseSelectValue(array $certificate = []): string
    {
        if (!empty($certificate['Subject'])) {
            $subjects = explode(', ', $certificate['Subject']);
            foreach ($subjects as $subject) {
                $data = explode('=', $subject);
                if (count($data) !== 2) {
                    continue;
                }
                if ($data[0] === 'CN') {
                    $cn = $data[1];
                }
                if ($data[0] === 'O') {
                    $o = $data[1];
                }
            }
        }
        return ($cn ?? '') . ($o ? (' ' . $o) : '');
    }

    /**
     * @param string $value
     *
     * @return string
     */
    private function parseDate(string $value = ''): string
    {
        if (empty($value)) {
            return '';
        }
        $date = str_replace('\/', '.', $value);
        return trim(explode(' ', $date)[0] ?? '');
    }
}
