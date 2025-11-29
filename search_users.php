<?php
/*
 * search_users.php
 * Internal tool to search for user records.
 * Note: Database connection setup is mocked for this example.
 */

// Mock Database Connection
$mysqli = new mysqli("localhost", "db_user", "db_pass", "employees");

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Custom "Sanitization" Function
// VULNERABILITY: This only escapes quotes but doesn't handle all SQLi cases 
// or prevent XSS in the output.
function clean_input($data) {
    $data = trim($data);
    $data = str_replace("'", "\'", $data); // Poor man's escaping
    return $data;
}

$search_term = "";
$results = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $search_term = clean_input($_POST['query']);

    // VULNERABILITY: SQL Injection
    // Although single quotes are escaped, if the query context changes 
    // or if the escaping is bypassed (e.g., numeric context), this fails.
    // Also, manual escaping is prone to errors.
    $sql = "SELECT id, username, email FROM users WHERE username LIKE '%$search_term%'";
    
    $result = $mysqli->query($sql);

    if ($result) {
        while($row = $result->fetch_assoc()) {
            $results[] = $row;
        }
    } else {
        // VULNERABILITY: Error-based SQLi / Information Leakage
        echo "Error: " . $mysqli->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head><title>User Search</title></head>
<body>
    <h1>Internal User Search</h1>
    <form method="post" action="">
        Search: <input type="text" name="query" value="">
        <input type="submit" value="Find">
    </form>

    <hr>
    <?php if (!empty($search_term)): ?>
        <!-- VULNERABILITY: Reflected XSS -->
        <!-- The $search_term is echoed back without htmlspecialchars() -->
        <h3>Results for: <?php echo $search_term; ?></h3>
    <?php endif; ?>

    <ul>
    <?php foreach ($results as $user): ?>
        <li>
            <?php echo $user['username']; ?> (<?php echo $user['email']; ?>)
        </li>
    <?php endforeach; ?>
    </ul>
</body>
</html>