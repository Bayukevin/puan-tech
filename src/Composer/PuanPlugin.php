<?php

namespace Puan\Tech\Composer;

use Composer\Composer;
use Composer\IO\IOInterface;
use Composer\Plugin\PluginInterface;
use Puan\Tech\Console\BinaryLogo;
use Puan\Tech\Console\TemplateSelector;
use Puan\Tech\Installer\TemplateInstaller;
use Throwable;

final class PuanPlugin implements PluginInterface
{
    /**
     * Daftar template yang tersedia.
     */
    private const TEMPLATES = [
        'acara' => 'Acara',
        'velzon' => 'Velzon',
    ];

    /**
     * Dipanggil Composer ketika plugin diaktifkan.
     */
    public function activate(
        Composer $composer,
        IOInterface $io
    ): void {
        /*
         |--------------------------------------------------------------------------
         | Jalankan installer hanya saat:
         |
         | composer require puan/tech
         |--------------------------------------------------------------------------
         |
         | Supaya logo dan installer tidak muncul ketika user menjalankan:
         |
         | composer install
         | composer update
         | composer dump-autoload
         |
         */
        if (! $this->isPuanRequireCommand()) {
            return;
        }

        /*
         |--------------------------------------------------------------------------
         | Tentukan root Laravel project
         |--------------------------------------------------------------------------
         */

        $projectRoot = $this->projectRoot($composer);

        /*
         |--------------------------------------------------------------------------
         | Pastikan ini benar-benar project Laravel
         |--------------------------------------------------------------------------
         */

        if (! $this->looksLikeLaravel($projectRoot)) {
            $io->writeError('');
            $io->writeError(
                '<error>PUAN.TECH installation failed.</error>'
            );

            $io->writeError(
                '<comment>PUAN.TECH must be installed from the root of a Laravel project.</comment>'
            );

            $io->writeError('');

            return;
        }

        /*
         |--------------------------------------------------------------------------
         | Tampilkan logo binary PUAN.TECH
         |--------------------------------------------------------------------------
         */

        BinaryLogo::render($io);

        /*
         |--------------------------------------------------------------------------
         | Composer non-interactive
         |--------------------------------------------------------------------------
         |
         | Contoh:
         |
         | composer require puan/tech --no-interaction
         |
         | Karena template belum dipilih, installer dihentikan.
         |
         */

        if (! $io->isInteractive()) {
            $io->write('');
            $io->write(
                '<comment>PUAN.TECH requires an interactive terminal to select a template.</comment>'
            );

            $io->write(
                '<comment>Please run: composer require puan/tech</comment>'
            );

            $io->write('');

            return;
        }

        /*
         |--------------------------------------------------------------------------
         | Pilih template
         |--------------------------------------------------------------------------
         */

        $template = (new TemplateSelector())->select($io);

        /*
         |--------------------------------------------------------------------------
         | Validasi pilihan
         |--------------------------------------------------------------------------
         */

        if (! isset(self::TEMPLATES[$template])) {
            $io->writeError('');
            $io->writeError(
                '<error>Invalid PUAN.TECH template selected.</error>'
            );
            $io->writeError('');

            return;
        }

        $templateLabel = self::TEMPLATES[$template];

        /*
         |--------------------------------------------------------------------------
         | Informasi template
         |--------------------------------------------------------------------------
         */

        $io->write('');
        $io->write(
            '<info>Selected template: '
            . $templateLabel
            . '</info>'
        );

        $io->write('');

        /*
         |--------------------------------------------------------------------------
         | Install template
         |--------------------------------------------------------------------------
         */

        try {
            (new TemplateInstaller($io))->install(
                $template,
                $projectRoot
            );

        } catch (Throwable $e) {
            $io->writeError('');

            $io->writeError(
                '<error>PUAN.TECH installation failed.</error>'
            );

            $io->writeError(
                '<comment>'
                . $e->getMessage()
                . '</comment>'
            );

            $io->writeError('');

            return;
        }

        /*
         |--------------------------------------------------------------------------
         | Selesai
         |--------------------------------------------------------------------------
         */

        $io->write('');
    }

    /**
     * Dipanggil ketika plugin dinonaktifkan.
     */
    public function deactivate(
        Composer $composer,
        IOInterface $io
    ): void {
        //
    }

    /**
     * Dipanggil ketika plugin dihapus.
     */
    public function uninstall(
        Composer $composer,
        IOInterface $io
    ): void {
        //
    }

    /**
     * Mendapatkan root Laravel project.
     */
    private function projectRoot(
        Composer $composer
    ): string {
        return dirname(
            $composer
                ->getConfig()
                ->get('vendor-dir')
        );
    }

    /**
     * Memastikan PUAN dijalankan pada Laravel project.
     */
    private function looksLikeLaravel(
        string $root
    ): bool {
        return is_file(
            $root
            . DIRECTORY_SEPARATOR
            . 'artisan'
        )
        && is_dir(
            $root
            . DIRECTORY_SEPARATOR
            . 'resources'
            . DIRECTORY_SEPARATOR
            . 'views'
        )
        && is_file(
            $root
            . DIRECTORY_SEPARATOR
            . 'routes'
            . DIRECTORY_SEPARATOR
            . 'web.php'
        )
        && is_dir(
            $root
            . DIRECTORY_SEPARATOR
            . 'public'
        );
    }

    /**
     * Pastikan installer hanya dijalankan ketika:
     *
     * composer require puan/tech
     *
     * Termasuk:
     *
     * composer require puan/tech:@dev
     * composer require puan/tech:^1.0
     */
    private function isPuanRequireCommand(): bool
    {
        $args = $_SERVER['argv'] ?? [];

        $isRequireCommand = false;
        $isPuanPackage = false;

        foreach ($args as $arg) {
            if (! is_string($arg)) {
                continue;
            }

            $argument = strtolower(
                trim($arg)
            );

            if ($argument === 'require') {
                $isRequireCommand = true;
            }

            if (
                $argument === 'puan/tech'
                || str_starts_with(
                    $argument,
                    'puan/tech:'
                )
            ) {
                $isPuanPackage = true;
            }
        }

        return $isRequireCommand
            && $isPuanPackage;
    }
}