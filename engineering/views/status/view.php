<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\modules\engineering\models\Status */

$this->title = $model->status_name;
$this->params['breadcrumbs'][] = ['label' => 'وضعیت‌ها', 'url' => ['list']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="status-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('ویرایش', ['update', 'id' => $model->status_id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('حذف', ['delete', 'id' => $model->status_id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'آیا از حذف این وضعیت مطمئن هستید؟',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'status_id',
            [
                'attribute' => 'project_id',
                'value' => $model->project ? $model->project->EPSTitle : '-',
            ],
            'status_name',
            'description:ntext',
            [
                'attribute' => 'is_active',
                'value' => $model->is_active ? 'فعال' : 'غیرفعال',
            ],
        ],
    ]) ?>

</div>