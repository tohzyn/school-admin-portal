<?php
    require_once 'includes/modelViewControler/PaymentController.php';
    include "head.php";
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['continue'])) {
        $payment = new PaymentController();
        $studentID = $_POST['id'];
        $categoryID = empty($_POST['categoryID']) ? 1 : $_POST['categoryID'];
        $session = empty($_POST['session']) ?'2023/2024' : $_POST['session'] ;
        $semester =empty($_POST['semester']) ? 1 : $_POST['semester'];
    } elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create'])) {
        $payment = new PaymentController();
        $gradelevel = htmlspecialchars($_POST['gradelevel']);
        $studentID = htmlspecialchars($_POST['studentID']);
        $session = htmlspecialchars($_POST['session']);
        $payCat = htmlspecialchars($_POST['payCat']);
        $categoryID = htmlspecialchars($_POST['categoryID']);
        $payDesc = htmlspecialchars($_POST['payDesc']);
        $semester = htmlspecialchars($_POST['semester']);
        $amount = htmlspecialchars($_POST['amount']);
        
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
        <?php
        if (isset($_POST['continue'])) {
            $payment->initTranscactionI($studentID, $session, $semester, $categoryID);
        } elseif (isset($_POST['create'])) {
            $payment->initTicket($studentID, $gradelevel, $payCat, $amount, $payDesc, $session, $semester, $categoryID);
        }
            
        ?>
      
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
<script src="js/jquery.min.js"></script>
<script src="js/create.payment.js"></script>
<script src="js/others.create.payment.js"></script>
<script src="js/pay.payment.js"></script>
<script src="js/others.pay.payment.js"></script>
</html>