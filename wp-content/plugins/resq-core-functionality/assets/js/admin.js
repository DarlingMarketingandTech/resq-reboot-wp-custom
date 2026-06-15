(function ($) {
    'use strict';

    $(function () {
        var $panel = $('#resq_core_product_data');
        if (!$panel.length) {
            return;
        }

        $panel.find('textarea').each(function () {
            var $textarea = $(this);
            var $description = $textarea.closest('.form-field').find('.description');
            if (!$description.length) {
                return;
            }
            if ($textarea.attr('id') === '_resq_badges' || $textarea.attr('id') === '_resq_benefit_bullets' || $textarea.attr('id') === '_resq_size_ladder_labels') {
                $description.append(' Tip: press Enter for each separate item.');
            }
        });
    });
})(jQuery);
