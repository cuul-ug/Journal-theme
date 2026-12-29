{if $ajliiCountryMapEnabled}
	<section class="ajlii-country-map-section" aria-labelledby="ajliiCountryMapTitle"
		data-ajlii-country-map
		data-map-shapes-url="{$baseUrl|escape}/plugins/themes/ajlii/libs/africa-countries.geojson"
		data-map-authors-format="{$ajliiCountryMapSources.authors.format|escape}"
		data-map-authors-url="{$ajliiCountryMapSources.authors.url|escape}"
		data-map-readership-format="{$ajliiCountryMapSources.readership.format|escape}"
		data-map-readership-url="{$ajliiCountryMapSources.readership.url|escape}"
		data-map-journal-reach-format="{$ajliiCountryMapSources.journalReach.format|escape}"
		data-map-journal-reach-url="{$ajliiCountryMapSources.journalReach.url|escape}"
		data-map-filter-empty="{translate key="plugins.themes.ajlii.statistics.noFilterResults"}">
		<div class="container">
			<header class="ajlii-country-map-header">
				<div>
					<p class="ajlii-country-map-kicker">{translate key="plugins.themes.ajlii.map.kicker"}</p>
					<h2 id="ajliiCountryMapTitle">{translate key="plugins.themes.ajlii.map.title"}</h2>
					<p>{translate key="plugins.themes.ajlii.map.intro"}</p>
				</div>
			</header>

			<div class="ajlii-country-map-summary" role="group" aria-label="{translate key="plugins.themes.ajlii.statistics.summary"}">
				<div>
					<span>{translate key="plugins.themes.ajlii.statistics.total"}</span>
					<strong data-map-total>-</strong>
				</div>
				<div>
					<span>{translate key="plugins.themes.ajlii.statistics.countries"}</span>
					<strong data-map-country-count>-</strong>
				</div>
				<div>
					<span>{translate key="plugins.themes.ajlii.statistics.leadingCountry"}</span>
					<strong data-map-leading-country>-</strong>
				</div>
			</div>

			<div class="ajlii-country-map-metrics" role="group" aria-label="{translate key="plugins.themes.ajlii.map.metrics"}">
				<button type="button" data-map-metric="authors" aria-pressed="true">{translate key="plugins.themes.ajlii.map.metric.authors"}</button>
				<button type="button" data-map-metric="readership" aria-pressed="false">{translate key="plugins.themes.ajlii.map.metric.readership"}</button>
				<button type="button" data-map-metric="journalReach" aria-pressed="false">{translate key="plugins.themes.ajlii.map.metric.journalReach"}</button>
			</div>

			<div class="ajlii-country-map-toolbar">
				<div class="ajlii-country-map-filter">
					<label for="ajliiCountryFilter">{translate key="plugins.themes.ajlii.statistics.filterLabel"}</label>
					<input type="search" id="ajliiCountryFilter" data-map-country-filter placeholder="{translate key="plugins.themes.ajlii.statistics.filterPlaceholder"}">
				</div>
				<div class="ajlii-country-map-views" role="group" aria-label="{translate key="plugins.themes.ajlii.statistics.views"}">
					<button type="button" data-map-view="map" aria-controls="ajliiStatisticsMap" aria-pressed="true">{translate key="plugins.themes.ajlii.statistics.viewMap"}</button>
					<button type="button" data-map-view="chart" aria-controls="ajliiStatisticsChart" aria-pressed="false">{translate key="plugins.themes.ajlii.statistics.viewChart"}</button>
					<button type="button" data-map-view="table" aria-controls="ajliiStatisticsTable" aria-pressed="false">{translate key="plugins.themes.ajlii.statistics.viewTable"}</button>
				</div>
			</div>

			<p class="ajlii-country-map-status" role="status" aria-live="polite" data-map-status>{translate key="plugins.themes.ajlii.map.status.loading"}</p>
			<div class="ajlii-country-map-layout">
				<div id="ajliiStatisticsMap" class="ajlii-country-map-visual" data-map-view-panel="map">
					<div class="ajlii-country-map-zoom" role="group" aria-label="{translate key="plugins.themes.ajlii.map.zoom"}">
						<button type="button" data-map-zoom-in aria-label="{translate key="plugins.themes.ajlii.map.zoomIn"}">+</button>
						<button type="button" data-map-zoom-out aria-label="{translate key="plugins.themes.ajlii.map.zoomOut"}">&minus;</button>
						<button type="button" data-map-zoom-reset>{translate key="plugins.themes.ajlii.map.zoomReset"}</button>
					</div>
					<svg class="ajlii-country-map-svg" data-map-svg viewBox="0 0 600 555" role="img" aria-labelledby="ajliiCountryMapSvgTitle ajliiCountryMapSvgDescription">
						<title id="ajliiCountryMapSvgTitle">{translate key="plugins.themes.ajlii.map.svgTitle"}</title>
						<desc id="ajliiCountryMapSvgDescription">{translate key="plugins.themes.ajlii.map.svgDescription"}</desc>
						<g data-map-layer></g>
					</svg>
					<div class="ajlii-country-map-legend" aria-label="{translate key="plugins.themes.ajlii.map.legend"}">
						<span>{translate key="plugins.themes.ajlii.map.lower"}</span>
						<span class="ajlii-country-map-legend-scale" aria-hidden="true"></span>
						<span>{translate key="plugins.themes.ajlii.map.higher"}</span>
					</div>
				</div>
				<section id="ajliiStatisticsChart" class="ajlii-country-map-data" data-map-view-panel="chart" aria-label="{translate key="plugins.themes.ajlii.statistics.viewChart"}" hidden>
					<h3 data-map-chart-title>{translate key="plugins.themes.ajlii.map.metric.authors"}</h3>
					<ol class="ajlii-country-map-chart" data-map-chart></ol>
				</section>
				<section id="ajliiStatisticsTable" class="ajlii-country-map-data ajlii-country-map-table-wrap" data-map-view-panel="table" aria-label="{translate key="plugins.themes.ajlii.statistics.viewTable"}" hidden>
					<h3 data-map-table-title>{translate key="plugins.themes.ajlii.map.metric.authors"}</h3>
					<div class="table-responsive">
						<table class="table ajlii-country-map-table">
							<thead>
								<tr>
									<th scope="col">{translate key="plugins.themes.ajlii.statistics.countryColumn"}</th>
									<th scope="col">{translate key="plugins.themes.ajlii.statistics.countryCodeColumn"}</th>
									<th scope="col">{translate key="plugins.themes.ajlii.statistics.countColumn"}</th>
								</tr>
							</thead>
							<tbody data-map-table></tbody>
						</table>
					</div>
				</section>
			</div>
		</div>
	</section>
{/if}
