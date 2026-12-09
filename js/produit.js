const quantity = document.querySelector("#quantite");
document.querySelector("#moins").addEventListener("click", () => {
    quantity.textContent = Math.max(1, Number(quantity.textContent) - 1);
});
document.querySelector("#plus").addEventListener("click", () => {
    quantity.textContent = Number(quantity.textContent) + 1;
});
document.querySelector("#valider").addEventListener("click", () => {
    const cart = JSON.parse(localStorage.getItem("panier") ?? "[]");
    const count = Number(quantity.textContent);
    const nougats = cart.find(item => item.nom === "Nougats");
    if (nougats) {
        nougats.quantite += count;
    } else {
        cart.push({
            nom: "Nougats",
            prix: document.querySelector(".prix").textContent.trim(),
            image: "img/vrai_image/nougats.png",
            couleur: "orange",
            quantite: count
        });
    }
    localStorage.setItem("panier", JSON.stringify(cart));
    window.location.href = "page_panier.html";
});
