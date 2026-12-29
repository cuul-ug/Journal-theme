<?php

use APP\core\Application;
use APP\handler\Handler;
use APP\template\TemplateManager;
use PKP\plugins\PluginRegistry;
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

        $statsService = app()->get('publicationStats');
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

        $fileValuesByDate = [];
        foreach ($fileTimeline as $entry) {
            $fileValuesByDate[$entry['date']] = (int) $entry['value'];
        }

        $usageStatsRows = [];
        $abstractTotal = 0;
        $fileTotal = 0;
        foreach ($abstractTimeline as $entry) {
            $abstractViews = (int) $entry['value'];
            $fileViews = $fileValuesByDate[$entry['date']] ?? 0;
            $abstractTotal += $abstractViews;
            $fileTotal += $fileViews;
            $usageStatsRows[] = [
                'label' => $entry['label'],
                'abstractViews' => number_format($abstractViews),
                'fileViews' => number_format($fileViews),
            ];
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
        ]);

        return $templateMgr->display($theme->getTemplateResource('frontend/pages/statistics.tpl'));
    }
}
