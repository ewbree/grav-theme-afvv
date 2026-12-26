<?php

namespace Grav\Theme;

use Grav\Common\Grav;

/**
 * Site-specific child theme of Hadron (which itself extends Quark 2).
 *
 * This theme only exists to hold overrides. It does not re-implement Hadron:
 * the `streams` setting in afvv.yaml makes `theme://` fall through to Hadron
 * and Quark 2, and this class exposes Hadron's templates as the `@hadron`
 * Twig namespace (Hadron's own onTwigLoader() does the same for `@quark2`).
 */
class AFVV extends Hadron
{
    public static function getSubscribedEvents()
    {
        return [
            'onTwigLoader' => ['onTwigLoader', 0],
            'onAssetsInitialized' => ['onAssetsInitialized', 0],
        ];
    }

    public function onTwigLoader()
    {
        parent::onTwigLoader();

        // Expose Hadron's templates as the @hadron namespace.
        $parentThemePath = Grav::instance()['locator']->findResource('themes://hadron');
        $this->grav['twig']->addPath($parentThemePath . DIRECTORY_SEPARATOR . 'templates', 'hadron');
    }

    public function onAssetsInitialized()
    {
        $fullWidth = (bool) $this->config->get('theme.full-width', false);
        $pageWidth = (int) $this->config->get('theme.page-width', 1500);
        $width = ($fullWidth || $pageWidth <= 0) ? '100%' : $pageWidth . 'px';

        $this->grav['assets']->addInlineCss(':root { --afvv-page-width: ' . $width . '; }');
    }
}
