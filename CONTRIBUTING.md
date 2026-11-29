# Contributing to the phpBB Finnish translation

Thanks for helping. This pack translates [phpBB](https://www.phpbb.com) 3.3
into Finnish.

## Quick start
1. Fork the repository and create a branch from `master`
   (for example `fix/ucp-typos` or `update/3.3.20`).
2. Edit files under `language/fi/`, `ext/phpbb/viglink/language/fi/`
   or `styles/prosilver/theme/fi/`.
3. Run the checks listed below.
4. Open a pull request. One topic per pull request; keep it small.

## Translation rules
- Translate against the English files of the same phpBB version, and say
  in the pull request which version that is.
- Never add, remove or rename language keys relative to the English
  file. When a new phpBB version adds keys or files, add them in the same
  position as in English.
- The one exception is the `dateformats` array in `common.php`: its keys
  are PHP date formats and are Finnish ones (`d.m.Y H:i`, `j. F Y, H:i`).
  Month and weekday names in `datetime` are lowercase, and months are in
  the partitive (`tammikuuta`), because they only ever appear inside a
  date.
- Mirror the English file exactly: same key order, same comments, same
  blank lines, same tab alignment. Only the string values differ.
- Keep placeholders and markup intact: `%s`, `%1$s`, `%d`, `{USERNAME}`,
  HTML tags, `<br />`, `&raquo;`. Reorder numbered placeholders if Finnish
  word order needs it; never drop one.
- Plural arrays: keep the same keys as the English entry. Finnish uses
  phpBB plural rule 1, the same as English.
- Escape single quotes inside strings: `\'`.
- Files are UTF-8 without BOM, indented with tabs, and stored with LF line
  endings in the repository.
- Do not translate: phpBB, BBCode, product names, config values, file
  paths, `{L_*}` tokens.

## Style
- Address the user informally (sinä). No teitittely.
- Plain standard Finnish (yleiskieli). No slang, and no anglicisms when an
  established Finnish term exists.
- Sentence case for labels and buttons, as in the English source.
- Quotation marks in running text are the Finnish ”…” (the same mark on
  both sides), not “…” or "…". Straight quotes stay in HTML attributes,
  code and BBCode examples.
- Emails open with `Hei {USERNAME},`.
- Same string, same translation everywhere. Check
  [GLOSSARY.md](GLOSSARY.md) first, then search the existing files.

## Glossary
Fixed terms are listed in [GLOSSARY.md](GLOSSARY.md), including variants
that must not be used. Check it before translating a term.

Propose new glossary terms in the pull request description, not silently
in strings. If accepted, add them to `GLOSSARY.md` in the same pull request.

## Checks before opening a pull request
- `php -l` passes on every changed file.
- Every changed file still has exactly the same keys as its English
  counterpart.
- If you can, read the changed strings in context on a local phpBB install
  with the Finnish pack enabled.

## Pull requests
- Title: what changed and where (`Fix typos in acp/users.php`).
- Description: the phpBB version you translated against, and the reasoning
  for any wording or glossary change.
- Every pull request is checked automatically with the official
  [phpBB Translation Validator](https://github.com/phpbb/phpbb-translation-validator).
  The report is on the pull request's Checks tab; fatal problems block
  the merge.
- Co-authors: add `Co-authored-by: Name <email>` lines to the commit
  message.

## Credit
- Add yourself to the Translators list in
  [language/fi/AUTHORS.md](language/fi/AUTHORS.md) in your first pull
  request. Append your name at the end; the list is in order of first
  contribution. The file ships with the language pack.
- Use the name or nickname you want to be credited under. No GitHub
  account, real name or email is required to be listed.
- Sent a fix some other way, for example through phpbbsuomi.com? The
  maintainer commits it and adds you to the list under the name you give.

## Reporting a translation problem
Open an issue with: file, language key, current text, suggested text, and
where you saw it in phpBB.

## Releases
Releases are tagged by the maintainer as
`v<phpBB version>.<pack revision>`, for example `v3.3.19.0`. Contributors
do not create tags.

## Licence
Contributions are licensed under the GNU General Public License,
version 2, the same as phpBB. See [LICENSE](LICENSE).
