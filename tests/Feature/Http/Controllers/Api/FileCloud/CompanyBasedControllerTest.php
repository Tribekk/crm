<?php

namespace Tests\Feature\Http\Controllers\Api\FileCloud;

use App\Crm\Database\Factories\CompanyFactory;
use App\Crm\Models\CrmCompany;
use Database\Factories\UserFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
}
