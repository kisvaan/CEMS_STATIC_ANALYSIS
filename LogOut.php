<?php
// ==============================
// START SESSION
// ==============================
session_start();

// ==============================
// DESTROY SESSION (LOG USER OUT)
// ==============================
session_destroy();

// ==============================
// REDIRECT TO PUBLIC PAGE
// IMPORTANT: Adjust path correctly
// ==============================
header("Location: ../PUBLIC/Index.php");
exit();
?>