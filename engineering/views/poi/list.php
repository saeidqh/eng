<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;
/* @var $this yii\web\View */
/* @var $searchModel app\modules\engineering\models\PoiSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Poi';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="poi-list">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>
            <?= $this->render('_form', [
                'model' => $model,
            ]) ?>
        <div class="row" style="margin-bottom:15px;">
        <div class="col-md-12 text-right">
            <?= Html::a('<i class="fa fa-arrow-right"></i> بازگشت به تنظیمات پایه', ['/wbs/eps/list'], [
                'class' => 'btn btn-warning',
            ]) ?>
        </div>
    </div>
<?php Pjax::begin(['id' => 'poi-grid-pjax']); ?>    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [

            'poi_id',
[
    'attribute' => 'project_title',  // <-- به جای project_id
    'label' => 'پروژه',
    'value' => function($model) {
        return $model->project ? $model->project->EPSTitle : '-';
    },
],
            'poi_name',
            'description:ntext',
            'approve_progress',
            'approve_with_note_progress',
            'rejected_progress',
            'commented_progress',
             'stamped_as_afc_progress',
            'is_active',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>
<?php Pjax::end(); ?></div>
