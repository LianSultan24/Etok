<?php
require_once 'config.php';

$conn   = getDBConnection();
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':    handleGet($conn);    break;
    case 'POST':   handlePost($conn);   break;
    case 'PUT':    handlePut($conn);    break;
    case 'DELETE': handleDelete($conn); break;
    default:       jsonResponse(false, null, 'Invalid request method');
}

// ── GET — fetch all users ─────────────────────────────────────
function handleGet($conn) {
    $sql = "SELECT
                u.User_ID,
                u.First_name,
                u.Last_name,
                u.Username,
                u.Email,
                u.Contact_Number,
                u.Status,
                u.Created_at,
                u.Role_ID,
                r.Role_Name
            FROM users u
            LEFT JOIN role_tb r ON u.Role_ID = r.Role_ID
            ORDER BY u.Created_at DESC";

    $result = $conn->query($sql);

    if ($result) {
        $users = [];
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
        jsonResponse(true, $users, 'Users fetched successfully');
    } else {
        // Common cause: First_name or Last_name column missing — run migration_add_names.sql
        jsonResponse(false, null, 'DB error: ' . $conn->error . ' — Did you run migration_add_names.sql?');
    }
}

// ── POST — create new user ────────────────────────────────────
function handlePost($conn) {
    $data = json_decode(file_get_contents('php://input'), true);

    // Accept either separate First_name/Last_name OR a combined Username
    $firstName = isset($data['First_name']) ? trim($data['First_name']) : '';
    $lastName  = isset($data['Last_name'])  ? trim($data['Last_name'])  : '';

    // Build Username from names if not explicitly provided
    $username = isset($data['Username']) && $data['Username']
        ? trim($data['Username'])
        : trim($firstName . ' ' . $lastName);

    $email    = $conn->real_escape_string($data['Email']);
    $password = password_hash($data['Password'], PASSWORD_BCRYPT);
    $contact  = $conn->real_escape_string($data['Contact_Number'] ?? '');
    $status   = $conn->real_escape_string($data['Status']         ?? 'active');
    $roleId   = intval($data['Role_ID'] ?? 2);

    $fnEsc   = $conn->real_escape_string($firstName);
    $lnEsc   = $conn->real_escape_string($lastName);
    $unEsc   = $conn->real_escape_string($username);

    $sql = "INSERT INTO users
                (First_name, Last_name, Username, Email, Password,
                 Contact_Number, Status, Role_ID, Created_at)
            VALUES
                ('$fnEsc', '$lnEsc', '$unEsc', '$email', '$password',
                 '$contact', '$status', $roleId, NOW())";

    if ($conn->query($sql)) {
        jsonResponse(true, ['id' => $conn->insert_id], 'User created successfully');
    } else {
        jsonResponse(false, null, 'Error creating user: ' . $conn->error);
    }
}

// ── PUT — update user (status, name, etc.) ────────────────────
function handlePut($conn) {
    $data   = json_decode(file_get_contents('php://input'), true);
    $userId = intval($data['User_ID']);

    if (!$userId) {
        jsonResponse(false, null, 'User ID is required');
        return;
    }

    $sets = [];

    if (isset($data['Status'])) {
        $sets[] = "Status = '" . $conn->real_escape_string($data['Status']) . "'";
    }
    if (isset($data['First_name'])) {
        $sets[] = "First_name = '" . $conn->real_escape_string($data['First_name']) . "'";
    }
    if (isset($data['Last_name'])) {
        $sets[] = "Last_name = '" . $conn->real_escape_string($data['Last_name']) . "'";
    }
    if (isset($data['Username'])) {
        $sets[] = "Username = '" . $conn->real_escape_string($data['Username']) . "'";
    }
    if (isset($data['Email'])) {
        $sets[] = "Email = '" . $conn->real_escape_string($data['Email']) . "'";
    }
    if (isset($data['Contact_Number'])) {
        $sets[] = "Contact_Number = '" . $conn->real_escape_string($data['Contact_Number']) . "'";
    }
    if (isset($data['Role_ID'])) {
        $sets[] = "Role_ID = " . intval($data['Role_ID']);
    }

    if (empty($sets)) {
        jsonResponse(false, null, 'Nothing to update');
        return;
    }

    $sql = "UPDATE users SET " . implode(', ', $sets) . " WHERE User_ID = $userId";

    if ($conn->query($sql)) {
        jsonResponse(true, null, 'User updated successfully');
    } else {
        jsonResponse(false, null, 'Error updating user: ' . $conn->error);
    }
}

// ── DELETE — archive user (move to user_archive_tb) ──────────
function handleDelete($conn) {
    $userId = isset($_GET['id']) ? intval($_GET['id']) : null;

    if (!$userId) {
        jsonResponse(false, null, 'User ID is required');
        return;
    }

    // Fetch full user details (including new name columns)
    $sql = "SELECT
                u.User_ID, u.First_name, u.Last_name, u.Username,
                u.Email, u.Password, u.Contact_Number, u.Status,
                u.Role_ID, u.Created_at,
                r.Role_Name
            FROM users u
            LEFT JOIN role_tb r ON u.Role_ID = r.Role_ID
            WHERE u.User_ID = $userId";

    $result = $conn->query($sql);

    if (!$result || $result->num_rows === 0) {
        jsonResponse(false, null, 'User not found');
        return;
    }

    $u = $result->fetch_assoc();

    // Insert into archive (with First_name & Last_name)
    $archiveSql = "INSERT INTO users_archive_tb
                    (User_ID, First_name, Last_name, Username, Email,
                     Password, Contact_Number, Status, Role_ID, Role_Name,
                     Created_at, Archived_at)
                   VALUES (
                    {$u['User_ID']},
                    '" . $conn->real_escape_string($u['First_name']) . "',
                    '" . $conn->real_escape_string($u['Last_name'])  . "',
                    '" . $conn->real_escape_string($u['Username'])   . "',
                    '" . $conn->real_escape_string($u['Email'])      . "',
                    '" . $conn->real_escape_string($u['Password'])   . "',
                    '" . $conn->real_escape_string($u['Contact_Number']) . "',
                    '" . $conn->real_escape_string($u['Status'])     . "',
                    {$u['Role_ID']},
                    '" . $conn->real_escape_string($u['Role_Name'] ?? '') . "',
                    '" . $u['Created_at'] . "',
                    NOW()
                   )";

    if ($conn->query($archiveSql)) {
        // Delete from main table
        if ($conn->query("DELETE FROM users WHERE User_ID = $userId")) {
            jsonResponse(true, null, 'User archived successfully');
        } else {
            jsonResponse(false, null, 'Archived but failed to delete original: ' . $conn->error);
        }
    } else {
        jsonResponse(false, null, 'Error archiving user: ' . $conn->error);
    }
}

$conn->close();
?>