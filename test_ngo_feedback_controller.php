<?php
// Test script to simulate NGO admin feedback submission via controller
require_once 'config/database.php';

// Simulate session for NGO admin
session_start();
$_SESSION['username'] = 'test_ngo_admin';
$_SESSION['user_type'] = 'ngo_admin';
$_SESSION['ngoadmin_id'] = 1;

// Simulate POST request for feedback submission
$_SERVER['REQUEST_METHOD'] = 'POST';
$_POST['action'] = 'submit_feedback';
$_POST['feedbackTitle'] = 'Controller Test Feedback';
$_POST['feedbackMessage'] = 'This is a test feedback submitted through the controller.';

// Include the controller (it will handle the request)
require_once 'controllers/ngoadmin/feedback.php';
?>