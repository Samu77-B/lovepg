<?php
// Footer component - all files are in root directory, so no path prefix needed
$pathPrefix = '';
?>
<!-- Modern Footer Component -->
<footer style="background: #1a1a1a; color: #ffffff; padding: 60px 0 0 0;">
  <div style="max-width: 1200px; margin: 0 auto; padding: 0 20px;">
    <!-- Main Footer Content -->
    <div class="footer-main-grid" style="display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 40px; margin-bottom: 40px;">
      
      <!-- Company Information -->
      <div>
        <h3 style="font-size: 1.5em; font-weight: 700; margin-bottom: 20px; color: #ffffff;">Love Palmers Green</h3>
        <p style="color: #b0b0b0; line-height: 1.6; margin-bottom: 15px;">Green Lanes Business Association (GLBA), established 1992. Supporting local businesses, promoting our shopping area, bringing community together.</p>
        <p style="color: #b0b0b0; line-height: 1.6; margin-bottom: 20px;">Since 1992, we've been dedicated to supporting businesses and fostering community spirit in North London.</p>
      </div>
      
      <!-- Contact Information -->
      <div>
        <h3 style="font-size: 1.5em; font-weight: 700; margin-bottom: 20px; color: #ffffff;">Contact Us</h3>
        
        <div style="margin-bottom: 15px;">
          <div style="font-weight: 600; color: #ffffff; margin-bottom: 2px;">Address</div>
          <div style="color: #b0b0b0;">Palmers Green<br>London N13</div>
        </div>
        
        <div style="margin-bottom: 15px;">
          <div style="font-weight: 600; color: #ffffff; margin-bottom: 2px;">Working Hours</div>
          <div style="color: #b0b0b0;">9AM - 6PM, Mon to Fri</div>
        </div>
        
        <div style="margin-bottom: 15px;">
          <div style="font-weight: 600; color: #ffffff; margin-bottom: 2px;">Membership &amp; Christmas advertising</div>
          <div style="color: #b0b0b0;">Costas</div>
          <div style="color: #b0b0b0;"><a href="tel:+447943198198" style="color: #b0b0b0; text-decoration: none; transition: color 0.3s ease;">07943 198 198</a></div>
          <a href="mailto:costas@lovepalmersgreen.com" style="color: #b0b0b0; text-decoration: none; transition: color 0.3s ease;">costas@lovepalmersgreen.com</a>
        </div>
        <div style="margin-bottom: 15px;">
          <div style="font-weight: 600; color: #ffffff; margin-bottom: 2px;">Email</div>
          <a href="mailto:contact@lovepalmersgreen.com" style="color: #b0b0b0; text-decoration: none; transition: color 0.3s ease;">contact@lovepalmersgreen.com</a>
        </div>
      </div>
      
      <!-- Quick Links -->
      <div>
        <h3 style="font-size: 1.5em; font-weight: 700; margin-bottom: 20px; color: #ffffff;">Quick Links</h3>
        <ul style="list-style: none; padding: 0; margin: 0;">
          <li style="margin-bottom: 12px;"><a href="<?php echo $pathPrefix; ?>index.php" style="color: #b0b0b0; text-decoration: none; transition: color 0.3s ease;">Home</a></li>
          <li style="margin-bottom: 12px;"><a href="<?php echo $pathPrefix; ?>index.php#events" style="color: #b0b0b0; text-decoration: none; transition: color 0.3s ease;">Events</a></li>
          <li style="margin-bottom: 12px;"><a href="<?php echo $pathPrefix; ?>index.php#business-directory" style="color: #b0b0b0; text-decoration: none; transition: color 0.3s ease;">Business Directory</a></li>
          <li style="margin-bottom: 12px;"><a href="<?php echo $pathPrefix; ?>our-vision.php" style="color: #b0b0b0; text-decoration: none; transition: color 0.3s ease;">Our Vision</a></li>
          <li style="margin-bottom: 12px;"><a href="<?php echo $pathPrefix; ?>the-commitee.php" style="color: #b0b0b0; text-decoration: none; transition: color 0.3s ease;">Committee</a></li>
          <li style="margin-bottom: 12px;"><a href="<?php echo $pathPrefix; ?>history.php" style="color: #b0b0b0; text-decoration: none; transition: color 0.3s ease;">History</a></li>
      </div>
      
      <!-- Contact Form (replacing Newsletter Subscription) -->
      <div class="footer-form-column">
        <h3 style="font-size: 1.5em; font-weight: 700; margin-bottom: 20px; color: #ffffff;">Contact us</h3>
        <p style="color: #b0b0b0; line-height: 1.6; margin-bottom: 20px;">Feel free to contact us with your questions about Palmers Green business, ideas or suggestions.</p>
        <!-- Plain HTML form – submits directly to Formspree (no AJAX). Works reliably when site is live. -->
        <div id="footer-form-wrapper">
          <form id="footer-contact-form" method="POST" action="https://formspree.io/f/mreallvr">
            <input type="hidden" name="_next" id="footer-form-next" value="">
            <div class="footer-form-names">
              <input type="text" name="first_name" placeholder="First" required>
              <input type="text" name="last_name" placeholder="Last" required>
            </div>
            <input type="email" name="email" placeholder="Email" required>
            <input type="text" name="subject" placeholder="Subject" required>
            <textarea name="message" placeholder="Your message" required></textarea>
            <button type="submit">Submit</button>
          </form>
          <div id="footer-form-thanks" style="display: none; padding: 24px 16px; border-radius: 10px; background: #4caf50; color: #fff; font-size: 1.1em;">Thank you for your message. We'll be in touch soon.</div>
        </div>
        <script>
        (function() {
            var next = document.getElementById('footer-form-next');
            if (next && typeof window !== 'undefined' && window.location) {
                next.value = window.location.href.split('#')[0] + '#form-sent';
            }
            if (window.location.hash === '#form-sent') {
                var form = document.getElementById('footer-contact-form');
                var thanks = document.getElementById('footer-form-thanks');
                if (form) { form.style.display = 'none'; form.reset(); }
                if (thanks) thanks.style.display = 'block';
            }
        })();
        </script>
      </div>
    </div>
    
    <!-- Logo Section -->
    <div style="text-align: center; margin-bottom: 30px; padding: 20px 0; border-top: 1px solid #333333;">
      <img src="<?php echo $pathPrefix; ?>images/LPG_2025_Long_logo_White03.png" loading="lazy" width="278" alt="Love Palmers Green" style="max-width: 100%; height: auto;">
    </div>
  </div>
  
  <!-- Bottom Bar -->
  <div style="background: #111111; padding: 20px 0; border-top: 1px solid #333333;">
    <div style="max-width: 1200px; margin: 0 auto; padding: 0 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px;">
      <div style="color: #b0b0b0; font-size: 14px;">© <?php echo date('Y'); ?> Love Palmers Green. All rights reserved.</div>
      
      <div style="display: flex; gap: 20px; flex-wrap: wrap;">
        <a href="<?php echo $pathPrefix; ?>privacy-policy.php" style="color: #b0b0b0; text-decoration: none; font-size: 14px; transition: color 0.3s ease;">Privacy Policy</a>
        <a href="<?php echo $pathPrefix; ?>terms-of-service.php" style="color: #b0b0b0; text-decoration: none; font-size: 14px; transition: color 0.3s ease;">Terms of Service</a>
        <a href="<?php echo $pathPrefix; ?>cookie-policy.php" style="color: #b0b0b0; text-decoration: none; font-size: 14px; transition: color 0.3s ease;">Cookie Policy</a>
      </div>
    </div>
    
    <!-- Website Design Credit -->
    <div style="max-width: 1200px; margin: 0 auto; padding: 10px 20px 0 20px; text-align: center; border-top: 1px solid #333333;">
      <div style="color: #b0b0b0; font-size: 12px;">
        Website design, build and maintained by <a href="https://paradigmstudio.net/" target="_blank" style="color: #8bc34a; text-decoration: none; transition: color 0.3s ease;">paradigmstudio.net</a>
      </div>
    </div>
  </div>
</footer>

<!-- Footer Responsive Styles -->
<style>
  .footer-form-column {
    grid-column: 1 / -1;
    max-width: 520px;
  }

  @media (max-width: 991px) {
    footer .footer-main-grid {
      grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
      gap: 30px !important;
    }
  }
  @media (max-width: 600px) {
    footer .footer-main-grid {
      grid-template-columns: 1fr !important;
      gap: 20px !important;
    }

    .footer-form-column {
      max-width: none;
    }
    footer div[style*='justify-content: space-between'] {
      flex-direction: column !important;
      text-align: center !important;
      gap: 15px !important;
    }
    footer h3,
    footer p,
    footer ul,
    footer li,
    footer input {
      text-align: left !important;
    }

    footer button[type='submit'] {
      text-align: center !important;
    }
    footer .fab,
    footer .fas {
      margin: 0 !important;
    }
    /* Stack newsletter input and button */
    footer div[style*='display: flex; margin-bottom: 15px;'] {
      flex-direction: column !important;
      gap: 8px !important;
    }
    footer input[type='email'] {
      border-radius: 8px !important;
      margin-bottom: 0 !important;
    }
    footer button {
      border-radius: 8px !important;
      width: 100% !important;
    }
    /* Logo section */
    footer div[style*='text-align: center; margin-bottom: 30px;'] {
      padding: 10px 0 !important;
    }
    footer .footer-form-names {
      flex-direction: column;
    }
  }

  #footer-contact-form {
    display: flex;
    flex-direction: column;
    gap: 12px;
    width: 100%;
    max-width: 100%;
    padding: 0;
    box-sizing: border-box;
  }

  #footer-contact-form .footer-form-names {
    display: flex;
    gap: 10px;
    width: 100%;
  }

  #footer-contact-form input,
  #footer-contact-form textarea,
  #footer-contact-form button {
    width: 100%;
    box-sizing: border-box;
    font: inherit;
  }

  #footer-contact-form .footer-form-names input {
    flex: 1 1 0;
    min-width: 0;
  }

  #footer-contact-form input,
  #footer-contact-form textarea {
    padding: 10px 12px;
    border: 1px solid #bbb;
    border-radius: 5px;
    background: transparent;
    color: #fff;
  }

  #footer-contact-form textarea {
    min-height: 88px;
    resize: vertical;
  }

  #footer-contact-form input::placeholder,
  #footer-contact-form textarea::placeholder {
    color: #ccc;
  }

  #footer-contact-form button[type='submit'] {
    display: block;
    width: 100%;
    margin-top: 4px;
    padding: 12px 16px;
    border: 0;
    border-radius: 5px;
    background: #8bc34a;
    color: #fff;
    font-size: 1em;
    font-weight: 700;
    text-align: center;
    cursor: pointer;
  }
  @media (max-width: 400px) {
    footer {
      padding: 30px 0 0 0 !important;
    }
    footer h3 {
      font-size: 1.1em !important;
    }
    footer p, footer li, footer a {
      font-size: 13px !important;
    }
  }
  /* Hover effects */
  footer a:hover {
    color: #8bc34a !important;
  }
  footer button:hover {
    background: #7cb342 !important;
  }
  footer .fab:hover {
    background: #8bc34a !important;
  }
</style>
<script>
(function () {
  var phoneRe = /\b0\d{2,5}\s\d{3,4}\s\d{3,4}\b/g;
  var walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT, {
    acceptNode: function (node) {
      if (!node.nodeValue) return NodeFilter.FILTER_REJECT;
      var parent = node.parentElement;
      if (!parent || parent.closest('script, style, textarea, code, .lpg-nowrap, a[href^="tel:"], a[href^="mailto:"], a[href^="http"]')) {
        return NodeFilter.FILTER_REJECT;
      }
      return NodeFilter.FILTER_ACCEPT;
    }
  });
  var nodes = [];
  while (walker.nextNode()) nodes.push(walker.currentNode);
  nodes.forEach(function (node) {
    var text = node.nodeValue.replace(/([A-Za-z0-9])-([A-Za-z0-9])/g, '$1\u2011$2');
    phoneRe.lastIndex = 0;
    if (text === node.nodeValue && !phoneRe.test(text)) return;
    phoneRe.lastIndex = 0;
    if (!phoneRe.test(text)) {
      node.nodeValue = text;
      return;
    }
    phoneRe.lastIndex = 0;
    var frag = document.createDocumentFragment();
    var last = 0;
    var match;
    while ((match = phoneRe.exec(text))) {
      if (match.index > last) frag.appendChild(document.createTextNode(text.slice(last, match.index)));
      var span = document.createElement('span');
      span.className = 'lpg-nowrap';
      span.textContent = match[0].replace(/ /g, '\u00a0');
      frag.appendChild(span);
      last = match.index + match[0].length;
    }
    if (last < text.length) frag.appendChild(document.createTextNode(text.slice(last)));
    node.parentNode.replaceChild(frag, node);
  });
})();
</script>
<script>
(function () {
  var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function headerOffset() {
    var header = document.getElementById('main-header');
    return (header ? header.offsetHeight : 72) + 16;
  }

  function samePage(url) {
    return url.pathname.replace(/\/$/, '') === window.location.pathname.replace(/\/$/, '') ||
      ((/\/$|\/index\.php$/.test(url.pathname) || url.pathname === '') &&
       (/\/$|\/index\.php$/.test(window.location.pathname)));
  }

  function scrollToTarget(id) {
    var target = id ? document.getElementById(id) : null;
    var top = 0;
    if (target) {
      var current = window.pageYOffset || document.documentElement.scrollTop || document.body.scrollTop || 0;
      top = target.getBoundingClientRect().top + current - headerOffset();
    }
    top = Math.max(0, top);
    window.scrollTo({
      top: top,
      behavior: reduceMotion ? 'auto' : 'smooth'
    });
    if (reduceMotion) {
      document.documentElement.scrollTop = top;
      document.body.scrollTop = top;
    }
  }

  function handleMenuClick(event) {
    var link = event.currentTarget;
    var href = link.getAttribute('href');
    if (!href) return;
    var url;
    try {
      url = new URL(href, window.location.href);
    } catch (e) {
      return;
    }
    if (url.origin !== window.location.origin || !samePage(url)) return;

    var hash = url.hash ? url.hash.slice(1) : '';
    if (!hash && !/index\.php$|\/$/.test(url.pathname) && url.pathname !== window.location.pathname) return;

    event.preventDefault();
    if (hash) {
      history.replaceState(null, '', '#' + hash);
      scrollToTarget(hash);
    } else {
      history.replaceState(null, '', url.pathname.split('/').pop() || './');
      scrollToTarget('');
    }
  }

  document.querySelectorAll('.header-nav a, .mobile-menu-link, .header-logo-link').forEach(function (link) {
    link.addEventListener('click', handleMenuClick);
  });

  if (window.location.hash) {
    window.setTimeout(function () {
      scrollToTarget(window.location.hash.slice(1));
    }, 40);
  }

  if (reduceMotion || !('IntersectionObserver' in window)) return;

  var selectors = [
    '.lpg-open',
    '.lpg-campaign',
    '.festive-featured-story',
    '.lpg-events-calendar',
    '.lpg-event-card',
    '.home-content-wrap',
    '#business-directory',
    '.business-item',
    '.lpg-aeo',
    '#contact',
    '.lpg-link-card',
    '.inner-wrap > *',
    '.history-list img',
    '.committee-card'
  ];
  var items = [];
  selectors.forEach(function (selector) {
    document.querySelectorAll(selector).forEach(function (el) {
      if (items.indexOf(el) === -1) items.push(el);
    });
  });
  if (!items.length) return;

  document.documentElement.classList.add('lpg-motion');
  items.forEach(function (el) { el.classList.add('lpg-reveal'); });

  function showItem(el) {
    el.classList.add('is-visible');
  }

  function showVisibleItems() {
    var viewBottom = window.innerHeight || document.documentElement.clientHeight;
    items.forEach(function (el) {
      if (el.classList.contains('is-visible')) return;
      var rect = el.getBoundingClientRect();
      if (rect.top < viewBottom * 0.92 && rect.bottom > 0) showItem(el);
    });
  }

  var observer = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (!entry.isIntersecting) return;
      showItem(entry.target);
      observer.unobserve(entry.target);
    });
  }, { threshold: 0.08, rootMargin: '0px 0px -6% 0px' });

  items.forEach(function (el) { observer.observe(el); });
  showVisibleItems();
  window.addEventListener('scroll', showVisibleItems, { passive: true });
  window.setTimeout(function () {
    items.forEach(showItem);
  }, 1200);
})();
</script>
