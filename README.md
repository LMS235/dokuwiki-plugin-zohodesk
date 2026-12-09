# dokuwiki-plugin-zohodesk

DokuWiki plugin that turns `ZD#1234` into a link to the Zoho Desk ticket.

![Rendered link to a Zoho Desk ticket](images/zd-plugin.png)

Requires DokuWiki 2020-07-29 "Hogfather" or newer.

## Syntax

| Wiki text  | Result                                  |
|------------|-----------------------------------------|
| `ZD#1234`  | link to `<zohodeskurl>/1234`            |
| `zd#1234`  | same, lower case                        |

- The ticket number has 4 to 10 digits. Shorter and longer numbers are not linked.
- Numbers inside words (e.g. `abczd#1234`) and mixed case (`Zd#1234`) are not linked.
- The link opens in a new window. Other export formats (e.g. ODT) get the plain ticket number.

## Configuration

| Option                      | Default     | Meaning                                         |
|-----------------------------|-------------|-------------------------------------------------|
| `zohodeskurl`               | placeholder | URL of the ticket search, the ticket number is appended as `/<number>` |
| `zohodesklink_toolbar_icon` | off         | show a button in the editor toolbar             |

The default of `zohodeskurl` is only a placeholder and has to be set, e.g.:

```
https://desk.example.com/support/example/ShowHomePage.do#Cases/search/CurDep
```

## Installation

The plugin folder is called `zohodesklink`, not like the repository. Install the plugin with
the extension manager, or manually in `lib/plugins/zohodesklink/` - if the folder is called
different it will not work! See https://www.dokuwiki.org/plugins for additional info on how
to install plugins in DokuWiki.

## Changes

### 2026-12-09

- The configured URL is escaped in the link, `rel="noopener noreferrer"` for the new window
- `ZD#12345678901` is no longer linked partly, numbers inside words are not linked
- All export formats besides XHTML get the plain ticket number
- Current plugin base classes, code style according to the DokuWiki coding standard
- Clearer setting texts
- Automated tests and GitHub Actions workflow (DokuWiki toolchain)
- License: GPL 2 like DokuWiki (was GPL 3)

### 2020-12-22

- Initial release

## License

Copyright (C) Florian Lamml <info@florian-lamml.de>

GPL 2, see the LICENSE file.
