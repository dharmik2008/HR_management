<?php
require_once __DIR__ . '/../backend/bootstrap.php';
Auth::requireAdmin();

$categoryModel = new ProjectCategoryModel($db);
$empModel = new EmployeeModel($db);

$categoryId = isset($_GET['category_id']) ? sanitize($_GET['category_id']) : null;

if ($categoryId) {
    $categories = [$categoryModel->getCategoryById($categoryId)];
    $reportTitle = "Department Staff Report";
    $periodText = "Single Department: " . ($categories[0]['Category_name'] ?? 'Unknown');
} else {
    $categories = $categoryModel->getAllCategories();
    $reportTitle = "Departments Overview Report";
    $periodText = "Detailed Departments Summary";
}

$categoryStats = [];
$categoryEmployeesData = [];
foreach ($categories as $cat) {
    if (!$cat) continue;
    $categoryStats[$cat['ProjectCategory_id']] = $categoryModel->getCategoryWithCount($cat['ProjectCategory_id']);
    $categoryEmployeesData[$cat['ProjectCategory_id']] = $empModel->getEmployeesByCategory($cat['ProjectCategory_id']);
}

$companyName = "HELIX HRMS";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="../assets/HELIX.png">
    <title>Departments Report - <?php echo date('Y-m-d'); ?></title>
    <style>
        body { font-family: 'Inter', sans-serif; color: #333; line-height: 1.5; margin: 40px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #eee; padding-bottom: 20px; }
        .logo { height: 50px; margin-bottom: 10px; }
        .title { font-size: 24px; font-weight: bold; color: #0d6efd; margin-bottom: 5px; }
        .subtitle { color: #666; font-size: 14px; }
        
        .report-info { display: flex; justify-content: space-between; margin-bottom: 20px; font-size: 12px; background: #f8fafc; padding: 15px; border-radius: 8px; }
        .info-item { margin-bottom: 5px; }
        .info-label { font-weight: bold; color: #4b5563; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 12px; }
        th { background: #0d6efd !important; color: white !important; padding: 12px 8px; text-align: left; -webkit-print-color-adjust: exact; }
        td { padding: 10px 8px; border-bottom: 1px solid #eee; vertical-align: top; }
        tr:nth-child(even) { background: #f9f9f9; }
        
        .employee-list { margin: 0; padding-left: 15px; font-size: 11px; }
        .employee-list li { margin-bottom: 2px; }
        .emp-code { color: #6b7280; font-family: monospace; }
        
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
        
        #reportContent { background: white; padding: 20px; }
    </style>
    <!-- Include html2pdf.js library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
</head>
<body>
    <div class="action-bar no-print">
        <a href="departments.php" class="btn btn-secondary">Back</a>
        <button onclick="downloadPDF()" class="btn btn-danger">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
              <path d="M.5 9.9a.5.5 0 0 1 .5.5v2.5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2.5a.5.5 0 0 1 1 0v2.5a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2v-2.5a.5.5 0 0 1 .5-.5z"/>
              <path d="M7.646 11.854a.5.5 0 0 0 .708 0l3-3a.5.5 0 0 0-.708-.708L8.5 10.293V1.5a.5.5 0 0 0-1 0v8.793L5.354 8.146a.5.5 0 1 0-.708.708l3 3z"/>
            </svg>
            Download PDF
        </button>
        <button onclick="window.print()" class="btn btn-primary">Print Report</button>
    </div>

    <div id="reportContent">

    <div class="header">
        <img src="../assets/HELIX.png" alt="Logo" class="logo">
        <div class="title"><?php echo $companyName; ?></div>
        <div class="subtitle"><?php echo $reportTitle; ?></div>
    </div>

    <div class="report-info">
        <div>
            <div class="info-item"><span class="info-label">Report Type:</span> <?php echo $periodText; ?></div>
            <div class="info-item"><span class="info-label">Total Departments:</span> <?php echo count(array_filter($categories)); ?></div>
        </div>
        <div style="text-align: right;">
            <div class="info-item"><span class="info-label">Report Generated:</span> <?php echo date('d M Y, h:i A'); ?></div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 25%;">Department Name</th>
                <th style="width: 40%;">Employees</th>
                <th style="text-align: center; width: 15%;">Total Employees</th>
                <th style="text-align: center; width: 15%;">Total Projects</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($categories): ?>
                <?php foreach ($categories as $cat): ?>
                <?php 
                $stats = $categoryStats[$cat['ProjectCategory_id']] ?? ['employee_count' => 0, 'project_count' => 0]; 
                $deptEmployees = $categoryEmployeesData[$cat['ProjectCategory_id']] ?? [];
                ?>
                <tr>
                    <td>
                        <strong><?php echo htmlspecialchars($cat['Category_name']); ?></strong><br>
                        <small style="color: #666; font-size: 10px;"><?php echo htmlspecialchars($cat['Description'] ?? ''); ?></small>
                    </td>
                    <td>
                        <?php if ($deptEmployees): ?>
                            <ul class="employee-list">
                                <?php foreach ($deptEmployees as $emp): ?>
                                    <li>
                                        <span class="emp-code"><?php echo htmlspecialchars($emp['Emp_code']); ?></span> - 
                                        <?php echo htmlspecialchars($emp['Emp_firstName'] . ' ' . $emp['Emp_lastName']); ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else: ?>
                            <span style="color: #999; font-style: italic;">No employees assigned</span>
                        <?php endif; ?>
                    </td>
                    <td style="text-align: center; font-weight: bold;"><?php echo $stats['employee_count']; ?></td>
                    <td style="text-align: center;"><?php echo $stats['project_count']; ?></td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="4" style="text-align: center; color: #999; padding: 30px;">No departments found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="footer">
        © <?php echo date('Y'); ?> <?php echo $companyName; ?> - Confidentially Generated Internal Document
    </div>
    </div> <!-- End reportContent -->

    <script>
        function downloadPDF() {
            const element = document.getElementById('reportContent');
            const opt = {
                margin:       10,
                filename:     'departments_report_<?php echo date('Y-m-d'); ?>.pdf',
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
