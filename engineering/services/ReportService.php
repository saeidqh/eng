<?php

namespace app\modules\engineering\services;

use yii\db\Query;
use app\modules\engineering\models\WorkflowProgressMap;

class ReportService
{
    /**
     * درصد پیشرفت وزنی کل
     */
    public static function getWeightedProgressOverall($filters = [])
    {
        $rows = self::getLatestRevisionBaseQuery($filters)->all();

        $totalWeight = 0;
        $earnedWeight = 0;

        foreach ($rows as $row) {
            $weight = (float) $row['weight'];

            $progressPercent = WorkflowProgressMap::resolveProgressPercent(
                $row['project_id'],
                $row['contract_level'],
                $row['current_flow_id']
            );

            $totalWeight += $weight;
            $earnedWeight += ($weight * $progressPercent / 100);
        }

        $progress = $totalWeight > 0
            ? round(($earnedWeight / $totalWeight) * 100, 2)
            : 0;

        return [
            'total_weight' => round($totalWeight, 2),
            'earned_weight' => round($earnedWeight, 2),
            'progress_percent' => $progress,
            'documents_count' => count($rows),
        ];
    }

    /**
     * درصد پیشرفت وزنی به تفکیک دیسیپلین
     */
    public static function getWeightedProgressByDiscipline($filters = [])
    {
        $rows = self::getLatestRevisionBaseQuery($filters)->all();

        $result = [];

        foreach ($rows as $row) {
            $disciplineName = trim((string) $row['discipline']);
            if ($disciplineName === '') {
                $disciplineName = 'بدون دیسیپلین';
            }

            $weight = (float) $row['weight'];

            $progressPercent = WorkflowProgressMap::resolveProgressPercent(
                $row['project_id'],
                $row['contract_level'],
                $row['current_flow_id']
            );

            if (!isset($result[$disciplineName])) {
                $result[$disciplineName] = [
                    'discipline_name' => $disciplineName,
                    'total_weight' => 0,
                    'earned_weight' => 0,
                    'documents_count' => 0,
                    'progress_percent' => 0,
                ];
            }

            $result[$disciplineName]['total_weight'] += $weight;
            $result[$disciplineName]['earned_weight'] += ($weight * $progressPercent / 100);
            $result[$disciplineName]['documents_count']++;
        }

        foreach ($result as &$item) {
            $item['total_weight'] = round($item['total_weight'], 2);
            $item['earned_weight'] = round($item['earned_weight'], 2);
            $item['progress_percent'] = $item['total_weight'] > 0
                ? round(($item['earned_weight'] / $item['total_weight']) * 100, 2)
                : 0;
        }
        unset($item);

        ksort($result);

        return array_values($result);
    }

    /**
     * توزیع مدارک بر اساس مرحله جاری گردش کار
     */
    public static function getWorkflowStageDistribution($filters = [])
    {
        $rows = self::getLatestRevisionBaseQuery($filters)->all();

        $result = [];

        foreach ($rows as $row) {
            $flowCode = trim((string) $row['flow_code']);
            $flowLabel = trim((string) $row['flow_label']);

            if ($flowCode === '') {
                $flowCode = 'UNASSIGNED';
            }

            if ($flowLabel === '') {
                $flowLabel = 'تعیین نشده';
            }

            if (!isset($result[$flowCode])) {
                $result[$flowCode] = [
                    'flow_code' => $flowCode,
                    'flow_label' => $flowLabel,
                    'documents_count' => 0,
                    'total_weight' => 0,
                ];
            }

            $result[$flowCode]['documents_count']++;
            $result[$flowCode]['total_weight'] += (float) $row['weight'];
        }

        foreach ($result as &$item) {
            $item['total_weight'] = round($item['total_weight'], 2);
        }
        unset($item);

        usort($result, function ($a, $b) {
            return strcmp($a['flow_code'], $b['flow_code']);
        });

        return array_values($result);
    }

    /**
     * خلاصه وضعیت
     */
    public static function getStatusSummary($filters = [])
    {
        $rows = self::getLatestRevisionBaseQuery($filters)->all();

        $summary = [
            'draft' => 0,
            'under_review' => 0,
            'ready_for_dcc' => 0,
            'transmitted' => 0,
            'approved' => 0,
            'rejected' => 0,
            'afc' => 0,
            'unknown' => 0,
            'total' => 0,
        ];

        foreach ($rows as $row) {
            $status = trim((string) $row['status']);

            if (isset($summary[$status])) {
                $summary[$status]++;
            } else {
                $summary['unknown']++;
            }

            $summary['total']++;
        }

        return $summary;
    }

    /**
     * پیشرفت وزنی به تفکیک نوع مدرک
     */
    public static function getWeightedProgressByDocType($filters = [])
    {
        $rows = self::getLatestRevisionBaseQuery($filters)->all();

        $grouped = [];

        foreach ($rows as $row) {
            $docType = trim((string) $row['doc_type']);
            if ($docType === '') {
                $docType = 'نامشخص';
            }

            $weight = (float) $row['weight'];

            $progressPercent = WorkflowProgressMap::resolveProgressPercent(
                $row['project_id'],
                $row['contract_level'],
                $row['current_flow_id']
            );

            $earnedWeight = ($weight * $progressPercent) / 100;

            if (!isset($grouped[$docType])) {
                $grouped[$docType] = [
                    'doc_type' => $docType,
                    'total_weight' => 0,
                    'earned_weight' => 0,
                    'documents_count' => 0,
                    'progress_percent' => 0,
                ];
            }

            $grouped[$docType]['total_weight'] += $weight;
            $grouped[$docType]['earned_weight'] += $earnedWeight;
            $grouped[$docType]['documents_count']++;
        }

        foreach ($grouped as &$item) {
            $item['total_weight'] = round($item['total_weight'], 2);
            $item['earned_weight'] = round($item['earned_weight'], 2);
            $item['progress_percent'] = $item['total_weight'] > 0
                ? round(($item['earned_weight'] / $item['total_weight']) * 100, 2)
                : 0;
        }
        unset($item);

        usort($grouped, function ($a, $b) {
            return strcmp($a['doc_type'], $b['doc_type']);
        });

        return array_values($grouped);
    }

    /**
     * تحلیل مدیریتی
     */
    public static function getDashboardInsights($filters = [])
    {
        $overall = self::getWeightedProgressOverall($filters);
        $byDiscipline = self::getWeightedProgressByDiscipline($filters);
        $byDocType = self::getWeightedProgressByDocType($filters);
        $workflowStageDistribution = self::getWorkflowStageDistribution($filters);
        $statusSummary = self::getStatusSummary($filters);

        $insights = [
            'overall_status' => '',
            'top_bottleneck_stage' => null,
            'weakest_discipline' => null,
            'weakest_doc_type' => null,
            'recommendations' => [],
        ];

        $overallProgress = isset($overall['progress_percent']) ? (float) $overall['progress_percent'] : 0;

        if ($overallProgress < 25) {
            $insights['overall_status'] = 'پیشرفت کلی مدارک پایین است و پروژه از نظر جریان مستندسازی نیازمند پیگیری جدی است.';
        } elseif ($overallProgress < 60) {
            $insights['overall_status'] = 'پیشرفت کلی مدارک در سطح متوسط قرار دارد و بعضی بخش‌ها نیازمند تمرکز مدیریتی هستند.';
        } else {
            $insights['overall_status'] = 'پیشرفت کلی مدارک مناسب است و پروژه از نظر مستندسازی در وضعیت قابل قبول قرار دارد.';
        }

        if (!empty($workflowStageDistribution)) {
            usort($workflowStageDistribution, function ($a, $b) {
                return $b['documents_count'] - $a['documents_count'];
            });
            $insights['top_bottleneck_stage'] = $workflowStageDistribution[0];
        }

        if (!empty($byDiscipline)) {
            $filteredDisciplines = array_filter($byDiscipline, function ($item) {
                return isset($item['total_weight']) && (float) $item['total_weight'] > 0;
            });

            if (!empty($filteredDisciplines)) {
                usort($filteredDisciplines, function ($a, $b) {
                    if ((float) $a['progress_percent'] == (float) $b['progress_percent']) {
                        return 0;
                    }
                    return ((float) $a['progress_percent'] < (float) $b['progress_percent']) ? -1 : 1;
                });
                $insights['weakest_discipline'] = array_values($filteredDisciplines)[0];
            }
        }

        if (!empty($byDocType)) {
            $filteredDocTypes = array_filter($byDocType, function ($item) {
                return isset($item['total_weight']) && (float) $item['total_weight'] > 0;
            });

            if (!empty($filteredDocTypes)) {
                usort($filteredDocTypes, function ($a, $b) {
                    if ((float) $a['progress_percent'] == (float) $b['progress_percent']) {
                        return 0;
                    }
                    return ((float) $a['progress_percent'] < (float) $b['progress_percent']) ? -1 : 1;
                });
                $insights['weakest_doc_type'] = array_values($filteredDocTypes)[0];
            }
        }

        if (!empty($statusSummary['draft']) && (int) $statusSummary['draft'] > 0) {
            $insights['recommendations'][] = 'تعداد مدارک Draft بالاست؛ پیشنهاد می‌شود تمرکز بر تکمیل تولید اولیه و خروج مدارک از وضعیت Draft باشد.';
        }

        if (!empty($statusSummary['under_review']) && (int) $statusSummary['under_review'] > 0) {
            $insights['recommendations'][] = 'بخشی از مدارک در مرحله Under Review قرار دارند؛ لازم است ظرفیت بازبینی داخلی و زمان پاسخ‌دهی تیم‌ها بررسی شود.';
        }

        if (!empty($statusSummary['ready_for_dcc']) && (int) $statusSummary['ready_for_dcc'] > 0) {
            $insights['recommendations'][] = 'مدارکی در وضعیت Ready For DCC وجود دارند؛ بهتر است backlog ارسال و کنترل اسناد بررسی شود.';
        }

        if (!empty($insights['top_bottleneck_stage'])) {
            $insights['recommendations'][] = 'بیشترین تجمع مدارک در مرحله "' . $insights['top_bottleneck_stage']['flow_label'] . '" مشاهده می‌شود؛ این مرحله باید به عنوان گلوگاه اصلی پایش شود.';
        }

        if (!empty($insights['weakest_discipline'])) {
            $insights['recommendations'][] = 'دیسیپلین "' . $insights['weakest_discipline']['discipline_name'] . '" کمترین درصد پیشرفت را دارد؛ پیشنهاد می‌شود Lead همان دیسیپلین به‌صورت هدفمند پیگیری شود.';
        }

        if (!empty($insights['weakest_doc_type'])) {
            $insights['recommendations'][] = 'نوع مدرک "' . $insights['weakest_doc_type']['doc_type'] . '" پایین‌ترین پیشرفت را دارد؛ بهتر است فرآیند تولید، بازبینی و تایید این نوع مدرک بازبینی شود.';
        }

        if (empty($insights['recommendations'])) {
            $insights['recommendations'][] = 'در حال حاضر وضعیت کلی متعادل است؛ پیشنهاد می‌شود روند فعلی پایش و کنترل دوره‌ای حفظ شود.';
        }

        return $insights;
    }

    /**
     * گزینه‌های فیلتر دیسیپلین
     */
    public static function getDisciplineOptions()
    {
        $rows = (new Query())
            ->select(['discipline'])
            ->from('eng_table_mdr')
            ->where(['is_deleted' => 0])
            ->andWhere(['not', ['discipline' => null]])
            ->andWhere(['<>', 'discipline', ''])
            ->groupBy(['discipline'])
            ->orderBy(['discipline' => SORT_ASC])
            ->all();

        $result = [];
        foreach ($rows as $row) {
            $value = trim((string) $row['discipline']);
            if ($value !== '') {
                $result[$value] = $value;
            }
        }

        return $result;
    }

    /**
     * گزینه‌های فیلتر نوع مدرک
     */
    public static function getDocTypeOptions()
    {
        $rows = (new Query())
            ->select(['doc_type'])
            ->from('eng_table_mdr')
            ->where(['is_deleted' => 0])
            ->andWhere(['not', ['doc_type' => null]])
            ->andWhere(['<>', 'doc_type', ''])
            ->groupBy(['doc_type'])
            ->orderBy(['doc_type' => SORT_ASC])
            ->all();

        $result = [];
        foreach ($rows as $row) {
            $value = trim((string) $row['doc_type']);
            if ($value !== '') {
                $result[$value] = $value;
            }
        }

        return $result;
    }

    /**
     * گزینه‌های فیلتر وضعیت
     */
    public static function getStatusOptions()
    {
        return [
            'draft' => 'draft',
            'under_review' => 'under_review',
            'ready_for_dcc' => 'ready_for_dcc',
            'transmitted' => 'transmitted',
            'approved' => 'approved',
            'rejected' => 'rejected',
            'afc' => 'afc',
        ];
    }

    /**
     * گزینه‌های فیلتر مرحله گردش کار
     */
    public static function getWorkflowOptions()
    {
        $rows = (new Query())
            ->select([
                'flow_id',
                'description',
            ])
            ->from('eng_table_workflow_eng')
            ->orderBy(['description' => SORT_ASC])
            ->all();

        $result = [];
        foreach ($rows as $row) {
            $result[$row['flow_id']] = $row['description'];
        }

        return $result;
    }

    /**
     * کوئری پایه: آخرین revision هر MDR
     */
    protected static function getLatestRevisionBaseQuery($filters = [])
    {
        $subQuery = (new Query())
            ->select([
                'mdr_id',
                'max_revision_id' => 'MAX(revision_id)',
            ])
            ->from('eng_table_revision')
            ->groupBy('mdr_id');

        $query = (new Query())
            ->select([
                'm.mdr_id',
                'm.project_id',
                'm.weight',
                'm.discipline',
                'm.doc_type',
                'r.revision_id',
                'r.status',
                'r.current_flow_id',
                'p.contract_level',
                'w.flow_code',
                'w.description AS flow_label',
                'p.EPSTitle AS project_name',
                'm.responsible',
            ])
            ->from(['m' => 'eng_table_mdr'])
            ->innerJoin(['lr' => $subQuery], 'lr.mdr_id = m.mdr_id')
            ->innerJoin(['r' => 'eng_table_revision'], 'r.revision_id = lr.max_revision_id')
            ->leftJoin(['p' => 'eps_table_eps'], 'p.EPSID = m.project_id')
            ->leftJoin(['w' => 'eng_table_workflow_eng'], 'w.flow_id = r.current_flow_id')
            ->where(['m.is_deleted' => 0]);

        if (isset($filters['project_id']) && $filters['project_id'] !== '' && $filters['project_id'] !== null) {
            $query->andWhere(['m.project_id' => $filters['project_id']]);
        }

        if (isset($filters['discipline']) && $filters['discipline'] !== '' && $filters['discipline'] !== null) {
            $query->andWhere(['m.discipline' => $filters['discipline']]);
        }

        if (isset($filters['doc_type']) && $filters['doc_type'] !== '' && $filters['doc_type'] !== null) {
            $query->andWhere(['m.doc_type' => $filters['doc_type']]);
        }

        if (isset($filters['status']) && $filters['status'] !== '' && $filters['status'] !== null) {
            $query->andWhere(['r.status' => $filters['status']]);
        }

        if (isset($filters['flow_id']) && $filters['flow_id'] !== '' && $filters['flow_id'] !== null) {
            $query->andWhere(['r.current_flow_id' => $filters['flow_id']]);
        }

        return $query;
    }
    /**
 * پیشرفت وزنی به تفکیک Responsible
 */
public static function getWeightedProgressByResponsible($filters = [])
{
    $rows = self::getLatestRevisionBaseQuery($filters)
        ->addSelect(['m.responsible'])
        ->all();

    $grouped = [];

    foreach ($rows as $row) {
        $responsible = trim((string) $row['responsible']);
        if ($responsible === '') {
            $responsible = 'نامشخص';
        }

        $weight = (float) $row['weight'];

        $progressPercent = WorkflowProgressMap::resolveProgressPercent(
            $row['project_id'],
            $row['contract_level'],
            $row['current_flow_id']
        );

        $earnedWeight = ($weight * $progressPercent) / 100;

        if (!isset($grouped[$responsible])) {
            $grouped[$responsible] = [
                'responsible' => $responsible,
                'total_weight' => 0,
                'earned_weight' => 0,
                'documents_count' => 0,
                'progress_percent' => 0,
            ];
        }

        $grouped[$responsible]['total_weight'] += $weight;
        $grouped[$responsible]['earned_weight'] += $earnedWeight;
        $grouped[$responsible]['documents_count']++;
    }

    foreach ($grouped as &$item) {
        $item['total_weight'] = round($item['total_weight'], 2);
        $item['earned_weight'] = round($item['earned_weight'], 2);
        $item['progress_percent'] = $item['total_weight'] > 0
            ? round(($item['earned_weight'] / $item['total_weight']) * 100, 2)
            : 0;
    }
    unset($item);

    usort($grouped, function ($a, $b) {
        if ((float) $a['progress_percent'] == (float) $b['progress_percent']) {
            return strcmp($a['responsible'], $b['responsible']);
        }

        return ((float) $a['progress_percent'] < (float) $b['progress_percent']) ? -1 : 1;
    });

    return array_values($grouped);
}
}