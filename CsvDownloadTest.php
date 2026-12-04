<?php

declare(strict_types=1);

namespace LaravelExamples\StreamedCsvResponses\Tests;

use LaravelExamples\StreamedCsvResponses\CsvDownload;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;
use PHPUnit\Framework\TestCase;

final class CsvDownloadTest extends TestCase
{
    public function test_streams_headers_and_numeric_columns(): void
    {
        $response = (new CsvDownload())->download([['item_id' => 7, 'quantity' => 2]]);
        ob_start();
        try {
            $response->sendContent();
            self::assertSame("item_id,quantity\n7,2\n", ob_get_contents());
        } finally {
            ob_end_clean();
        }
        self::assertSame('attachment; filename="inventory.csv"', $response->headers->get('Content-Disposition'));
    }
}
