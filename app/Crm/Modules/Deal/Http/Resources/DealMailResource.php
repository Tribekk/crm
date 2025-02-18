<?php

namespace App\Crm\Modules\Deal\Http\Resources;

use App\Crm\Models\CrmDealMail;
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
     * @param string $body
     *
     * @return string
     */
    private function parseBody(string $body): string
    {
        $body = preg_replace('/<style\b[^>]*>.*?<\/style>/si', '', $body);
        return preg_replace('/<([a-z][a-z0-9]*)[^>]*?(\/?)>/i', '<$1$2>', $body);
    }
}
