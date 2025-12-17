<?php

namespace app\controllers;

use app\models\Form\WorkerForm;
use app\models\Position;
use Yii;
use app\models\Worker;
use yii\web\Controller;
use yii\helpers\ArrayHelper;

class CrudController extends Controller{
    public $layout = 'header';
    public function actionCreate(){
        $model = new WorkerForm();
        $positios = ArrayHelper::map(Position::find()->all(),'id','title');

        if($model->load(Yii::$app->request->post()) && $model->validate()){
            $worker = new Worker();
            $worker->attributes = $model->attributes;
            if($worker->save()){
                Yii::$app->session->setFlash('success','Вы создали работника');
                return $this->redirect(['create']);
            }
        }
        return $this->render('create',['model'=>$model,'positios'=>$positios]);
    }

    public function actionShow(){
        return $this->renderShow();
    }

    public function actionUpdate($id){
        $worker = Worker::findOne($id);
        $positios = ArrayHelper::map(Position::find()->all(),'id','title');
        if($worker->load(Yii::$app->request->post())){
            if($worker->save()){
                return $this->redirect(['show']);
            }
        }
        return $this->render('update',['worker'=>$worker,'positios'=>$positios]);
    }

    public function actionDelete($id){
        $worker = Worker::findOne($id);
        $worker->delete();
        return $this->renderShow();
    }

    private function renderShow(){
        $workers = Worker::find()->all();
        return $this->render('show',['workers'=>$workers]);
    }
}