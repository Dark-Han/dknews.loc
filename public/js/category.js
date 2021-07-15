$(document).ready(function () {
    //Кнопка показать ещё в блоке новостей текущей категории
    $('#showMoreNewsBtn').on('click', function () {
        let categorySlug = $(this).attr('data-categorySlug');
        let nextPage = Number($(this).attr('data-page'));
        $(this).attr('data-page', nextPage);
        $.ajax({
            url: '/category/getNewsByPage',
            type: 'GET',
            data: {
                categorySlug: categorySlug,
                page: nextPage,
                perPage: 20
            },
            success: function (res) {
                console.log(res);
                $('#moreNewsBlock').append(res.view);
                $('#showMoreNewsBtn').attr('data-page',res.nextPage);
            },
            error: function (err) {
                console.log(err);
            }
        });

    });

    //страница ПОИСКА
    //кнопка показать ещё
    $('#showMoreNewsBtnBySearched').on('click', function () {
        let searched = $(this).attr('data-searched');
        let nextPage = Number($(this).attr('data-page')) + 1;
        $(this).attr('data-page', nextPage);
        $.ajax({
            url: '/search/getNewsByPage',
            type: 'GET',
            data: {
                searched: searched,
                page: nextPage,
                perPage: 20
            },
            success: function (res) {
                $('#moreNewsBlock').append(res.view);
            },
            error: function (err) {
                console.log(err);
            }
        });

    });

    //Кнопка показать ещё в блоке ВЫБОР ЧИТАТЕЛЕЙ
    $('#readersChoiceBlock #showMoreNewsBtn').on('click',function (e) {
        let visible=$('#readersChoiceBlock #hiddenByDefaultBlock').toggle().is(":visible");
        if(visible){
            $('#readersChoiceBlock #showMoreNewsBtn p[data-type="show"]').hide();
            $('#readersChoiceBlock #showMoreNewsBtn p[data-type="hide"]').show();
        }else{
            $('#readersChoiceBlock #showMoreNewsBtn p[data-type="show"]').show();
            $('#readersChoiceBlock #showMoreNewsBtn p[data-type="hide"]').hide();
        }
    });
});