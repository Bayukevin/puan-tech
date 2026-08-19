<?php

namespace Puan\Tech\Installer;

use RuntimeException;

final class RouteInstaller
{
    public function install(
        string $template,
        string $templateRoot,
        string $projectRoot
    ): void {
        $stubFile = $templateRoot
            . DIRECTORY_SEPARATOR
            . 'routes'
            . DIRECTORY_SEPARATOR
            . 'web.stub';

        $webRouteFile = $projectRoot
            . DIRECTORY_SEPARATOR
            . 'routes'
            . DIRECTORY_SEPARATOR
            . 'web.php';

        if (! is_file($stubFile)) {
            throw new RuntimeException(
                "Route stub tidak ditemukan: {$stubFile}"
            );
        }

        if (! is_file($webRouteFile)) {
            throw new RuntimeException(
                "routes/web.php tidak ditemukan."
            );
        }

        $routes = trim(
            file_get_contents($stubFile)
        );

        $content = file_get_contents(
            $webRouteFile
        );

        /*
         * Pastikan Route facade tersedia.
         */
        if (
            ! str_contains(
                $content,
                'use Illuminate\Support\Facades\Route;'
            )
        ) {
            $content = preg_replace(
                '/<\?php\s*/',
                "<?php\n\nuse Illuminate\\Support\\Facades\\Route;\n\n",
                $content,
                1
            );
        }

        /*
         * Hapus route welcome bawaan Laravel fresh.
         *
         * Hanya route default Laravel yang dihapus.
         */
        $content = preg_replace(
            '~Route::get\(\s*[\'"]/[\'"]\s*,\s*function\s*\(\)\s*\{\s*return\s+view\(\s*[\'"]welcome[\'"]\s*\);\s*\}\s*\);\s*~s',
            '',
            $content,
            1
        );

        /*
         * Hapus blok PUAN lama apabila ada.
         *
         * Berguna saat nanti user mengganti template.
         */
        $content = preg_replace(
            '~\R*// =========PUAN [A-Z0-9 _-]+ START========== //.*?// =========PUAN [A-Z0-9 _-]+ END========== //\s*// ============================= //\R*~s',
            "\n",
            $content
        );

        $name = strtoupper(
            match ($template) {
                'acara' => 'ACARA',
                'velzon' => 'VELZON',
                default => $template,
            }
        );

        $puanBlock = <<<PHP


// =========PUAN {$name} START========== //

// ============================= //

{$routes}

// =========PUAN {$name} END========== //

// ============================= //

PHP;

        $content = rtrim($content)
            . PHP_EOL
            . $puanBlock;

        file_put_contents(
            $webRouteFile,
            $content
        );
    }
}