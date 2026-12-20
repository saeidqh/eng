<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use app\modules\wbs\models\Epsnew;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\engineering\models\StatusSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $model app\modules\engineering\models\Status */

$this->title = 'Status Management';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="status-list">


    <!-- Create Status Form -->

            <?= $this->render('_form', [
                'model' => $model,
            ]) ?>

    <div class="row" style="margin-bottom:15px;">
        <div class="col-md-12 text-right">
            <?= Html::a('<i class="fa fa-arrow-right"></i> Back to Basic Settings', ['/wbs/eps/list'], [
                'class' => 'btn btn-warning',
            ]) ?>
        </div>
    </div>
    <br>

    <!-- Status List -->
    <?php Pjax::begin(['id' => 'status-grid-pjax']); ?>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [


            'status_id',
            
            [
                'attribute' => 'project_title',
                'label' => 'Project',
                'value' => function($model) {
                    return $model->project ? $model->project->EPSTitle : '-';
                },
                'filter' => Select2::widget([
                    'model' => $searchModel,
                    'attribute' => 'project_title',
                    'data' => ArrayHelper::map(
                        Epsnew::find()
                            ->where(['EPSType' => 'Project'])
                            ->andWhere(['isActive' => 'active'])
                            ->orderBy(['EPSTitle' => SORT_ASC])
                            ->all(),
                        'EPSID',
                        'EPSTitle'
                    ),
                    'options' => [
                        'placeholder' => 'All Projects ...',
                    ],
                    'pluginOptions' => [
                        'allowClear' => true,
                    ],
                ]),
            ],
            
            'status_name',
            
            'description:ntext',
            
            [
                'attribute' => 'is_active',
                'label' => 'Status',
                'format' => 'raw',
                'value' => function($model) {
                    return $model->is_active 
                        ? '<span class="label label-success">Active</span>' 
                        : '<span class="label label-danger">Inactive</span>';
                },
                'filter' => [
                    1 => 'Active',
                    0 => 'Inactive',
                ],
            ],

 ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>
    <?php Pjax::end(); ?>
</div>