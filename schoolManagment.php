<?php 
session_start();
if (!$_SESSION && empty($_SESSION)) {
  echo $_SESSION['semester'];
  header('Location: /school/admin.fusis/admin-login.php?sessionExpired');
  exit;
}
    require_once 'includes/modelViewControler/userController.php';
    include "head.php";
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['assign-score'])) {
        $controler =  new UserTeacherController();
        if (!$_SESSION['semester']) {
          header('Location: admin-login.php?message=sessionTimeout');
        } else {
          $semester = $_SESSION['semester'];
          $session = $_SESSION['session'];
          $category = array('CGC', 'FBA', 'FUSIS');
          $controler->actionAssign($category, $semester, $session);
        }
    } 
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['assign-position'])) {
        $category = array('CGC', 'FBA', 'FUSIS');
        $controller = new UserTeacherController();
        $semester = $_SESSION['semester'];
        $session = $_SESSION['session'];
        foreach ($category as $key => $value) {
            if ($value == 'CGC') {
                $controller->assignPositionCgc($semester, $session);
            } elseif ($value == 'FBA') {
                $controller->assignPositionFba($semester, $session);
            } elseif ($value == 'FUSIS') {
                $controller->assignPositionFusis($semester, $session);
            }
        }
    } if ($_SERVER['REQUEST_METHOD'] === 'POST' &&  isset($_POST['next'])) {
      // this is to update the session and semester table after each semester
      
      $controler = new UserTeacherController();
      $controler->intiatUpdateSemester();
    } 
    if ($_SERVER['REQUEST_METHOD'] === "POST" && isset($_POST['updates'])) {
      // this is to update the testExamid tables 
      $updates = new UserTeacherController();
      $updates->initUpdateTestExam($_SESSION['session']);

    }
?>
<title>Admin - Home</title>
</head>
<body>
<?php
 include 'header.php';
?>

<!-- the header section goes up there -->
<div class="container-fluid">
  <div class="row">
<?php
 require 'sidebar.php';
?>

    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
      <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Dashboard</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
          <div class="btn-group me-2">
            <button type="button" class="btn btn-sm btn-outline-secondary">Share</button>
            <button type="button" class="btn btn-sm btn-outline-secondary">Export</button>
          </div>
          <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle d-flex align-items-center gap-1">
            <svg class="bi"><use xlink:href="#calendar3"/></svg>
            This week
          </button>
        </div>
      </div>
      <div class=" row justify-content-center align-content-center mx-auto my-auto py-5 px-1">
          <div class="col">
            <form action="" method="post">
              <div class="row justify-content-evenly gap-1 row-cols-2 g-4">
                <div class="col-4 p-4 border border-1 border-dark-subtle rounded-2">
                    <div class="fw-bold">
                      <span class="text-center fs-2">Assign Scores</span>
                        <p>Instructions: </p>
                        Please, ensure that all teachers has uploaded all student record to the system before clicking on the proceed button bellow.
                    </div>
                    <button type="submit" class=" btn btn-outline-primary form-control" name="assign-score"> Proceed To Assign Score</button>
                </div>
                <div class="col-4 p-4 border border-1 border-dark-subtle rounded-2">
                    <div class="fw-bold">
                      <span class="text-center fs-2">Assign Position</span>
                        <p>Instructions: </p>
                        Please, ensure to have Assigned all the student scores before engaging with Assigning Position.
                    </div>
                    <button type="submit" class=" btn btn-outline-primary form-control" name="assign-position"> Assign Position</button>
                </div>
                <div class="col-4 p-4 border border-1 border-dark-subtle rounded-2">
                    <div class="fw-bold">
                      <span class="text-center fs-2">Start New Term/Section</span>
                        <p>Instructions: </p>
                        <ul>
                          <li>This button should only be clicked or initiated when a new semester Begins.</li>
                          <li>In case where this button is clicked mistakenly kindly mail the Super admin or the developer.</li>
                        </ul>
                    </div>
                    <button type="submit" class=" btn btn-outline-primary form-control" name="next">Start New Semester</button>
                </div>
                <div class="col-4 p-4 border border-1 border-dark-subtle rounded-2">
                    <div class="fw-bold">
                      <span class="text-center fs-2">Promote Candidates</span>
                        <p>Instructions: </p>
                        <ul>
                          <li>This should be done before the beginning of the Term or Section</li>
                          <li>This button should only be clicked once as precaution.</li>
                        </ul>
                    </div>
                    <button type="submit" class=" btn btn-outline-primary form-control" name="updates">Promote Students</button>
                </div>
              </div>
            </form>
          </div>
        </div>
    </main>

  </div>
</div>

<!--  the footer section goes down here -->
<?php
    include "footer.php";
?>   
</body>
<?php
 include 'foot.php'
?>
</html>