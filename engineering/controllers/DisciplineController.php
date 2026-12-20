<?php

namespace app\modules\engineering\controllers;

use Yii;
use app\modules\engineering\models\Discipline;
use app\modules\engineering\models\DisciplineSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\modules\OBS\models\Obsnew;

/**
 * DisciplineController implements the CRUD actions for Discipline model.
 */
class DisciplineController extends Controller
{
    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => \yii\filters\AccessControl::className(),
                'only' => ['list',  'create', 'update','delete','view'],
                'rules' => [
                    // allow authenticated users
                    [
                        'actions' => ['list',  'create', 'update','delete','view'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }
    /**
     * Lists all Discipline models.
     * @return mixed
     */
public function actionList()
{
    $model = new Discipline();
    
    // اگر ادمین نیست، پروژه را از Session بگیر
    if (!Discipline::isAdmin()) {
        $projectId = Discipline::getUserProjectId();
        if ($projectId) {
            $model->project_id = $projectId;
        }
    }
    
    $searchModel = new DisciplineSearch();
    $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

    return $this->render('list', [
        'searchModel' => $searchModel,
        'dataProvider' => $dataProvider,
        'model' => $model,
    ]);
}

public function actionCreate()
{
    $model = new Discipline();
    
    // اگر ادمین نیست، پروژه را از Session بگیر
    if (!Discipline::isAdmin()) {
        $projectId = Discipline::getUserProjectId();
        if ($projectId) {
            $model->project_id = $projectId;
        }
    }

    if ($model->load(Yii::$app->request->post()) && $model->save()) {
       
        return $this->redirect(['/engineering/discipline/list']);
    }

    return $this->redirect(['/engineering/discipline/list']);
}
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }


    /**
     * Updates an existing Discipline model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->discipline_id]);
        } else {
            return $this->render('update', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Deletes an existing Discipline model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Discipline model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Discipline the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionGetObs()
{
    Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    
    $projectId = Yii::$app->request->post('project_id');
    
    if (!$projectId) {
        return [];
    }
    
    $obsList = Obsnew::find()
        ->where(['ProjectIDRef' => $projectId])
        ->andWhere(['isActive' => 1])
        ->orderBy(['obsTitle' => SORT_ASC])
        ->all();
    
    $result = [];
    foreach ($obsList as $obs) {
        $result[$obs->obsId] = $obs->obsTitle;
    }
    
    return $result;
}
    protected function findModel($id)
    {
        if (($model = Discipline::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
