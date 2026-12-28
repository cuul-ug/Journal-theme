{**
 * plugins/generic/pdfJsViewer/templates/display.tpl
 *
 * Copyright (c) 2014-2017 Simon Fraser University
 * Copyright (c) 2003-2017 John Willinsky
 * Distributed under the GNU GPL v3. For full terms see the file docs/COPYING.
 *
 * @brief Template to view a PDF or HTML galley
 *}
{if $ajliiPdfViewerEnabled}
	<!DOCTYPE html>
	<html lang="{$currentLocale|replace:"_":"-"}" xml:lang="{$currentLocale|replace:"_":"-"}">
	{capture assign="pageTitleTranslated"}{translate key="article.pageTitle" title=$title}{/capture}
	{include file="frontend/components/headerHead.tpl" pageTitleTranslated=$pageTitleTranslated}
	<body class="page-view-pdf">
		<div class="pdf-header">
			<div class="pdf-return-article">
				<a href="{$parentUrl}" class="btn btn-text">
					←
					<span class="visually-hidden">
						{if $parent instanceOf Issue}
							{translate key="issue.return"}
						{else}
							{translate key="article.return"}
						{/if}
					</span>
					{if $isLatestPublication}
						{$title|escape}
					{/if}
				</a>
			</div>
			{if !$isLatestPublication}
				<div class="alert alert-primary" role="alert">
					{translate key="submission.outdatedVersion"
						datePublished=$galleyPublication->getData('datePublished')|date_format:$dateFormatLong
						urlRecentVersion=$parentUrl
					}
				</div>
			{/if}
			<div class="pdf-download-button">
				<a href="{$pdfUrl|escape}" class="btn" download>
					<span class="label">{translate key="common.download"}</span>
				</a>
			</div>
		</div>

		<div id="pdfCanvasContainer" class="pdf-frame">
			<iframe id="ajliiPdfViewer" src="" width="100%" height="100%" title="{$title|strip_tags|escape}" allow="fullscreen" webkitallowfullscreen="webkitallowfullscreen"></iframe>
		</div>
		<script>
			document.addEventListener('DOMContentLoaded', function () {
				var pdfUrl = {$pdfUrl|json_encode:JSON_UNESCAPED_SLASHES};
				var pluginUrl = {$pluginUrl|json_encode:JSON_UNESCAPED_SLASHES};
				document.getElementById('ajliiPdfViewer').src = pluginUrl + '/pdf.js/web/viewer.html?file=' + encodeURIComponent(pdfUrl);
			});
		</script>
		{call_hook name="Templates::Common::Footer::PageFooter"}
	</body>
	</html>
{else}
	<!DOCTYPE html>
	<html lang="{$currentLocale|replace:"_":"-"}" xml:lang="{$currentLocale|replace:"_":"-"}">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset={$defaultCharset|escape}" />
		<meta name="viewport" content="width=device-width, initial-scale=1.0" />
		<title>
			{if $isTitleHtml}
				{translate key="article.pageTitle" title=$title|strip_tags|escape}
			{else}
				{translate key="article.pageTitle" title=$title|escape}
			{/if}
		</title>

		{load_header context="frontend" headers=$headers}
		{load_stylesheet context="frontend" stylesheets=$stylesheets}
		{load_script context="frontend" scripts=$scripts}
	</head>
	<body class="pkp_page_{$requestedPage|escape} pkp_op_{$requestedOp|escape}">
		<header class="header_view">
			<a href="{$parentUrl}" class="return">
				<span class="pkp_screen_reader">
					{if $issue}
						{translate key="issue.return"}
					{else}
						{translate key="article.return"}
					{/if}
				</span>
			</a>
			<a href="{$parentUrl}" class="title">
				{if $isTitleHtml}
					{$title|strip_unsafe_html}
				{else}
					{$title|escape}
				{/if}
			</a>
			<a href="{$pdfUrl}" class="download" download="download">
				<span class="label">{translate key="common.download"}</span>
				<span class="pkp_screen_reader">{translate key="common.downloadPdf"}</span>
			</a>
		</header>

		<script>
			document.addEventListener('DOMContentLoaded', function () {
				var pdfUrl = {$pdfUrl|json_encode:JSON_UNESCAPED_SLASHES};
				var pluginUrl = {$pluginUrl|json_encode:JSON_UNESCAPED_SLASHES};
				document.querySelector('#pdfCanvasContainer > iframe').src = pluginUrl + '/pdf.js/web/viewer.html?file=' + encodeURIComponent(pdfUrl);
			});
		</script>
		<div id="pdfCanvasContainer" class="galley_view{if !$isLatestPublication} galley_view_with_notice{/if}">
			{if !$isLatestPublication}
				<div class="galley_view_notice">
					<div class="galley_view_notice_message" role="alert">{$datePublished}</div>
				</div>
			{/if}
			<iframe src="" width="100%" height="100%" style="min-height: 500px;" title="{$title|strip_tags|escape}" allow="fullscreen" webkitallowfullscreen="webkitallowfullscreen"></iframe>
		</div>
		{call_hook name="Templates::Common::Footer::PageFooter"}
	</body>
	</html>
{/if}
