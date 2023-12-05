<?php

namespace App\Service\Agent\PackageOfDocuments;


class AgentDocument extends Document
{
    /**
     * Скан свидетельства ОГРН
     *
     * @param array $params
     *
     * @return \App\Service\Agent\PackageOfDocuments\AgentDocument
     */
    public static function regulationsFile(array $params = [])
    {
        return new self(
            array_merge(
                [
                    'name' => 'regulations_file',
                    'title' => 'Правила работы',
                    'uploaded' => true,
                    'needToSign' => false,
                    'needToSignBank' => false,
                    'canBeUploaded' => false,
                    'in_dossier' => false,
                    'isRequired' => false,
                    'path' => 'public/reglament.pdf',
                ],
                $params
            )
        );
    }


    /**
     * Скан свидетельства ОГРН
     *
     * @param array $params
     *
     * @return \App\Service\Agent\PackageOfDocuments\AgentDocument
     */
    public static function ogrnFile(array $params = [])
    {
        return new self(
            array_merge(
                [
                    'name' => 'ogrn_file',
                    'title' => 'Скан свидетельства ОГРН',
                    'uploaded' => false,
                    'needToSign' => true,
                    'needToSignBank' => false,
                    'canBeUploaded' => true,
                    'in_dossier' => true,
                ],
                $params
            )
        );
    }

    /**
     * Скан свидетельства ИНН
     *
     * @param array $params
     *
     * @return \App\Service\Agent\PackageOfDocuments\AgentDocument
     */
    public static function innFile(array $params = [])
    {
        return new self(
            array_merge(
                [
                    'name' => 'inn_file',
                    'title' => 'Скан свидетельства ИНН',
                    'uploaded' => false,
                    'needToSign' => true,
                    'needToSignBank' => false,
                    'canBeUploaded' => true,
                    'isRequired' => true,
                    'in_dossier' => true,
                ],
                $params
            )
        );
    }

    /**
     * Копия паспорта
     *
     * @param array $params
     *
     * @return \App\Service\Agent\PackageOfDocuments\AgentDocument
     */
    public static function passportFile(array $params = [])
    {
        return new self(
            array_merge(
                [
                    'name' => 'passport_file',
                    'title' => 'Копия паспорта',
                    'uploaded' => false,
                    'needToSign' => true,
                    'needToSignBank' => false,
                    'canBeUploaded' => true,
                    'isRequired' => true,
                    'in_dossier' => true,
                ],
                $params
            )
        );
    }

    /**
     * Заявление Интегратор
     *
     * @param array $params
     *
     * @return \App\Service\Agent\PackageOfDocuments\AgentDocument
     */
    public static function statementFile(array $params = [])
    {
        return new self(
            array_merge(
                [
                    'name' => 'statement_file',
                    'title' => 'Заявление',
                    'uploaded' => false,
                    'needToSign' => true,
                    'needToSignBank' => false,
                    'canBeUploaded' => false,
                    'canBeGenerated' => true,
                    'extension' => 'docx',
                    'in_dossier' => true,
                ],
                $params
            )
        );
    }
}
