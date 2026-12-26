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

namespace OpenMage\ComposerPlugin\Test\Copy\Unpkg;

use OpenMage\ComposerPlugin\Copy\Unpkg\Config;
use OpenMage\ComposerPlugin\Copy\Unpkg\Generic as Subject;
use PHPUnit\Framework\TestCase;

final class GenericTest extends TestCase
{
    public Subject $subject;

    protected function setUp(): void
    {
        $config = new Config();
        $config->setUnpkgName('name');
        $config->setUnpkgVersion('version');
        $config->setUnpkgSource('source');
        $config->setUnpkgFiles([]);
        $config->setCopyTarget('target');


        $this->subject = new Subject(null, $config);
    }

    public function testGetUnpkgName(): void
    {
        self::assertSame('name', $this->subject->getUnpkgName());
    }

    public function testGetUnpkgVersion(): void
    {
        self::assertSame('version', $this->subject->getUnpkgVersion());
    }

    public function testGetUnpkgSource(): void
    {
        self::assertSame('source', $this->subject->getUnpkgSource());
    }

    public function testGetUnpkgFiles(): void
    {
        self::assertSame([], $this->subject->getUnpkgFiles());
    }

    public function testGetCopyTarget(): void
    {
        self::assertSame('target', $this->subject->getCopyTarget());
    }
}
