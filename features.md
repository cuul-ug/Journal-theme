# AJLII Theme Features

This document lists the production features in the African Journal of Library and Information Innovations theme for OJS 3.5.0-5 LTS.

## Journal Identity

The theme is branded for the African Journal of Library and Information Innovations (AJLII), published by the Consortium of Uganda University Libraries (CUUL).

Example:

```text
African Journal of Library and Information Innovations
Published by the Consortium of Uganda University Libraries
```

The theme uses the `plugins.themes.ajlii` translation namespace and the `AfricanJournalThemePlugin` class.

## OJS 3.5.0-5 LTS Compatibility

The runtime templates use OJS 3.5 publication-level data patterns.

Examples:

```smarty
{assign var=doiObject value=$publication->getData('doiObject')}
{assign var="galleys" value=$publication->getData('galleys')}
{url router=\PKP\core\PKPApplication::ROUTE_PAGE page="issue" op="archive"}
```

The theme version is declared as `1.1.2.0` in `version.xml`.

## British English Standard

AJLII-authored English copy uses British English spelling, grammar, and punctuation.

Examples:

```text
Summarise article
decolonising libraries
heritage digitisation
Creative Commons Attribution 4.0 International Licence
```

Technical identifiers remain unchanged when required by standards.

Examples:

```json
{
  "license": "https://creativecommons.org/licenses/by/4.0/",
  "@type": "Organization"
}
```

Older locale catalogs include English fallback strings for the new search, policy and online-attention controls to avoid displaying untranslated message keys. This does not complete professional translation of the theme; locale owners should review and translate the fallback strings.

## Header Layout

The header uses a journal-style academic layout inspired by large scholarly publishers while preserving CUUL/AJLII branding.

Features:

- CUUL publisher bar.
- AJLII journal band.
- Sky-blue primary journal colour.
- Visible primary links for current issue, archives, and about; secondary links remain in the clearly labelled More menu.
- High-contrast navigation with wrapped links on small screens and a separate search area on desktop.
- Search submissions and advanced filters stay within the active journal, preserving the journal theme on results pages.
- Both journal header layouts use the same AJLII gold masthead and dark navigation colours.
- OJS user navigation shows account links when signed in; the standard OJS "Keep me logged in" option controls persistent sign-in.
- Search area.
- AI Discovery Assistant signal in the navigation region, with an independent enable/disable setting.
- Admin-selectable cover-style journal masthead with the journal thumbnail and optional verified CiteScore and Impact Factor values. The current AJLII heading remains the default.
- Admin-selectable homepage hero visibility; its standard image is uploaded through OJS Website Appearance settings.

Example navigation areas:

```text
Issues | More Content | Submit | Alerts | About
More: Journal statistics | Information | Announcements
Search this journal
AI Discovery Assistant
```

## Colour System

The default primary colour is sky blue.

Example:

```text
Default primary colour: #38BDF8
```

The theme keeps CUUL dark and gold accents for contrast and institutional identity.

## Journal Search and Reference Exports

The active journal's advanced search form keeps the main query and submit control visible, with author, title, abstract, galley full text, subject, discipline, article type, coverage, index-term and date-range filters grouped in a collapsible, horizontal layout on larger screens. OJS continues to process the filters and pagination.

Search result actions:

- CSV with article title, visible author names, DOI, date, URL and the submitted search criteria.
- RIS, BibTeX and CSL-JSON citation files that can be imported into Zotero, Mendeley, EndNote and compatible tools.
- A text file containing the current criteria and a reusable search URL.
- Browser print, including the current result page only, for saving as PDF.

Exports do not fetch later result pages or bypass access restrictions. They use metadata already rendered by OJS and do not require OAuth connections to reference managers.

## Journal Statistics Dashboard

The dedicated `/statistics` journal page moves the Africa map off the homepage and provides:

- selectable author-affiliation, readership/download, and journal-reach measures;
- a country-name or ISO alpha-2 code filter;
- map, ranked bar-chart, and tabular views;
- summary totals and leading-country values for the active measure and filter;
- visible source-unavailable states instead of fabricated zero values;
- OJS-recorded abstract and file-galley views with 30-, 90-, and 365-day filters.

The map uses journal-configured aggregate API, JSON, or CSV feeds. It does not collect visits, calculate author affiliations, or infer a metric; its feed contract contains country totals, so no time-period filter is presented for map data. Article and file usage totals are read server-side from OJS's `publicationStats` service, not from its role-protected statistics API. They appear only when OJS usage-statistics records have been collected and processed.

## Footer

The footer provides a standard open-access journal footer.

It links to the public AJLII publication-updates policy page. The page content is editable in the theme's Website Appearance settings and explains the journal's processes for corrections, expressions of concern, retractions, preserving the publication record, and Crossmark/DOI status without claiming Crossmark participation before CUUL configures it.

Article templates preserve the OJS article/plugin hooks and standard frontend script loading. Article summaries defer to the OJS DOI-in-summary hook to avoid duplicating a DOI link when that plugin is active.

Features:

- Journal title and scope.
- CUUL publisher details.
- Open access and CC BY 4.0 International Licence statement.
- Contact page link.
- OJS platform link.
- Optional authority/profile links.
- ISSN 3136-6562.

Example:

```text
Articles are published as open access under the Creative Commons Attribution 4.0 International Licence.
```

## Accessibility Tools

The site-wide WCAG menu appears at the bottom left.

Available controls:

- Font size increase and decrease.
- Highlight titles.
- Highlight links.
- Dyslexia-friendly font.
- Letter spacing.
- Line height.
- Font weight.
- Text alignment.
- Dark contrast.
- Light contrast.
- High contrast.
- High saturation.
- Low saturation.
- Monochrome.
- Mute sounds.
- Page read aloud.
- Reading guide.
- Pause animations.
- Big cursor.
- Reset all settings.

Example:

```text
Open Accessibility Tools -> Adjust font size -> 110%
```

Settings are stored locally in the browser under `ajliiAccessibility`.

## In-Browser Galley Reader

Article and issue galley links can open in a modal reader without forcing a download.

Features:

- Opens PDF or file galleys inside an iframe where the browser supports preview.
- Offers an "Open in new tab" link.
- Works across desktop and mobile screens.
- Preserves restricted-access screen reader text.

Example link behaviour:

```text
PDF -> opens AJLII in-browser reader -> Open in new tab
```

## AI Article Assistant

The article assistant supports OpenAI, Claude/Anthropic, or a custom compatible model provider through a server-side proxy.

Available actions:

- Summarise article.
- Key points.
- Methods and evidence.
- Reading guide.
- Custom question and answer.

Example browser request sent to the configured proxy:

```json
{
  "provider": "openai",
  "model": "institution-configured-model",
  "action": "summarize",
  "question": "What are the article's main findings?",
  "article": {
    "title": "Article title",
    "abstract": "Article abstract",
    "text": "Visible article text",
    "url": "https://journal.example/article/view/1"
  }
}
```

Expected proxy response:

```json
{
  "answer": "The assistant response text."
}
```

Security note:

```text
Do not place OpenAI, Claude, or other provider API keys in browser JavaScript.
```

## Policies, guidelines, and image uploads

- The multilingual policy centre is editable in the theme's `Editorial and publication policies` setting and appears on the public About page.
- Empty legacy policy settings fall back to the bundled AJLII policy content rather than hiding the page.
- The submissions page shows OJS author guidelines when configured; otherwise it displays the editable `AJLII submission guidelines` theme setting.
- Upload the OJS homepage image and journal thumbnail under `Settings > Website > Appearance`. The theme uses these uploaded images for its hero and cover-style masthead. Custom slide and feature-card image settings accept image URLs.

## Smart Discovery

Article pages include a smart-discovery panel.

Features:

- Knowledge map generated from visible article metadata.
- Research signals generated from visible article text.
- Reading-aid disclaimer.

Knowledge map data:

- Article title.
- Authors.
- Keywords.
- References.
- DOI.
- Data availability statement.

Example signals:

```text
Citation context: 24 references are available for reading-path review.
Persistent identifier: DOI detected.
Data transparency: A data availability statement is visible.
Methods signal: The page includes method or evidence language.
```

The signals do not replace peer review, editorial judgement, or author statements.

## SEO Metadata

The theme adds journal-level metadata in `headerHead.tpl`.

Features:

- Description.
- Keywords.
- Author and publisher.
- Robots, Googlebot, and Bingbot directives.
- Classification, subject, coverage, distribution, and rating.
- Dublin Core metadata.
- Citation metadata.
- Open Graph metadata.
- Twitter card metadata.

Example:

```html
<meta name="description" content="African Journal of Library and Information Innovations (AJLII) is a peer-reviewed, gold open-access publication...">
```

## GEO and AEO Optimisation

The theme exposes accurate journal and page metadata to search and answer engines.

Features:

- Periodical JSON-LD.
- Page-specific WebPage JSON-LD with the page title and canonical request URL.
- Article-level ScholarlyArticle JSON-LD.
- Publication dates from OJS when available; unknown update dates are omitted.
- AI summary metadata.
- sameAs links from configured authority URLs.

## Structured Data

Every frontend page includes a journal-level `Periodical` entity and a page-specific `WebPage` entity with the rendered title, canonical request URL, language, and journal relationship. Article item pages add `ScholarlyArticle` metadata with a page identity, main-entity URL, publication date when available, DOI, authors, keywords, citations, licence, journal, and publisher. Unknown update dates are omitted rather than inferred. FAQPage markup is not emitted because equivalent visible FAQ content is not currently rendered.

Journal-level `Periodical`:

```json
{
  "@context": "https://schema.org",
  "@type": "Periodical",
  "name": "African Journal of Library and Information Innovations",
  "alternateName": "AJLII",
  "publisher": {
    "@type": "Organization",
    "name": "Consortium of Uganda University Libraries",
    "alternateName": "CUUL"
  }
}
```

Page-level `WebPage`:

```json
{
  "@context": "https://schema.org",
  "@type": "WebPage",
  "name": "Journal statistics",
  "url": "https://journal.example/ajlii/statistics",
  "isPartOf": {
    "@id": "https://journal.example/ajlii/index#journal"
  }
}
```

Article-level `ScholarlyArticle`:

```json
{
  "@context": "https://schema.org",
  "@type": "ScholarlyArticle",
  "headline": "Article title",
  "abstract": "Article abstract",
  "isAccessibleForFree": true,
  "publisher": {
    "@type": "Organization",
    "name": "Consortium of Uganda University Libraries"
  }
}
```

## Geographic Metadata

The theme marks AJLII as a Uganda-based journal with African continental coverage.

Example:

```html
<meta name="geo.region" content="UG">
<meta name="geo.placename" content="Kampala, Uganda">
<meta name="geo.position" content="0.3476;32.5825">
```

## Journal Statistics Dashboard

The dedicated `/statistics` page moves the accessible Africa map off the homepage and offers filters for author affiliations, readership/downloads, and journal reach.

Features:

- Journal-managed API, JSON, or CSV aggregate feeds; readership also supports a GeoLite-backed API endpoint.
- Search by country name or ISO code.
- Map, ranked bar-chart, and table views with summary totals and leading-country values.
- Zoom controls and source-unavailable states instead of invented zero values.
- No client-side IP lookup or collection of geographic analytics.
- Bundled Natural Earth country boundaries.
- OJS-recorded abstract views and file-galley downloads, filterable to the last 30, 90, or 365 days.
- A top-10 article breakdown of abstract views and PDF, HTML, and other galley downloads for the selected period.

JSON/API feeds return a `countries` object keyed by ISO 3166-1 alpha-2 code and an optional `updatedAt` value. CSV feeds use `country,count` columns. The feed contract contains country totals, so the page does not claim to filter map data by time period. OJS usage totals and per-article breakdowns come from the server-side `publicationStats` service used by Article Statistics Display; the page does not call the role-protected statistics API from a visitor's browser. OJS usage statistics must be enabled and processed for these figures to appear. See the README's [journal statistics dashboard setup](./README.md#journal-statistics-dashboard) section for endpoint formats and GeoLite server setup.

## Authority Links

The theme supports optional profile links configured in theme settings.

Supported links:

- Official website.
- ORCID.
- DOAJ.
- Crossref.
- Google Scholar.
- LinkedIn.
- YouTube.
- Repository or archive.

Example footer output:

```text
AJLII authority links: Website | DOAJ | Crossref | Google Scholar
```

Configured authority URLs are also added to JSON-LD `sameAs`.

## AI and Referral Citation Monitoring

The theme includes an optional citation-monitor hook.

When configured, the browser sends lightweight page visibility data to the journal-owned HTTPS endpoint.

Example payload:

```json
{
  "url": "https://journal.example/article/view/1",
  "title": "Article page title",
  "referrer": "https://example.ai/",
  "source": "example.ai",
  "userAgent": "Browser user agent",
  "timestamp": "2026-07-30T08:00:00.000Z"
}
```

This is a theme-side capability. AJLII or CUUL must provide the HTTPS endpoint that stores and analyses the events.

## Open Access and Copyright

The theme displays open-access publishing details.

Example:

```text
Unless otherwise stated, journal content is licensed under CC BY 4.0 International to support open access publishing.
```

The footer links to:

```text
https://creativecommons.org/licenses/by/4.0/
```

## Editable AJLII Policy Centre

The theme settings include a multilingual rich-text policy centre with the 25 policy and journal-information areas from the supplied AJLII document: journal overview; aims and scope; governance; peer review; reviewer and author guidance; submission checklist; ethics; authorship; conflicts and funding; research ethics and data; similarity screening; generative AI; corrections and retractions; misconduct; complaints and appeals; open access; copyright and licensing; self-archiving; charges and waivers; preservation; privacy; advertising and sponsorship; indexing and metrics; and contact. It also includes step-by-step author submission, editor workflow and reviewer workflow guides.

The approved content is published by default on the About page for new installations and remains editable through the theme's multilingual rich-text setting. Existing installations with a saved disabled value must enable **Publish the AJLII policy centre** in `Settings` > `Website` > `Appearance`; saved policy text is preserved across upgrades, so replace it there to add the new guides. The policy centre uses one editable rich-text field; it does not create 25 separate OJS routes.

ISSN 3136-6562 is shown in the header and footer and included in journal structured metadata. It is labelled neutrally as “ISSN”; the theme does not infer whether it is a print or online identifier.

## Article Metadata Display

Article pages support standard OJS metadata display.

Features:

- Title.
- Issue and section.
- Published date and updated version notice.
- Authors.
- ORCID links.
- Affiliations.
- Author biographies.
- DOI.
- Keywords.
- Categories.
- Data availability statement.
- Other publication identifiers.
- Abstract.
- Galleys.
- References.
- OJS plugin extension hooks for article details, main content, individual references and footers, plus issue article summaries.
- Licence terms.
- Usage statistics chart when enabled.
- Optional DOI-based online-attention score and source counts from an administrator-configured HTTPS endpoint.

Example:

```text
DOI: https://doi.org/...
Data Availability: Data are available from...
References: listed below article abstract and files.
```

## Homepage Answer Capsules

The journal homepage includes direct-answer content for AI and search engines.

Questions covered:

- What is AJLII?
- Is AJLII open access?
- What peer review model does AJLII use?
- How often is AJLII published?
- What topics does AJLII publish?

Example:

```text
AJLII is published biannually in English, with issues released in June and December.
```

## Theme Options

The theme adds configurable settings in OJS.

Options:

- Primary colour.
- Usage statistics display.
- AI assistant provider.
- AI model name.
- AI proxy endpoint URL.
- AI and referral citation monitor endpoint.
- Altmetric-compatible endpoint or institution-managed proxy.
- Policy-centre publication switch; disabled by default.
- Authority/profile URLs.

Example:

```text
AI assistant provider: Claude / Anthropic
AI model name: claude-institution-model
AI proxy endpoint URL: https://journal.example/api/ai
```

## Production Runtime Files

The production package keeps the files OJS needs to run the theme.

Static frontend assets are loaded from `libs/app.min.css`, `styles/ajlii-production.css`, `libs/app.min.js`, and `libs/ajlii-production.js`. The production stylesheet provides shared page layout and a stable fallback for the AJLII header, footer, WCAG panel, reader modal, AI assistant, and discovery panels when server-side LESS compilation is unavailable. OJS plugin output keeps its own component styles and is not clipped or given forced table, navigation, or nested-text styles.

Search printing has a dedicated `@media print` layout. Citation-monitor requests are only sent after performance-cookie consent; optional Altmetric requests use the DOI only and omit credentials and referrer data.

## Integration Boundaries

The theme cannot provide a third-party Altmetric API subscription, API credentials, a server-side proxy, or its data-retention policy. The journal must provision and verify those services. The theme also does not implement a separate email-notification system, institutional analytics dashboard, or external preservation service; those require OJS configuration or infrastructure outside the theme.

The comprehensive analysis also proposed full native translations, a system-preference dark-mode toggle, a formal WCAG 2.1 AA audit, article recommendations, enhanced subscription alerts, and reading-time/table-of-contents features. This release adds English fallbacks but does not claim those broader items complete: native translations and accessibility conformance need human review, while email, alert delivery, analytics and preservation depend on OJS plugins or institution-managed services. Article full text may be delivered as external galleys, so a reliable theme-generated reading time or table of contents is not available for every article.

## Managed Homepage Slider

The theme replaces the single homepage banner position with a managed AJLII slider. Journal managers can configure up to five slides from the theme settings using an image URL, title, description, link URL, and link label. A theme setting controls whether the complete homepage hero section is shown; disabling it also hides the standard OJS homepage image.

Example slide:

Image URL: `/public/site/ajlii-conference-poster.jpg`
Title: `Call for Papers: Digital Inclusion in African Universities`
Description: `Submit research, case studies, and reviews for the next AJLII issue.`
Link URL: `/1/about/submissions`
Link label: `Submit paper`

When the hero is enabled but no custom slide is configured, the slider can still show the configured OJS homepage image, the current issue, and recent homepage announcements.

Runtime files:

- `AfricanJournalThemePlugin.inc.php`
- `index.php`
- `version.xml`
- `locale/`
- `templates/`
- `styles/`
- `fonts/`
- `libs/app.min.css`
- `libs/app.min.js`
- `LICENSE`
- `README.md`
- `features.md`

Development-only files such as Node dependencies, Gulp config, Cypress tests, GitHub workflows, source JavaScript, and unminified bundles are not required in production.
