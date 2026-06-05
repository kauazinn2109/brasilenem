document.addEventListener("DOMContentLoaded",function(){
    //a classe pra fazer a navbar responsiva
    class MobileNavBar{
    constructor(mobileMenu,navList, navLinks){
        this.mobileMenu = document.querySelector(mobileMenu);
        this.navList = document.querySelector(navList);
        this.navLinks = document.querySelectorAll(navLinks);
        this.activeClass = "active";
        this.handleClick = this.handleClick.bind(this);    
    }

    handleClick(){
        this.navList.classList.toggle(this.activeClass);
    }

    addClickEvent(){
        this.mobileMenu.addEventListener("click", this.handleClick);
    }
    init(){
        if (this.mobileMenu) {
            this.addClickEvent();
        }
        return this;

    }

}

// a navbar translucida quando scrollar
window.addEventListener("scroll", () => {
  const nav = document.querySelector("nav");

  if (window.scrollY > 50) {
    nav.classList.add("scrolled");
  } else {
    nav.classList.remove("scrolled");
  }
});

const mobileNavBar = new MobileNavBar(".mobile-menu",".nav-list",".nav-list li");
mobileNavBar.init();
});


//isso faz com que os cards de resumo se expanda
function toggleCard(button){

    const card = button.closest(".card");

    card.classList.toggle("active");

    if(card.classList.contains("active")){
        button.innerHTML = "Recolher ▲";
    }else{
        button.innerHTML = "Expandir ▼";
    }

}

// EXPANDIR

document.querySelectorAll(".expandir").forEach(botao => {

    botao.addEventListener("click", () => {

        botao.parentElement.classList.toggle("ativo");

    });

});

// FILTROS

const filtros = document.querySelectorAll(".filtro-repertorio button");

filtros.forEach(botao => {

    botao.addEventListener("click", () => {

        filtros.forEach(b => b.classList.remove("ativo"));
        botao.classList.add("ativo");

        const tipo = botao.dataset.tipo;

        document.querySelectorAll(".repertorio-card").forEach(card => {

            if(tipo === "todos" || card.classList.contains(tipo)){

                card.style.display = "flex";

            }else{

                card.style.display = "none";

            }

        });

    });

});

// COPIAR

function copiarTexto(botao){

    const texto = botao
        .parentElement
        .querySelector(".texto-copiar")
        .innerText;

    navigator.clipboard.writeText(texto);

    const original = botao.innerHTML;

    botao.innerHTML = "✅ Copiado!";

    setTimeout(() => {

        botao.innerHTML = original;

    }, 2000);

}