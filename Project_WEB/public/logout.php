<?php
require_once '../config/session.php';
destroyUserSession();
setFlashMessage('success', 'You have been logged out successfully');
redirect('login.php');
