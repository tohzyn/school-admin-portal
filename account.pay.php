<?php
    require_once 'includes/modelViewControler/PaymentController.php';
    include "head.php";
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pay'])) {
        $payment = new PaymentController();
        $trxnid = $_POST['trxnID'];
        $toPay = $_POST['toPay'];
        $method = $_POST['method'];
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
            $payment->makePayment($trxnid, $toPay, $method);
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
<script src="js/laoding.js"></script>
</html>