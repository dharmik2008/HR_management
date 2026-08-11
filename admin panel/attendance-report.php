<?php
require_once __DIR__ . '/../backend/bootstrap.php';
// Allow both Admin and Employee to view this report
if (!Session::isAdmin() && !Session::isEmployee()) {
    Auth::requireLogin();
}

$attendanceModel = new AttendanceModel($db);
$empModel = new EmployeeModel($db);
$categoryModel = new ProjectCategoryModel($db);

$userId = Session::getUserId();
$isAdmin = Session::isAdmin();

// Get filters from URL
$startDate = isset($_GET['start_date']) ? sanitize($_GET['start_date']) : date('Y-m-01');
$endDate = isset($_GET['end_date']) ? sanitize($_GET['end_date']) : date('Y-m-t');

// Security: Employees can ONLY view their own report
if (!$isAdmin) {
    $filterEmpId = $userId;
    $filterCategoryId = null; // Employees cannot filter by department
} else {
    $filterEmpId = !empty($_GET['emp_id']) ? sanitize($_GET['emp_id']) : null;
    $filterCategoryId = !empty($_GET['category_id']) ? sanitize($_GET['category_id']) : null;
}

// Get all filtered attendance without pagination for report
$attendance = $attendanceModel->getAllAttendance($startDate, $endDate, null, 10000, 0, $filterEmpId, $filterCategoryId);

$selectedEmp = $filterEmpId ? $empModel->getEmployeeById($filterEmpId) : null;
$selectedCat = $filterCategoryId ? $categoryModel->getCategoryById($filterCategoryId) : null;

$companyName = "HELIX HRMS";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="../assets/HELIX.png">
    <title>Attendance Report - <?php echo date('Y-m-d'); ?></title>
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
        td { padding: 10px 8px; border-bottom: 1px solid #eee; }
        tr:nth-child(even) { background: #f9f9f9; }
        
        .status-badge { padding: 4px 8px; border-radius: 4px; font-weight: 600; font-size: 10px; text-transform: uppercase; }
        .status-present { background: #dcfce7 !important; color: #166534 !important; }
        .status-absent { background: #fee2e2 !important; color: #991b1b !important; }
        .status-wfh { background: #fef9c3 !important; color: #854d0e !important; }
        .status-leave { background: #e0f2fe !important; color: #075985 !important; }
        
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
        <?php 
        $backUrl = $isAdmin ? 'attendance-admin.php' : 'attendance.php';
        $fullBackUrl = $backUrl . ($_SERVER['QUERY_STRING'] ? '?'.$_SERVER['QUERY_STRING'] : '');
        ?>
        <a href="<?php echo $fullBackUrl; ?>" class="btn btn-secondary">Back</a>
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
        <div class="subtitle">Employee Attendance Report</div>
    </div>

    <div class="report-info">
        <div>
            <div class="info-item"><span class="info-label">Period:</span> <?php echo formatDate($startDate); ?> to <?php echo formatDate($endDate); ?></div>
            <div class="info-item">
                <span class="info-label">Department:</span> 
                <?php 
                if ($selectedCat) {
                    echo htmlspecialchars($selectedCat['Category_name']);
                } elseif ($selectedEmp && isset($selectedEmp['Category_name'])) {
                    echo htmlspecialchars($selectedEmp['Category_name']);
                } else {
                    echo 'All';
                }
                ?>
            </div>
            <div class="info-item"><span class="info-label">Employee:</span> <?php echo $selectedEmp ? htmlspecialchars($selectedEmp['Emp_firstName'].' '.$selectedEmp['Emp_lastName']) : 'All Employees'; ?></div>
        </div>
        <div style="text-align: right;">
            <div class="info-item"><span class="info-label">Report Generated:</span> <?php echo date('d M Y, h:i A'); ?></div>
            <div class="info-item"><span class="info-label">Total Records:</span> <?php echo count($attendance); ?></div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Employee Name</th>
                <th>Dept</th>
                <th>Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($attendance): ?>
                <?php foreach ($attendance as $att): ?>
                <tr>
                    <td><strong><?php echo htmlspecialchars($att['Emp_firstName'].' '.$att['Emp_lastName']); ?></strong><br><small><?php echo htmlspecialchars($att['Emp_email']??''); ?></small></td>
                    <td><?php echo htmlspecialchars($att['Category_name'] ?? '—'); ?></td>
                    <td><?php echo formatDate($att['Date']); ?></td>
                    <td>
                        <?php 
                        $statusClass = 'status-' . strtolower($att['Status']);
                        ?>
                        <span class="status-badge <?php echo $statusClass; ?>"><?php echo htmlspecialchars($att['Status']); ?></span>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="4" style="text-align: center; color: #999; padding: 30px;">No attendance records found for the selected filters.</td></tr>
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
                filename:     'attendance_report_<?php echo date('Y-m-d'); ?>.pdf',
                image:        { type: 'jpeg', quality: 1.0 },
                html2canvas:  { scale: 2, useCORS: true },
                jsPDF:        { unit: 'mm', format: 'a4', orientation: 'portrait' }
            };

            // New Promise-based usage:
            html2pdf().set(opt).from(element).save();
        }

        // Auto-download if 'auto=1' is in the URL
        window.onload = function() {
            if(window.location.search.includes('auto=1')) {
                downloadPDF();
            }
        };
    </script>
</body>
</html>
