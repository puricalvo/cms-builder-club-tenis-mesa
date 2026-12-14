/*=============================================
Controlar la finalización de la sesión en peticiones AJAX
=============================================*/

var adminSessionRedirecting = false;

$(document).ajaxError(function (event, xhr) {
  if (
    xhr.status === 401 &&
    xhr.responseJSON &&
    xhr.responseJSON.code === "ADMIN_SESSION_EXPIRED"
  ) {
    if (adminSessionRedirecting) {
      return;
    }

    adminSessionRedirecting = true;

    localStorage.removeItem("tokenAdmin");

    window.location.replace("/");
  }
});

/*=============================================
Interfaz Dashboard
=============================================*/

var menuToggle = document.getElementById("menu-toggle");
var sidebar = document.getElementById("sidebar-wrapper");
var menuText = $(".menu-text");
var btnPages = $(".btnPages");
var toogle = 0;

/*=============================================
Agrega un listener al botón para abrir/cerrar el menú
=============================================*/

menuToggle.addEventListener("click", function () {
  var isMobile = window.matchMedia("(max-width: 1199.98px)").matches;

  if (isMobile) {
    sidebar.classList.toggle("show");
  } else {
    if (toogle == 0) {
      toogle = 1;
      $(".sidebar-heading:first").css({ "min-width": "50px" });
    } else {
      toogle = 0;
      $(".sidebar-heading:first").css({ "min-width": "225px" });
    }

    sidebar.classList.toggle("collapsed");
    $(btnPages).toggle();
  }

  menuText.each((i) => {
    $(menuText[i]).css({ opacity: 0 });

    if (!sidebar.classList.contains("collapsed")) {
      $(menuText[i]).animate({ opacity: 1 }, 500);
    } else {
      $(menuText[i]).animate({ opacity: 0 }, 500);
    }
  });
});

/*=============================================
Cerrar el menú flotante desde la segunda hamburguesa
=============================================*/

var menuClose = document.getElementById("menu-close");

if (menuClose) {
  menuClose.addEventListener("click", function () {
    sidebar.classList.remove("show");
  });
}

/*=============================================
Cierra el menú flotante si haces clic en cualquier parte fuera del menú
=============================================*/

document.addEventListener("click", function (event) {
  var isClickInsideMenu =
    sidebar.contains(event.target) || menuToggle.contains(event.target);
  var isMobile = window.matchMedia("(max-width: 1199.98px)").matches;

  // Si haces clic fuera del menú y el menú está visible en móvil, lo cierra
  if (!isClickInsideMenu && sidebar.classList.contains("show") && isMobile) {
    sidebar.classList.remove("show");
  }
});

/*=============================================
Restablecer el menú al cambiar de modo de pantalla
=============================================*/

var menuMediaQuery = window.matchMedia("(max-width: 1199.98px)");

menuMediaQuery.addEventListener("change", function () {
  sidebar.classList.remove("collapsed", "show");

  toogle = 0;

  $(".sidebar-heading:first").css("min-width", "");

  menuText.stop(true, true).css("opacity", 1);

  btnPages.css("display", "");
});

/*=============================================
Hacer la tabla responsiva al cambio de ancho del navegador
=============================================*/

$(window).resize(function () {
  updateWidth();
});

function updateWidth() {
  var width = Number($(window).width()) - 100;

  if (width < 768 && $(".table-responsive").length) {
    var tableResponsive = $(".table-responsive");

    tableResponsive.each((i) => {
      $(tableResponsive[i]).css({ width: width + "px" });
    });
  } else {
    $(".table-responsive").css("width", "");
  }
}

updateWidth();

/*=============================================
Limpiar el campo de icono
=============================================*/

$(document).on("change", ".cleanIcon", function () {
  if ($(this).val().split('"').length > 0) {
    $(this).val($(this).val().split('"')[1]);
  } else {
    $(this).val($(this).val());
  }
});
