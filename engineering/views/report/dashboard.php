<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use kartik\select2\Select2;

/* @var $this yii\web\View */
/* @var $overall array */
/* @var $byDiscipline array */
/* @var $workflowStageDistribution array */
/* @var $statusSummary array */
/* @var $byDocType array */
/* @var $projectId mixed */
/* @var $projectList array */
/* @var $selectedProjectTitle string */
/* @var $insights array */
/* @var $filters array */
/* @var $disciplineOptions array */
/* @var $docTypeOptions array */
/* @var $statusOptions array */
/* @var $workflowOptions array */

$this->title = 'داشبورد گزارشات مدیریتی';

if (!isset($selectedProjectTitle) || $selectedProjectTitle === '') {
    $selectedProjectTitle = 'همه پروژه‌ها';
}

if (!isset($insights) || !is_array($insights)) {
    $insights = [
        'overall_status' => 'تحلیل مدیریتی در دسترس نیست.',
        'top_bottleneck_stage' => null,
        'weakest_discipline' => null,
        'weakest_doc_type' => null,
        'recommendations' => [],
    ];
}

$overallProgress = isset($overall['progress_percent']) ? (float)$overall['progress_percent'] : 0;
$totalDocuments = isset($overall['documents_count']) ? (int)$overall['documents_count'] : 0;
$totalWeight = isset($overall['total_weight']) ? (float)$overall['total_weight'] : 0;
$earnedWeight = isset($overall['earned_weight']) ? (float)$overall['earned_weight'] : 0;

$disciplineLabels = [];
$disciplineProgress = [];
$disciplineMax = null;
$disciplineMin = null;

if (!empty($byDiscipline)) {
    foreach ($byDiscipline as $item) {
        $name = isset($item['discipline_name']) && trim($item['discipline_name']) !== '' ? $item['discipline_name'] : 'نامشخص';
        $progress = isset($item['progress_percent']) ? (float)$item['progress_percent'] : 0;

        $disciplineLabels[] = $name;
        $disciplineProgress[] = $progress;

        if ($disciplineMax === null || $progress > $disciplineMax['progress_percent']) {
            $disciplineMax = [
                'discipline_name' => $name,
                'progress_percent' => $progress,
            ];
        }

        if ($disciplineMin === null || $progress < $disciplineMin['progress_percent']) {
            $disciplineMin = [
                'discipline_name' => $name,
                'progress_percent' => $progress,
            ];
        }
    }
}

$docTypeLabels = [];
$docTypeProgress = [];
$docTypeMax = null;
$docTypeMin = null;

if (!empty($byDocType)) {
    foreach ($byDocType as $item) {
        $name = isset($item['doc_type']) && trim($item['doc_type']) !== '' ? $item['doc_type'] : 'نامشخص';
        $progress = isset($item['progress_percent']) ? (float)$item['progress_percent'] : 0;

        $docTypeLabels[] = $name;
        $docTypeProgress[] = $progress;

        if ($docTypeMax === null || $progress > $docTypeMax['progress_percent']) {
            $docTypeMax = [
                'doc_type' => $name,
                'progress_percent' => $progress,
            ];
        }

        if ($docTypeMin === null || $progress < $docTypeMin['progress_percent']) {
            $docTypeMin = [
                'doc_type' => $name,
                'progress_percent' => $progress,
            ];
        }
    }
}

$workflowLabels = [];
$workflowCounts = [];
$topWorkflowStage = null;

if (!empty($workflowStageDistribution)) {
    foreach ($workflowStageDistribution as $item) {
        $flowCode = isset($item['flow_code']) ? $item['flow_code'] : 'UNKNOWN';
        $documentsCount = isset($item['documents_count']) ? (int)$item['documents_count'] : 0;

        $workflowLabels[] = $flowCode;
        $workflowCounts[] = $documentsCount;

        if ($topWorkflowStage === null || $documentsCount > $topWorkflowStage['documents_count']) {
            $topWorkflowStage = [
                'flow_code' => $flowCode,
                'flow_label' => isset($item['flow_label']) ? $item['flow_label'] : 'نامشخص',
                'documents_count' => $documentsCount,
            ];
        }
    }
}

$disciplineLabelsJson = json_encode($disciplineLabels, JSON_UNESCAPED_UNICODE);
$disciplineProgressJson = json_encode($disciplineProgress, JSON_UNESCAPED_UNICODE);
$docTypeLabelsJson = json_encode($docTypeLabels, JSON_UNESCAPED_UNICODE);
$docTypeProgressJson = json_encode($docTypeProgress, JSON_UNESCAPED_UNICODE);
$workflowLabelsJson = json_encode($workflowLabels, JSON_UNESCAPED_UNICODE);
$workflowCountsJson = json_encode($workflowCounts, JSON_UNESCAPED_UNICODE);

$draftCount = isset($statusSummary['draft']) ? (int)$statusSummary['draft'] : 0;
$underReviewCount = isset($statusSummary['under_review']) ? (int)$statusSummary['under_review'] : 0;
$readyForDccCount = isset($statusSummary['ready_for_dcc']) ? (int)$statusSummary['ready_for_dcc'] : 0;
$transmittedCount = isset($statusSummary['transmitted']) ? (int)$statusSummary['transmitted'] : 0;
$approvedCount = isset($statusSummary['approved']) ? (int)$statusSummary['approved'] : 0;
$afcCount = isset($statusSummary['afc']) ? (int)$statusSummary['afc'] : 0;

$alerts = [];

if ($overallProgress < 25) {
    $alerts[] = [
        'type' => 'danger',
        'title' => 'هشدار پیشرفت پایین',
        'text' => 'درصد پیشرفت کل پایین است و لازم است دیسیپلین‌ها، نوع مدارک و گلوگاه‌های گردش کار سریع‌تر بررسی شوند.',
    ];
} elseif ($overallProgress < 60) {
    $alerts[] = [
        'type' => 'warning',
        'title' => 'پیشرفت متوسط',
        'text' => 'پیشرفت کل در سطح متوسط قرار دارد. تمرکز بر بخش‌های عقب‌مانده می‌تواند رشد کلی داشبورد را بهبود دهد.',
    ];
} else {
    $alerts[] = [
        'type' => 'success',
        'title' => 'وضعیت کلی مناسب',
        'text' => 'پیشرفت کلی قابل قبول است. پیشنهاد می‌شود کنترل دوره‌ای و پایش ریسک‌ها ادامه یابد.',
    ];
}

if ($draftCount > 0) {
    $alerts[] = [
        'type' => 'warning',
        'title' => 'تجمع مدارک Draft',
        'text' => 'تعداد مدارک در وضعیت Draft قابل توجه است. این موضوع می‌تواند نشانه کندی در تولید اولیه مدارک باشد.',
    ];
}

if ($topWorkflowStage !== null && $topWorkflowStage['documents_count'] > 0) {
    $alerts[] = [
        'type' => 'info',
        'title' => 'گلوگاه محتمل گردش کار',
        'text' => 'بیشترین تجمع مدارک در مرحله "' . $topWorkflowStage['flow_label'] . '" مشاهده شده است.',
    ];
}

$this->registerJsFile('https://cdn.jsdelivr.net/npm/chart.js@2.9.4/dist/Chart.min.js', [
 
    'position' => \yii\web\View::POS_END,
]);
?>

<style>
    .dashboard-wrapper {
    padding: 15px 0 35px 0;
    direction: rtl;
    text-align: right;
}

.dashboard-wrapper .row,
.dashboard-wrapper .panel,
.dashboard-wrapper .panel-heading,
.dashboard-wrapper .panel-body,
.dashboard-wrapper .filter-panel,
.dashboard-wrapper .info-panel,
.dashboard-wrapper .alerts-panel,
.dashboard-wrapper .help-card,
.dashboard-wrapper .insight-box,
.dashboard-wrapper .summary-mini-box,
.dashboard-wrapper .project-info-box {
    direction: rtl;
    text-align: right;
}

.dashboard-wrapper .table {
    direction: rtl;
}

.dashboard-wrapper .table th,
.dashboard-wrapper .table td {
    text-align: right;
}

.dashboard-wrapper .text-center {
    text-align: center !important;
}

.dashboard-wrapper h1,
.dashboard-wrapper h2,
.dashboard-wrapper h3,
.dashboard-wrapper h4,
.dashboard-wrapper h5,
.dashboard-wrapper p,
.dashboard-wrapper div,
.dashboard-wrapper span,
.dashboard-wrapper label,
.dashboard-wrapper li {
    direction: rtl;
}

.select2-container--krajee,
.select2-container--default {
    direction: rtl !important;
    text-align: right !important;
}

.select2-container .select2-selection--single .select2-selection__rendered {
    text-align: right !important;
}

.dashboard-top-action {
    text-align: left;
}

@media (max-width: 991px) {
    .dashboard-top-action {
        text-align: right;
    }
}
.dashboard-wrapper {
    padding: 15px 0 35px 0;
}

.dashboard-hero {
    background: linear-gradient(135deg, #102a43 0%, #1f4f82 50%, #2f75b5 100%);
    color: #fff;
    border-radius: 18px;
    padding: 30px;
    margin-bottom: 25px;
    box-shadow: 0 12px 28px rgba(16, 42, 67, 0.18);
    position: relative;
    overflow: hidden;
}

.dashboard-hero:before {
    content: "";
    position: absolute;
    width: 220px;
    height: 220px;
    left: -60px;
    top: -80px;
    background: rgba(255,255,255,0.08);
    border-radius: 50%;
}

.dashboard-hero:after {
    content: "";
    position: absolute;
    width: 180px;
    height: 180px;
    left: 120px;
    bottom: -90px;
    background: rgba(255,255,255,0.06);
    border-radius: 50%;
}

.dashboard-hero-content {
    position: relative;
    z-index: 2;
}

.dashboard-hero-title {
    margin: 0 0 10px 0;
    font-size: 30px;
    font-weight: bold;
}

.dashboard-hero-subtitle {
    margin: 0;
    font-size: 14px;
    line-height: 2;
    opacity: 0.96;
}

.hero-badge {
    display: inline-block;
    margin-top: 16px;
    padding: 8px 15px;
    border-radius: 30px;
    background: rgba(255,255,255,0.14);
    font-size: 13px;
    font-weight: bold;
}

.dashboard-top-action {
    text-align: left;
    position: relative;
    z-index: 2;
    margin-top: 10px;
}

.filter-panel,
.info-panel,
.dashboard-panel,
.alerts-panel {
    background: #fff;
    border-radius: 18px;
    box-shadow: 0 10px 24px rgba(15, 23, 42, 0.08);
    border: 1px solid #edf2f7;
    margin-bottom: 25px;
    overflow: hidden;
}

.filter-panel-header,
.info-panel-header,
.panel-clean-header {
    padding: 17px 22px;
    border-bottom: 1px solid #edf2f7;
    background: #fff;
}

.filter-panel-title,
.info-panel-title,
.panel-clean-title {
    margin: 0;
    font-size: 18px;
    font-weight: bold;
    color: #17324d;
}

.filter-panel-body,
.info-panel-body,
.panel-clean-body {
    padding: 22px;
}

.control-label-custom {
    display: block;
    margin-bottom: 8px;
    color: #17324d;
    font-weight: bold;
}

.small-note {
    margin-top: 8px;
    font-size: 12px;
    color: #718096;
}

.project-info-box {
    background: linear-gradient(135deg, #f8fbff 0%, #eef6fd 100%);
    border: 1px solid #dbeaf7;
    border-radius: 14px;
    padding: 14px 16px;
    min-height: 82px;
}

.project-info-label {
    font-size: 12px;
    color: #718096;
    margin-bottom: 5px;
}

.project-info-value {
    font-size: 16px;
    line-height: 1.9;
    font-weight: bold;
    color: #17324d;
}

.btn-dashboard {
    min-width: 120px;
}

.kpi-box {
    border-radius: 16px;
    padding: 18px 18px;
    color: #fff;
    margin-bottom: 20px;
    box-shadow: 0 10px 24px rgba(15, 23, 42, 0.10);
    min-height: 128px;
    position: relative;
    overflow: hidden;
}

.kpi-box:before {
    content: "";
    position: absolute;
    left: -18px;
    top: -18px;
    width: 86px;
    height: 86px;
    background: rgba(255,255,255,0.10);
    border-radius: 50%;
}

.kpi-box:after {
    content: "";
    position: absolute;
    left: 55px;
    bottom: -24px;
    width: 68px;
    height: 68px;
    background: rgba(255,255,255,0.06);
    border-radius: 50%;
}

.kpi-title {
    position: relative;
    z-index: 2;
    font-size: 13px;
    margin-bottom: 10px;
    opacity: 0.95;
}

.kpi-value {
    position: relative;
    z-index: 2;
    font-size: 31px;
    font-weight: bold;
    line-height: 1.2;
}

.kpi-subtitle {
    position: relative;
    z-index: 2;
    font-size: 12px;
    margin-top: 8px;
    opacity: 0.90;
}

.kpi-blue { background: linear-gradient(135deg, #1565c0, #42a5f5); }
.kpi-green { background: linear-gradient(135deg, #2e7d32, #66bb6a); }
.kpi-cyan { background: linear-gradient(135deg, #00838f, #26c6da); }
.kpi-orange { background: linear-gradient(135deg, #ef6c00, #ffa726); }
.kpi-gray { background: linear-gradient(135deg, #455a64, #78909c); }
.kpi-indigo { background: linear-gradient(135deg, #3949ab, #7986cb); }
.kpi-yellow { background: linear-gradient(135deg, #f9a825, #ffd54f); color: #333; }
.kpi-red { background: linear-gradient(135deg, #c62828, #ef5350); }
.kpi-emerald { background: linear-gradient(135deg, #1b5e20, #43a047); }

.alert-item {
    border-radius: 14px;
    padding: 14px 16px;
    margin-bottom: 12px;
    border: 1px solid transparent;
}

.alert-item:last-child {
    margin-bottom: 0;
}

.alert-item-danger {
    background: #fff5f5;
    border-color: #fed7d7;
}

.alert-item-warning {
    background: #fffaf0;
    border-color: #fbd38d;
}

.alert-item-success {
    background: #f0fff4;
    border-color: #9ae6b4;
}

.alert-item-info {
    background: #f0f9ff;
    border-color: #bee3f8;
}

.alert-item-title {
    font-weight: bold;
    margin-bottom: 6px;
    color: #17324d;
}

.alert-item-text {
    color: #4a5568;
    line-height: 1.9;
    font-size: 13px;
}

.help-card {
    background: #f8fbff;
    border: 1px solid #ddeefe;
    border-radius: 14px;
    padding: 16px;
    margin-bottom: 15px;
    min-height: 168px;
}

.help-card-title {
    font-size: 15px;
    font-weight: bold;
    color: #1565c0;
    margin-bottom: 10px;
}

.help-card-text {
    color: #4e5d6c;
    line-height: 2;
    font-size: 13px;
}

.insight-box {
    background: linear-gradient(135deg, #fafcff 0%, #eef6fc 100%);
    border: 1px solid #dceaf7;
    border-radius: 14px;
    padding: 16px;
    margin-bottom: 15px;
    min-height: 160px;
}

.insight-title {
    font-size: 14px;
    font-weight: bold;
    color: #17324d;
    margin-bottom: 8px;
}

.insight-text {
    font-size: 13px;
    line-height: 2;
    color: #4e5d6c;
}

.recommendation-list {
    margin: 0;
    padding-right: 18px;
}

.recommendation-list li {
    margin-bottom: 10px;
    line-height: 2;
    color: #4e5d6c;
}

.highlight-badge {
    display: inline-block;
    padding: 6px 11px;
    background: #e8f2ff;
    color: #1565c0;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
}

.dashboard-panel {
    border: none;
}

.dashboard-panel .panel-heading {
    border-bottom: 1px solid #edf2f7;
    background: #fff;
    padding: 17px 22px;
}

.dashboard-panel .panel-body {
    background: #fff;
    padding: 22px;
}

.dashboard-section-title {
    margin: 0;
    font-size: 18px;
    font-weight: bold;
    color: #17324d;
}

.dashboard-section-subtitle {
    margin-top: 6px;
    color: #718096;
    font-size: 12px;
}

.chart-container {
    position: relative;
    height: 360px;
}

.summary-mini-box {
    background: #f8fbff;
    border: 1px solid #e1edf7;
    border-radius: 14px;
    padding: 14px 16px;
    margin-bottom: 16px;
}

.summary-mini-title {
    font-size: 12px;
    color: #718096;
    margin-bottom: 5px;
}

.summary-mini-value {
    font-size: 16px;
    color: #17324d;
    font-weight: bold;
}

.progress-line {
    width: 100%;
    height: 10px;
    border-radius: 10px;
    background: #edf2f7;
    overflow: hidden;
    margin-top: 6px;
}

.progress-line-bar {
    height: 10px;
    border-radius: 10px;
}

.progress-line-blue {
    background: linear-gradient(90deg, #1976d2, #42a5f5);
}

.progress-line-orange {
    background: linear-gradient(90deg, #ef6c00, #ffb74d);
}

.progress-line-green {
    background: linear-gradient(90deg, #2e7d32, #66bb6a);
}

.table thead tr th {
    background: #f8fafc !important;
    color: #17324d;
    font-weight: bold;
    vertical-align: middle !important;
    text-align: center;
}

.table tbody tr td {
    vertical-align: middle !important;
}

.table tbody tr:hover {
    background: #fbfdff;
}

.percent-badge {
    display: inline-block;
    min-width: 72px;
    text-align: center;
    padding: 6px 10px;
    border-radius: 20px;
    background: #e8f2ff;
    color: #1565c0;
    font-weight: bold;
}

.empty-state {
    text-align: center;
    color: #7b8794;
    padding: 40px 10px;
    font-size: 14px;
}

.table-responsive {
    border-radius: 12px;
}

.select2-container--krajee .select2-selection {
    border-radius: 10px;
}

@media (max-width: 991px) {
    .dashboard-top-action {
        text-align: right;
        margin-top: 20px;
    }

    .chart-container {
        height: 320px;
    }

    .help-card,
    .insight-box {
        min-height: auto;
    }
}
</style>

<div class="dashboard-wrapper">

    <div class="dashboard-hero">
        <div class="row dashboard-hero-content">
            <div class="col-md-8">
                <h1 class="dashboard-hero-title"><?= Html::encode($this->title) ?></h1>
                <p class="dashboard-hero-subtitle">
                    این داشبورد برای پایش مدیریتی مدارک مهندسی طراحی شده است و بر اساس آخرین Revision هر مدرک،
                    وزن مستندات، وضعیت فعلی و مرحله جاری گردش کار، تصویری سریع و تحلیلی از وضعیت پروژه ارائه می‌دهد.
                </p>
                <div class="hero-badge">
                    پروژه انتخاب‌شده: <?= Html::encode($selectedProjectTitle) ?>
                </div>
            </div>
            <div class="col-md-4 dashboard-top-action">
                <?= Html::a('<i class="fa fa-arrow-left"></i> بازگشت به لیست', ['/engineering/workflow-progress-map/list'], [
                    'class' => 'btn btn-warning btn-lg',
                ]) ?>
            </div>
        </div>
    </div>

 <div class="filter-panel">
    <div class="filter-panel-header">
        <h3 class="filter-panel-title">فیلتر گزارش</h3>
    </div>

    <div class="filter-panel-body">
        <?php $form = ActiveForm::begin([
            'method' => 'get',
            'action' => Url::to(['/engineering/report/dashboard']),
        ]); ?>

        <div class="row">
            <div class="col-md-4 col-sm-6">
                <label class="control-label-custom">انتخاب پروژه</label>
                <?= Select2::widget([
                    'name' => 'project_id',
                    'value' => isset($filters['project_id']) ? $filters['project_id'] : '',
                    'data' => $projectList,
                    'options' => [
                        'placeholder' => 'همه پروژه‌ها ...',
                    ],
                    'pluginOptions' => [
                        'allowClear' => true,
                        'dir' => 'rtl',
                    ],
                ]) ?>
                <div class="small-note">برای جستجوی سریع، بخشی از نام پروژه را تایپ کنید.</div>
            </div>

            <div class="col-md-4 col-sm-6">
                <label class="control-label-custom">دیسیپلین</label>
                <?= Select2::widget([
                    'name' => 'discipline',
                    'value' => isset($filters['discipline']) ? $filters['discipline'] : '',
                    'data' => $disciplineOptions,
                    'options' => [
                        'placeholder' => 'همه دیسیپلین‌ها ...',
                    ],
                    'pluginOptions' => [
                        'allowClear' => true,
                        'dir' => 'rtl',
                    ],
                ]) ?>
            </div>

            <div class="col-md-4 col-sm-6">
                <label class="control-label-custom">نوع مدرک</label>
                <?= Select2::widget([
                    'name' => 'doc_type',
                    'value' => isset($filters['doc_type']) ? $filters['doc_type'] : '',
                    'data' => $docTypeOptions,
                    'options' => [
                        'placeholder' => 'همه نوع‌مدرک‌ها ...',
                    ],
                    'pluginOptions' => [
                        'allowClear' => true,
                        'dir' => 'rtl',
                    ],
                ]) ?>
            </div>
        </div>

        <div class="row" style="margin-top: 15px;">
            <div class="col-md-4 col-sm-6">
                <label class="control-label-custom">وضعیت</label>
                <?= Select2::widget([
                    'name' => 'status',
                    'value' => isset($filters['status']) ? $filters['status'] : '',
                    'data' => $statusOptions,
                    'options' => [
                        'placeholder' => 'همه وضعیت‌ها ...',
                    ],
                    'pluginOptions' => [
                        'allowClear' => true,
                        'dir' => 'rtl',
                    ],
                ]) ?>
            </div>

            <div class="col-md-4 col-sm-6">
                <label class="control-label-custom">مرحله گردش کار</label>
                <?= Select2::widget([
                    'name' => 'flow_id',
                    'value' => isset($filters['flow_id']) ? $filters['flow_id'] : '',
                    'data' => $workflowOptions,
                    'options' => [
                        'placeholder' => 'همه مراحل ...',
                    ],
                    'pluginOptions' => [
                        'allowClear' => true,
                        'dir' => 'rtl',
                    ],
                ]) ?>
            </div>

            <div class="col-md-4 col-sm-12">
                <label class="control-label-custom">پروژه جاری در داشبورد</label>
                <div class="project-info-box">
                    <div class="project-info-label">نام پروژه فعال</div>
                    <div class="project-info-value">
                        <?= Html::encode($selectedProjectTitle ? $selectedProjectTitle : 'همه پروژه‌ها') ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="row" style="margin-top: 20px;">
            <div class="col-md-12">
                <?= Html::submitButton('<i class="fa fa-filter"></i> اعمال فیلتر', [
                    'class' => 'btn btn-primary btn-dashboard'
                ]) ?>

                <?= Html::a('<i class="fa fa-refresh"></i> حذف فیلتر', ['/engineering/report/dashboard'], [
                    'class' => 'btn btn-default btn-dashboard'
                ]) ?>
            </div>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>

    <div class="alerts-panel">
        <div class="panel-clean-header">
            <h3 class="panel-clean-title">هشدارها و نکات مدیریتی</h3>
        </div>
        <div class="panel-clean-body">
            <?php if (!empty($alerts)): ?>
                <?php foreach ($alerts as $alert): ?>
                    <div class="alert-item alert-item-<?= Html::encode($alert['type']) ?>">
                        <div class="alert-item-title"><?= Html::encode($alert['title']) ?></div>
                        <div class="alert-item-text"><?= Html::encode($alert['text']) ?></div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state">هشدار مدیریتی خاصی برای نمایش وجود ندارد.</div>
            <?php endif; ?>
        </div>
    </div>

    <div class="info-panel">
        <div class="info-panel-header">
            <h3 class="info-panel-title">راهنمای استفاده از داشبورد</h3>
        </div>
        <div class="info-panel-body">
            <div class="row">
                <div class="col-md-3 col-sm-6">
                    <div class="help-card">
                        <div class="help-card-title">درصد پیشرفت کل</div>
                        <div class="help-card-text">
                            این شاخص وضعیت کلی پیشرفت مدارک را بر اساس وزن واقعی هر مدرک نشان می‌دهد.
                            برای سنجش سریع بلوغ مستندسازی پروژه و مقایسه دوره‌ای پروژه‌ها بسیار کاربردی است.
                        </div>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6">
                    <div class="help-card">
                        <div class="help-card-title">پیشرفت به تفکیک دیسیپلین</div>
                        <div class="help-card-text">
                            این بخش کمک می‌کند مشخص شود کدام تیم مهندسی جلوتر یا عقب‌تر از سایر بخش‌ها حرکت می‌کند.
                            برای پیگیری Lead هر دیسیپلین بسیار ارزشمند است.
                        </div>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6">
                    <div class="help-card">
                        <div class="help-card-title">پیشرفت به تفکیک نوع مدرک</div>
                        <div class="help-card-text">
                            این نمودار برای شناخت وضعیت Drawing، Datasheet، Calculation، Specification و سایر انواع مدرک مفید است.
                            از این طریق می‌توان فهمید کدام نوع سند نیاز به تمرکز بیشتری دارد.
                        </div>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6">
                    <div class="help-card">
                        <div class="help-card-title">توزیع مراحل گردش کار</div>
                        <div class="help-card-text">
                            این بخش نشان می‌دهد مدارک در کدام مرحله تجمع پیدا کرده‌اند.
                            تمرکز زیاد در یک مرحله معمولاً نشانه backlog یا گلوگاه در همان نقطه از فرآیند است.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="info-panel">
        <div class="info-panel-header">
            <h3 class="info-panel-title">تحلیل و اقدام پیشنهادی مدیریتی</h3>
        </div>
        <div class="info-panel-body">
            <div class="row">
                <div class="col-md-3 col-sm-6">
                    <div class="insight-box">
                        <div class="insight-title">وضعیت کلی</div>
                        <div class="insight-text">
                            <?= Html::encode(isset($insights['overall_status']) ? $insights['overall_status'] : 'تحلیلی موجود نیست.') ?>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6">
                    <div class="insight-box">
                        <div class="insight-title">گلوگاه اصلی گردش کار</div>
                        <div class="insight-text">
                            <?php if (!empty($insights['top_bottleneck_stage'])): ?>
                                <span class="highlight-badge">
                                    <?= Html::encode($insights['top_bottleneck_stage']['flow_label']) ?>
                                </span>
                                <br><br>
                                تعداد مدارک: <?= (int)$insights['top_bottleneck_stage']['documents_count'] ?>
                            <?php else: ?>
                                اطلاعاتی برای تشخیص گلوگاه موجود نیست.
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6">
                    <div class="insight-box">
                        <div class="insight-title">بهترین دیسیپلین</div>
                        <div class="insight-text">
                            <?php if (!empty($disciplineMax)): ?>
                                <span class="highlight-badge">
                                    <?= Html::encode($disciplineMax['discipline_name']) ?>
                                </span>
                                <br><br>
                                درصد پیشرفت: <?= $disciplineMax['progress_percent'] ?>%
                            <?php else: ?>
                                اطلاعات کافی موجود نیست.
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6">
                    <div class="insight-box">
                        <div class="insight-title">ضعیف‌ترین دیسیپلین</div>
                        <div class="insight-text">
                            <?php if (!empty($insights['weakest_discipline'])): ?>
                                <span class="highlight-badge">
                                    <?= Html::encode($insights['weakest_discipline']['discipline_name']) ?>
                                </span>
                                <br><br>
                                درصد پیشرفت: <?= (float)$insights['weakest_discipline']['progress_percent'] ?>%
                            <?php else: ?>
                                اطلاعات کافی موجود نیست.
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-3 col-sm-6">
                    <div class="insight-box">
                        <div class="insight-title">بهترین نوع مدرک</div>
                        <div class="insight-text">
                            <?php if (!empty($docTypeMax)): ?>
                                <span class="highlight-badge">
                                    <?= Html::encode($docTypeMax['doc_type']) ?>
                                </span>
                                <br><br>
                                درصد پیشرفت: <?= $docTypeMax['progress_percent'] ?>%
                            <?php else: ?>
                                اطلاعات کافی موجود نیست.
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6">
                    <div class="insight-box">
                        <div class="insight-title">ضعیف‌ترین نوع مدرک</div>
                        <div class="insight-text">
                            <?php if (!empty($insights['weakest_doc_type'])): ?>
                                <span class="highlight-badge">
                                    <?= Html::encode($insights['weakest_doc_type']['doc_type']) ?>
                                </span>
                                <br><br>
                                درصد پیشرفت: <?= (float)$insights['weakest_doc_type']['progress_percent'] ?>%
                            <?php else: ?>
                                اطلاعات کافی موجود نیست.
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-sm-12">
                    <div class="insight-box">
                        <div class="insight-title">اقدامات پیشنهادی</div>
                        <div class="insight-text">
                            <?php if (!empty($insights['recommendations'])): ?>
                                <ul class="recommendation-list">
                                    <?php foreach ($insights['recommendations'] as $recommendation): ?>
                                        <li><?= Html::encode($recommendation) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php else: ?>
                                اقدام پیشنهادی خاصی ثبت نشده است.
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-3 col-sm-6">
            <div class="kpi-box kpi-blue">
                <div class="kpi-title">درصد پیشرفت کل</div>
                <div class="kpi-value"><?= $overallProgress ?>%</div>
                <div class="kpi-subtitle">Weighted Progress</div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="kpi-box kpi-green">
                <div class="kpi-title">تعداد کل مدارک</div>
                <div class="kpi-value"><?= $totalDocuments ?></div>
                <div class="kpi-subtitle">Latest Revision Count</div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="kpi-box kpi-cyan">
                <div class="kpi-title">مجموع وزن مدارک</div>
                <div class="kpi-value"><?= $totalWeight ?></div>
                <div class="kpi-subtitle">Total Weight</div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="kpi-box kpi-orange">
                <div class="kpi-title">وزن کسب‌شده</div>
                <div class="kpi-value"><?= $earnedWeight ?></div>
                <div class="kpi-subtitle">Earned Weight</div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-2 col-sm-4">
            <div class="kpi-box kpi-gray">
                <div class="kpi-title">Draft</div>
                <div class="kpi-value"><?= $draftCount ?></div>
            </div>
        </div>

        <div class="col-md-2 col-sm-4">
            <div class="kpi-box kpi-indigo">
                <div class="kpi-title">Under Review</div>
                <div class="kpi-value"><?= $underReviewCount ?></div>
            </div>
        </div>

        <div class="col-md-2 col-sm-4">
            <div class="kpi-box kpi-blue">
                <div class="kpi-title">Ready For DCC</div>
                <div class="kpi-value"><?= $readyForDccCount ?></div>
            </div>
        </div>

        <div class="col-md-2 col-sm-4">
            <div class="kpi-box kpi-yellow">
                <div class="kpi-title">Transmitted</div>
                <div class="kpi-value"><?= $transmittedCount ?></div>
            </div>
        </div>

        <div class="col-md-2 col-sm-4">
            <div class="kpi-box kpi-emerald">
                <div class="kpi-title">Approved</div>
                <div class="kpi-value"><?= $approvedCount ?></div>
            </div>
        </div>

        <div class="col-md-2 col-sm-4">
            <div class="kpi-box kpi-red">
                <div class="kpi-title">AFC</div>
                <div class="kpi-value"><?= $afcCount ?></div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="summary-mini-box">
                <div class="summary-mini-title">بهترین دیسیپلین</div>
                <div class="summary-mini-value">
                    <?= !empty($disciplineMax) ? Html::encode($disciplineMax['discipline_name']) . ' - ' . $disciplineMax['progress_percent'] . '%' : '---' ?>
                </div>
                <?php if (!empty($disciplineMax)): ?>
                    <div class="progress-line">
                        <div class="progress-line-bar progress-line-green" style="width: <?= (float)$disciplineMax['progress_percent'] ?>%;"></div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-md-4">
            <div class="summary-mini-box">
                <div class="summary-mini-title">ضعیف‌ترین دیسیپلین</div>
                <div class="summary-mini-value">
                    <?= !empty($insights['weakest_discipline']) ? Html::encode($insights['weakest_discipline']['discipline_name']) . ' - ' . $insights['weakest_discipline']['progress_percent'] . '%' : '---' ?>
                </div>
                <?php if (!empty($insights['weakest_discipline'])): ?>
                    <div class="progress-line">
                        <div class="progress-line-bar progress-line-orange" style="width: <?= (float)$insights['weakest_discipline']['progress_percent'] ?>%;"></div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-md-4">
            <div class="summary-mini-box">
                <div class="summary-mini-title">پرازدحام‌ترین مرحله گردش کار</div>
                <div class="summary-mini-value">
                    <?= $topWorkflowStage !== null ? Html::encode($topWorkflowStage['flow_label']) . ' - ' . $topWorkflowStage['documents_count'] . ' مدرک' : '---' ?>
                </div>
                <?php if ($topWorkflowStage !== null && $totalDocuments > 0): ?>
                    <?php $workflowWidth = round(($topWorkflowStage['documents_count'] / $totalDocuments) * 100, 2); ?>
                    <div class="progress-line">
                        <div class="progress-line-bar progress-line-blue" style="width: <?= $workflowWidth ?>%;"></div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="panel dashboard-panel">
        <div class="panel-heading">
            <h3 class="dashboard-section-title">نمودار پیشرفت به تفکیک دیسیپلین</h3>
            <div class="dashboard-section-subtitle">برای تشخیص سریع دیسیپلین‌های پیشرو و عقب‌مانده</div>
        </div>
        <div class="panel-body">
            <?php if (!empty($byDiscipline)): ?>
                <div class="chart-container">
                    <canvas id="disciplineProgressChart"></canvas>
                </div>
            <?php else: ?>
                <div class="empty-state">داده‌ای برای نمایش نمودار دیسیپلین وجود ندارد.</div>
            <?php endif; ?>
        </div>
    </div>

    <div class="panel dashboard-panel">
        <div class="panel-heading">
            <h3 class="dashboard-section-title">پیشرفت وزنی به تفکیک دیسیپلین</h3>
            <div class="dashboard-section-subtitle">مبنایی برای پیگیری عملکرد تیم‌های مهندسی</div>
        </div>
        <div class="panel-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-striped">
                    <thead>
                        <tr>
                            <th style="width: 70px;">ردیف</th>
                            <th>دیسیپلین</th>
                            <th>تعداد مدارک</th>
                            <th>مجموع وزن</th>
                            <th>وزن کسب‌شده</th>
                            <th>درصد پیشرفت</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($byDiscipline)): ?>
                            <?php foreach ($byDiscipline as $index => $item): ?>
                                <?php
                                $disciplineName = isset($item['discipline_name']) ? $item['discipline_name'] : 'نامشخص';
                                $disciplinePercent = isset($item['progress_percent']) ? (float)$item['progress_percent'] : 0;
                                ?>
                                <tr>
                                    <td class="text-center"><?= $index + 1 ?></td>
                                    <td><?= Html::encode($disciplineName) ?></td>
                                    <td class="text-center"><?= isset($item['documents_count']) ? $item['documents_count'] : 0 ?></td>
                                    <td class="text-center"><?= isset($item['total_weight']) ? $item['total_weight'] : 0 ?></td>
                                    <td class="text-center"><?= isset($item['earned_weight']) ? $item['earned_weight'] : 0 ?></td>
                                    <td class="text-center">
                                        <span class="percent-badge"><?= $disciplinePercent ?>%</span>
                                        <div class="progress-line">
                                            <div class="progress-line-bar progress-line-blue" style="width: <?= $disciplinePercent ?>%;"></div>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center">داده‌ای یافت نشد.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="panel dashboard-panel">
    <div class="panel-heading">
        <h3 class="dashboard-section-title">پیشرفت به تفکیک مسئول</h3>
        <div class="dashboard-section-subtitle">
            تحلیل درصد پیشرفت وزنی مدارک بر اساس Responsible
        </div>
    </div>

    <div class="panel-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead>
                    <tr>
                        <th style="width: 60px;">ردیف</th>
                        <th>مسئول</th>
                        <th>تعداد مدارک</th>
                        <th>وزن کل</th>
                        <th>وزن کسب‌شده</th>
                        <th>درصد پیشرفت</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($byResponsible)): ?>
                        <?php foreach ($byResponsible as $index => $item): ?>
                            <tr>
                                <td class="text-center"><?= $index + 1 ?></td>
                                <td><?= Html::encode($item['responsible']) ?></td>
                                <td class="text-center"><?= (int) $item['documents_count'] ?></td>
                                <td class="text-center"><?= number_format((float) $item['total_weight'], 2) ?></td>
                                <td class="text-center"><?= number_format((float) $item['earned_weight'], 2) ?></td>
                                <td class="text-center">
                                    <span class="label label-primary">
                                        <?= number_format((float) $item['progress_percent'], 2) ?>%
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center">داده‌ای برای نمایش وجود ندارد.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
    <div class="panel dashboard-panel">
        <div class="panel-heading">
            <h3 class="dashboard-section-title">نمودار پیشرفت به تفکیک نوع مدرک</h3>
            <div class="dashboard-section-subtitle">برای شناسایی دسته‌های مستندی که نیازمند تمرکز بیشتر هستند</div>
        </div>
        <div class="panel-body">
            <?php if (!empty($byDocType)): ?>
                <div class="chart-container">
                    <canvas id="docTypeProgressChart"></canvas>
                </div>
            <?php else: ?>
                <div class="empty-state">داده‌ای برای نمایش نمودار نوع مدرک وجود ندارد.</div>
            <?php endif; ?>
        </div>
    </div>

    <div class="panel dashboard-panel">
        <div class="panel-heading">
            <h3 class="dashboard-section-title">پیشرفت وزنی به تفکیک نوع مدرک</h3>
            <div class="dashboard-section-subtitle">برای تحلیل عملکرد انواع مختلف مدارک در پروژه</div>
        </div>
        <div class="panel-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-striped">
                    <thead>
                        <tr>
                            <th style="width: 70px;">ردیف</th>
                            <th>نوع مدرک</th>
                            <th>تعداد مدارک</th>
                            <th>مجموع وزن</th>
                            <th>وزن کسب‌شده</th>
                            <th>درصد پیشرفت</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($byDocType)): ?>
                            <?php foreach ($byDocType as $index => $item): ?>
                                <?php
                                $docTypeName = isset($item['doc_type']) ? $item['doc_type'] : 'نامشخص';
                                $docTypePercent = isset($item['progress_percent']) ? (float)$item['progress_percent'] : 0;
                                ?>
                                <tr>
                                    <td class="text-center"><?= $index + 1 ?></td>
                                    <td><?= Html::encode($docTypeName) ?></td>
                                    <td class="text-center"><?= isset($item['documents_count']) ? $item['documents_count'] : 0 ?></td>
                                    <td class="text-center"><?= isset($item['total_weight']) ? $item['total_weight'] : 0 ?></td>
                                    <td class="text-center"><?= isset($item['earned_weight']) ? $item['earned_weight'] : 0 ?></td>
                                    <td class="text-center">
                                        <span class="percent-badge"><?= $docTypePercent ?>%</span>
                                        <div class="progress-line">
                                            <div class="progress-line-bar progress-line-orange" style="width: <?= $docTypePercent ?>%;"></div>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center">داده‌ای یافت نشد.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="panel dashboard-panel">
                <div class="panel-heading">
                    <h3 class="dashboard-section-title">نمودار توزیع مراحل گردش کار</h3>
                    <div class="dashboard-section-subtitle">برای شناسایی گلوگاه‌ها و تراکم مدارک در فرآیند گردش</div>
                </div>
                <div class="panel-body">
                    <?php if (!empty($workflowStageDistribution)): ?>
                        <div class="chart-container">
                            <canvas id="workflowStageChart"></canvas>
                        </div>
                    <?php else: ?>
                        <div class="empty-state">داده‌ای برای نمایش نمودار گردش کار وجود ندارد.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="panel dashboard-panel">
                <div class="panel-heading">
                    <h3 class="dashboard-section-title">جدول توزیع مراحل گردش کار</h3>
                    <div class="dashboard-section-subtitle">برای تحلیل دقیق مرحله‌های فعال و پُرتجمع</div>
                </div>
                <div class="panel-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-striped">
                            <thead>
                                <tr>
                                    <th style="width: 70px;">ردیف</th>
                                    <th>کد مرحله</th>
                                    <th>عنوان مرحله</th>
                                    <th>تعداد مدارک</th>
                                    <th>مجموع وزن</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($workflowStageDistribution)): ?>
                                    <?php foreach ($workflowStageDistribution as $index => $item): ?>
                                        <tr>
                                            <td class="text-center"><?= $index + 1 ?></td>
                                            <td class="text-center"><?= Html::encode(isset($item['flow_code']) ? $item['flow_code'] : 'UNKNOWN') ?></td>
                                            <td><?= Html::encode(isset($item['flow_label']) ? $item['flow_label'] : 'نامشخص') ?></td>
                                            <td class="text-center"><?= isset($item['documents_count']) ? $item['documents_count'] : 0 ?></td>
                                            <td class="text-center"><?= isset($item['total_weight']) ? $item['total_weight'] : 0 ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center">داده‌ای یافت نشد.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
window.onload = function () {
    if (typeof Chart === 'undefined') {
        console.log('Chart.js بارگذاری نشده است.');
        return;
    }

    var disciplineLabels = <?= $disciplineLabelsJson ? $disciplineLabelsJson : '[]' ?>;
    var disciplineProgress = <?= $disciplineProgressJson ? $disciplineProgressJson : '[]' ?>;

    var docTypeLabels = <?= $docTypeLabelsJson ? $docTypeLabelsJson : '[]' ?>;
    var docTypeProgress = <?= $docTypeProgressJson ? $docTypeProgressJson : '[]' ?>;

    var workflowLabels = <?= $workflowLabelsJson ? $workflowLabelsJson : '[]' ?>;
    var workflowCounts = <?= $workflowCountsJson ? $workflowCountsJson : '[]' ?>;

    function buildBarChart(canvasId, labels, data, datasetLabel, backgroundColor, borderColor) {
        var canvas = document.getElementById(canvasId);
        if (!canvas || !labels || !labels.length) {
            return;
        }

        new Chart(canvas.getContext('2d'), {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: datasetLabel,
                    data: data,
                    backgroundColor: backgroundColor,
                    borderColor: borderColor,
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                legend: {
                    display: true
                },
                scales: {
                    yAxes: [{
                        ticks: {
                            beginAtZero: true,
                            max: 100
                        }
                    }]
                }
            }
        });
    }

    function buildDoughnutChart(canvasId, labels, data) {
        var canvas = document.getElementById(canvasId);
        if (!canvas || !labels || !labels.length) {
            return;
        }

        new Chart(canvas.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: data,
                    backgroundColor: [
                        '#1e88e5',
                        '#26a69a',
                        '#ffb300',
                        '#ef5350',
                        '#8e24aa',
                        '#fb8c00',
                        '#7cb342',
                        '#546e7a',
                        '#d81b60',
                        '#6d4c41',
                        '#039be5',
                        '#00897b'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                legend: {
                    position: 'bottom'
                }
            }
        });
    }

    buildBarChart(
        'disciplineProgressChart',
        disciplineLabels,
        disciplineProgress,
        'درصد پیشرفت دیسیپلین',
        'rgba(30, 136, 229, 0.65)',
        'rgba(30, 136, 229, 1)'
    );

    buildBarChart(
        'docTypeProgressChart',
        docTypeLabels,
        docTypeProgress,
        'درصد پیشرفت نوع مدرک',
        'rgba(251, 140, 0, 0.65)',
        'rgba(251, 140, 0, 1)'
    );

    buildDoughnutChart(
        'workflowStageChart',
        workflowLabels,
        workflowCounts
    );
};
</script>