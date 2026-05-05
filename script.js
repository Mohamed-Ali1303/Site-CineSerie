const CART_KEY='cineSeriesCart';
function getCart(){return JSON.parse(localStorage.getItem(CART_KEY)||'[]')}
function saveCart(cart){localStorage.setItem(CART_KEY,JSON.stringify(cart));updateCartCount()}
function addToCart(id,title,price){let cart=getCart();let item=cart.find(p=>p.id===id);if(item){item.qty++}else{cart.push({id,title,price:Number(price),qty:1})}saveCart(cart);alert(title+' ajouté au panier')}
function removeFromCart(id){saveCart(getCart().filter(p=>p.id!==id));renderCart()}
function changeQty(id,delta){let cart=getCart();let item=cart.find(p=>p.id===id);if(!item)return;item.qty+=delta;if(item.qty<=0){cart=cart.filter(p=>p.id!==id)}saveCart(cart);renderCart()}
function updateCartCount(){const el=document.getElementById('cart-count');if(el){const total=getCart().reduce((s,p)=>s+p.qty,0);el.textContent=total}}
function clearCart(){localStorage.removeItem(CART_KEY);updateCartCount();renderCart()}
function renderCart(){const zone=document.getElementById('cart-zone');if(!zone)return;const cart=getCart();if(cart.length===0){zone.innerHTML='<div class="card"><div class="card-content"><h3>Votre panier est vide</h3><p class="muted">Ajoutez des films ou séries depuis la boutique.</p><a class="btn" href="boutique.php">Voir la boutique</a></div></div>';return}let html='<div class="card">';let total=0;cart.forEach(p=>{let line=p.price*p.qty;total+=line;html+=`<div class="cart-line"><div><h3>${p.title}</h3><p class="muted">Prix unitaire : ${p.price.toFixed(2)} €</p></div><div class="cart-actions"><button class="btn secondary" onclick="changeQty(${p.id},-1)">-</button><span class="qty">${p.qty}</span><button class="btn secondary" onclick="changeQty(${p.id},1)">+</button><button class="btn danger" onclick="removeFromCart(${p.id})">Supprimer</button></div><strong>${line.toFixed(2)} €</strong></div>`});html+=`</div><div class="total-box"><h2>Total : ${total.toFixed(2)} €</h2><p class="muted">Panier stocké en localStorage sur ce navigateur.</p><button class="btn danger" onclick="clearCart()">Vider le panier</button> <button class="btn" onclick="passerCommande()">Passer à l'achat</button></div>`;zone.innerHTML=html}
document.addEventListener('DOMContentLoaded',()=>{updateCartCount();renderCart()});

async function passerCommande(){
  const cart = getCart();
  if(cart.length === 0){
    alert('Votre panier est vide.');
    return;
  }
  try{
    const response = await fetch('compte.php?action=commande', {
      method: 'POST',
      headers: {'Content-Type': 'application/json'},
      body: JSON.stringify({panier: cart})
    });
    const data = await response.json();
    if(data.status === 'not_connected'){
      alert('Vous devez vous connecter ou créer un compte avant de passer commande.');
      window.location.href = 'compte.php';
      return;
    }
    if(data.status === 'ok'){
      localStorage.removeItem(CART_KEY);
      updateCartCount();
      renderCart();
      alert('Commande enregistrée avec succès ! Numéro de commande : ' + data.id_commande);
      return;
    }
    alert(data.message || 'Erreur pendant la commande.');
  }catch(error){
    alert('Erreur : impossible de contacter le serveur PHP. Vérifiez que le site est lancé avec XAMPP/WAMP.');
  }
}
