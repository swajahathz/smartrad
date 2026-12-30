(function ($) {
    if (!$.fn.dataTable) {
        return;
    }

    $.extend(true, $.fn.dataTable.defaults, {
        column: { defaultContent: '' }
    });
})(jQuery);
