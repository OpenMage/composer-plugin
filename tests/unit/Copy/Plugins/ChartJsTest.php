<?php

/**
 * OpenMage
 *
 * This source file is subject to the Open Software License (OSL 3.0)
 * that is bundled with this package in the file LICENSE.txt.
 * It is also available at https://opensource.org/license/osl-3-0-php
 *
 * @category   OpenMage
 * @package    OpenMage_Tests
 * @copyright  Copyright (c) 2024 The OpenMage Contributors (https://www.openmage.org)
 * @license    https://opensource.org/licenses/osl-3.0.php  Open Software License (OSL 3.0)
 */

declare(strict_types=1);

namespace OpenMage\ComposerPlugin\Test\Copy\Plugins;

use OpenMage\ComposerPlugin\Copy\Plugins\ChartJs as Subject;
use OutOfBoundsException;
use PHPUnit\Framework\TestCase;

final class ChartJsTest extends TestCase
{
    public Subject $subject;

    protected function setUp(): void
    {
        $this->subject = new Subject(null);
    }

    public function testGetUnpkgName(): void
    {
        self::assertSame('chart.js', $this->subject->getUnpkgName());
    }

    public function testGetUnpkgVersion(): void
    {
        try {
            self::assertIsString($this->subject->getUnpkgVersion());
        } catch (OutOfBoundsException $outOfBoundsException) {
            self::assertSame('Package "nnnick/chartjs" is not installed', $outOfBoundsException->getMessage());
        }
    }

    public function testGetUnpkgSource(): void
    {
        self::assertSame('dist', $this->subject->getUnpkgSource());
    }


    public function testGetUnpkgFiles(): void
    {
        $result = [
            0 => 'chart.umd.js',
            1 => 'chart.umd.js.map',
            2 => 'helpers.js',
            3 => 'helpers.js.map',
        ];
        self::assertSame($result, $this->subject->getUnpkgFiles());
    }

    public function testGetComposerName(): void
    {
        self::assertSame('nnnick/chartjs', $this->subject->getComposerName());
    }

    public function testGetComposerSource(): void
    {
        self::assertSame('dist', $this->subject->getComposerSource());
    }

    public function testGetComposerFiles(): void
    {
        self::assertSame(['*.js', '*.map'], $this->subject->getComposerFiles());
    }

    public function testGetCopyTarget(): void
    {
        self::assertSame('js/lib/chartjs', $this->subject->getCopyTarget());
    }
}
