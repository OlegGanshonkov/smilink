<?php

namespace app\traits;

use yii\helpers\ArrayHelper;
use yii;

/**
 *
 */
trait ContentTrait
{
    /**
     * @var string
     */
    protected $code;

    /**
     */
    public function addCodeInText()
    {
        if ($this->code) {
            preg_match_all("#<p>(.*)</p>#", $this->content, $matches);
            if ($matches) {
                $p = count(ArrayHelper::getValue($matches, '0'));
                $num = round($p / 2);
                $newP = ArrayHelper::getValue($matches[0], $num - 1);
                $this->content = str_replace($newP, $newP . $this->code, $this->content);
            }
        }

    }

    public function str_replace_once($search, $replace, $text){
        $pos = strpos($text, $search);
        return $pos!==false ? substr_replace($text, $replace, $pos, strlen($search)) : $text;
    }

    /**
     * @return string
     */
    public function getCode()
    {
        return $this->code;
    }

    /**
     * @param string $code
     */
    public function setCode($code)
    {
        $this->code = $code;
    }
}

