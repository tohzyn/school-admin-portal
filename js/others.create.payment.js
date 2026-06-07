$(function () {
    function getItemAmount(itemID) {
        return new Promise((resolve, reject) => {
            $.ajax({
                url: '/school/admin.fusis/includes/modelViewControler/paymentData.api.php',
                data: {itemID: itemID},
                type: 'POST',
                dataType: 'json',
                success: function (res) {
                    console.log(res)
                    resolve(res)
                },
                error: function (xhr, status, error) {
                    console.error(error);
                    reject(error)
                }
            })
        })
    }
     function onSuccess(data) {
        var amount = parseFloat(data.data.item_amount).toFixed(2)
        names = $('div.copy-name-other').html()
        let comment = `${data.data.item_name} (${data.data.category_name}) for ${names}`
        $('.write-cat-other').html(data.data.category_name)
        $('.write-desc-other').html(comment)
        $('input#payCat-other').val(data.data.category_name)
        $('input#amount-other').val(amount)
        $('input#payDesc-other').val(comment)
        $('.sectionss-other').html(amount)
    }

    function onFailure(error) {
        console.log(error)
    }

    $('select#purchaseOptions').change(async function () {
        var itemID  = $(this).val()
        try {
            const itemAmountData = await getItemAmount(itemID)
            onSuccess(itemAmountData)
        } catch (error) {
            onFailure(error)
        }
    })
})