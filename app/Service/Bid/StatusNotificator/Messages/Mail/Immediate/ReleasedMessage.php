<?php

namespace App\Service\Bid\StatusNotificator\Messages\Mail\Immediate;

use App\Models\Bid;
use App\Notifications\Mail\BidMailMessage;
use Illuminate\Mail\Attachment;
use Illuminate\Support\Facades\Storage;

class ReleasedMessage extends BidMailMessage
{
    public function __construct(Bid $bid)
    {
        parent::__construct($bid);

        $this->subject = sprintf('Заявка %s выдана!🎉', $this->bid->number_request);

        $this->introLines = [
            sprintf('Отличные новости! Заявка %s выдана', $this->bid->number_request),
            'Благодарим вас за выбор YoFin'
        ];
        
        $docExtract = $this->bid->document('doc_extract_file');
        
        if ($docExtract->uploaded) {
            $attachment = Attachment::fromPath(Storage::path($docExtract->path))
                ->as('Выписка из реестра.docx');
            $this->attach($attachment);
        }
    }
}
