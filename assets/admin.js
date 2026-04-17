document.addEventListener('DOMContentLoaded', function () {
  if (!window.jQuery || !window.jQuery.fn.wpColorPicker) {
    return;
  }

  window.jQuery('.zamsm-wp-color-picker').each(function () {
    window.jQuery(this).wpColorPicker({
      clear: function () {
        var defaultColor = this.element.data('default-color') || '';

        if (defaultColor) {
          this.toggler.css({ backgroundColor: defaultColor });
        }
      },
      change: function (event, ui) {
        if (!ui || !ui.color) {
          return;
        }

        var color = ui.color.toString();
        var wrapper = window.jQuery(event.target).closest('.wp-picker-container');
        wrapper.find('.wp-color-result-text').text(color);
      },
      create: function () {
        var input = window.jQuery(this);
        var color = input.val() || input.data('default-color') || '';
        var wrapper = input.closest('.wp-picker-container');

        if (color) {
          wrapper.find('.wp-color-result-text').text(color);
        }
      }
    });
  });
});
