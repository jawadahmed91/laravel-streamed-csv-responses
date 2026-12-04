<?php

declare(strict_types=1);

namespace LaravelExamples\StreamedCsvResponses;

use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

final class CsvDownload
{
    public function download(iterable $rows): StreamedResponse
    {
        return new StreamedResponse(static function () use ($rows) {
            $stream = fopen('php://output', 'wb');

            if ($stream === false) {
                throw new RuntimeException('Could not open the response stream.');
            }

            try {
                fputcsv($stream, ['item_id', 'quantity'], escape: '');
                foreach ($rows as $row) {
                    fputcsv($stream, [(int) $row['item_id'], (int) $row['quantity']], escape: '');
                }
            } finally {
                fclose($stream);
            }
        }, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="inventory.csv"',
        ]);
    }
}
