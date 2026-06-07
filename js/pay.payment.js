$(function () {
    
    history.replaceState(null, document.title, location.pathname + "#")
    history.pushState(null, document.title, location.pathname)

    $(window).on('popstate', function () {
         window.location.reload()
        history.pushState(null, document.title, location.pathname)
    })

    const totalAmount  = $('input#totalAmount').val();
    const outStanding  = $('input#outStanding').val();
    var options = 1
    var amountToPay = outStanding;
    var nextOutstanding = 0;

    function checkSystem(totalAmount, outStanding, options) {
        if (totalAmount === outStanding) {
            return true
        } else {
            for (let i = 1; i <= 3; i++) {
                fractions = (totalAmount / options) * i
                fractions = parseFloat(fractions).toFixed(2)
                alert(fractions)
                if (fractions == outStanding) {
                    return true
                }    
            }
        }
        return false;
    }
    function dispalyDetails(amountToPay, nextOutstanding) {
        $('div.write-remain').html(parseFloat(nextOutstanding).toFixed(2))
        $('div.write-toPay').html(parseFloat(amountToPay).toFixed(2))
        $('input#toPay').val(parseFloat(amountToPay).toFixed(2))
    }
    
    $('select#system').change( function () {
        options =  $(this).val()
        if (checkSystem(totalAmount, outStanding, options)  == true) {
            amountToPay = (totalAmount / options)
            nextOutstanding = outStanding - amountToPay
        } else {
            amountToPay = outStanding
            nextOutstanding = 0
        }
        dispalyDetails(amountToPay, nextOutstanding)
    })
    dispalyDetails(amountToPay, nextOutstanding)
})