<?php

use App\Enum\Document\DocumentPackageTypeEnum;
use App\Models\Bids\Bid;
use App\Models\Documents\BidDocument;
use App\Models\Documents\Document;
use App\Models\Documents\DocumentFile;
use App\Models\Documents\DocumentPackage;
use App\Repository\Bid\Documents\DocumentPackageRepository;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DocumentPackage::create([
            'type' => DocumentPackageTypeEnum::OFFER,
            'name' => 'doc_bg_notification',
            'title' => 'Счет',
            'sort' => 3,
        ]);
        DocumentPackage::create([
            'type' => DocumentPackageTypeEnum::OFFER,
            'name' => 'doc_bg_project',
            'title' => 'Проект',
            'sort' => 4,
        ]);
        DocumentPackage::create([
            'type' => DocumentPackageTypeEnum::ISSUE,
            'name' => 'doc_extract_file',
            'title' => 'Выписка',
            'sort' => 5,
        ]);
        DocumentPackage::create([
            'type' => DocumentPackageTypeEnum::ISSUE,
            'name' => 'bg_warranty_file',
            'title' => 'Скан гарантии',
            'sort' => 6,
        ]);
        $bids = Bid::get();
        $repository = new DocumentPackageRepository();
        foreach ($bids as $bid) {
            $documentPackages = $repository->get($bid);
            foreach ($documentPackages as $documentPackage) {
                $bidDocument = BidDocument::where([
                    'document_package_id' => $documentPackage->id,
                    'bid_id' => $bid->id,
                ])->first();
                if ($bidDocument) {
                    continue;
                }
                $document = Document::where('documentable_type', Bid::class)
                    ->where('documentable_id', $bid->id)
                    ->where('name', $documentPackage->name)
                    ->first();
                $bidDocument = BidDocument::updateOrCreate([
                    'document_package_id' => $documentPackage->id,
                    'bid_id' => $bid->id,
                ], [
                    'document_package_id' => $documentPackage->id,
                    'bid_id' => $bid->id,
                    'comment' => $document ? $document->comment : null,
                ]);
                if ($document) {
                    DocumentFile::create([
                        'fileable_type' => BidDocument::class,
                        'fileable_id' => $bidDocument->id,
                        'hash' => $document->hash,
                        'path' => $document->path,
                        'name' => $document->original_file_name,
                    ]);
                    $document->delete();
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
