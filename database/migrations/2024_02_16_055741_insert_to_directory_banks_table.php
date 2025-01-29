<?php

use App\Models\Directories\DirectoryBank;
use Carbon\Carbon;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\IOFactory;

return new class extends Migration {
    private const PATH = 'export/banks.xlsx';

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Storage::disk('local')->exists(self::PATH)) {
            return;
        }
        DirectoryBank::truncate();

        $spreadsheet = IOFactory::load(Storage::disk('local')->path(self::PATH));
        $worksheet = $spreadsheet->setActiveSheetIndex('0');

        $i = 2;
        while ($code = $worksheet->getCell("A{$i}")->getValue()) {
            $date = $worksheet->getCell("K{$i}")->getValue() ?? null;
            $bank = [
                'code' => $code,
                'type' => $worksheet->getCell("C{$i}")->getValue() ?? null,
                'full_name' => $worksheet->getCell("D{$i}")->getValue() ?? null,
                'short_name' => $worksheet->getCell("E{$i}")->getValue() ?? null,
                'opf' => $worksheet->getCell("G{$i}")->getValue() ?? null,
                'number' => $worksheet->getCell("H{$i}")->getValue() ?? null,
                'suffix' => $worksheet->getCell("J{$i}")->getValue() ?? null,
                'registration_date' => $date ? Carbon::parse($date) : null,
                'license_status' => $worksheet->getCell("L{$i}")->getValue() ?? null,
                'address' => $worksheet->getCell("M{$i}")->getValue() ?? null,
                'ogrn' => $worksheet->getCell("N{$i}")->getValue() ?? null,
            ];
            DirectoryBank::create($bank);
            Log::debug($bank['full_name'] . ' создан');
            $i++;
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DirectoryBank::truncate();
    }
};
