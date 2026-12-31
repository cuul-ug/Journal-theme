<?php

/**
 * @file plugins/themes/ajlii/AfricanJournalThemePlugin.inc.php
 *
 * Copyright (c) 2014-2026 Simon Fraser University
 * Copyright (c) 2003-2026 John Willinsky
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
    private string $defaultEditorialPolicies = '';
    private string $defaultSubmissionGuidelines = '';
    private string $defaultUpdatePolicy = '';

    public function register($category, $path, $mainContextId = null)
    {
        $success = parent::register($category, $path, $mainContextId);
        if ($success && $this->getEnabled()) {
            HookRegistry::add('LoadHandler', [$this, 'setPageHandler']);
        }
        return $success;
    }

    public function setPageHandler($hookName, $args)
    {
        $page = &$args[0];
        $handler = &$args[3];
        if (!$this->getEnabled()) {
            return false;
        }

        if ($page === 'statistics') {
            require_once __DIR__ . '/StatisticsHandler.inc.php';
            $handler = new AJLIIStatisticsHandler($this);
            return true;
        }

        if ($page === 'updatePolicy') {
            require_once __DIR__ . '/UpdatePolicyHandler.inc.php';
            $handler = new AJLIIUpdatePolicyHandler($this);
            return true;
        }

        return false;
    }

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

        $this->addOption('altmetricEndpoint', 'FieldText', [
            'label' => __('plugins.themes.ajlii.option.altmetricEndpoint.label'),
            'description' => __('plugins.themes.ajlii.option.altmetricEndpoint.description'),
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
            'description' => __('plugins.themes.ajlii.option.heroSliderEnabled.description'),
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

        $this->addOption('aiDiscoveryEnabled', 'FieldOptions', [
            'type' => 'radio',
            'label' => __('plugins.themes.ajlii.option.aiDiscoveryEnabled.label'),
            'description' => __('plugins.themes.ajlii.option.aiDiscoveryEnabled.description'),
            'options' => [
                [
                    'value' => '1',
                    'label' => __('plugins.themes.ajlii.option.aiDiscoveryEnabled.enabled'),
                ],
                [
                    'value' => '0',
                    'label' => __('plugins.themes.ajlii.option.aiDiscoveryEnabled.disabled'),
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
<h2>AJLII journal policies and information</h2>
<p>These policies describe the editorial and publication framework for the African Journal of Library and Information Innovations (AJLII). Authors, editors and reviewers should follow the relevant OJS instructions and use the journal's official contact channels for questions.</p>
<h3>About AJLII</h3>
<p>The African Journal of Library and Information Innovations (AJLII) is published by the Consortium of Uganda University Libraries (CUUL). The journal provides a scholarly forum for research, practice and innovation in library and information services, information science and related fields, with attention to African contexts and knowledge systems.</p>
<h3>Aims and scope</h3>
<p>AJLII considers original research, reviews and practice-focused scholarship relevant to libraries, archives, information services, scholarly communication, digital inclusion, information technology, knowledge organisation and related areas. Authors should explain the contribution and relevance of their work, use appropriate methods and cite sources accurately. Article types and any specific submission requirements are shown in the journal's OJS submission instructions.</p>
<h3>Editorial governance</h3>
<p>The editor and editorial board oversee the journal's scope, peer review and publication decisions. Editorial responsibilities, affiliations and any appointment terms should be kept current in the OJS Editorial Masthead. Editors must declare conflicts and recuse themselves where impartiality could reasonably be questioned. The publisher and sponsor do not direct decisions on individual manuscripts.</p>
<h3>Step-by-step workflow for editors</h3>
<ol><li><strong>Receive and screen:</strong> review new manuscripts in the unassigned OJS queue for scope, completeness, presentation, length requirements and ethical or attribution concerns.</li><li><strong>Assign or decline:</strong> desk-reject submissions that are out of scope or do not meet essential requirements, giving the author a clear reason. Otherwise, assign an editor or section editor and move the submission to Review.</li><li><strong>Select reviewers:</strong> invite qualified, independent reviewers with relevant expertise. Check for conflicts and prepare files for double-anonymous review where feasible.</li><li><strong>Monitor review:</strong> track invitations, reports and revision rounds in OJS. Send appropriate reminders and protect reviewer and author confidentiality.</li><li><strong>Make a decision:</strong> consider the evidence and reviewer advice, then record and explain the editorial decision in OJS. If revisions are requested, state the requested changes and a reasonable due date; obtain another review when needed.</li><li><strong>Copyedit:</strong> after acceptance, arrange copyediting for grammar, clarity, structure and the journal's citation style without changing the authors' meaning. Give authors an opportunity to review material changes.</li><li><strong>Prepare and publish:</strong> coordinate layout, galley creation and proofreading. After final approval, verify the metadata and issue assignment; assign or confirm a DOI when DOI registration is enabled, then publish the article.</li></ol>
<h3>Peer review</h3>
<p>Research submissions are assessed by editors and, where appropriate, independent subject and methodological reviewers. AJLII uses double-anonymous review where submissions can be anonymised; the editor explains any exception to the author. Reviewers provide evidence-based feedback, protect confidential material, disclose conflicts and do not use unpublished work for personal advantage. Editors make the final decision. Review duration varies with reviewer availability and the work required; no fixed decision time is guaranteed.</p>
<h3>Reviewer guidelines</h3>
<p>Reviewers should assess originality, relevance, methods, evidence, clarity, ethical safeguards and the validity of conclusions. Comments should be constructive, specific and respectful. Reviewers should identify relevant uncited work without requesting inappropriate citations, report suspected integrity concerns confidentially to the editor, and decline assignments outside their expertise or affected by a conflict of interest. Reviewers must not upload confidential submissions to external services, including generative AI tools, without explicit authorisation.</p>
<h3>Step-by-step guide for reviewers</h3>
<ol><li><strong>Respond to the invitation:</strong> accept only when the subject fits your expertise and you can complete the review in the requested period. Disclose any conflict or decline promptly through OJS.</li><li><strong>Read the submission securely:</strong> use the files and review criteria provided in OJS. Keep the manuscript and all related information confidential; do not share it or upload it to an external service.</li><li><strong>Assess the work:</strong> consider originality, relevance, methods, evidence, ethics, clarity and whether the conclusions follow from the results. Explain concerns with specific, respectful evidence.</li><li><strong>Write useful feedback:</strong> separate comments intended for the author from confidential notes to the editor. Do not include personal attacks, demand irrelevant citations or reveal your identity in an anonymous review.</li><li><strong>Submit your recommendation:</strong> choose the recommendation that best matches the review form, complete all required fields and submit the report in OJS. The editor, not the reviewer, makes the final decision.</li></ol>
<h3>Author guidelines</h3>
<p>Submissions must be relevant to AJLII, original, clearly written and prepared according to the current OJS author instructions. Authors are responsible for accurate citations, permissions, ethics statements, funding and competing-interest disclosures, and a data-availability statement where applicable. The corresponding author must ensure that all contributors approve the submission and the author list. File formats, length limits and reference style should be stated in the current submission instructions.</p>
<h3>Step-by-step guide for authors</h3>
<ol><li><strong>Create an account:</strong> register on the journal's OJS site and complete the required name, affiliation, email and country fields. Link an ORCID iD if you have one and the journal's OJS configuration offers that option.</li><li><strong>Start a submission:</strong> sign in, choose <em>New Submission</em> and select the closest available journal section. Review each submission-checklist item, add any relevant note for the editor, read the privacy statement and continue.</li><li><strong>Upload files:</strong> select the correct file component for the manuscript, figures, datasets and supplementary materials. Follow the file-format instructions displayed by the journal. Review file names and details, complete the upload step and confirm that all expected files appear in the submission.</li><li><strong>Enter metadata:</strong> provide the title and subtitle, abstract in the requested format, all contributors and affiliations, the corresponding-author details, and keywords. Check spelling and author order carefully because this information is used for publication and indexing.</li><li><strong>Review and submit:</strong> check the uploaded files, metadata and declarations, then use <em>Finish Submission</em> and confirm the final prompt. A submission is complete only after OJS confirms it in your dashboard.</li><li><strong>Track the submission:</strong> monitor its stage and messages in the author dashboard. OJS sends notifications for important updates when email delivery is configured; also check the dashboard for editor requests.</li><li><strong>Submit revisions:</strong> when invited to revise, upload a new version in the current review round rather than overwriting the original file. Include a point-by-point response to reviewers, address each editorial request and complete the revision in OJS by the date given.</li></ol>
<h3>Submission checklist</h3>
<ul><li>The work is within the journal's scope and is not under consideration elsewhere, except where the editor has agreed otherwise.</li><li>All authors approve the submitted version and author order.</li><li>Identifying details are removed from files prepared for anonymous review where required.</li><li>Permissions, ethics approval, consent, funding, conflicts and data-availability information are supplied when relevant.</li><li>References and reused material are properly attributed and licensed.</li></ul>
<h3>Publication ethics and malpractice</h3>
<p>AJLII expects honest reporting, proper attribution, transparent methods and responsible authorship. The journal assesses credible concerns about plagiarism, duplicate publication, fabricated or falsified data, undisclosed conflicts, inappropriate authorship and other misconduct fairly and confidentially. Editors may request original data or supporting records, contact institutions where warranted, and issue a correction, expression of concern or retraction when the evidence supports it.</p>
<h3>Authorship and contributor roles</h3>
<p>Authorship is reserved for people who made a substantial scholarly contribution, approved the final work and accept responsibility for their contribution. Other contributions should be acknowledged with permission. The corresponding author confirms agreement from all authors. After submission, author-list changes require a reason and written agreement from all affected authors and editorial approval. Generative AI systems cannot be authors.</p>
<h3>Conflicts of interest and funding</h3>
<p>Authors must declare financial and non-financial interests that could influence, or appear to influence, the work and identify funding sources and the funder's role. Editors and reviewers must disclose relevant interests and withdraw from a decision when independence may be compromised. AJLII records and publishes disclosures with the article where appropriate.</p>
<h3>Research ethics and data</h3>
<p>Authors must report relevant ethics committee approval, informed consent and safeguards for people, communities and sensitive information. Identifiable information must not be published without appropriate permission. Data and materials should be shared where lawful and ethical, with restrictions explained. Editors may request ethics documentation or supporting data when needed to assess the research.</p>
<h3>Plagiarism and similarity screening</h3>
<p>Submissions may be screened for textual similarity and attribution concerns. A similarity score is a prompt for editorial assessment, not by itself proof of misconduct. Editors review context, sources and author responses before deciding whether further action is warranted.</p>
<h3>Generative AI and assisted technologies</h3>
<p>Authors must disclose material use of generative AI or AI-assisted tools in research or manuscript preparation, describe the tool's role and verify all output. Human authors remain responsible for accuracy, originality, citations and integrity. Editors and reviewers must protect confidential submissions and must not place them in external AI services without authorisation. AI-generated content must not be presented as a source or evidence without appropriate verification and disclosure.</p>
<h3>Corrections, retractions and withdrawals</h3>
<p>Before publication, authors may request withdrawal through the editorial office with reasons and co-author agreement. After publication, AJLII assesses material errors and integrity concerns and may publish a correction, expression of concern or retraction. Notices identify the affected article, explain the action and remain linked to the publication record. Retraction is used when serious problems undermine the reliability or integrity of the work.</p>
<h3>Misconduct allegations</h3>
<p>Anyone may raise a specific, evidence-based concern with the editorial office. The journal acknowledges and assesses allegations confidentially, gives affected authors a fair opportunity to respond, and seeks independent or institutional input where appropriate. The journal avoids prejudging unresolved claims and records the outcome and any action taken.</p>
<h3>Complaints and appeals</h3>
<p>Authors may appeal a decision by providing the manuscript details, decision date and specific grounds through the journal's OJS contact channels. Complaints about editorial conduct should be directed to the publisher contact listed by the journal. A person not involved in the original decision reviews the matter where possible. An appeal does not guarantee a changed decision or bypass peer review, and retaliation for good-faith complaints is not acceptable.</p>
<h3>Open access</h3>
<p>AJLII provides immediate open access to published articles. The licence and reuse conditions displayed on each article record govern permitted reuse.</p>
<h3>Copyright and licensing</h3>
<p>Authors retain or transfer rights according to the agreement presented by the journal at submission. The applicable Creative Commons licence and copyright holder must be stated on each published work. Do not apply a licence retroactively or claim a licence that differs from the article record.</p>
<h3>Self-archiving</h3>
<p>Authors may share the versions and materials permitted by the licence and publishing agreement displayed for their article. Authors must follow any attribution and embargo terms in that agreement. Contact the journal if the applicable terms are unclear.</p>
<h3>Article processing charges and waivers</h3>
<p>AJLII lists an article processing charge of USD 25. Eligible CUUL conference presenters may request a waiver through the journal. Contact the editorial office for current payment and waiver instructions. Ability to pay or waiver status does not influence editorial assessment.</p>
<h3>Digital preservation</h3>
<p>CUUL is responsible for documenting and reviewing a preservation and backup plan for the journal's published record. This policy does not claim a named preservation network or fixed backup schedule; the publisher will publish those details when they are verified.</p>
<h3>Privacy</h3>
<p>OJS processes account and submission information to operate the journal. Optional theme features may send article title, abstract, visible text, page URL and a question to the institution-configured AI proxy when a visitor actively uses the assistant. If enabled and accepted under the site's performance-cookie choice, the citation-monitor endpoint receives page URL, title, referrer, source, browser user-agent and timestamp. The journal must disclose the proxy and monitor operators, retention, international transfers and contact for privacy requests in its approved privacy notice. Cookie choices can be changed through the consent control.</p>
<h3>Advertising and sponsorship</h3>
<p>Any advertising or sponsorship carried by AJLII must be clearly labelled and kept separate from editorial decisions. Sponsors do not control peer review, editorial decisions or publication content.</p>
<h3>Indexing and metrics</h3>
<p>AJLII reports indexing services only when they have formally accepted and currently index the journal. CiteScore, Impact Factor and other performance metrics are displayed only with a verified source and reporting period. Altmetric counts, when configured, indicate online attention and are not measures of research quality or endorsement.</p>
<h3>Contact</h3>
<p>Use the contact details maintained in OJS and the journal's Contact page for editorial, ethics, complaints and privacy enquiries. Complaints about editorial conduct should be directed to the publisher contact listed by the journal.</p>
<h3>Journal identifier</h3>
<p>ISSN: 3136-6562.</p>
POLICIES;

        $this->defaultEditorialPolicies = $defaultEditorialPolicies;
        $this->addOption('editorialPolicies', 'FieldRichTextarea', [
            'label' => 'Editorial and publication policies',
            'description' => 'Published, editable multilingual AJLII policy centre, including step-by-step guidance for authors, editors and reviewers.',
            'isMultilingual' => true,
            'default' => ['en_US' => $defaultEditorialPolicies],
            'toolbar' => 'formatselect | bold italic | bullist numlist | link',
        ]);

        $defaultUpdatePolicy = <<<'POLICY'
<p>This policy explains how the African Journal of Library and Information Innovations (AJLII), published by the Consortium of Uganda University Libraries (CUUL), handles material changes to the scholarly record after publication. It applies to articles, reviews, editorial content and other scholarly material published by AJLII.</p>
<p>For peer review, research ethics, authorship and publication-integrity procedures, consult the AJLII editorial and publication policies. Readers may report a suspected error, ethical concern or misleading record through the journal's Contact page. Reports should identify the publication, describe the concern and include supporting information where available. The journal will acknowledge and assess reports fairly, protect confidential information where possible and give affected authors an opportunity to respond.</p>
<h2>When a published record may be updated</h2>
<p>AJLII may publish a correction when a verified error affects the accuracy, attribution, interpretation or usability of a work but does not invalidate its central findings. A correction notice will identify the affected work and explain the change. Minor typographical or formatting changes that do not alter meaning may be corrected in the online file without a separate notice; material changes will be documented.</p>
<p>An expression of concern may be issued when a credible question about the reliability or integrity of a publication is under investigation and the available evidence does not yet support a final correction or retraction. An expression of concern is reviewed when new evidence becomes available and is updated or resolved with a linked notice.</p>
<p>AJLII may retract a work when reliable evidence establishes serious problems that substantially undermine its findings or integrity, including fabricated or falsified research, plagiarism, material ethical breaches, or duplicate publication that misleads the scholarly record. Retraction is not a penalty for honest disagreement or a request to remove inconvenient results. The journal assesses each case on its evidence, applicable ethical standards and the opportunity for affected parties to respond.</p>
<h2>How changes are assessed and published</h2>
<ol>
<li>The editorial office records the report and screens it for relevance, sufficient detail and any immediate risk to readers or research participants.</li>
<li>The editor gathers relevant records, consults independent expertise or institutions when appropriate, and gives affected authors a reasonable opportunity to respond. Conflicted editors recuse themselves.</li>
<li>The editor and publisher decide whether a correction, expression of concern, retraction, or no change is warranted. The decision and its reasons are documented.</li>
<li>When action is required, AJLII publishes a dated notice that identifies and links to the affected work, describes the reason and scope of the action, and names the correction or retraction status clearly.</li>
<li>AJLII updates the online record and, where applicable, deposits corresponding metadata updates with DOI registration and indexing services. The journal preserves links between the notice and the original publication.</li>
</ol>
<h2>Preservation and versions</h2>
<p>AJLII does not silently replace or erase a published scholarly record. The original version and its DOI remain identifiable and accessible alongside any correction or retraction notice, except where access must be restricted for a legal, privacy, safety or other compelling reason. If a file must be replaced to prevent harm or meet a legal obligation, the article record will explain that action and retain bibliographic and version information to the extent permitted.</p>
<p>New versions, notices and their effective dates are linked so that readers can distinguish the original publication from subsequent changes. Retraction notices remain attached to the record; a retracted work is not represented as valid research merely because its file remains available for the scholarly record.</p>
<h2>Crossmark and DOI registration</h2>
<p>Crossmark is a Crossref service that can help readers check whether a publication has updates. AJLII will display a Crossmark button only if CUUL has enabled Crossmark participation and deposited the required metadata for the relevant content. This policy page by itself does not indicate that Crossmark is active, and the absence of a button does not mean that a work has never been updated.</p>
<p>Before representing this page as a Crossmark policy page for participation, CUUL will assign it a persistent DOI, register that DOI with Crossref, and maintain the page and policy details. Where Crossmark is implemented, clicking its button will provide the status information deposited for that work. Readers should also use the article record and linked notices for the authoritative details of a correction, expression of concern or retraction.</p>
<h2>Review of this policy</h2>
<p>The publisher reviews this policy when editorial practice, applicable standards or the journal's Crossref services change. The current version is maintained on this page. Questions or reports may be sent through the journal's contact page.</p>
POLICY;
        $this->defaultUpdatePolicy = $defaultUpdatePolicy;
        $this->addOption('updatePolicy', 'FieldRichTextarea', [
            'label' => __('plugins.themes.ajlii.option.updatePolicy.label'),
            'description' => __('plugins.themes.ajlii.option.updatePolicy.description'),
            'isMultilingual' => true,
            'default' => ['en_US' => $defaultUpdatePolicy],
            'toolbar' => 'formatselect | bold italic | bullist numlist | link',
        ]);

        $defaultSubmissionGuidelines = <<<'GUIDELINES'
<p>AJLII welcomes original scholarship in library and information science and related fields. Before submitting, confirm that your work is within the journal's scope, is not under review elsewhere, and has approval from all listed authors.</p>
<h3>Prepare your submission</h3>
<ul><li>Use the manuscript and supplementary-file formats shown in the OJS submission workflow.</li><li>Remove identifying details from files prepared for anonymous review.</li><li>Provide a clear title, abstract, author affiliations and relevant keywords in OJS.</li><li>Include funding, competing-interest, ethics, consent and data-availability statements where applicable.</li><li>Obtain permission for reused text, figures, tables and other copyrighted material.</li></ul>
<h3>Submit and revise</h3>
<ol><li>Sign in or create an OJS account, choose <em>New Submission</em>, and complete each workflow step.</li><li>Review the uploaded files and metadata, then select <em>Finish Submission</em> and confirm the final prompt.</li><li>Track editorial messages and decisions from your OJS dashboard.</li><li>If revisions are requested, upload a new version in the current review round and include a point-by-point response.</li></ol>
<p>Authors are responsible for the accuracy, originality, permissions and integrity of their submissions. See the AJLII policy centre for detailed authorship, peer-review, research-ethics, licensing and publication-ethics policies.</p>
GUIDELINES;
        $this->defaultSubmissionGuidelines = $defaultSubmissionGuidelines;
        $this->addOption('submissionGuidelines', 'FieldRichTextarea', [
            'label' => __('plugins.themes.ajlii.option.submissionGuidelines.label'),
            'description' => __('plugins.themes.ajlii.option.submissionGuidelines.description'),
            'isMultilingual' => true,
            'default' => ['en_US' => $defaultSubmissionGuidelines],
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
        if ($name === 'altmetricEndpoint' && $value && !preg_match('/^https:\/\/[^\s"\'<>]+$/i', $value)) $value = null;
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
                $issns['3136-6562'] = '3136-6562';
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
                'ajliiHomepageSliderEnabled' => $this->isOptionEnabled('heroSliderEnabled'),
                'ajliiHomepageSliderAutoplay' => $this->getOption('heroSliderAutoplay') !== '0',
                'ajliiAiDiscoveryEnabled' => $this->isOptionEnabled('aiDiscoveryEnabled'),
                'ajliiHomepageSliderSlides' => $this->getHeroSliderSlides(),
                'ajliiPdfViewerEnabled' => $this->getOption('pdfViewerEnabled') !== '0',
                'ajliiJournalHeaderStyle' => $this->getOption('journalHeaderStyle') === 'cover' ? 'cover' : 'current',
                'ajliiJournalMastheadCiteScore' => trim((string) $this->getOption('journalMastheadCiteScore')),
                'ajliiJournalMastheadImpactFactor' => trim((string) $this->getOption('journalMastheadImpactFactor')),
                'ajliiHomepageFeatureCards' => $this->getHomeFeatureCards($request),
                'ajliiCountryMapEnabled' => $this->getOption('countryMapEnabled') !== '0',
                'ajliiCountryMapSources' => $countryMapSources,
                'ajliiPageUrl' => $request->getRequestUrl(),
                'ajliiJournalUrl' => $request->url(null, 'index'),
                'ajliiEditorialPolicies' => $this->getLocalizedOptionWithFallback('editorialPolicies', $this->defaultEditorialPolicies),
                'ajliiSubmissionGuidelines' => $this->getLocalizedOptionWithFallback('submissionGuidelines', $this->defaultSubmissionGuidelines),
                'ajliiUpdatePolicy' => $this->getLocalizedOptionWithFallback('updatePolicy', $this->defaultUpdatePolicy),
                'ajliiAltmetricEndpoint' => trim((string) $this->getOption('altmetricEndpoint')),
                'ajliiIssn' => '3136-6562',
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

    private function isOptionEnabled(string $name): bool
    {
        return !in_array($this->getOption($name), [false, 0, '0'], true);
    }

    private function getLocalizedOptionWithFallback(string $name, string $fallback): string
    {
        $value = $this->getLocalizedOption($name, Locale::getLocale())
            ?: $this->getLocalizedOption($name, 'en_US');

        return is_string($value) && trim($value) !== '' ? $value : $fallback;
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
