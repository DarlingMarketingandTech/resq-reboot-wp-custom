(function () {
    'use strict';

    var gate = document.querySelector('[data-resq-core-age-gate]');
    if (gate) {
        var key = 'resq_core_age_confirmed';
        var confirmed = false;
        try {
            confirmed = window.sessionStorage && window.sessionStorage.getItem(key) === 'yes';
        } catch (error) {}

        if (!confirmed) {
            gate.hidden = false;
        }

        var accept = gate.querySelector('[data-resq-core-age-accept]');
        if (accept) {
            accept.addEventListener('click', function () {
                try {
                    window.sessionStorage && window.sessionStorage.setItem(key, 'yes');
                } catch (error) {}
                gate.hidden = true;
            });
        }
    }

    function updateVariationStory(story, data) {
        if (!story) {
            return;
        }
        if (!data || !data.resq) {
            story.hidden = true;
            return;
        }

        var resq = data.resq;
        var hasContent = false;
        var badge = story.querySelector('[data-resq-variation-badge]');
        var label = story.querySelector('[data-resq-variation-label]');
        var note = story.querySelector('[data-resq-variation-note]');
        var facts = story.querySelector('[data-resq-variation-facts]');

        var badgeText = resq._resq_variation_value_badge || '';
        if (resq._resq_variation_best_value_flag === 'yes' && badgeText.indexOf('Best Value') === -1) {
            badgeText = badgeText ? badgeText + ' · Best Value' : 'Best Value';
        }
        if (resq._resq_variation_recommended_flag === 'yes' && badgeText.indexOf('Recommended') === -1) {
            badgeText = badgeText ? badgeText + ' · Recommended' : 'Recommended';
        }

        if (badge) {
            badge.textContent = badgeText;
            badge.hidden = !badgeText;
            hasContent = hasContent || !!badgeText;
        }
        if (label) {
            label.textContent = resq._resq_variation_size_label || resq._resq_variation_unit_size || '';
            label.hidden = !label.textContent;
            hasContent = hasContent || !!label.textContent;
        }
        if (note) {
            note.textContent = resq._resq_variation_short_note || '';
            note.hidden = !note.textContent;
            hasContent = hasContent || !!note.textContent;
        }
        if (facts) {
            facts.innerHTML = '';
            [
                ['Supply', resq._resq_variation_supply_duration],
                ['Unit size', resq._resq_variation_unit_size],
                ['Value', resq._resq_variation_price_per_unit_label],
                ['CBD total', resq._resq_variation_cbd_mg_total ? resq._resq_variation_cbd_mg_total + 'mg' : ''],
                ['CBD / serving', resq._resq_variation_cbd_mg_per_serving ? resq._resq_variation_cbd_mg_per_serving + 'mg' : ''],
                ['Servings', resq._resq_variation_serving_count]
            ].forEach(function (item) {
                if (!item[1]) {
                    return;
                }
                var li = document.createElement('li');
                var strong = document.createElement('strong');
                strong.textContent = item[0] + ': ';
                li.appendChild(strong);
                li.appendChild(document.createTextNode(item[1]));
                facts.appendChild(li);
                hasContent = true;
            });
        }
        story.hidden = !hasContent;
    }

    if (window.jQuery) {
        window.jQuery(function ($) {
            $('.variations_form').each(function () {
                var $form = $(this);
                var story = document.querySelector('[data-resq-variation-story]');
                $form.on('found_variation', function (event, variation) {
                    updateVariationStory(story, variation);
                });
                $form.on('reset_data hide_variation', function () {
                    updateVariationStory(story, null);
                });
            });
        });
    }
})();
