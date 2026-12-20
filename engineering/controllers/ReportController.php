<?php

namespace app\modules\engineering\controllers;

use Yii;
use yii\web\Controller;
use yii\helpers\ArrayHelper;
use yii\db\Query;
use app\modules\engineering\services\ReportService;

class ReportController extends Controller
{
    public function actionDashboard()
    {
        $projectId = Yii::$app->request->get('project_id');
        $discipline = Yii::$app->request->get('discipline');
        $docType = Yii::$app->request->get('doc_type');
        $status = Yii::$app->request->get('status');
        $flowId = Yii::$app->request->get('flow_id');
        
        $filters = [
            'project_id' => $projectId,
            'discipline' => $discipline,
            'doc_type' => $docType,
            'status' => $status,
            'flow_id' => $flowId,
        ];

        $overall = ReportService::getWeightedProgressOverall($filters);
        $byDiscipline = ReportService::getWeightedProgressByDiscipline($filters);
        $workflowStageDistribution = ReportService::getWorkflowStageDistribution($filters);
        $statusSummary = ReportService::getStatusSummary($filters);
        $byDocType = ReportService::getWeightedProgressByDocType($filters);
        $insights = ReportService::getDashboardInsights($filters);
        $byResponsible = ReportService::getWeightedProgressByResponsible($filters);
        $projectRows = (new Query())
            ->select(['EPSID', 'EPSTitle'])
            ->from('eps_table_eps')
            ->orderBy(['EPSTitle' => SORT_ASC])
            ->all();

        $projectList = ArrayHelper::map($projectRows, 'EPSID', 'EPSTitle');

        $selectedProjectTitle = '';
        if (!empty($projectId) && isset($projectList[$projectId])) {
            $selectedProjectTitle = $projectList[$projectId];
        }

        $disciplineOptions = ReportService::getDisciplineOptions();
        $docTypeOptions = ReportService::getDocTypeOptions();
        $statusOptions = ReportService::getStatusOptions();
        $workflowOptions = ReportService::getWorkflowOptions();

        return $this->render('dashboard', [
            'overall' => $overall,
            'byDiscipline' => $byDiscipline,
            'workflowStageDistribution' => $workflowStageDistribution,
            'statusSummary' => $statusSummary,
            'byDocType' => $byDocType,
            'insights' => $insights,
            'byResponsible' => $byResponsible,

            'filters' => $filters,

            'projectId' => $projectId,
            'projectList' => $projectList,
            'selectedProjectTitle' => $selectedProjectTitle,

            'disciplineOptions' => $disciplineOptions,
            'docTypeOptions' => $docTypeOptions,
            'statusOptions' => $statusOptions,
            'workflowOptions' => $workflowOptions,
        ]);
    }
}