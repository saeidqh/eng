<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;
use kartik\select2\Select2;
use kartik\grid\ExpandRowColumn;
use yii\helpers\ArrayHelper;
use app\modules\wbs\models\Epsnew;
use app\modules\engineering\models\Revision;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\engineering\models\MdrSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $model app\modules\engineering\models\Mdr */

$this->title = 'MDR Management';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="mdr-list">

    <div class="row">
        <div class="col-md-12">
            <h1><?= Html::encode($this->title) ?></h1>
        </div>
    </div>

    <!-- ========== Action Buttons ========== -->
    <div class="row" style="margin-bottom:10px;">
        <div class="col-md-12 text-left">
            <?= Html::a('<i class="fa fa-plus"></i> Create New Document', '#', [
                'class' => 'btn btn-success',
                'onclick' => 'return showMdrModal()',
            ]) ?>
            <?= Html::a('<i class="fa fa-upload"></i> Import from Excel', '#', [
                'class' => 'btn btn-primary',
                'onclick' => 'return showImportModal()',
            ]) ?>

        </div>
    </div>

    <!-- ============================================ -->
    <!-- Import Modal -->
    <!-- ============================================ -->
    <?php
    \yii\bootstrap\Modal::begin([
        'id' => 'mdr-import-modal',
        'header' => '<h4>Import MDR from Excel</h4>',
        'size' => \yii\bootstrap\Modal::SIZE_DEFAULT,
        'options' => [
            'tabindex' => false,
        ],
    ]);
    Pjax::begin([
        'id' => 'mdr-import-pjax',
    ]);
    Pjax::end();
    \yii\bootstrap\Modal::end();
    ?>

    <!-- ============================================ -->
    <!-- MDR List with Expandable Row -->
    <!-- ============================================ -->
    <?php Pjax::begin(['id' => 'mdr-grid-pjax']); ?>
    
    <?= \kartik\grid\GridView::widget([
        'id' => 'mdr-grid',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'export' => false,
        'columns' => [
            // ========== Expand Column ==========
[
    'class' => ExpandRowColumn::className(),
    'value' => function ($model, $key, $index, $column) {
       return 1; // 0 = closed, 1 = open
    },
    'detail' => function ($model, $key, $index, $column) {
        return Yii::$app->controller->runAction('get-revisions', ['mdrId' => $model->mdr_id]);
    },
    'detailOptions' => [
        'colspan' => 11,
        'style' => 'padding:0 !important; background:#f9f9f9;',
    ],
    'header' => '',
    'headerOptions' => [
        'class' => 'skip-export',
        'style' => 'width:40px; text-align:center;',
    ],
    'contentOptions' => [
        'class' => 'kv-align-middle',
        'style' => 'text-align:center;',
    ],
    'expandOneOnly' => TRUE,
    'expandIcon' => '<span class="glyphicon glyphicon-plus" style="color: green; font-size: 16px;"></span>',
    'collapseIcon' => '<span class="glyphicon glyphicon-minus" style="color: red; font-size: 16px;"></span>',
],
            // ========== Main Columns ==========
            'mdr_id',
            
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
            
            'doc_number',
            
            'description:ntext',
            
            'doc_type',
            
            'discipline',
            
            'responsible',
            
            'current_revision',
            
            [
                'attribute' => 'current_status',
                'label' => 'Status',
                'format' => 'raw',
                'value' => function($model) {
                    $statusColors = [
                        'pending' => 'label label-warning',
                        'in_progress' => 'label label-info',
                        'completed' => 'label label-success',
                        'cancelled' => 'label label-danger',
                    ];
                    $statusLabels = [
                        'pending' => 'Pending',
                        'in_progress' => 'In Progress',
                        'completed' => 'Completed',
                        'cancelled' => 'Cancelled',
                    ];
                    $color = $statusColors[$model->current_status] ?? 'label label-default';
                    $label = $statusLabels[$model->current_status] ?? $model->current_status;
                    return '<span class="' . $color . '">' . $label . '</span>';
                },
                'filter' => [
                    'pending' => 'Pending',
                    'in_progress' => 'In Progress',
                    'completed' => 'Completed',
                    'cancelled' => 'Cancelled',
                ],
            ],

            // ========== Action Column ==========
            [
                'class' => 'yii\grid\ActionColumn',
                'template' => '{view} {update} {delete}',
                'buttons' => [
                    'view' => function($url, $model) {
                        return Html::a('<i class="fa fa-eye text-info"></i>', ['/engineering/mdr/view', 'id' => $model->mdr_id], [
                            'title' => 'View',
                        ]);
                    },
                    'update' => function($url, $model) {
                        return Html::a('<i class="fa fa-pencil text-primary"></i>', ['/engineering/mdr/update', 'id' => $model->mdr_id], [
                            'title' => 'Update',
                        ]);
                    },
                    'delete' => function($url, $model) {
                        return Html::a('<i class="fa fa-trash text-danger"></i>', $url, [
                            'data-method' => 'post',
                            'data-confirm' => 'Are you sure you want to delete this document?',
                            'title' => 'Delete',
                        ]);
                    },
                ],
            ],
        ],
    ]); ?>
    
    <?php Pjax::end(); ?>
</div>

<!-- ============================================ -->
<!-- MDR Create Modal -->
<!-- ============================================ -->
<?php
\yii\bootstrap\Modal::begin([
    'id' => 'mdr-modal',
    'header' => '<h4>Create New Document</h4>',
    'size' => \yii\bootstrap\Modal::SIZE_LARGE,
    'options' => [
        'tabindex' => false,
    ],
]);
Pjax::begin([
    'id' => 'mdr-form-pjax',
]);
Pjax::end();
\yii\bootstrap\Modal::end();
?>

<!-- ============================================ -->
<!-- JavaScript -->
<!-- ============================================ -->
<script>
function showMdrModal() {
    var url = '<?= Yii::$app->urlManager->createUrl(['/engineering/mdr/create']) ?>';
    $.pjax.reload({
        container: '#mdr-form-pjax',
        url: url,
        timeout: false,
        push: false,
        replace: false,
    });
    $('#mdr-modal').modal('show');
    return false;
}

function showImportModal() {
    var url = '<?= Yii::$app->urlManager->createUrl(['/engineering/mdr/import']) ?>';
    $.pjax.reload({
        container: '#mdr-import-pjax',
        url: url,
        timeout: false,
        push: false,
        replace: false,
    });
    $('#mdr-import-modal').modal('show');
    return false;
}

$(document).on('pjax:success', '#mdr-form-pjax', function(event, data, status, xhr, options) {
    try {
        var response = JSON.parse(data);
        if (response.success) {
            $('#mdr-modal').modal('hide');
            $.pjax.reload({
                container: '#mdr-grid-pjax',
                timeout: false,
                push: false,
                replace: false,
            });
        }
    } catch(e) {}
});

$(document).on('pjax:success', '#mdr-import-pjax', function(event, data, status, xhr, options) {
    try {
        var response = JSON.parse(data);
        if (response.success) {
            $('#mdr-import-modal').modal('hide');
            $.pjax.reload({
                container: '#mdr-grid-pjax',
                timeout: false,
                push: false,
                replace: false,
            });
        }
    } catch(e) {}
});
</script>