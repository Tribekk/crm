<?php


use Illuminate\Contracts\Support\Arrayable;

class LeadDTO implements Arrayable
{
    public string $TITLE = '';
    public string $NAME = '';
    public string $LAST_NAME = '';
    public int|null $COMPANY_ID = null;

    /** @var float Сумма заявки */
    public float $OPPORTUNITY = 0.0;

    /** @var string Основной заказчик */
    public string $UF_CRM_CUSTOMER_NAME = '';

    /** @var string Регион заказчика */
    public string $UF_CRM_CUSTOMER_REGION = '';

    /** @var string Дата публикации протокола */
    public string $UF_CRM_DATE_PROTOCOL = '';

    /**
     * ФЗ e.g. 44-ФЗ
     *
     * @var string
     */
    public string $UF_CRM_BIDDING_LAW = '';

    /** @var float НМЦК */
    public float $UF_CRM_START_PRICE = 0.0;

    /** @var float Обеспечение заявки */
    public float $UF_CRM_EXEC_SUM = 0.0;

    /** @var string Номер извещения */
    public string $UF_CRM_PURCHASE_NUMBER = '';

    /** @var string Ссылка на тендер */
    public string $UF_CRM_PURCHASE_LINK = '';

    /** @var string Предмет тендера */
    public string $UF_CRM_PURCHASE_OBJECT = '';

    /** @var string Условия поставки */
    public string $UF_CRM_END_DATE = '';

    /** @var string ИНН принципала */
    public string $UF_CRM_PRINCIPAL_INN = '';

    /** @var string Наименование принципала */
    public string $UF_CRM_PRINCIPAL_NAME = '';

    /**
     * Если хеш не указан, он будет сформирован автоматически при вызове toArray()
     * Хеш нужен для поиска лида. Формируется на основании нескольких параметров DTO в методе getHash()
     *
     * @var null|string
     *
     */
    public string|null $UF_CRM_HASH = null;

    /** @var string|null */
    public string|null $COMMENTS = null;

    /**
     * @return array
     */
    public function toArray(): array
    {
        if (!isset($this->UF_CRM_HASH)) {
            $clone = clone $this;
            $clone->UF_CRM_HASH = $this->getHash();

            return (array)$clone;
        }

        return (array)$this;
    }

    /**
     * @return string
     */
    public function getHash(): string
    {
        $source = $this->UF_CRM_PRINCIPAL_INN
            . $this->UF_CRM_PURCHASE_NUMBER
            . $this->UF_CRM_BIDDING_LAW;

        return md5($source);
    }

    /**
     * @param string $bankSlug
     * @param string $url
     *
     * @return $this
     */
    public function addProjectURLForBank(string $bankSlug, string $url): self
    {
        $key = sprintf('UF_CRM_%s_PROJECT_LINK', strtoupper($bankSlug));
        $this->{$key} = $url;
        return $this;
    }

}
