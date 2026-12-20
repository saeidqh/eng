<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $model app\modules\engineering\models\WorkflowProgressMap */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'تنظیم درصد پیشرفت مراحل گردش کار';
?>

<div class="workflow-progress-map-list">

    <h1><?= Html::encode($this->title) ?></h1>

    <?php foreach (Yii::$app->session->getAllFlashes() as $type => $message): ?>
        <div class="alert alert-<?= $type === 'success' ? 'success' : 'danger' ?>">
            <?= $message ?>
        </div>
    <?php endforeach; ?>

    <div class="card" style="margin-bottom:20px;">
        <div class="card-body">
            <?= $this->render('_form', ['model' => $model]) ?>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],

                    [
                        'attribute' => 'project_id',
                        'value' => function ($model) {
                            return $model->project ? $model->project->project_title : 'عمومی';
                        }
                    ],
                    [
                        'attribute' => 'contract_level',
                        'value' => function ($model) {
                            return \app\modules\engineering\models\WorkflowProgressMap::getContractLevelList()[$model->contract_level] ?? '-';
                        }
                    ],
                    [
                        'attribute' => 'flow_id',
                        'value' => function ($model) {
                            return $model->flow ? $model->flow->flow_code . ' - ' . $model->flow->description : '-';
                        }
                    ],
                    'progress_percent',
                    [
                        'attribute' => 'is_active',
                        'value' => function ($model) {
                            return $model->is_active ? 'فعال' : 'غیرفعال';
                        }
                    ],
                    [
                        'class' => 'yii\grid\ActionColumn',
                        'template' => '{update} {delete}',
                        'buttons' => [
                            'update' => function ($url, $model) {
                                return Html::a('ویرایش', ['/engineering/workflow-progress-map/update', 'id' => $model->id], [
                                    'class' => 'btn btn-primary btn-sm'
                                ]);
                            },
                            'delete' => function ($url, $model) {
                                return Html::a('غیرفعال‌سازی', ['/engineering/workflow-progress-map/delete', 'id' => $model->id], [
                                    'class' => 'btn btn-danger btn-sm',
                                    'data-method' => 'post',
                                    'data-confirm' => 'آیا مطمئن هستید؟'
                                ]);
                            },
                        ],
                    ],
                ],
            ]); ?>
        </div>
    </div>

</div>