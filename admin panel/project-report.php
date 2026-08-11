<?php
require_once __DIR__ . '/../backend/bootstrap.php';
Auth::requireAdmin();

$projectModel = new ProjectModel($db);
$categoryModel = new ProjectCategoryModel($db);

$projects = $projectModel->getAllProjects();
$companyName = "HELIX HRMS";

// Group projects by status for summary
$stats = [
    'Active' => 0,
    'Pending' => 0,
    'Completed' => 0,
    'Other' => 0
];

foreach ($projects as $p) {
    if (isset($stats[$p['Status']])) {
        $stats[$p['Status']]++;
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
    <title>Project Report - <?php echo date('Y-m-d'); ?></title>
    <style>
        body { font-family: 'Inter', sans-serif; color: #333; line-height: 1.5; margin: 40px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #eee; padding-bottom: 20px; }
        .logo { height: 50px; margin-bottom: 10px; }
        .title { font-size: 24px; font-weight: bold; color: #0d6efd; margin-bottom: 5px; }
        .subtitle { color: #666; font-size: 14px; }
        
        .report-info { display: flex; justify-content: space-between; margin-bottom: 20px; font-size: 12px; background: #f8fafc; padding: 15px; border-radius: 8px; }
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; margin-bottom: 20px; }
        .stat-card { background: #fff; border: 1px solid #e5e7eb; padding: 10px; border-radius: 8px; text-align: center; }
        .stat-value { font-size: 18px; font-weight: bold; color: #0d6efd; }
        .stat-label { font-size: 10px; color: #6b7280; text-transform: uppercase; }

        table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 11px; }
        th { background: #0d6efd !important; color: white !important; padding: 10px 8px; text-align: left; -webkit-print-color-adjust: exact; }
        td { padding: 8px; border-bottom: 1px solid #eee; }
        tr:nth-child(even) { background: #f9f9f9; }
        
        .status-badge { padding: 2px 6px; border-radius: 4px; font-weight: 600; font-size: 9px; text-transform: uppercase; }
        .status-active { background: #dcfce7 !important; color: #166534 !important; }
        .status-pending { background: #fef9c3 !important; color: #854d0e !important; }
        .status-completed { background: #e0f2fe !important; color: #075985 !important; }
        
        .footer { margin-top: 40px; text-align: center; font-size: 10px; color: #999; }
        
        @media print {
            body { margin: 20px; }
            .no-print { display: none; }
        }

        .action-bar { margin: 20px; display: flex; justify-content: flex-end; gap: 10px; }
        .btn { padding: 10px 20px; border-radius: 6px; border: none; cursor: pointer; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; font-size: 14px; }
        .btn-primary { background: #0d6efd; color: white; }
        .btn-danger { background: #dc3545; color: white; }
        .btn-secondary { background: #6c757d; color: white; }
    </style>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
</head>
<body>
    <div class="action-bar no-print">
        <a href="project-allocation.php" class="btn btn-secondary">Back</a>
        <button onclick="downloadPDF()" class="btn btn-danger">Download PDF</button>
        <button onclick="window.print()" class="btn btn-primary">Print Report</button>
    </div>

    <div id="reportContent">
        <div class="header">
            <img src="../assets/HELIX.png" alt="Logo" class="logo">
            <div class="title"><?php echo $companyName; ?></div>
            <div class="subtitle">Projects Status Report</div>
            <div style="font-size: 12px; color: #999; margin-top: 5px;">Generated on <?php echo date('d M Y, h:i A'); ?></div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value"><?php echo count($projects); ?></div>
                <div class="stat-label">Total Projects</div>
            </div>
            <div class="stat-card">
                <div class="stat-value" style="color: #166534;"><?php echo $stats['Active']; ?></div>
                <div class="stat-label">Active / Working</div>
            </div>
            <div class="stat-card">
                <div class="stat-value" style="color: #854d0e;"><?php echo $stats['Pending']; ?></div>
                <div class="stat-label">Pending</div>
            </div>
            <div class="stat-card">
                <div class="stat-value" style="color: #075985;"><?php echo $stats['Completed']; ?></div>
                <div class="stat-label">Completed</div>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th style="width: 25%;">Project Name</th>
                    <th style="width: 15%;">Category</th>
                    <th style="width: 25%;">Duration</th>
                    <th style="width: 10%;">Status</th>
                    <th style="width: 25%;">Assigned Team</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($projects as $project): ?>
                <?php $team = $projectModel->getProjectEmployees($project['Project_id']); ?>
                <tr>
                    <td>
                        <strong><?php echo htmlspecialchars($project['Project_name']); ?></strong><br>
                        <small style="color: #666;"><?php echo htmlspecialchars(substr($project['Description'] ?? '', 0, 60)); ?>...</small>
                    </td>
                    <td><?php echo htmlspecialchars($project['Category_name']); ?></td>
                    <td><?php echo formatDate($project['Start_date']); ?> to <?php echo formatDate($project['End_date']); ?></td>
                    <td>
                        <?php 
                        $statusClass = 'status-' . strtolower($project['Status'] ?? 'active');
                        ?>
                        <span class="status-badge <?php echo $statusClass; ?>"><?php echo htmlspecialchars($project['Status'] ?? 'Active'); ?></span>
                    </td>
                    <td>
                        <?php 
                        if ($team) {
                            $names = array_map(function($m) { 
                                return $m['Emp_firstName'].' '.$m['Emp_lastName']; 
                            }, $team);
                            echo implode(', ', $names);
                        } else {
                            echo '<em>No team assigned</em>';
                        }
                        ?>
                    </td>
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
                filename:     'project_report_<?php echo date('Y-m-d'); ?>.pdf',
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
