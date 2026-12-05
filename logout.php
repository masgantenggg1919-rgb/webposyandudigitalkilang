<?php require_once 'config.php'; if(user()) log_activity($pdo,'Logout dari sistem'); $_SESSION=[];session_destroy();header('Location: '.url('index.php'));exit;
