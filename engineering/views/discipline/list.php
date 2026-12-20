<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use app\modules\wbs\models\Epsnew;
use app\modules\engineering\models\Discipline;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\engineering\models\DisciplineSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $model app\modules\engineering\models\Discipline */

$this->title = 'Discipline Management';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="discipline-list">

    <div class="row">
        <div class="col-md-12">
            <h1><?= Html::encode($this->title) ?></h1>
        </div>
    </div>

    <!-- Back Button -->
    <div class="row" style="margin-bottom:15px;">
        <div class="col-md-12 text-right">
            <?= Html::a('<i class="fa fa-arrow-right"></i> Back to Basic Settings', ['/wbs/eps/list'], [
                'class' => 'btn btn-warning',
            ]) ?>
        </div>
    </div>

    <!-- Create Form -->
    <div class="panel panel-default">
        <div class="panel-heading">
            <i class="fa fa-plus"></i> Create New Discipline
        </div>
        <div class="panel-body">
            <?= $this->render('_form', [
                'model' => $model,
            ]) ?>
        </div>
    </div>

    <br>

    <!-- Discipline List -->
    <?php Pjax::begin(['id' => 'discipline-grid-pjax']); ?>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [


            'discipline_id',
            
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
            
            'discipline_name',
            
            'abbreviation',
            
            'description:ntext',

            [
                'class' => 'yii\grid\ActionColumn',
                'template' => '{update} {delete}',
                'buttons' => [
                    'update' => function($url, $model) {
                        return Html::a('<i class="fa fa-pencil text-primary"></i>', ['/engineering/discipline/update', 'id' => $model->discipline_id], [
                            'title' => 'Update',
                        ]);
                    },
                    'delete' => function($url, $model) {
                        return Html::a('<i class="fa fa-trash text-danger"></i>', $url, [
                            'data-method' => 'post',
                            'data-confirm' => 'Are you sure you want to delete this discipline?',
                            'title' => 'Delete',
                        ]);
                    },
                ],
            ],
        ],
    ]); ?>
    <?php Pjax::end(); ?>
</div>