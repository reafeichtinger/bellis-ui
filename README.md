<!-- <p align="center"><img width="200" src="https://github.com/reafeichtinger/bellis-ui.com/blob/main/public/images/bellis.png?raw=true"></p> -->

<p align="center">
    <a href="https://packagist.org/packages/reafeichtinger/bellis-ui">
        <img src="https://img.shields.io/packagist/dt/reafeichtinger/bellis-ui?cacheSeconds=60">
    </a>
    <a href="https://packagist.org/packages/reafeichtinger/bellis-ui">
        <img src="https://img.shields.io/packagist/v/reafeichtinger/bellis-ui?label=stable&color=blue&cacheSeconds=60">
    </a>
    <a href="https://packagist.org/packages/reafeichtinger/bellis-ui">
        <img src="https://poser.pugx.org/reafeichtinger/bellis-ui/license.svg">
    </a>
</p>

## Introduction

The bellis-ui package is a set of beautiful interactive UI components for Livewire 4 powered by daisyUI and tailwindcss.

## Official Documentation

You can read the official documentation on the [bellis-ui website](https://bellis-ui.com).

## Sponsor

Let's keep pushing it, [sponsor me](https://github.com/sponsors/reafeichtinger) ❤️

## Contributing

Clone the repository into your project root.

```bash
git clone git@github.com:reafeichtinger/bellis-ui.git packages/bellis-ui
```

Add the local repository to composer config.

```bash
composer config repositories.local '{"type": "path", "url": "packages/bellis-ui"}'
```

Require the package again for local symlink.

```bash
composer require reafeichtinger/bellis-ui:@dev
```

Start the dev server.

```bash
yarn dev
```

You can roll back to the stable version by removing the local repository and requiring the package again.

```bash
composer config --unset repositories.local
composer require reafeichtinger/bellis-ui
```

## License

<a name="license"></a>

bellis-ui is open-sourced software licensed under the [MIT license](/license.md).
