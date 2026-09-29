import re

with open('inotek-child/assets/js/acadcsirt-lang.js', 'r', encoding='utf-8') as f:
    src = f.read()

old = '''          if (rTarget.content) {
            $('#readerArticleBody').html(rTarget.content);
          }'''

new = '''          if (rTarget.content) {
            var $body = $('#readerArticleBody');
            $body.html(rTarget.content);
            // Run same image cleanup as openFullscreenReader:
            // Remove placeholder images, resolve relative paths, auto-remove broken images
            $body.find('img').each(function() {
              var rawSrc = this.getAttribute('src') || '';
              if (!rawSrc || rawSrc.indexOf('URL_GAMBAR') !== -1 || rawSrc.trim() === '') {
                var $wrap = $(this).parent();
                if ($wrap.children().length === 1) { $wrap.remove(); } else { $(this).remove(); }
              } else {
                if (window.resolveAssetUrl) { this.src = window.resolveAssetUrl(rawSrc); }
                var self = this;
                this.onerror = function() {
                  var $w = $(self).parent();
                  if ($w.children().length === 1) { $w.remove(); } else { $(self).remove(); }
                };
              }
            });
          }'''

if old in src:
    src_new = src.replace(old, new, 1)
    with open('inotek-child/assets/js/acadcsirt-lang.js', 'w', encoding='utf-8') as f:
        f.write(src_new)
    print("SUCCESS: Image cleanup added to translateAllNews")
else:
    print("ERROR: target string not found")
    # Try finding the block more loosely
    idx = src.find("$('#readerArticleBody').html(rTarget.content);")
    print(f"Found body.html at index: {idx}")
    print(repr(src[idx-50:idx+100]))
