<?php

require_once 'UserModel.php';
require_once 'PaymentViews.boot.php';

 class PaymentController extends UserModel
 {
    private $generatedTrxRef;
    private $paymentStatus;
    private $transctionID;
    private $outstandingAmount;
    private $totalAmount;
    private $toPay;
    private $method;
    private $studentID;
    private $session;
    private $semester;
    private $currency;
    private $country;
    private $classs;
    private $paymentDesc;
    private $paymentCat;
    private $osa;
    private $nsa;
    private $feeID;
    private $class;

    public function getStudentPayment ($class) {
        $this->class = $class;
        if ($this->emptyInput($this->class) == false) {
            http_response_code(500);
            return json_encode(['error' => 'empty Input']);
        }
        $data = $this->fetchPaymentData($this->class);
        http_response_code(200);

        return json_encode(['data' => $data]);
    }
    private $itemID;
    public function getOrderByitemId ($itemID) {
        $this->itemID = $itemID;
        if ($this->emptyInput($this->itemID) == false) {
            http_response_code(500);
            return json_encode(['error' => 'empty Input']);
        }

        $data = $this->getPaymentAmountByItem($this->itemID);
        http_response_code(200);
        return json_encode(['data' => $data]);

    }

    public function paymentCategory () {
        $data =  $this->getPaymentCategory();
        if ($data) {
            return $data;
        } else {
            $nothing[0] = 'empty data';
            return $nothing;
        }
    }
    public function paymentItems ($categoryID) {
        $this->categoryID = $categoryID;
        $data =  $this->getPaymentByCategory($this->categoryID);
        if ($data) {
            return $data;
        } else {
            $nothing[0] = 'empty data';
            return $nothing;
        }
    }
    public function initDeletePayment($id) {
        $this->feeID = $id;
        if ($this->emptyInput($this->feeID) == false) {
            http_response_code(500);
            return json_encode(['error' => 'empty Input']);
        }
        $data = $this->deletePaymentDataByID($this->feeID);
        http_response_code(200);
        return json_encode(['data' => $data]);
    }

    public function transctionDisplayFormat ($studentID, $semester, $session, $paymentCat){
        $this->studentID = $studentID;
        $this->session = $session;
        $this->semester = $semester;
        $this->paymentCat = $paymentCat; 
        if ($this->paymentCat == 'School fees') {
            
        }
        else {
            
        }

    }

    public function initTransactionsOthers ($studentID, $session, $semester, $categoryID) {
        $this->studentID = $studentID;
        $this->session = $session;
        $this->semester = $semester;
        $this->categoryID = $categoryID;
        $data = $this->getTransctionsBySessions($this->studentID, $this->session, $this->semester, $this->categoryID);
        $renders = new PaymentViews();

    }
    private $categoryID;

    public function initTranscactionI ($studentID, $session, $semester, $categoryID) {
        $this->studentID = $studentID;
        $this->session = $session;
        $this->semester = $semester;
        $this->categoryID = $categoryID;
        $data = $this->getTransctionsBySessions($this->studentID, $this->session, $this->semester, $this->categoryID);
        $renders = new PaymentViews();
        if ($this->emptyInput($data) == false) {
            // there is no record found;
            // so we can render a form where we create a ticket for the transaction db
            if ($this->categoryID == 1) {
                $renders->renderCreatePage($this->studentID, $this->session, $this->semester, $this->categoryID);
            } else {
                $renders->renderCreatePageOthers($this->semester, $this->session, $this->studentID, $this->categoryID);
            }
            
        } else {
            // there is a record found for the student @ the selected session and semester
            // now we can now make payment data gotten form the transaction db
            //  we check for the status of the payment if completed
            $this->paymentStatus = $data['status'];
            if ($this->paymentStatus === 'completed') {
                // hence payment already completed
                $renders->renderCompletePaymentStatus();
            } else {
                // then render completed Payment
                // else payment staus is pending or partial
                // then render the payment outstanding form 
                $this->transctionID = $data['trxn_id'];
                $this->totalAmount = $data['totalAmount'];
                $this->outstandingAmount = is_null($this->getOutstanding($this->transctionID)) ? $this->totalAmount : floatval($this->totalAmount) - floatval($this->getOutstanding($this->transctionID));
                if ($this->categoryID == 1) {
                    $renders->renderOutStanding($data, $this->outstandingAmount);
                } else {
                    $renders->renderOutStandingOthers($data, $this->outstandingAmount);
                }
            }
        }
    }

    public function initTicket ($studentID, $gl, $paymentCat, $amount, $paymentDesc, $session, $semester, $categoryID) {
        $this->studentID = $studentID;
        $this->session = $session;
        $this->paymentCat = $paymentCat;
        $this->paymentDesc = $paymentDesc;
        $this->categoryID = $categoryID;
        $this->classs = $gl;
        $this->semester = $semester;
        $this->totalAmount = $amount;
        $this->country = 'NG';
        $this->currency = 'NGN';
        if (!$this->emptyInput($this->studentID) || !$this->emptyInput($this->session) || !$this->emptyInput($this->paymentCat) || !$this->emptyInput($this->totalAmount)|| !$this->emptyInput($this->paymentDesc) || !$this->emptyInput($this->semester) || !$this->emptyInput($this->categoryID)) {
            echo 'this shows some empty shit';
        } else {
            $data = $this->ticketCreationI($this->studentID, $this->classs, $this->paymentCat, $this->paymentDesc, $this->totalAmount, $this->country, $this->currency, $this->session, $this->semester, $this->categoryID);

            if ($data) {
                $this->initTranscactionI($this->studentID, $this->session, $this->semester, $this->categoryID);
            } else {
                echo "this failed";
            }
        }


        
        
    }

    private function getOutstanding ($trxid) {
        $data = $this->checkOutstanding($trxid);
        return $data;
    } 

    public function getPaymentList (int $studentID) {
        $this->studentID =$studentID;
        if ($this->emptyInput($this->studentID) == false) {
            header('Location: ');
        }
        return $this->getTransctionListById($this->studentID);
    }   

    public function makePayment ($trx_id, $amount, $method ) {
        $this->transctionID = $trx_id;
        $this->toPay = $amount;
        $this->method = $method;
        if (!$this->emptyInput($this->transctionID) || !$this->emptyInput($this->toPay) || !$this->emptyInput($this->method)) {
            echo  "this is empty";
        } else {
            $this->generatedTrxRef = $this->generateTrxRef();
            $post = $this->intiPayments($this->transctionID, $this->generatedTrxRef, $this->toPay, $this->method);

            if ($post) {
                $totalPaid = round($this->checkOutstanding($this->transctionID), 0 ,PHP_ROUND_HALF_UP);
                $totalAmount = round($this->getTransctionsById($this->transctionID), 0 ,PHP_ROUND_HALF_UP);
                if ($totalAmount == $totalPaid) {
                    $this->paymentStatus = 'completed';
                } elseif ($totalAmount > $totalPaid) {
                    $this->paymentStatus = 'partial';
                } else {
                    $this->paymentStatus = 'pending';
                }
                $update = $this->updateTransactionStatus($this->paymentStatus, $this->transctionID);
                $renders = new PaymentViews();
                if ($update) {
                    $renders->renderCompletePayment();
                } else {
                    echo 'something went wrong';
                }
            }
        }
        
    }

    public function initUpdatePayment ($osa, $nsa, $id) {
        $this->osa = $osa;
        $this->nsa = $nsa;
        $this->feeID = $id;
        if ($this->emptyInput($this->osa) == false || $this->emptyInput($this->nsa) == false || $this->emptyInput($this->feeID) == false) {
            http_response_code(500);
            return json_encode(['error' => 'empty Input']);
        }

        $data = $this->updatePaymentById($this->osa, $this->nsa, $this->feeID);
        http_response_code(200);
        return json_encode(['data' => $data]);
    }

    private function emptyInput ($check) {
        $result = empty($check) ? false : true;
        return $result;
    }
 }
 