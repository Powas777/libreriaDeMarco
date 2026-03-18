@if(session('success'))
    <div id = "alert" class="alert alert-success alert-dismissible d-flex align-items-center fade show">
        <i class="fa-solid fa-circle-check"></i>
         <!--Obtener mensaje desde la sesión-->
        <strong class = "mx-2">Éxito</strong> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>

    <script>
        setTimeout(function(){
            //obtener el elemento por el id
            let alerta = document.getElementById("alert");

            if(alert){
                // quitar clase que permite ver alert
                alerta.classList.remove('show');
                //animación fade
                alert.classList.add('fade')
                setTimeout(() => alerta.remove(),500);
            }

        }, 3000); // desaparecer despues de 3 segundos
    </script>
@endif