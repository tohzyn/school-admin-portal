<?php

require_once('PaymentController.php');

class PaymentViews
{
    public function renderCreatePage ($studentID, $session, $semester, $categoryID) {
        switch ($semester) {
            case 1:
                $term = 'First Term';
                break;
                case 2:
                    $term = 'Second Term';
                    break;
                    case 3:
                        $term = 'Third Term';
                        break;
            
            default:
                break;
        }
        echo '
        <div class="container">
        <div class="row justify-content-center align-self-center text-center" style="height: 75vh;">
            <div class="col-12 col-md-8 m-auto">
                <div class="row">
                    <div class="col-12 col-md-8">
                        <form action="" method="post">
                            <div class="d-flex">
                                <div class="col text-start">Name: </div>
                                <div class="col copy-name">'. $_POST['fname'] .' '. $_POST['lname'] .'</div>
                            </div>
                            <div class="d-flex">
                                <div class="col text-start">Email: </div>
                                <div class="col">'. $_POST['email'] .'</div>
                            </div>
                            <div class="d-flex">
                                <div class="col text-start">Class: </div>
                                <div class="col"></div>
                            </div>
                            <div class="d-flex">
                                <div class="col text-start">Term: </div>
                                <div class="col">' . $term . '</div>
                            </div>
                            <div class="d-flex">
                                <div class="col text-start">Session: </div>
                                <div class="col">'. $session .'</div>
                            </div>
                            <div class="d-flex">
                                <div class="col text-start">Payment Category: </div>
                                <div class="col write-cat"></div>
                            </div>
                            <div class="d-flex">
                                <div class="col text-start">Payment Description: </div>
                                <div class="col write-desc"></div>
                            </div>
                            <div class="d-flex">
                                <div class="col text-start">Amount: </div>
                                <div class="col sectionss">0.00</div>
                            </div>
                            <div class="row my-2 text-start">
                                <div class="col">
                                    <input type="radio" name="StudentAmount" id="osa-outlined" value="old" class="btn-check" autocomplete="off" checked>
                                    <label for="osa-outlined" class="btn btn-outline-primary"> Old Student</label>
                                </div>
                                <div class="col">
                                    <input type="radio" name="StudentAmount" id="nsa-outlined" value="new" class="btn-check" autocomplete="off">
                                    <label for="nsa-outlined" class="btn btn-outline-primary"> New Student</label>
                                </div>
                            </div>
                            <input type="hidden" name="gradelevel" id="gradelevel" value="'. $_POST['gradelevel'] .'">
                            <input type="hidden" name="categoryID" id="categoryID" value="'. $categoryID. '">
                            <input type="hidden" name="studentID" id="studentid" value="'. $studentID .'">
                            <input type="hidden" name="session" id="sess" value="'. $session .'">
                            <input type="hidden" name="payCat" id="payCat" value="">
                            <input type="hidden" name="payDesc" id="payDesc" value="">
                            <input type="hidden" name="semester" id="semester" value="'. $semester .'">
                            <input type="hidden" name="amount" id="amount" value="0.00">
                            <button type="submit" name="create" class="btn btn-primary">Create Ticket</button>
                        </form>
                    </div>
                </div>
            </div>
    
        </div>
    </div>
        ';

    }
    public function renderOutStanding ($data, $outstandingAmount) {
        switch ($data['semester']) {
            case 1:
                $term = 'First Term';
                break;
                case 2:
                    $term = 'Second Term';
                    break;
                    case 3:
                        $term = 'Third Term';
                        break;
            
            default:
                break;
        }
        echo '
        <div class="container">
        <div class="row justify-content-center align-self-center text-center" style="height: 75vh;">
            <div class="col-12 col-md-8 m-auto">
                <div class="row">
                    <div class="col-12 col-md-8">
                        <form action="account.pay.php" method="post">
                            
                            <div class="d-flex">
                                <div class="col text-start">Payment Category: </div>
                                <div class="col">'. $data['Payment_category'] .'</div>
                            </div>
                            <div class="d-flex">
                                <div class="col text-start">Payment Description: </div>
                                <div class="col">'. $data['payment_descr'] .'</div>
                            </div>
                            
                            <div class="d-flex">
                                <div class="col text-start">Term: </div>
                                <div class="col">' . $term . '</div>
                            </div>
                            <div class="d-flex">
                                <div class="col text-start">Session: </div>
                                <div class="col">'. $data['session'] .'</div>
                            </div>
                            <div class="d-flex">
                                <div class="col text-start">Total Amount: </div>
                                <div class="col">'. number_format($data['totalAmount'], 2) .'</div>
                            </div>

                            <div class="d-flex">
                                <div class="col text-start">Outstanding Amount: </div>
                                <div class="col">'. number_format($outstandingAmount, 2)  .'</div>
                            </div>

                            <div class="d-flex">
                                <div class="col text-start">Remaining Outstanding Amount: </div>
                                <div class="col write-remain"></div>
                            </div>
                            <div class="d-flex">
                                <div class="col text-start">Now Paying:</div>
                                <div class="col write-toPay"></div>
                            </div>
                            
                            <div class="row my-2">
                                <div class="col-8 w-50">
                                    <select class="system form-select" name="system" id="system">
                                        <option value>Choose System</option>
                                        <option value="1">Full Payment</option>
                                        <option value="2">Half Payment</option>
                                        <option value="3">One-Third Payment</option>
                                        <option value="4">Total Outstanding</option>
                                    </select>
                                </div>
                            </div>
                            <input type="hidden" name="trxnID" id="gradelevel" value="'. $data['trxn_id'] .'">
                            <input type="hidden" name="method" id="method" value="Manual Payment By Admin">
                            <input type="hidden" name="toPay" id="toPay" value="">
                            <input type="hidden" name="totalAmount" id="totalAmount" value="'. $data['totalAmount'].'">
                            <input type="hidden" name="outStanding" id="outStanding" value="'. $outstandingAmount .'">
                            <button type="submit" name="pay" class="btn btn-primary">Pay</button>
                        </form>
                    </div>
                </div>
            </div>
    
        </div>
    </div>
        ';

    }
    public function renderCompletePaymentStatus () {
        echo '
        <div class="container">
        <div class="row justify-content-center align-self-center text-center" style="height: 75vh;">
            <div class="col-12 col-md-8 m-auto">
                <div class="row">
                    <div class="col-12 col-md-8">
                        <div class="info">
                            <span class=" text-primary-emphasis">Status: Payment Completed</span>
                        </div>
                    </div>
                </div>
            </div>
    
        </div>
    </div>
        
        ';
    }
    
    public function renderCompletePayment () {
        echo '
        <div class="container">
        <div class="row justify-content-center align-self-center text-center" style="height: 75vh;">
            <div class="col-12 col-md-8 m-auto">
                <div class="row">
                    <div class="col-12 col-md-8">
                        <div class="spinner-grow echos" role="status">
                            <span class="visually-hidden">.....</span>
                        </div>
                        <div class="info" style="display: none;">
                            <span class=" text-primary-emphasis">Payment Successful and updated</span>
                            <div class="row justify-content-center text-center">
                                <div class="col">
                                    <form action="pdf.php" method="get">
                                        <input type="hidden" value="" name="trx_id">
                                        <input type="hidden" value="" name="trx_ref">
                                        <button type="submit" name="view">preview</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    
        </div>
    </div>
        
        ';
    }

    public function renderCreatePageOthers ($semester, $session, $studentID, $categoryID ) {
        switch ($semester) {
            case 1:
                $term = 'First Term';
                break;
                case 2:
                    $term = 'Second Term';
                    break;
                    case 3:
                        $term = 'Third Term';
                        break;
            
            default:
                break;
        }
        $ctrl =  new PaymentController();
        $itemsData = $ctrl->paymentItems($categoryID);
        echo '
        <div class="container">
        <div class="row justify-content-center align-self-center text-center" style="height: 75vh;">
            <div class="col-12 col-md-8 m-auto">
                <div class="row">
                    <div class="col-12 col-md-8">
                        <form action="" method="post">
                            <div class="d-flex">
                                <div class="col text-start">Name: </div>
                                <div class="col copy-name-other">'. $_POST['fname'] .' '. $_POST['lname'] .'</div>
                            </div>
                            <div class="d-flex">
                                <div class="col text-start">Email: </div>
                                <div class="col">'. $_POST['email'] .'</div>
                            </div>
                            <div class="d-flex">
                                <div class="col text-start">Class: </div>
                                <div class="col"></div>
                            </div>
                            <div class="d-flex">
                                <div class="col text-start">Term: </div>
                                <div class="col">' . $term . '</div>
                            </div>
                            <div class="d-flex">
                                <div class="col text-start">Session: </div>
                                <div class="col">'. $session .'</div>
                            </div>
                            <div class="d-flex">
                                <div class="col text-start">Payment Category: </div>
                                <div class="col write-cat-other"></div>
                            </div>
                            <div class="d-flex">
                                <div class="col text-start">Payment Description: </div>
                                <div class="col write-desc-other"></div>
                            </div>
                            <div class="d-flex">
                                <div class="col text-start">Amount: </div>
                                <div class="col sectionss-other">0.00</div>
                            </div>
                            <div class="row my-2 text-start g-2">
                            <div class=" col-7">
                            <label for="purchaseOptions">Items Category</label>
                                <select name="items" id="purchaseOptions" class="form-select">
                                    <option value selected>Items List</option>';
                                    foreach ($itemsData as $k => $v) {
                                        echo '<option value="'.$v['item_id'].'">'. $v['item_name'] .'</option>';
                                    }
                                    
                            echo'</select>
                            </div>
                            </div>
                            <input type="hidden" name="gradelevel" id="gradelevel-others" value="'. $_POST['gradelevel'] .'">
                            <input type="hidden" name="categoryID" id="categoryID-other" value="'. $categoryID. '">
                            <input type="hidden" name="studentID" id="studentid-other" value="'. $studentID .'">
                            <input type="hidden" name="session" id="sess-other" value="'. $session .'">
                            <input type="hidden" name="payCat" id="payCat-other" value="">
                            <input type="hidden" name="payDesc" id="payDesc-other" value="">
                            <input type="hidden" name="semester" id="semester-other" value="'. $semester .'">
                            <input type="hidden" name="amount" id="amount-other" value="0.00">
                            <button type="submit" name="create" class="btn btn-primary">Create Ticket</button>
                        </form>
                    </div>
                </div>
            </div>
    
        </div>
    </div>
        ';

    }

    public function renderOutStandingOthers ($data, $outstandingAmount) {
        switch ($data['semester']) {
            case 1:
                $term = 'First Term';
                break;
                case 2:
                    $term = 'Second Term';
                    break;
                    case 3:
                        $term = 'Third Term';
                        break;
            
            default:
                break;
        }
        echo '
        <div class="container">
        <div class="row justify-content-center align-self-center text-center" style="height: 75vh;">
            <div class="col-12 col-md-8 m-auto">
                <div class="row">
                    <div class="col-12 col-md-8">
                        <form action="account.pay.php" method="post">
                            
                            <div class="d-flex">
                                <div class="col text-start">Payment Category: </div>
                                <div class="col">'. $data['Payment_category'] .'</div>
                            </div>
                            <div class="d-flex">
                                <div class="col text-start">Payment Description: </div>
                                <div class="col">'. $data['payment_descr'] .'</div>
                            </div>
                            
                            <div class="d-flex">
                                <div class="col text-start">Term: </div>
                                <div class="col">' . $term . '</div>
                            </div>
                            <div class="d-flex">
                                <div class="col text-start">Session: </div>
                                <div class="col">'. $data['session'] .'</div>
                            </div>
                            <div class="d-flex">
                                <div class="col text-start">Total Amount: </div>
                                <div class="col">'. number_format($data['totalAmount'], 2) .'</div>
                            </div>

                            <div class="d-flex">
                                <div class="col text-start">Outstanding Amount: </div>
                                <div class="col">'. number_format($outstandingAmount, 2)  .'</div>
                            </div>

                            <div class="d-flex">
                                <div class="col text-start">Remaining Outstanding Amount: </div>
                                <div class="col">0.00</div>
                            </div>
                            <div class="d-flex">
                                <div class="col text-start">Now Paying:</div>
                                <div class="col">'. number_format($outstandingAmount, 2)  .'</div>
                            </div>
                            <input type="hidden" name="trxnID" id="gradelevel" value="'. $data['trxn_id'] .'">
                            <input type="hidden" name="method" id="method" value="Manual Payment By Admin">
                            <input type="hidden" name="toPay" id="othersPayment" value="'. $data['totalAmount'] .'">
                            <button type="submit" name="pay" class="btn btn-primary">Pay</button>
                        </form>
                    </div>
                </div>
            </div>
    
        </div>
    </div>
        ';

    }
}
