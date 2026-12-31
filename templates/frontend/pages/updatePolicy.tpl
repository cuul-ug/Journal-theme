{capture assign="pageTitleTranslated"}{translate key="plugins.themes.ajlii.updatePolicy.title"}{/capture}
{include file="frontend/components/header.tpl" pageTitleTranslated=$pageTitleTranslated}

<main id="main-content" class="container page-about ajlii-update-policy">
	<header class="page-header">
		<h1>{translate key="plugins.themes.ajlii.updatePolicy.title"}</h1>
		<p>{translate key="plugins.themes.ajlii.updatePolicy.intro"}</p>
	</header>
	<nav class="ajlii-update-policy-links" aria-label="{translate|escape key="plugins.themes.ajlii.updatePolicy.relatedLinks"}">
		<a href="{url page="about"}#ajliiPublicationPolicies">{translate key="plugins.themes.ajlii.updatePolicy.editorialLink"}</a>
		<a href="{url page="about" op="contact"}">{translate key="plugins.themes.ajlii.updatePolicy.contactLink"}</a>
	</nav>
	<section class="page-content ajlii-editorial-policies">
		{$ajliiUpdatePolicy|strip_unsafe_html}
	</section>
</main>

{include file="frontend/components/footer.tpl"}
