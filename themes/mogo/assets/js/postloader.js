$(document).ready(function(){
    $(window).scroll(function(){
        if ($(window).scrollTop() + $(window).height() > ($(document).height() - 500)){
            let load = $('#loader').attr('data-load');

            if (load == 'true') {
                $('#loader').attr('data-load', false);
                $('#loader').show();

                let params = {};
                params['page'] = page;
                $('#posts').request('onLoadMore', {
                    data: params,
                    success: function (data) {
                        // alert('test');
                        // console.log(data);
                        $('#loadPosts').append(data.partial);
                        $('#loader').attr('data-load', data.loadmore);
                        $('#loader').attr('data-page', data.nextpage);
                        $('#loader').hide();
                    }

                })
            }
        }
    })
});
