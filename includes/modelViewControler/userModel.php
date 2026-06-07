<?php

require_once 'DBModel.php';

class UserModel extends DBModel {
   
    protected function fetchPaymentData ($class) {
        $sql = "SELECT `feeID`, `old_student_amount` AS osa,
                `new_student_amount` AS nsa 
                from `school_fees_price_list`
                where
                    gradelevel = :class";
        $stmt = $this->connection->prepare($sql);
        $stmt->bindParam(':class', $class);
        $stmt->execute();
        try {
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $data;
        } catch (PDOException $th) {
            //throw $th; 
            return false;
            $this->connection = null;
        }
    }

    protected function deletePaymentDataByID ($id) {
        $sql = 'DELETE FROM `school_fees_price_list` WHERE feeID = :feeid';
        $stmt = $this->connection->prepare($sql);
        $stmt->bindParam(':feeid', $id);
        try {
            return $stmt->execute();
        } catch (PDOException $th) {
            //thro $th;
            return false;
        }
    }

    protected function updatePaymentById ($osa, $nsa, $id) {
        $sql = "UPDATE `school_fees_price_list` SET `old_student_amount`= :osa,`new_student_amount`= :nsa WHERE feeID = :feeid";
        $stmt = $this->connection->prepare($sql);
        $stmt->bindParam(':osa', $osa);
        $stmt->bindParam(':nsa', $nsa);
        $stmt->bindParam(':feeid', $id);

        try {
            return $stmt->execute();
        } catch (PDOException $th) {
            //throw $th;
            return false;
        }
    }

    public function getStudentIdById ($studentId) {
        $stmt = $this->connection->prepare('SELECT * FROM teachers  where TeacherID = ?');
        $stmt->execute([$studentId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    protected function studentDetailSearch (string $search) {
        $sql = 'SELECT `StudentID`, `FirstName`, `LastName`, `DateOfBirth`, class, s.`GradeLevel`, `Category`, `Parent/Guardian`, `contact_number`, `Gender`, `Email`, `Address`, `student_school_id`, `profileImage` 
         FROM `students` s
        JOIN `gradelevelclass` gl on s.GradeLevel = gl.gradelevel
        where
        CONCAT(FirstName, " ", LastName) like :search OR
        CONCAT(LastName, " ", FirstName) like :search OR
        FirstName like :search OR
        LastName like :search OR
        gl.class like :search OR
        contact_number like :search OR
        Email like :search OR
        student_school_id like :search
        ';
        $stmt = $this->connection->prepare($sql);
        $stmt->bindParam(':search', $search);
        $stmt->execute();
        try {
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $data;
        } catch (PDOException $th) {
            return false;
        }
    }
    protected function teachersDetailSearch (string $search) {
        $sql = 'SELECT `FirstName`, class, `LastName`, `DateOfBirth`, `Gender`, `Email`, `PhoneNumber`, `Address`, `Qualifications`, `DateOfHire`, `EmploymentStatus`, `Department`, `Position`, `SubjectsTaught`, `ClassesTaught`, `Schedule`, `Attendance`, `Salary`, `EmergencyContact`, `ProfilePicture`, `StaffID`
         FROM `teachers` t
        JOIN `gradelevelclass` gl on t.ClassesTaught = gl.gradelevel
        where
        CONCAT(FirstName, " ", LastName) like :search OR
        CONCAT(LastName, " ", FirstName) like :search OR 
        FirstName like :search OR
        LastName like :search OR
        gl.class like :search OR
        PhoneNumber like :search OR
        Email like :search OR
        StaffID like :search
        ';
        $stmt = $this->connection->prepare($sql);
        $stmt->bindParam(':search', $search);
        $stmt->execute();
        try {
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $data;
        } catch (PDOException $th) {
            return false;
        }
    }

    protected function getTransctionListById ($studentId) {
        $sql = 'SELECT mt.`gradelevel`, class, `Payment_category`, `totalAmount`, `status`, `session`, `semester`, mt.`updated_at`, SUM(`paidAmount`) as paid 
        FROM `main_db_transaction` mt 
        JOIN main_db_payments mp on mt.trxn_id = mp.trxn_id 
        join gradelevelclass gc on mt.gradelevel = gc.gradelevel
        WHERE `StudentID` = :studentID
        GROUP by mp.trxn_id 
        ORDER BY `mt`.`updated_at` DESC';
        $stmt =  $this->connection->prepare($sql);
        $stmt->bindParam(':studentID', $studentId);
        try {
            $stmt->execute();
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $data;
        } catch (PDOException $th) {
            //throw $th;
            return false;
        }
    }

    protected function ticketCreationI($studentid, $gl, $payCat, $payDesc, $totalAmount, $country, $currency, $session, $semester, $categoryID) {
        $sql = "INSERT INTO `main_db_transaction`
        ( `StudentID`,`gradelevel`, `Payment_category`, `category_id`, `payment_descr`, `totalAmount`, `countryCode`, `currencyCode`, `session`, `semester`)
         VALUES 
         ( :studentid, :gl, :payCat, :catid, :paydesc, :amount, :coc, :cuc, :sesn, :seme)";
         $stmt = $this->connection->prepare($sql);
         $stmt->bindParam(':studentid', $studentid);
         $stmt->bindParam(':gl', $gl);
         $stmt->bindParam(':payCat', $payCat);
         $stmt->bindParam(':catid', $categoryID);
         $stmt->bindParam(':paydesc', $payDesc);
         $stmt->bindParam(':amount', $totalAmount);
         $stmt->bindParam(':coc', $country);
         $stmt->bindParam(':cuc', $currency);
         $stmt->bindParam(':sesn', $session);
         $stmt->bindParam(':seme', $semester);

         try {
            return $stmt->execute();
         } catch (PDOException $th) {
            //throw $th;
            return $th;
         }
    }
    protected function getTransctionsById ($trxID) {
        $sql  = "SELECT 
        `trxn_id`, `StudentID`, `Payment_category`, `payment_descr`, `totalAmount`
         FROM `main_db_transaction`
        WHERE `trxn_id` = :trxID";
        $stmt = $this->connection->prepare($sql);
        $stmt->bindParam(':trxID', $trxID);

        try {
            $stmt->execute();
            $data = $stmt->fetch(PDO::FETCH_ASSOC);
            return $data['totalAmount'];
        } catch (\Throwable $th) {
            //throw $th;
            return false;
        }
    }
    protected function getTransctionsBySessions ($studentId, $session, $semester, $categoryID) {
        $sql  = "SELECT 
        `trxn_id`, `StudentID`, `Payment_category`, `category_id`, `payment_descr`, `totalAmount`, `countryCode`, `currencyCode`, `status`, `tableStatus`, `value`, `session`, `semester`, `created_at`, `updated_at`
         FROM `main_db_transaction`
        WHERE `StudentID` = :studentid
        AND `category_id` = :catID
        AND `session` = :ses
        AND `semester` = :semester";
        $stmt = $this->connection->prepare($sql);
        $stmt->bindParam(':studentid', $studentId);
        $stmt->bindParam(':ses', $session);
        $stmt->bindParam(':catID', $categoryID);
        $stmt->bindParam(":semester", $semester);
        try {
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (\Throwable $th) {
            //throw $th;
            return false;
        }
    }

    protected function generateTrxRef (){
        $prefix =  'fusis-p-';
        
        do {
            $random = str_pad(rand(0, 9999999999), 10, '0', STR_PAD_LEFT);
            $uniqueId = $prefix.$random;
        } while ($this->isExistTrx($uniqueId));

        return $uniqueId;
    }

    protected function checkOutstanding($trx_id) {
        $sql = "SELECT SUM(paidAmount) as paid FROM `main_db_payments` WHERE `trxn_id` = :trxid";
        $stmt = $this->connection->prepare($sql);
        $stmt->bindParam(':trxid', $trx_id);
        $stmt->execute();
        try {
            $data = $stmt->fetch(PDO::FETCH_ASSOC);
            return $data['paid'];
        } catch (PDOException $th) {
            //throw $th;
            return false;
        }
    }

    protected function intiPayments ($trx_id, $trxRef, $amount, $method) {
        $sql = "INSERT INTO `main_db_payments`(`trxn_id`, `trx_ref`, `paidAmount`, `payment_method`) VALUES (:trxnid, :trxref, :amount, :method)";
        $stmt =  $this->connection->prepare($sql);
        $stmt->bindParam(':trxnid', $trx_id);
        $stmt->bindParam(':trxref', $trxRef);
        $stmt->bindParam(':amount', $amount);
        $stmt->bindParam(':method', $method);
        try {
            return $stmt->execute();
        } catch (\Throwable $th) {
            //throw $th;
            return false ;
        }
    }

    protected function getPaymentCategory () {
        $sql = 'SELECT * FROM `order_category`;';
        $stmt = $this->connection->prepare($sql);
        $stmt->execute();
        try {
            $data =  $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $data;
        } catch (\Throwable $th) {
            //throw $th;
            return false;
        }
    }
    protected function getPaymentByCategory ($categoryID) {
        $sql = "SELECT `item_id`, `item_name` FROM `order_item` WHERE `category_id` = :id";
        $stmt = $this->connection->prepare($sql);
        $stmt->bindParam(':id', $categoryID);
        $stmt->execute();
        try {
            $data =  $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $data;
        } catch (\Throwable $th) {
            //throw $th;
            return false;
        }
    }

    protected function getPaymentAmountByItem ($itemID) {
        $sql = "SELECT oi.`category_id`, `item_name`, `item_amount`, `category_name`
        FROM `order_item` oi
        JOIN order_category  oc ON oi.category_id = oc.category_id
        WHERE `item_id` = :id";
        $stmt = $this->connection->prepare($sql);
        $stmt->bindParam(':id', $itemID);
        $stmt->execute();
        try {
            $data =  $stmt->fetch(PDO::FETCH_ASSOC);
            return $data;
        } catch (\Throwable $th) {
            //throw $th;
            return false;
        }
    }

    protected function updateTransactionStatus ($status, $trx_id) {
        $sql = "UPDATE `main_db_transaction` SET `status` = :stat WHERE `main_db_transaction`.`trxn_id` = :id;";
        $stmt = $this->connection->prepare($sql);
        $stmt->bindParam(':stat', $status);
        $stmt->bindParam(':id', $trx_id);

        try {
            return $stmt->execute();
        } catch (\Throwable $th) {
            return false;
        }
    }

    private function isExistTrx($uniqueId) {
        $stmt = $this->connection->prepare('SELECT `trx_ref` from main_db_payments where `trx_ref` = ?');
        $stmt->execute([$uniqueId]);
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            return in_array($row['trx_ref'], $uniqueId);
        }
        
    }
    
    public function getClassList() {
        $sql = 'SELECT * FROM gradelevelclass';
        $stmt = $this->connection->prepare($sql);
        $stmt->execute();
         return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function studentRegistration($firstname, $lastname, $phone,  $email, $gen_id, $password, $accessLevel) {
        $stmt = $this->connection->prepare('INSERT INTO `admin_user` (`fname`, `lname`, `phone`, `email`, `gen_staff_id`, `PASSWORD`, `accesslevel`) 
        VALUES(?, ?, ?, ?, ?, ?, ?)');
        return $stmt->execute([$firstname, $lastname, $phone, $email, $gen_id, $password, $accessLevel]);
    }
    public function generateUniqueId (){
        $prefix =  'ADMIN';
        
        do {
            $random = str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT);
            $uniqueId = $prefix.$random;
        } while ($this->isExist($uniqueId));

        return $uniqueId;
    }

    private function isExist($uniqueId) {
        $stmt = $this->connection->prepare('SELECT `student_school_id` from students where `student_school_id` = ?');
        $stmt->execute([$uniqueId]);
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            return in_array($row['student_school_id'], $uniqueId);
        }
        
    }

    public function loginUserValidation ($studentId, $passcode) {
        $sql  = 'SELECT `accesslevel`, `password`, `semester`, `sessions` FROM admin_user
        JOIN
            current_semester_session_update
         WHERE `email` = ? or `gen_staff_id` like ?';
        $stmt = $this->connection->prepare($sql);
        $stmt->execute([$studentId, $studentId]);
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $dbpassword = $row['password'];
            $userData[] = $row['accesslevel'];
            $userData[] = $row['semester'];
            $userData[] = $row['sessions'];
        }

        if (password_verify($passcode, $dbpassword)) {
            return $userData;
        }
        
        
    }
    
  
// THIS IS A TEACHER SCORE SECTION    <START>
    public function assignTotalScoreFba ($semester, $session) {
        $sql = '
        SELECT 
        s.StudentID, 
        s.SubjectID, 
        ss.SubjectLevel AS class,
        SUM(s.Score) AS totalscores,
        IFNULL(fsTable.first_term_score, 0) as firstTerm,
        IFNULL(ssTable.second_term_score, 0) as secondTerm,
        IFNULL(tsTable.third_term_score, 0) as thirdTerm,
        CASE 
            WHEN s.semester = 1 THEN IFNULL(fsTable.first_term_score, 0)
            WHEN s.semester = 2 THEN IFNULL(fsTable.first_term_score, 0) + IFNULL(ssTable.second_term_score, 0)
            WHEN s.semester = 3 THEN IFNULL(fsTable.first_term_score, 0) + IFNULL(ssTable.second_term_score, 0) + IFNULL(tsTable.third_term_score, 0)
            ELSE 0 
        END as AccScore
    FROM 
        current_session_fba_scores s
    JOIN 
        subjects ss ON s.SubjectID = ss.SubjectID
    LEFT JOIN (
        SELECT
            fs.StudentID,
            fs.SubjectID,
            SUM(fs.Score) as first_term_score
        FROM 
            current_session_fba_scores fs 
        WHERE 
            fs.semester = 1 AND fs.session = :session
        GROUP BY 
            fs.StudentID, fs.SubjectID
    ) as fsTable ON s.StudentID = fsTable.StudentID AND s.SubjectID = fsTable.SubjectID
    LEFT JOIN (
        SELECT
            ss.StudentID,
            ss.SubjectID,
            SUM(ss.Score) as second_term_score
        FROM 
            current_session_fba_scores ss 
        WHERE 
            ss.semester = 2 AND ss.session = :session
        GROUP BY 
            ss.StudentID, ss.SubjectID
    ) as ssTable ON s.StudentID = ssTable.StudentID AND s.SubjectID = ssTable.SubjectID
    LEFT JOIN (
        SELECT
            ts.StudentID,
            ts.SubjectID,
            SUM(ts.Score) as third_term_score
        FROM 
            current_session_fba_scores ts 
        WHERE 
            ts.semester = 3 AND ts.session = :session
        GROUP BY 
            ts.StudentID, ts.SubjectID
    ) as tsTable ON s.StudentID = tsTable.StudentID AND s.SubjectID = tsTable.SubjectID
    WHERE 
        s.session = :session and s.semester = :semester
    GROUP BY 
        s.StudentID, s.SubjectID, ss.SubjectLevel
    ORDER BY 
        totalscores DESC;
        ';
    
        $stmt = $this->connection->prepare($sql);
        $stmt->bindParam(':session', $session);
        $stmt->bindParam(':semester', $semester);
        $stmt->execute();
        try {
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $data[] = $row['totalscores'];
                $sql2 = " INSERT INTO `current_session_fba_totalscores`(`StudentID`, `SubjectID`, `class`, `totalScore`, `sessionScore`, `semester`, `session`) VALUES ('".$row['StudentID']."','".$row['SubjectID']."','".$row['class']."', ".$row['AccScore'].", ".$row['totalscores'].", ".$semester.", '".$session."') ON DUPLICATE KEY UPDATE `totalScore` =  VALUES(totalScore), sessionScore = VALUES(sessionScore)";
                $stmtb = $this->connection->prepare($sql2);
                $stmtb->execute();
            }
            return true;
        } catch (PDOException $th) {
            $codeError = $th->getCode();
            return $th->getMessage(). $codeError;
        }
    }

    public function assignTotalScoreFusis ($semester, $session) {
        $sql = '
        SELECT 
        s.StudentID, 
        s.SubjectID, 
        ss.SubjectLevel AS class,
        SUM(s.Score) AS totalscores,
        IFNULL(fsTable.first_term_score, 0) as firstTerm,
        IFNULL(ssTable.second_term_score, 0) as secondTerm,
        IFNULL(tsTable.third_term_score, 0) as thirdTerm,
        CASE 
            WHEN s.semester = 1 THEN IFNULL(fsTable.first_term_score, 0)
            WHEN s.semester = 2 THEN IFNULL(fsTable.first_term_score, 0) + IFNULL(ssTable.second_term_score, 0)
            WHEN s.semester = 3 THEN IFNULL(fsTable.first_term_score, 0) + IFNULL(ssTable.second_term_score, 0) + IFNULL(tsTable.third_term_score, 0)
            ELSE 0 
        END as AccScore
    FROM 
        current_session_fusis_scores s
    JOIN 
        subjects ss ON s.SubjectID = ss.SubjectID
    LEFT JOIN (
        SELECT
            fs.StudentID,
            fs.SubjectID,
            SUM(fs.Score) as first_term_score
        FROM 
            current_session_fusis_scores fs 
        WHERE 
            fs.semester = 1 AND fs.session = :session
        GROUP BY 
            fs.StudentID, fs.SubjectID
    ) as fsTable ON s.StudentID = fsTable.StudentID AND s.SubjectID = fsTable.SubjectID
    LEFT JOIN (
        SELECT
            ss.StudentID,
            ss.SubjectID,
            SUM(ss.Score) as second_term_score
        FROM 
            current_session_fusis_scores ss 
        WHERE 
            ss.semester = 2 AND ss.session = :session
        GROUP BY 
            ss.StudentID, ss.SubjectID
    ) as ssTable ON s.StudentID = ssTable.StudentID AND s.SubjectID = ssTable.SubjectID
    LEFT JOIN (
        SELECT
            ts.StudentID,
            ts.SubjectID,
            SUM(ts.Score) as third_term_score
        FROM 
            current_session_fusis_scores ts 
        WHERE 
            ts.semester = 3 AND ts.session = :session
        GROUP BY 
            ts.StudentID, ts.SubjectID
    ) as tsTable ON s.StudentID = tsTable.StudentID AND s.SubjectID = tsTable.SubjectID
    WHERE 
        s.session = :session and s.semester = :semester
    GROUP BY 
        s.StudentID, s.SubjectID, ss.SubjectLevel
    ORDER BY 
        totalscores DESC;
            ';
    
            $stmt = $this->connection->prepare($sql);
            $stmt->bindParam(':session', $session);
            $stmt->bindParam(':semester', $semester);
            $stmt->execute();
        try {
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $sql2 = " INSERT INTO `current_session_fusis_totalscores`(`StudentID`, `SubjectID`, `class`, `totalScore`, `sessionScore`, `semester`, `session`) VALUES ('".$row['StudentID']."','".$row['SubjectID']."','".$row['class']."', ".$row['AccScore'].", ".$row['totalscores'].", ".$semester.", '".$session."')
                 ON DUPLICATE KEY UPDATE `totalScore` =  VALUES(totalScore), sessionScore = VALUES(sessionScore)";
                $stmtb = $this->connection->prepare($sql2);
                $stmtb->execute();
            }
            return true;
        } catch (PDOException $th) {
            $codeError = $th->getCode();
            return $th->getMessage(). $codeError;
        }
    }

    public function assignTotalScoreCgc ($semester, $session) {
    $sql = '
    SELECT 
    s.StudentID, 
    s.SubjectID, 
    ss.SubjectLevel AS class,
    SUM(s.Score) AS totalscores,
    IFNULL(fsTable.first_term_score, 0) as firstTerm,
    IFNULL(ssTable.second_term_score, 0) as secondTerm,
    IFNULL(tsTable.third_term_score, 0) as thirdTerm,
    CASE 
        WHEN s.semester = 1 THEN IFNULL(fsTable.first_term_score, 0)
        WHEN s.semester = 2 THEN IFNULL(fsTable.first_term_score, 0) + IFNULL(ssTable.second_term_score, 0)
        WHEN s.semester = 3 THEN IFNULL(fsTable.first_term_score, 0) + IFNULL(ssTable.second_term_score, 0) + IFNULL(tsTable.third_term_score, 0)
        ELSE 0 
    END as AccScore
FROM 
    current_session_cgc_scores s
JOIN 
    subjects ss ON s.SubjectID = ss.SubjectID
LEFT JOIN (
    SELECT
        fs.StudentID,
        fs.SubjectID,
        SUM(fs.Score) as first_term_score
    FROM 
        current_session_cgc_scores fs 
    WHERE 
        fs.semester = 1 AND fs.session = :session
    GROUP BY 
        fs.StudentID, fs.SubjectID
) as fsTable ON s.StudentID = fsTable.StudentID AND s.SubjectID = fsTable.SubjectID
LEFT JOIN (
    SELECT
        ss.StudentID,
        ss.SubjectID,
        SUM(ss.Score) as second_term_score
    FROM 
        current_session_cgc_scores ss 
    WHERE 
        ss.semester = 2 AND ss.session = :session
    GROUP BY 
        ss.StudentID, ss.SubjectID
) as ssTable ON s.StudentID = ssTable.StudentID AND s.SubjectID = ssTable.SubjectID
LEFT JOIN (
    SELECT
        ts.StudentID,
        ts.SubjectID,
        SUM(ts.Score) as third_term_score
    FROM 
        current_session_cgc_scores ts 
    WHERE 
        ts.semester = 3 AND ts.session = :session
    GROUP BY 
        ts.StudentID, ts.SubjectID
) as tsTable ON s.StudentID = tsTable.StudentID AND s.SubjectID = tsTable.SubjectID
WHERE 
    s.session = :session and s.semester = :semester
GROUP BY 
    s.StudentID, s.SubjectID, ss.SubjectLevel
ORDER BY 
    totalscores DESC;
        ';

        $stmt = $this->connection->prepare($sql);
        $stmt->bindParam(':session', $session);
        $stmt->bindParam(':semester', $semester);
        $stmt->execute();
        try {
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $data[] = $row['totalscores'];
                $sql2 = " INSERT INTO `current_session_cgc_totalscores`(`StudentID`, `SubjectID`, `class`, `totalScore`, `sessionScore`, `semester`, `session`) VALUES ('".$row['StudentID']."','".$row['SubjectID']."','".$row['class']."', ".$row['AccScore'].", ".$row['totalscores'].", ".$semester.", '".$session."') ON DUPLICATE KEY UPDATE `totalScore` =  VALUES(totalScore), sessionScore = VALUES(sessionScore)";
                $stmtb = $this->connection->prepare($sql2);
                $stmtb->execute();
            }
            return true;
        } catch (PDOException $th) {
            $codeError = $th->getCode();
            return $th->getMessage(). $codeError;
        }
    }

    public function studentPostionInClassFusis ($class, $semester, $session) {
        $sql = 'SELECT `StudentID`, `class`,
        AVG(`totalScore`) AS average
        FROM `current_session_fusis_totalscores` WHERE class = ?
        GROUP BY StudentID
        ORDER BY average DESC';
        $stmt = $this->connection->prepare($sql);
        $stmt->execute([$class]);
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (!empty($data)) {
            try {
                foreach ($data as $key => $value) {
                    $position = $key +1;
                    $positions = $position. "th";
                    $sqlB = "INSERT INTO `current_session_fusis_studentposition`(`StudentID`, `class`, `ClassPosition`, `semester`, `session`) VALUES ('".$value['StudentID']."','".$class."','".$positions."', '".$semester."','".$session."') ON DUPLICATE KEY UPDATE ClassPosition = VALUES(ClassPosition)";
                    $stmtB = $this->connection->prepare($sqlB);
                    $stmtB->execute();
                }
                 return $positions;
            } catch (PDOException $th) {
                return $th->getCode(). "<br>". $th->getMessage();
            }   
        }
        // foreach ($data as $key => $value) {
            
        // }

    }

    public function studentPostionInClassFba ($class, $semester, $session) {
        $sql = 'SELECT `StudentID`, `class`,
        AVG(`totalScore`) AS average
        FROM `current_session_fba_totalscores` WHERE class = ?
        GROUP BY StudentID
        ORDER BY average DESC';
        $stmt = $this->connection->prepare($sql);
        $stmt->execute([$class]);
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if (!empty($data)) {
            try {
                foreach ($data as $key => $value) {
                    $position = $key +1;
                    $positions = $position. "th";
                    $sqlB = "INSERT INTO `current_session_fba_studentposition`(`StudentID`, `class`, `ClassPosition`, `semester`, `session`) VALUES ('".$value['StudentID']."','".$class."','".$positions."', '".$semester."','".$session."') ON DUPLICATE KEY UPDATE ClassPosition = VALUES(ClassPosition)";
                    $stmtB = $this->connection->prepare($sqlB);
                    $stmtB->execute();
                }
                return $positions;
            } catch (PDOException $th) {
                return $th->getCode(). "<br>". $th->getMessage();
            }
        }
        
       
        // foreach ($data as $key => $value) {
            
        // }

    }

    public function studentPostionInClassCgc ($class, $semester, $session) {
        $sql = 'SELECT `StudentID`, `class`,
        AVG(`totalScore`) AS average
        FROM `current_session_cgc_totalscores` WHERE class = ?
        GROUP BY StudentID
        ORDER BY average DESC';
        $stmt = $this->connection->prepare($sql);
        $stmt->execute([$class]);
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (!empty($data)) {
            try {
                foreach ($data as $key => $value) {
                    $position = $key +1;
                    $positions = $position. "th";
                    $sqlB = "INSERT INTO `current_session_cgc_studentposition`(`StudentID`, `class`, `ClassPosition`, `semester`, `session`) VALUES ('".$value['StudentID']."','".$class."','".$positions."', '".$semester."','".$session."') ON DUPLICATE KEY UPDATE ClassPosition = VALUES(ClassPosition)";
                    $stmtB = $this->connection->prepare($sqlB);
                    $stmtB->execute();
                }
                 return $positions;
            } catch (PDOException $th) {
                return $th->getCode(). "<br>". $th->getMessage();
            }
        } 
       
        // foreach ($data as $key => $value) {
            
        // }

    }

    public function searchStudent ($search) {
        $sql = 'SELECT * FROM students  where `FirstName` like :search or `LastName` like :search or 
        `DateOfBirth` like :search or  `Category` like :search or `Parent/Guardian`  like :search or  
        `contact_number`  like :search or 
        `Email`  like :search or  `Address`  like :search or  `student_school_id`  like :search ';
        $stmt = $this->connection->prepare($sql);
        $stmt->bindParam(':search', $search);
        $stmt->execute();
        try {
            $data =  $stmt->fetchAll(PDO::FETCH_ASSOC);
            if (!$data) {
                return false;
            } else {
                return $data;
            }
        } catch (PDOException $th) {
            $errorCode = $th->getCode();
            $errorMessage = $th->getMessage();
            $error = 'Error Occured: [Error code] = '. $errorCode . '[Error Message] = ' . $errorMessage;
            return $error;
        }
        
    }

    public function fetchStudentData ($pageSize, $offset) {
        $sql = 'SELECT `StudentID`, `FirstName`, `LastName`, `DateOfBirth`, `GradeLevel`, `Category`, `Parent/Guardian`, `contact_number`, `Gender`, `Email`,
         `Address`, `student_school_id`FROM students  ORDER BY StudentID 
        LIMIT :offset, :pageSize';
        $stmt = $this->connection->prepare($sql);
        $stmt->bindParam(':pageSize', $pageSize, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        try {
            $stmt->execute();
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $data;
        } catch (PDOException $th) {
            $error = 'Error occured while fetching from the database [error code = '. $th->getCode(). '] | [error message ='.$th->getMessage().']';
            return $error;
        }
    }

    public function getDataCount() {
        $sql = 'SELECT COUNT(*) AS total from students';
        $stmt = $this->connection->prepare($sql);
        $stmt->execute();
        
        try {
            $counts = $stmt->fetch(PDO::FETCH_ASSOC);
            return $counts;
        } catch (PDOException $th) {
            $error = 'Error occured while fetching from the database [error code = '. $th->getCode(). '] | [error message ='.$th->getMessage().']';
            return $error;
        }
    }

// THE END OF THE THE TEACHER SCORE SECTION <<<END>>>


// THIS WILL BE FOR THE SEMESTER AND SESSION UPDATE DATA AND THE THE PROMOTION FUNCTION TO BE CALLED UPON


public function updateSemesterSession($semester, $session, $nextYear) {
    $sql = 'UPDATE `current_semester_session_update`
    SET
        `semester` = :semester,
        `sessions` = :sessionss,
        `next_section_year` = :nextyear
    WHERE 
        current_semester_session_update.id = 1';
    
    $stmt = $this->connection->prepare($sql);
    $stmt->bindParam(':semester', $semester);
    $stmt->bindParam(':sessionss', $session);
    $stmt->bindParam(':nextyear', $nextYear);

    try {
        return $stmt->execute();
    
    } catch (PDOException $th) {
        return false;
    }
}

public function getUpdateSemesterData () {
    $sql = 'SELECT semester, sessions, next_section_year from current_semester_session_update cs where cs.id = 1';
    $stmt = $this->connection->prepare($sql);
    $stmt->execute();
    try {
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        return $data;
    } catch (PDOException $th) {
        return $th->getMessage();
    }
}

public function updateCgcGradelevel ($session) {
    $sql  = 'UPDATE `students` SET `GradeLevel`= `GradeLevel` + 1  WHERE StudentID = (SELECT IF( AVG(ta.sums) > 50, sc.StudentID, "") FROM current_session_cgc_scores sc
    JOIN (
    SELECT StudentID, SUM(Score) AS sums from current_session_cgc_scores WHERE semester = 3 AND session = :sessionss GROUP BY SubjectID ) AS ta ON sc.StudentID = ta.StudentID
    WHERE semester = 3 AND session = :sessionss
    GROUP BY sc.StudentID                                                                        
    ) ';
    $stmt = $this->connection->prepare($sql);
    $stmt->bindParam(':sessionss', $session);
    try {
       return $stmt->execute();
    } catch (PDOException $th) {
        return false;
    }
}

public function updateFusisGradelevel ($session) {
    $sql  = 'UPDATE `students` SET `GradeLevel`= `GradeLevel` + 1  WHERE StudentID = (SELECT IF( AVG(ta.sums) > 50, sc.StudentID, "") FROM current_session_fusis_scores sc
    JOIN (
    SELECT StudentID, SUM(Score) AS sums from current_session_fusis_scores WHERE semester= 3 AND session = :sessionss GROUP BY SubjectID ) AS ta ON sc.StudentID = ta.StudentID
    WHERE semester = 3 AND session = :sessionss
    GROUP BY sc.StudentID                                                                        
    ) ';
    $stmt = $this->connection->prepare($sql);
    $stmt->bindParam(':sessionss', $session);
    try {
        // comment this when deploying for production
        return $stmt->execute();

        //uncomment this when deplying for production return $stmt->execute();
    } catch (PDOException $th) {
        return false;
    }
}

public function updateFbaGradelevel ($session) {
    $sql  = 'UPDATE `students` SET `GradeLevel`= `GradeLevel` + 1  WHERE StudentID = (SELECT IF( AVG(ta.sums) > 50, sc.StudentID, "") FROM current_session_fba_scores sc
    JOIN (
    SELECT StudentID, SUM(Score) AS sums from current_session_fba_scores WHERE semester = 3 AND session = :sessionss GROUP BY SubjectID ) AS ta ON sc.StudentID = ta.StudentID
    WHERE semester = 3 AND session = :sessionss
    GROUP BY sc.StudentID                                                                        
    ) ';
    $stmt = $this->connection->prepare($sql);
    $stmt->bindParam(':sessionss', $session);
    try {
        // comment this when deploying for production
        return $stmt->execute();

        //uncomment this when deplying for production return $stmt->execute();
    } catch (PDOException $th) {
        return false;
    }
}

public function updateTestExamData ($session) {
    $sql = 'UPDATE `testexams` SET `session`= :ses,`fusis_record_status`= 0,`cgc_record_status`= 0,`fba_record_status`= 0 WHERE `TestExamID` > 1';
    $stmt =  $this->connection->prepare($sql);
    $stmt->bindParam(':ses', $session);
    try {
        return $stmt->execute();
    } catch (PDOException $th) {
        return false;
    }
}


}
?>
