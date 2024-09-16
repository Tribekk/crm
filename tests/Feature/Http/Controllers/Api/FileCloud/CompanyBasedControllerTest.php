<?php

namespace Tests\Feature\Http\Controllers\Api\FileCloud;

use App\Crm\Database\Factories\CompanyFactory;
use App\Crm\Models\CrmCompany;
use App\Helpers\Yo;
use App\Models\User;
use App\Modules\FileCloud\Dto\CompanyBased\Request\DirectoryPartialsDto;
use App\Modules\FileCloud\Dto\CompanyBased\Request\UploadFileDto;
use App\Modules\FileCloud\Service\CompanyBasedStorage;
use Database\Factories\UserFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;
use Tests\Traits\UserTrait;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class CompanyBasedControllerTest extends TestCase
{
    use UserTrait;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAsEmployee();
    }

    public function testGetContent(): void
    {
        $department = $this->getUser()->department;
        (new UserFactory())->recycle($department)->create();

        $response = $this->get(route('cloud.company-based.content.list'));
        $response->assertSuccessful();

        $response = $this->get(route('cloud.company-based.content.list', ['department' => $department->id]));
        $response->assertSuccessful();
    }

    public function testPostFile(): void
    {
        Storage::fake();

        $department = $this->getUser()->department;

        (new UserFactory())->recycle($department)->create();
        /** @var CrmCompany $company */
        $company = (new CompanyFactory())->create();

        $response = $this->post(
            route(
                'cloud.company-based.file.put',
                ['department' => $department->id, 'user' => $this->getUserId(), 'company' => $company->id, 'fileName' => 'document.png']
            ),
            ['file' => UploadedFile::fake()->image('document.png')]
        );
        $response->assertSuccessful();

        $path = sprintf('file-cloud/company-based/%s/%s/%s/%s', $department->id, $this->getUserId(), $company->id, 'document.png');
        Storage::assertExists($path);
    }

    public function testDownloadFile(): void
    {
        $this->withExceptionHandling();

        Storage::fake();

        $department = $this->getUser()->department;

        /** @var CrmCompany $company */
        $company = (new CompanyFactory())->create();
        $path = sprintf('file-cloud/company-based/%s/%s/%s/%s', $department->id, $this->getUserId(), $company->id, 'document.png');
        Storage::put($path, 'dummy');

        $url = route(
            'cloud.company-based.file.get',
            ['department' => $department->id, 'user' => $this->getUserId(), 'company' => $company->id, 'fileName' => 'document.png']
        );
        $response = $this->get($url);
        $response->assertDownload('document.png');
    }

    public function testDeleteFile(): void
    {
        Storage::fake();

        $department = $this->getUser()->department;

        /** @var CrmCompany $company */
        $company = (new CompanyFactory())->create();
        $path = sprintf('file-cloud/company-based/%s/%s/%s/%s', $department->id, $this->getUserId(), $company->id, 'document.png');
        Storage::put($path, 'dummy');

        $this->delete(
            route(
                'cloud.company-based.file.get',
                ['department' => $department->id, 'user' => $this->getUserId(), 'company' => $company->id, 'fileName' => 'document.png']
            ),
        );

        Storage::assertMissing($path);
    }

    public function testCreateCompany(): void
    {
        Storage::fake();

        $department = $this->getUser()->department;
        /** @var CrmCompany $company */
        $company = (new CompanyFactory())->create();

        $response = $this->post(route('cloud.company-based.create', ['department' => $department->id, 'user' => $this->getUserId(), 'company' => $company->id]));
        $this->assertEmpty($response->json('data'));

        $response = $this->get(route('cloud.company-based.content.list', ['department' => $department->id, 'user' => $this->getUserId()]));
        $this->assertEquals($company->id, $response->json('data.0.id'));
    }

    public function testCopyFiles(): void
    {
        Storage::fake();
        
        $storage = Yo::make(CompanyBasedStorage::class);

        /** @var User $employee */
        $employee = (new UserFactory())->create();

        /** @var CrmCompany $company */
        $company = (new CompanyFactory())->create();

        $file01 = new UploadFileDto();
        $file01->departmentId = $employee->department_id;
        $file01->userId = $employee->id;
        $file01->companyId = $company->id;
        $file01->fileName = 'file01.txt';
        $file01->content = 'foobar_01';
        $file02 = clone $file01;
        $file02->fileName = 'file02.txt';
        $file02->content = 'foobar_02';

        $storage->putFile($file01);
        $storage->putFile($file02);

        $targetDirectoryDto = new DirectoryPartialsDto();
        $targetDirectoryDto->departmentId = $this->getUser()->department_id;
        $targetDirectoryDto->userId = $this->getUserId();
        $targetDirectoryDto->companyId = $company->id;
        Storage::makeDirectory($targetDirectoryDto->toPath());

        $this->post(route('cloud.company-based.copy.files'),
            [
                'sourceFiles' => [$file01->toRelativePath(), $file02->toRelativePath()],
                'targetDirectory' => $targetDirectoryDto->toRelativePath(),
            ]
        );

        Storage::assertExists($targetDirectoryDto->toPath() . '/' . $file01->fileName);
    }

    public function testCopyFilesToAnotherPersonFolder(): void
    {
        Storage::fake();

        $storage = Yo::make(CompanyBasedStorage::class);

        /** @var User $employee */
        $employee = (new UserFactory())->create();

        /** @var CrmCompany $company */
        $company = (new CompanyFactory())->create();

        $file01 = new UploadFileDto();
        $file01->departmentId = $this->getUser()->department_id;
        $file01->userId = $this->getUserId();
        $file01->companyId = $company->id;
        $file01->fileName = 'file01.txt';
        $file01->content = 'foobar_01';

        $storage->putFile($file01);

        $targetDirectoryDto = new DirectoryPartialsDto();
        $targetDirectoryDto->departmentId = $employee->department_id;
        $targetDirectoryDto->userId = $employee->id;
        $targetDirectoryDto->companyId = $company->id;
        Storage::makeDirectory($targetDirectoryDto->toPath());

        $response = $this->post(route('cloud.company-based.copy.files'),
            [
                'sourceFiles' => [$file01->toRelativePath()],
                'targetDirectory' => $targetDirectoryDto->toRelativePath(),
            ]
        );

        $response->assertStatus(403);
    }

    public function testCopyDirectory(): void
    {
        Storage::fake();

        $storage = Yo::make(CompanyBasedStorage::class);

        /** @var User $employee */
        $employee = (new UserFactory())->create();

        /** @var CrmCompany $company */
        $company = (new CompanyFactory())->create();

        $file01 = new UploadFileDto();
        $file01->departmentId = $employee->department_id;
        $file01->userId = $employee->id;
        $file01->companyId = $company->id;
        $file01->fileName = 'file01.txt';
        $file01->content = 'foobar_01';
        $file02 = clone $file01;
        $file02->fileName = 'file02.txt';
        $file02->content = 'foobar_02';

        $storage->putFile($file01);
        $storage->putFile($file02);

        $targetDirectoryDto = new DirectoryPartialsDto();
        $targetDirectoryDto->departmentId = $this->getUser()->department_id;
        $targetDirectoryDto->userId = $this->getUserId();
        Storage::makeDirectory($targetDirectoryDto->toPath());

        $this->post(route('cloud.company-based.copy.directory'),
            [
                'sourceDirectory' => File::dirname($file01->toRelativePath()),
                'targetDirectory' => $targetDirectoryDto->toRelativePath(),
            ]
        );

        Storage::assertExists(sprintf('%s/%s/%s', $targetDirectoryDto->toPath(), $company->id, $file01->fileName));
    }
}
