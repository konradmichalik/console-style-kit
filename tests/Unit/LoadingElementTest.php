<?php

declare(strict_types=1);

/*
 * This file is part of the "console-style-kit" Composer plugin.
 *
 * (c) 2025 Konrad Michalik <hej@konradmichalik.dev>
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program. If not, see <https://www.gnu.org/licenses/>.
 */

namespace ConsoleStyleKit\Tests\Unit;

use ConsoleStyleKit\Elements\LoadingElement;
use ConsoleStyleKit\Enums\LoadingCharacterSet;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Output\BufferedOutput;
use Symfony\Component\Console\Style\SymfonyStyle;

/**
 * LoadingElementTest.
 *
 * @author Konrad Michalik <hej@konradmichalik.dev>
 * @license GPL-3.0-or-later
 */
class LoadingElementTest extends TestCase
{
    private SymfonyStyle $style;
    private BufferedOutput $output;

    protected function setUp(): void
    {
        $this->output = new BufferedOutput();
        $this->style = new SymfonyStyle(new ArrayInput([]), $this->output);
    }

    public function testSimpleLoading(): void
    {
        $element = new LoadingElement($this->style);
        $element->setText('Testing')->render(1); // 1 second duration

        $output = $this->output->fetch();
        self::assertStringContainsString('Testing', $output);
    }

    public function testFluentInterface(): void
    {
        $element = new LoadingElement($this->style);

        $result = $element->setText('Test');
        self::assertSame($element, $result);

        $result = $element->hideDots();
        self::assertSame($element, $result);

        $result = $element->showDots();
        self::assertSame($element, $result);

        $result = $element->setColor('green');
        self::assertSame($element, $result);

        $result = $element->setCharacterSet(LoadingCharacterSet::DOTS);
        self::assertSame($element, $result);

        $result = $element->start();
        self::assertSame($element, $result);

        $result = $element->stop();
        self::assertSame($element, $result);
    }

    public function testStaticCreate(): void
    {
        $element = LoadingElement::create($this->style, 'Static Test');
        self::assertInstanceOf(LoadingElement::class, $element);

        $element->render(1); // 1 second duration
        $output = $this->output->fetch();
        self::assertStringContainsString('Static Test', $output);
    }

    public function testDefaultValues(): void
    {
        $element = LoadingElement::create($this->style);
        $element->render(1); // 1 second duration

        $output = $this->output->fetch();
        self::assertStringContainsString('Loading', $output);
    }

    public function testStartStopFunctionality(): void
    {
        $element = LoadingElement::create($this->style, 'Test');

        self::assertFalse($element->isRunning());

        $element->start();
        self::assertTrue($element->isRunning());

        $element->stop();
        self::assertFalse($element->isRunning());

        $output = $this->output->fetch();
        self::assertStringContainsString('Test', $output);
    }

    public function testManualMode(): void
    {
        $element = LoadingElement::create($this->style, 'Test');

        // Manual mode - no duration
        $element->render(); // Returns void
        self::assertTrue($element->isRunning());

        $element->stop();
        self::assertFalse($element->isRunning());

        $output = $this->output->fetch();
        self::assertStringContainsString('Test', $output);
    }

    public function testDotsToggle(): void
    {
        // Test with dots (default)
        $element = LoadingElement::create($this->style, 'Test')
            ->showDots()
            ->start();

        $output = $this->output->fetch();
        self::assertStringContainsString('…', $output);

        $element->stop();

        // Reset output
        $this->output = new BufferedOutput();
        $this->style = new SymfonyStyle(new ArrayInput([]), $this->output);

        // Test without dots
        $element = LoadingElement::create($this->style, 'Test')
            ->hideDots()
            ->start();

        $output = $this->output->fetch();
        self::assertStringNotContainsString('…', $output);

        $element->stop();
    }

    public function testColorFunctionality(): void
    {
        $element = LoadingElement::create($this->style, 'Colored Test')
            ->setColor('green');

        // Test that color is set (we can't test actual color output with BufferedOutput)
        self::assertInstanceOf(LoadingElement::class, $element);

        $element->start();
        $output = $this->output->fetch();
        self::assertStringContainsString('Colored Test', $output);

        $element->stop();
    }

    public function testCharacterSets(): void
    {
        $element = LoadingElement::create($this->style, 'Test');

        // Test setting character set
        $element->setCharacterSet(LoadingCharacterSet::DOTS);
        self::assertInstanceOf(LoadingElement::class, $element);
    }

    public function testStaticFactoryMethods(): void
    {
        $methods = [
            'stars' => LoadingCharacterSet::STARS,
            'braille' => LoadingCharacterSet::BRAILLE,
            'dots' => LoadingCharacterSet::DOTS,
            'arrows' => LoadingCharacterSet::ARROWS,
            'bars' => LoadingCharacterSet::BARS,
        ];

        foreach ($methods as $method => $constant) {
            $element = LoadingElement::{$method}($this->style, 'Test');
            self::assertInstanceOf(LoadingElement::class, $element);

            $element->start();
            $output = $this->output->fetch();
            self::assertStringContainsString('Test', $output);
            $element->stop();

            // Reset output for next test
            $this->output = new BufferedOutput();
            $this->style = new SymfonyStyle(new ArrayInput([]), $this->output);
        }
    }

    public function testEnumValues(): void
    {
        self::assertSame('stars', LoadingCharacterSet::STARS->value);
        self::assertSame('braille', LoadingCharacterSet::BRAILLE->value);
        self::assertSame('dots', LoadingCharacterSet::DOTS->value);
        self::assertSame('arrows', LoadingCharacterSet::ARROWS->value);
        self::assertSame('bars', LoadingCharacterSet::BARS->value);
    }

    public function testEnumGetChars(): void
    {
        $starsChars = LoadingCharacterSet::STARS->getChars();
        self::assertIsArray($starsChars);
        self::assertNotEmpty($starsChars);

        $brailleChars = LoadingCharacterSet::BRAILLE->getChars();
        self::assertIsArray($brailleChars);
        self::assertNotEmpty($brailleChars);
    }
}
