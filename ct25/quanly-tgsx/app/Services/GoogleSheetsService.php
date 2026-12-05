<?php

namespace App\Services;

use Google\Client;
use Google\Service\Sheets;
use Google\Service\Sheets\ValueRange;

class GoogleSheetsService
{
    protected Sheets $service;
    protected string $spreadsheetId;

    public function __construct()
    {
        $client = new Client();

        $client->setApplicationName('Laravel TGSX');
        $client->setScopes([
            Sheets::SPREADSHEETS,
        ]);

        $client->setAuthConfig(
            config('services.google_sheets.credentials')
        );

        $this->service = new Sheets($client);

        $this->spreadsheetId = config(
            'services.google_sheets.spreadsheet_id'
        );
    }

    public function read(string $range): array
    {
        $response = $this->service->spreadsheets_values
            ->get($this->spreadsheetId, $range);

        return $response->getValues() ?? [];
    }

    public function write(string $range, array $values): void
    {
        $body = new ValueRange([
            'values' => $values,
        ]);

        $this->service->spreadsheets_values->update(
            $this->spreadsheetId,
            $range,
            $body,
            ['valueInputOption' => 'USER_ENTERED']
        );
    }
      public function append(string $range, array $values): void
    {
        $body = new ValueRange([
            'values' => [$values],
        ]);

        $this->service->spreadsheets_values->append(
            $this->spreadsheetId,
            $range,
            $body,
            [
                'valueInputOption' => 'USER_ENTERED',
                'insertDataOption' => 'INSERT_ROWS',
            ]
        );
    }
}
