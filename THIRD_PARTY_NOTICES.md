# Third-party notices

`webconsulting/skillflow` is licensed GPL-2.0-or-later (see `LICENSE`), copyright
webconsulting GmbH. The material below was not written by webconsulting and keeps its own
licence. Each notice travels with the package.

| Item | Upstream | Version | Licence | Where |
|---|---|---|---|---|
| [Source Sans 3](#source-sans-3) | [adobe-fonts/source-sans](https://github.com/adobe-fonts/source-sans) | variable upright, version not recorded | OFL-1.1 | `Resources/Public/Fonts/SourceSans3/` |
| [RuleDocGenerator contracts](#rule-doc-generator-contracts) | [symplify/rule-doc-generator-contracts](https://github.com/symplify/rule-doc-generator-contracts) | 11.2.0 `479cfcf`, maintained fork | MIT | `Build/Tooling/rule-doc-generator-contracts/` |
| [Lucide icons](#lucide) | [lucide-icons/lucide](https://github.com/lucide-icons/lucide) | not recorded | ISC (some icons MIT, from Feather) | `Resources/Private/Partials/Skills/Icon.html` |

## Compatibility with GPL-2.0-or-later

MIT and ISC code may be distributed with GPL-2.0-or-later code. Source Sans 3 is a separate
work under the SIL Open Font License 1.1, which allows bundling it with software under any
licence; the OFL covers the font file only, and "Source" is a Reserved Font Name of Adobe.

The skill catalogue that Skillflow shows is read at run time from the skill collection's own
repository; no skill text is shipped in this package.

<a id="source-sans-3"></a>

## Source Sans 3

- Source: <https://github.com/adobe-fonts/source-sans>
- Licence: SIL Open Font License 1.1, Copyright 2010-2024 Adobe (http://www.adobe.com/), with
  Reserved Font Name 'Source'
- Used in: `Resources/Public/Fonts/SourceSans3/SourceSans3VF-Upright.otf.woff2`, loaded by
  `Resources/Public/Css/skills-typo3.css`. The complete licence text is next to the font in
  `Resources/Public/Fonts/SourceSans3/LICENSE.md`.

<a id="rule-doc-generator-contracts"></a>

## RuleDocGenerator contracts

- Source: <https://github.com/symplify/rule-doc-generator-contracts>, release 11.2.0, commit
  `479cfcfd46047f80624aba931d9789e50475b5c6`; kept as a compatibility fork for the build
  tooling (see its `README.md`)
- Licence: MIT, Copyright (c) 2016 Tomas Votruba (https://tomasvotruba.com); the complete
  text is in `Build/Tooling/rule-doc-generator-contracts/LICENSE`
- Used in: `Build/Tooling/rule-doc-generator-contracts/` (development tooling; this
  directory is included in the Composer package, the rest of `Build/` is not)

<a id="lucide"></a>

## Lucide icons

- Source: <https://github.com/lucide-icons/lucide>
- Used in: the inline SVG icons of `Resources/Private/Partials/Skills/Icon.html`

```text
ISC License

Copyright (c) 2026 Lucide Icons and Contributors

Permission to use, copy, modify, and/or distribute this software for any
purpose with or without fee is hereby granted, provided that the above
copyright notice and this permission notice appear in all copies.

THE SOFTWARE IS PROVIDED "AS IS" AND THE AUTHOR DISCLAIMS ALL WARRANTIES
WITH REGARD TO THIS SOFTWARE INCLUDING ALL IMPLIED WARRANTIES OF
MERCHANTABILITY AND FITNESS. IN NO EVENT SHALL THE AUTHOR BE LIABLE FOR
ANY SPECIAL, DIRECT, INDIRECT, OR CONSEQUENTIAL DAMAGES OR ANY DAMAGES
WHATSOEVER RESULTING FROM LOSS OF USE, DATA OR PROFITS, WHETHER IN AN
ACTION OF CONTRACT, NEGLIGENCE OR OTHER TORTIOUS ACTION, ARISING OUT OF
OR IN CONNECTION WITH THE USE OR PERFORMANCE OF THIS SOFTWARE.

---

The following Lucide icons are derived from the Feather project:

airplay, alert-circle, alert-octagon, alert-triangle, aperture, arrow-down-circle, arrow-down-left, arrow-down-right, arrow-down, arrow-left-circle, arrow-left, arrow-right-circle, arrow-right, arrow-up-circle, arrow-up-left, arrow-up-right, arrow-up, at-sign, calendar, cast, check, chevron-down, chevron-left, chevron-right, chevron-up, chevrons-down, chevrons-left, chevrons-right, chevrons-up, circle, clipboard, clock, code, columns, command, compass, corner-down-left, corner-down-right, corner-left-down, corner-left-up, corner-right-down, corner-right-up, corner-up-left, corner-up-right, crosshair, database, divide-circle, divide-square, dollar-sign, download, external-link, feather, frown, hash, headphones, help-circle, info, italic, key, layout, life-buoy, link-2, link, loader, lock, log-in, log-out, maximize, meh, minimize, minimize-2, minus-circle, minus-square, minus, monitor, moon, more-horizontal, more-vertical, move, music, navigation-2, navigation, octagon, pause-circle, percent, plus-circle, plus-square, plus, power, radio, rss, search, server, share, shopping-bag, sidebar, smartphone, smile, square, table-2, tablet, target, terminal, trash-2, trash, triangle, tv, type, upload, x-circle, x-octagon, x-square, x, zoom-in, zoom-out

The MIT License (MIT) (for the icons listed above)

Copyright (c) 2013-present Cole Bemis

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
SOFTWARE.
```
