(function () {
  var textarea = document.getElementById('editor');
  if (!textarea || !document.execCommand) return;
  var wrap = document.createElement('div'); wrap.className = 'visual-editor';
  var toolbar = document.createElement('div'); toolbar.className = 've-toolbar';
  var area = document.createElement('div'); area.className = 've-area'; area.contentEditable = 'true';
  area.innerHTML = textarea.value || '<p></p>';
  var buttons = [['H2','formatBlock','h2'],['H3','formatBlock','h3'],['P','formatBlock','p'],['B','bold'],['I','italic'],['U','underline'],['Quote','formatBlock','blockquote'],['UL','insertUnorderedList'],['OL','insertOrderedList'],['Link','createLink'],['Img','insertImage'],['Table','insertHTML','<table><tbody><tr><td>Cell</td><td>Cell</td></tr><tr><td>Cell</td><td>Cell</td></tr></tbody></table>'],['Embed','insertHTML','<p><em>[Embed placeholder]</em></p>'],['Clear','removeFormat']];
  buttons.forEach(function (b) {
    var btn = document.createElement('button'); btn.type = 'button'; btn.textContent = b[0];
    btn.addEventListener('click', function () {
      area.focus();
      try {
        if (b[1] === 'insertHTML') document.execCommand('insertHTML', false, b[2]);
        else if (b[1] === 'createLink') { var u = prompt('Link URL:','https://'); if (u) document.execCommand('createLink', false, u); }
        else if (b[1] === 'insertImage') { var i = prompt('Image URL:','https://'); if (i) document.execCommand('insertImage', false, i); }
        else document.execCommand(b[1], false, b[2] || null);
      } catch (e) {}
    });
    toolbar.appendChild(btn);
  });
  wrap.appendChild(toolbar); wrap.appendChild(area);
  textarea.style.display = 'none';
  textarea.parentNode.insertBefore(wrap, textarea);
  function sync() { textarea.value = area.innerHTML; }
  area.addEventListener('input', sync); area.addEventListener('blur', sync);
  var form = textarea.closest('form'); if (form) form.addEventListener('submit', sync);
})();
