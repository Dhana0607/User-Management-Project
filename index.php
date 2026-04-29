<?php

echo "<h2><b>User Management System</b></h2>";
// require_once -> critical files (must load these files to run the application)
require_once "data/users.php";
require_once "utils/User.php";
require_once "utils/Validator.php";

// include_once -> optional files (if these files are missing, the application can still run)
include_once "utils/helpers.php";

// Namespace usage for better code organization and to avoid naming conflicts
use Utils\User;
use Utils\Validator as UserValidator;

// load users from data file
$usersData = require "data/users.php";

// Create Validator object
$validator = new UserValidator();

// loop through users and display their information
foreach ($usersData as $userData) {
    // Create User object (with constructor to initialize properties)
    $user = new User($userData['username'], $userData['email'], $userData['password']);
    
    // Display user information
    $user->displayUser();
    
    // Validate user information and print results using helper function
    printField("Username", $validator->validateUsername($user->username));
    printField("Email", $validator->validateEmail($user->email));
    printField("Password", $validator->validatePassword($user->password));
    // Print separator line
    printLine();
}
?>