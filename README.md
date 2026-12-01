<p align="center"><a href="https://pharaonic.dev/packages/php/smart-enum" target="_blank"><img src="https://raw.githubusercontent.com/Pharaonic/php-smart-enum/develop/docs/cover.webp"></a></p>

<p align="center">
  <a href="https://php.net" target="_blank"><img src="https://img.shields.io/static/v1?label=PHP&message=8.4&color=blue&style=flat-square" alt="PHP Version : 8.4"></a>
  <img src="https://img.shields.io/static/v1?label=License&message=MIT&color=brightgreen&style=flat-square" alt="License">
  <img src="https://github.com/Pharaonic/php-smart-enum/actions/workflows/build.yml/badge.svg?branch=8.4.x" alt="Build">
  <br>
  <a href="https://packagist.org/packages/pharaonic/php-smart-enum" target="_blank"><img src="https://img.shields.io/static/v1?label=Packagist&message=pharaonic/php-smart-enum&color=blue&logo=packagist&logoColor=white" alt="Source"></a>
  <a href="https://packagist.org/packages/pharaonic/php-smart-enum" target="_blank"><img src="https://poser.pugx.org/pharaonic/php-smart-enum/v" alt="Packagist Version"></a>
  <a href="https://packagist.org/packages/pharaonic/php-smart-enum" target="_blank"><img src="https://poser.pugx.org/pharaonic/php-smart-enum/downloads" alt="Packagist Downloads"></a>
</p>

<h3 align="center">Smart, lightweight helpers for native PHP enums.</h3>
<br>

## Installation

```bash
composer require pharaonic/php-smart-enum
```

## Usage

```php
use Pharaonic\SmartEnum\SmartEnum;

enum Status: string
{
    use SmartEnum;

    case Pending = 'pending';
    case Active = 'active';
}

Status::options();                 // ['pending' => 'Pending', 'active' => 'Active']
Status::fromName('Active');        // Status::Active
Status::Active->is('active');      // true
Status::Active->isActive();        // true
```

## Documentation

Full documentation: [PHP Smart Enum Documentation](https://pharaonic.dev/packages/php/smart-enum).

## Support & Security

See [SUPPORT.md](SUPPORT.md) and [SECURITY.md](SECURITY.md). Contributions are welcome; see [CONTRIBUTING.md](CONTRIBUTING.md).

## License

MIT. See [LICENSE](LICENSE).
