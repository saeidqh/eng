<?php

use yii\helpers\Html;

/* @var $revisions app\modules\engineering\models\Revision[] */
?>

<div class="revisions-list" style="padding: 10px 20px; background: #f9f9f9; width:100%; display:block;">
    <table class="table table-striped table-bordered" style="margin-bottom:0; font-size:12px; width:100%;">
        <thead>
            <tr>
                <th style="width:15%;">Revision</th>
                <th style="width:20%;">Status</th>
                <th style="width:25%;">Owner</th>
                <th style="width:25%;">Created Date</th>
                <th style="width:15%;">File</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($revisions)): ?>
                <tr>
                    <td colspan="5" class="text-center text-muted">
                        <i class="fa fa-info-circle"></i> No revisions exist for this document.
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($revisions as $rev): ?>
                    <tr>
                        <td><strong>Rev<?= $rev->revision_no ?></strong></td>
                        <td>
                            <?php
                            $statusLabels = [
                                'draft' => 'Draft',
                                'under_review' => 'Under Review',
                                'ready_for_dcc' => 'Ready for DCC',
                                'transmitted' => 'Transmitted',
                                'approved' => 'Approved',
                                'rejected' => 'Rejected',
                                'afc' => 'AFC (Approved for Construction)',
                            ];
                            $statusColors = [
                                'draft' => 'label label-default',
                                'under_review' => 'label label-info',
                                'ready_for_dcc' => 'label label-primary',
                                'transmitted' => 'label label-warning',
                                'approved' => 'label label-success',
                                'rejected' => 'label label-danger',
                                'afc' => 'label label-success',
                            ];
                            $status = $statusLabels[$rev->status] ?? $rev->status;
                            $color = $statusColors[$rev->status] ?? 'label label-default';
                            echo '<span class="' . $color . '">' . $status . '</span>';
                            ?>
                        </td>
                        <td>
                            <?php
                            if ($rev->creator) {
                                echo Html::encode($rev->creator->FirstName . ' ' . $rev->creator->LastName);
                            } else {
                                echo 'User ' . $rev->created_by;
                            }
                            ?>
                        </td>
                        <td><?= Yii::$app->formatter->asDatetime($rev->created_at) ?></td>
                        <td>
                            <?php if ($rev->file_name): ?>
                                <?= Html::a('<i class="fa fa-paperclip"></i>', '#', [
                                    'title' => 'Download File ' . $rev->file_name,
                                ]) ?>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>