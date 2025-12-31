<!DOCTYPE html>
<html lang="es">
<style>
#mobileMenuToggler {
    border: none;
    background: transparent;
    font-size: 1.5rem;
    color: #495057; /* Color que contraste con tu navbar */
    padding: 0.5rem;
    margin-right: 1rem;
    cursor: pointer;
    display: none; /* Oculto por defecto */
}

@media (max-width: 767px) {
    #mobileMenuToggler {
        display: block; /* Visible solo en móviles */
    }
}
</style>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <title>Panel de Administración</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/admin-lte@3.1.0/dist/css/adminlte.min.css" rel="stylesheet"> <!-- Si lo deseas usar -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.ckeditor.com/ckeditor5/36.0.1/classic/ckeditor.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">
   
        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand navbar-white navbar-light">
            <button class="navbar-toggler d-lg-none" type="button" id="mobileMenuToggler">
            <i class="fas fa-bars"></i>
        </button>
    
            <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        Cerrar sesión
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                </li>
            </ul>
        </nav>
    
            
        <!-- Main Sidebar Container -->
        <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <div class="d-flex justify-content-end d-lg-none p-2">
            <button class="btn btn-sm text-white" id="closeSidebar" 
                    style="background: transparent; border: none; font-size: 1.25rem;">
                <i class="fas fa-times"></i>
            </button>
        </div>
    
            <a href="{{ route('home') }}" class="brand-link">
                <span class="brand-text font-weight-light">Admin Panel</span>
            </a>

            <div class="sidebar">
                <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                    <div class="image">
                        <!-- <img src="" class="img-circle elevation-2" alt="User Image"> -->
                    </div>
                    <div class="info">
                        <a href="{{ route('home') }}" class="d-block">Bienvenido</a>
                    </div>
                </div>

                <!-- Sidebar Menu -->
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                        
                      @if(auth()->user()->hasRole('administrador'))
                        <li class="nav-item">
                            <a href="{{ route('user.index') }}" class="nav-link">
                                <i class="nav-icon fas fa-cogs"></i>
                                <p>Configuración</p>
                            </a>
                        </li>
                      @endif
                       
                        <li class="nav-item has-treeview">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-tools"></i> <!-- Icono de herramientas -->
                                <p>
                                    Mantenimiento
                                    <i class="right fas fa-angle-left"></i> <!-- Flecha indicadora -->
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                              @if(auth()->user()->hasRole('administrador'))
                                <li class="nav-item">
                                    <a href="{{ route('user.index') }}" class="nav-link">
                                        <i class="nav-icon fas fa-box"></i> <!-- Icono de productos -->
                                        <p>Usuarios</p>
                                    </a>
                                </li>
                              @endif
                                <li class="nav-item">
                                    <a href="{{ route('clients.index') }}" class="nav-link">
                                        <i class="nav-icon fas fa-box"></i> <!-- Icono de productos -->
                                        <p>Clientes</p>
                                    </a>
                                </li>
                            
                                <li class="nav-item">
                                    <a href="{{ route('products.index') }}" class="nav-link">
                                        <i class="nav-icon fas fa-box"></i> <!-- Icono de productos -->
                                        <p>Productos</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                      @if(auth()->user()->hasRole('administrador'))
                        <li class="nav-item">
                            <a href="{{ route('reports.financial') }}" class="nav-link">
                                <i class="nav-icon fas fa-cogs"></i>
                                <p>Reporte Financiero {{auth()->user()->rol }}</p>
                            </a>
                        </li>
                      @endif
                    </ul>
                </nav>
            </div>
        </aside>

        <!-- Content Wrapper -->
        <div class="content-wrapper">
            <div class="container-fluid">
                <!-- Aquí iría el contenido principal de cada página -->
                @yield('content')
            </div>
        </div>

        <!-- Main Footer -->
        <footer class="main-footer">
            <div class="float-right d-none d-sm-inline">
                Versión 1.0
            </div>
            <strong>Derechos de autor &copy; 2024 <a href="#">Mi Empresa</a>.</strong> Todos los derechos reservados.
        </footer>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.1.0/dist/js/adminlte.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    function registrarAsistencia() {
        const dni = document.getElementById('dni').value;
        fetch("{{ route('asistencias.registrar-desde-index') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ dni: dni })
        })
        .then(response => response.json())
        .then(data => {
            const toast = new bootstrap.Toast(document.getElementById('toastAsistencia'));
            const toastMessage = document.getElementById('toastMessage');
            
            toastMessage.textContent = data.message;
            document.getElementById('toastAsistencia').classList.add(data.success ? 'bg-success' : 'bg-danger');
            toast.show();

            if (data.success) {
                document.getElementById('dni').value = ''; // Limpiar campo
                setTimeout(() => bootstrap.Modal.getInstance(document.getElementById('modalRegistroAsistencia')).hide(), 1500);
            }
        });
    }

$('.edit-membership').click(function() {
        const membershipId = $(this).data('membership-id');
        const formAction = "{{ route('memberships.update', ':id') }}".replace(':id', membershipId);
        
        $('#editMembershipForm').attr('action', formAction);
        $('#edit_start_date').val($(this).data('start-date'));
        $('#edit_end_date').val($(this).data('end-date'));
        $('#edit_price').val($(this).data('price'));
        $('#edit_payment_type').val($(this).data('payment-type'));
        $('#edit_notes').val($(this).data('notes'));
        
        $('#editMembershipModal').modal('show');
    });

function mostrarAsistencia(dni) {
    // Genera la URL completa con el parámetro dinámico
    const url = "{{ route('asistencias.mostrar', ['dni' => '__DNI__']) }}".replace('__DNI__', dni);
    
    fetch(url, {
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        credentials: 'include' // Importante para autenticación
    })
    .then(response => {
        if (!response.ok) throw new Error('Error al cargar asistencias');
        return response.json();
    })
    .then(data => {
        const tabla = document.getElementById('tablaAsistencia');
        tabla.innerHTML = data.length ? 
            data.map(a => `<tr><td>${a.fecha}</td></tr>`).join('') : 
            '<tr><td>No hay registros</td></tr>';
        new bootstrap.Modal(document.getElementById('modalAsistencia')).show();
    })
    .catch(error => {
        console.error('Error:', error);
        alert(error.message);
    });
}
  $(document).ready(function() {

    



    // Si el mensaje de éxito está presente
    if($('#successMessage').length) {
      setTimeout(function() {
        $('#successMessage').fadeOut();
      }, 3000);  // El mensaje desaparece después de 3 segundos
    }

    // Si el mensaje de error está presente
    if($('#errorMessage').length) {
      setTimeout(function() {
        $('#errorMessage').fadeOut();
      }, 3000);  // El mensaje desaparece después de 3 segundos
    }
            
    $('#entidad_id').change(function() {
      var entidadId = $(this).val();
      $.get("{{ url('/get-sedes') }}/" + entidadId, function(data) {
        $('#sede_id').empty();
        $.each(data, function(index, sede) {
          $('#sede_id').append('<option value="' + sede.id + '">' + sede.name + '</option>');
        });
      }).fail(function(jqXHR, textStatus, errorThrown) {
        console.error('Error en la solicitud AJAX:', textStatus, errorThrown);
      });
    });
  });

 
  document.addEventListener('DOMContentLoaded', function() {
    
    const toggler = document.getElementById('mobileMenuToggler');
const closetoggler = document.getElementById('closeSidebar');
const body = document.body;
const overlay = document.createElement('div');
overlay.className = 'sidebar-overlay';
document.body.appendChild(overlay);

// Alternar menú (abrir/cerrar)
toggler.addEventListener('click', function(e) {
    e.stopPropagation();
    body.classList.toggle('sidebar-open');
});

// Cerrar menú (solo cerrar)
closetoggler.addEventListener('click', function(e) {
    e.stopPropagation();
    body.classList.remove('sidebar-open'); // Cambiado de toggle a remove
});

// Cerrar menú al hacer clic en el overlay
overlay.addEventListener('click', function() {
    body.classList.remove('sidebar-open');
});

// Cerrar menú al hacer clic en enlaces
// Ajustar al cambiar tamaño
window.addEventListener('resize', function() {
    if (window.innerWidth > 991) {
        body.classList.remove('sidebar-open');
    }
});
    // Elementos del formulario
    const movementType = document.getElementById('movementType');
    const paymentTypeField = document.getElementById('paymentTypeField');
    const productField = document.getElementById('productField');
    const quantityPriceFields = document.getElementById('quantityPriceFields');
    const descriptionField = document.getElementById('descriptionField');
    movementType.addEventListener('change', function() {
        if (this.value === 'purchase' || this.value === 'sale') {
            paymentTypeField.style.display = 'block';
            document.querySelector('[name="payment_type"]').required = true;
        } else {
            paymentTypeField.style.display = 'none';
            document.querySelector('[name="payment_type"]').required = false;
        }
    });
    // Función para mostrar/ocultar campos
    function toggleFields() {
        const type = movementType.value;
        
        // Resetear primero todos los campos
        productField.style.display = 'none';
        quantityPriceFields.style.display = 'none';
        descriptionField.style.display = 'none';
        
        // Quitar requeridos temporalmente
        document.querySelector('[name="product_id"]').required = false;
        document.querySelector('[name="quantity"]').required = false;
        document.querySelector('[name="description"]').required = false;
        
        if (type === 'purchase' || type === 'sale') {
            // Mostrar campos para compra/venta
            productField.style.display = 'block';
            quantityPriceFields.style.display = 'flex'; // Usamos flex para el row
            descriptionField.style.display = 'none';
            
            // Establecer requeridos
            document.querySelector('[name="product_id"]').required = true;
            document.querySelector('[name="quantity"]').required = true;
        } 
        else if (type === 'income' || type === 'expense') {
            // Mostrar campos para ingreso/gasto
            descriptionField.style.display = 'block';
            productField.style.display = 'none';
            quantityPriceFields.style.display = 'flex'; // Usamos flex para el row
            
            // Establecer requeridos
            document.querySelector('[name="description"]').required = true;
        }
    }

    // Inicializar y escuchar cambios
    if(movementType) {
        movementType.addEventListener('change', toggleFields);
        toggleFields(); // Ejecutar al cargar la página
    }
});

</script>
</body>
</html>
