<?php

/**
 * display the variable (default or inline mode)
 */
if (!function_exists('dump')) {
    function dump(mixed $var, bool $mode = false): void
    {
        $dumper = new \Bohmm\PhpDumper\Dumper($var, $mode);
        echo $dumper->dump();
    }
}

/**
 * display the variable and terminate other scripts (default or inline mode)
 */
if (!function_exists('ddump')) {
    function ddump(mixed $var, bool $mode = false): void
    {
        $dumper = new \Bohmm\PhpDumper\Dumper($var, $mode);
        echo $dumper->dump();
        exit;
    }
}
