{**
 * templates/frontend/components/header.tpl
 *
 * Copyright (c) 2014-2020 Simon Fraser University
 * Copyright (c) 2003-2020 John Willinsky
 * Distributed under the GNU GPL v3. For full terms see the file docs/COPYING.
 *
 * @brief Common frontend site header.
 *}

{* Determine whether a logo or title string is being displayed *}
{assign var="showingLogo" value=true}
{if !$displayPageHeaderLogo}
	{assign var="showingLogo" value=false}
{/if}

{capture assign="homeUrl"}{url page="index" router=\PKP\core\PKPApplication::ROUTE_PAGE}{/capture}
{assign var="homeUrl" value=$homeUrl|strip}
{capture assign="ajliiHeaderSearchUrl"}
	{if $currentContext}
		{url journal=$currentContext->getPath() page="search" op="search"}
	{else}
		{url page="search" op="search"}
	{/if}
{/capture}
{assign var="ajliiHeaderSearchUrl" value=$ajliiHeaderSearchUrl|strip}

{* Logo or site title. Only use <h1> heading on the homepage.
	 Otherwise that should go to the page title. *}
{if $requestedOp == 'index'}
	{assign var="siteNameTag" value="h1"}
{else}
	{assign var="siteNameTag" value="div"}
{/if}

{* Determine whether to show a logo of site title *}
{capture assign="brand"}{strip}
	{if $displayPageHeaderLogo}
		<img src="{$publicFilesDir}/{$displayPageHeaderLogo.uploadName|escape:"url"}"
		     {if $displayPageHeaderLogo.altText != ''}alt="{$displayPageHeaderLogo.altText|escape}"
		     {else}alt="{translate key="common.pageHeaderLogo.altText"}"{/if}
				 class="img-fluid">
	{elseif $displayPageHeaderTitle}
		<span class="navbar-logo-text">{$displayPageHeaderTitle|escape}</span>
	{else}
		<img src="{$baseUrl}/templates/images/structure/logo.png" alt="{$applicationName|escape}" class="img-fluid">
	{/if}
{/strip}{/capture}

{assign var="journalMastheadImage" value=""}
{if $currentContext}
	{assign var="journalMastheadImage" value=$currentContext->getLocalizedData('journalThumbnail')}
{/if}

<!DOCTYPE html>
<html lang="{$currentLocale|replace:"_":"-"}" xml:lang="{$currentLocale|replace:"_":"-"}">
{if !$pageTitleTranslated}{capture assign="pageTitleTranslated"}{translate key=$pageTitle}{/capture}{/if}
{include file="frontend/components/headerHead.tpl"}
<body dir="{$currentLocaleLangDir|escape|default:"ltr"}">

{* Header *}
<header class="main-header{if $ajliiJournalHeaderStyle == 'cover'} ajlii-header-cover-mode{/if}">
	{if $ajliiJournalHeaderStyle == 'cover'}
		<div class="ajlii-publisher-bar ajlii-masthead-top">
			<div class="container ajlii-publisher-inner">
				<a class="ajlii-publisher-mark" href="https://cuul.or.ug" aria-label="{translate key="plugins.themes.ajlii.publisher"}">
					<span class="ajlii-publisher-logo" aria-hidden="true">CUUL</span>
					<span class="ajlii-publisher-subtitle">{translate key="plugins.themes.ajlii.publisher"}</span>
				</a>
				<div class="ajlii-header-tools" aria-label="{translate key="common.navigation.user"}">
					<a class="ajlii-tool-link ajlii-tool-info" href="{url page="information"}" aria-label="{translate key="plugins.themes.ajlii.information.title"}">i</a>
					{load_menu name="user" id="userNav" ulClass="navbar-nav ajlii-user-nav" liClass="nav-item"}
				</div>
			</div>
		</div>

		<div class="ajlii-masthead-band">
			<div class="container ajlii-masthead-inner">
				<div class="ajlii-masthead-cover">
					{if $journalMastheadImage}
						<img src="{$publicFilesDir}/{$journalMastheadImage.uploadName|escape:"url"}"
							{if $journalMastheadImage.altText}alt="{$journalMastheadImage.altText|escape}"{else}alt="{translate key="plugins.themes.ajlii.journalTitle"}"{/if}>
					{elseif $displayPageHeaderLogo}
						<div class="ajlii-masthead-cover-logo">{$brand}</div>
					{else}
						<span class="ajlii-masthead-cover-fallback" aria-hidden="true">AJLII</span>
					{/if}
				</div>
				<div class="ajlii-masthead-identity">
					<{$siteNameTag} class="ajlii-journal-title">
						<a href="{$homeUrl|escape}">{translate key="plugins.themes.ajlii.journalTitle"}</a>
					</{$siteNameTag}>
					<p class="ajlii-masthead-open-access">{translate key="plugins.themes.ajlii.metric.openAccessValue"}</p>
					<p class="ajlii-journal-issn">{translate key="plugins.themes.ajlii.issn.label"}: {$ajliiIssn|escape}</p>
				</div>
				{if $ajliiJournalMastheadCiteScore != '' || $ajliiJournalMastheadImpactFactor != ''}
					<dl class="ajlii-masthead-metrics" aria-label="Journal metrics">
						{if $ajliiJournalMastheadCiteScore != ''}
							<div>
								<dt>CiteScore</dt>
								<dd>{$ajliiJournalMastheadCiteScore|escape}</dd>
							</div>
						{/if}
						{if $ajliiJournalMastheadImpactFactor != ''}
							<div>
								<dt>Impact Factor</dt>
								<dd>{$ajliiJournalMastheadImpactFactor|escape}</dd>
							</div>
						{/if}
					</dl>
				{/if}
			</div>
		</div>
	{else}
		<div class="ajlii-publisher-bar">
			<div class="container ajlii-publisher-inner">
				<a class="ajlii-publisher-mark" href="https://cuul.or.ug" aria-label="{translate key="plugins.themes.ajlii.publisher"}">
					<span class="ajlii-publisher-logo" aria-hidden="true">
						{if $displayPageHeaderLogo}
							{$brand}
						{else}
							CUUL
						{/if}
					</span>
					<span class="ajlii-publisher-subtitle">{translate key="plugins.themes.ajlii.publisher"}</span>
				</a>
				<div class="ajlii-header-tools" aria-label="{translate key="common.navigation.user"}">
					<a class="ajlii-tool-link ajlii-tool-info" href="{url page="information"}" aria-label="{translate key="plugins.themes.ajlii.information.title"}">i</a>
					{load_menu name="user" id="userNav" ulClass="navbar-nav ajlii-user-nav" liClass="nav-item"}
				</div>
			</div>
		</div>

		<div class="ajlii-journal-band">
			<div class="container ajlii-journal-inner">
				<{$siteNameTag} class="ajlii-journal-title">
					<a href="{$homeUrl|escape}">{translate key="plugins.themes.ajlii.journalTitle"}</a>
					<span class="ajlii-journal-issn">{translate key="plugins.themes.ajlii.issn.label"}: {$ajliiIssn|escape}</span>
				</{$siteNameTag}>
				<div class="ajlii-cuul-badge" aria-label="{translate key="plugins.themes.ajlii.publisher"}">
					<span>CUUL</span>
					<small>Open Access<br>Knowledge</small>
				</div>
			</div>
		</div>
	{/if}

	<div class="container ajlii-nav-container">
		<div class="visually-hidden">{$pageTitleTranslated|escape}</div>

	{* Main navigation *}
	{capture assign="primaryMenu"}
		{load_menu name="primary" id="primaryNav" ulClass="navbar-nav" liClass="nav-item"}
	{/capture}
	<nav class="navbar navbar-expand-lg navbar-light ajlii-header-nav" aria-label="{translate key="plugins.themes.ajlii.nav.primary"}">
		<div class="ajlii-primary-nav-links">
			{if !empty(trim($primaryMenu))}
				{$primaryMenu}
			{elseif $currentContext}
				<ul id="primaryNav" class="navbar-nav">
					<li class="nav-item"><a class="nav-link" href="{url page="issue" op="current"}">{translate key="journal.currentIssue"}</a></li>
					<li class="nav-item"><a class="nav-link" href="{url page="issue" op="archive"}">{translate key="journal.archives"}</a></li>
					<li class="nav-item"><a class="nav-link" href="{url page="about"}">{translate key="about.aboutContext"}</a></li>
				</ul>
			{/if}
		</div>
		<div class="dropdown ajlii-global-menu">
			<button class="btn ajlii-menu-trigger dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="{translate key="plugins.themes.ajlii.nav.more"}">
				<span>{translate key="plugins.themes.ajlii.nav.more"}</span>
			</button>
			<div class="dropdown-menu ajlii-nav-dropdown">
				<div class="ajlii-nav-section">
					<a class="dropdown-item" href="{url page="statistics"}">{translate key="plugins.themes.ajlii.statistics.title"}</a>
					<a class="dropdown-item" href="{url page="information"}">{translate key="plugins.themes.ajlii.information.title"}</a>
					<a class="dropdown-item" href="{url page="announcements"}">{translate key="announcement.announcements"}</a>
					<a class="dropdown-item" href="{url page="about" op="submissions"}">{translate key="plugins.themes.ajlii.homeTools.makeSubmission"}</a>
					{if $ajliiPolicyPagesPublished}
						<a class="dropdown-item" href="{url page="about"}#ajliiPublicationPolicies">{translate key="plugins.themes.ajlii.policies.title"}</a>
					{/if}
					<a class="dropdown-item" href="{url page="about" op="contact"}">{translate key="plugins.themes.ajlii.footer.contactPage"}</a>
				</div>
			</div>
		</div>

		<form class="ajlii-header-search" action="{$ajliiHeaderSearchUrl|escape}" method="get" role="search" data-ajlii-header-search>
			<label class="visually-hidden" for="ajliiHeaderSearchScope">{translate key="plugins.themes.ajlii.search.scopeLabel"}</label>
			<select id="ajliiHeaderSearchScope" class="ajlii-header-search-scope" data-ajlii-search-scope aria-label="{translate|escape key="plugins.themes.ajlii.search.scopeLabel"}">
				<option value="query">{translate key="plugins.themes.ajlii.search.scopeAll"}</option>
				<option value="articles">{translate key="plugins.themes.ajlii.search.scopeArticles"}</option>
				<option value="issues">{translate key="plugins.themes.ajlii.search.scopeIssues"}</option>
				<option value="authors">{translate key="plugins.themes.ajlii.search.scopeAuthors"}</option>
				<option value="discipline">{translate key="plugins.themes.ajlii.search.scopeTopic"}</option>
				<option value="subject">{translate key="plugins.themes.ajlii.search.scopeSubject"}</option>
				<option value="indexTerms">{translate key="plugins.themes.ajlii.search.scopeKeywords"}</option>
			</select>
			<label class="visually-hidden" for="ajliiHeaderSearch">{translate key="common.search"}</label>
			<input id="ajliiHeaderSearch" name="query" type="search" placeholder="{translate key="plugins.themes.ajlii.search.placeholder"}" data-ajlii-search-query>
			<button type="submit" aria-label="{translate key="common.search"}"></button>
		</form>
		<div class="ajlii-ai-discovery" aria-label="{translate key="plugins.themes.ajlii.aiDiscovery"}">
			<span aria-hidden="true">AI</span>
			<strong>{translate key="plugins.themes.ajlii.aiDiscovery"}</strong>
		</div>
	</nav>

	{* Language switcher *}
	{include file="frontend/components/languageSwitcher.tpl" id="languageLargeNav"}

	</div>
</header>
