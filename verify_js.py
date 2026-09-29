# -*- coding: utf-8 -*-
with open('inotek-child/assets/js/acadcsirt-lang.js', 'r', encoding='utf-8') as f:
    text = f.read()

print("post-4109 in lang.js:", "post-4109" in text)
print("post-141 in lang.js:", "post-141" in text)
print("content in window.__getStoryForLanguage:", "content: target.content" in text)
print("readerArticleBody update in translateAllNews:", "$('#readerArticleBody').html(rTarget.content)" in text)
