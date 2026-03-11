<?php
session_start();

if (isset($_GET['type'])) {
    $type = $_GET['type'];

    if ($type === 'authority' && isset($_SESSION['admin'])) {
        // Unset only authority session
        unset($_SESSION['admin']);
        echo "<script>
            localStorage.removeItem('isAuthorityLoggedIn');
            alert('Authority logged out successfully!');
            window.location.href = 'railwayautority.php';
        </script>";
    } elseif ($type === 'user' && isset($_SESSION['user'])) {
        // Unset only user session
        unset($_SESSION['user']);
        echo "<script>
            localStorage.removeItem('isUserLoggedIn');
            alert('User logged out successfully!');
            window.location.href = 'index.php';
        </script>";
    } else {
        // If invalid type or already logged out
        echo "<script>alert('Invalid request or already logged out!'); window.history.back();</script>";
    }
} else {
    echo "<script>alert('No logout type specified!'); window.history.back();</script>";
}
?>
