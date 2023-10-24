<?php

namespace App\Service\News\DTO;

/**
 * Class CreateNewsDTO
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class CreateNewsDTO
{
    public int $type;
    public string $startAt;
    public string $endAt;
    
    public ?string $title;
    public ?int $delay;
    public $image256;
    public $image256Filename;
    public $imageBackground;
    public $imageBackgroundFilename;
    
}
