<?php

use APP\handler\Handler;
use APP\template\TemplateManager;
use PKP\plugins\ThemePlugin;

class AJLIIUpdatePolicyHandler extends Handler
{
    private ThemePlugin $themePlugin;

    public function __construct(ThemePlugin $themePlugin)
    {
        parent::__construct();
        $this->themePlugin = $themePlugin;
    }

    public function index($args, $request)
    {
        if (!$request->getContext()) {
            return false;
        }

        $this->setupTemplate($request);
        $pageTitle = __('plugins.themes.ajlii.updatePolicy.title');
        $templateMgr = TemplateManager::getManager($request);
        $templateMgr->assign([
            'pageTitleTranslated' => $pageTitle,
            'pageTitle' => 'plugins.themes.ajlii.updatePolicy.title',
            'requestedPage' => 'updatePolicy',
            'requestedOp' => 'index',
        ]);

        return $templateMgr->display($this->themePlugin->getTemplateResource('frontend/pages/updatePolicy.tpl'));
    }
}
