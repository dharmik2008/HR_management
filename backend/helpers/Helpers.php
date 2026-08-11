<?php
/**
 * Global Helper Functions
 */

/**
 * Generate URL path
 * @param string $path - Path relative to the app root (e.g., 'index.php', 'admin panel/dashboard.php')
 * @return string - Full URL
 */
function url($path = '') {
    $path = ltrim($path, '/');
    return APP_URL . '/' . $path;
}

/**
 * Generate asset URL
 * @param string $asset - Asset path relative to assets folder (e.g., 'css/style.css', 'HELIX.png')
 * @return string - Full asset URL
 */
function asset($asset = '') {
    $asset = ltrim($asset, '/');
    return APP_URL . '/assets/' . $asset;
}

/**
 * Redirect to a URL
 * @param string $path - Path relative to the app root
 * @param int $statusCode - HTTP status code (default: 302)
 */
function redirect($path, $statusCode = 302) {
    header('Location: ' . url($path), true, $statusCode);
    exit;
}

/**
 * Sanitize input
 */
function sanitize($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * Validate email
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Validate date format
 */
function isValidDate($date, $format = 'Y-m-d') {
    $d = DateTime::createFromFormat($format, $date);
    return $d && $d->format($format) === $date;
}

/**
 * Hash password
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
}

/**
 * Check password
 */
function checkPassword($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Redirect with message
 */
function redirectWithMessage($url, $message, $type = 'success') {
    Session::set('message', ['text' => $message, 'type' => $type]);
    // If $url doesn't start with http, assume it's a relative path
    if (!preg_match('/^https?:\\/\\//i', $url)) {
        $url = url($url);
    }
    header('Location: ' . $url);
    exit;
}

/**
 * Send welcome email to newly created employee
 */
function sendEmployeeWelcomeEmail($email, $fullName, $roleName, $loginId, $plainPassword) {
    if (empty($email)) {
        return false;
    }

    try {
        require_once __DIR__ . '/../../PHPMailer/Exception.php';
        require_once __DIR__ . '/../../PHPMailer/PHPMailer.php';
        require_once __DIR__ . '/../../PHPMailer/SMTP.php';

        $mail = new PHPMailer\PHPMailer\PHPMailer(true);

        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'helix7606@gmail.com';
        $mail->Password   = 'bqsotumvuxhstffa';
        $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = 465;

        $mail->setFrom('helix7606@gmail.com', 'HR System');
        $mail->addAddress($email);

        $logoPath = __DIR__ . '/../../assets/HELIX.png';
        if (file_exists($logoPath)) {
            $mail->addEmbeddedImage($logoPath, 'helix_logo');
            $logoHtml = "<img src='cid:helix_logo' alt='HELIX' style='height: 60px; width: auto;'>";
        } else {
            $logoHtml = "<h2 style='color: #000; font-size: 28px; font-weight: 800; letter-spacing: -0.5px; margin: 0;'>HELIX</h2>";
        }

        $safeName = htmlspecialchars($fullName ?: 'Employee', ENT_QUOTES, 'UTF-8');
        $safeRole = htmlspecialchars($roleName ?: 'Employee', ENT_QUOTES, 'UTF-8');
        $safeLoginId = htmlspecialchars($loginId ?: $email, ENT_QUOTES, 'UTF-8');
        $safePassword = htmlspecialchars($plainPassword ?: '', ENT_QUOTES, 'UTF-8');
        $loginUrl = APP_URL . '/index.php';

        $mail->isHTML(true);
        $mail->Subject = 'Your HRMS account details';
        $mail->Body = "
            <div style='font-family: -apple-system, BlinkMacSystemFont, \"Segoe UI\", Roboto, \"Helvetica Neue\", Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 40px 20px; color: #1a1a1a;'>
                <div style='text-align: center; margin-bottom: 32px;'>
                    $logoHtml
                </div>
                <h1 style='font-size: 28px; font-weight: 800; text-align: center; margin-bottom: 20px; color: #000;'>Welcome to HELIX HRMS</h1>
                <p style='font-size: 16px; line-height: 1.6; margin-bottom: 18px;'>Hi $safeName,</p>
                <p style='font-size: 16px; line-height: 1.6; margin-bottom: 18px;'>You are registered as <strong>$safeRole</strong>. Below are your login details for the HRMS portal:</p>
                <div style='background-color: #f4f4f4; border-radius: 12px; padding: 20px; margin-bottom: 20px;'>
                    <p style='margin: 0 0 8px; font-size: 15px;'><strong>Login ID:</strong> $safeLoginId</p>
                    <p style='margin: 0; font-size: 15px;'><strong>Password:</strong> $safePassword</p>
                </div>
                <p style='font-size: 15px; line-height: 1.6; margin-bottom: 18px;'>You can log in here: <a href='$loginUrl' style='color: #4f46e5;'>$loginUrl</a></p>
                <p style='font-size: 13px; color: #666; margin-top: 24px;'>For security, please change your password after your first login.</p>
                <div style='margin-top: 40px; padding-top: 16px; border-top: 1px solid #eee; text-align: center; font-size: 12px; color: #aaa;'>
                    &copy; " . date('Y') . " HELIX HRMS. All rights reserved.
                </div>
            </div>
        ";

        $mail->AltBody = "Welcome to HELIX HRMS\n\n" .
            "Name: " . ($fullName ?: 'Employee') . "\n" .
            "Role: " . ($roleName ?: 'Employee') . "\n" .
            "Login ID: " . ($loginId ?: $email) . "\n" .
            "Password: " . ($plainPassword ?: '') . "\n" .
            "Login: " . $loginUrl . "\n\n" .
            "Please change your password after first login.";

        return $mail->send();
    } catch (Exception $e) {
        return false;
    }
}

/**
 * Send leave status email to employee
 */
function sendLeaveStatusEmail($email, $fullName, $leaveType, $startDate, $endDate, $days, $status) {
    if (empty($email)) {
        return false;
    }

    try {
        require_once __DIR__ . '/../../PHPMailer/Exception.php';
        require_once __DIR__ . '/../../PHPMailer/PHPMailer.php';
        require_once __DIR__ . '/../../PHPMailer/SMTP.php';

        $mail = new PHPMailer\PHPMailer\PHPMailer(true);

        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'helix7606@gmail.com';
        $mail->Password   = 'bqsotumvuxhstffa';
        $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = 465;

        $mail->setFrom('helix7606@gmail.com', 'HR System');
        $mail->addAddress($email);

        $logoPath = __DIR__ . '/../../assets/HELIX.png';
        if (file_exists($logoPath)) {
            $mail->addEmbeddedImage($logoPath, 'helix_logo');
            $logoHtml = "<img src='cid:helix_logo' alt='HELIX' style='height: 60px; width: auto;'>";
        } else {
            $logoHtml = "<h2 style='color: #000; font-size: 28px; font-weight: 800; letter-spacing: -0.5px; margin: 0;'>HELIX</h2>";
        }

        $safeName = htmlspecialchars($fullName ?: 'Employee', ENT_QUOTES, 'UTF-8');
        $safeType = htmlspecialchars($leaveType ?: 'Leave', ENT_QUOTES, 'UTF-8');
        $safeStatus = htmlspecialchars($status ?: 'Updated', ENT_QUOTES, 'UTF-8');
        $safeDays = htmlspecialchars((string)$days, ENT_QUOTES, 'UTF-8');
        $start = $startDate ? date('M d, Y', strtotime($startDate)) : '';
        $end = $endDate ? date('M d, Y', strtotime($endDate)) : '';
        $range = trim($start) && trim($end) ? "$start to $end" : '';

        $mail->isHTML(true);
        $mail->Subject = "Leave request $safeStatus";
        $mail->Body = "
            <div style='font-family: -apple-system, BlinkMacSystemFont, \"Segoe UI\", Roboto, \"Helvetica Neue\", Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 40px 20px; color: #1a1a1a;'>
                <div style='text-align: center; margin-bottom: 32px;'>
                    $logoHtml
                </div>
                <h1 style='font-size: 24px; font-weight: 800; text-align: center; margin-bottom: 16px; color: #000;'>Leave Request $safeStatus</h1>
                <p style='font-size: 16px; line-height: 1.6; margin-bottom: 18px;'>Hi $safeName,</p>
                <p style='font-size: 16px; line-height: 1.6; margin-bottom: 18px;'>Your leave request has been <strong>$safeStatus</strong>.</p>
                <div style='background-color: #f4f4f4; border-radius: 12px; padding: 20px; margin-bottom: 20px;'>
                    <p style='margin: 0 0 8px; font-size: 15px;'><strong>Type:</strong> $safeType</p>
                    <p style='margin: 0 0 8px; font-size: 15px;'><strong>Dates:</strong> $range</p>
                    <p style='margin: 0; font-size: 15px;'><strong>Days:</strong> $safeDays</p>
                </div>
                <div style='margin-top: 30px; padding-top: 16px; border-top: 1px solid #eee; text-align: center; font-size: 12px; color: #aaa;'>
                    &copy; " . date('Y') . " HELIX HRMS. All rights reserved.
                </div>
            </div>
        ";

        $mail->AltBody = "Leave Request $status\n\n" .
            "Name: " . ($fullName ?: 'Employee') . "\n" .
            "Type: " . ($leaveType ?: 'Leave') . "\n" .
            "Dates: " . ($range ?: '') . "\n" .
            "Days: " . ($days ?: '') . "\n" .
            "Status: " . ($status ?: 'Updated');

        return $mail->send();
    } catch (Exception $e) {
        return false;
    }
}

/**
 * Get and clear message
 */
function getMessage() {
    $message = Session::get('message');
    Session::remove('message');
    return $message;
}

/**
 * Get file extension
 */
function getFileExtension($filename) {
    return strtolower(pathinfo($filename, PATHINFO_EXTENSION));
}

/**
 * Generate unique filename
 */
function generateUniqueFilename($originalName) {
    $ext = getFileExtension($originalName);
    return uniqid('file_') . '_' . time() . '.' . $ext;
}

/**
 * Format date
 */
function formatDate($date, $format = 'd M Y') {
    return date($format, strtotime($date));
}

/**
 * Format time
 */
function formatTime($time, $format = 'h:i A') {
    return date($format, strtotime($time));
}

/**
 * Get initials from name
 */
function getInitials($firstName, $lastName) {
    return strtoupper(substr($firstName, 0, 1) . substr($lastName, 0, 1));
}

/**
 * Get full URL for profile picture (handles relative/absolute paths)
 */
function getProfilePicUrl($profilePicPath) {
    if (empty($profilePicPath)) {
        return null;
    }

    // If already an URL
    if (preg_match('/^https?:\\/\\//i', $profilePicPath)) {
        return $profilePicPath;
    }

    $path = str_replace('\\', '/', $profilePicPath);

    // If stored as relative uploads path
    if (strpos($path, 'uploads/') === 0) {
        return APP_URL . '/' . $path;
    }

    // If stored as absolute path on disk, try to convert to relative URL
    $projectRoot = str_replace('\\', '/', realpath(__DIR__ . '/../../'));
    $normalizedPath = str_replace('\\', '/', $profilePicPath);

    if (strpos($normalizedPath, $projectRoot) === 0) {
        $relative = ltrim(str_replace($projectRoot, '', $normalizedPath), '/');
        return APP_URL . '/' . $relative;
    }

    // Fallback: return as-is
    return $profilePicPath;
}

/**
 * Convert camelCase to normal text
 */
function humanize($text) {
    return ucwords(str_replace('_', ' ', $text));
}

/**
 * Check if file upload is valid
 */
function isValidFileUpload($file, $maxSize = MAX_FILE_SIZE) {
    if (!isset($file['tmp_name']) || !isset($file['name'])) {
        return false;
    }
    
    if ($file['size'] > $maxSize) {
        return false;
    }
    
    $ext = getFileExtension($file['name']);
    if (!in_array($ext, ALLOWED_FILE_TYPES)) {
        return false;
    }
    
    return true;
}

/**
 * Save uploaded file
 */
function saveUploadedFile($file, $directory) {
    if (!isValidFileUpload($file)) {
        return false;
    }
    
    if (!is_dir($directory)) {
        mkdir($directory, 0755, true);
    }
    
    $newFilename = generateUniqueFilename($file['name']);
    $filePath = $directory . '/' . $newFilename;
    
    if (move_uploaded_file($file['tmp_name'], $filePath)) {
        return [
            'filename' => $newFilename,
            'path' => $filePath,
            'relative_path' => str_replace(__DIR__ . '/../../', '', $filePath)
        ];
    }
    
    return false;
}
?>