<?php

/**
 * @file plugins/themes/ajlii/AfricanJournalThemePlugin.inc.php
 *
 * Copyright (c) 2014-2025 Simon Fraser University
 * Copyright (c) 2003-2025 John Willinsky
 * Distributed under the GNU GPL v3. For full terms see the file docs/COPYING.
 *
 * @class AfricanJournalThemePlugin
 * @ingroup plugins_themes_ajlii
 *
 * @brief African Journal of Library and Information Innovations Theme
 */

use APP\core\Application;
use PKP\config\Config;
use PKP\facades\Locale;
use PKP\plugins\ThemePlugin;

class AfricanJournalThemePlugin extends ThemePlugin
{
    /**
     * Load the custom styles for our theme
     * @return null
     */
    public function init()
    {

        // Add theme options
        $this->addOption('baseColour', 'colour', [
            'label' => 'plugins.themes.ajlii.option.colour.label',
            'description' => 'plugins.themes.ajlii.option.colour.description',
            'default' => '#38BDF8',
        ]);

        // Add usage stats display options
        $this->addOption('displayStats', 'FieldOptions', [
            'type' => 'radio',
            'label' => __('plugins.themes.ajlii.option.displayStats.label'),
            'options' => [
                [
                    'value' => 'none',
                    'label' => __('plugins.themes.ajlii.option.displayStats.none'),
                ],
                [
                    'value' => 'bar',
                    'label' => __('plugins.themes.ajlii.option.displayStats.bar'),
                ],
                [
                    'value' => 'line',
                    'label' => __('plugins.themes.ajlii.option.displayStats.line'),
                ],
            ],
            'default' => 'none',
        ]);

        $this->addCountryMapOptions();

        $this->addOption('aiProvider', 'FieldOptions', [
            'type' => 'radio',
            'label' => __('plugins.themes.ajlii.option.aiProvider.label'),
            'options' => [
                [
                    'value' => 'openai',
                    'label' => __('plugins.themes.ajlii.option.aiProvider.openai'),
                ],
                [
                    'value' => 'anthropic',
                    'label' => __('plugins.themes.ajlii.option.aiProvider.anthropic'),
                ],
                [
                    'value' => 'custom',
                    'label' => __('plugins.themes.ajlii.option.aiProvider.custom'),
                ],
            ],
            'default' => 'openai',
        ]);

        $this->addOption('aiModel', 'FieldText', [
            'label' => __('plugins.themes.ajlii.option.aiModel.label'),
            'description' => __('plugins.themes.ajlii.option.aiModel.description'),
            'default' => '',
        ]);

        $this->addOption('aiProxyUrl', 'FieldText', [
            'label' => __('plugins.themes.ajlii.option.aiProxyUrl.label'),
            'description' => __('plugins.themes.ajlii.option.aiProxyUrl.description'),
            'default' => '',
        ]);

        $this->addOption('citationMonitorUrl', 'FieldText', [
            'label' => __('plugins.themes.ajlii.option.citationMonitorUrl.label'),
            'description' => __('plugins.themes.ajlii.option.citationMonitorUrl.description'),
            'default' => '',
        ]);

        $this->addOption('orcidRegistrationEnabled', 'FieldOptions', [
            'type' => 'radio',
            'label' => __('plugins.themes.ajlii.option.orcidRegistrationEnabled.label'),
            'options' => [
                [
                    'value' => '1',
                    'label' => __('plugins.themes.ajlii.option.orcidRegistrationEnabled.enabled'),
                ],
                [
                    'value' => '0',
                    'label' => __('plugins.themes.ajlii.option.orcidRegistrationEnabled.disabled'),
                ],
            ],
            'default' => '0',
        ]);

        $this->addOption('orcidApiEnvironment', 'FieldOptions', [
            'type' => 'radio',
            'label' => __('plugins.themes.ajlii.option.orcidApiEnvironment.label'),
            'options' => [
                [
                    'value' => 'production',
                    'label' => __('plugins.themes.ajlii.option.orcidApiEnvironment.production'),
                ],
                [
                    'value' => 'sandbox',
                    'label' => __('plugins.themes.ajlii.option.orcidApiEnvironment.sandbox'),
                ],
            ],
            'default' => 'production',
        ]);

        $this->addOption('orcidClientId', 'FieldText', [
            'label' => __('plugins.themes.ajlii.option.orcidClientId.label'),
            'description' => __('plugins.themes.ajlii.option.orcidClientId.description'),
            'default' => '',
        ]);

        $this->addOption('orcidRedirectUri', 'FieldText', [
            'label' => __('plugins.themes.ajlii.option.orcidRedirectUri.label'),
            'description' => __('plugins.themes.ajlii.option.orcidRedirectUri.description'),
            'default' => '',
        ]);

        $this->addOption('orcidScope', 'FieldText', [
            'label' => __('plugins.themes.ajlii.option.orcidScope.label'),
            'description' => __('plugins.themes.ajlii.option.orcidScope.description'),
            'default' => '/authenticate',
        ]);

        $this->addOption('heroSliderEnabled', 'FieldOptions', [
            'type' => 'radio',
            'label' => __('plugins.themes.ajlii.option.heroSliderEnabled.label'),
            'options' => [
                [
                    'value' => '1',
                    'label' => __('plugins.themes.ajlii.option.heroSliderEnabled.enabled'),
                ],
                [
                    'value' => '0',
                    'label' => __('plugins.themes.ajlii.option.heroSliderEnabled.disabled'),
                ],
            ],
            'default' => '1',
        ]);

        $this->addOption('heroSliderAutoplay', 'FieldOptions', [
            'type' => 'radio',
            'label' => __('plugins.themes.ajlii.option.heroSliderAutoplay.label'),
            'options' => [
                [
                    'value' => '1',
                    'label' => __('plugins.themes.ajlii.option.heroSliderAutoplay.enabled'),
                ],
                [
                    'value' => '0',
                    'label' => __('plugins.themes.ajlii.option.heroSliderAutoplay.disabled'),
                ],
            ],
            'default' => '1',
        ]);

        $this->addOption('pdfViewerEnabled', 'FieldOptions', [
            'type' => 'radio',
            'label' => 'AJLII PDF viewer',
            'description' => 'Turn off to use the PDF.js plugin default viewer without AJLII viewer chrome.',
            'options' => [
                [
                    'value' => '1',
                    'label' => 'On',
                ],
                [
                    'value' => '0',
                    'label' => 'Off',
                ],
            ],
            'default' => '1',
        ]);

        $this->addOption('journalHeaderStyle', 'FieldOptions', [
            'type' => 'radio',
            'label' => 'Journal header layout',
            'description' => 'Choose the current AJLII heading or a cover-style masthead using the journal thumbnail and optional metrics.',
            'options' => [
                [
                    'value' => 'current',
                    'label' => 'Current AJLII heading',
                ],
                [
                    'value' => 'cover',
                    'label' => 'Cover and journal metrics',
                ],
            ],
            'default' => 'current',
        ]);

        $this->addOption('journalMastheadCiteScore', 'FieldText', [
            'label' => 'Journal CiteScore',
            'description' => 'Optional verified value shown in the cover-style masthead. Leave blank if not currently indexed or verified.',
            'default' => '',
        ]);

        $this->addOption('journalMastheadImpactFactor', 'FieldText', [
            'label' => 'Journal Impact Factor',
            'description' => 'Optional verified value shown in the cover-style masthead. Leave blank if not currently indexed or verified.',
            'default' => '',
        ]);

        $defaultEditorialPolicies = <<<'POLICIES'
<h2>Editorial and publication policies</h2>
<p>AJLII is a peer-reviewed, gold open-access journal published by the Consortium of Uganda University Libraries. These policies describe the journal's editorial standards and apply to authors, editors and reviewers.</p>
<h3>Editorial scope and independence</h3>
<p>Editors assess submissions against the journal's published aims and scope, scholarly contribution and research integrity. Editorial decisions are based on the quality and relevance of the work, not on commercial interests, author identity or ability to pay publication charges. Editors must declare conflicts of interest and recuse themselves when necessary.</p>
<h3>Peer review</h3>
<p>Research articles undergo double-anonymous peer review by qualified subject and methodological specialists. Editors screen submissions before review, select reviewers with relevant expertise, protect confidential materials and make the final publication decision. Reviewers must provide objective, evidence-based feedback and disclose any conflict of interest.</p>
<h3>Publication ethics and research integrity</h3>
<p>Authors must submit original work, credit sources, disclose funding and competing interests, and obtain permissions for reused material. The journal investigates credible allegations of plagiarism, duplicate publication, data fabrication or falsification, authorship disputes and other misconduct fairly and confidentially, using recognised publication-ethics guidance where appropriate.</p>
<h3>Authorship and contributor responsibility</h3>
<p>All listed authors must have made a substantial contribution, approve the submitted and published versions, and accept responsibility for the integrity of the work. The corresponding author confirms that all contributors agree to submission. Requests to change authorship after submission require written agreement from all affected authors and editorial approval.</p>
<h3>Competing interests and funding</h3>
<p>Authors must disclose financial and non-financial interests, funding sources and the funder's role. Editors and reviewers must disclose relevant interests and withdraw from handling a submission when impartiality could reasonably be questioned.</p>
<h3>Research involving people or sensitive data</h3>
<p>Authors must report applicable ethics approval, informed consent and safeguards for participant privacy. Identifiable information must not be published without appropriate permission. Editors may request supporting documentation when needed to assess ethical compliance.</p>
<h3>Generative AI and assisted technologies</h3>
<p>Authors must disclose material use of generative AI or AI-assisted tools in manuscript preparation or research, describe the tool's role, and verify all generated material. AI tools cannot be listed as authors; human authors remain responsible for accuracy, originality, attribution and integrity. Editors and reviewers must protect confidential submissions and must not enter them into external AI services without authorisation.</p>
<h3>Complaints and appeals</h3>
<p>Authors may appeal an editorial decision or raise a concern by writing to the editorial office with the article details and supporting reasons. A suitably independent editor or publisher representative reviews the matter. Appeals do not guarantee a change of decision and do not bypass peer review. Complaints about editorial conduct are handled confidentially and without retaliation.</p>
<h3>Corrections, retractions and expressions of concern</h3>
<p>When a published article contains a material error or integrity concern, the journal assesses the evidence and may publish a correction, expression of concern or retraction. Notices identify the affected work, explain the reason and remain linked to the article record. Retractions are reserved for serious problems that invalidate findings or undermine the integrity of the publication record.</p>
<h3>Open access, copyright and publication charges</h3>
<p>AJLII provides immediate open access to its published content under the Creative Commons Attribution 4.0 International licence. The current article processing charge is USD 25. Fee-waiver arrangements for CUUL conference presenters are described in the journal's author guidance. Payment or waiver decisions do not affect editorial assessment.</p>
<h3>Publication schedule and digital preservation</h3>
<p>AJLII publishes two issues each year, scheduled for June and December. The journal will communicate material schedule changes to readers. The publisher should keep the journal's digital-preservation and archiving arrangements current in its public journal information and only name services that are actively configured.</p>
<h3>Research data and transparency</h3>
<p>Authors should include a data-availability statement and cite any repository or supporting materials where applicable. Shared data must respect consent, confidentiality, licensing and legal restrictions. Editors may request clarification when data availability is necessary to assess the reported research.</p>
POLICIES;

        $this->addOption('editorialPolicies', 'FieldRichTextarea', [
            'label' => 'Editorial and publication policies',
            'description' => "Editable, multilingual policy draft displayed on the public About page. Review it against the journal's actual procedures, charges and preservation services before publication.",
            'isMultilingual' => true,
            'default' => ['en_US' => $defaultEditorialPolicies],
            'toolbar' => 'formatselect | bold italic | bullist numlist | link',
        ]);

        for ($slideIndex = 1; $slideIndex <= 5; $slideIndex++) {
            foreach ([
                'ImageUrl' => __('plugins.themes.ajlii.option.heroSlideImageUrl.description'),
                'Title' => __('plugins.themes.ajlii.option.heroSlideTitle.description'),
                'Description' => __('plugins.themes.ajlii.option.heroSlideDescription.description'),
                'Url' => __('plugins.themes.ajlii.option.heroSlideUrl.description'),
                'Label' => __('plugins.themes.ajlii.option.heroSlideLabel.description'),
            ] as $fieldName => $description) {
                $this->addOption('heroSlide' . $slideIndex . $fieldName, 'FieldText', [
                    'label' => __('plugins.themes.ajlii.option.heroSlide.label', ['number' => $slideIndex]) . ' ' . __('plugins.themes.ajlii.option.heroSlide' . $fieldName . '.label'),
                    'description' => $description,
                    'default' => '',
                ]);
            }
        }

        for ($cardIndex = 1; $cardIndex <= 4; $cardIndex++) {
            foreach ([
                'ImageUrl' => __('plugins.themes.ajlii.option.homeFeatureImageUrl.description'),
                'Title' => __('plugins.themes.ajlii.option.homeFeatureTitle.description'),
                'Description' => __('plugins.themes.ajlii.option.homeFeatureDescription.description'),
                'Url' => __('plugins.themes.ajlii.option.homeFeatureUrl.description'),
                'Label' => __('plugins.themes.ajlii.option.homeFeatureLabel.description'),
            ] as $fieldName => $description) {
                $this->addOption('homeFeature' . $cardIndex . $fieldName, 'FieldText', [
                    'label' => __('plugins.themes.ajlii.option.homeFeature.label', ['number' => $cardIndex]) . ' ' . __('plugins.themes.ajlii.option.homeFeature' . $fieldName . '.label'),
                    'description' => $description,
                    'default' => '',
                ]);
            }
        }

        foreach ([
            'authorityWebsiteUrl',
            'authorityOrcidUrl',
            'authorityDoajUrl',
            'authorityCrossrefUrl',
            'authorityGoogleScholarUrl',
            'authorityLinkedInUrl',
            'authorityYouTubeUrl',
            'authorityRepositoryUrl',
        ] as $authorityUrlOption) {
            $this->addOption($authorityUrlOption, 'FieldText', [
                'label' => __('plugins.themes.ajlii.option.' . $authorityUrlOption . '.label'),
                'description' => __('plugins.themes.ajlii.option.authorityUrl.description'),
                'default' => '',
            ]);
        }

        // Update colour based on theme option
        $additionalLessVariables = [];
        $baseColour = $this->getOption('baseColour');
        if (!preg_match('/^#[0-9a-fA-F]{1,6}$/', (string) $baseColour)) $baseColour = '#38BDF8'; // pkp/pkp-lib#11974
        if ($baseColour !== '#38BDF8') {
            $additionalLessVariables[] = '@primary:' . $baseColour . ';';
            $additionalLessVariables[] = '
				@primary-light: desaturate(lighten(@primary, 41%), 15%);
				@primary-text: darken(@primary, 15%);
				@primary-link: darken(@primary, 50%);
			';
        }

        // Update contrast colour based on primary colour
        $checkMarkColour = 'FFF';
        if ($this->isColourDark($baseColour)) {
            $checkMarkColour = 'FFF';
            $additionalLessVariables[] = '
				@contrast: rgba(255, 255, 255, 0.95);
				@primary-text: lighten(@primary, 15%);
				@primary-link: lighten(@primary, 50%);
				@btn-border-colour: @primary;
			';
        }

        /**
         * Change the check mark image colour for better contrast,
         * the URL is from bootstrap5/scss/_variables.scss => $form-check-input-checked-bg-image
         */
        $checkImageUrl = 'data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"> ' .
            '<path fill="none" stroke="#' . $checkMarkColour . '" stroke-linecap="round" stroke-linejoin="round" ' .
            'stroke-width="3" d="M6 10l3 3l6-6"/></svg>';

        $additionalLessVariables[] = '
			@check-image-url: url(\'' . str_replace(['<', '>', '#'], ['%3c', '%3e', '%23'], $checkImageUrl) . '\');
		';

        $this->addScript('app-js', 'libs/app.min.js');
        $this->addScript('production-js', 'libs/ajlii-production.js');

        // Load static production stylesheets and script.
        $this->addStyle('app-css', 'libs/app.min.css');
        $this->addStyle('production-css', 'styles/ajlii-production.css');

        // Styles for HTML galleys
        $this->addStyle('htmlFont', 'styles/htmlGalley.less', ['contexts' => 'htmlGalley']);
        $this->addStyle('htmlGalley', 'templates/plugins/generic/htmlArticleGalley/css/default.css', ['contexts' => 'htmlGalley']);

        // Styles for right to left scripts
        $locale = Locale::getLocale();
        if (Locale::getMetadata($locale)->isRightToLeft()) {
            $this->addStyle('rtl', 'styles/rtl.less');
        }

        // Add navigation menu areas for this theme
        $this->addMenuArea(['primary', 'user']);

        // Get extra data for templates
        HookRegistry::add('TemplateManager::display', [$this, 'loadTemplateData']);
    }

    /** @see ThemePlugin::saveOption */
    public function saveOption($name, $value, $contextId = null) {
        // Validate the base colour setting value.
        if ($name == 'baseColour' && !preg_match('/^#[0-9a-fA-F]{1,6}$/', $value)) $value = null; // pkp/pkp-lib#11974
        if (($name == 'aiProxyUrl' || $name == 'citationMonitorUrl' || $name == 'orcidRedirectUri' || preg_match('/^authority.*Url$/', $name)) && $value && !preg_match('/^https?:\/\//i', $value)) $value = null;
        if (preg_match('/^(heroSlide|homeFeature)\d+(ImageUrl|Url)$/', $name) && $value && !preg_match('/^(https?:\/\/|\/)[^\s"\'<>]+$/i', $value)) $value = null;
        if (preg_match('/^countryMap(Authors|Readership|JournalReach)Url$/', $name) && $value && !preg_match('/^(https:\/\/|\/(?!\/))[^\s"\'<>]+$/i', $value)) $value = null;
        if (preg_match('/^countryMap(Authors|Readership|JournalReach)Source$/', $name, $matches)) {
            $allowedSources = $matches[1] === 'Readership' ? ['api', 'json', 'csv', 'geolite'] : ['api', 'json', 'csv'];
            if (!in_array($value, $allowedSources, true)) $value = null;
        }
        if ($name == 'orcidClientId' && $value && !preg_match('/^[A-Za-z0-9._:-]+$/', $value)) $value = null;
        if ($name == 'orcidScope' && $value && !preg_match('/^[A-Za-z0-9_\/ .:-]+$/', $value)) $value = '/authenticate';
        parent::saveOption($name, $value, $contextId);
    }

    private function addCountryMapOptions(): void
    {
        $this->addOption('countryMapEnabled', 'FieldOptions', [
            'type' => 'radio',
            'label' => __('plugins.themes.ajlii.map.option.enabled.label'),
            'options' => [
                ['value' => '1', 'label' => __('plugins.themes.ajlii.map.option.enabled.yes')],
                ['value' => '0', 'label' => __('plugins.themes.ajlii.map.option.enabled.no')],
            ],
            'default' => '1',
        ]);

        foreach ([
            'Authors' => 'authors',
            'Readership' => 'readership',
            'JournalReach' => 'journalReach',
        ] as $optionName => $metric) {
            $sourceOptions = [
                ['value' => 'api', 'label' => __('plugins.themes.ajlii.map.source.api')],
                ['value' => 'json', 'label' => __('plugins.themes.ajlii.map.source.json')],
                ['value' => 'csv', 'label' => __('plugins.themes.ajlii.map.source.csv')],
            ];
            if ($optionName === 'Readership') {
                $sourceOptions[] = [
                    'value' => 'geolite',
                    'label' => __('plugins.themes.ajlii.map.source.geolite'),
                ];
            }

            $this->addOption('countryMap' . $optionName . 'Source', 'FieldOptions', [
                'type' => 'select',
                'label' => __('plugins.themes.ajlii.map.option.' . $metric . 'Source.label'),
                'options' => $sourceOptions,
                'default' => 'json',
            ]);
            $this->addOption('countryMap' . $optionName . 'Url', 'FieldText', [
                'label' => __('plugins.themes.ajlii.map.option.' . $metric . 'Url.label'),
                'description' => __('plugins.themes.ajlii.map.option.sourceUrl.description'),
                'default' => '',
            ]);
        }
    }

    /**
     * Get the display name of this theme
     */
    public function getDisplayName(): string
    {
        return __('plugins.themes.ajlii.name');
    }

    /**
     * Get the description of this plugin
     */
    public function getDescription(): string
    {
        return __('plugins.themes.ajlii.description');
    }

    /**
     * Load custom data for templates
     *
     * @param string $hookName
     * @param array $args [
     *      @option TemplateManager
     *      @option string Template file requested
     *      @option string
     *      @option string
     *      @option string output HTML
     * ]
     */
    public function loadTemplateData($hookName, $args)
    {
        $templateMgr = $args[0];
        $request = Application::get()->getRequest();
        $context = $request->getContext();

        if (!defined('SESSION_DISABLE_INIT')) {
            // Get possible locales
            if ($context) {
                $locales = $context->getSupportedLocaleNames();
            } else {
                $locales = $request->getSite()->getSupportedLocaleNames();
            }

            // Load login form
            $loginUrl = $request->url(null, 'login', 'signIn');
            if (Config::getVar('security', 'force_login_ssl')) {
                $loginUrl = preg_replace('/^http:/u', 'https:', $loginUrl);
            }

            $authorityLinks = [];
            foreach ([
                'authorityWebsiteUrl' => __('plugins.themes.ajlii.authority.website'),
                'authorityOrcidUrl' => __('plugins.themes.ajlii.authority.orcid'),
                'authorityDoajUrl' => __('plugins.themes.ajlii.authority.doaj'),
                'authorityCrossrefUrl' => __('plugins.themes.ajlii.authority.crossref'),
                'authorityGoogleScholarUrl' => __('plugins.themes.ajlii.authority.googleScholar'),
                'authorityLinkedInUrl' => __('plugins.themes.ajlii.authority.linkedIn'),
                'authorityYouTubeUrl' => __('plugins.themes.ajlii.authority.youtube'),
                'authorityRepositoryUrl' => __('plugins.themes.ajlii.authority.repository'),
            ] as $optionName => $label) {
                $url = $this->getOption($optionName);
                if ($url) {
                    $authorityLinks[] = [
                        'label' => $label,
                        'url' => $url,
                    ];
                }
            }

            $issns = [];
            if ($context) {
                foreach (['onlineIssn', 'printIssn'] as $issnSetting) {
                    $issn = trim((string) $context->getSetting($issnSetting));
                    if ($issn !== '') {
                        $issns[$issn] = $issn;
                    }
                }
            }

            $countryMapSources = [];
            foreach ([
                'authors' => 'Authors',
                'readership' => 'Readership',
                'journalReach' => 'JournalReach',
            ] as $metric => $optionName) {
                $countryMapSources[$metric] = [
                    'format' => $this->getOption('countryMap' . $optionName . 'Source') ?: 'json',
                    'url' => trim((string) $this->getOption('countryMap' . $optionName . 'Url')),
                ];
            }

            $templateMgr->assign([
                'languageToggleLocales' => $locales,
                'loginUrl' => $loginUrl,
                'brandImage' => 'templates/images/ojs_brand_white.png',
                'ajliiHomepageSliderEnabled' => $this->getOption('heroSliderEnabled') !== '0',
                'ajliiHomepageSliderAutoplay' => $this->getOption('heroSliderAutoplay') !== '0',
                'ajliiHomepageSliderSlides' => $this->getHeroSliderSlides(),
                'ajliiPdfViewerEnabled' => $this->getOption('pdfViewerEnabled') !== '0',
                'ajliiJournalHeaderStyle' => $this->getOption('journalHeaderStyle') === 'cover' ? 'cover' : 'current',
                'ajliiJournalMastheadCiteScore' => trim((string) $this->getOption('journalMastheadCiteScore')),
                'ajliiJournalMastheadImpactFactor' => trim((string) $this->getOption('journalMastheadImpactFactor')),
                'ajliiHomepageFeatureCards' => $this->getHomeFeatureCards($request),
                'ajliiCountryMapEnabled' => $this->getOption('countryMapEnabled') !== '0',
                'ajliiCountryMapSources' => $countryMapSources,
                'ajliiEditorialPolicies' => $this->getLocalizedOption('editorialPolicies', Locale::getLocale())
                    ?: $this->getLocalizedOption('editorialPolicies', 'en_US')
                    ?: '',
                'ajliiIssns' => array_values($issns),
                'ajliiAiProvider' => $this->getOption('aiProvider') ?: 'openai',
                'ajliiAiModel' => $this->getOption('aiModel') ?: '',
                'ajliiAiProxyUrl' => $this->getOption('aiProxyUrl') ?: '',
                'ajliiCitationMonitorUrl' => $this->getOption('citationMonitorUrl') ?: '',
                'ajliiOrcidRegistrationEnabled' => $this->getOption('orcidRegistrationEnabled') === '1',
                'ajliiOrcidAuthUrl' => $this->getOrcidAuthorizeUrl($request),
                'ajliiOrcidAboutUrl' => $request->url(null, 'orcidapi', 'about'),
                'ajliiAuthorityLinks' => $authorityLinks,
            ]);
        }
    }

    private function getOrcidAuthorizeUrl($request): string
    {
        if ($this->getOption('orcidRegistrationEnabled') !== '1') {
            return '';
        }

        $clientId = trim((string) $this->getOption('orcidClientId'));
        if (!$clientId) {
            return '';
        }

        $environment = $this->getOption('orcidApiEnvironment') === 'sandbox' ? 'sandbox' : 'production';
        $baseUrl = $environment === 'sandbox' ? 'https://sandbox.orcid.org/oauth/authorize' : 'https://orcid.org/oauth/authorize';
        $redirectUri = trim((string) $this->getOption('orcidRedirectUri')) ?: $request->url(null, 'orcidapi', 'orcidAuthorize');
        $scope = trim((string) $this->getOption('orcidScope')) ?: '/authenticate';

        return $baseUrl . '?' . http_build_query([
            'client_id' => $clientId,
            'response_type' => 'code',
            'scope' => $scope,
            'redirect_uri' => $redirectUri,
        ], '', '&', PHP_QUERY_RFC3986);
    }

    private function getHeroSliderSlides(): array
    {
        $slides = [];
        for ($slideIndex = 1; $slideIndex <= 5; $slideIndex++) {
            $title = trim((string) $this->getOption('heroSlide' . $slideIndex . 'Title'));
            $imageUrl = trim((string) $this->getOption('heroSlide' . $slideIndex . 'ImageUrl'));
            $description = trim((string) $this->getOption('heroSlide' . $slideIndex . 'Description'));
            $url = trim((string) $this->getOption('heroSlide' . $slideIndex . 'Url'));
            $label = trim((string) $this->getOption('heroSlide' . $slideIndex . 'Label'));

            if (!$title && !$imageUrl && !$description) {
                continue;
            }

            $slides[] = [
                'title' => $title,
                'imageUrl' => $imageUrl,
                'description' => $description,
                'url' => $url,
                'label' => $label ?: __('plugins.themes.ajlii.slider.readMore'),
                'type' => __('plugins.themes.ajlii.slider.managed'),
            ];
        }

        return $slides;
    }

    private function getHomeFeatureCards($request): array
    {
        $defaults = [
            [
                'title' => __('plugins.themes.ajlii.homeLinks.publishDealsTitle'),
                'description' => __('plugins.themes.ajlii.homeLinks.publishDealsText'),
                'url' => $request->url(null, 'about', 'submissions'),
                'label' => __('plugins.themes.ajlii.homeLinks.publishDealsLink'),
                'visualClass' => 'ajlii-home-link-visual-open',
            ],
            [
                'title' => __('plugins.themes.ajlii.homeLinks.editorsTitle'),
                'description' => __('plugins.themes.ajlii.homeLinks.editorsText'),
                'url' => $request->url(null, 'about', 'editorialMasthead'),
                'label' => __('plugins.themes.ajlii.homeLinks.editorsLink'),
                'visualClass' => 'ajlii-home-link-visual-editors',
            ],
            [
                'title' => __('plugins.themes.ajlii.homeLinks.aboutTitle'),
                'description' => __('plugins.themes.ajlii.homeLinks.aboutText'),
                'url' => $request->url(null, 'about'),
                'label' => __('plugins.themes.ajlii.homeLinks.aboutLink'),
                'visualClass' => 'ajlii-home-link-visual-about',
            ],
            [
                'title' => __('plugins.themes.ajlii.homeLinks.whyPublishTitle'),
                'description' => __('plugins.themes.ajlii.homeLinks.whyPublishText'),
                'url' => $request->url(null, 'about', 'submissions'),
                'label' => __('plugins.themes.ajlii.homeLinks.whyPublishLink'),
                'visualClass' => 'ajlii-home-link-visual-submit',
            ],
        ];

        $cards = [];
        for ($cardIndex = 1; $cardIndex <= 4; $cardIndex++) {
            $default = $defaults[$cardIndex - 1];
            $title = trim((string) $this->getOption('homeFeature' . $cardIndex . 'Title'));
            $imageUrl = trim((string) $this->getOption('homeFeature' . $cardIndex . 'ImageUrl'));
            $description = trim((string) $this->getOption('homeFeature' . $cardIndex . 'Description'));
            $url = trim((string) $this->getOption('homeFeature' . $cardIndex . 'Url'));
            $label = trim((string) $this->getOption('homeFeature' . $cardIndex . 'Label'));

            $cards[] = [
                'title' => $title ?: $default['title'],
                'imageUrl' => $imageUrl,
                'description' => $description ?: $default['description'],
                'url' => $url ?: $default['url'],
                'label' => $label ?: $default['label'],
                'visualClass' => $default['visualClass'],
            ];
        }

        return $cards;
    }
}
