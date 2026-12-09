# dokuwiki-plugin-zohodesk

DokuWiki plugin that turns `ZD#1234` into a link to the Zoho Desk ticket.

![Rendered link to a Zoho Desk ticket](images/zd-plugin.png)

Requires DokuWiki 2022-07-31 "Igor" or newer.

> **Announcement:** releases from 2027 on will require DokuWiki 2026-07-14 "Mort" or newer.
> Please update DokuWiki in time; the current release keeps working on older versions.

## Syntax

| Wiki text  | Result                                  |
|------------|-----------------------------------------|
| `ZD#1234`  | link to `<zohodeskurl>/1234`            |
| `zd#1234`  | same, lower case                        |

- The ticket number has 4 to 10 digits. Shorter and longer numbers are not linked.
- Mixed case (`Zd#1234`) is not linked.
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

## Compatibility

An update must not change pages that work: the same wiki text is linked as before, configuration
and toolbar button are unchanged. Changed on purpose, because it was broken before:

- The configured URL is escaped in the link (characters like `"` broke the page before).
- `ZD#12345678901` (more than 10 digits) is plain text; before, the first 10 digits were linked
  to a wrong ticket.
- Export formats besides XHTML get the plain ticket number (before: nothing).

## Installation

The plugin folder is called `zohodesklink`, not like the repository. Install the plugin with
the extension manager, or manually in `lib/plugins/zohodesklink/` - if the folder is called
different it will not work! See https://www.dokuwiki.org/plugins for additional info on how
to install plugins in DokuWiki.

## Changes

### 2026-12-09

- Minimum DokuWiki version 2022-07-31 "Igor"; announcement: "Mort" from 2027 on
- The configured URL is escaped in the link, `rel="noopener noreferrer"` for the new window
- `ZD#12345678901` is no longer linked partly (as `ZD#1234567890` followed by "1")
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
