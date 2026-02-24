function addToCart(product, price) {
    if (!sessionStorage.getItem('cart')) {
        sessionStorage.setItem('cart', JSON.stringify([]));
    }

    let cart = JSON.parse(sessionStorage.getItem('cart'));
    let itemExists = false;

    for (let i = 0; i < cart.length; i++) {
        if (cart[i].product === product) {
            cart[i].quantity += 1;
            itemExists = true;
            break;
        }
    }

    if (!itemExists) {
        cart.push({product: product, price: price, quantity: 1});
    }

    sessionStorage.setItem('cart', JSON.stringify(cart));
}
