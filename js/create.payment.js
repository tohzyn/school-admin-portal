$(function () {

    history.replaceState(null, document.title, location.pathname + "#")
    history.pushState(null, document.title, location.pathname + '#')

    $(window).on('popstate', function () {
        history.pushState(null, document.title, location.pathname + '#')
    })

    function getAmount(gradeLevel) {
        return new Promise((resolve, reject) => {
            $.ajax({
                url: '/school/admin.fusis/includes/modelViewControler/paymentData.api.php',
                data: {
                    id: gradeLevel 
                },
                type: 'POST',
                dataType: 'json',
                success: function (res) {
                    console.log(res)
                    resolve(res)
                }, 
                error: function (xhr, status, error) {
                    console.error(error)
                    reject(error)
                }
            })
        })
    }

    function dispalyAmount (amount) {
        $('div.sectionss').empty()
        
        $('div.sectionss').append(parseFloat(amount).toFixed(2))
        $('input#amount').val(parseFloat(amount).toFixed(2))
        studentName = $('div.copy-name').html()
        PaymentCat = 'School Fees'
        comment = `School fees payment for ${studentName} by Admin`
        $('div.write-cat').html(PaymentCat)
        $('div.write-desc').html(comment)
        $('input#payDesc').val(comment)
        $('input#payCat').val(PaymentCat)

    }


    async function doThis() {
        const level =  parseInt($('input#gradelevel').val())
        var option;
        const data = await getAmount(level);
        var rectifiedAmount;
        var osa = 0;
        var nsa = 0;
        data.data.forEach(data => {
            osa += data.osa
            nsa += data.nsa
        });
        alert(osa);
        option = $('input[name="StudentAmount"]:checked').val()
        rectifiedAmount = option == "old" ? osa : nsa
        $('input[name="StudentAmount"]').change( async function () {
            option = $('input[name="StudentAmount"]:checked').val()
            const data = await getAmount(level);
            console.log(data.data)
            if (option === "new") {
                rectifiedAmount = nsa
            } if (option === "old") {
                rectifiedAmount = osa
            }
            dispalyAmount(rectifiedAmount)
        })
        dispalyAmount(rectifiedAmount)
        
        
    }
    doThis()
})