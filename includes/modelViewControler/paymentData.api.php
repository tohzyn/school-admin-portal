<?php
    require_once("PaymentController.php");
    $contr = new PaymentController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
            $class = $_POST['id'];
            header('Content-Type: application/json');
            $data = $contr->getStudentPayment($class);
            print_r($data);
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
            $id = $_POST['dfid'];
            header('Content-Type: application/json');
            $res = $contr->initDeletePayment($id);
            print_r($res);
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
            $id = $_POST['ufid'];
            $osa = $_POST['oldStudentAmount'];
            $nsa = $_POST['newStudentAmount'];
            header('Content-Type: application/json');
            $data = $contr->initUpdatePayment($osa, $nsa, $id);
            print_r($data);
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['itemID'])) {
            $itemID =  $_POST['itemID'];
            header('Content-Type: application/json');
            $res = $contr->getOrderByitemId($itemID);
            print_r($res);
        }

    
