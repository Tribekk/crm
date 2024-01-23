<?php

use App\Models\Bids\Bid;
use App\Models\Documents\BidDocument;
use App\Models\Documents\Document;
use App\Models\Documents\DocumentFile;
use App\Repository\Bid\Documents\DocumentPackageRepository;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $bids = Bid::get();
        $repository = new DocumentPackageRepository();
        foreach ($bids as $bid) {
            $documentPackages = $repository->get($bid);
            foreach ($documentPackages as $documentPackage) {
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
                        'name' => $document->original_file_name ??  File::basename(Storage::disk('local')->path($document->path)),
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
