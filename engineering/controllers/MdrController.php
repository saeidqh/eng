<?php

namespace app\modules\engineering\controllers;

use Yii;
use app\modules\engineering\models\Mdr;
use app\modules\engineering\models\MdrSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\web\UploadedFile;
use app\modules\engineering\models\Revision;

/**
 * MdrController implements the CRUD actions for Mdr model.
 */
class MdrController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'only' => ['list', 'create', 'update', 'delete', 'view', 'import', 'export', 'get-revisions', 'download-sample'],
                'rules' => [
                    [
                        'actions' => ['list', 'create', 'update', 'delete', 'view', 'import', 'export', 'get-revisions', 'download-sample'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }

    public function actionList()
    {
        $model = new Mdr();
        $searchModel = new MdrSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('list', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);
    }

    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    public function actionCreate()
    {
        $model = new Mdr();

        if (Yii::$app->request->isPjax || Yii::$app->request->isAjax) {
            if ($model->load(Yii::$app->request->post()) && $model->save()) {
                Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                return [
                    'success' => true,
                    'message' => 'مدرک با موفقیت ایجاد شد.',
                ];
            } else {
                return $this->renderAjax('_form', [
                    'model' => $model,
                ]);
            }
        }

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'مدرک با موفقیت ایجاد شد.');
            return $this->redirect(['/engineering/mdr/list']);
        }

        return $this->renderAjax('_form', [
            'model' => $model,
        ]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'مدرک با موفقیت ویرایش شد.');
            return $this->redirect(['/engineering/mdr/list']);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $model->is_deleted = 1;
        $model->save();
        Yii::$app->session->setFlash('success', 'مدرک با موفقیت حذف شد.');
        return $this->redirect(['/engineering/mdr/list']);
    }

    // ============================================================
    // ========== IMPORT با PHPExcel ==========
    // ============================================================
public function actionImport()
{
    $model = new Mdr();

    /*
     * لیست پروژه‌ها از مدل Epsnew
     */
    $projectArray = \yii\helpers\ArrayHelper::map(
        \app\modules\wbs\models\Epsnew::find()
            ->where(['EPSType' => 'SubProject'])
            ->orderBy(['EPSTitle' => SORT_ASC])
            ->asArray()
            ->all(),
        'EPSID',
        'EPSTitle'
    );

    /*
     * وقتی فرم import ارسال می‌شود
     */
    if (Yii::$app->request->isPost) {

        $post = Yii::$app->request->post();

        /*
         * گرفتن پروژه از فرم
         */
        $projectId = $post['Mdr']['project_id'] ?? $post['project_id'] ?? null;

        if (empty($projectId)) {
            Yii::$app->session->setFlash('error', 'لطفاً پروژه را انتخاب کنید.');
            return $this->redirect(['/engineering/mdr/list']);
        }

        /*
         * بررسی اعتبار پروژه در Epsnew
         */
        $projectModel = \app\modules\wbs\models\Epsnew::find()
            ->where(['EPSID' => $projectId])
            ->one();

        if (!$projectModel) {
            Yii::$app->session->setFlash('error', 'پروژه انتخاب‌شده معتبر نیست.');
            return $this->redirect(['/engineering/mdr/list']);
        }

        /*
         * دریافت فایل Excel
         */
        $model->import_file = \yii\web\UploadedFile::getInstance($model, 'import_file');

        if (!$model->import_file) {
            Yii::$app->session->setFlash('error', 'لطفاً یک فایل Excel انتخاب کنید.');
            return $this->redirect(['/engineering/mdr/list']);
        }

        try {
            $filePath = $model->import_file->tempName;

            $objPHPExcel = \PHPExcel_IOFactory::load($filePath);
            $worksheet = $objPHPExcel->getActiveSheet();
            $rows = $worksheet->toArray();

            if (empty($rows)) {
                Yii::$app->session->setFlash('error', 'فایل Excel خالی است.');
                return $this->redirect(['/engineering/mdr/list']);
            }

            /*
             * بررسی Header فایل
             * فایل نمونه باید از ردیف اول شروع شود و ستون اول project_id باشد.
             */
            $headerRow = $rows[0];

            $firstHeader = isset($headerRow[0]) ? strtolower(trim((string)$headerRow[0])) : '';
            $secondHeader = isset($headerRow[1]) ? strtolower(trim((string)$headerRow[1])) : '';

            if ($firstHeader !== 'project_id' || $secondHeader !== 'doc_number') {
                Yii::$app->session->setFlash(
                    'error',
                    'ساختار فایل Excel صحیح نیست. ستون اول باید project_id و ستون دوم باید doc_number باشد.'
                );
                return $this->redirect(['/engineering/mdr/list']);
            }

            $importedCount = 0;
            $errors = [];
            $rowNumber = 0;

            foreach ($rows as $row) {
                $rowNumber++;

                /*
                 * ردیف اول Header است
                 */
                if ($rowNumber == 1) {
                    continue;
                }

                /*
                 * رد کردن ردیف‌های خالی
                 * چون ستون 0 project_id است، برای خالی بودن ردیف، doc_number و description و doc_type را چک می‌کنیم.
                 */
                if (
                    empty($row[1]) &&
                    empty($row[2]) &&
                    empty($row[3])
                ) {
                    continue;
                }

                /*
                 * اگر خواستی project_id داخل Excel حتماً با پروژه انتخاب‌شده یکی باشد،
                 * این بخش کمک می‌کند خطاهای اشتباه کاربر را بگیریم.
                 */
                $excelProjectId = isset($row[0]) ? trim((string)$row[0]) : '';

                if (!empty($excelProjectId) && (string)$excelProjectId !== (string)$projectId) {
                    $errors[] = "خطا در سطر {$rowNumber}: project_id داخل فایل با پروژه انتخاب‌شده در فرم یکی نیست.";
                    continue;
                }

                $mdr = new Mdr();

                /*
                 * پروژه اصلی از فرم گرفته می‌شود
                 */
                $mdr->project_id = $projectId;

                /*
                 * چون ستون 0 فایل project_id است،
                 * داده‌های MDR از ستون 1 شروع می‌شوند.
                 */
                $mdr->doc_number     = $row[1] ?? null;
                $mdr->description    = $row[2] ?? null;
                $mdr->doc_type       = $row[3] ?? null;
                $mdr->area           = $row[4] ?? null;
                $mdr->unit           = $row[5] ?? null;
                $mdr->train          = $row[6] ?? null;
                $mdr->stage          = $row[7] ?? null;
                $mdr->discipline     = $row[8] ?? null;
                $mdr->responsible    = $row[9] ?? null;
                $mdr->subcontractor  = $row[10] ?? null;
                $mdr->revision_type  = isset($row[11]) && $row[11] !== '' ? (string)$row[11] : 'numeric';
                $mdr->weight         = $row[12] ?? null;
                $mdr->man_hours      = $row[13] ?? null;

                $mdr->current_status = 'pending';

                if ($mdr->save()) {
                    $importedCount++;
                } else {
                    $errors[] = "خطا در سطر {$rowNumber}: " . implode(', ', $mdr->getFirstErrors());
                }
            }

            if (empty($errors)) {
                Yii::$app->session->setFlash('success', "{$importedCount} مدرک با موفقیت Import شد.");
            } else {
                Yii::$app->session->setFlash(
                    'warning',
                    "{$importedCount} مدرک Import شد. خطاها: " . implode(' | ', $errors)
                );
            }

            return $this->redirect(['/engineering/mdr/list']);

        } catch (\Exception $e) {
            Yii::$app->session->setFlash('error', 'خطا در خواندن فایل: ' . $e->getMessage());
            return $this->redirect(['/engineering/mdr/list']);
        }
    }

    /*
     * وقتی فرم import باز می‌شود
     */
    if (Yii::$app->request->isAjax || Yii::$app->request->isPjax) {
        return $this->renderAjax('_import', [
            'model' => $model,
            'projectArray' => $projectArray,
        ]);
    }

    return $this->redirect(['/engineering/mdr/list']);
}
public function actionDownloadSample($project_id = null)
{
    if (empty($project_id)) {
        throw new \yii\web\BadRequestHttpException('ابتدا پروژه را انتخاب کنید.');
    }

    /*
     * پروژه از Epsnew خوانده می‌شود.
     */
    $projectModel = \app\modules\wbs\models\Epsnew::find()
        ->where(['EPSID' => $project_id])
        ->one();

    if (!$projectModel) {
        throw new \yii\web\NotFoundHttpException('پروژه انتخاب‌شده یافت نشد.');
    }

    /*
     * بهتر است فایل نمونه موقت در runtime ساخته شود،
     * نه داخل modules/engineering/files
     */
    $dir = Yii::getAlias('@runtime') . '/mdr_samples';

    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }

    $filePath = $dir . '/mdr_sample_project_' . $project_id . '_' . time() . '.xlsx';

    $this->createSampleExcelFile($filePath, $projectModel);

    if (!file_exists($filePath)) {
        throw new \yii\web\NotFoundHttpException('فایل نمونه ایجاد نشد.');
    }

    /*
     * این روش درست Yii برای دانلود فایل است.
     * دیگر از header و readfile دستی استفاده نکن.
     */
    $response = Yii::$app->response->sendFile($filePath, 'mdr_sample.xlsx', [
        'mimeType' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'inline' => false,
    ]);

    /*
     * بعد از ارسال فایل به کاربر، فایل موقت حذف شود.
     */
    $response->on(\yii\web\Response::EVENT_AFTER_SEND, function () use ($filePath) {
        if (file_exists($filePath)) {
            @unlink($filePath);
        }
    });

    return $response;
}

private function createSampleExcelFile($filePath, $projectModel)
{
    $objPHPExcel = new \PHPExcel();
    $sheet = $objPHPExcel->getActiveSheet();

    $sheet->setTitle('MDR Sample');

    /*
     * اکسل باید چپ به راست باشد
     */
    $sheet->setRightToLeft(false);

    /*
     * مقدار پروژه انتخاب‌شده از فرم
     */
    $projectId = $projectModel->EPSID ?? '';

    /*
     * فقط یک ستون project_id اضافه می‌کنیم.
     * هیچ توضیح اضافه‌ای در بالای فایل نمی‌گذاریم.
     */
    $headers = [
        'project_id',
        'doc_number',
        'description',
        'doc_type',
        'area',
        'unit',
        'train',
        'stage',
        'discipline',
        'responsible',
        'subcontractor',
        'revision_type',
        'weight',
        'man_hours'
    ];

    $col = 'A';

    foreach ($headers as $header) {
        $sheet->setCellValue($col . '1', $header);
        $sheet->getStyle($col . '1')->getFont()->setBold(true);
        $col++;
    }

    /*
     * داده نمونه
     * ستون اول همان project_id است که از فرم انتخاب شده
     */
    $data = [
        [
            $projectId,
            'SPGP-100-P-001',
            'نقشه P&ID واحد تصفیه',
            'P&ID',
            'Area 100',
            'Unit 101',
            'Train 1',
            'Stage 1',
            'Process',
            'علی محمدی',
            'شرکت ساخت',
            'numeric',
            '10',
            '120'
        ],
        [
            $projectId,
            'SPGP-100-P-002',
            'نقشه P&ID واحد شیرین‌سازی',
            'P&ID',
            'Area 200',
            'Unit 201',
            'Train 2',
            'Stage 2',
            'Process',
            'رضا کریمی',
            'شرکت ساخت',
            'numeric',
            '15',
            '180'
        ],
        [
            $projectId,
            'SPGP-100-P-003',
            'نقشه P&ID واحد ذخیره‌سازی',
            'P&ID',
            'Area 300',
            'Unit 301',
            'Train 3',
            'Stage 3',
            'Process',
            'سارا احمدی',
            'شرکت ساخت',
            'numeric',
            '12',
            '150'
        ],
    ];

    $row = 2;

    foreach ($data as $rowData) {
        $col = 'A';

        foreach ($rowData as $value) {
            $sheet->setCellValue($col . $row, $value);
            $col++;
        }

        $row++;
    }

    /*
     * چون ستون‌ها از A تا N هستند
     */
    foreach (range('A', 'N') as $col) {
        $sheet->getColumnDimension($col)->setAutoSize(true);
    }

    $objWriter = \PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
    $objWriter->save($filePath);
}

    // ============================================================
    // ========== دریافت رویژن‌ها برای Expandable Row ==========
    // ============================================================
    public function actionGetRevisions($mdrId)
    {
        $revisions = Revision::find()
            ->where(['mdr_id' => $mdrId])
            ->orderBy(['revision_no' => SORT_DESC])
            ->all();

        return $this->renderPartial('_revisions', [
            'revisions' => $revisions,
        ]);
    }

    protected function findModel($id)
    {
        if (($model = Mdr::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}