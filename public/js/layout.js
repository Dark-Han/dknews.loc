$(document).ready(function () {

    $('#searchBtn').on('click',function (e) {
        e.preventDefault();
        let searched=$('#searched').val();
        window.location.href='/search/'+searched;
    });

});