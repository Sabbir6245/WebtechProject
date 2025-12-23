<?php
session_start();

$isLoggedIn = $_SESSION["isLoggedIn"] ?? false;
if ($isLoggedIn) {
    header("Location: dashboard.php");
}

$usernameErr = $_SESSION["usernameErr"] ?? "";
$passwordErr = $_SESSION["passwordErr"] ?? "";
$emailErr    = $_SESSION["emailErr"] ?? "";
$phnErr      = $_SESSION["phnErr"] ?? "";
$addressErr  = $_SESSION["addressErr"] ?? "";
$roleErr     = $_SESSION["roleErr"] ?? "";
$registerErr = $_SESSION["RegisterErr"] ?? "";

$previousValues = $_SESSION["previousValues"] ?? [];

unset($_SESSION["usernameErr"]);
unset($_SESSION["passwordErr"]);
unset($_SESSION["emailErr"]);
unset($_SESSION["phnErr"]);
unset($_SESSION["addressErr"]);
unset($_SESSION["roleErr"]);
unset($_SESSION["RegisterErr"]);
unset($_SESSION["previousValues"]);
?>

<html>
<head>
    <title>Registration</title>
</head>
<body>

<form method="post" action="../../Controller/regauth.php">
    <table>

        <tr>
            <td>Username</td>
            <td>
                <input type="text" name="username"
                       value="<?php echo $previousValues['username'] ?? ''; ?>">
            </td>
            <td><?php echo $usernameErr; ?></td>
        </tr>

        <tr>
            <td>Password</td>
            <td>
                <input type="password" name="password">
            </td>
            <td><?php echo $passwordErr; ?></td>
        </tr>

        <tr>
            <td>Email</td>
            <td>
                <input type="text" name="email"
                       value="<?php echo $previousValues['email'] ?? ''; ?>">
            </td>
            <td><?php echo $emailErr; ?></td>
        </tr>

        <tr>
            <td>Phone Number</td>
            <td>
                <input type="text" name="phn"
                       value="<?php echo $previousValues['phn'] ?? ''; ?>">
            </td>
            <td><?php echo $phnErr; ?></td>
        </tr>

        <tr>
            <td>Address</td>
            <td>
                <input type="text" name="add"
                       value="<?php echo $previousValues['add'] ?? ''; ?>">
            </td>
            <td><?php echo $addressErr; ?></td>
        </tr>

        <tr>
            <td>Role</td>
            <td>
                <select name="role">
                    <option value="">Select</option>
                    <option value="user"
                        <?php if (($previousValues['role'] ?? '') == 'user') echo 'selected'; ?>>
                        User
                    </option>
                    <option value="event_org"
                        <?php if (($previousValues['role'] ?? '') == 'event_org') echo 'selected'; ?>>
                        Event Organizer
                    </option>
                    <option value="admin"
                        <?php if (($previousValues['role'] ?? '') == 'admin') echo 'selected'; ?>>
                        Admin
                    </option>
                </select>
            </td>
            <td><?php echo $roleErr; ?></td>
        </tr>

        <tr>
            <td></td>
            <td><?php echo $registerErr; ?></td>
        </tr>

        <tr>
            <td>
                <input type="submit" name="submit" value="Register">
            </td>
        </tr>

    </table>
</form>

</body>
</html>
