/*=============================================
Paginación
=============================================*/

function initPagination() {
  var totalPages = Number($("#pagination").attr("totalPages")) || 0;

  /*=============================================
  Evitar inicializar la paginación sin registros
  =============================================*/

  if (totalPages <= 0) {
    return;
  }

  var defaultOpts = {
    totalPages: totalPages,
    first: '<i class="fas fa-angle-double-left"></i>',
    last: '<i class="fas fa-angle-double-right"></i>',
    prev: '<i class="fas fa-angle-left"></i>',
    next: '<i class="fas fa-angle-right"></i>',
    onPageClick: function (event, page) {
      if (page == 1) {
        $(".page-item.first").css({ color: "#fff !important" });
        $(".page-item.prev").css({ color: "#fff !important" });
      }

      if (page == totalPages) {
        $(".page-item.next").css({ color: "#aaa !important" });
        $(".page-item.last").css({ color: "#aaa !important" });
      }
    },
  };

  $("#pagination")
    .twbsPagination(defaultOpts)
    .on("page", function (event, page) {
      var contentModule = $("#contentModule").val();
      var orderBy = $("#orderByTable").val();
      var orderMode = $("#orderModeTable").val();
      var limit = $("#limitTable").val();
      var page = page;
      var filter = "pagination";
      var search = $("#searchTable").val();
      var between1 = $("#between1").val();
      var between2 = $("#between2").val();

      loadAjaxTable(
        contentModule,
        orderBy,
        orderMode,
        limit,
        page,
        filter,
        search,
        between1,
        between2,
      );
    });
}

initPagination();

/*=============================================
Cambio de límite de registros
=============================================*/

$(document).on("change", ".changeLimit", function () {
  var contentModule = $("#contentModule").val();
  var orderBy = $("#orderByTable").val();
  var orderMode = $("#orderModeTable").val();
  var limit = $(this).val();
  var page = 1;
  var filter = "limit";
  var search = $("#searchTable").val();
  var between1 = $("#between1").val();
  var between2 = $("#between2").val();

  /*=============================================
	Actualizamos el límite en el input oculto
	=============================================*/

  $("#limitTable").val(limit);

  loadAjaxTable(
    contentModule,
    orderBy,
    orderMode,
    limit,
    page,
    filter,
    search,
    between1,
    between2,
  );
});

/*=============================================
Cambio de órden de registros
=============================================*/

$(document).on("click", ".orderFilter", function () {
  var contentModule = $("#contentModule").val();
  var orderBy = $(this).attr("orderBy");
  var orderMode = $(this).attr("orderMode");
  var limit = $("#limitTable").val();
  var page = 1;
  var filter = "order";
  var search = $("#searchTable").val();
  var between1 = $("#between1").val();
  var between2 = $("#between2").val();

  /*=============================================
	Actualizamos el orderBy y el orderMode en el input oculto
	=============================================*/

  $("#orderByTable").val(orderBy);
  $("#orderModeTable").val(orderMode);

  /*=============================================
	Cambiar dirección de flecha
	=============================================*/

  if (orderMode == "ASC") {
    $(this).attr("orderMode", "DESC");
    $(this).removeClass("bi-arrow-down-short");
    $(this).addClass("bi-arrow-up-short");
  } else {
    $(this).attr("orderMode", "ASC");
    $(this).addClass("bi-arrow-down-short");
    $(this).removeClass("bi-arrow-up-short");
  }

  loadAjaxTable(
    contentModule,
    orderBy,
    orderMode,
    limit,
    page,
    filter,
    search,
    between1,
    between2,
  );
});

/*=============================================
Búsqueda de registros
=============================================*/

$(document).on("keyup", "#searchItem", function () {
  var contentModule = $("#contentModule").val();
  var orderBy = $("#orderByTable").val();
  var orderMode = $("#orderModeTable").val();
  var limit = $("#limitTable").val();
  var page = 1;
  var filter = "search";
  var search = $(this).val();
  var between1 = $("#between1").val();
  var between2 = $("#between2").val();

  /*=============================================
	Actualizamos la búsqueda en el input oculto
	=============================================*/

  $("#searchTable").val(search);

  loadAjaxTable(
    contentModule,
    orderBy,
    orderMode,
    limit,
    page,
    filter,
    search,
    between1,
    between2,
  );
});

/*=============================================
Filtrar registros por columna configurada
=============================================*/

$(document).on("change", "#columnFilter", function () {
  var contentModule = $("#contentModule").val();
  var orderBy = $("#orderByTable").val();
  var orderMode = $("#orderModeTable").val();
  var limit = $("#limitTable").val();
  var page = 1;
  var filter = "columnFilter";
  var search = $("#searchTable").val();
  var between1 = $("#between1").val();
  var between2 = $("#between2").val();

  loadAjaxTable(
    contentModule,
    orderBy,
    orderMode,
    limit,
    page,
    filter,
    search,
    between1,
    between2,
  );
});

/*=============================================
Detectar columnas de tipo fecha del módulo tabla
=============================================*/

var dateFilterColumns = [];
var appliedDateFilterColumn = $("#savedDateFilterColumn").val() || "";

if ($("#contentModule").length) {
  var dateFilterModule = JSON.parse($("#contentModule").val());

  dateFilterColumns = (dateFilterModule.columns || []).filter(
    function (column) {
      return column.type_column === "date";
    },
  );
}

/*=============================================
Filtrar por fechas
=============================================*/

$("#daterange-btn").daterangepicker({
  showDropdowns: true,
  locale: {
    format: "DD-MM-YYYY",
    separator: " - ",
    applyLabel: "Aplicar",
    cancelLabel: "Cancelar",
    fromLabel: "Desde",
    toLabel: "Hasta",
    customRangeLabel: "Rango Personalizado",
    daysOfWeek: ["Do", "Lu", "Ma", "Mi", "Ju", "Vi", "Sa"],
    monthNames: [
      "Enero",
      "Febrero",
      "Marzo",
      "Abril",
      "Mayo",
      "Junio",
      "Julio",
      "Agosto",
      "Septiembre",
      "Octubre",
      "Noviembre",
      "Diciembre",
    ],
    firstDay: 1,
  },

  ranges: {
    "Todas las fechas": [
      moment("1970-01-01", "YYYY-MM-DD"),
      moment("9999-12-31", "YYYY-MM-DD"),
    ],
    Hoy: [moment(), moment()],
    Ayer: [moment().subtract(1, "days"), moment().subtract(1, "days")],
    "Últimos 7 días": [moment().subtract(6, "days"), moment()],
    "Últimos 30 días": [moment().subtract(29, "days"), moment()],
    "Este Mes": [moment().startOf("month"), moment().endOf("month")],
    "Último Mes": [
      moment().subtract(1, "month").startOf("month"),
      moment().subtract(1, "month").endOf("month"),
    ],
    "Este Año": [moment().startOf("year"), moment().endOf("year")],
    "Último Año": [
      moment().subtract(1, "year").startOf("year"),
      moment().subtract(1, "year").endOf("year"),
    ],
  },
  startDate: moment($("#between1").val()),
  endDate: moment($("#between2").val()),
});

/*=============================================
Aplicar filtro de fechas
=============================================*/

$("#daterange-btn").on("apply.daterangepicker", function (ev, picker) {
  var start = picker.startDate;
  var end = picker.endDate;

  /*=============================================
  Guardar columna de fecha aplicada
  =============================================*/

  appliedDateFilterColumn = $("#dateFilterColumn").val() || "";

  var contentModule = $("#contentModule").val();
  var orderBy = $("#orderByTable").val();
  var orderMode = $("#orderModeTable").val();
  var limit = $("#limitTable").val();
  var page = 1;
  var filter = "range";
  var search = $("#searchTable").val();
  var between1 = start.format("YYYY-MM-DD");
  var between2 = end.format("YYYY-MM-DD");

  /*=============================================
    Actualizando el selector de fechas
    =============================================*/

  if (between1 === "1970-01-01" && between2 === "9999-12-31") {
    $("#dateRangeText").hide();
    $("#allDatesText").show();
  } else {
    $("#dateRangeText").show();
    $("#allDatesText").hide();

    $("#startDate").html(start.format("DD-MM-YYYY"));
    $("#endDate").html(end.format("DD-MM-YYYY"));
  }

  /*=============================================
		Actualizando las fechas de los input ocultos
		=============================================*/

  $("#between1").val(between1);
  $("#between2").val(between2);

  loadAjaxTable(
    contentModule,
    orderBy,
    orderMode,
    limit,
    page,
    filter,
    search,
    between1,
    between2,
  );
});

/*=============================================
Agregar selector de columna para filtrar por fecha
=============================================*/

if (dateFilterColumns.length > 0) {
  var dateRangePicker = $("#daterange-btn").data("daterangepicker");

  if (dateRangePicker) {
    var dateFilterPanel = $(`
      <div class="border-top p-2" style="clear:both;">

        <label for="dateFilterColumn" class="small mb-1">
          Filtrar por fecha
        </label>

        <select id="dateFilterColumn"
                class="form-select form-select-sm rounded">

          <option value="">
            Fecha de creación
          </option>

        </select>

      </div>
    `);

    dateFilterColumns.forEach(function (column) {
      dateFilterPanel
        .find("#dateFilterColumn")
        .append(
          $("<option>").val(column.title_column).text(column.alias_column),
        );
    });

    dateRangePicker.container.append(dateFilterPanel);
  }
}

/*=============================================
Restaurar filtro de fechas aplicado
=============================================*/

$("#daterange-btn").on("show.daterangepicker", function (ev, picker) {
  $("#dateFilterColumn").val(appliedDateFilterColumn);

  picker.setStartDate(moment($("#between1").val()));
  picker.setEndDate(moment($("#between2").val()));

  picker.updateView();

  /*=============================================
  Situar los calendarios en el mes actual
  =============================================*/

  if (
    $("#between1").val() === "1970-01-01" &&
    $("#between2").val() === "9999-12-31"
  ) {
    picker.leftCalendar.month = moment().startOf("month");
    picker.rightCalendar.month = moment().add(1, "month").startOf("month");

    picker.updateCalendars();
  }
});

/*=============================================
Cargar tabla con Ajax
=============================================*/

function loadAjaxTable(
  contentModule,
  orderBy,
  orderMode,
  limit,
  page,
  filter,
  search,
  between1,
  between2,
) {
  var showLoading = filter != "search";

  if (showLoading) {
    fncSweetAlert("loading", "Cargando información...", "");
  }

  var data = new FormData();
  data.append("contentModule", contentModule);
  data.append("orderBy", orderBy);
  data.append("orderMode", orderMode);
  data.append("limit", limit);
  data.append("page", page);
  data.append("rolAdmin", $("#rolAdmin").val());
  data.append("search", search);
  data.append("between1", between1);
  data.append("between2", between2);

  /*=============================================
  Enviar valor del filtro configurado en el módulo tabla
  =============================================*/

  data.append("columnFilterValue", $("#columnFilter").val() || "");

  /*=============================================
  Enviar columna aplicada para el filtro de fechas
  =============================================*/

  data.append("dateFilterColumn", appliedDateFilterColumn);

  /*=============================================
  Indicar si debemos guardar el filtro de fechas
  =============================================*/

  data.append("saveDateFilter", filter === "range" ? "1" : "0");

  /*=============================================
  Indicar si debemos guardar el filtro por columna
  =============================================*/

  data.append("saveColumnFilter", filter === "columnFilter" ? "1" : "0");

  $.ajax({
    url: "/ajax/dynamic-tables.ajax.php",
    method: "POST",
    data: data,
    contentType: false,
    cache: false,
    processData: false,
    success: function (response) {
      if (showLoading) {
        fncSweetAlert("close", "", "");
      }

      /*=============================================
			Limpiar la selección de items
			=============================================*/

      $("#checkItems").val("");
      $(".checkAllItems").attr("mode", "false");

      if (JSON.parse(response).HTMLTable != "") {
        /*=============================================
				Aparecer filtros y paginación
				=============================================*/

        $(".blockFooter").show();

        /*=============================================
				Actualizamos la tabla
				=============================================*/

        $("#loadTable").html(JSON.parse(response).HTMLTable);

        if (
          filter == "limit" ||
          filter == "order" ||
          filter == "search" ||
          filter == "range" ||
          filter == "columnFilter"
        ) {
          /*=============================================
					Actualizamos la paginación
					=============================================*/

          $("#cont-pagination").html(`

						<ul id="pagination" 
						class="pagination pagination-sm rounded" 
						totalPages="${JSON.parse(response).totalPages}">
			        	</ul>

					`);

          initPagination();
        }

        /*=============================================
				Actualizamos los registros
				=============================================*/

        $("#startItems").html((page - 1) * limit + 1);

        if (
          Number($("#startItems").html()) - 1 + Number(limit) >
          JSON.parse(response).totalData
        ) {
          $("#endItems").html(JSON.parse(response).totalData);
        } else {
          $("#endItems").html(
            Number($("#startItems").html()) - 1 + Number(limit),
          );
        }

        $("#totalItems").html(JSON.parse(response).totalData);
      } else {
        /*=============================================
				Actualizamos la tabla
				=============================================*/

        $("#loadTable").html(`

					<tr>
						<td colspan="${$("thead th").length}" class="text-center py-3">No hay registros disponibles</td>
					</tr>

				 `);

        /*=============================================
				Esconder filtros y paginación
				=============================================*/

        $(".blockFooter").hide();
      }
    },

    /*=============================================
    Controlar errores en la carga de registros
    =============================================*/

    error: function () {
      if (showLoading) {
        fncSweetAlert("close", "", "");
      }

      fncSweetAlert(
        "error",
        "No se han podido cargar los registros. Inténtalo de nuevo.",
        "",
      );
    },
  });
}

/*=============================================
Seleccionar Item Individual
=============================================*/

$(document).on("change", ".checkItem", function () {
  var idItem = $(this).attr("idItem");

  if ($("#checkItems").val() == "") {
    var checkItems = [];
  } else {
    var checkItems = $("#checkItems").val().split(",");
  }

  var typeCheck = $(this).prop("checked");

  if (typeCheck) {
    checkItems.push(idItem);
  } else {
    checkItems.forEach((e, i) => {
      if (e == idItem) {
        checkItems.splice(i, 1);
      }
    });
  }

  $("#checkItems").val(checkItems.toString());
});

/*=============================================
Seleccionar masiva de items
=============================================*/

$(document).on("click", ".checkAllItems", function () {
  var mode = $(this).attr("mode");
  var checkItem = $(".checkItem");
  var formCheck = $(".formCheck");

  if ($("#checkItems").val() == "") {
    var checkItems = [];
  } else {
    var checkItems = $("#checkItems").val().split(",");
  }

  if (mode == "false") {
    $(this).attr("mode", "true");

    checkItem.each((i) => {
      if (!$(checkItem[i]).prop("checked")) {
        $(checkItem[i]).attr("checked", true);

        checkItems.push($(checkItem[i]).attr("idItem"));

        $("#checkItems").val(checkItems.toString());
      }
    });
  } else {
    $(this).attr("mode", "false");

    checkItem.each((i) => {
      var idItem = $(checkItem[i]).attr("idItem");

      $(checkItem[i]).remove();

      $(formCheck[i]).html(
        `<input class="form-check-input checkItem" type="checkbox" idItem="${idItem}">`,
      );

      $(checkItem[i]).attr("checked", false);

      checkItems.forEach((e, f) => {
        if (e == idItem) {
          checkItems.splice(f, 1);
        }
      });

      $("#checkItems").val(checkItems.toString());
    });
  }
});

/*=============================================
Eliminar Item Individual
=============================================*/

$(document).on("click", ".deleteItem", function () {
  var idItem = $(this).attr("idItem");
  var table = $(this).attr("table");
  var suffix = $(this).attr("suffix");

  fncSweetAlert("confirm", "¿Está seguro de borrar este registro?", "").then(
    (resp) => {
      if (resp) {
        fncMatPreloader("on");
        fncSweetAlert("loading", "Eliminando registro...", "");

        var data = new FormData();
        data.append("idItemDelete", idItem);
        data.append("tableDelete", table);
        data.append("suffixDelete", suffix);
        data.append("token", localStorage.getItem("tokenAdmin"));

        $.ajax({
          url: "/ajax/dynamic-tables.ajax.php",
          method: "POST",
          data: data,
          contentType: false,
          cache: false,
          processData: false,
          success: function (response) {
            if (response == 200) {
              fncMatPreloader("off");
              fncSweetAlert(
                "success",
                "El registro ha sido eliminado con éxito",
                setTimeout(() => location.reload(), 1250),
              );
            }
          },
        });
      }
    },
  );
});

/*=============================================
Eliminar items de forma masiva
=============================================*/

$(document).on("click", ".deleteAllItems", function () {
  var idItems = $("#checkItems").val();

  if (idItems == "") {
    fncToastr("error", "No hay ningún registro seleccionado");
    return;
  }

  var table = $("#checkItems").attr("table");
  var suffix = $("#checkItems").attr("suffix");

  fncSweetAlert("confirm", "¿Está seguro de borrar estos registros?", "").then(
    (resp) => {
      if (resp) {
        fncMatPreloader("on");
        fncSweetAlert("loading", "Eliminando registros...", "");

        var data = new FormData();
        data.append("idItemDelete", idItems);
        data.append("tableDelete", table);
        data.append("suffixDelete", suffix);
        data.append("token", localStorage.getItem("tokenAdmin"));

        $.ajax({
          url: "/ajax/dynamic-tables.ajax.php",
          method: "POST",
          data: data,
          contentType: false,
          cache: false,
          processData: false,
          success: function (response) {
            if (response == 200) {
              fncMatPreloader("off");
              fncSweetAlert(
                "success",
                "Los registros han sido eliminados con éxito",
                setTimeout(() => location.reload(), 1250),
              );
            }
          },
        });
      }
    },
  );
});

/*=============================================
Cambiar estado de un registro boolean
=============================================*/

$(document).on("click", ".changeBoolean", function () {
  var bool = $(this).prop("checked");

  if (!bool) {
    $(this).parent().find(".form-check-label").html("OFF");
  } else {
    $(this).parent().find(".form-check-label").html("ON");
  }

  var idItem = $(this).attr("idItem");
  var table = $(this).attr("table");
  var suffix = $(this).attr("suffix");
  var column = $(this).attr("column");

  var data = new FormData();
  data.append("boolChange", bool);
  data.append("idItemChange", idItem);
  data.append("tableChange", table);
  data.append("suffixChange", suffix);
  data.append("columnChange", column);
  data.append("token", localStorage.getItem("tokenAdmin"));

  $.ajax({
    url: "/ajax/dynamic-tables.ajax.php",
    method: "POST",
    data: data,
    contentType: false,
    cache: false,
    processData: false,
    success: function (response) {
      if (response == 200) {
        fncToastr("success", "El registro ha sido actualizado con éxito");
      }
    },
  });
});

/*=============================================
Cambiar estado boleano masivo
=============================================*/

$(document).on("click", ".myBooleans", function () {
  var idItems = $("#checkItems").val();

  if (idItems == "") {
    fncToastr("error", "No hay ningún registro seleccionado");
    return;
  }

  var table = $("#checkItems").attr("table");
  var suffix = $("#checkItems").attr("suffix");
  var column = $(this).attr("column");

  $("#myBooleans").modal("show");

  $("#myBooleans").on("shown.bs.modal", function () {
    $(document).on("click", ".changeBooleans", function () {
      var bool = $("#valueBoolean").val();

      fncMatPreloader("on");
      fncSweetAlert("loading", "Cambiando registros...", "");

      var data = new FormData();
      data.append("boolChange", bool);
      data.append("idItemChange", idItems);
      data.append("tableChange", table);
      data.append("suffixChange", suffix);
      data.append("columnChange", column);
      data.append("token", localStorage.getItem("tokenAdmin"));

      $.ajax({
        url: "/ajax/dynamic-tables.ajax.php",
        method: "POST",
        data: data,
        contentType: false,
        cache: false,
        processData: false,
        success: function (response) {
          if (response == 200) {
            fncSweetAlert(
              "success",
              "los registros han sido actualizado con éxito",
              setTimeout(() => location.reload(), 1250),
            );
          }
        },
      });
    });
  });
});

/*=============================================
Cambiar selección masiva
=============================================*/

$(document).on("click", ".mySelects", function () {
  var idItems = $("#checkItems").val();

  if (idItems == "") {
    fncToastr("error", "No hay ningún registro seleccionado");
    return;
  }

  var table = $("#checkItems").attr("table");
  var suffix = $("#checkItems").attr("suffix");
  var column = $(this).attr("column");
  var matrix = $(this).attr("matrix").split(",");

  $("#mySelects").modal("show");

  $("#mySelects").on("shown.bs.modal", function () {
    matrix.forEach((e, i) => {
      $("#valueSelect").append(`<option value="${e}">${e}</option>`);
    });

    $(document).on("click", ".changeSelects", function () {
      var select = $("#valueSelect").val();

      fncMatPreloader("on");
      fncSweetAlert("loading", "Cambiando registros...", "");

      var data = new FormData();
      data.append("itemSelect", select);
      data.append("idItemSelect", idItems);
      data.append("tableSelect", table);
      data.append("suffixSelect", suffix);
      data.append("columnSelect", column);
      data.append("token", localStorage.getItem("tokenAdmin"));

      $.ajax({
        url: "/ajax/dynamic-tables.ajax.php",
        method: "POST",
        data: data,
        contentType: false,
        cache: false,
        processData: false,
        success: function (response) {
          if (response == 200) {
            fncSweetAlert(
              "success",
              "los registros han sido actualizado con éxito",
              setTimeout(() => location.reload(), 1250),
            );
          }
        },
      });
    });
  });
});

/*=============================================
Cambiar el orden de un registro
=============================================*/

$(document).on("change", ".changeOrder", function () {
  var num = $(this).val();
  var idItem = $(this).attr("idItem");
  var table = $(this).attr("table");
  var suffix = $(this).attr("suffix");
  var column = $(this).attr("column");

  var data = new FormData();
  data.append("numOrder", num);
  data.append("idItemOrder", idItem);
  data.append("tableOrder", table);
  data.append("suffixOrder", suffix);
  data.append("columnOrder", column);
  data.append("token", localStorage.getItem("tokenAdmin"));

  $.ajax({
    url: "/ajax/dynamic-tables.ajax.php",
    method: "POST",
    data: data,
    contentType: false,
    cache: false,
    processData: false,
    success: function (response) {
      if (response == 200) {
        fncToastr("success", "El registro ha sido actualizado con éxito");
      }
    },
  });
});

/*=============================================
Abrir ventana modal para subir excel
=============================================*/

$(document).on("click", ".modalExcel", function () {
  $("#myExcel").modal("show");
  var titleTable = $(this).attr("titleTable");

  $("#myExcel").on("shown.bs.modal", function () {
    $("#titleTable").val(titleTable);
  });
});
