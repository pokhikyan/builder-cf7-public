<script type="text/template" id="wbsycf7-buy-pro-banner">
    <div class="wbsycf7-buy-pro-layer">
    <div class="wbsycf7-buy-pro-container">
        <h1 class="wbsycf7-buy-pro-title">
            <?php echo __("Build Powerful Contact Form 7","websync-builder-cf7"); ?>
        </h1>
        <h2 class="wbsycf7-buy-pro-subtitle">
            <?php echo __("No Code Required","websync-builder-cf7"); ?>
        </h2>
        <p class="wbsycf7-buy-pro-description">
            <?php echo __("Websync Builder for Contact Form 7 transforms the traditional shortcode-based form 
            editing into a modern visual experience. No more memorizing field syntax or toggling between previews 
            — build and preview your forms live.","websync-builder-cf7"); ?>
        </p>
        <ul class="wbsycf7-buy-pro-items-container">
            <li class="wbsycf7-buy-pro-item"><?php echo __("Drag and Drop","websync-builder-cf7"); ?></li>
            <li class="wbsycf7-buy-pro-item"><?php echo __("Form Submissions page","websync-builder-cf7"); ?></li>
            <li class="wbsycf7-buy-pro-item"><?php echo __("Real Time Preview","websync-builder-cf7"); ?></li>
            <li class="wbsycf7-buy-pro-item"><?php echo __("Thank you page redirect","websync-builder-cf7"); ?></li>
            <li class="wbsycf7-buy-pro-item"><?php echo __("Multistep Form","websync-builder-cf7"); ?></li>
            <li class="wbsycf7-buy-pro-item"><?php echo __("Conditional Fields","websync-builder-cf7"); ?></li>
            <li class="wbsycf7-buy-pro-item"><?php echo __("Submissions Export","websync-builder-cf7"); ?></li>
            <li class="wbsycf7-buy-pro-item"><?php echo __("Customizable Themes (coming soon)","websync-builder-cf7"); ?></li>
            <li class="wbsycf7-buy-pro-item"><?php echo __("Full Submissions Data Encryption (coming soon)","websync-builder-cf7"); ?></li>
            <li class="wbsycf7-buy-pro-item"><?php echo __("Premium support","websync-builder-cf7"); ?></li>
        </ul>
        <a href="https://whistleblowing-form.de/en/visual-builder-for-contact-form-7/" target="_blank" class="wbsycf7-buy-pro-button">
            <?php echo __("Buy Pro","websync-builder-cf7"); ?>
        </a>
    </div>
</script>

<?php
$post_id = isset($_GET['post']) ? intval($_GET['post']) : 0;
$form_fields = (array) get_post_meta($post_id, '_wblscf7_form_fields', true);
?>
<script type="text/template" id="wbsycf7-conditionDefault-template">
    <div class="wbsycf7-conditionGroup-row">
        <div class="wbsycf7-conditionGroup-title-row">
            <select class="wbsycf7-condition-show-hide" name=wbsycf7_condition_show_hide">
                <option value="show">Show</option>
                <option value="hide">Hide</option>
            </select>
            <select class="wbsycf7-form-fields" name="wbsycf7_form_fields">
            <?php

            foreach ( $form_fields as $form_field ) {
                $field_name = isset($form_field['name']) ? esc_html($form_field['name']) : '';
                $field_label = !empty($form_field['label']) ? esc_html($form_field['label']) : $field_name;
                if( $field_name === '' ) continue;
                ?>
                <option value="<?php echo esc_html($field_name); ?>"><?php echo esc_html($field_label); ?></option>
            <?php } ?>
            </select>
            <span>if</span>
            <select class="wbsycf7-condition-and-or" name="wbsycf7_condition_and_or">
                <option value="all">All</option>
                <option value="any">Any</option>
            </select>
            <span>of the following match:</span>
            <div class="wbsycf7-condition-actions">
                <span class="dashicons dashicons-plus wbsycf7-condition-item-add" title="Add Condition"></span>
                <span class="dashicons dashicons-trash wbsycf7-condition-group-delete" title="Delete"></span>
            </div>
        </div>
        <div class="wbsycf7-conditionGroup-items"></div>
    </div>
</script>

<script type="text/template" id="wbsycf7-conditionItem-template">
    <div class="wbsycf7-conditionGroup-item-row">
        <select class="wbsycf7-form-items-fields" name="wbsycf7_form_items_fields">
        <?php
            foreach ( $form_fields as $form_field ) {
                $field_name = isset($form_field['name']) ? esc_html($form_field['name']) : '';
                $field_label = !empty($form_field['label']) ? esc_html($form_field['label']) : $field_name;
                if( $field_name === '' ) continue;
                ?>
                <option value="<?php echo esc_html($field_name); ?>"><?php echo esc_html($field_label); ?></option>
        <?php } ?>
        </select>
        <select class="wbsycf7-condition-equal" name="wbsycf7_condition_equal">
            <option value="is">is</option>
            <option value="is_not">is not</option>
            <option value="empty">empty</option>
            <option value="not_empty">not empty</option>
        </select>
        <input type="text" value="" class="wbsycf7-condition-value" name="wbsycf7_condition_value">
        <div class="wbsycf7-condition-actions">
            <span class="dashicons dashicons-trash wbsycf7-condition-item-delete" title="Delete"></span>
        </div>
    </div>
</script>
