<?php

namespace Puan\Tech\Console;

use Composer\IO\IOInterface;

final class TemplateSelector
{
    public function select(
        IOInterface $io
    ): string {
        $io->write('');
        $io->write(
            '<info>Select your PUAN.TECH admin template:</info>'
        );
        $io->write('');

        $choice = $io->select(
            'Template',
            [
                'Acara',
                'Velzon',
            ],
            0,
            3
        );

        return match ((int) $choice) {
            0 => 'acara',
            1 => 'velzon',

            default => 'acara',
        };
    }
}