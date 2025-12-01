/**
 * ローディングアニメーションの表示・非表示
 * @param boolean flag trueなら表示、falseなら非表示
 */
// function showLoading(flag) {
//     if (flag) {
//         $('#loading-indicator').show();
//     } else {
//         $('#loading-indicator').hide();
//     }
// }

$(function() {
    var $body = $('body'),
        $document = $(document),
        $window = $(window);

    var $pageToBottomBtn = $('#page-to-bottom').on('click', function(e) {
        e.preventDefault();
        return $body.animate({
            scrollTop: $document.height()
        }, 500);
    });

    var $pageToTopBtn = $('#page-to-top').on("click", function(e) {
        e.preventDefault();
        return $body.animate({
            scrollTop: 0
        }, 500, "swing");
    });

    $window.scroll(function() {
        var scrollHeight = $document.height();
        var scrollPosition = $window.height() + $window.scrollTop();

        if ((scrollHeight - scrollPosition) < 1) {
            $pageToBottomBtn.hide();
        } else {
            $pageToBottomBtn.show();
        }

        if ($window.scrollTop() === 0) {
            $pageToTopBtn.hide();
        } else {
            $pageToTopBtn.show();
        }
    }).trigger('scroll');
});
