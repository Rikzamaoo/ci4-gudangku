<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 *
 * Extend this class in any new controllers:
 * ```
 *     class Home extends BaseController
 * ```
 *
 * For security, be sure to declare any new methods as protected or private.
 */
abstract class BaseController extends Controller
{
    /**
     * Be sure to declare properties for any property fetch you initialized.
     * The creation of dynamic property is deprecated in PHP 8.2.
     */

    // protected $session;

    /**
     * @param CLIRequest|IncomingRequest $request
     *
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Load here all helpers you want to be available in your controllers that extend BaseController.
        // Caution: Do not put the this below the parent::initController() call below.
        // $this->helpers = ['form', 'url'];

        // Caution: Do not edit this line.
        parent::initController($request, $response, $logger);

        // Preload any models, libraries, etc, here.
        // $this->session = service('session');
    }

    /**
     * Validasi token satu kali pakai (idempotency) untuk mencegah submit ganda.
     */
    protected function verifySubmissionToken(string $sessionKey): bool
    {
        $sessionToken = (string) session()->get($sessionKey);
        $formToken    = (string) $this->request->getPost('submission_token');

        return $sessionToken !== '' && $formToken !== '' && hash_equals($sessionToken, $formToken);
    }

    /**
     * Validasi file upload CSV (maks. 2 MB, ekstensi .csv, maks. 500 baris data)
     * dan kembalikan peta header + daftar baris bernomor.
     *
     * @param list<string> $requiredCols
     * @return array{error: ?string, headerMap: array<string, int>, rows: list<array{line: int, data: array<int, string|null>}>}
     */
    protected function readValidatedCsvUpload(array $requiredCols): array
    {
        $file = $this->request->getFile('csv_file');
        if (! $file || ! $file->isValid() || $file->hasMoved()) {
            return ['error' => 'File CSV wajib diunggah dan tidak boleh rusak.', 'headerMap' => [], 'rows' => []];
        }

        if ($file->getSizeByUnit('kb') > 2048) {
            return ['error' => 'Ukuran file CSV maksimal 2 MB.', 'headerMap' => [], 'rows' => []];
        }

        if (strtolower((string) $file->getClientExtension()) !== 'csv') {
            return ['error' => 'Format file harus .csv.', 'headerMap' => [], 'rows' => []];
        }

        $handle = fopen($file->getTempName(), 'r');
        if ($handle === false) {
            return ['error' => 'File CSV tidak dapat dibaca.', 'headerMap' => [], 'rows' => []];
        }

        $header = fgetcsv($handle);
        if (! is_array($header) || empty($header)) {
            fclose($handle);

            return ['error' => 'File CSV kosong atau tidak memiliki baris header.', 'headerMap' => [], 'rows' => []];
        }

        $header[0] = (string) preg_replace('/^\xEF\xBB\xBF/', '', (string) $header[0]);
        $headerMap = [];
        foreach ($header as $idx => $col) {
            $headerMap[strtolower(trim((string) $col))] = $idx;
        }

        foreach ($requiredCols as $req) {
            if (! array_key_exists($req, $headerMap)) {
                fclose($handle);

                return [
                    'error'     => 'Header CSV tidak lengkap. Kolom wajib: ' . implode(', ', $requiredCols) . '.',
                    'headerMap' => [],
                    'rows'      => [],
                ];
            }
        }

        $rows    = [];
        $lineNum = 1;
        while (($row = fgetcsv($handle)) !== false) {
            $lineNum++;
            if (count(array_filter($row, static fn ($v) => trim((string) $v) !== '')) === 0) {
                continue;
            }
            if (count($rows) >= 500) {
                fclose($handle);

                return ['error' => 'Jumlah baris data maksimal 500 baris per import.', 'headerMap' => [], 'rows' => []];
            }
            $rows[] = ['line' => $lineNum, 'data' => $row];
        }

        fclose($handle);

        return ['error' => null, 'headerMap' => $headerMap, 'rows' => $rows];
    }
}
