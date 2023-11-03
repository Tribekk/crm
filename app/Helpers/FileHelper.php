<?php

namespace App\Helpers;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class FileHelper
{
    /**
     * @param string $originalBasename
     * @param string|null $desiredFileName
     *
     * @return string
     */
    public static function generateBasenameWithStamp(string $originalBasename, string $desiredFileName = null): string
    {
        $format = '%file_name(%stamp).%ext';
        
        $ext = File::extension($originalBasename);
        $originalExt = null;
        if ($ext === 'sig') {
            $originalExt = File::extension(Str::beforeLast($originalBasename, '.'));
        }
        
        $stamp = now()->format('d_m_Y_H-i-s');
        
        return strtr(
            $format,
            [
                '%file_name' => $desiredFileName ?? Str::beforeLast($originalBasename, '.' . $originalExt),
                '%stamp' => $stamp,
                '%ext' => implode('.', array_filter([$originalExt, $ext])),
            ]
        );
    }
    
}
