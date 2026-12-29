<?php

use APP\core\Application;
use APP\handler\Handler;
use APP\template\TemplateManager;
use PKP\plugins\PluginRegistry;
use PKP\submission\PKPSubmission;
use PKP\statistics\PKPStatisticsHelper;

class AJLIIStatisticsHandler extends Handler
{
    public function index($args, $request)
    {
        $context = $request->getContext();
        if (!$context) {
            return false;
        }

        $this->setupTemplate($request);
        PluginRegistry::loadCategory('themes', true);
        $theme = PluginRegistry::getPlugin('themes', 'ajlii');
        if (!$theme) {
            throw new \RuntimeException('The AJLII statistics route was loaded without the AJLII theme plugin.');
        }

        $requestedPeriod = $request->getUserVar('period');
        $days = is_string($requestedPeriod) && in_array($requestedPeriod, ['30', '90', '365'], true)
            ? (int) $requestedPeriod
            : 30;
        $dateEnd = date('Y-m-d', strtotime('yesterday'));
        $dateStart = date('Y-m-d', strtotime('-' . ($days - 1) . ' days', strtotime($dateEnd)));
        $timelineInterval = $days === 365
            ? PKPStatisticsHelper::STATISTICS_DIMENSION_MONTH
            : PKPStatisticsHelper::STATISTICS_DIMENSION_DAY;

        if (function_exists('app') && app()->bound('publicationStats')) {
            $statsService = app()->get('publicationStats');
        } else {
            $statsService = \APP\core\Services::get('publicationStats');
        }
        $statsArgs = [
            'contextIds' => [$context->getId()],
            'dateStart' => $dateStart,
            'dateEnd' => $dateEnd,
        ];
        $abstractTimeline = $statsService->getTimeline($timelineInterval, array_merge($statsArgs, [
            'assocTypes' => [Application::ASSOC_TYPE_SUBMISSION],
        ]));
        $fileTimeline = $statsService->getTimeline($timelineInterval, array_merge($statsArgs, [
            'assocTypes' => [Application::ASSOC_TYPE_SUBMISSION_FILE],
        ]));

        $usageStatsByDate = [];
        foreach ($abstractTimeline as $entry) {
            $date = $entry['date'];
            $usageStatsByDate[$date] = [
                'label' => $entry['label'],
                'abstractViews' => (int) $entry['value'],
                'fileViews' => 0,
            ];
        }

        foreach ($fileTimeline as $entry) {
            $date = $entry['date'];
            if (!isset($usageStatsByDate[$date])) {
                $usageStatsByDate[$date] = [
                    'label' => $entry['label'],
                    'abstractViews' => 0,
                    'fileViews' => 0,
                ];
            }
            $usageStatsByDate[$date]['fileViews'] = (int) $entry['value'];
        }
        ksort($usageStatsByDate);

        $usageStatsRows = [];
        $abstractTotal = 0;
        $fileTotal = 0;
        foreach ($usageStatsByDate as $entry) {
            $abstractViews = $entry['abstractViews'];
            $fileViews = $entry['fileViews'];
            $abstractTotal += $abstractViews;
            $fileTotal += $fileViews;
            $usageStatsRows[] = [
                'label' => $entry['label'],
                'abstractViews' => number_format($abstractViews),
                'fileViews' => number_format($fileViews),
            ];
        }

        $topArticleTotals = $statsService->getTotals(array_merge($statsArgs, [
            'assocTypes' => [
                Application::ASSOC_TYPE_SUBMISSION,
                Application::ASSOC_TYPE_SUBMISSION_FILE,
            ],
            'count' => 10,
        ]));
        $submissionIdColumn = PKPStatisticsHelper::STATISTICS_DIMENSION_SUBMISSION_ID;
        $assocTypeColumn = PKPStatisticsHelper::STATISTICS_DIMENSION_ASSOC_TYPE;
        $fileTypeColumn = PKPStatisticsHelper::STATISTICS_DIMENSION_FILE_TYPE;
        $metricColumn = PKPStatisticsHelper::STATISTICS_METRIC;
        $articleUsageById = [];

        foreach ($topArticleTotals as $usageTotal) {
            $submissionId = (int) $usageTotal->{$submissionIdColumn};
            if (!$submissionId || isset($articleUsageById[$submissionId])) {
                continue;
            }

            $submission = \APP\facades\Repo::submission()->get($submissionId);
            if (!$submission || (int) $submission->getData('status') !== PKPSubmission::STATUS_PUBLISHED) {
                continue;
            }
            $publication = $submission->getCurrentPublication();
            if (!$publication) {
                continue;
            }

            $articleUsageById[$submissionId] = [
                'title' => $publication->getLocalizedFullTitle(null, 'text'),
                'url' => $request->url($context->getPath(), 'article', 'view', $submission->getBestId()),
                'totalUsage' => (int) $usageTotal->{$metricColumn},
                'abstractViews' => 0,
                'pdfDownloads' => 0,
                'htmlDownloads' => 0,
                'otherDownloads' => 0,
            ];
        }

        if ($articleUsageById) {
            $articleBreakdown = $statsService->getQueryBuilder(array_merge($statsArgs, [
                'submissionIds' => array_keys($articleUsageById),
                'assocTypes' => [
                    Application::ASSOC_TYPE_SUBMISSION,
                    Application::ASSOC_TYPE_SUBMISSION_FILE,
                ],
            ]))->getSum([
                $submissionIdColumn,
                $assocTypeColumn,
                $fileTypeColumn,
            ])->get();

            foreach ($articleBreakdown as $usageRow) {
                $submissionId = (int) $usageRow->{$submissionIdColumn};
                if (!isset($articleUsageById[$submissionId])) {
                    continue;
                }

                $metric = (int) $usageRow->{$metricColumn};
                if ((int) $usageRow->{$assocTypeColumn} === Application::ASSOC_TYPE_SUBMISSION) {
                    $articleUsageById[$submissionId]['abstractViews'] += $metric;
                    continue;
                }

                if ((int) $usageRow->{$assocTypeColumn} !== Application::ASSOC_TYPE_SUBMISSION_FILE) {
                    continue;
                }

                $fileType = $usageRow->{$fileTypeColumn};
                if ($fileType == PKPStatisticsHelper::STATISTICS_FILE_TYPE_PDF) {
                    $articleUsageById[$submissionId]['pdfDownloads'] += $metric;
                } elseif ($fileType == PKPStatisticsHelper::STATISTICS_FILE_TYPE_HTML) {
                    $articleUsageById[$submissionId]['htmlDownloads'] += $metric;
                } else {
                    $articleUsageById[$submissionId]['otherDownloads'] += $metric;
                }
            }
        }

        $usageArticleRows = [];
        foreach ($articleUsageById as $articleUsage) {
            foreach (['totalUsage', 'abstractViews', 'pdfDownloads', 'htmlDownloads', 'otherDownloads'] as $metricName) {
                $articleUsage[$metricName] = number_format($articleUsage[$metricName]);
            }
            $usageArticleRows[] = $articleUsage;
        }

        $templateMgr = TemplateManager::getManager($request);
        $pageTitle = __('plugins.themes.ajlii.statistics.title');
        $templateMgr->assign([
            'pageTitleTranslated' => $pageTitle,
            'pageTitle' => 'plugins.themes.ajlii.statistics.title',
            'requestedPage' => 'statistics',
            'requestedOp' => 'index',
            'ajliiUsageStatsDays' => $days,
            'ajliiUsageStatsDateStart' => $dateStart,
            'ajliiUsageStatsDateEnd' => $dateEnd,
            'ajliiUsageStatsAbstractTotal' => number_format($abstractTotal),
            'ajliiUsageStatsFileTotal' => number_format($fileTotal),
            'ajliiUsageStatsRows' => $usageStatsRows,
            'ajliiUsageStatsHasData' => $abstractTotal > 0 || $fileTotal > 0,
            'ajliiUsageStatsArticleRows' => $usageArticleRows,
        ]);

        return $templateMgr->display($theme->getTemplateResource('frontend/pages/statistics.tpl'));
    }
}
