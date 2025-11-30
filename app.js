// Client-side simple cart for SSMS
(function(){
  function loadCart(){ return JSON.parse(localStorage.getItem('ssms_cart')||'[]'); }
  function saveCart(c){ localStorage.setItem('ssms_cart', JSON.stringify(c)); updateBadge(); }
  function updateBadge(){
    const c = loadCart().reduce((s,i)=>s+i.qty,0);
    let el = document.getElementById('cart-badge');
    if(!el){
      el = document.createElement('div'); el.id='cart-badge';
      el.style.position='fixed'; el.style.right='14px'; el.style.bottom='14px';
      el.style.background='#ff6b81'; el.style.color='white'; el.style.padding='8px 12px';
      el.style.borderRadius='24px'; el.style.boxShadow='0 6px 18px rgba(0,0,0,0.12)';
      document.body.appendChild(el);
    }
    el.innerText = c>0 ? `Cart • ${c}` : 'Cart';
  }
  document.addEventListener('click', function(e){
    if(e.target && e.target.classList.contains('add-to-cart')){
      const id = parseInt(e.target.dataset.id,10);
      const name = e.target.dataset.name;
      const price = parseFloat(e.target.dataset.price);
      let cart = loadCart();
      let found = cart.find(it=>it.id===id);
      if(found) found.qty++;
      else cart.push({ id:id, name:name, price:price, qty:1 });
      saveCart(cart);
      alert('Added to cart');
    }
  });
  window.ssmsCart = {
    load: loadCart, save: saveCart, clear: function(){ localStorage.removeItem('ssms_cart'); updateBadge(); }
  };
  updateBadge();
})();
