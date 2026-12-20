<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\modules\engineering\models\Poi */

$this->title = $model->poi_id;
$this->params['breadcrumbs'][] = ['label' => 'Pois', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="poi-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'id' => $model->poi_id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id' => $model->poi_id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'poi_id',
            'project_id',
            'poi_name',
            'description:ntext',
            'approve_progress',
            'approve_with_note_progress',
            'rejected_progress',
            'commented_progress',
            'stamped_as_afc_progress',
            'is_active',
        ],
    ]) ?>

</div>
