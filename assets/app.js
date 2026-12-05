document.querySelectorAll('form').forEach(form=>{
  form.addEventListener('submit',()=>{
    const btn=form.querySelector('button[type="submit"],button:not([type])');
    if(btn && !form.hasAttribute('onsubmit')) { btn.dataset.old=btn.textContent; btn.textContent='Memproses...'; }
  });
});
