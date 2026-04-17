(function () {
  var payload = window.zamsmData;

  if (!payload || !payload.notifications || !payload.notifications.length) {
    return;
  }

  var settings = payload.settings || {};
  var items = payload.notifications;
  var index = 0;
  var timer = null;
  var root = document.getElementById('zamsm-sales-notification');

  if (!root) {
    return;
  }

  root.classList.add('zamsm-animate-in-' + settings.animationIn);
  root.classList.add('zamsm-animate-out-' + settings.animationOut);
  root.classList.toggle('image-right', settings.imagePosition === 'right');
  root.classList.toggle('hide-mobile', !settings.showMobile);
  root.style.setProperty('--zamsm-width', (settings.widthDesktop || 360) + 'px');
  root.style.setProperty('--zamsm-width-mobile', (settings.widthMobile || 300) + 'px');
  root.style.setProperty('--zamsm-bg', settings.backgroundColor || '#101828');
  root.style.setProperty('--zamsm-heading', settings.headingColor || '#ffffff');
  root.style.setProperty('--zamsm-content', settings.contentColor || '#cbd5e1');
  root.style.setProperty('--zamsm-close', settings.crossIconColor || '#ffffff');

  function escapeHtml(text) {
    var div = document.createElement('div');
    div.textContent = text || '';
    return div.innerHTML;
  }

  function getTitleMarkup(item) {
    var title = '<h3>' + escapeHtml(item.title) + '</h3>';

    if (settings.productLink && item.productUrl) {
      return '<a class="zamsm-notification__link" href="' + encodeURI(item.productUrl) + '">' + title + '</a>';
    }

    return title;
  }

  function getImageMarkup(item) {
    var image = '<img src="' + encodeURI(item.imageUrl) + '" alt="' + escapeHtml(item.fullTitle || item.title) + '">';

    if (settings.productLink && item.productUrl) {
      return '<a class="zamsm-notification__link" href="' + encodeURI(item.productUrl) + '">' + image + '</a>';
    }

    return image;
  }

  function render(item) {
    var buyerBits = [];

    if (item.buyerName) {
      buyerBits.push('<strong>' + escapeHtml(settings.purchasedByLabel || 'Purchased by') + ':</strong> ' + escapeHtml(item.buyerName));
    }

    if (item.location) {
      buyerBits.push(escapeHtml(item.location));
    }

    var meta = buyerBits.length
      ? '<p class="zamsm-notification__meta">' + buyerBits.join(' &bull; ') + '</p>'
      : '';

    var footer = '<div class="zamsm-notification__footer"><span><strong>' +
      escapeHtml(settings.priceLabel || 'Price:') +
      '</strong> ' +
      item.price +
      '</span><span class="zamsm-notification__time">' +
      escapeHtml(item.timeAgo) +
      '</span></div>';

    var closeButton = settings.showCloseButton
      ? '<button type="button" class="zamsm-notification__close" aria-label="' + escapeHtml(settings.strings.close) + '">&times;</button>'
      : '';

    root.innerHTML =
      '<div class="zamsm-notification__inner">' +
      '<div class="zamsm-notification__media">' + getImageMarkup(item) + '</div>' +
      '<div class="zamsm-notification__body">' +
      getTitleMarkup(item) +
      meta +
      footer +
      '</div>' +
      '</div>' +
      closeButton;

    var button = root.querySelector('.zamsm-notification__close');
    if (button) {
      button.addEventListener('click', hideAndQueue);
    }
  }

  function showNext() {
    render(items[index]);
    index = (index + 1) % items.length;
    root.hidden = false;

    requestAnimationFrame(function () {
      root.classList.add('is-visible');
    });

    timer = window.setTimeout(hideAndQueue, settings.displayTime || 5000);
  }

  function hideAndQueue() {
    window.clearTimeout(timer);
    root.classList.remove('is-visible');

    window.setTimeout(function () {
      root.hidden = true;
      timer = window.setTimeout(showNext, settings.intervalTime || 6000);
    }, 350);
  }

  window.setTimeout(showNext, settings.firstLoadTime || 5000);
})();
