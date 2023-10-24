const buttons = document.querySelectorAll('[data-button-toggle="collapse"]');
for (const button of buttons) {
  button.addEventListener('click', function(el) {
      let collapse = document.getElementById(el.srcElement.dataset.collapseTarget);
      if (collapse.classList.contains('show')) {
        button.innerText = 'Show';
        collapse.classList.remove('show');
      } else {
        button.innerText = 'Hide';
        collapse.classList.add('show');
      }
    },
  );
}

const tabButtons = document.querySelectorAll('[data-button-tab="tab"]');
for (const tabButton of tabButtons) {
  tabButton.addEventListener('click',
    function(el) {
      const routeHash = el.srcElement.dataset.routeTab;
      
      const buttonsReset = document.querySelectorAll('[data-route-tab="' + routeHash + '"]');
      for (const reset of buttonsReset) {
        reset.classList.remove('active');
      }
      const contentReset = document.querySelectorAll('[data-route-tab-content="' + routeHash + '"]');
      for (const content of contentReset) {
        content.classList.remove('active');
      }
      
      let tabContent = document.getElementById(el.srcElement.dataset.tabTarget);
      
      el.srcElement.classList.add('active');
      tabContent.classList.add('active');
    },
  );
}


var replaceHtmlEntites = (function() {
  var translate_re = /&(nbsp|amp|quot|lt|gt);/g,
      translate    = {
        'nbsp': String.fromCharCode(160),
        'amp': '&',
        'quot': '"',
        'lt': '<',
        'gt': '>',
      },
      translator   = function($0, $1) {
        return translate[$1];
      };
  
  return function(s) {
    return s.replace(translate_re, translator);
  };
})();
const codeList = document.querySelectorAll('#codeAction code');

for (const codeItem of codeList) {
  if (codeItem.firstElementChild) {
    let code = codeItem.innerHTML;
    code = replaceHtmlEntites(code);
    try {
      //const errors = JSON.parse(codeItem.dataset.routeBadPractice.replaceAll('\'', '"'));
      let outerHTML = replaceHtmlEntites(codeItem.firstElementChild.outerHTML);
      let innerHTML = replaceHtmlEntites(codeItem.firstElementChild.innerHTML);
      const errors = JSON.parse(innerHTML);
      codeItem.firstElementChild.remove();
      code = code.replace(outerHTML, '');
      
      errors.forEach(item => {
        code = code.replaceAll(item, '<span class="error-code-block">' + item + '</span>');
      });
      codes = code.split(/(<span class="error-code-block">.*<\/span>)/gm);
      
      codes.forEach(item => {
        //console.log(item);
        if (!item.includes('<span class="error-code-block">')) {
          html = hljs.highlight(item, { language: 'php' }).value;
          code = code.replaceAll(item, html);
        }
        
      });
    } catch (e) {
      console.error(e);
      console.log(codeItem.dataset.routeBadPractice);
      
    }
    codeItem.innerHTML = code;
  }
  
  //console.log(codeItem);
  
}

document.querySelectorAll('#fixCode code').forEach((el) => {
  hljs.highlightElement(el);
});
