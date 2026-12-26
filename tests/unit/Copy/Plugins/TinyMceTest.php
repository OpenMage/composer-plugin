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

use OpenMage\ComposerPlugin\Copy\Plugins\TinyMce as Subject;
use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\TestCase;

final class TinyMceTest extends TestCase
{
    public Subject $subject;

    protected function setUp(): void
    {
        $this->subject = new Subject(null);
    }

    public function testGetComposerName(): void
    {
        self::assertSame('tinymce/tinymce', $this->subject->getComposerName());
    }

    public function testGetComposerSource(): void
    {
        self::assertSame('', $this->subject->getComposerSource());
    }

    public function testGetComposerFiles(): void
    {
        self::assertSame(['*.css', '*.js'], $this->subject->getComposerFiles());
    }

    public function testGetCopyTarget(): void
    {
        self::assertSame('js/lib/tinymce', $this->subject->getCopyTarget());
    }
}
