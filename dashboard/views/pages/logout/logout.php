<?php

/*=============================================
Eliminar la sesión del administrador
=============================================*/

destroyAdminSession();

/*=============================================
Eliminar el token del navegador y volver al login
=============================================*/

echo '<script>

    localStorage.removeItem("tokenAdmin");
    window.location = "/";

</script>';

exit;