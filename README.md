# PHP dumper

A simple tool for displaying pretty, colorful and clear formatted PHP variables.

![Banner](https://github.com/user-attachments/assets/5be155ec-1982-4b85-ba90-4d76878d7ff5)

supported types: `null` `boolean` `integer` `float` `string` `array` `object` `closure` `resource`

## Install

easy installation via composer

```bash
composer require --dev bohmm/php-dumper
```

## Usage

Using PHP dumper is easy. Enter a variable as the first parameter in the constructor.
PHP dumper allows two display modes `default` or `inline`, which can be set using the
second parameter (false = default, true = inline).

default usage:

```php
require __DIR__ . '/path/to/autoload.php';

$variable = 'hello world';

# display default mode
$dumper = new \Bohmm\PhpDumper\Dumper($variable);
echo $dumper->dump();

# display inline mode
$dumper = new \Bohmm\PhpDumper\Dumper($variable, true);
echo $dumper->dump();
```

or via helper functions `dump` or `ddump`:

```php
require __DIR__ . '/path/to/autoload.php';

$variable = 'hello world';

# display the variable (default or inline mode)
dump($variable);
dump($variable, true);

# display the variable and terminate other scripts (default or inline mode)
ddump($variable);
ddump($variable, true);
```

## Disclaimer

This software is provided "as is", without any warranty of any kind,
and is used at the user's own risk. The author assumes no liability
for damages resulting from the use or misuse of this package.

## License

PHP dumper is provided under the [MIT license](LICENSE).