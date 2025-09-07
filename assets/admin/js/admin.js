jQuery(document).ready(function($) {
    jQuery(document).on('click', '.wblscf7-pro', function (e) {
        e.preventDefault();

        let template = jQuery(document).find("#wbsycf7-buy-pro-banner").html();
        jQuery("body").append(template);
    });

    jQuery(document).on('click', '.wbsycf7-buy-pro-layer', function (e) {
        jQuery(".wbsycf7-buy-pro-layer, .wbsycf7-buy-pro-container").remove();
    });

    jQuery("#wpcf7-form").prop('readonly', true);
    jQuery('#wpcf7-admin-form-element').on('submit', function () {
        let builderHtml = jQuery('.wbsycf7-builder-preview').prop('outerHTML');
        jQuery('#wbsycf7_builder_html').val(builderHtml);
    });

    jQuery(document).on('click', '[data-taggen="open-dialog"]', function () {
        setTimeout(() => {
            const $panel = jQuery('.tag-generator-panel:visible');

            // Prevent duplicate buttons
            $panel.find('.wbsycf7-insert-button, .wbsycf7-update-button').remove();
            const insertBtn = jQuery('<button class="button button-primary wbsycf7-insert-button">Add Field</button>');
            $panel.find("button[data-taggen='insert-tag']").after(insertBtn);
        }, 100); // Wait for popup to render
    });


    jQuery(document).on('click', '.wbsycf7-actions .dashicons-trash', function (e) {
        e.preventDefault();
        if( jQuery(this).closest(".wbsycf7-row-pageTitle").length ) {
            if (confirm('Are you sure you want to delete this page and all fields in the page?')) {
                jQuery(this).closest(".wbsycf7-page-and-images").remove();
                wbsycf7SetPageTitle();
            }
        } else {
            if (confirm('Are you sure you want to delete this field?')) {
                jQuery(this).closest(".wbsycf7-form-row").remove();
            }
        }
    });


    let template = jQuery('#wblscf7-preview-button-template');
    if (template.length) {
        let buttonHtml = template.html();

        // Where to insert the button
        // You can change this selector based on your custom tab or panel
        let target = jQuery('#titlediv .inside'); // Adjust as needed

        if (target.length) {
            target.append(buttonHtml);
        } 
    }
    // Initialize select2
    jQuery('#wblscf7-redirect-page-id').select2({
        placeholder: 'Select a page...',
        allowClear: true,
        width: 'resolve'
    });

    wbsycf7RunDragDrop();

    
})

function wbsycf7RunDragDrop() {
    jQuery(document).find(".wbsycf7-column").sortable({
        items: '.wbsycf7-form-row',
        placeholder: 'wbsycf7-sort-placeholder',
        forcePlaceholderSize: true,
        tolerance: 'pointer',
        cancel: '', // ← allow drag on any part of the row
        connectWith: '.wbsycf7-column', // ← enable cross-column dragging
        helper: 'clone',            // smoother drag between containers
    });
}
