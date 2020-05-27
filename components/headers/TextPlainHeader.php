<?php
namespace app\components\headers;

use yii\web\ResponseFormatterInterface;

/**
 * Class TextPlainHeader
 *
 * @package app\components
 */
class TextPlainHeader implements ResponseFormatterInterface
{
    const TEXT = 'text';

    /**
     * @param \yii\web\Response $response
     */
    public function format($response)
    {
        $response->getHeaders()->set('Content-Type', 'text/plain; charset=UTF-8');
        if ($response->data !== null) {
            $response->content = $response->data;
        }
    }
}