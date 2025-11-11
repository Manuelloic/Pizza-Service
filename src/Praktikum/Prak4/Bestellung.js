function addPizza(pizza){
    let opt = document.createElement("option");
    opt.value = pizza.dataset.name;
    opt.textContent = pizza.dataset.name ;
    let warenkorb = document.getElementById("warenkorb");
    warenkorb.appendChild(opt);

      let preis_pizza = document.getElementById('Gesamtpreis')
      let neuerPreis = parseFloat(preis_pizza.textContent) + parseFloat(pizza.dataset.price);

    preisElement.textContent = "Gesamtpreis: " + neuerPreis.toFixed(2) + " €";
}

document.addEventListener("DOMContentLoaded", function () {
    const img = document.querySelector('.pizza-bild');
    img.addEventListener('click', function () {
        addPizza(this);
    });
});