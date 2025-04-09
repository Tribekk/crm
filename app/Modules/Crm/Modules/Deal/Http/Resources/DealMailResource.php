<?php

namespace App\Modules\Crm\Modules\Deal\Http\Resources;

use App\Modules\Crm\Models\CrmDealMail;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DealMailResource extends JsonResource
{
    public function __construct(private readonly CrmDealMail $mail)
    {
        parent::__construct($mail);
    }

    public function toArray(Request $request): array
    {
        return [
            'from' => $this->mail->from,
            'to' => $this->mail->to,
            'date' => $this->mail->date,
            'subject' => $this->mail->subject,
            'body' => $this->parseBody($this->mail->body),
            'attachments' => $this->mail->attachments
        ];
    }

    /**
     * @param string|null $body
     *
     * @return string
     */
    private function parseBody(?string $body): string
    {
        if (empty($body)) {
            return '';
        }
        $body = str_replace("\r\n", " ", $body);
        $body = preg_replace('/[\s]{2,}/', ' ', $body);
        $body = preg_replace('/<style\b[^>]*>.*?<\/style>/si', '', $body);
        return preg_replace('/\s+(style|class)="[^"]*"/i', '', $body);
    }
}
