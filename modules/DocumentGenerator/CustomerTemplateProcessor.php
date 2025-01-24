<?php

namespace Modules\DocumentGenerator;

use PhpOffice\PhpWord\TemplateProcessor;

/**
 * Class CustomerTemplateProcessor
 *
 *  Исправляет работу методов TemplateProcessor:
 *  - deleteBlock
 *  - cloneBlock
 *
 * @package Modules\DocumentGenerator
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class CustomerTemplateProcessor extends TemplateProcessor
{
    /**
     * @param string $blockname
     * @param string $replacement
     */
    public function replaceBlock($blockname, $replacement): void
    {
        $this->tempDocumentMainPart = preg_replace(
            '/(\${' . $blockname . '})(.*?)(\${\/' . $blockname . '})/is',
            $replacement,
            $this->tempDocumentMainPart
        );
    }

    /**
     * @param string $blockname
     */
    public function deleteBlock($blockname): void
    {
        $this->cloneBlock($blockname, 0, true, true);
    }

    /**
     * @param string     $blockname
     * @param int        $clones
     * @param bool       $replace
     * @param false      $indexVariables
     * @param null|array $variableReplacements
     *
     * @return null|string
     */
    public function cloneBlock($blockname, $clones = 1, $replace = true, $indexVariables = false, $variableReplacements = null)
    {
        $idxTag = mb_strpos($this->tempDocumentMainPart, '${' . $blockname . '}');
        if ($idxTag === false) {
            return null;
        }
        $idxStart = mb_strrpos(mb_substr($this->tempDocumentMainPart, 0, $idxTag), '<w:p ');
        $idxEnd = mb_strpos($this->tempDocumentMainPart, '${/' . $blockname . '}', $idxTag);
        if ($idxStart === false || $idxEnd === false) {
            return null;
        }
        $idxEnd = mb_strpos($this->tempDocumentMainPart, '</w:p>', $idxEnd);
        if ($idxEnd === false) {
            return null;
        }
        $idxEnd += 6;
        $what = mb_substr($this->tempDocumentMainPart, $idxStart, $idxEnd - $idxStart);

        $idxContentStart = mb_strpos($what, 'p>');
        $idxContentEnd = mb_strrpos($what, '<w:p ');
        if ($idxContentStart === false || $idxContentEnd === false) {
            return null;
        }
        $idxContentStart += 2;
        $xmlBlock = mb_substr($what, $idxContentStart, $idxContentEnd - $idxContentStart);

        if ($replace) {
            $by = [];
            if ($indexVariables) {
                $by = $this->indexClonedVariables($clones, $xmlBlock);
            } elseif ($variableReplacements !== null) {
                $by = $this->replaceClonedVariables($variableReplacements, $xmlBlock);
            } else {
                for ($i = 1; $i <= $clones; $i++) {
                    $by[] = $xmlBlock;
                }
            }
            $by = implode('', $by);
            $this->tempDocumentMainPart = str_replace($what, $by, $this->tempDocumentMainPart);
        }

        return $xmlBlock;
    }
}
