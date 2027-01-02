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

use ConsoleStyleKit\Elements\BlockquoteElement;
use ConsoleStyleKit\Enums\BlockquoteType;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Output\BufferedOutput;
use Symfony\Component\Console\Style\SymfonyStyle;

/**
 * BlockquoteElementTest.
 *
 * @author Konrad Michalik <hej@konradmichalik.dev>
 * @license GPL-3.0-or-later
 */
class BlockquoteElementTest extends TestCase
{
    private SymfonyStyle $style;
    private BufferedOutput $output;

    protected function setUp(): void
    {
        $this->output = new BufferedOutput();
        $this->style = new SymfonyStyle(new ArrayInput([]), $this->output);
    }

    public function testSimpleBlockquote(): void
    {
        $element = new BlockquoteElement($this->style);
        $element->setText('Test blockquote')->render();

        $output = $this->output->fetch();
        self::assertStringContainsString('Test blockquote', $output);
        self::assertStringContainsString('│', $output);
        self::assertStringContainsString('╷', $output); // top border
        self::assertStringContainsString('╵', $output); // bottom border
    }

    public function testBlockquoteWithType(): void
    {
        $element = new BlockquoteElement($this->style);
        $element->setText('Info message')->setType(BlockquoteType::INFO)->render();

        $output = $this->output->fetch();
        self::assertStringContainsString('Info message', $output);
        self::assertStringContainsString('INFO', $output);
        self::assertStringContainsString('╷', $output); // top border
        self::assertStringContainsString('╵', $output); // bottom border
    }

    public function testFluentInterface(): void
    {
        $element = new BlockquoteElement($this->style);
        $result = $element->setText('Test');

        self::assertSame($element, $result);

        $result = $element->setType(BlockquoteType::WARNING);
        self::assertSame($element, $result);
    }

    public function testStaticCreate(): void
    {
        $element = BlockquoteElement::create($this->style, 'Static test');
        self::assertInstanceOf(BlockquoteElement::class, $element);

        $element->render();
        $output = $this->output->fetch();
        self::assertStringContainsString('Static test', $output);
    }

    public function testStaticCreateWithType(): void
    {
        $element = BlockquoteElement::create($this->style, 'Typed test', BlockquoteType::CAUTION);
        $element->render();

        $output = $this->output->fetch();
        self::assertStringContainsString('Typed test', $output);
        self::assertStringContainsString('CAUTION', $output);
    }

    public function testConstants(): void
    {
        self::assertSame('INFO', BlockquoteType::INFO->value);
        self::assertSame('TIP', BlockquoteType::TIP->value);
        self::assertSame('IMPORTANT', BlockquoteType::IMPORTANT->value);
        self::assertSame('WARNING', BlockquoteType::WARNING->value);
        self::assertSame('CAUTION', BlockquoteType::CAUTION->value);
    }

    public function testAllBlockquoteTypes(): void
    {
        $types = [
            BlockquoteType::INFO,
            BlockquoteType::TIP,
            BlockquoteType::IMPORTANT,
            BlockquoteType::WARNING,
            BlockquoteType::CAUTION,
        ];

        foreach ($types as $type) {
            $this->output = new BufferedOutput();
            $this->style = new SymfonyStyle(new ArrayInput([]), $this->output);

            $element = BlockquoteElement::create($this->style, "Test {$type->value}", $type);
            $element->render();

            $output = $this->output->fetch();
            self::assertStringContainsString("Test {$type->value}", $output);
            self::assertStringContainsString($type->value, $output);
        }
    }
}
