<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;
use kartik\grid\EditableColumn;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\engineering\models\AreaSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $model app\modules\engineering\models\Area */

?>

<div class="area-list">

    <div class="row">
        <div class="col-md-12">
            <h1><?= Html::encode($this->title) ?></h1>
        </div>
    </div>
    

        <div class="panel-body">
            <?= $this->render('_form', [
                'model' => $model,
            ]) ?>
        </div>
  <div class="row" style="margin-bottom:15px;">
    <div class="col-md-12 text-right">
        <?= Html::a('<i class="fa fa-arrow-right"></i> Back to Basic Settings', ['/wbs/eps/list'], [
            'class' => 'btn btn-warning',
        ]) ?>
    </div>
</div>
  

    <!-- Area List -->
    <?php Pjax::begin(['id' => 'area-grid-pjax']); ?>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
           
            'area_id',
[
    'attribute' => 'project_title',  // <-- instead of project_id
    'label' => 'Project',
    'value' => function($model) {
        return $model->project ? $model->project->EPSTitle : '-';
    },
],
            'area_name',
            'description:ntext',
            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>
    <?php Pjax::end(); ?>
</div>