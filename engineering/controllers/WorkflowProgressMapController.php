<?php

namespace app\modules\engineering\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\data\ActiveDataProvider;
use app\modules\engineering\models\WorkflowProgressMap;
use app\modules\engineering\models\Workflow;
use app\modules\wbs\models\Epsnew;

class WorkflowProgressMapController extends Controller
{
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['post'],
                ],
            ],
        ];
    }

    public function actionList()
    {
        $model = new WorkflowProgressMap();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'رکورد با موفقیت ثبت شد.');
            return $this->redirect(['/engineering/workflow-progress-map/list']);
        }

        $dataProvider = new ActiveDataProvider([
            'query' => WorkflowProgressMap::find()->with(['project', 'flow'])->orderBy(['project_id' => SORT_ASC, 'contract_level' => SORT_ASC, 'flow_id' => SORT_ASC]),
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);

        return $this->render('list', [
            'model' => $model,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'رکورد با موفقیت ویرایش شد.');
            return $this->redirect(['/engineering/workflow-progress-map/list']);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $model->is_active = 0;
        $model->save(false);

        Yii::$app->session->setFlash('success', 'رکورد غیرفعال شد.');
        return $this->redirect(['/engineering/workflow-progress-map/list']);
    }
public function actionTestReport()
{
    echo '<pre>';
    print_r(\app\modules\engineering\services\ReportService::getWeightedProgressOverall());
    print_r(\app\modules\engineering\services\ReportService::getWeightedProgressByDiscipline());
    exit;
}
    protected function findModel($id)
    {
        if (($model = WorkflowProgressMap::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('رکورد مورد نظر پیدا نشد.');
    }
    
}