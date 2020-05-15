<?php

namespace app\components;

use yii\web\UrlRuleInterface;
use yii\base\BaseObject;

class NewsUrlRule extends BaseObject implements UrlRuleInterface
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
        if (preg_match('/^news\/(\w*)\/(\w*)$/', $pathInfo, $matches)) {
            list($fullUrl, $category, $url) = [
                $matches[0], $matches[1], $matches[2]
            ];
            return ['news/index', compact(
                'category', 'url', 'fullUrl'
            )];
        }
        return false; // данное правило не применимо
    }
}