<?php

namespace EasyDoc\Tests;

use EasyDoc\Util\PharPublisher;
use SimpleCli\Writer;

class FakePharPublisher implements PharPublisher
{
    public static ?self $lastPublisher = null;

    public ?Writer $output = null;

    public function __construct(
        public string $defaultRepository,
        public string $downloadDirectory,
    ) {
        static::$lastPublisher = $this;
    }

    public function publishPhar(?Writer $output = null, ?string $fileName = null): void
    {
        $this->output = $output;
    }
}
