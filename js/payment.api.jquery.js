$(function () {

    function getApiData (identifier) {
        return new Promise((resolve, reject) => {
            $.ajax({
                url : '/school/admin.fusis/includes/modelViewControler/paymentData.api.php',
                data : {id : identifier},
                type : 'POST',
                dataType : 'json',
                success : function (res) {
                    resolve(res);
                },
                error: function (xhr, status, error) {
                    reject(error);
                    console.error(error);
                }
            })
        })
    }
    function updatePays (formData, id) {
        return new Promise((resolve, reject) => {
            param = new URLSearchParams(formData)
            let obj = {}
            param.forEach(function (key, values) {
                obj[values] = key;
            });
            obj['update'] = 'update';
            obj['ufid'] = id;
            console.log(obj);
            
            $.ajax({
                url : '/school/admin.fusis/includes/modelViewControler/paymentData.api.php',
                data : obj,
                type : 'POST',
                dataType : 'json',
                success : function (res) {
                    resolve(res);
                    console.log(res);
                },
                error: function (xhr, status, error) {
                    reject(error);
                    console.error(error);
                }
            })
        })
    }


    function deletePays (id) {
        return new Promise((resolve, reject) => {
            $.ajax({
                url : '/school/admin.fusis/includes/modelViewControler/paymentData.api.php',
                data : {
                    dfid: id,
                    delete: 'delete'
                },
                type : 'POST',
                dataType : 'json',
                success : function (res) {
                    resolve(res);
                    console.log(res);
                },
                error: function (xhr, status, error) {
                    reject(error);
                    console.error(error);
                }
            })
        })
    }


    function formGen (forms) {
        var formHtml = "";
        console.log(forms)
        forms.data.forEach(data => {
           console.log(data.osa)
           console.log(data.nsa)
           formHtml += `
           <form id="form_${data.feeID}" action="" method="post">
               <fieldset>
                   <legend>school fee</legend>
                   <label for="oldStudentAmount">Old Student Amount</label>
                   <input type="number" name="oldStudentAmount" value="${data.osa}" id=""> <br>
                   <label for="newStudentAmount">New Student Amount</label>
                   <input type="number" name="newStudentAmount" value="${data.nsa}" id="">
                   <button type="submit" id="update" name="update" data-type="${data.feeID}">update</button>
                   <button type="submit" id="delete" name="delete" data-type="${data.feeID}">Delete</button>
               </fieldset>
           </form>
           `
           
        });
           $('.container').empty();
           $('.container').append(formHtml);

    }
   

    async function doSomething() {
        var studentData;
        $('select#selectClass').change( async function () {
            var gls = $(this).val()
             studentData = await getApiData(gls)
             formGen(studentData)
             
                $('button#update').on('click', function (e) {
                    e.preventDefault();
                    alert($(this).data('type'))
                     var form = $(`#form_${$(this).data('type')}`).serialize()
                     updatePays(form,$(this).data('type'));
                    alert(form);
                })
                $('button#delete').on('click', async function (e) {
                    e.preventDefault();
                    id = $(this).data('type');
                    // var form = $(`#form_${id}`).serialize()
                    const deletes = await deletePays(id);
                    
                    if (deletes.data == true) {
                        studentData = await getApiData(gls)
                        formGen(studentData)
                        alert(gls)
                    }
                })
        })
        
    }
    doSomething();
})