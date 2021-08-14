$(document).ready(function () {

    $('#searchBtn').on('click',function (e) {
        e.preventDefault();
        search();
    });

    $("#searched").keypress(function(e) {
        if(e.which == 13) {
            search();
        }
    });

    function search(){
        let searched=$('#searched').val();
        window.location.href='/search/'+searched;
    }


    $('.bannerBlock').on('click', function (e) {
        e.preventDefault();
        let id = $(this).attr('data-id');
        let href=$(this).children('a').attr('href');
        window.open(href);
        $.ajax({
            url: '/banner/click',
            type: 'GET',
            data: {
                id: id
            },
            success: function (res) {
                console.log('переход по ссылке был успешно выполнен!');
            }
        });
    });
});