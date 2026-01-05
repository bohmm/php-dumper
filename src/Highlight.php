<?php

namespace Bohmm\PhpDumper;

trait Highlight
{
    private string $typeCss = 'color: #f9a8d4;';
    private string $keyCss = 'color: #fdba74;';
    private string $valueCss = 'color: #7dd3fc;';
    private string $visibilityCss = 'color: #c4b5fd;';

    private function hlType(string $item): string
    {
        return '<span style="' . $this->typeCss . '">' . $item . '</span>';
    }

    private function hlKey(string $item): string
    {
        return '<span style="' . $this->keyCss . '">' . $item . '</span>';
    }

    private function hlValue(string $item): string
    {
        return '<span style="' . $this->valueCss . '">' . $item . '</span>';
    }

    private function hlVisibility(string $item): string
    {
        return '<span style="' . $this->visibilityCss . '">' . $item . '</span>';
    }
}
