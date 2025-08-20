<?php
session_start();
require_once 'config.php';

// Check if logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Fetch requests based on user role
$role = $_SESSION['role'];
$department = $_SESSION['department'];
$query = ($role === 'Tutor') ? 
    "SELECT * FROM od_requests WHERE department = ? AND tutor_approved_at IS NULL" : 
    "SELECT * FROM od_requests WHERE department = ? AND tutor_approved_at IS NOT NULL AND hod_approved_at IS NULL";
$stmt = $pdo->prepare($query);
$stmt->execute([$department]);
$requests = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OD Request Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-b from-gray-900 via-gray-800 to-gray-700 min-h-screen">
    <div class="container mx-auto px-6 py-8">
        <div class="flex justify-center mb-8">
            <div class="w-28 h-28 bg-gradient-to-br from-cyan-400 via-purple-500 to-pink-500 rounded-3xl shadow-2xl flex items-center justify-center logo-glow">
                <img src="ace.jpg" alt="ACE Logo" class="w-full h-full object-contain">
            </div>
        </div>
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-white">OD Requests (<?php echo htmlspecialchars($role); ?>)</h2>
            <a href="logout.php" class="text-white bg-red-600 p-2 rounded-md hover:bg-red-700">Logout</a>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-lg">
            <h3 class="text-xl font-semibold mb-4">Pending Requests</h3>
            <?php if (empty($requests)): ?>
                <p>No pending requests.</p>
            <?php else: ?>
                <table class="w-full border-collapse">
                    <thead>
                        <tr class="bg-gray-200">
                            <th class="border p-2">Student Name</th>
                            <th class="border p-2">Reg No</th>
                            <th class="border p-2">Reason</th>
                            <th class="border p-2">Date</th>
                            <th class="border p-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($requests as $request): ?>
                            <tr>
                                <td class="border p-2"><?php echo htmlspecialchars($request['student_name']); ?></td>
                                <td class="border p-2"><?php echo htmlspecialchars($request['reg_no']); ?></td>
                                <td class="border p-2"><?php echo htmlspecialchars($request['reason'] . ($request['other_reason'] ? ' (' . $request['other_reason'] . ')' : '')); ?></td>
                                <td class="border p-2"><?php echo htmlspecialchars($request['date_od']); ?></td>
                                <td class="border p-2">
                                    <a href="approve.php?id=<?php echo $request['id']; ?>&role=<?php echo $role; ?>&action=approve" class="text-green-600 hover:underline">Approve</a>
                                    <a href="approve.php?id=<?php echo $request['id']; ?>&role=<?php echo $role; ?>&action=reject" class="text-red-600 hover:underline ml-2">Reject</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>