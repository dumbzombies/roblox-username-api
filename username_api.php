<?php
header('Content-Type: application/json');

// Get username from query parameter
$username = $_GET['username'] ?? null;

if (!$username) {
    echo json_encode(['error' => 'Username parameter is required']);
    exit;
}

// Step 1: Get User ID from username
$userIdUrl = 'https://api.roblox.com/users/get-by-username?username=' . urlencode($username);
$userIdResponse = file_get_contents($userIdUrl);
$userData = json_decode($userIdResponse, true);

if (!isset($userData['Id'])) {
    echo json_encode(['error' => 'User not found']);
    exit;
}

$userId = $userData['Id'];

// Step 2: Get detailed user information
$userDetailsUrl = 'https://users.roblox.com/v1/users/' . $userId;
$userDetailsResponse = file_get_contents($userDetailsUrl);
$userDetails = json_decode($userDetailsResponse, true);

// Return combined data
echo json_encode([
    'success' => true,
    'userId' => $userId,
    'username' => $userDetails['name'] ?? null,
    'displayName' => $userDetails['displayName'] ?? null,
    'description' => $userDetails['description'] ?? null,
    'created' => $userDetails['created'] ?? null,
    'isBanned' => $userDetails['isBanned'] ?? null,
    'hasVerifiedBadge' => $userDetails['hasVerifiedBadge'] ?? null
]);
?>