<?php

namespace App\Models\Traits;

use MyCLabs\Enum\Enum;
use Illuminate\Database\Eloquent\Builder;

/**
 * @property array $tags
 *
 * @method Builder withTag(Enum $tag) @see $this->scopeWithTag() -  Получить список моделей с указанным ТЭГОМ
 */
trait Taggable
{
    /**
     * @param \App\Enums\BidTagsEnum $tag
     *
     * @return \Illuminate\Database\Eloquent\Model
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
     * @param \MyCLabs\Enum\Enum $tag
     *
     * @return \Illuminate\Database\Eloquent\Model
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
     * @param \MyCLabs\Enum\Enum $tag
     *
     * @return bool
     */
    public function hasTag(Enum $tag): bool
    {
        return in_array($tag->getValue(), $this->tags);
    }
    
    /**
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param \MyCLabs\Enum\Enum                    $tag
     *
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeWithTag(Builder $query, Enum $tag): Builder
    {
        $table = $this->getTable();
        return $query->whereRaw($table . '.tags::jsonb @> \'"' . $tag->getValue() . '"\'');
    }
    
}
