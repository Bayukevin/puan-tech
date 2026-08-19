<?php

namespace Puan\Tech\Installer;

use Composer\IO\IOInterface;
use FilesystemIterator;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use RuntimeException;

final class TemplateInstaller
{
    public function __construct(
        private IOInterface $io
    ) {
    }

    public function install(
        string $template,
        string $projectRoot
    ): void {
        $packageRoot = dirname(
            __DIR__,
            2
        );

        $templateRoot = $packageRoot
            . DIRECTORY_SEPARATOR
            . 'templates'
            . DIRECTORY_SEPARATOR
            . $template;

        if (! is_dir($templateRoot)) {
            throw new RuntimeException(
                "Template {$template} tidak ditemukan."
            );
        }

        $this->io->write('');
        $this->io->write(
            '<info>Installing '
            . strtoupper($template)
            . '...</info>'
        );
        $this->io->write('');

        /*
         |--------------------------------------------------------------------------
         | PUBLIC
         |--------------------------------------------------------------------------
         */

        $this->io->write(
            '<comment>[1/4]</comment> Installing public assets...'
        );

        $this->copyDirectory(
            $templateRoot
                . DIRECTORY_SEPARATOR
                . 'public',

            $projectRoot
                . DIRECTORY_SEPARATOR
                . 'public'
        );

        $this->io->write(
            '<info>      ✓ Public assets installed</info>'
        );

        /*
         |--------------------------------------------------------------------------
         | RESOURCES
         |--------------------------------------------------------------------------
         */

        $this->io->write(
            '<comment>[2/4]</comment> Installing resources...'
        );

        $this->copyDirectory(
            $templateRoot
                . DIRECTORY_SEPARATOR
                . 'resources',

            $projectRoot
                . DIRECTORY_SEPARATOR
                . 'resources'
        );

        $this->io->write(
            '<info>      ✓ Blade resources installed</info>'
        );

        /*
         |--------------------------------------------------------------------------
         | ROUTES
         |--------------------------------------------------------------------------
         */

        $this->io->write(
            '<comment>[3/4]</comment> Registering routes...'
        );

        (new RouteInstaller())->install(
            $template,
            $templateRoot,
            $projectRoot
        );

        $this->io->write(
            '<info>      ✓ Routes registered</info>'
        );

        /*
         |--------------------------------------------------------------------------
         | STATE
         |--------------------------------------------------------------------------
         */

        $this->io->write(
            '<comment>[4/4]</comment> Saving installation state...'
        );

        $this->writeState(
            $template,
            $projectRoot
        );

        $this->io->write(
            '<info>      ✓ Installation state saved</info>'
        );

        /*
         |--------------------------------------------------------------------------
         | COMPLETE
         |--------------------------------------------------------------------------
         */

        $this->io->write('');
        $this->io->write(
            '<info>PUAN.TECH installation completed successfully.</info>'
        );

        $this->io->write('');
        $this->io->write(
            'Run:'
        );

        $this->io->write(
            '<comment>php artisan serve</comment>'
        );

        $this->io->write('');

        $this->io->write(
            'Open:'
        );

        $this->io->write(
            '<comment>http://127.0.0.1:8000</comment>'
        );

        $this->io->write('');
    }

    private function copyDirectory(
        string $source,
        string $destination
    ): void {
        if (! is_dir($source)) {
            return;
        }

        if (! is_dir($destination)) {
            mkdir(
                $destination,
                0755,
                true
            );
        }

        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator(
                $source,
                FilesystemIterator::SKIP_DOTS
            ),
            RecursiveIteratorIterator::SELF_FIRST
        );

        foreach ($iterator as $item) {
            $target = $destination
                . DIRECTORY_SEPARATOR
                . $iterator->getSubPathName();

            if ($item->isDir()) {
                if (! is_dir($target)) {
                    mkdir(
                        $target,
                        0755,
                        true
                    );
                }

                continue;
            }

            $targetDirectory = dirname(
                $target
            );

            if (! is_dir($targetDirectory)) {
                mkdir(
                    $targetDirectory,
                    0755,
                    true
                );
            }

            copy(
                $item->getPathname(),
                $target
            );
        }
    }

    private function writeState(
        string $template,
        string $projectRoot
    ): void {
        $state = [
            'package' => 'puan/tech',
            'template' => $template,
            'installed' => true,
            'installed_at' => date(DATE_ATOM),
        ];

        file_put_contents(
            $projectRoot
                . DIRECTORY_SEPARATOR
                . '.puan.json',

            json_encode(
                $state,
                JSON_PRETTY_PRINT
                | JSON_UNESCAPED_SLASHES
            ) . PHP_EOL
        );
    }
}