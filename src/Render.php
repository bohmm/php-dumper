<?php

namespace Bohmm\PhpDumper;

trait Render
{
    private string $wrapCss = '
        margin-bottom: 10px;
    ';
    private string $dumpCss = '
        display: block;
        margin: 0;
        padding: 10px 14px;
        font-family: monospace;
        font-size: 12px;
        line-height: 18px;
        color: #f8fafc;
        background-color: #0f172a;
    ';

    private function renderDefaultMode(string $content): string
    {
        $output = '<div style="' . $this->wrapCss . '">';
        $output .= '<pre style="' . $this->dumpCss . '">' . $content . '</pre>';
        $output .= '</div>';
        return $output;
    }

    private function renderInlineMode(string $content): string
    {
        $output = '<div style="' . $this->wrapCss . '">';
        $output .= '<span style="' . $this->dumpCss . '">' . $content . '</span>';
        $output .= '</div>';
        return $output;
    }
}
