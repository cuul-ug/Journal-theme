# African Journal of Library and Information Innovations Theme

OJS theme for the **African Journal of Library and Information Innovations** by the **Consortium of Uganda University Libraries**.

AJLII is a peer-reviewed, gold open-access publication that provides a continental platform for library and information science research advancing innovation, collaboration, equity, and knowledge access across Africa.

The plugin identity, translation namespace, asset paths, visible journal branding, SEO metadata, GEO metadata, and machine-readable structured data are aligned for AJLII.

## Journal Profile

- Vision: to be the leading platform for transformative library and information science research across Africa.
- Mission: to advance Pan-African scholarship in academic libraries, digital inclusion, consortia partnerships, and emerging areas while amplifying underrepresented voices.
- Publication model: the existing journal profile lists gold open access, a USD 25 Article Processing Charge, biannual publication in June and December, and English language. Confirm these details against current OJS settings before treating them as current policy.
- Editorial process: the policy centre describes double-anonymous review where feasible, independent reviewer responsibilities and OJS editor workflows.
- Focus areas: open access, scholarly communication, digital transformation, consortia collaboration, indigenous knowledge, decolonising libraries, higher education impact, policy, advocacy, research data management, user services, heritage digitisation, AI and automation in libraries, records, and archival management.
- Researcher support: the policy centre lists a USD 25 article processing charge and a waiver route for eligible CUUL conference presenters.
- Ethics: transparency in funding, AI-assisted tool use, and ethics approval for human or community-based research.

## GEO and AEO Optimisation

The theme supports generative and answer engine discovery Through:

- journal-level Periodical JSON-LD with mission, focus areas, ethics, access model, publisher, audience, and sameAs authority links;
- page-specific WebPage JSON-LD with the page title, canonical request URL, language, and journal relationship;
- article-level ScholarlyArticle JSON-LD with title, abstract, authors, ORCID links, DOI, publication date, keywords, references, licence, and publisher;
- journal-level Periodical JSON-LD including configured print/online ISSNs and AJLII ISSN 3136-6562;
- publication dates from OJS where available, without inferring an update date;
- configurable official profile links for website, ORCID, DOAJ, Crossref, Google Scholar, LinkedIn, YouTube, and repository/archive pages;
- an optional AI and referral citation monitor endpoint that receives page, referrer, source, timestamp, and user-agent events only after performance-cookie consent.

Configure authority URLs and the citation monitor endpoint in the theme settings. The monitor endpoint must be an HTTPS URL owned by the journal or institution, accept the documented JSON POST, and follow the journal's privacy notice and retention rules.

## Cookie consent and visitor analytics

The cookie notice stays visible until a visitor accepts or rejects optional cookies. Visitors can open cookie settings to choose individual categories and reopen those settings from the persistent cookie control; choices are limited to the current session.

The citation monitor is not a country/city analytics dashboard. Geographic visit reporting requires an institution-managed server-side collector and dashboard; the theme does not resolve visitor locations or send geographic analytics without that integration.

## Journal statistics dashboard

The theme provides a dedicated `/statistics` page that moves the Africa country map off the homepage and provides map, ranked bar-chart, and table views, metric selection for author affiliations/readership/journal reach, and a country-name or ISO-code filter. Summary totals reflect the current metric and filter. The page uses the theme's existing AJLII/CUUL colour tokens.

OJS loads generic plugins before resolving page routes, but loads the active theme later while rendering a page. The separate AJLII Statistics Route companion plugin registers `/statistics` early enough for OJS routing. Install and enable that generic plugin for the page to work; its package build instructions are below.

Configure aggregate feeds in the AJLII theme's **Appearance** settings. No live feed is required for the theme to run; each unconfigured measure reports its unavailable state instead of inventing a value. The feed contract provides country totals, so the page does not claim to filter by time period.

The same page also reports abstract views and file-galley downloads from OJS's server-side `publicationStats` service, with 30-, 90- and 365-day ranges. It includes a top-10 article breakdown by combined usage and separates abstract views from PDF, HTML, and other file downloads. This is the same OJS statistics source used by Article Statistics Display; no plugin-specific counter or browser API token is required. Counts depend on OJS usage-statistics records being collected and processed. Country-map feeds remain separate from these OJS totals.

### Configure the dashboard feeds

1. In OJS, open `Settings` > `Website` > `Appearance` and find the AJLII country-statistics options.
2. Select a source format and enter a public HTTPS URL or a path on the same OJS site for each metric. Disable the dashboard if no data source should be shown.
3. Ensure the source is readable by visitors without exposing credentials. External endpoints must allow browser CORS requests from the journal origin.
4. Return only country-level aggregates. For JSON/API sources use this shape:

   ```json
   {
     "countries": { "UG": 24, "KE": 9, "GH": 3 },
     "updatedAt": "2026-03-20"
   }
   ```

   `countries` may also be an array of `{ "country": "UG", "count": 24 }` records. Country keys must be ISO 3166-1 alpha-2 codes and counts must be non-negative integers. CSV files must have `country,count` headers, for example:

   ```csv
   country,count
   UG,24
   KE,9
   GH,3
   ```

### GeoLite2 server setup

GeoLite2 is only a server-side input to the journal's own readership endpoint; the browser receives aggregated counts, never IP addresses, the MaxMind licence key, or the `.mmdb` file.

1. Have the hosting administrator create a MaxMind account, accept the GeoLite2 terms, and obtain a GeoLite2 Country database download. Keep its licence key in server configuration, not in OJS theme settings or source control.
2. Install the database outside the web document root (for example, `/var/lib/GeoIP/GeoLite2-Country.mmdb`) and grant read access only to the OJS/PHP service account. Set up a scheduled, authenticated database update process following MaxMind's current instructions.
3. Provide a same-origin HTTPS endpoint managed by the journal or hosting team. The endpoint should use a server-side GeoIP2 reader to look up country codes, aggregate permitted readership/download events, and return the JSON contract above. Configure the Readership source as **GeoLite-backed API** and enter this endpoint URL.
4. Only include activity covered by the journal's privacy notice and consent policy. Do not retain raw IP addresses longer than operationally necessary; prefer storing daily aggregate counters. Restrict endpoint access/rate, apply retention limits, and return a clear HTTP error if the database or aggregation source is unavailable.

The map displays only African countries represented in the feed; non-African codes are not drawn. The chart and table report the same source counts without changing their meaning. Author affiliation counts must come from publication metadata, not visitor IPs. “Journal reach” is defined by the journal's own feed; this single-journal theme does not report AJOL directory-wide journal totals. Boundary shapes are bundled from public-domain Natural Earth data.

## Structured data

Frontend pages include a journal-level `Periodical` entity and a page-specific `WebPage` entity with the rendered page title, canonical request URL, language, and journal relationship. The homepage alone emits the AJLII FAQ schema. Article item pages additionally emit `ScholarlyArticle` metadata with a page identity, main-entity URL, publication date when available, DOI, authors, keywords, citations, licence, journal, and publisher. Unknown update dates are omitted rather than inferred.

## Plugin Identity

- Plugin folder/application: `ajlii`
- Theme class: `AfricanJournalThemePlugin`
- Translation namespace: `plugins.themes.ajlii`
- Display name: `African Journal of Library and Information Innovations by Consortium of Uganda University Libraries`

## Installation

1. Copy this directory to your OJS installation at `plugins/themes/ajlii`.
   The folder name must be exactly `ajlii`; do not leave a GitHub archive folder name such as `Journal-theme-AJLIIv1.0.0` inside `plugins/themes`.
2. In OJS, go to `Settings` > `Website` > `Plugins`.
3. Enable the **African Journal of Library and Information Innovations** theme.
4. Go to `Settings` > `Website` > `Appearance`.
5. Select `ajlii` as the active theme and save.

## Compatibility

This release is prepared for OJS 3.5.0-5 LTS and PHP 8.2+ environments. It uses OJS 3.5 publication DOI objects, publication-level galleys, Bootstrap 5 data attributes/classes, and `PKPApplication::ROUTE_PAGE` route constants.

The shared interface uses a clear, content-first layout across journal pages while keeping the existing AJLII/CUUL colours. Plugin output keeps its own component styles: the theme does not force plugin tables into a different layout, clip page overflow, or set colours on every nested text element.

## Journal Theme Standards

The theme uses a restrained scholarly layout:

- clean white reading surfaces;
- high-contrast body text;
- sky-blue primary branding with CUUL dark and gold accents;
- serif article typography and sans-serif interface text;
- consistent page titles, readable content widths, and straightforward navigation;
- accessible link and focus states.

The theme settings include an editable, multilingual AJLII policy centre covering the journal and its publication policies, with step-by-step guides for authors, editors and reviewers. It is published on the About page by default for new installations. On an existing installation, enable **Publish the AJLII policy centre** under `Settings` > `Website` > `Appearance`; if the old policy text was saved there, replace it with the updated default text to add the new guides. Saved OJS theme settings are intentionally not overwritten during a theme update.

These policies support transparent editorial practice but do not guarantee Scopus acceptance or a Q1 ranking. Scopus selection also evaluates content, journal standing, publication regularity, online availability, and other criteria; quartile rankings depend on external citation metrics.

The theme settings can switch between the current AJLII heading and a cover-style journal masthead. ISSN 3136-6562 is displayed in the header and footer. The cover uses the journal thumbnail (or falls back to the page-header logo); optional CiteScore and Impact Factor values are shown only when entered. Enter verified current metrics only.

The PDF viewer can be switched on or off in the theme settings. When off, the PDF.js plugin's standard viewer markup is used.

Journal search forms keep requests and filters within the active journal so results retain the AJLII theme. Advanced search includes author, title, abstract, full text, subject, discipline, article type, coverage, index terms and publication-date filters. The current results page can be exported as CSV, RIS, BibTeX or CSL-JSON; a text file saves search criteria, and the print action supports browser "Save as PDF". Exports are limited to results on the current page.

RIS, BibTeX and CSL-JSON are import formats supported by Zotero, Mendeley, EndNote and other reference managers. The theme does not require user OAuth connections to those services.

### Altmetric-compatible article attention

The theme can show an Altmetric-compatible score and source counts for an article with a DOI. In `Settings` > `Website` > `Appearance`, configure an HTTPS endpoint or institution-managed proxy, for example `https://journal.example/api/altmetric?doi={doi}`. The endpoint can contain `{doi}` as a placeholder; otherwise the theme appends a `doi` query parameter. A cross-origin endpoint must allow GET requests from the journal origin using CORS. It must return JSON such as:

```json
{
  "score": 4.2,
  "cited_by_posts_count": {
    "news": 1,
    "blogs": 2
  }
}
```

The browser sends only the article DOI to that endpoint, without credentials or a referrer. Keep provider keys on the server-side proxy. The theme does not claim that a third-party API is free or licensed for a particular use; the journal must verify provider access, terms, CORS and privacy requirements. Missing or unavailable data is reported rather than shown as a zero count.

### AJLII policy centre

The editable policy centre is in the theme's `Editorial and publication policies` setting. It covers the policy and information areas in the supplied AJLII document, plus step-by-step guides for authors, editors and reviewers. It is always linked from navigation and appears on the About page; if an existing installation has an empty saved policy field, the bundled AJLII content is used instead. The submissions page also uses OJS author guidelines when configured, with an editable `AJLII submission guidelines` fallback in the theme settings.

The hero can be shown or hidden in the theme settings, as can the AI Discovery control beside the header search. To upload images, use OJS `Settings > Website > Appearance`: the theme reads the OJS homepage image for the hero and the journal thumbnail for the cover-style masthead. Custom slide and feature-card image fields remain optional HTTPS or root-relative image URLs.

## English Standard

All AJLII-authored English interface text, documentation, SEO copy, GEO copy, AEO answer capsules, and structured-data prose should use British English spelling, grammar, and punctuation. Preserve technical identifiers, schema.org property names, file names, code symbols, and official licence URLs exactly as required by OJS, JSON-LD, Creative Commons, and related standards.

The English locale is the source for new theme strings. Older locale catalogs now include readable English fallbacks for the new search, policy and metrics controls; those fallbacks are not a substitute for professional translation review.

## AI Assistant

The article assistant is designed to work with OpenAI, Claude/Anthropic, or a custom compatible model provider through a server-side proxy endpoint configured in the theme settings.

Do not place provider API keys in browser JavaScript. Store keys on the server, then expose an HTTPS endpoint that accepts article context and returns a JSON response such as:

```json
{
  "answer": "Assistant response text"
}
```

The browser sends `provider`, `model`, `action`, `question`, and `article` fields to the configured proxy.

## Smart Discovery

The selected futuristic feature for AJLII is an AI and smart-discovery reading layer. Article pages include:

- an article assistant for natural-language questions through the configured model proxy;
- an in-browser galley reader so files can be opened without forced downloads;
- a smart-discovery panel that builds a visible knowledge map from article title, authors, keywords, DOI, references, and data availability metadata;
- automated research signals that highlight citation context, persistent identifiers, data transparency, methods language, limitation language, and replication/reproducibility clues.

These signals are reading aids generated from visible page content. They do not replace peer review, editorial assessment, or author-provided research statements.

## Production Package

This repository is trimmed for production deployment. It keeps only the files OJS needs to run the AJLII theme, plus documentation and licence files.

The theme loads static production assets from `libs/app.min.css`, `styles/ajlii-production.css`, `libs/app.min.js`, and `libs/ajlii-production.js`. After uploading a new release to OJS, clear compiled templates and theme cache so OJS registers the latest asset list.

Runtime assets are in `templates/`, `styles/`, `fonts/`, `locale/`, and `libs/`. OJS/Bootstrap JavaScript is in `libs/app.min.js`; theme interactions are in `libs/ajlii-production.js`; the compiled base CSS is `libs/app.min.css`.

### Build an OJS upgrade TAR.GZ on Windows

OJS's plugin uploader requires a `.tar.gz` archive, not a `.zip`. The uploaded release must also be newer than the installed plugin version. The archive must contain one top-level `ajlii/` folder and include `StatisticsHandler.inc.php` as well as the theme assets.

Run this PowerShell command from the theme repository root. Increase the `<release>` value in `version.xml` before each subsequent OJS upgrade:

```powershell
$ErrorActionPreference = 'Stop'
$root = (Get-Location).Path
$stage = Join-Path $env:TEMP ("ajlii-ojs-" + [guid]::NewGuid().ToString('N'))
$plugin = Join-Path $stage 'ajlii'
$archivePath = Join-Path $root 'ajlii-ojs-theme.tar.gz'

try {
    New-Item -ItemType Directory -Path $plugin -Force | Out-Null

    foreach ($file in @('AfricanJournalThemePlugin.inc.php', 'StatisticsHandler.inc.php', 'index.php', 'version.xml', 'LICENSE', 'README.md', 'features.md')) {
        Copy-Item -LiteralPath (Join-Path $root $file) -Destination $plugin
    }

    foreach ($folder in @('locale', 'templates', 'styles', 'fonts', 'libs')) {
        Copy-Item -LiteralPath (Join-Path $root $folder) -Destination $plugin -Recurse
    }

    tar.exe -czf $archivePath -C $stage 'ajlii'
    if ($LASTEXITCODE -ne 0) {
        throw 'Could not create the OJS TAR.GZ package.'
    }

    $entries = tar.exe -tzf $archivePath
    if ($LASTEXITCODE -ne 0) {
        throw 'Could not validate the OJS TAR.GZ package.'
    }
    foreach ($required in @('ajlii/version.xml', 'ajlii/StatisticsHandler.inc.php')) {
        if ($required -notin $entries) {
            throw "The package is missing required entry: $required"
        }
    }

    Get-Item -LiteralPath $archivePath | Select-Object FullName, Length
}
finally {
    if (Test-Path -LiteralPath $stage) {
        Remove-Item -LiteralPath $stage -Recurse -Force
    }
}
```

### Build and install the statistics route companion

OJS initializes generic plugins before resolving `/statistics`, so the theme cannot register this route by itself. Install the companion plugin and enable **AJLII Statistics Route** under `Settings` > `Website` > `Plugins`. Keep the theme installed; the companion delegates to its statistics handler and template.

Run this PowerShell command from the theme repository root to create the companion plugin package:

```powershell
$ErrorActionPreference = 'Stop'
$root = (Get-Location).Path
$stage = Join-Path $env:TEMP ("ajlii-statistics-" + [guid]::NewGuid().ToString('N'))
$plugin = Join-Path $stage 'ajliiStatistics'
$source = Join-Path $root 'plugins\generic\ajliiStatistics'
$archivePath = Join-Path $root 'ajlii-statistics-route.tar.gz'

try {
    New-Item -ItemType Directory -Path $plugin -Force | Out-Null
    Copy-Item -Path (Join-Path $source '*') -Destination $plugin -Recurse
    tar.exe -czf $archivePath -C $stage 'ajliiStatistics'
    if ($LASTEXITCODE -ne 0) {
        throw 'Could not create the AJLII statistics route package.'
    }

    $entries = tar.exe -tzf $archivePath
    if ($LASTEXITCODE -ne 0 -or 'ajliiStatistics/version.xml' -notin $entries) {
        throw 'The AJLII statistics route package is invalid.'
    }

    Get-Item -LiteralPath $archivePath | Select-Object FullName, Length
}
finally {
    if (Test-Path -LiteralPath $stage) {
        Remove-Item -LiteralPath $stage -Recurse -Force
    }
}
```

See `features.md` for a comprehensive feature list with examples.

## Licence

This plugin is licensed under the GNU General Public Licence. See `LICENSE` for complete terms.

The PT Serif and Fira Sans fonts are distributed under the Open Font Licence.
