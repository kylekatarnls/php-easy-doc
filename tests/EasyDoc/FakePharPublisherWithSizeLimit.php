<?php

namespace EasyDoc\Tests;

use EasyDoc\Util\PharPublisher;
use EasyDoc\Util\SizeLimiter;
use SimpleCli\Writer;

class FakePharPublisherWithSizeLimit implements PharPublisher, SizeLimiter
{
    public static ?self $lastPublisher = null;

    public ?Writer $output = null;

    public ?int $sizeLimit = null;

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

    public function setTotalSizeLimit(int $totalSizeLimit): void
    {
        $this->sizeLimit = $totalSizeLimit;
    }
}
