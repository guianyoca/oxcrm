<?php
$token = "oxcrmojOIAvlEeUmmeBQHQBOyJGjvIlWqcSPdeNThuhjSCORYWiHDUOlqGwPvavpzqSct";
$url = "http://82.25.75.67:3000/api/trpc/project.all"; // Probando endpoint común de Dokploy

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer $token",
    "Content-Type: application/json"
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
$httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP Code: $httpcode\n";
echo "Response: $response\n";
