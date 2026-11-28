# Aether Reusable Content

A Statamic add-on for the reusable content UAMS sites share. Reusable content is the `reusable_content` collection and what it needs, packaged so any UAMS Statamic site can install it instead of carrying its own copy.

This repository holds the add-on's scaffold and its tooling. The collection and the code that serves it have not moved in yet, so the add-on registers nothing today. The decision to give reusable content its own add-on is recorded in [`docs/DECISIONS.md`](docs/DECISIONS.md).

[Requirements](#requirements) | [Installation](#installation) | [Configuration](#configuration) | [Development](#development) | [License](#license)

## Requirements

- PHP 8.4 or later
- Statamic 6.35 or later

## Installation

```bash
composer require uams-web/aether-reusable-content
```

The package is not on Packagist yet, so until it is listed the install needs the repository added to the host's `composer.json` (see [the development guide](docs/DEVELOPMENT.md) for the path-repository form used while developing).

## Configuration

The add-on ships `config/aether-reusable-content.php`, which has no settings yet. A host publishes it to its own `config/` directory with:

```bash
php artisan vendor:publish --tag=aether-reusable-content-config
```

## Development

- [`docs/DEVELOPMENT.md`](docs/DEVELOPMENT.md): the loop for exercising the add-on in a Statamic host, and the commands for the host-bound tests.
- [`docs/SUBMISSION.md`](docs/SUBMISSION.md): the Packagist and Statamic Marketplace checklist.
- [`CONTRIBUTING.md`](CONTRIBUTING.md): the path from an issue to a merged pull request.

`composer ci` runs the gate: the repository guards, Pint, Rector, Larastan and the Pest `Unit` and `Integration` suites.

## License

None declared yet. The choice waits on the general decision from UAMS legal in [`UAMS-Web/uams-statamic#261`](https://github.com/UAMS-Web/uams-statamic/issues/261).
