<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

/**
 * Base class untuk seluruh custom command CLI Gudangku.
 */
abstract class BaseGudangkuCommand extends BaseCommand
{
    /**
     * Ambil nilai opsi CLI dengan fallback parsing `--option=value` dari argv.
     */
    protected function readOption(string $name, ?string $default = null): ?string
    {
        $val = CLI::getOption($name);
        if ($val === null) {
            $prefix = "--{$name}=";
            foreach ($_SERVER['argv'] ?? [] as $arg) {
                if (is_string($arg) && str_starts_with($arg, $prefix)) {
                    $val = substr($arg, strlen($prefix));
                    break;
                }
            }
        }

        if ($val === null || $val === true) {
            return $default;
        }

        $trimmed = trim((string) $val);

        return $trimmed === '' ? $default : $trimmed;
    }
}
