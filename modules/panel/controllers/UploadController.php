<?php

namespace app\modules\panel\controllers;

use Yii;
use app\models\media\Media;
use yii\helpers\Url;
use yii\imagine\Image;
use Imagine\Image\Box;

/**
 * Class UploadController
 * Контроллер операций с загружаемыми избраженими
 *
 */
class UploadController extends \yii\web\Controller
{

    /**
     * Загрузка изображений
     *
     * @param string $customField название поля, содержащего файл
     * @throws \yii\base\ExitException
     */
    public function actionIndex($customField = 'image')
    {

        echo "!";
        die;
        // web/uploads/images/teaser

        $post = Yii::$app->request->post();
        $media_id = Yii::$app->request->post('media_id');
        $securety = Yii::$app->request->post('securety');
        $delete_file1 = null;
        $delete_file2 = null;
        $uploadedImage = null;

        // @todo перезаписывание удаление фоток сделано только для одиночной загрзуки
        if ($media_id) {
            $uploadedImage = Media::findOne($media_id);
            if ($uploadedImage) {
                $path = $securety ? Yii::getAlias('@app/secure-images/') : Yii::getAlias('@webroot/media/');
                $delete_file1 = $path.$uploadedImage->path;
                $delete_file2 = $path.$uploadedImage->thumb_path;
            }
        }

        if (!$uploadedImage) {
            $uploadedImage = new Media();
        }
        $uploadedImage->fileField = $customField; // загрузка из других полей
        $uploadedImage->securety = $securety;
        $uploadedImage->upload(Yii::$app->request->post('uploadpath'));

        if ($uploadedImage->isUploaded()) {
            if ($delete_file1 && $delete_file2) {
                @unlink($delete_file1);
                @unlink($delete_file2);
            }
            echo json_encode(
                [
                    'success' => 'ok',
                    'id' => $uploadedImage->id,
                    'url' => $uploadedImage->getUrl(),
                    'urlCropped' => '',
                    'originalSize' => $uploadedImage->getOriginalSize(),
                    'width' => $uploadedImage->getWidth(),
                    'height' => $uploadedImage->getHeight(),
                ]
            );
            Yii::$app->end();
        } else {
            echo json_encode(['status' => 'error', 'code' => 'upload failed', 'error' => $uploadedImage->getFirstError('uploadedFile')]);
            Yii::$app->end();
        }
    }

}