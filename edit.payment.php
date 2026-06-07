<select name="class" id="selectClass">
    <option value> select class</option>
    <option value="1">creche</option>
    <option value="2">jss</option>
    <option value="3">pry</option>
    <option value="4">nry</option>
</select>

<div class="container">
<form action="" method="post">
    <fieldset>
        <legend>school fee</legend>
        <label for="oldStudentAmount">Old Student Amount</label>
        <input type="number" name="oldStudentAmount" id="oldStudentAmount"> <br>
        <label for="newStudentAmount">New Student Amount</label>
        <input type="number" name="newStudentAmount" id="newStudentAmount">
        <button type="submit" id="update" name="update" data-type="2">update</button>
        <button type="submit" id="delete" name="delete" data-type="1">Delete</button>
    </fieldset>
</form>
<form action="" method="post">
    <fieldset>
        <legend>school fee</legend>
        <label for="oldStudentAmount">Old Student Amount</label>
        <input type="number" name="oldStudentAmount" id="oldStudentAmount"> <br>
        <label for="newStudentAmount">New Student Amount</label>
        <input type="number" name="newStudentAmount" id="newStudentAmount">
        <input type="button" value="update" name="update" data-type="1" id="delete">
        <!-- <button type="submit" id="update" name="update" data-type="2">update</button> -->
        <button type="submit" id="delete" name="delete" data-type="1">Delete</button>
    </fieldset>
</form>
</div>



<script src="js/jquery.min.js"></script>
<script src="js/payment.api.jquery.js"></script>