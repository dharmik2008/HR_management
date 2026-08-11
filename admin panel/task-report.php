<?php
require_once __DIR__ . '/../backend/bootstrap.php';
Auth::requireAdmin();

$taskModel = new TaskModel($db);
$empModel = new EmployeeModel($db);

$tasks = $taskModel->getAllTasks();
$companyName = "HELIX HRMS";

// Group tasks by status for summary
$stats = [
    'Pending' => 0,
    'In Progress' => 0,
    'Completed' => 0,
    'Other' => 0
];

foreach ($tasks as $t) {
    if (isset($stats[$t['Status']])) {
        $stats[$t['Status']]++;
    } else {
        $stats['Other']++;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="../assets/HELIX.png">
    <title>Task Report - <?php echo date('Y-m-d'); ?></title>
    <style>
        body { font-family: 'Inter', sans-serif; color: #333; line-height: 1.5; margin: 40px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #eee; padding-bottom: 20px; }
        .logo { height: 50px; margin-bottom: 10px; }
        .title { font-size: 24px; font-weight: bold; color: #4f46e5; margin-bottom: 5px; }
        .subtitle { color: #666; font-size: 14px; }
        
        .report-info { display: flex; justify-content: space-between; margin-bottom: 20px; font-size: 12px; background: #f8fafc; padding: 15px; border-radius: 8px; }
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; margin-bottom: 20px; }
        .stat-card { background: #fff; border: 1px solid #e5e7eb; padding: 10px; border-radius: 8px; text-align: center; }
        .stat-value { font-size: 18px; font-weight: bold; color: #4f46e5; }
        .stat-label { font-size: 10px; color: #6b7280; text-transform: uppercase; }

        table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 10px; }
        th { background: #4f46e5 !important; color: white !important; padding: 10px 8px; text-align: left; -webkit-print-color-adjust: exact; }
        td { padding: 8px; border-bottom: 1px solid #eee; vertical-align: top; }
        tr:nth-child(even) { background: #f9f9f9; }
        
        .status-badge { padding: 2px 6px; border-radius: 4px; font-weight: 600; font-size: 8px; text-transform: uppercase; }
        .status-completed { background: #dcfce7 !important; color: #166534 !important; }
        .status-inprogress { background: #e0f2fe !important; color: #075985 !important; }
        .status-pending { background: #fef9c3 !important; color: #854d0e !important; }
        
        .priority-high { color: #dc2626; font-weight: bold; }
        .priority-medium { color: #d97706; font-weight: bold; }
        .priority-low { color: #16a34a; font-weight: bold; }

        .footer { margin-top: 40px; text-align: center; font-size: 10px; color: #999; }
        
        @media print {
            body { margin: 20px; }
            .no-print { display: none; }
        }

        .action-bar { margin: 20px; display: flex; justify-content: flex-end; gap: 10px; }
        .btn { padding: 10px 20px; border-radius: 6px; border: none; cursor: pointer; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; font-size: 14px; }
        .btn-primary { background: #4f46e5; color: white; }
        .btn-danger { background: #dc3545; color: white; }
        .btn-secondary { background: #6c757d; color: white; }
    </style>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
</head>
<body>
    <div class="action-bar no-print">
        <a href="tasks-admin.php" class="btn btn-secondary">Back</a>
        <button onclick="downloadPDF()" class="btn btn-danger">Download PDF</button>
        <button onclick="window.print()" class="btn btn-primary">Print Report</button>
    </div>

    <div id="reportContent">
        <div class="header">
            <img src="../assets/HELIX.png" alt="Logo" class="logo">
            <div class="title"><?php echo $companyName; ?></div>
            <div class="subtitle">Tasks Management Report</div>
            <div style="font-size: 12px; color: #999; margin-top: 5px;">Generated on <?php echo date('d M Y, h:i A'); ?></div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value"><?php echo count($tasks); ?></div>
                <div class="stat-label">Total Tasks</div>
            </div>
            <div class="stat-card">
                <div class="stat-value" style="color: #854d0e;"><?php echo $stats['Pending']; ?></div>
                <div class="stat-label">Pending</div>
            </div>
            <div class="stat-card">
                <div class="stat-value" style="color: #075985;"><?php echo $stats['In Progress']; ?></div>
                <div class="stat-label">In Progress</div>
            </div>
            <div class="stat-card">
                <div class="stat-value" style="color: #166534;"><?php echo $stats['Completed']; ?></div>
                <div class="stat-label">Completed</div>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th style="width: 22%;">Task Details</th>
                    <th style="width: 13%;">Project</th>
                    <th style="width: 13%;">Category</th>
                    <th style="width: 15%;">Assigned To</th>
                    <th style="width: 10%;">Priority</th>
                    <th style="width: 10%;">Status</th>
                    <th style="width: 12%;">Due Date</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tasks as $task): ?>
                <tr>
                    <td>
                        <strong><?php echo htmlspecialchars($task['Title']); ?></strong><br>
                        <small style="color: #666;"><?php echo htmlspecialchars(substr($task['Description'] ?? '', 0, 80)); ?>...</small>
                    </td>
                    <td><?php echo htmlspecialchars($task['Project_name'] ?: 'N/A'); ?></td>
                    <td><?php echo htmlspecialchars($task['Category_name'] ?: 'N/A'); ?></td>
                    <td><?php echo htmlspecialchars($task['employee_name'] ?: 'N/A'); ?></td>
                    <td>
                        <span class="priority-<?php echo strtolower($task['Priority']); ?>">
                            <?php echo htmlspecialchars($task['Priority']); ?>
                        </span>
                    </td>
                    <td>
                        <?php 
                        $statusClass = 'status-' . strtolower(str_replace(' ', '', $task['Status'] ?? 'pending'));
                        ?>
                        <span class="status-badge <?php echo $statusClass; ?>"><?php echo htmlspecialchars($task['Status'] ?? 'Pending'); ?></span>
                    </td>
                    <td><?php echo formatDate($task['Due_date']); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="footer">
            © <?php echo date('Y'); ?> <?php echo $companyName; ?> - All rights reserved
        </div>
    </div>

    <script>
        function downloadPDF() {
            const element = document.getElementById('reportContent');
            const opt = {
                margin:       10,
                filename:     'tasks_report_<?php echo date('Y-m-d'); ?>.pdf',
                image:        { type: 'jpeg', quality: 1.0 },
                html2canvas:  { scale: 2, useCORS: true },
                jsPDF:        { unit: 'mm', format: 'a4', orientation: 'portrait' }
            };
            html2pdf().set(opt).from(element).save();
        }

        window.onload = function() {
            if(window.location.search.includes('auto=1')) {
                downloadPDF();
            }
        };
    </script>
</body>
</html>
