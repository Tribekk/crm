<?php

namespace App\Modules\Crm\Modules\Deal\Service;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Ramsey\Uuid\Uuid;

class DealStorage
{
    public function put(string $dealId, string $originalBaseName, string $content): string
    {
        $baseName = sprintf('%s.%s', Uuid::uuid7(), File::extension($originalBaseName));
        $location = $this->buildLocation($dealId, $baseName);
        Storage::put($location, $content);

        return $location;
    }

    private function buildLocation(string $dealId, string $baseName): string
    {
        return 'deals/' . $dealId . '/' . $baseName;
    }

    public function delete(string $dealId, string $baseName): void
    {
        Storage::delete($this->buildLocation($dealId, $baseName));
    }
}
