<?php

namespace App\Modules\FileCloud\Service;

use App\Models\Department;
use App\Models\User;
use App\Modules\Crm\Models\CrmCompany;
use App\Modules\Crm\Modules\Company\Repository\CompanyRepository;
use App\Modules\FileCloud\Dto\CompanyBased\Request\CopyDirectoryDto;
use App\Modules\FileCloud\Dto\CompanyBased\Request\CopyFilesDto;
use App\Modules\FileCloud\Dto\CompanyBased\Request\DirectoryPartialsDto;
use App\Modules\FileCloud\Dto\CompanyBased\Request\FilePartialsDto;
use App\Modules\FileCloud\Dto\CompanyBased\Request\ListContentDto;
use App\Modules\FileCloud\Dto\CompanyBased\Request\UpdateFileDto;
use App\Modules\FileCloud\Dto\CompanyBased\Request\UploadFileDto;
use App\Modules\FileCloud\Dto\CompanyBased\Response\FileItemDto;
use App\Modules\FileCloud\Dto\CompanyBased\Response\LocationItemDto;
use App\Repository\Department\DepartmentRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class CompanyBasedStorage
{
    private const DEFAULT_FOLDER_NAME = 'Новая папка';

    public function __construct(
        private readonly DepartmentRepository $departmentRepository,
        private readonly CompanyRepository    $companyRepository,
    )
    {
    }

    public function createCompanyFolder(DirectoryPartialsDto $dto): void
    {
        Storage::makeDirectory($dto->toPath());
    }

    public function createDirectory(DirectoryPartialsDto $dto): void
    {
        $folder = $dto->toPath() . "/" . self::DEFAULT_FOLDER_NAME;
        if (!Storage::exists($folder)) {
            Storage::makeDirectory($folder);
            return;
        }
        $index = 2;
        while (Storage::exists("{$folder} ($index)")) {
            $index++;
        }
        Storage::makeDirectory("{$folder} ($index)");
    }

    /**
     * @param ListContentDto $dto
     *
     * @return LocationItemDto[]
     */
    public function listContent(ListContentDto $dto): array
    {
        $files = [];
        if ($dto->isRoot()) {
            $files = $this->listRootDirectory($dto);
        } elseif ($dto->isDepartmentDirectory()) {
            $files = $this->listDepartmentDirectory($dto);
        } elseif ($dto->isUserDirectory()) {
            $files = $this->listUserDirectory($dto);
        } elseif ($dto->isCompanyDirectory() || $dto->isCompanyFolderDirectory()) {
            $files = $this->listCompanyDirectory($dto);
        }

        return array_values($this->sort($files, $dto));
    }

    /**
     * @param ListContentDto $dto
     *
     * @return LocationItemDto[]
     */
    private function listRootDirectory(ListContentDto $dto): array
    {
        $result = [];

        $directories = Storage::directories($dto->toPath());

        $departments = $this->departmentRepository->findAll()
            ->mapWithKeys(fn(Department $department) => [$department->id => $department]);

        $directories = array_unique(array_merge(
            $directories,
            $departments->keys()->map(fn($name) => $dto->toPath() . $name)->toArray(),
        ));

        foreach ($directories as $directory) {
            $name = File::name($directory);
            /** @var Department $department */
            $department = $departments->get($name);
            if (empty($department)) {
                continue;
            }
            $item = new LocationItemDto(
                $name,
                $department->title ?? $name,
            );
            $item->lastModified = Storage::exists($directory) ? filectime(Storage::path($directory)) : Carbon::now()->timestamp;
            $result[] = $item;
        }

        return $result;
    }

    /**
     * @param ListContentDto $dto
     *
     * @return LocationItemDto[]
     */
    private function listDepartmentDirectory(ListContentDto $dto): array
    {
        $result = [];

        $directories = Storage::directories($dto->toPath());

        $users = $this->departmentRepository->find($dto->departmentId)->users
            ->mapWithKeys(fn(User $user) => [$user->id => $user]);

        $directories = array_unique(array_merge(
            $directories,
            $users->keys()->map(fn($name) => $dto->toPath() . $name)->toArray(),
        ));

        foreach ($directories as $directory) {
            $name = File::name($directory);
            /** @var User $user */
            $user = $users->get($name);
            if (!$user) {
                continue;
            }
            $item = new LocationItemDto(
                $name,
                $user?->getFio() ?? $name,
            );
            $item->lastModified = Storage::exists($directory) ? filectime(Storage::path($directory)) : Carbon::now()->timestamp;
            $result[] = $item;
        }

        return $result;
    }

    /**
     * @param ListContentDto $dto
     *
     * @return LocationItemDto[]
     */
    private function listUserDirectory(ListContentDto $dto): array
    {
        $result = [];

        $directories = Storage::directories($dto->toPath());
        $companyIds = array_map(function ($directory) {
            return File::name($directory);
        }, $directories);

        $companies = $this->companyRepository->findByIds($companyIds)
            ->mapWithKeys(fn(CrmCompany $company) => [$company->id => $company]);

        foreach ($directories as $directory) {
            $name = File::name($directory);
            /** @var CrmCompany $company */
            $company = $companies->get($name);
            $item = new LocationItemDto(
                $name,
                ($company->entity->short_name ?? $company->entity->full_name ?? $name) . " ({$company->entity->inn})",
            );
            $item->lastModified = filectime(Storage::path($directory));
            $result[] = $item;
        }

        return $result;
    }

    /**
     * @param ListContentDto $dto
     *
     * @return LocationItemDto[]
     */
    private function listCompanyDirectory(ListContentDto $dto): array
    {
        $folders = array_map(
            function (string $path) use ($dto) {
                $baseName = File::basename($path);
                $file = new FileItemDto(
                    $dto->folder ? "{$dto->folder}/{$baseName}" : $baseName,
                    $baseName,
                    'folder',
                );
                $file->lastModified = filectime(Storage::path($path));
                return $file;
            },
            Storage::directories($dto->toPath())
        );
        $files = array_map(
            function (string $path) {
                $baseName = File::basename($path);
                $file = new FileItemDto(
                    $baseName,
                    $baseName,
                    strtolower(File::extension($path)),
                );
                $file->lastModified = filectime(Storage::path($path));
                return $file;
            },
            Storage::files($dto->toPath())
        );
        return array_merge($folders, $files);
    }

    /**
     * @param array          $files
     * @param ListContentDto $dto
     *
     * @return array
     */
    private function sort(array $files, ListContentDto $dto): array
    {
        if ($dto->isCreatedAtSort()) {
            return $dto->isAscSort()
                ? collect($files)->sortBy('lastModified')->toArray()
                : collect($files)->sortByDesc('lastModified')->toArray();
        }
        return $dto->isAscSort()
            ? collect($files)->sortBy('name')->toArray()
            : collect($files)->sortByDesc('name')->toArray();
    }

    public function getFile(FilePartialsDto $dto): ?string
    {
        return Storage::get($dto->toPath());
    }

    public function putFile(UploadFileDto $dto): void
    {
        Storage::put($dto->toPath(), $dto->content);
    }

    public function deleteFile(FilePartialsDto $dto): void
    {
        if (Storage::directoryExists($dto->toPath())) {
            Storage::deleteDirectory($dto->toPath());
            return;
        }
        Storage::delete($dto->toPath());
    }

    public function updateFile(UpdateFileDto $dto): void
    {
        Storage::move($dto->toPath(), $dto->toNewPath());
    }

    public function copyFiles(CopyFilesDto $dto): void
    {
        foreach ($dto->sourceFiles as $filePartialsDto) {
            $targetLocation = $dto->targetDirectory->toPath() . '/' . $filePartialsDto->fileName;
            $this->copy($filePartialsDto->toPath(), $targetLocation);
        }
    }

    private function copy(string $sourceLocation, string $targetLocation): void
    {
        if (Storage::directoryExists($sourceLocation)) {
            if (!Storage::exists($targetLocation)) {
                Storage::makeDirectory($targetLocation);
            }
            $files = Storage::files($sourceLocation);
            foreach ($files as $file) {
                $this->copy($file, $targetLocation . '/' . File::basename($file));
            }
            $folders = Storage::directories($sourceLocation);
            foreach ($folders as $folder) {
                $this->copy($folder, $targetLocation . '/' . File::basename($folder));
            }
            return;
        }
        if (!Storage::exists($targetLocation)) {
            Storage::copy($sourceLocation, $targetLocation);
            return;
        }
        $directory = File::dirname($targetLocation);
        $fileName = File::name($targetLocation);
        $extension = File::extension($targetLocation);
        $baseName = sprintf('%s - копия.%s', $fileName, $extension);
        $newTargetLocation = sprintf('%s/%s', $directory, $baseName);
        $this->copy($sourceLocation, $newTargetLocation);
    }

    public function copyDirectory(CopyDirectoryDto $dto): void
    {
        Storage::makeDirectory($dto->target->toPath() . '/' . $dto->source->companyId);

        $sourceFiles = Storage::files($dto->source->toPath());

        foreach ($sourceFiles as $sourceLocation) {
            $targetLocation = sprintf('%s/%s/%s', $dto->target->toPath(), $dto->source->companyId, File::basename($sourceLocation));
            $this->copy($sourceLocation, $targetLocation);
        }
    }
}
