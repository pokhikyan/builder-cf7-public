jQuery(document).ready(function(jQuery) {
    jQuery(document).on('submit', '.wpcf7 form', function(){
        const $form = jQuery(this);

        // Browser-side: remove required markers from hidden rows
        $form.find('.wbsycf7-conditional-hidden').find('input, select, textarea').each(function(){
            jQuery(this)
                .removeAttr('required')
                .removeAttr('aria-required')
                .removeClass('wpcf7-validates-as-required');
        });

        // Server-side: send hidden list
        const hiddenNames = wbsyCollectHiddenNames($form);
        wbsyEnsureHiddenList($form).val(JSON.stringify(hiddenNames));
    });
});

// Compute hidden field names from rows that are currently hidden
function wbsyCollectHiddenNames($form){
    const names = [];
    $form.find('.wbsycf7-conditional-hidden .wpcf7-form-control-wrap').each(function(){
        const n = jQuery(this).attr('data-name');
        if (n) names.push(n);
    });
    return names;
}

// Ensure hidden input exists
function wbsyEnsureHiddenList($form){
    let $inp = $form.find('input[name="wbsycf7_hidden_names"]');
    if (!$inp.length) {
        $inp = jQuery('<input type="hidden" name="wbsycf7_hidden_names">').appendTo($form);
    }
    return $inp;
}

