<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use kartik\widgets\Select2;
use yii\web\JsExpression;

/* @var $this yii\web\View */
/* @var $model app\modules\engineering\models\Mdr */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="mdr-import">

    <?php $form = ActiveForm::begin([
        'action' => ['/engineering/mdr/import'],
        'method' => 'post',
        'options' => [
            /*
             * To avoid issues with Excel file content display inside the form,
             * it's better not to send the form itself via PJAX.
             */
            'data-pjax' => '0',
            'enctype' => 'multipart/form-data',
            'autocomplete' => 'off',
        ],
    ]); ?>

    <div class="row">
        <div class="col-md-12">
            <div class="alert alert-info">
                <i class="fa fa-info-circle"></i>
                First select a project, then download the sample file, fill it out, and upload it.
                <br>
                <small>
                    The file must include the following columns:
                    doc_number, description, doc_type, area, unit, train, stage, discipline, responsible, subcontractor, revision_type, weight, man_hours
                </small>
            </div>
        </div>
    </div>

    <!-- Select Project -->
    <div class="row">
        <div class="col-md-12">
            <?= $form->field($model, 'project_id')->widget(Select2::className(), [
    'data' => $projectArray,
    'options' => [
        'placeholder' => 'Select Project',
        'id' => 'mdr-project-id',
    ],
    'pluginOptions' => [
        'allowClear' => true,
        'dropdownParent' => new JsExpression('$("#mdr-import-modal")'),
    ],
])->label('Project') ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <?= $form->field($model, 'import_file')->fileInput([
                'accept' => '.csv,.xlsx,.xls',
            ])->label('Excel File') ?>
        </div>

        <div class="col-md-4">
<?= Html::a('<i class="fa fa-download"></i> Download Sample File', '#', [
    'class' => 'btn btn-info',
    'style' => 'margin-top: 25px;',
    'target' => '_blank',
    'data-pjax' => '0',
    'id' => 'btn-download-mdr-sample',
    'data-url' => Url::to(['/engineering/mdr/download-sample']),
]) ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12 text-right">
            <div class="form-group">
                <?= Html::submitButton('<i class="fa fa-upload"></i> Upload and Import', [
                    'class' => 'btn btn-success',
                ]) ?>

                <?= Html::button('Cancel', [
                    'class' => 'btn btn-default',
                    'onclick' => '$("#mdr-import-modal").modal("hide");',
                ]) ?>
            </div>
        </div>
    </div>

    <?php ActiveForm::end(); ?>

</div>

<script>
    $('#btn-download-mdr-sample').off('click').on('click', function (e) {
        e.preventDefault();

        var projectId = $('#mdr-project-id').val();

        if (!projectId) {
            alert('Please select a project first.');
            return false;
        }

        var baseUrl = $(this).data('url');

        var separator = baseUrl.indexOf('?') >= 0 ? '&' : '?';

        var downloadUrl = baseUrl + separator + 'project_id=' + encodeURIComponent(projectId);

        window.open(downloadUrl, '_blank');
    });
</script>