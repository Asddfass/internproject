/**
 * ACF TinyMCE Tab Fix
 * 
 * WHY THIS FILE EXISTS:
 * When a WYSIWYG field is inside an ACF tab that isn't the first tab,
 * TinyMCE doesn't properly initialize until the tab is shown.
 * Even on the first tab, TinyMCE can sometimes fail to render content
 * on initial page load. This script forces TinyMCE to re-render
 * whenever an ACF tab is clicked, and also on initial page load.
 *
 * @package home-culinary
 */
(function($) {
    'use strict';

    // Wait for ACF to be ready
    if (typeof acf === 'undefined') return;

    /**
     * Force all TinyMCE editors on the page to re-render their content.
     * WHY: TinyMCE editors inside hidden ACF tabs don't initialize properly.
     * This function finds each editor, removes it, and re-initializes it.
     */
    function refreshTinyMCE() {
        // Small delay to let the tab content become visible first
        setTimeout(function() {
            $('.acf-field-wysiwyg:visible').each(function() {
                var $field = $(this);
                var $textarea = $field.find('textarea');
                var id = $textarea.attr('id');

                if (!id) return;

                // Check if TinyMCE instance exists for this editor
                var editor = tinymce.get(id);
                if (editor) {
                    // Editor exists — just trigger a re-render
                    editor.fire('show');
                    editor.render();
                } else {
                    // No editor yet — initialize it
                    // WHY: This happens when the tab was never shown before
                    if (typeof tinyMCEPreInit !== 'undefined' && tinyMCEPreInit.mceInit[id]) {
                        tinymce.init(tinyMCEPreInit.mceInit[id]);
                    }
                }
            });
        }, 100);
    }

    // Listen for ACF tab clicks — refresh TinyMCE when switching tabs
    // WHY: ACF hides/shows tab content; TinyMCE needs to know the container is visible
    acf.addAction('show_field', function(field) {
        if (field.type === 'wysiwyg') {
            var id = field.$el.find('textarea').attr('id');
            if (!id) return;

            setTimeout(function() {
                var editor = tinymce.get(id);
                if (editor) {
                    // Force the editor to refresh its visual display
                    editor.fire('show');
                } else if (typeof tinyMCEPreInit !== 'undefined' && tinyMCEPreInit.mceInit[id]) {
                    tinymce.init(tinyMCEPreInit.mceInit[id]);
                }
            }, 200);
        }
    });

    // Also refresh on initial page load after a short delay
    // WHY: The first tab's WYSIWYG may not render if WP loads the editor
    // before the meta box container is fully visible
    $(window).on('load', function() {
        setTimeout(refreshTinyMCE, 500);
    });

})(jQuery);
