<?php

namespace app\components;

use yii\web\UrlRuleInterface;
use yii\base\BaseObject;

class RssUrlRule extends BaseObject implements UrlRuleInterface
{
    /**
     * @param \yii\web\UrlManager $manager
     * @param string $route
     * @param array $params
     * @return bool
     */
    public function createUrl($manager, $route, $params)
    {
        return false;  // данное правило не применимо
    }

    /**
     * @param \yii\web\UrlManager $manager
     * @param \yii\web\Request $request
     * @return bool
     */
    public function parseRequest($manager, $request)
    {
        list($pathInfo) = [
            $request->getPathInfo()
        ];
        if (preg_match('/^rss\/(\w*)$/', $pathInfo, $matches)) {
            list($rss) = [
                $matches[1]
            ];
            return ['rss/index', compact(
                'rss'
            )];
        }
        return false; // данное правило не применимо
    }
}