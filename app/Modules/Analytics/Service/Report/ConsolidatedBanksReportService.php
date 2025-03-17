<?php

namespace App\Modules\Analytics\Service\Report;

use App\Modules\Crm\Enums\DealIssuedChannel;
use OpenSpout\Common\Exception\IOException;
use OpenSpout\Writer\Exception\WriterNotOpenedException;

class ConsolidatedBanksReportService extends AbstractAnalyticsReportService
{
    protected array $width = [40, 20];

    protected array $headers = [[
        "Банк",
        "Сумма КВ, руб.",
    ]];

    /**
     * Скачать отчет
     *
     * @param array  $data
     * @param string $name
     *
     * @throws IOException
     * @throws WriterNotOpenedException
     */
    public function download(array $data, string $name): void
    {
        $this->setFilename($name);
        $this->writer->openToBrowser($this->filename);
        $this->setColumnsWidth();
        $this->addHead();

        foreach ($data['items'] as $item) {
            $this->addRow([
                $item->issued_channel ? DealIssuedChannel::from($item->issued_channel)->getTitle() : 'Не указан',
                (float)($item->commission ?? 0),
            ], $this->bodyStyle);
        }

        $this->addRow([
            'ИТОГО',
            (float)($data['commission'] ?? 0),
        ], $this->totalStyle);

        $this->writer->close();
    }
}
