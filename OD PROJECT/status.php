<?php
session_start();
$dsn = 'mysql:host=localhost;dbname=od_system';
$username = 'your_username';
$password = 'your_password';
try {
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Replace with actual student identifier (e.g., from login session)
$stmt = $pdo->prepare("SELECT * FROM od_requests WHERE student_name = ? ORDER BY created_at DESC LIMIT 1");
$stmt->execute([$_SESSION['student_name'] ?? '']); // Adjust based on authentication
$request = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OD Request Status</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background: linear-gradient(135deg, #0a0f1c, #1a1f3a, #2d1b69, #1e1b4b); min-height: 100vh; }
        .glass-effect { background: rgba(255, 255, 255, 0.12); backdrop-filter: blur(25px); border: 1px solid rgba(255, 255, 255, 0.25); }
    </style>
</head>
<body class="text-white">
    <div class="container mx-auto px-6 py-8">
        <h1 class="text-4xl font-bold text-center mb-8">OD Request Status</h1>
        <div class="glass-effect rounded-3xl p-8 max-w-2xl mx-auto">
            <?php if ($request): ?>
                <p><strong>Student:</strong> <?php echo htmlspecialchars($request['student_name']); ?></p>
                <p><strong>Registration Number:</strong> <?php echo htmlspecialchars($request['reg_no']); ?></p>
                <p><strong>Status:</strong> <?php echo htmlspecialchars($request['status']); ?></p>
                <?php if ($request['status'] === 'Approved' && $request['pdf_path']): ?>
                    <a href="<?php echo htmlspecialchars($request['pdf_path']); ?>" download class="inline-block mt-4 bg-gradient-to-r from-cyan-400 to-purple-500 text-white px-6 py-3 rounded-lg hover:scale-105 transition-all">Download Final Letter</a>
                <?php endif; ?>
            <?php else: ?>
                <p>No recent OD request found.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>