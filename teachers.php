<?php
       require_once 'includes/modelViewControler/SearchContoller.php';
       require_once 'includes/modelViewControler/PaymentController.php';
       include "head.php";
       
       if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['search-btn'])) {
          $search = $_POST['search'];
          $searchdata = new SearchContoller();
          $searchdata->getTeacherSearch($search);
          $data = $searchdata->studentData;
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
        <h1 class="h2">Teaches Search</h1>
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
          <div class="col-10 col-md-9 col-lg-6">
            <form action="" method="post">
              <div class="input-group">
                <input type="search"  placeholder="Search" name="search" class="form-control" id="">
                <button type="submit" name="search-btn" class="btn btn-outline-success">Search</button>
              </div>
            </form>
          </div>
        </div>

        
      <section class="board">
      <h2>Search Results</h2>
      <div class="container">
      <?php
      if (!isset($data)) {
        exit();
      } else {
        $paymentContrl =  new PaymentController();
        $itemData = $paymentContrl->paymentCategory();
        foreach ($data as $key => $value) {
          echo '
        <form action="/school/admin.fusis/payment.Account.test.php" method="post">
          <div class="row g-2 px-md-5 px-1 py-3 mx-1 mx-md-3 my-4 border border-1 border-dashed rounded-4">
          <div class="col-12">
              <div class="w-50">
              ';
              if (!$value['ProfilePicture']) {
                      echo '<img src="utilities/images/mainlogo copy.jpg" style="border-radius: 0%;" class="img-fluid w-50 h-50" alt="" srcset="">';
                  } else {
                      //print_r($profileImageData);
                      $imageSrc = 'data:image/jpeg;base64,'. base64_encode($value['ProfilePicture']);
                      echo '<img src="'.$imageSrc.'" style="border-radius: 0%;" class="img-fluid w-50 h-50" alt="Profile Image" srcset="">';
                  }
                  
          echo ' </div>
          </div>
          <div class="col-12">
              <div class="d-flex">
                  <div class="text-body px-2">Name: </div>
                  <div class="text-content">'.$value['FirstName'].'  '.$value['LastName'].'</div>
              </div>
          </div>
          <div class="col-12">
              <div class="d-flex">
                  <div class="text-body px-2">class: </div>
                  <div class="text-content">'.$value['class'].'</div>
              </div>
          </div>
          <div class="col-12">
              <div class="d-flex">
                  <div class="text-body px-2">Email:</div>
                  <div class="text-content"> '.$value['Email'].'</div>
              </div>
          </div>
          <div class="col-12">
              <div class="d-flex">
                  <div class="text-body px-2">School Category: </div>
                  <div class="text-content"> '.$value['StaffID'].'</div>
              </div>
          </div>
          <div class="col-12">
              <div class="d-flex">
                  <div class="text-body px-2">Gender: </div>
                  <div class="text-content"> '.$value['Gender'].'</div>
              </div>
          </div>
          <div class="col-12">
              <div class="d-flex">
                  <div class="text-body px-2">Subject Teaching: </div>
                  <div class="text-content"> '.$value['SubjectsTaught'].'</div>
              </div>
          </div>
          <div class="col-12">
              <div class="d-flex">
                  <div class="text-body px-2">Contact Number: </div>
                  <div class="text-content"> '.$value['PhoneNumber'].'</div>
              </div>
          </div>
          <div class="col-12">
              <div class="d-flex">
                  <div class="text-body px-2">Date Of Birth: </div>
                  <div class="text-content"> '.$value['DateOfBirth'].'</div>
              </div>
          </div>
          </div>
        </form>
        ';
      }
      
      }
    
    ?>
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