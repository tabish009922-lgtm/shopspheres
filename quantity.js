function buyNow(id, name, price, image){
    let qty = parseInt(document.getElementById("qty").value); // Quantity input
    let cartItem = [{
        id: id,
        name: name,
        price: price,
        quantity: qty,
        image: image
    }];
    localStorage.setItem('cart', JSON.stringify(cartItem)); // store temporary
    window.location.href = 'checkout.html'; // redirect
}