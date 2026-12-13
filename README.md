# Console Style Kit

A PHP package for creating consistent and beautiful console output with various styling elements.

> [!WARNING]
> This package is in early development and may change significantly.

## ✨ Features

- **Blockquotes**: INFO, TIP, IMPORTANT, WARNING, CAUTION
- **Ratings**: Circle and bar styles with colorful options
- **Badges**: Various colors and semantic types
- **Separators**: Customizable width and characters
- **Key-Value pairs**: With arrows and colors
- **Timeline**: Multi-event display with custom connectors
- **Loading animations**: Animated progress indicators with multiple styles and character sets

## 🔥 Installation

```bash
composer require konradmichalik/console-style-kit
```

## 🚀 Quick start

```php
use ConsoleStyleKit\ConsoleStyleKit;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Output\ConsoleOutput;

$style = new ConsoleStyleKit(new ArrayInput([]), new ConsoleOutput());

$style->blockquote('This is a warning message', 'WARNING');
$style->rating(5, 4);
$style->badge('SUCCESS');
```

Without colors, this prints:

```text
╷
│ WARNING
│ This is a warning message
╵
● ● ● ● ○
 SUCCESS
```

## ⚡ Usage

### Simple API

`$style` is created as in the Quick start. Loading animations run for a fixed duration or until stopped:

```php
$style->loading('Processing data', 3);
$loading = $style->loading('Processing');
// ... do work
$loading->stop();
```

> [!NOTE]
> Auto-update mode requires `declare(ticks=1)` at the top of your PHP file to enable tick functions. The animation will update automatically on every PHP statement execution, providing smooth animation during long-running operations without any manual intervention. Always call `->start()` after `->enableAutoUpdate()` to ensure proper initialization.

### Object-Oriented API

```php
use ConsoleStyleKit\Elements\BlockquoteElement;
use ConsoleStyleKit\Elements\RatingElement;
use ConsoleStyleKit\Elements\BadgeElement;
use ConsoleStyleKit\Elements\LoadingElement;
use ConsoleStyleKit\Enums\BlockquoteType;
use ConsoleStyleKit\Enums\RatingStyle;
use ConsoleStyleKit\Enums\BadgeColor;
use ConsoleStyleKit\Enums\LoadingCharacterSet;

BlockquoteElement::create($style, 'Enhanced blockquote', BlockquoteType::WARNING)->render();
RatingElement::circle($style, 5, 4, true)->render();
BadgeElement::create($style, 'CUSTOM')->setColor(BadgeColor::BLUE)->render();
```

## 🧑‍💻 Contributing

Please have a look at [`CONTRIBUTING.md`](CONTRIBUTING.md).

## ⭐ License

This project is licensed under [GPL-3.0-or-later](LICENSE.md).
