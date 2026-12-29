{if $ajliiCountryMapEnabled}
	<section class="ajlii-country-map-section" aria-labelledby="ajliiCountryMapTitle"
		data-ajlii-country-map
		data-map-shapes-url="{$baseUrl|escape}/plugins/themes/ajlii/libs/africa-countries.geojson"
		data-map-authors-format="{$ajliiCountryMapSources.authors.format|escape}"
		data-map-authors-url="{$ajliiCountryMapSources.authors.url|escape}"
		data-map-readership-format="{$ajliiCountryMapSources.readership.format|escape}"
		data-map-readership-url="{$ajliiCountryMapSources.readership.url|escape}"
		data-map-journal-reach-format="{$ajliiCountryMapSources.journalReach.format|escape}"
		data-map-journal-reach-url="{$ajliiCountryMapSources.journalReach.url|escape}">
		<div class="container">
			<header class="ajlii-country-map-header">
				<div>
					<p class="ajlii-country-map-kicker">{translate key="plugins.themes.ajlii.map.kicker"}</p>
					<h2 id="ajliiCountryMapTitle">{translate key="plugins.themes.ajlii.map.title"}</h2>
					<p>{translate key="plugins.themes.ajlii.map.intro"}</p>
				</div>
				<div class="ajlii-country-map-zoom" role="group" aria-label="{translate key="plugins.themes.ajlii.map.zoom"}">
					<button type="button" data-map-zoom-in aria-label="{translate key="plugins.themes.ajlii.map.zoomIn"}">+</button>
					<button type="button" data-map-zoom-out aria-label="{translate key="plugins.themes.ajlii.map.zoomOut"}">&minus;</button>
					<button type="button" data-map-zoom-reset>{translate key="plugins.themes.ajlii.map.zoomReset"}</button>
				</div>
			</header>
			<div class="ajlii-country-map-metrics" role="group" aria-label="{translate key="plugins.themes.ajlii.map.metrics"}">
				<button type="button" data-map-metric="authors" aria-pressed="true">{translate key="plugins.themes.ajlii.map.metric.authors"}</button>
				<button type="button" data-map-metric="readership" aria-pressed="false">{translate key="plugins.themes.ajlii.map.metric.readership"}</button>
				<button type="button" data-map-metric="journalReach" aria-pressed="false">{translate key="plugins.themes.ajlii.map.metric.journalReach"}</button>
			</div>
			<p class="ajlii-country-map-status" role="status" aria-live="polite" data-map-status>{translate key="plugins.themes.ajlii.map.status.loading"}</p>
			<div class="ajlii-country-map-layout">
				<div class="ajlii-country-map-visual" data-map-viewport>
					<svg class="ajlii-country-map-svg" data-map-svg viewBox="0 0 600 555" role="img" aria-labelledby="ajliiCountryMapSvgTitle ajliiCountryMapSvgDescription">
						<title id="ajliiCountryMapSvgTitle">{translate key="plugins.themes.ajlii.map.svgTitle"}</title>
						<desc id="ajliiCountryMapSvgDescription">{translate key="plugins.themes.ajlii.map.svgDescription"}</desc>
						<g data-map-layer></g>
					</svg>
				</div>
				<aside class="ajlii-country-map-data" aria-label="{translate key="plugins.themes.ajlii.map.countryData"}">
					<h3 data-map-list-title>{translate key="plugins.themes.ajlii.map.metric.authors"}</h3>
					<ol data-map-country-list></ol>
					<div class="ajlii-country-map-legend" aria-label="{translate key="plugins.themes.ajlii.map.legend"}">
						<span>{translate key="plugins.themes.ajlii.map.lower"}</span>
						<span class="ajlii-country-map-legend-scale" aria-hidden="true"></span>
						<span>{translate key="plugins.themes.ajlii.map.higher"}</span>
					</div>
				</aside>
			</div>
		</div>
	</section>
{/if}
