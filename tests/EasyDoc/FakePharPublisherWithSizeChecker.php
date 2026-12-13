<?php

namespace EasyDoc\Tests;

use EasyDoc\Util\PharPublisher;
use EasyDoc\Util\SizeChecker;
use SimpleCli\Writer;

class FakePharPublisherWithSizeChecker implements PharPublisher, SizeChecker
{
    public static ?self $lastPublisher = null;

    public ?Writer $output = null;

    public ?int $minimumSize = null;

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

    public function setPharMinimumSize(int $minimumSize): void
    {
        $this->minimumSize = $minimumSize;
    }
}
