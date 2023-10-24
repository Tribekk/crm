<?php

namespace App\Service\Bid\Documents\Builders;

use App\Models\Bids\Bid;
use RuntimeException;
use Illuminate\Contracts\Support\Arrayable;
use App\Service\Bid\SigningLink\Bid\DTO\ChatSigningDTO;
use App\Service\Bid\SigningLink\Bid\DTO\OfferSigningDTO;
use App\Service\Bid\SigningLink\Bid\DTO\ChangesSigningDTO;
use App\Service\Bid\SigningLink\Bid\DTO\QuestionnaireSigningDTO;

class BuilderFactory
{
    /**
     * @param \App\Models\Bids\Bid                         $bid
     * @param \Illuminate\Contracts\Support\Arrayable $parameters
     *
     * @return AbstractBuilder
     */
    public static function getInstance(Bid $bid, Arrayable $parameters): AbstractBuilder
    {
        if (is_a($parameters, QuestionnaireSigningDTO::class)) {
            return (new QuestionnaireBuilder($bid))->forBanks($parameters->bankSlugs);
        }

        if (is_a($parameters, OfferSigningDTO::class)) {
            return new OfferBuilder($bid);
        }

        if (is_a($parameters, ChatSigningDTO::class)) {
            return new DiscussionBuilder($bid);
        }

        if (is_a($parameters, ChangesSigningDTO::class)) {
            return new ChangesBuilder($bid, $parameters->changeNumber);
        }

        throw new RuntimeException(sprintf('Недопустимый тип параметров: %s', get_class($parameters)));
    }
}
