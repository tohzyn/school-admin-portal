<?php
    require_once 'includes/modelViewControler/userController.php';
    include "head.php";
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['search-btn'])) {
      $search = $_POST['search'];
      $controller = new UserTeacherController();
      $data = $controller->checkSearch($search);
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
      <section class="board">
        <div class="row justify-content-center gy-1 gy-sm-4 text-center">
          <div class="col-md-4 col-6 my-md-5">
            <div class="card">
              <div class="card-body">
              <span class="card-text"><i class="bi-file-person" style="font-size: 4rem; color: cornflowerblue;"></i></span>
                <div class="card-title text-secondary text-center fw-bolder fs-5 my-2">2000</div>
                <p class="card-text">Total Number of student Registered</p>
              </div>
            </div>
          </div>
          <div class="col-md-4 col-6  my-md-5">
            <div class="card">
              <div class="card-body">
              <span class="card-text"><i class="bi-diagram-3" style="font-size: 4rem; color: cornflowerblue;"></i></span>
                <div class="card-title text-secondary text-center fw-bolder fs-5 my-2">200</div>
                <p class="card-text"> Number of Academic staff</p>
              </div>
            </div>
          </div>
          <div class="col-md-4 col-6  my-md-5">
            <div class="card">
              <div class="card-body">
              <span class="card-text"><i class="bi-diagram-2" style="font-size: 4rem; color: cornflowerblue;"></i></span>
                <div class="card-title text-secondary text-center fw-bolder fs-5 my-2">1000</div>
                <p class="card-text">Total number of admin Staff</p>
              </div>
            </div>
          </div>
          <div class="col-md-4 col-6  my-md-5">
            <div class="card">
              <div class="card-body">
              <span class="card-text"><i class="bi-collection-fill" style="font-size: 4rem; color: cornflowerblue;"></i></span>
                <div class="card-title text-secondary text-center fw-bolder fs-5 my-2">5</div>
                <p class="card-text">Student Count (paid Fees)</p>
              </div>
            </div>
          </div>
          <div class="col-md-4 col-6  my-md-5">
            <div class="card">
              <div class="card-body">
              <span class="card-text"><i class="bi-file-post" style="font-size: 4rem; color: cornflowerblue;"></i></span>
                <div class="card-title text-secondary text-center fw-bolder fs-5 my-2">20</div>
                <p class="card-text">Number of blog post</p>
              </div>
            </div>
          </div>
          <div class="col-md-4 col-6  my-md-5">
            <div class="card">
              <div class="card-body">
                <span class="card-text"><i class="bi-alarm" style="font-size: 4rem; color: cornflowerblue;"></i></span>
                <div class="card-title text-secondary text-center fw-bolder fs-5 my-2">First Term 2023/2024</div>
                <p class="card-text">Current Term and session</p>
              </div>
            </div>
          </div>
        </div>
      </section>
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