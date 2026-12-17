<?php

namespace App\Services;

use Google\Client;
use Google\Service\Sheets;
use Google\Service\Sheets\ValueRange;
use Illuminate\Support\Facades\Cache;
use GuzzleHttp\Client as HttpClient;

class GoogleSheetsService
{
    protected Sheets $service;
    protected string $spreadsheetId;

    protected int $cacheSeconds = 30;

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

        $client->setHttpClient(new HttpClient([
            'timeout' => 15,
            'connect_timeout' => 5,
        ]));

        $this->service = new Sheets($client);

        $this->spreadsheetId = (string) config(
            'services.google_sheets.spreadsheet_id'
        );
    }

    /**
     * Đọc dữ liệu có cache.
     */
    public function read(string $range): array
    {
        $sheetName = $this->extractSheetName($range);

        $version = Cache::get(
            $this->versionCacheKey($sheetName),
            1
        );

        $cacheKey = 'tgsx:sheets:read:' . sha1(
            $this->spreadsheetId . '|' .
            $sheetName . '|' .
            $version . '|' .
            $range
        );

        return Cache::remember(
            $cacheKey,
            now()->addSeconds($this->cacheSeconds),
            function () use ($range) {
                return $this->readFromGoogle($range);
            }
        );
    }

    /**
     * Đọc trực tiếp Google Sheets, không sử dụng cache.
     */
    public function readFresh(string $range): array
    {
        return $this->readFromGoogle($range);
    }

    protected function readFromGoogle(string $range): array
    {
        $response = $this->service
            ->spreadsheets_values
            ->get($this->spreadsheetId, $range);

        return $response->getValues() ?? [];
    }

    /**
     * Ghi đè dữ liệu.
     */
    public function write(string $range, array $values): void
    {
        $body = new ValueRange([
            'values' => $values,
        ]);

        $this->service->spreadsheets_values->update(
            $this->spreadsheetId,
            $range,
            $body,
            [
                'valueInputOption' => 'USER_ENTERED',
            ]
        );

        $this->invalidateSheetCache($range);
    }

    /**
     * Thêm một dòng dữ liệu.
     */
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

        $this->invalidateSheetCache($range);
    }

    /**
     * Xóa hiệu lực cache của trang tính sau khi ghi.
     */
    public function invalidateSheetCache(string $range): void
    {
        $sheetName = $this->extractSheetName($range);
        $key = $this->versionCacheKey($sheetName);

        $version = (int) Cache::get($key, 1);

        Cache::put(
            $key,
            $version + 1,
            now()->addDays(30)
        );
    }

    protected function versionCacheKey(string $sheetName): string
    {
        return 'tgsx:sheets:version:' . sha1(
            $this->spreadsheetId . '|' . $sheetName
        );
    }

    protected function extractSheetName(string $range): string
    {
        $sheet = explode('!', $range, 2)[0] ?? '';

        return trim($sheet, " \t\n\r\0\x0B'");
    }

/**
 * Đọc dữ liệu gốc phục vụ báo cáo thống kê.
 */
public function readReportRows(string $range): array
{
    $response = $this->service
        ->spreadsheets_values
        ->get(
            $this->spreadsheetId,
            $range,
            [
                'valueRenderOption' => 'UNFORMATTED_VALUE',
                'dateTimeRenderOption' => 'SERIAL_NUMBER',
            ]
        );

    return $response->getValues() ?? [];
}

}
