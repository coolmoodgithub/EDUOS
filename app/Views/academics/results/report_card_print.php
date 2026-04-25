<?php

$attendanceDisplay = 'No attendance summary available.';

if (!empty($reportComment['attendance_summary'])) {
    $decodedAttendance = json_decode($reportComment['attendance_summary'], true);

    if (json_last_error() === JSON_ERROR_NONE && is_array($decodedAttendance)) {
        $attendanceDisplay = $decodedAttendance['summary'] ?? $reportComment['attendance_summary'];
    } else {
        $attendanceDisplay = $reportComment['attendance_summary'];
    }
}

$studentName = trim(($student['first_name'] ?? '') . ' ' . ($student['middle_name'] ?? '') . ' ' . ($student['last_name'] ?? ''));
$classDisplay = htmlspecialchars($student['class_level_name'] ?? '-') . (!empty($student['class_arm_name']) ? ' - ' . htmlspecialchars($student['class_arm_name']) : '');
$subjectCount = (int) ($computed['subject_count'] ?? 0);
$grandTotal = number_format((float) ($computed['grand_total'] ?? 0), 2);
$average = number_format((float) ($computed['average'] ?? 0), 2);
$overallGrade = $computed['overall_grade'] ?? '-';
$overallRemark = $computed['overall_remark'] ?? '-';
?>

<style>
    body {
        margin: 0;
        padding: 0;
        background: #eef1f6;
        font-family: Arial, Helvetica, sans-serif;
        color: #1f2937;
    }

    .print-toolbar {
        max-width: 900px;
        margin: 20px auto 0;
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }

    .report-shell {
        width: 210mm;
        min-height: 297mm;
        margin: 15px auto 30px;
        background: #ffffff;
        box-shadow: 0 12px 35px rgba(15, 23, 42, 0.12);
        border-radius: 10px;
        overflow: hidden;
    }

    .report-inner {
        padding: 14mm 12mm;
    }

    .report-header {
        border-bottom: 2px solid #5b0a2d;
        padding-bottom: 10px;
        margin-bottom: 12px;
    }

    .school-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
    }

    .school-brand {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .school-logo {
        width: 70px;
        height: 70px;
        border: 2px solid #5b0a2d;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        color: #5b0a2d;
        font-size: 20px;
        background: #faf7f8;
        flex-shrink: 0;
    }

    .school-name {
        font-size: 22px;
        font-weight: 800;
        color: #5b0a2d;
        line-height: 1.1;
    }

    .school-subtitle {
        font-size: 12px;
        color: #6b7280;
        margin-top: 4px;
    }

    .report-title-box {
        background: #5b0a2d;
        color: #ffffff;
        padding: 10px 18px;
        font-size: 22px;
        font-weight: 800;
        min-width: 240px;
        text-align: center;
        letter-spacing: .3px;
    }

    .student-grid {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 12px;
    }

    .student-grid td {
        padding: 6px 6px 6px 0;
        font-size: 13px;
        vertical-align: bottom;
    }

    .label-cell {
        width: 18%;
        color: #374151;
        font-weight: 700;
        white-space: nowrap;
    }

    .value-cell {
        width: 32%;
        border-bottom: 1px solid #7c3d56;
        font-weight: 600;
        color: #111827;
        padding-left: 8px !important;
    }

    .section-grid {
        display: grid;
        grid-template-columns: 1.3fr .85fr;
        gap: 12px;
        margin-bottom: 12px;
    }

    .box {
        border: 1.5px solid #c7b4bd;
        background: #ffffff;
    }

    .box-title {
        background: #5b0a2d;
        color: #ffffff;
        font-size: 15px;
        font-weight: 700;
        padding: 7px 10px;
    }

    .tight-table {
        width: 100%;
        border-collapse: collapse;
    }

    .tight-table th,
    .tight-table td {
        border: 1px solid #d7c8cf;
        padding: 6px 8px;
        font-size: 12px;
    }

    .tight-table th {
        background: #f4ecef;
        color: #3f1025;
        font-weight: 700;
        text-align: center;
    }

    .tight-table td {
        background: #ffffff;
    }

    .tight-table .subject-col {
        font-weight: 600;
    }

    .summary-strip {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 10px;
        margin-bottom: 12px;
    }

    .summary-card {
        border: 1.5px solid #c7b4bd;
        background: #fbf8f9;
        padding: 10px;
        min-height: 74px;
    }

    .summary-label {
        font-size: 11px;
        font-weight: 700;
        color: #6b7280;
        text-transform: uppercase;
        margin-bottom: 6px;
        line-height: 1.3;
    }

    .summary-value {
        font-size: 18px;
        font-weight: 800;
        color: #5b0a2d;
        line-height: 1.1;
    }

    .lower-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        margin-bottom: 12px;
    }

    .mini-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }

    .content-pad {
        padding: 10px;
    }

    .rating-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px 16px;
    }

    .rating-item {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        font-size: 12px;
        padding-bottom: 4px;
        border-bottom: 1px dashed #ddd0d6;
    }

    .rating-name {
        font-weight: 600;
        color: #374151;
    }

    .rating-value {
        font-weight: 700;
        color: #5b0a2d;
    }

    .comment-text {
        font-size: 12px;
        line-height: 1.55;
        color: #1f2937;
        min-height: 72px;
        white-space: pre-line;
    }

    .signature-grid {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 18px;
        margin-top: 22px;
    }

    .signature-box {
        text-align: center;
    }

    .signature-line {
        border-top: 1px solid #374151;
        margin-top: 32px;
        padding-top: 6px;
        font-size: 12px;
        color: #4b5563;
        font-weight: 700;
    }

    .muted-empty {
        color: #9ca3af;
        font-style: italic;
    }

    @media print {
        body {
            background: #ffffff;
        }

        .print-toolbar {
            display: none !important;
        }

        .report-shell {
            width: 100%;
            min-height: auto;
            margin: 0;
            box-shadow: none;
            border-radius: 0;
        }

        .report-inner {
            padding: 8mm 7mm;
        }

        @page {
            size: A4 portrait;
            margin: 8mm;
        }
    }
</style>

<div class="print-toolbar">
    <button class="btn btn-dark rounded-4 px-4" onclick="window.print()">Print</button>
    <button class="btn btn-outline-secondary rounded-4 px-4" onclick="window.close()">Close</button>
</div>

<div class="report-shell">
    <div class="report-inner">
        <div class="report-header">
            <div class="school-row">
                <div class="school-brand">
                    <div class="school-logo">ED</div>
                    <div>
                        <div class="school-name">EduOS Demonstration School</div>
                        <div class="school-subtitle">Student Academic Performance Record</div>
                    </div>
                </div>

                <div class="report-title-box">Report Card</div>
            </div>
        </div>

        <table class="student-grid">
            <tr>
                <td class="label-cell">Student Name:</td>
                <td class="value-cell"><?= htmlspecialchars($studentName ?: '-') ?></td>

                <td class="label-cell">Admission No:</td>
                <td class="value-cell"><?= htmlspecialchars($student['admission_no'] ?? '-') ?></td>
            </tr>
            <tr>
                <td class="label-cell">Class / Arm:</td>
                <td class="value-cell"><?= $classDisplay ?></td>

                <td class="label-cell">Position:</td>
                <td class="value-cell"><?= !empty($position) ? (int) $position : '-' ?></td>
            </tr>
            <tr>
                <td class="label-cell">Overall Grade:</td>
                <td class="value-cell"><?= htmlspecialchars($overallGrade) ?></td>

                <td class="label-cell">Overall Remark:</td>
                <td class="value-cell"><?= htmlspecialchars($overallRemark) ?></td>
            </tr>
        </table>

        <div class="section-grid">
            <div class="box">
                <div class="box-title">Academic Performance</div>
                <table class="tight-table">
                    <thead>
                        <tr>
                            <th style="text-align:left;">Subject</th>
                            <th>Total</th>
                            <th>Grade</th>
                            <th>Remark</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (!empty($computed['subjects'])): ?>
                        <?php foreach ($computed['subjects'] as $subject): ?>
                            <tr>
                                <td class="subject-col"><?= htmlspecialchars($subject['subject_name']) ?></td>
                                <td style="text-align:center;"><?= htmlspecialchars(number_format((float) ($subject['total'] ?? 0), 2)) ?></td>
                                <td style="text-align:center;"><?= htmlspecialchars($subject['grade'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($subject['remark'] ?? '-') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="muted-empty" style="text-align:center; padding:20px;">No subject results available.</td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="box">
                <div class="box-title">Performance Summary</div>
                <div class="content-pad">
                    <div class="summary-strip" style="grid-template-columns: 1fr; gap:8px; margin-bottom:0;">
                        <div class="summary-card">
                            <div class="summary-label">Subjects Offered</div>
                            <div class="summary-value"><?= $subjectCount ?></div>
                        </div>
                        <div class="summary-card">
                            <div class="summary-label">Grand Total</div>
                            <div class="summary-value"><?= htmlspecialchars($grandTotal) ?></div>
                        </div>
                        <div class="summary-card">
                            <div class="summary-label">Average</div>
                            <div class="summary-value"><?= htmlspecialchars($average) ?></div>
                        </div>
                        <div class="summary-card">
                            <div class="summary-label">Overall Grade</div>
                            <div class="summary-value"><?= htmlspecialchars($overallGrade) ?></div>
                        </div>
                        <div class="summary-card">
                            <div class="summary-label">Position</div>
                            <div class="summary-value"><?= !empty($position) ? (int) $position : '-' ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="lower-grid">
            <div class="box">
                <div class="box-title">Behavior Ratings</div>
                <div class="content-pad">
                    <?php if (!empty($behaviorRatings)): ?>
                        <div class="rating-grid">
                            <?php foreach ($behaviorRatings as $rating): ?>
                                <div class="rating-item">
                                    <span class="rating-name"><?= htmlspecialchars($rating['trait_name']) ?></span>
                                    <span class="rating-value"><?= htmlspecialchars($rating['rating'] ?? '-') ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="muted-empty">No behavior ratings available.</div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="box">
                <div class="box-title">Attendance Summary</div>
                <div class="content-pad">
                    <div class="comment-text"><?= nl2br(htmlspecialchars($attendanceDisplay)) ?></div>
                </div>
            </div>
        </div>

        <div class="mini-grid">
            <div class="box">
                <div class="box-title">Teacher Comment</div>
                <div class="content-pad">
                    <div class="comment-text"><?= nl2br(htmlspecialchars($reportComment['teacher_comment'] ?? 'No comment available.')) ?></div>
                </div>
            </div>

            <div class="box">
                <div class="box-title">Principal Comment</div>
                <div class="content-pad">
                    <div class="comment-text"><?= nl2br(htmlspecialchars($reportComment['principal_comment'] ?? 'No comment available.')) ?></div>
                </div>
            </div>
        </div>

        <div class="signature-grid">
            <div class="signature-box">
                <div class="signature-line">Class Teacher Signature</div>
            </div>

            <div class="signature-box">
                <div class="signature-line">Principal Signature</div>
            </div>

            <div class="signature-box">
                <div class="signature-line">Parent / Guardian Signature</div>
            </div>
        </div>
    </div>
</div>