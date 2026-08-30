# Slate — design system

## Atmosphere
A quiet reading site. One narrow column of cool paper, a serif that carries
the writing, and a slate blue that appears about six times a page and never
fills anything. The opening is one greeting and one paragraph, no more. There are no cards,
no boxes, no buttons and no shadows —
everything is separated by a hairline or by space. The page looks still until
you point at it: a short accent tick draws itself in the margin beside the row
under the cursor, and inline links swap a pale slate underline for the accent.
Stillness is the design; the interaction is the personality.

## Colors
| Token | Hex | Role |
|---|---|---|
| canvas | `#F6F7F8` | cool paper — the page ground, never white |
| surface | `#FFFFFF` | reserved; this template raises almost nothing |
| ink | `#14181C` | blue-black — headings, titles, UI text |
| body | `#2F3841` | long-form prose, where ink would read heavy |
| muted | `#5B6672` | descriptions, meta, dates |
| faint | `#97A1AC` | decoration only — list markers. 2.4:1, never text |
| line | `#E2E6EA` | hairlines, the only separator on the site |
| accent | `#35506E` | slate blue — labels, the lit line, link hover |
| accent-ink | `#FFFFFF` | text on accent |
| highlight | `#9DB8D2` | pale slate — resting underline under inline links |

The accent is never a fill. It appears as section labels, the lit hairline
under a hovered row, link hover, and focus rings — nothing else. Four text
tiers, in descending weight: ink for anything titled, body for prose, muted for
everything secondary, and faint for marks that are not words at all. `faint`
clears no contrast threshold, so a date is muted and sharpens to ink on hover —
never faint.

## Typography
- Display: **Newsreader** (variable, optical sizing) — the opening statement,
  page titles, essay titles, list row titles, prose `h2`/`h3`, blockquotes.
- Text: **Inter** (`cv02 cv03 cv04 cv11`) — labels, meta, descriptions, prose
  body, nav, footer.
- Statement: `clamp(1.5rem, 1.05rem + 1.9vw, 2rem)` / 1.45 — the greeting the
  portrait sits inside, and the largest type on the site.
- Statement body: `clamp(1.375rem, 1.271rem + 0.442vw, 1.625rem)` / 1.5 — 26px
  from desktop down, one step under the greeting. The opening is a short
  letter, not a headline with support, so the step is small and the voice does
  not change. It must never exceed the greeting: on a phone the greeting has
  clamped to 24px, which is what sets this one's floor.
- Page title: `clamp(2rem, 1.4rem + 2.4vw, 2.75rem)` / 1.1 / -0.02em.
- Body and meta: `text-base` on mobile, `sm:text-sm` from the small
  breakpoint. Prose is 16px on `--spacing(7)` leading, capped at 66ch.
- Serif for the words that were written, sans for the words the interface
  added. That split is the whole type system; keep it.

## Spacing & radius
Every section is `mx-auto max-w-[40rem] px-6`, including the nav and the
footer, so one column edge runs the length of the site. Sections are `py-8` on
mobile and `md:py-10`; the opening and page headers take a little more. There
is effectively no radius: hairlines are square, the only rounded things on the
site are the circular portrait and a 2px focus ring corner.

## Components
The nav is text on both sides — the name links home, three links mark the
current page with the same pale slate underline that inline links use. No
sticky bar, no hamburger: three short links fit at 320px, so no script ships.

Lists are the site's one structural idea. A label sits above a hairline, rows
sit under it, and each row is a single anchor containing the title, an
optional description, and a trailing meta value. Give any new list the same
grammar (`.row`, `.row-title`, `.row-meta`) and it inherits the marginal tick
for free. Rows that are not links — the Now rail — use a description list and
never tick, because nothing there can be clicked.

The hairlines between rows are structure, so the pointer never touches them:
a rule that lights up reads as an underline drawn beneath a whole block, and
it competes with the very grid it belongs to. The response happens beside the
row instead.

## Voice
First person, plain, specific, a touch dry. Concrete nouns over abstractions.
Full sentences take a period; list items do not. No exclamation marks, no
"passionate about", no three-adjective marketing triplets. The copy assumes
the reader is intelligent and busy.

## Anti-patterns
- No cards. If two things need separating, use a hairline, then space.
- No buttons. This site has links; a filled pill would be the loudest object
  on the page and would not be pointing anywhere important.
- No colour transitions. Colour answers a question the pointer just asked, so
  it is instant; only geometry (the tick drawing itself, the 3px title step)
  has duration.
- No scroll reveals. Content is visible on arrival — it survives a reduced
  motion setting, a failed script, and a screenshot taken in a hidden tab.
- Never put `faint` on any text, and never fill an area with the accent.
- No emoji, and no icon that is not a real drawn glyph.

## Tokens
```css
@theme {
    --color-canvas: #F6F7F8;
    --color-surface: #FFFFFF;
    --color-ink: #14181C;
    --color-body: #2F3841;
    --color-muted: #5B6672;
    --color-faint: #97A1AC;
    --color-line: #E2E6EA;
    --color-accent: #35506E;
    --color-accent-ink: #FFFFFF;
    --color-highlight: #9DB8D2;

    --font-sans: "Inter", ui-sans-serif, system-ui, sans-serif;
    --font-sans--font-feature-settings: "cv02", "cv03", "cv04", "cv11";
    --font-display: "Newsreader", ui-serif, Georgia, serif;
}
```
