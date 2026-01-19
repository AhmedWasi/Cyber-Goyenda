<?php
session_start();
require_once __DIR__ . '/backend/db.php';

if(!isset($_SESSION['user'])){
    header("Location: index.html");
    exit();
}

$incident = null;
$incident_id = null;

if(isset($_GET['incident_id'])){
    $incident_id = intval($_GET['incident_id']);

    $sql = "
    SELECT ui.*, it.description AS template_desc
    FROM user_incidents ui
    LEFT JOIN incident_templates it ON ui.matched_template_id = it.id
    WHERE ui.id = '$incident_id'
    ";

    $res = $conn->query($sql);
    if($res && $res->num_rows > 0){
        $incident = $res->fetch_assoc();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Incident Result</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-black text-white font-sans">

<!-- HEADER -->
<header class="p-4 border-b border-gray-700 flex justify-between">
    <h1 class="text-xl font-bold">
        <span class="text-cyan-400">Cyber</span>
        <span class="text-white"> গোয়েন্দা</span>
    </h1>
    <a href="index.html" class="text-gray-300 hover:text-cyan-400">Home</a>
</header>

<!-- RESULT BOX -->
<section class="py-16">
    <div class="max-w-2xl mx-auto section-box">

        <h2 class="text-3xl font-bold text-cyan-400 mb-6 text-center">
            Incident Result
        </h2>

        <?php if($incident && $incident['status'] === 'matched'): ?>

            <!-- ✅ MATCHED INCIDENT -->
            <div class="space-y-3 text-lg">

                <p>
                    <span class="text-gray-400">Type:</span>
                    <span class="font-semibold">
                        <?= htmlspecialchars($incident['type']) ?>
                    </span>
                </p>

                <p>
                    <span class="text-gray-400">Severity:</span>
                    <span class="font-semibold">
                        <?= htmlspecialchars($incident['severity']) ?>
                    </span>
                </p>

                <p>
                    <span class="text-gray-400">Status:</span>
                    <span class="text-green-400 font-semibold">MATCHED</span>
                </p>

                <p class="text-gray-400 mt-4">Description:</p>
                <div class="bg-gray-800 p-3 rounded">
                    <?= htmlspecialchars($incident['description']) ?>
                </div>

                <div class="mt-4 p-4 border border-green-400 rounded">
                    <p class="text-green-400 font-semibold">
                        ✔ Incident matched successfully
                    </p>
                    <p class="text-gray-300 mt-2">
                        <?= htmlspecialchars($incident['template_desc']) ?>
                    </p>
                </div>
            </div>

        <?php else: ?>

            <!-- ⚠ NO MATCH FOUND -->
            <div class="mt-6 p-4 border border-yellow-400 rounded text-center">
                <p class="text-yellow-400 font-semibold text-lg">
                    ⚠ No match found. Expert assistance recommended.
                </p>

                <a href="request-expert.html"
                   class="inline-block mt-4 auth-btn">
                    Request Expert
                </a>
            </div>

        <?php endif; ?>

        <!-- ACTION BUTTONS -->
        <div class="mt-8 flex justify-between">
            <a href="submit-incident.html" class="auth-btn">
                Submit Another Incident
            </a>

            <?php if($incident && $incident['status'] === 'matched'): ?>
                <a href="generate-pdf.php?incident_id=<?= $incident_id ?>"
                   class="auth-btn green">
                    Download PDF
                </a>
            <?php endif; ?>
        </div>

    </div>
</section>

</body>
</html>
