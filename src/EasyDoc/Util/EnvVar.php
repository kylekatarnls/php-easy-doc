<?php

namespace EasyDoc\Util;

class EnvVar
{
    protected static ?array $settings = null;

    protected ?string $value;

    public function __construct(string $var)
    {
        if (static::$settings === null) {
            static::$settings = file_exists('.env') ? (parse_ini_file('.env') ?: []) : [];
            echo (file_exists('.env') ? '.env file loaded:'.implode('', array_map(static function (string $key): string {
                return "\n - $key";
            }, array_keys(static::$settings))) : 'no .env file.')."\n";
        }

        $value = getenv($var);

        $this->value = $value === false ? (static::$settings[$var] ?? null) : $value;
    }

    public function getValue(): ?string
    {
        return $this->value;
    }

    public function __toString(): string
    {
        return $this->value ?: '';
    }

    public static function reset(): void
    {
        static::$settings = null;
    }

    public static function toString(string $var): string
    {
        return (new static($var))->__toString();
    }
}
