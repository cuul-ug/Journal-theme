<?php

use APP\handler\Handler;
use APP\template\TemplateManager;
use PKP\plugins\PluginRegistry;

class AJLIIStatisticsHandler extends Handler
{
    public function index($args, $request)
    {
        if (!$request->getContext()) {
            return false;
        }

        $this->setupTemplate($request);
        $theme = PluginRegistry::getPlugin('themes', 'ajlii');
        if (!$theme) {
            throw new \RuntimeException('The AJLII statistics route was loaded without the AJLII theme plugin.');
        }

        $templateMgr = TemplateManager::getManager($request);
        $pageTitle = __('plugins.themes.ajlii.statistics.title');
        $templateMgr->assign([
            'pageTitleTranslated' => $pageTitle,
            'pageTitle' => 'plugins.themes.ajlii.statistics.title',
            'requestedPage' => 'statistics',
            'requestedOp' => 'index',
        ]);

        return $templateMgr->display($theme->getTemplateResource('frontend/pages/statistics.tpl'));
    }
}
