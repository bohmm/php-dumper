<?php

namespace Bohmm\PhpDumper;

use Bohmm\PhpDumper\Highlight;
use Bohmm\PhpDumper\Render;
use Closure;
use ReflectionClass;
use ReflectionFunction;
use stdClass;

class Dumper
{
    use Highlight, Render;

    private mixed $var;
    private bool $mode;

    private const BRACKET = '{}';
    private const QUOTE = '\'';
    private const SPACE = '    ';

    public function __construct(mixed $var, bool $mode = false)
    {
        $this->var = $var;
        $this->mode = $mode;
    }

    public function dump(): string
    {
        if ($this->mode === true) {
            return $this->renderInlineMode($this->handle($this->var));
        }

        return $this->renderDefaultMode($this->handle($this->var));
    }

    private function handle(mixed $var, int $level = 0): string
    {
        $type = gettype($var);

        return match ($type) {
            'NULL' => $this->provideNull(),
            'boolean' => $this->provideBoolean($var),
            'integer' => $this->provideInteger($var),
            'double' => $this->provideDouble($var),
            'string' => $this->provideString($var),
            'array' => $this->provideArray($var, $level),
            'object' => $this->detectObjectType($var, $level),
            'resource' => $this->provideResource($var),
            'resource (closed)' => $this->provideResource($var),
            default => 'unknown type: ' . $this->hlType($type)
        };
    }

    private function detectObjectType(object $var, int $level): string
    {
        if ($var instanceof stdClass) {
            return $this->provideStdClass($var, $level);
        }

        if ($var instanceof Closure) {
            return $this->provideClosure($var, $level);
        }

        return $this->provideObject($var, $level);
    }

    private function boolToString(bool $var): string
    {
        return $var ? 'true' : 'false';
    }

    private function provideNull(): string
    {
        $output = $this->hlValue('NULL');
        return $output;
    }

    private function provideBoolean(bool $var): string
    {
        $output = $this->hlType('bool') . ' ' . $this->hlValue($this->boolToString($var));
        return $output;
    }

    private function provideInteger(int $var): string
    {
        $output = $this->hlType('int') . ' ' . $this->hlValue($var);
        return $output;
    }

    private function provideDouble(float $var): string
    {
        $output = $this->hlType('float') . ' ' . $this->hlValue($var);
        return $output;
    }

    private function provideString(string $var): string
    {
        $output = $this->hlType('string') . ' ' . self::QUOTE . $this->hlValue($var) . self::QUOTE;
        return $output;
    }

    private function provideArray(array $var, int $level): string
    {
        $indent = str_repeat(self::SPACE, $level);

        $output = $this->hlType('array');
        $output .= PHP_EOL . $indent . self::BRACKET[0];

        foreach ($var as $key => $item) {
            $output .= PHP_EOL . $indent . self::SPACE . '[' . $this->hlKey($key) . '] => ' . $this->handle($item, $level + 1);
        }

        $output .= PHP_EOL . $indent . self::BRACKET[1];
        return $output;
    }

    private function provideStdClass(object $var, int $level): string
    {
        $indent = str_repeat(self::SPACE, $level);

        $class = get_class($var);
        $props = get_object_vars($var);

        $output = $this->hlType('object') . ' ' . $class;
        $output .= PHP_EOL . $indent . self::BRACKET[0];

        foreach ($props as $key => $item) {
            $output .= PHP_EOL . $indent . self::SPACE . '[' . $this->hlKey($key) . '] => ' . $this->handle($item, $level + 1);
        }

        $output .= PHP_EOL . $indent . self::BRACKET[1];
        return $output;
    }

    private function provideClosure(object $var, int $level): string
    {
        $indent = str_repeat(self::SPACE, $level);

        $class = get_class($var);
        $ref = new ReflectionFunction($var);
        $static = $ref->getStaticVariables();
        $params = $ref->getParameters();

        $props = [
            'name' => $ref->getName(),
            'file' => $ref->getFileName() ?: '',
            'line' => $ref->getStartLine() ?: ''
        ];

        if (!empty($static)) {
            $props['static'] = $static;
        };

        if (!empty($params)) {
            foreach ($params as $p) {
                $name = '$' . $p->getName();
                $items[$name] = $p->hasType() ? (string) $p->gettype() : '';
            }

            $props['parameter'] = $items ?? [];
        }

        $output = $this->hlType('object') . ' ' . $class;
        $output .= PHP_EOL . $indent . self::BRACKET[0];

        foreach ($props as $key => $item) {
            $output .= PHP_EOL . $indent . self::SPACE . '[' . $this->hlKey($key) . '] => ' . $this->handle($item, $level + 1);
        }

        $output .= PHP_EOL . $indent . self::BRACKET[1];
        return $output;
    }

    private function provideObject(object $var, int $level): string
    {
        $indent = str_repeat(self::SPACE, $level);

        $class = get_class($var);
        $ref = new ReflectionClass($var);
        $props = $ref->getProperties();

        $output = $this->hlType('object') . ' ' . $class;
        $output .= PHP_EOL . $indent . self::BRACKET[0];

        foreach ($props as $prop) {
            $visibility = $prop->isPrivate() ? 'private' : ($prop->isProtected() ? 'protected' : 'public');
            $key = $prop->getName();
            $item = $prop->getValue($var);
            $output .= PHP_EOL . $indent . self::SPACE . '[' . $this->hlVisibility($visibility) . ' ' . $this->hlKey($key) . '] => ' . $this->handle($item, $level + 1);
        }

        $output .= PHP_EOL . $indent . self::BRACKET[1];
        return $output;
    }

    private function provideResource($var): string
    {
        $resource = gettype($var);
        $id = get_resource_id($var);
        $type = get_resource_type($var);

        $output = $this->hlType($resource) . ' ' . $this->hlKey($id) . ' of type ' . self::QUOTE . $this->hlValue($type) . self::QUOTE;
        return $output;
    }
}
