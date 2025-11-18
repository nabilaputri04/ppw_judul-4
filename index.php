<?php
session_start();

$valid_username = "admin";
$valid_password = "12345";

$isLoggedIn = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;

// Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}

// Login Page
// LOGIN PAGE
if (!$isLoggedIn) {
    $login_error = "";

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
        $user = $_POST['username'] ?? "";
        $pass = $_POST['password'] ?? "";

        if ($user === $valid_username && $pass === $valid_password) {
            $_SESSION['logged_in'] = true;
            header("Location: index.php");
            exit;
        } else {
            $login_error = "Username atau password salah!";
        }
    }
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login - Contact Hub</title>

<style>
    body {
        margin: 0;
        padding: 0;
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #6a11cb, #612cf1ff);
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .login-container {
        width: 380px;
        padding: 35px;
        border-radius: 15px;
        background: rgba(255,255,255,0.12);
        box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        backdrop-filter: blur(10px);
        color: white;
        animation: fadeIn 0.7s ease-in-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    h2 {
        text-align: center;
        margin-bottom: 20px;
        letter-spacing: 1px;
        font-size: 28px;
        font-weight: 600;
    }

    label {
        font-size: 14px;
        font-weight: 500;
        margin-top: 12px;
        display: block;
    }

    input {
        width: 100%;
        padding: 12px;
        margin-top: 6px;
        border-radius: 10px;
        border: none;
        outline: none;
        font-size: 15px;
    }

    button {
        width: 100%;
        padding: 12px;
        background: #00c6ff;
        border: none;
        border-radius: 10px;
        color: white;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
        margin-top: 20px;
        transition: 0.2s;
    }

    button:hover {
        background: #009ad6;
        transform: scale(1.02);
    }

    .error {
        margin-top: 10px;
        background: rgba(255, 74, 74, 0.25);
        padding: 10px;
        border-radius: 8px;
        font-size: 14px;
        text-align: center;
        color: #ffe6e6;
    }
</style>

</head>
<body>

<div class="login-container">
    <h2>LOGIN</h2>

    <?php if($login_error): ?>
        <div class="error"><?= $login_error ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="hidden" name="login" value="1">

        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button>MASUK</button>
    </form>
</div>

</body>
</html>

<?php
exit;
}

//Contact System
if (!isset($_SESSION['contacts'])) {
    $_SESSION['contacts'] = [];
}

$contacts = &$_SESSION['contacts'];

$errors = [];
$editMode = false;
$data = ['id' => '', 'name' => '', 'phone' => '', 'email' => ''];


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // DELETE
    if (isset($_POST['delete'])) {
        $_SESSION['contacts'] = array_values(array_filter($_SESSION['contacts'], fn($c) => $c['id'] !== $_POST['id']));
        header("Location: index.php");
        exit;
    }

    // INPUT
    $name  = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);

    // VALIDATION
    if ($name === "" || strlen($name) < 3) {
        $errors['name'] = "Nama minimal 3 karakter";
    }

    if (!preg_match('/^[0-9]{10,13}$/', $phone)) {
        $errors['phone'] = "Nomor telepon harus 10–13 digit";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Format email tidak valid";
    }

    // SAVE
    if (empty($errors)) {
        if (isset($_POST['add'])) {
            $contacts[] = [
                'id' => uniqid(),
                'name'  => htmlspecialchars($name),
                'phone' => htmlspecialchars($phone),
                'email' => htmlspecialchars($email),
            ];
        }

        if (isset($_POST['update'])) {
            foreach ($contacts as &$c) {
                if ($c['id'] === $_POST['id']) {
                    $c['name']  = htmlspecialchars($name);
                    $c['phone'] = htmlspecialchars($phone);
                    $c['email'] = htmlspecialchars($email);
                }
            }
        }

        header("Location: index.php");
        exit;
    }

    $data = [
        'id' => $_POST['id'] ?? "",
        'name' => $name,
        'phone' => $phone,
        'email' => $email
    ];
}

// EDIT MODE
if (isset($_GET['edit'])) {
    $editMode = true;
    foreach ($contacts as $c) {
        if ($c['id'] === $_GET['edit']) {
            $data = $c;
        }
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Contact Hub</title>

<style>
    body {
        background: #f5f3ff;
        font-family: Arial, sans-serif;
        padding-bottom: 50px;
    }

    .container {
        width: 80%;
        margin: auto;
        padding-top: 30px;
    }

    h1 { text-align: center; color: #5b21b6; }

    .logout {
        text-align:right;
        margin-bottom:20px;
    }

    .logout a {
        padding:10px 16px;
        background:#ef4444;
        color:white;
        text-decoration:none;
        border-radius:8px;
    }

    .form-box {
        background:white;
        padding:20px;
        border-radius:15px;
        box-shadow:0px 5px 20px rgba(0,0,0,0.1);
        margin-bottom:30px;
    }

    label {
        font-weight:bold;
        margin-top:10px;
        display:block;
        color:#4c1d95;
    }

    input {
        width:100%;
        padding:10px;
        margin-top:5px;
        border:1px solid #c4b5fd;
        border-radius:8px;
    }

    .error-text {
        color:red;
        font-size:14px;
        margin-top:3px;
        margin-bottom:8px;
        display:block;
    }

    button {
        background:#6d28d9;
        border:none;
        padding:10px 20px;
        border-radius:10px;
        color:white;
        cursor:pointer;
        margin-top:15px;
    }

    /* TABLE */
    table {
        width:100%;
        border-collapse:collapse;
        background:white;
        border-radius:12px;
        overflow:hidden;
        box-shadow:0px 4px 15px rgba(0,0,0,0.08);
    }

    th {
        background:#e0d4ff;
        padding:15px;
        color:#4c1d95;
        text-align:left;
        border-bottom:2px solid #d6c8ff;
    }

    td {
        padding:14px;
        border-bottom:1px solid #f1eafe;
    }

    tr:hover { background:#f7f3ff; }

    .action-btn {
        padding:7px 12px;
        border-radius:8px;
        color:white;
        text-decoration:none;
        margin-right:5px;
        font-size:14px;
    }

    .edit  { background:#3b82f6; }
    .delete{ background:#ef4444; }
</style>

</head>
<body>

<div class="container">

    <div class="logout">
        <a href="?logout=1">Logout</a>
    </div>

    <h1>tyas contact hub</h1>

    <!-- FORM -->
    <div class="form-box">
        <h2><?= $editMode ? "Edit Kontak" : "Tambah Kontak" ?></h2>

        <form method="POST">
            <input type="hidden" name="id" value="<?= $data['id'] ?>">

            <label>Nama</label>
            <input type="text" name="name" value="<?= $data['name'] ?>">
            <span class="error-text"><?= $errors['name'] ?? "" ?></span>

            <label>Nomor Telepon</label>
            <input type="text" name="phone" value="<?= $data['phone'] ?>">
            <span class="error-text"><?= $errors['phone'] ?? "" ?></span>

            <label>Email</label>
            <input type="text" name="email" value="<?= $data['email'] ?>">
            <span class="error-text"><?= $errors['email'] ?? "" ?></span>

            <?php if ($editMode): ?>
                <button type="submit" name="update">Update Kontak</button>
            <?php else: ?>
                <button type="submit" name="add">Tambah Kontak</button>
            <?php endif; ?>
        </form>
    </div>

    <!-- TABLE -->
    <table>
        <tr>
            <th>Nama</th>
            <th>Telepon</th>
            <th>Email</th>
            <th>Aksi</th>
        </tr>

        <?php foreach ($contacts as $c): ?>
        <tr>
            <td><?= $c['name'] ?></td>
            <td><?= $c['phone'] ?></td>
            <td><?= $c['email'] ?></td>
            <td>
                <a class="action-btn edit" href="?edit=<?= $c['id'] ?>">Edit</a>

                <form method="POST" style="display:inline;">
                    <input type="hidden" name="id" value="<?= $c['id'] ?>">
                    <button class="action-btn delete" name="delete" onclick="return confirm('Hapus kontak ini?')">Hapus</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

</div>

</body>
</html>
