$(document).ready(function () {
    //задаёт пропорциональную высоту картинкам новости
    // $('#innerNewsText img').each(function (index) {
    //     let width=$(this).width();
    //     let height=calculateHeightFrom(width);
    //     $(this).height(height);
    // });
    var loadContent=true;
    $(window).scroll(function(event){
        if(loadContent && ($(window).scrollTop() >= $(document).height() - $(window).height() - 300)){
            loadContent=false;
            let dateSt=$('#newsBlocks .row:last').attr('data-date-st');
            let categoryId=$('#newsBlocks .row:last').attr('data-category-id');
            $.ajax({
                url:'/scrolledNextNews',
                type:'GET',
                data:{
                    dateSt:dateSt,
                    categoryId:categoryId
                },
                success(res){
                    $('#newsBlocks').append(res.view);
                    window.history.pushState(res.link, res.title, res.link);
                    document.title=res.title;
                    loadContent=true;
                }
            });
        }
    });
});

function calculateHeightFrom(width) {
    return Number(width)*9/16;
}