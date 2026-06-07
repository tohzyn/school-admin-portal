<?php
declare(strict_types = 1);
       require_once 'includes/modelViewControler/SearchContoller.php';
       require_once 'includes/modelViewControler/PaymentController.php';
       include "head.php";
       
       if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['record-check'])) {
          $fname = htmlspecialchars($_POST['fname']);
          $lname = htmlspecialchars($_POST['lname']);
          $id = htmlspecialchars($_POST['id']);
          $id = intval($id);
          $class = htmlspecialchars($_POST['class']);
          $searchdata = new PaymentController();
          $data = $searchdata->getPaymentList($id);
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
        <h1 class="h2">Student Transaction Record</h1>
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
        <h2>Lists</h2>
        <div class="container">
            <div class="table-responsive small">
                <table class="table table-striped table-sm">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Class</th>
                            <th scope="col">Term</th>
                            <th scope="col">Session</th>
                            <th scope="col">Payment Category</th>
                            <th scope="col">Status</th>
                            <th scope="col">Total Amount</th>
                            <th scope="col">Paid Amount</th>
                            <th scope="col">Paid @</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            if (!$data) {
                                # there will be a echo a wide span table saying no record found
                                echo '
                                    <tr>
                                        <td colspan="9" class="text-center table-danger">No Record found @ the moment</td>
                                    </tr>
                                ';
                            } else {
                                foreach ($data as $key => $value) {
                                    switch ($value['semester']) {
                                        case 1:
                                            $term = "First Term";
                                            break;

                                            case 2:
                                                $term = "Second Term";
                                                break;

                                                case 3:
                                                    $term = "Third Term";
                                                    break;
                                        
                                        default:
                                            $term = "First Term";
                                            break;
                                    }
                                    $no = $key + 1;
                                    
                                    echo '
                                        <tr>
                                            <td>'.$no.'</td>
                                            <td>'.$value['class'].'</td>
                                            <td>'.$term.'</td>
                                            <td>'.$value['session'].'</td>
                                            <td>'.$value['Payment_category'].'</td>
                                            <td>'.$value['status'].'</td>
                                            <td>'.$value['totalAmount'].'</td>
                                            <td>'.$value['paid'].'</td>
                                            <td>'.$value['updated_at'].'</td>
                                        </tr>
                                    ';
                                }
                            }
                        ?>
                    
                    </tbody>
                </table>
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