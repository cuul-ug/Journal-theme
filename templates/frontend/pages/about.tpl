{**
 * templates/frontend/pages/about.tpl
 *
 * Copyright (c) 2014-2020 Simon Fraser University
 * Copyright (c) 2003-2020 John Willinsky
 * Distributed under the GNU GPL v3. For full terms see the file docs/COPYING.
 *
 * @brief Display the page to view a journal's or press's description, contact
 *  details, policies and more.
 *
 * @uses $currentContext Journal|Press The current journal or press
 *}
{include file="frontend/components/header.tpl" pageTitle="about.aboutContext"}

<div class="container page-about">
	<div class="row page-header justify-content-md-center">
		<div class="col-md-8">
			<h1>{translate key="about.aboutContext"}</h1>
		</div>
	</div>
	<div class="row justify-content-md-center">
		<div class="col-md-8">
			<div class="page-content">
				{$currentContext->getLocalizedData('about')}
				{include file="frontend/components/editLink.tpl" page="management" op="settings" path="context" anchor="masthead" sectionTitleKey="about.aboutContext"}
			</div>
		</div>
	</div>
	{if $ajliiEditorialPolicies}
		<div class="row justify-content-md-center">
			<div class="col-md-8">
				<section id="ajliiPublicationPolicies" class="page-content ajlii-editorial-policies">
					{$ajliiEditorialPolicies|strip_unsafe_html}
				</section>
				<p><a href="{url page="updatePolicy"}">{translate key="plugins.themes.ajlii.footer.updatePolicy"}</a></p>
			</div>
		</div>
	{/if}
</div>

{include file="frontend/components/footer.tpl"}
