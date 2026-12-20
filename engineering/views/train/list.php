<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;
/* @var $this yii\web\View */
/* @var $searchModel app\modules\engineering\models\TrainSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Trains';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="train-list">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>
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
<?php Pjax::begin(['id' => 'train-grid-pjax']); ?>    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
         

            'train_id',
[
    'attribute' => 'project_title',  // <-- instead of project_id
    'label' => 'Project',
    'value' => function($model) {
        return $model->project ? $model->project->EPSTitle : '-';
    },
],
            'train_name',
            'description:ntext',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>
<?php Pjax::end(); ?></div>