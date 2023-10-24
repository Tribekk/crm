<?php

namespace App\Source\Bitrix;

use App\Source\Bitrix\Configs\IConfig;
use App\Source\Bitrix\Requests\Request;

class Bitrix
{
    
    /**
     * @param \App\Source\Bitrix\Requests\Request $request
     */
    public function __construct(
        protected Request $request
    ) {
    }
    
    /**
     * @return \App\Source\Bitrix\Configs\IConfig
     */
    public function getConfig(): IConfig
    {
        return $this->request->getConfig();
    }
    
    /**
     * @param array $parameters
     *
     * @return array
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \Throwable
     */
    public function addLead(array $parameters): array
    {
        return $this->request->post('crm.lead.add', ['json' => $parameters]);
    }
    
    /*
     *
     */
    public function updateLead(array $parameters): array
    {
        return $this->request->post('crm.lead.update', ['json' => $parameters]);
    }
    
    /**
     * Удаляется не нативным методом.
     * Берется список всех лидов и по нему в цикле производится удаление каждого лида отдельным запросом
     * Так же запросто можно улететь в таймаут либо в 429
     *
     * @return void
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \Throwable
     */
    public function deleteAllLeads(): void
    {
        do {
            $response = $this->getAllLeads();
            foreach ($response['result'] as $leadData) {
                $this->deleteLeadById((int)$leadData['ID']);
            }
        } while (!empty($response['next']));
    }
    
    /**
     * @param int $id
     *
     * @return array
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \Throwable
     */
    public function deleteLeadById(int $id): array
    {
        $parameters = [
            'id' => $id,
        ];
        return $this->request->post('crm.lead.delete', ['json' => $parameters]);
    }
    
    /**
     * Ищет лидов по кастомному полю UF_CRM_LEAD_HASH
     *
     * @param string $hash
     *
     * @return array
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \Throwable
     */
    public function findLeadsByHash(string $hash): array
    {
        $parameters = [
            'filter' => [
                'UF_CRM_HASH' => $hash,
            ],
        ];
        
        return $this->request->post('crm.lead.list', ['json' => $parameters]);
    }
    
    /**
     * @return array
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \Throwable
     */
    public function getAllLeads(): array
    {
        return $this->request->post('crm.lead.list', ['json' => []]);
    }
    
    /**
     * @param array $parameters
     *
     * @return array
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \Throwable
     */
    public function getLeadUserFields(array $parameters = []): array
    {
        return $this->request->post('crm.lead.userfield.list', ['json' => $parameters]);
    }
    
    /**
     * @param array $parameters
     *
     * @return array
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \Throwable
     */
    public function addLeadUserField(array $parameters): array
    {
        return $this->request->post('crm.lead.userfield.add', ['json' => $parameters]);
    }
    
    /**
     * @param array $parameters
     *
     * @return array
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \Throwable
     */
    public function deleteLeadUserField(array $parameters): array
    {
        return $this->request->post('crm.lead.userfield.delete', ['json' => $parameters]);
    }
    
    /**
     * @param array $parameters
     *
     * @return array
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \Throwable
     */
    public function getCompanyUserFields(array $parameters = []): array
    {
        return $this->request->post('crm.company.userfield.list', ['json' => $parameters]);
    }
    
    /**
     * Ищет компании по кастомному полю UF_CRM_COMPANY_INN
     *
     * @param string $inn
     *
     * @return array
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \Throwable
     */
    public function findCompaniesByInn(string $inn): array
    {
        $parameters = [
            'filter' => [
                'UF_CRM_COMPANY_INN' => $inn,
            ],
        ];
        return $this->request->post('crm.company.list', ['json' => $parameters]);
    }
    
    /**
     * @param array $parameters
     *
     * @return array
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \Throwable
     */
    public function addCompany(array $parameters): array
    {
        return $this->request->post('crm.company.add', ['json' => $parameters]);
    }
    
    /**
     * @param array $parameters
     *
     * @return array
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \Throwable
     */
    public function addCompanyUserField(array $parameters): array
    {
        return $this->request->post('crm.company.userfield.add', ['json' => $parameters]);
    }
    
    /**
     * @param array $parameters
     *
     * @return array{result: array{DOWNLOAD_URL: string}, time: array}
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \Throwable
     */
    public function uploadFile(array $parameters): array
    {
        return $this->request->post('disk.storage.uploadfile', ['multipart' => $parameters]);
    }
    
    /**
     * @param array $parameters
     *
     * @return array{result: array{ID: string}}
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \Throwable
     */
    public function searchForFile(array $parameters): array
    {
        return $this->request->post('disk.storage.getchildren', ['json' => $parameters]);
    }
    
    /**
     * @param array $parameters
     *
     * @return array
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \Throwable
     */
    public function deleteFile(array $parameters): array
    {
        return $this->request->post('disk.file.delete', ['json' => $parameters]);
    }
    
    /**
     *
     * Удаляется не нативным методом.
     * Берется список всех файлов в указанном диске и по нему в цикле производится удаление каждого файла отдельным запросом
     * Так же запросто можно улететь в таймаут либо в 429
     *
     * @param int $diskID
     *
     * @return void
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \Throwable
     */
    public function deleteAllFiles(int $diskID): void
    {
        $list = $this->searchForFile(['id' => $diskID])['result'];
        
        foreach ($list as $record) {
            $this->deleteFile(['id' => $record['ID']]);
        }
    }
    
}
