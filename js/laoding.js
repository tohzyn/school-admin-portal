$( function () {

    history.replaceState(null, document.title, location.pathname + "#")
    history.pushState(null, document.title, location.pathname)

    $(window).on('popstate', function () {
        history.pushState(null, document.title, location.pathname)
    })
    $('.info').hide()
    setTimeout(() => {
        $('.echos').hide()
        $('.info').show()
        setInterval(() => {
            window.location.replace('/school/admin.fusis/account.search.php')
        }, 1000);
    }, 3000);
})