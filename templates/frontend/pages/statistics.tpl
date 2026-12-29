{capture assign="pageTitleTranslated"}{translate key="plugins.themes.ajlii.statistics.title"}{/capture}
{include file="frontend/components/header.tpl" pageTitleTranslated=$pageTitleTranslated}

<main id="main-content" class="page-content ajlii-statistics-page">
	<div class="container ajlii-statistics-intro">
		<nav class="ajlii-statistics-breadcrumbs" aria-label="{translate key="plugins.themes.ajlii.statistics.breadcrumb"}">
			<a href="{url page="index"}">{translate key="plugins.themes.ajlii.statistics.home"}</a>
			<span aria-hidden="true">/</span>
			<span aria-current="page">{translate key="plugins.themes.ajlii.statistics.title"}</span>
		</nav>
		<header>
			<p class="ajlii-statistics-kicker">{translate key="plugins.themes.ajlii.statistics.kicker"}</p>
			<h1>{translate key="plugins.themes.ajlii.statistics.title"}</h1>
			<p>{translate key="plugins.themes.ajlii.statistics.intro"}</p>
		</header>
	</div>

	<section class="ajlii-usage-statistics" aria-labelledby="ajliiUsageStatsTitle">
		<div class="container">
			<header class="ajlii-usage-statistics-header">
				<div>
					<p class="ajlii-statistics-kicker">{translate key="plugins.themes.ajlii.statistics.usage.kicker"}</p>
					<h2 id="ajliiUsageStatsTitle">{translate key="plugins.themes.ajlii.statistics.usage.title"}</h2>
					<p>{translate key="plugins.themes.ajlii.statistics.usage.description"}</p>
				</div>
				<form class="ajlii-usage-statistics-filter" method="get" action="{url page="statistics"}">
					<label for="ajliiUsageStatsPeriod">{translate key="plugins.themes.ajlii.statistics.usage.period"}</label>
					<select id="ajliiUsageStatsPeriod" name="period">
						<option value="30" {if $ajliiUsageStatsDays == 30}selected{/if}>{translate key="plugins.themes.ajlii.statistics.usage.last30Days"}</option>
						<option value="90" {if $ajliiUsageStatsDays == 90}selected{/if}>{translate key="plugins.themes.ajlii.statistics.usage.last90Days"}</option>
						<option value="365" {if $ajliiUsageStatsDays == 365}selected{/if}>{translate key="plugins.themes.ajlii.statistics.usage.lastYear"}</option>
					</select>
					<button class="btn btn-primary" type="submit">{translate key="plugins.themes.ajlii.statistics.usage.apply"}</button>
				</form>
			</header>
			<p class="ajlii-usage-statistics-range">
				{translate key="plugins.themes.ajlii.statistics.usage.range"}:
				<time datetime="{$ajliiUsageStatsDateStart|escape}">{$ajliiUsageStatsDateStart|escape}</time>
				–
				<time datetime="{$ajliiUsageStatsDateEnd|escape}">{$ajliiUsageStatsDateEnd|escape}</time>
			</p>
			<div class="ajlii-usage-statistics-summary" role="group" aria-label="{translate key="plugins.themes.ajlii.statistics.usage.summary"}">
				<div>
					<span>{translate key="plugins.themes.ajlii.statistics.usage.abstractViews"}</span>
					<strong>{$ajliiUsageStatsAbstractTotal|escape}</strong>
				</div>
				<div>
					<span>{translate key="plugins.themes.ajlii.statistics.usage.fileViews"}</span>
					<strong>{$ajliiUsageStatsFileTotal|escape}</strong>
				</div>
			</div>
			{if $ajliiUsageStatsHasData}
				<div class="table-responsive ajlii-usage-statistics-table-wrap">
					<table class="table ajlii-usage-statistics-table">
						<thead>
							<tr>
								<th scope="col">{translate key="plugins.themes.ajlii.statistics.usage.periodColumn"}</th>
								<th scope="col">{translate key="plugins.themes.ajlii.statistics.usage.abstractViews"}</th>
								<th scope="col">{translate key="plugins.themes.ajlii.statistics.usage.fileViews"}</th>
							</tr>
						</thead>
						<tbody>
							{foreach from=$ajliiUsageStatsRows item=usageStatsRow}
								<tr>
									<th scope="row">{$usageStatsRow.label|escape}</th>
									<td>{$usageStatsRow.abstractViews|escape}</td>
									<td>{$usageStatsRow.fileViews|escape}</td>
								</tr>
							{/foreach}
						</tbody>
					</table>
				</div>
			{else}
				<p class="ajlii-usage-statistics-empty" role="status">{translate key="plugins.themes.ajlii.statistics.usage.noData"}</p>
			{/if}
			<p class="ajlii-usage-statistics-source">{translate key="plugins.themes.ajlii.statistics.usage.source"}</p>
		</div>
	</section>

	{if $ajliiCountryMapEnabled}
		{include file="frontend/components/countryMap.tpl"}
	{else}
		<p class="container ajlii-statistics-disabled">{translate key="plugins.themes.ajlii.statistics.disabled"}</p>
	{/if}
</main>

{include file="frontend/components/footer.tpl"}
