
$(document).ready(function () {
    $('#showMoreNewsBtn').on('click',function () {
        let categorySlug=$(this).attr('data-categorySlug');
        let nextPage=Number($(this).attr('data-page'))+1;
        $(this).attr('data-page',nextPage);
        $.ajax({
            url:'/category/getNewsByPage',
            type:'GET',
            data:{
                categorySlug:categorySlug,
                page:nextPage,
                perPage:20
            },
            success:function (res) {
                $('#moreNewsBlock').append(res.view);
            },
            error:function (err) {
                console.log(err);
            }
        });

    });
});