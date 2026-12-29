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

	{if $ajliiCountryMapEnabled}
		{include file="frontend/components/countryMap.tpl"}
	{else}
		<p class="container ajlii-statistics-disabled">{translate key="plugins.themes.ajlii.statistics.disabled"}</p>
	{/if}
</main>

{include file="frontend/components/footer.tpl"}
