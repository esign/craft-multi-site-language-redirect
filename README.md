# MultiSite Language Redirect

[![Stable Version](https://img.shields.io/packagist/v/esign/craft-multi-site-language-redirect?label=stable)](https://packagist.org/packages/esign/craft-multi-site-language-redirect)
[![Total Downloads](https://img.shields.io/packagist/dt/esign/craft-multi-site-language-redirect)](https://packagist.org/packages/esign/craft-multi-site-language-redirect)

<p align="center"><img width="130" src="https://raw.githubusercontent.com/esign/craft-multi-site-language-redirect/master/src/icon.svg"></p>

Automatically redirects users to the appropriate site in a Craft CMS multisite setup based on their browser language or previously selected language.

## Requirements

This plugin requires Craft CMS 5.0.0 or later, and PHP 8.2 or later.

## Installation

### With Composer

Open your terminal and run the following commands:

```bash
# go to the project directory
cd /path/to/my-project.test

# tell Composer to load the plugin
composer require esign/craft-multi-site-language-redirect

# tell Craft to install the plugin
./craft plugin/install multi-site-language-redirect
```

### From the Plugin Store

Go to the Plugin Store in your project's Control Panel and search for "MultiSite Language Redirect". Then press "Install".

## Configuration

### Route Exclusions

You can exclude specific routes from language redirection in two ways:

#### Global Excluded Routes

Routes that should be excluded across all site groups. These are useful for system routes like `/robots.txt` or API endpoints.

#### Site Group Specific Excluded Routes

Routes that should be excluded only for specific site groups. This allows for more granular control when different site groups have different requirements.

#### Wildcard Support

Both global and site group specific exclusions support wildcard matching using `*`:
- `/api/*` - Excludes all routes starting with `/api/`
- `/special-*` - Excludes routes like `/special-page`, `/special-content`, etc.

#### Configuration via Settings

Configure route exclusions through the plugin settings in the Craft CMS control panel under **Settings → Plugins → MultiSite Language Redirect**.

#### Configuration via Config File

For advanced configuration, you can also manage plugin settings through a config file. Create `config/multi-site-language-redirect.php` in your Craft project and copy the settings from the [example configuration file](src/config.php).

## License

This plugin is licensed under the Craft License. Please see [LICENSE.md](LICENSE.md) for more information.

## Screenshot

![Screenshot](resources/img/src01.png)
![Screenshot](resources/img/src02.png)