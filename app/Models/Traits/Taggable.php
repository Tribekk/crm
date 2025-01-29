<?php

namespace App\Models\Traits;

use App\Enums\BidTagsEnum;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use MyCLabs\Enum\Enum;

/**
 * @property array $tags
 *
 * @method Builder withTag(Enum $tag) @see $this->scopeWithTag() -  Получить список моделей с указанным ТЭГОМ
 */
trait Taggable
{
    /**
     * @param BidTagsEnum $tag
     *
     * @return Model
     */
    public function applyTag(Enum $tag): self
    {
        if (in_array($tag->getValue(), $this->tags)) {
            return $this;
        }

        $tags = $this->tags;
        $tags[] = $tag->getValue();

        $this->tags = $tags;

        return $this;
    }

    /**
     * @param Enum $tag
     *
     * @return Model
     */
    public function removeTag(Enum $tag): self
    {
        if (!in_array($tag->getValue(), $this->tags)) {
            return $this;
        }

        $index = array_search($tag->getValue(), $this->tags);
        $tags = $this->tags;
        array_splice($tags, $index, 1);

        $this->tags = $tags;

        return $this;
    }

    /**
     * @param Enum $tag
     *
     * @return bool
     */
    public function hasTag(Enum $tag): bool
    {
        return in_array($tag->getValue(), $this->tags);
    }

    /**
     * @param Builder $query
     * @param Enum    $tag
     *
     * @return Builder
     */
    public function scopeWithTag(Builder $query, Enum $tag): Builder
    {
        $table = $this->getTable();
        return $query->whereRaw($table . '.tags::jsonb @> \'"' . $tag->getValue() . '"\'');
    }

}
