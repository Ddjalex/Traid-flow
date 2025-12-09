<?php
require_once '../backend/config.php';

session_destroy();
redirect('login.php');
