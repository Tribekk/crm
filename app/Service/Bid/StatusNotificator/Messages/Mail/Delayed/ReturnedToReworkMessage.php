<?php

namespace App\Service\Bid\StatusNotificator\Messages\Mail\Delayed;

use App\Enums\DelayedNotificationThresholdEnum;
use App\Models\Bids\Bid;
use App\Models\DelayedNotification;
use App\Notifications\Mail\BidMailMessage;
use App\Service\PackageOfDocuments\Document;
use App\Service\PackageOfDocuments\Questionnaire\QuestionnairePackage;
use App\Source\PartnerIntegration\YoRobot\Exception\AuthException;
use ClassTransformer\Exceptions\ClassNotFoundException;

class ReturnedToReworkMessage extends BidMailMessage
{

    private DelayedNotificationThresholdEnum $threshold;

    /**
     * @param DelayedNotification $delayedNotification
     * @throws AuthException
     * @throws ClassNotFoundException
     * @throws \ReflectionException
     */
    public function __construct(
        protected DelayedNotification $delayedNotification
    )
    {
        /** @var Bid $bid */
        $bid = $this->delayedNotification->notifiable;
        $this->threshold = $this->delayedNotification->threshold;

        parent::__construct($bid);

        if ($this->threshold->equals(DelayedNotificationThresholdEnum::HOURS_2())) {
            $this->subject = sprintf('Заявка %s необходимо отработать запрос от Банка', $this->bid->number_request);
            $this->introLines = [
                sprintf('Ваша заявка %s на доработке. Для положительного решения по заявке банк запрашивает документы.', $this->bid->number_request),
                'Как можно скорее внесите правки в заявку и получите банковский продукт на самых выгодных условиях!'
            ];
        } else if ($this->threshold->equals(DelayedNotificationThresholdEnum::HOURS_6())) {
            $this->subject = sprintf('Заявка %s запрос от Банка', $this->bid->number_request);
            $this->introLines = [
                sprintf('Вашу заявку %s банк отправил на доработку. Необходимо отработать запрос от банка.', $this->bid->number_request),
                'Как только запрос будет выполнен, банк вынесет положительное решение! Поторопитесь!'
            ];
        } else if ($this->threshold->equals(DelayedNotificationThresholdEnum::HOURS_24()) || $this->threshold->equals(DelayedNotificationThresholdEnum::DAYS_3())) {
            $this->subject = sprintf('Вашу заявку %s Банк отправил на доработку', $this->bid->number_request);
            $this->introLines = [
                'Необходимо отредактировать заявку и отправить документы.',
                $this->bid->extended->bank_comment,
            ];

            $documentsWithComments = (new QuestionnairePackage($this->bid))
                ->getCollection()->checkLoad()->filter(fn(Document $document) => $document->hasComment());

            if ($documentsWithComments->isNotEmpty()) {
                $this->introLines[] = 'Прикрепите к заявке документы:';
                $this->introLines[] = $documentsWithComments->pluck('title')->join(', ');
            }

            $this->introLines[] = 'Как только заявка будет отредактирована, банк вынесет положительное решение! Поторопитесь!';
        } else if ($this->threshold->equals(DelayedNotificationThresholdEnum::DAYS_9())) {
            $this->subject = sprintf('Отработайте Заявку %s', $this->bid->number_request);
            $this->introLines = [
                'Необходимо отработать заявку и отправить документы. Если вы не отработаете заявку в течении 24 часов, ваша заявка автоматиески получит статус "Неактуально"',
                'Если вам необходимо больше времени для отработки, обратитесь к своему куратору',
            ];
        } else {
            throw new \RuntimeException(
                sprintf('Заявка %d. Недопустимый интервал %s', $this->bid->id, $this->threshold->getValue())
            );
        }
    }
}
