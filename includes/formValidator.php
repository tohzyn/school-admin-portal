<?php

require_once "modelViewControler/userController.php";

$userController = new UserController();
$postData = $_POST;
$userUniqueData = $userController->getUniqueId();



if ($_SERVER['REQUEST_METHOD'] === "POST" && isset($postData['register'])) {
    
    if (isset($postData['fname']) && isset($postData['lname'])  && isset($postData['email']) && isset($postData['phone']) && isset($postData['password'])  
    && isset($postData['accesslevel']) ) {
        require_once 'db.connection.php';
        
        $fname = mysqli_real_escape_string($conn, $postData['fname']);
        $lname = mysqli_real_escape_string($conn, $postData['lname']);
        $email = mysqli_real_escape_string($conn, $postData['email']);
        $phone = mysqli_real_escape_string($conn, $postData['phone']);
        $passcode = mysqli_real_escape_string($conn, $postData['password']);
        $accesslevel = mysqli_real_escape_string($conn, $postData['accesslevel']);
        echo $accesslevel;
        if (empty($fname) || empty($lname) || empty($email) || empty($phone)  || empty($passcode) ) {
            header('Location: teacherRegistration.php?errorOccured=emptyField');
        } else {
            if (!preg_match('/^[a-zA-Z]*$/', $fname) || !preg_match('/^[a-zA-Z]*$/', $lname) ) {
                header('Location: studentRegistration.php?errorOccured=invalidChar');
            } else {
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    header('Location: studentRegistration.php?errorOccured=invalidEmail');
                } else {
                    $encrypetedPasscode = password_hash($passcode, PASSWORD_BCRYPT);
                    $userController->adminRegistration($fname, $lname, $email, $phone, $accesslevel, $userUniqueData, $encrypetedPasscode);
                }
            }
        }
    }
}


require_once "modelViewControler/userController.php";
class UserValidation {


    public function loginFormValidation ($staffId, $passcode) {
        require_once 'db.connection.php';
        
        $userController = new UserController();

        $loginId = mysqli_real_escape_string($conn, $staffId);
        $loginpasscode = mysqli_real_escape_string($conn, $passcode);

        if (empty($loginId) || empty($loginpasscode)) {
            header('Location: studentLogin.php?errorOccured=emptyField');
        } else {
            $userController->staffLogin($loginId, $loginpasscode);
        }
    }

    public function quickLoginFormValidation ($staffId, $passcode) {
        require_once 'db.connection.php';
        
        $userController = new UserController();

        $loginId = mysqli_real_escape_string($conn, $staffId);
        $loginpasscode = mysqli_real_escape_string($conn, $passcode);

        if (empty($loginId) || empty($loginpasscode)) {
            header('Location: staffLogin.php?errorOccured=emptyField');
        } else {
           $state = $userController->quickStaffLogin($loginId, $loginpasscode);
           if (!$state) {
             return false;
           }
           else{
            return true;
           }
        }
    }


}