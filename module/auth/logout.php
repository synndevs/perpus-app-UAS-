<?php
session_destroy();
header('Location: ' . url('auth/login'));
exit;
