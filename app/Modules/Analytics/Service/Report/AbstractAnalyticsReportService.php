<?php

namespace App\Modules\Analytics\Service\Report;

use Carbon\Carbon;
use OpenSpout\Common\Entity\Cell;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Style\CellVerticalAlignment;
use OpenSpout\Common\Entity\Style\Color;
use OpenSpout\Common\Entity\Style\Style;
use OpenSpout\Common\Exception\InvalidArgumentException;
use OpenSpout\Common\Exception\IOException;
use OpenSpout\Writer\Exception\WriterNotOpenedException;
use OpenSpout\Writer\XLSX\Options;
use OpenSpout\Writer\XLSX\Writer;

abstract class AbstractAnalyticsReportService
{
    protected Writer $writer;

    protected Options $options;

    protected array $width = [];
    protected array $headers = [];
    protected string $filename;

    protected Style $headStyle;
    protected Style $bodyStyle;
    protected Style $totalStyle;
    protected Style $totalDepartmentStyle;

    /**
     * @throws InvalidArgumentException
     */
    public function __construct()
    {
        $this->options = new Options();
        $this->writer = new Writer($this->options);
        $this->headStyle = (new Style())
            ->setFontBold()
            ->setFontSize(11)
            ->setBackgroundColor(Color::rgb(220, 220, 220))
            ->setShouldWrapText()
            ->setCellVerticalAlignment(CellVerticalAlignment::CENTER);
        $this->bodyStyle = (new Style())->setFontSize(11)->setFormat('0.00');
        $this->totalStyle = (new Style())->setFontSize(11)->setFontBold()
            ->setBackgroundColor(Color::rgb(220, 220, 220))
            ->setFormat('0.00');
        $this->totalDepartmentStyle = (new Style())->setFontSize(11)
            ->setBackgroundColor(Color::rgb(240, 240, 240))
            ->setFormat('0.00');
    }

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
        $this->addBody($data);
        $this->writer->close();
    }

    /**
     * @param string $name
     *
     * @return void
     */
    protected function setFilename(string $name): void
    {
        $dt = Carbon::now()->format('d-m-Y H-i-s');
        $this->filename = "{$name} от {$dt}.xlsx";
    }

    /**
     * Установить ширину столбцов
     *
     * @return void
     */
    protected function setColumnsWidth(): void
    {
        foreach ($this->width as $i => $w) {
            $this->options->setColumnWidth($w, $i + 1);
        }
    }

    /**
     * Добавляет заголовок таблицы
     *
     * @return void
     * @throws IOException
     * @throws WriterNotOpenedException
     */
    protected function addHead(): void
    {
        foreach ($this->headers as $h) {
            $header = Row::fromValues($h, $this->headStyle);
            $this->writer->addRow($header);
        }
    }

    /**
     * Добавляет строку таблицы
     *
     * @param array $item
     * @param Style $style
     *
     * @return void
     * @throws IOException
     * @throws WriterNotOpenedException
     */
    protected function addRow(array $item, Style $style): void
    {
        $row = Row::fromValues($item, $style);
        $this->writer->addRow($row);
    }

    /**
     * Добавляет строку таблицы с разными стилями
     *
     * @param array $items
     * @param Style $style
     *
     * @return void
     * @throws IOException
     * @throws WriterNotOpenedException
     */
    protected function addRows(array $items, Style $style): void
    {
        foreach ($items as $row) {
            $cells = collect($row)
                ->map(fn($item) => Cell::fromValue($item['value'], $item['style'] ?? $style))
                ->toArray();
            $row = new Row($cells);
            $this->writer->addRow($row);
        }
    }

    /**
     * Добавляет данные в тело таблицы
     *
     * @param array $data
     *
     * @return void
     * @throws IOException
     * @throws WriterNotOpenedException
     */
    protected function addBody(array $data): void
    {
        foreach ($data as $item) {
            $this->addRow($item, $this->bodyStyle);
        }
    }
}
