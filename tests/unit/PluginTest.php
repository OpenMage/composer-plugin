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

namespace OpenMage\ComposerPlugin\Test;

use OpenMage\ComposerPlugin\Copy\AbstractCopyPlugin;
use OpenMage\ComposerPlugin\Copy\Plugins\ChartJs;
use OpenMage\ComposerPlugin\Copy\Plugins\Flatpickr;
use OpenMage\ComposerPlugin\Copy\Plugins\FlowJs;
use OpenMage\ComposerPlugin\Copy\Plugins\JQuery;
use OpenMage\ComposerPlugin\Copy\Plugins\TinyMce;
use OpenMage\ComposerPlugin\Copy\Plugins\TinyMceLanguages;
use OpenMage\ComposerPlugin\Plugin as Subject;
use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\TestCase;

final class PluginTest extends TestCase
{
    public static Subject $subject;

    protected function setUp(): void
    {
        self::$subject = new Subject();
    }

    public function testGetSubscribedEvents(): void
    {
        $events = [
            'post-install-cmd' => [
                0 => [
                    0 => 'processCopy',
                ],
            ],
            'post-update-cmd' => [
                0 => [
                    0 => 'processCopy',
                ],
            ],
        ];
        self::assertSame($events, self::$subject::getSubscribedEvents());
    }

    public function testProcessCopy(): void
    {
        self::assertNull(self::$subject->processCopy(null));
    }
}
