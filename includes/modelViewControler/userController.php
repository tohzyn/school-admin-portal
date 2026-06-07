<?php

require_once 'UserModel.php';

class UserController {

    public function submitTeachersRegistration($firstname, $lastname,$dob, $class, $emergencyContact, $phone, $gender, $email, $address, $employmentStatus, $subjectTeaching, $userSchoolId, $password, $department, $notes) {
        $userSubmitRegistration = new UserModel();
        $userSubmitRegistrationData = $userSubmitRegistration->teachersRegistration($firstname, $lastname, $dob, $class, $emergencyContact, $phone, $gender, $email, $address, $employmentStatus, $subjectTeaching,$userSchoolId, $password, $department, $notes);
        if (!$userSubmitRegistrationData) {
            header('Location: ../school-one/error.php?error=notSuccessful');

        } else {
            session_start();
            session_unset();
            session_unset();
            session_destroy();
            header('Location: ../studentProfile.php?message=Successful');
        }
    }

    public function getUniqueId() {
            $studentUniqueIdModel = new UserModel();

            $studentUniqueIdModelData = $studentUniqueIdModel->generateUniqueId();
            if (!$studentUniqueIdModelData) {
                echo 'error';
            } else {
                return $studentUniqueIdModelData;
            }
    }

    public function staffLogin ($studentId, $password) {
        $userLoginModel = new UserModel();
        $userLoginData = $userLoginModel->loginUserValidation($studentId, $password);

        if (!$userLoginData) {
            session_start();
            session_reset();
            session_unset();
            session_destroy();
            header('Location: admin-login.php?login=invalidCredentials');
        } else {
            session_start();
            $_SESSION['accesslevel'] = $userLoginData[0];
            $_SESSION['semester'] = $userLoginData[1];
            $_SESSION['session'] = $userLoginData[2];
            

            header('Location: dashboard.php?login=successful');
        }
    }

    public function quickStaffLogin ($studentId, $password) {
        $userLoginModel = new UserModel();
        $userLoginData = $userLoginModel->loginUserValidation($studentId, $password);

        if (!$userLoginData) {
            session_start();
            session_reset();
            session_unset();
            session_destroy();
            header('Location: ../teacher.fusis.com/staffLogin.php?login=invalidCredentials');
        } else {
            $_SESSION['teacherID'] = $userLoginData[0];
            $_SESSION['class'] = $userLoginData[1];
            $_SESSION['fname'] = $userLoginData[2];
            $_SESSION['lname'] = $userLoginData[3];
            $_SESSION['dept'] = $userLoginData[4];
            return true;
        }
    }

    public function adminRegistration($firstname, $lastname, $email, $phone, $accessLevel, $student_schoolId, $password) {
            $userSubmitRegistration = new UserModel();
            $userSubmitRegistrationData = $userSubmitRegistration->studentRegistration($firstname, $lastname, $phone, $email, $student_schoolId, $password, $accessLevel);
            
            if (!$userSubmitRegistrationData) {
                header('Location: ../admin-cover.php?error=notSuccessful');

            } else {
                session_start();
                session_unset();
                session_unset();
                session_destroy();
                header('Location: ../admin-login.php?message=Successful');
            }
        }
}

class UserTeacherController {


    // public function showStudentIdForRecord ($class) {
    //     $userStudentRecordModel = new UserModel();
    //     $studentRecordData = $userStudentRecordModel->getRegisteredSubject($class);

    //     return $studentRecordData;
    // }
    public function showClassList() {
        $classModel = new UserModel();
        $classListData = $classModel->getClassList();

        if (!$classListData) {
            $empty = 'class list is empty!';
            return $empty;
        } else {
            return $classListData;
        }
    }


    public function actionAssign ($category, $semester, $session) {
        $userModel = new UserModel();
        foreach ($category as $key => $value) {
            if ($value == 'CGC') {
                $assignData = $userModel->assignTotalScoreCgc($semester, $session);
            } elseif ($value == 'FBA') {
                $assignData = $userModel->assignTotalScoreFba($semester, $session);
            } elseif ($value == 'FUSIS') {
                $assignData = $userModel->assignTotalScoreFusis($semester, $session);
            }
        }
        return true;
    }
    public function assignPositionFusis ($semester, $session) {
        $userModel = new UserModel();
        for ($i=1; $i < 10 ; $i++) { 
            $assignData = $userModel->studentPostionInClassFusis($i, $semester, $session);
        }
        return $assignData;
    }

    public function assignPositionFba ($semester, $session) {
        $userModel = new UserModel();
        for ($i=10; $i < 16 ; $i++) { 
            $assignData = $userModel->studentPostionInClassFba($i, $semester, $session);
        }
        return $assignData;
    }

    public function assignPositionCgc ($semester, $session) {
        $userModel = new UserModel();
        for ($i=10; $i < 16 ; $i++) { 
            $assignData = $userModel->studentPostionInClassCgc($i, $semester, $session);
        }
        return $assignData;
    }

    public function checkSearch ($search) {
        $userSearch = new UserModel();
        $searchData = '%'.$search.'%';
        $data = $userSearch->searchStudent($searchData);
        if (!$data) {
            return false;
        } else {
            return $data;
        }
    }

    public function getStudentListAdmin ($page, $offset) {
        $modelModeler = new UserModel();
        $data = $modelModeler->fetchStudentData($page, $offset);
        if (!$data) {
            return false;
        } else {
            return $data;
        }
    }

    public function getTotalCount () {
        $userModel = new UserModel();
        $data = $userModel->getDataCount();

        if (!$data) {
            return false;
        } else {
            $intData = intval($data['total']);
            return $intData;
        }
    }

   

    public function getUniqueId() {
       
            $studentUniqueIdModel = new UserModel();

            $studentUniqueIdModelData = $studentUniqueIdModel->generateUniqueId();
            if (!$studentUniqueIdModelData) {
                echo 'error';
            } else {
                return $studentUniqueIdModelData;
            }

    }

    public function intiatUpdateSemester (){
        $userModel = new UserModel();
        $inData = $userModel->getUpdateSemesterData();

        if (!$inData) {
            header('Location: error.php?message=error');
        } else {
            if (!is_array($inData)) {
                header('Location: error.php?message='.$inData.'');
            } else {
                $semester = $inData['semester'];
                $session = $inData['sessions'];
                $nextYear = $inData['next_section_year'];
                function nextSession ($currentYear) {
                    $intCurrentYear = intval($currentYear);
                    $endYear = $intCurrentYear + 1;
                    $newSession = "$intCurrentYear/$endYear";
                    return $newSession;
                }
                if ($semester === 3) {
                    $dataCgc = $userModel->updateCgcGradelevel($session);
                    if (!$dataCgc) {
                        header('Location: error.php?message=error&cgc failed to promote');
                        exit;
                    } else {
                        $dataFba = $userModel->updateFbaGradelevel($session);
                        if (!$dataFba) {
                             header('Location: error.php?message=error&fba failed to promote');
                             exit;
                        } else {
                            $dataFusis = $userModel->updateFusisGradelevel($session);
                            if (!$dataFusis) {
                                header('Location: error.php?message=error&fusis failed to promote');
                                exit;
                            } else {
                                $next = nextSession($nextYear);
                                $semester = 1;
                                $nextYear++;
                                $res = $userModel->updateSemesterSession($semester, $next, $nextYear);
                            }
                        }
                    }

                    
                } else {
                    $semester++;
                    $res = $userModel->updateSemesterSession($semester, $session, $nextYear);
                }
                if (!$res) {
                         header('Location: errors.php?message='.$res.'');
                } else {
                    session_unset();
                    session_destroy();
                    header('Location: dashboard.php?message=sussessful');
                }
            }
        }
    }

    public function initUpdateTestExam ($session) {
        $updatesCont = new UserModel();
        $res = $updatesCont->updateTestExamData($session);
        if (!$res) {
            # code... the update failed
            header('Location: /school/admin.fusis/schoolManagment.php?success!');
            exit;
        } else {
            header('Location: /school/admin.fusis/dashboard.php?success!');
        }
    }

   
}

?>
