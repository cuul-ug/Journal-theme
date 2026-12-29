{**
 * templates/frontend/pages/search.tpl
 *
 * Copyright (c) 2014-2020 Simon Fraser University
 * Copyright (c) 2003-2020 John Willinsky
 * Distributed under the GNU GPL v3. For full terms see the file docs/COPYING.
 *
 * @brief Display the page to search and view search results.
 *
 * @uses $query Value of the primary search query
 * @uses $authors Value of the authors search filter
 * @uses $dateFrom Value of the date from search filter (published after).
 * @uses $dateTo Value of the date to search filter (published before).
 * @uses $yearStart Earliest year that can be used in from/to filters
 * @uses $yearEnd Latest year that can be used in from/to filters
 *}
{include file="frontend/components/header.tpl" pageTitle="common.search"}

<div class="container page-search">
	<header class="page-header page-search-header">
		<h1>
			{if $query}
				{translate key="plugins.themes.ajlii.search.resultsFor" query=$query|escape}
			{elseif $authors}
				{translate key="plugins.themes.ajlii.search.resultsFor" query=$authors|escape}
			{elseif $title}
				{translate key="plugins.themes.ajlii.search.resultsFor" query=$title|escape}
			{elseif $subject}
				{translate key="plugins.themes.ajlii.search.resultsFor" query=$subject|escape}
			{else}
				{translate key="common.search"}
			{/if}
		</h1>
	</header>

	<div class="row page-search-layout">
		<div class="col-lg-8 search-col-results">
			<section class="search-results" id="results" aria-labelledby="ajliiSearchResultsTitle">
				<h2 id="ajliiSearchResultsTitle" class="visually-hidden">{translate key="search.searchResults"}</h2>

				{if $results->wasEmpty()}
					{if $error}
						<div class="alert alert-danger" role="alert">{$error|escape}</div>
					{else}
						<div class="alert alert-primary" role="alert">{translate key="search.noResults"}</div>
					{/if}
				{else}
					<div class="search-results-list">
						{iterate from=results item=result}
							{include file="frontend/objects/article_summary.tpl" article=$result.publishedSubmission journal=$result.journal showDatePublished=true hideGalleys=true showSearchExport=true}
						{/iterate}
					</div>
					<div class="ajlii-search-export-tools" role="group" aria-label="{translate|escape key="plugins.themes.ajlii.search.exportTitle"}">
						<h3>{translate key="plugins.themes.ajlii.search.exportTitle"}</h3>
						<p>{translate key="plugins.themes.ajlii.search.exportNote"}</p>
						<div class="ajlii-search-export-actions">
							<button type="button" class="btn btn-outline-primary" data-search-export="csv">{translate key="plugins.themes.ajlii.search.exportCsv"}</button>
							<button type="button" class="btn btn-outline-primary" data-search-export="ris">{translate key="plugins.themes.ajlii.search.exportRis"}</button>
							<button type="button" class="btn btn-outline-primary" data-search-export="bibtex">{translate key="plugins.themes.ajlii.search.exportBibtex"}</button>
							<button type="button" class="btn btn-outline-primary" data-search-export="csl">{translate key="plugins.themes.ajlii.search.exportCsl"}</button>
							<button type="button" class="btn btn-outline-primary" data-search-export="query">{translate key="plugins.themes.ajlii.search.exportQuery"}</button>
							<button type="button" class="btn btn-outline-primary" data-search-export="print">{translate key="plugins.themes.ajlii.search.exportPdf"}</button>
						</div>
					</div>
					<nav class="pagination search-pagination" aria-label="{translate|escape key="plugins.themes.ajlii.search.pagination"}">
						{page_info iterator=$results}
						{page_links anchor="results" iterator=$results name="search" query=$query searchJournal=$searchJournal authors=$authors title=$title abstract=$abstract galleyFullText=$galleyFullText discipline=$discipline subject=$subject type=$type coverage=$coverage indexTerms=$indexTerms dateFromMonth=$dateFromMonth dateFromDay=$dateFromDay dateFromYear=$dateFromYear dateToMonth=$dateToMonth dateToDay=$dateToDay dateToYear=$dateToYear orderBy=$orderBy orderDir=$orderDir}
					</nav>
				{/if}
			</section>
		</div>

		<div class="col-lg-4 search-col-filters">
			<aside class="search-filters" aria-labelledby="ajliiSearchFiltersTitle">
				<h2 id="ajliiSearchFiltersTitle">{translate key="common.search"}</h2>

				{capture name="searchFormUrl"}{url escape=false}{/capture}
				{assign var=formUrlParameters value=[]}{* Prevent Smarty warning *}
				{$smarty.capture.searchFormUrl|parse_url:$smarty.const.PHP_URL_QUERY|parse_str:$formUrlParameters}
				{capture assign="ajliiSearchPageAction"}
					{if $currentContext}
						{url journal=$currentContext->getPath() page="search" op="search"}
					{else}
						{url page="search" op="search"}
					{/if}
				{/capture}
				{assign var="ajliiSearchPageAction" value=$ajliiSearchPageAction|strip}
				<form class="form-search" method="get" action="{$ajliiSearchPageAction|escape}">
					{foreach from=$formUrlParameters key=paramKey item=paramValue}
						<input type="hidden" name="{$paramKey|escape}" value="{$paramValue|escape}"/>
					{/foreach}

					<div class="search-primary-query">
						<div class="form-group form-group-query">
							<label for="query">{translate key="common.searchQuery"}</label>
							<input type="search" class="form-control" id="query" name="query" value="{$query|escape}" placeholder="{translate|escape key="plugins.themes.ajlii.search.placeholder"}">
						</div>
						<button class="btn btn-primary" type="submit">{translate key="common.search"}</button>
					</div>

					<details class="search-advanced-filters" aria-describedby="ajliiSearchFilterHelp"{if $authors || $title || $abstract || $galleyFullText || $discipline || $subject || $type || $coverage || $indexTerms || $dateFromYear || $dateToYear} open{/if}>
						<summary>{translate key="plugins.themes.ajlii.search.params"}</summary>
						<p class="search-filter-help" id="ajliiSearchFilterHelp">{translate key="plugins.themes.ajlii.search.filterHint"}</p>
						<div class="search-advanced-grid">
								<fieldset class="form-search-group">
									<legend>{translate key="plugins.themes.ajlii.search.filterTerms"}</legend>
									<div class="form-group form-group-authors">
										<label for="authors">{translate key="search.author"}</label>
										<input type="text" class="form-control" id="authors" name="authors" value="{$authors|escape}">
									</div>

									<div class="form-group form-group-title">
										<label for="title">{translate key="plugins.themes.ajlii.search.titleLabel"}</label>
										<input type="text" class="form-control" id="title" name="title" value="{$title|escape}">
									</div>

									<div class="form-group form-group-abstract">
										<label for="abstract">{translate key="plugins.themes.ajlii.search.abstractLabel"}</label>
										<input type="text" class="form-control" id="abstract" name="abstract" value="{$abstract|escape}">
									</div>

									<div class="form-group form-group-full-text">
										<label for="galleyFullText">{translate key="plugins.themes.ajlii.search.fullTextLabel"}</label>
										<input type="text" class="form-control" id="galleyFullText" name="galleyFullText" value="{$galleyFullText|escape}">
									</div>
								</fieldset>

								<fieldset class="form-search-group">
									<legend>{translate key="plugins.themes.ajlii.search.filterMetadata"}</legend>
									<div class="form-group form-group-subject">
										<label for="subject">{translate key="plugins.themes.ajlii.search.subjectLabel"}</label>
										<input type="text" class="form-control" id="subject" name="subject" value="{$subject|escape}">
									</div>
									<div class="form-group form-group-discipline">
										<label for="discipline">{translate key="plugins.themes.ajlii.search.disciplineLabel"}</label>
										<input type="text" class="form-control" id="discipline" name="discipline" value="{$discipline|escape}">
									</div>

									<div class="form-group form-group-type">
										<label for="type">{translate key="plugins.themes.ajlii.search.typeLabel"}</label>
										<input type="text" class="form-control" id="type" name="type" value="{$type|escape}">
									</div>

									<div class="form-group form-group-coverage">
										<label for="coverage">{translate key="plugins.themes.ajlii.search.coverageLabel"}</label>
										<input type="text" class="form-control" id="coverage" name="coverage" value="{$coverage|escape}">
									</div>

									<div class="form-group form-group-index-terms">
										<label for="indexTerms">{translate key="plugins.themes.ajlii.search.indexTermsLabel"}</label>
										<input type="text" class="form-control" id="indexTerms" name="indexTerms" value="{$indexTerms|escape}">
									</div>
								</fieldset>

								<fieldset class="form-search-group">
									<legend>{translate key="plugins.themes.ajlii.search.filterDate"}</legend>
									<div class="form-group form-group-date-from">
										<label for="dateFromYear">{translate key="search.dateFrom"}</label>
										<div class="form-control-date">
											{html_select_date class="form-control" prefix="dateFrom" time=$dateFrom start_year=$yearStart end_year=$yearEnd year_empty="" month_empty="" day_empty="" field_order="YMD"}
										</div>
									</div>

									<div class="form-group form-group-date-to">
										<label for="dateToYear">{translate key="search.dateTo"}</label>
										<div class="form-control-date">
											{html_select_date class="form-control" prefix="dateTo" time=$dateTo start_year=$yearStart end_year=$yearEnd year_empty="" month_empty="" day_empty="" field_order="YMD"}
										</div>
									</div>
								</fieldset>
							</div>
					</details>

					<div class="form-group form-group-buttons">
						<a class="btn btn-outline-primary" href="{$ajliiSearchPageAction|escape}">{translate key="plugins.themes.ajlii.search.clear"}</a>
					</div>
				</form>
			</aside>
		</div>
	</div>
</div>

{include file="frontend/components/footer.tpl"}
