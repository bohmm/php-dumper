<?php

require __DIR__ . '/../vendor/autoload.php';

class Book
{
    private int $id = 123;
    private string $title = 'Dune';
    private string $author = 'Frank Herbert';
    private array $genres = ['novel', 'sci-fi'];
    protected bool $read = true;
};
$var = new Book;

// $dumper = new \Bohmm\PhpDumper\Dumper($var);
// echo $dumper->dump();

// $dumper = new \Bohmm\PhpDumper\Dumper($var, true);
// echo $dumper->dump();

# default mode
dump($var);

# inline mode
dump($var, true);

# dump function and terminate next scripts
// ddump($var);

echo '<pre>';
echo '<br><br><b>VAR_DUMP example</b><br><br>';
var_dump($var);
echo '</pre>';

echo '<pre>';
echo '<br><br><b>PRINT_R example</b><br><br>';
print_r($var);
echo '</pre>';
