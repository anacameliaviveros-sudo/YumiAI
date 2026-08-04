//==================================================
//                  YUMIAI 2.0
//==================================================

const formulario = document.querySelector("form");
const imagen = document.getElementById("imagen");
const salida = document.getElementById("salida");
const dropZone = document.getElementById("dropZone");
const contenidoDrop = document.getElementById("contenidoDrop");
const btnQuitarImagen = document.getElementById("quitarImagen");
let imagenComprimida = null;

const mensajesIA = [

    "📷 Analizando la imagen...",
    "🥕 Detectando ingredientes...",
    "🧀 Identificando alimentos...",
    "🍅 Buscando recetas...",
    "🍝 Generando la mejor receta...",
    "✨ Casi listo..."

];

//==================================================
//                  TOAST
//==================================================

function mostrarToast(mensaje){

    const toast = document.getElementById("toast");

    toast.textContent = mensaje;

    toast.classList.add("mostrar");

    setTimeout(()=>{

        toast.classList.remove("mostrar");

    },3000);

}

//==================================================
//              PROCESAR IMAGEN
//==================================================

function procesarImagen(archivo){

    if(!archivo){

        imagenComprimida = null;

        return;

    }

    const lector = new FileReader();

    lector.onload = function(e){

        const img = new Image();

        img.onload = function(){

            let ancho = img.width;
            let alto = img.height;

            if(ancho > 800){

                alto *= 800/ancho;

                ancho = 800;

            }

            const canvas = document.createElement("canvas");

            canvas.width = ancho;
            canvas.height = alto;

            const ctx = canvas.getContext("2d");

            ctx.drawImage(img,0,0,ancho,alto);

            const vista = canvas.toDataURL("image/jpeg",0.8);
contenidoDrop.innerHTML = `


    <button type="button" id="quitarImagen" class="btn-quitar-imagen">
        ✕
    </button>

    <img src="${vista}" class="imagen-drop">

    <div class="overlay-drop">

        ✅ Imagen seleccionada

        <br>

        <small>Haz clic para cambiarla</small>

    </div>

`;
document.getElementById("quitarImagen").addEventListener("click", (e) => {

    e.stopPropagation();

    imagen.value = "";
    imagenComprimida = null;

    dropZone.classList.remove("con-imagen");

    contenidoDrop.innerHTML = `

        <span class="icono">📷</span>

        <h3>Arrastra una imagen aquí</h3>

        <p>o haz clic para seleccionarla</p>

        <small>JPG · PNG · WEBP</small>

    `;

});

            dropZone.classList.add("con-imagen");
            btnQuitarImagen.style.display = "inline-flex";
            canvas.toBlob(blob=>{

                imagenComprimida = new File(

                    [blob],

                    "imagen.jpg",

                    {

                        type:"image/jpeg"

                    }

                );

            },"image/jpeg",0.8);

        }

        img.src = e.target.result;

    }

    lector.readAsDataURL(archivo);

}

//==================================================
//              EVENTOS IMAGEN
//==================================================

imagen.addEventListener("change",()=>{

    procesarImagen(imagen.files[0]);

});

["dragenter","dragover"].forEach(evento=>{

    dropZone.addEventListener(evento,e=>{

        e.preventDefault();

        dropZone.classList.add("drag");

    });

});

["dragleave","drop"].forEach(evento=>{

    dropZone.addEventListener(evento,e=>{

        e.preventDefault();

        dropZone.classList.remove("drag");

    });

});

dropZone.addEventListener("drop",e=>{

    e.preventDefault();

    const archivos = e.dataTransfer.files;

    if(!archivos.length){

        return;

    }

    imagen.files = archivos;

    procesarImagen(archivos[0]);

});
//==================================================
//              PANTALLA DE CARGA
//==================================================

let intervaloMensajes = null;
let intervaloBarra = null;

function mostrarCarga() {

    salida.innerHTML = `

<div class="pantalla-carga">

    <div class="robot">🤖</div>

    <h2>YumiAI está pensando...</h2>

    <p id="estadoIA">🍝 Generando la mejor receta...</p>

    <div class="barra">
        <div class="barra-progreso" id="barraProgreso"></div>
    </div>

    <div class="pasos">

        <div class="paso activo" id="paso1">
            Analizando imagen
        </div>

        <div class="paso" id="paso2">
            Detectando ingredientes
        </div>

        <div class="paso" id="paso3">
            Generando receta
        </div>

    </div>

</div>

    `;

    iniciarAnimacionCarga();

}

function iniciarAnimacionCarga() {

    const estado = document.getElementById("estadoIA");
    const barra = document.getElementById("barraProgreso");

    const pasos = [

        document.getElementById("paso1"),
        document.getElementById("paso2"),
        document.getElementById("paso3")

    ];

    let indiceMensaje = 0;
    let progreso = 0;

    estado.textContent = mensajesIA[0];

    intervaloMensajes = setInterval(() => {

        indiceMensaje++;

        if (indiceMensaje >= mensajesIA.length) {

            indiceMensaje = mensajesIA.length - 1;

        }

        estado.textContent = mensajesIA[indiceMensaje];

    }, 2200);

    intervaloBarra = setInterval(() => {

        progreso += Math.random() * 8 + 2;

        if (progreso > 92) {

            progreso = 92;

        }

        barra.style.width = progreso + "%";

        if (progreso > 20) {

            pasos[0].classList.add("completado");
            pasos[1].classList.add("activo");

        }

        if (progreso > 55) {

            pasos[1].classList.remove("activo");
            pasos[1].classList.add("completado");
            pasos[2].classList.add("activo");

        }

    }, 350);

}

function finalizarCarga() {
    
    

    clearInterval(intervaloMensajes);
    clearInterval(intervaloBarra);

    const barra = document.getElementById("barraProgreso");

    if (barra) {

        barra.style.width = "100%";

    }

}


function mostrarError(error) {

    finalizarCarga();

    salida.innerHTML = `

        <div class="resultado-vacio">

            <h3>

                ❌ Ocurrió un error

            </h3>

            <p>

                ${error}

            </p>

        </div>

    `;

}

//==================================================
//              RENDER RECETA
//==================================================

function mostrarReceta(texto){

    finalizarCarga();

    let receta = texto;

    receta = receta.replace(/^# (.*)$/gm,"<h2>$1</h2>");

    receta = receta.replace(/^## (.*)$/gm,"<h3>$1</h3>");

    receta = receta.replace(/\*\*(.*?)\*\*/g,"<strong>$1</strong>");

    receta = receta.replace(/^- (.*)$/gm,"<li>$1</li>");

    receta = receta.replace(/(<li>.*<\/li>)/gs,"<ul>$1</ul>");

    receta = receta.replace(/\n\n/g,"<br><br>");

    receta = receta.replace(/\n/g,"<br>");

    salida.innerHTML = `

        <div class="resultado-receta">

            ${receta}

            <div class="acciones-receta">

                <button
                    id="guardarReceta"
                    class="btn-guardar">

                    💾 Guardar receta

                </button>

            </div>

        </div>

    `;

    document
        .getElementById("guardarReceta")
        .addEventListener("click",guardarReceta);

}
async function escribirAnimado(html){

    salida.innerHTML = `
        <div class="resultado-receta">

            <div id="textoAnimado"></div>

            <div class="acciones-receta">

                <button
                    id="guardarReceta"
                    class="btn-guardar">

                    💾 Guardar receta

                </button>

            </div>

        </div>
    `;

    const destino = document.getElementById("textoAnimado");

    let i = 0;

    while(i <= html.length){

        destino.innerHTML = html.substring(0,i);

        await new Promise(r=>setTimeout(r,5));

        i++;

    }

    document
        .getElementById("guardarReceta")
        .addEventListener("click",guardarReceta);

}
//==================================================
//              ENVÍO DEL FORMULARIO
//==================================================

formulario.addEventListener("submit", async function(e){

    e.preventDefault();

    mostrarCarga();

    const datos = new FormData(formulario);

    if(imagenComprimida){

        datos.set("imagen", imagenComprimida);

    }

    try{

        const respuesta = await fetch("consulta.php",{

            method:"POST",

            body:datos

        });

        if(!respuesta.ok){

            throw new Error("No se pudo conectar con el servidor.");

        }

const datosRespuesta = await respuesta.json();

if(datosRespuesta.estado !== "ok"){

    throw new Error(datosRespuesta.mensaje || "La IA devolvió un error.");

}

mostrarReceta(datosRespuesta.respuesta);

    }

    catch(error){

        console.error(error);

        mostrarError(error.message);

    }

});

//==================================================
//          LIMPIAR FORMULARIO
//==================================================

function limpiarFormulario(){

    formulario.reset();

    imagenComprimida = null;
    btnQuitarImagen.style.display = "none";

    dropZone.classList.remove("con-imagen");

    contenidoDrop.innerHTML = `

        <div class="icono-drop">

            📷

        </div>

        <h3>

            Arrastra una imagen

        </h3>

        <p>

            o haz clic para seleccionarla

        </p>

    `;

}

//==================================================
//          GUARDAR RECETA
//==================================================

async function guardarReceta(){

    const receta = salida.innerText.trim();

    if(!receta){

        mostrarToast("No hay ninguna receta para guardar.");

        return;

    }

    const lineas = receta.split("\n");

    let titulo = "";

    for(const linea of lineas){

        const texto = linea.trim();

        if(
            texto !== "" &&
            !texto.startsWith("TITULO:")
        ){

            titulo = texto;

            break;

        }

    }

    try{

        const respuesta = await fetch("guardar_receta.php",{

            method:"POST",

            headers:{

                "Content-Type":"application/x-www-form-urlencoded"

            },

            body:
                "titulo="+encodeURIComponent(titulo)+
                "&receta="+encodeURIComponent(receta)

        });

        const resultado = await respuesta.json();

        mostrarToast(resultado.mensaje);

    }

    catch(error){

        console.error(error);

        mostrarToast("No se pudo guardar la receta.");

    }

}

//==================================================
//          BOTÓN GUARDAR
//==================================================

const botonGuardar = document.getElementById("guardarReceta");

if(botonGuardar){

    botonGuardar.addEventListener("click",guardarReceta);

}
//==================================================
//          UTILIDADES
//==================================================

let procesando = false;

function bloquearFormulario(){

    procesando = true;

    const boton = formulario.querySelector('button[type="submit"]');

    if(boton){

        boton.disabled = true;
        boton.dataset.texto = boton.innerHTML;
        boton.innerHTML = "🤖 Analizando...";

    }

}

function desbloquearFormulario(){

    procesando = false;

    const boton = formulario.querySelector('button[type="submit"]');

    if(boton){

        boton.disabled = false;

        if(boton.dataset.texto){

            boton.innerHTML = boton.dataset.texto;

        }

    }

}

function animarResultado(){

    const tarjeta = salida.firstElementChild;

    if(!tarjeta){

        return;

    }

    tarjeta.style.opacity = "0";
    tarjeta.style.transform = "translateY(20px)";

    requestAnimationFrame(()=>{

        tarjeta.style.transition = ".45s ease";
        tarjeta.style.opacity = "1";
        tarjeta.style.transform = "translateY(0)";

    });

}

//==================================================
//          MEJORAR FUNCIONES EXISTENTES
//==================================================

// Guarda las funciones originales
const _mostrarCarga = mostrarCarga;
const _mostrarReceta = mostrarReceta;
const _mostrarError = mostrarError;

// Sobrescribir mostrarCarga
mostrarCarga = function(){

    bloquearFormulario();

    _mostrarCarga();

};

// Sobrescribir mostrarReceta
mostrarReceta = function(texto){

    desbloquearFormulario();

    _mostrarReceta(texto);

    animarResultado();

};

// Sobrescribir mostrarError
mostrarError = function(error){

    desbloquearFormulario();

    _mostrarError(error);

};

//==================================================
//          EVITAR DOBLES ENVÍOS
//==================================================

formulario.addEventListener("submit",function(e){

    if(procesando){

        e.preventDefault();

        mostrarToast("YumiAI todavía está procesando tu solicitud.");

    }

},true);

//==================================================
//          ATAJOS
//==================================================

document.addEventListener("keydown",function(e){

    if(e.key==="Escape"){

        limpiarFormulario();

    }

});

//==================================================
//          INICIALIZACIÓN
//==================================================

window.addEventListener("load",()=>{

    console.log("%cYumiAI 2.0","color:#22c55e;font-size:18px;font-weight:bold;");

    console.log("Script cargado correctamente.");

});
btnQuitarImagen.addEventListener("click", () => {

    imagen.value = "";

    imagenComprimida = null;

    dropZone.classList.remove("con-imagen");

    btnQuitarImagen.style.display = "none";

    contenidoDrop.innerHTML = `

        <span class="icono">
            📷
        </span>

        <h3>
            Arrastra una imagen aquí
        </h3>

        <p>
            o haz clic para seleccionarla
        </p>

        <small>
            JPG · PNG · WEBP
        </small>

    `;

});