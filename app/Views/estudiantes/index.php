<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $titulo ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="<?= base_url('css/styles.css') ?>" rel="stylesheet">
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar">
                <div class="logo">
                    <i class="fas fa-graduation-cap me-2"></i>
                    Sistema Estudiantes
                </div>
                <nav class="nav flex-column">
                    <a class="nav-link" href="<?= base_url() ?>">
                        <i class="fas fa-home me-2"></i>Inicio
                    </a>
                    <a class="nav-link active" href="<?= base_url('estudiantes') ?>">
                        <i class="fas fa-users me-2"></i>Estudiantes
                    </a>
                </nav>
            </div>
            <!-- Complementos -->
            <div class="col-md-9 col-lg-10 main-content">
                <!-- Botón Volver -->
                <div class="mb-4">
                    <a href="<?= base_url() ?>" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Volver al Inicio
                    </a>
                </div>

                <h1 class="text-center mb-4">
                    <i class="fas fa-users me-2"></i>Gestión de Estudiantes
                </h1>

                <!-- Alertas -->
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>
                        <?= session()->getFlashdata('success') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <?= session()->getFlashdata('error') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <!-- Botón  -->
                <div class="mb-3">
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#estudianteModal" onclick="limpiarFormulario()">
                        <i class="fas fa-plus me-1"></i>Agregar Estudiante
                    </button>
                </div>

                <!-- Tabla -->
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>Nombre</th>
                                        <th>Email</th>
                                        <th>Teléfono</th>
                                        <th>Carrera</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($estudiantes)): ?>
                                        <?php foreach ($estudiantes as $estudiante): ?>
                                        <tr>
                                            <td><?= $estudiante['id'] ?></td>
                                            <td><?= esc($estudiante['nombre']) ?></td>
                                            <td><?= esc($estudiante['email']) ?></td>
                                            <td><?= esc($estudiante['telefono'] ?: '-') ?></td>
                                            <td><?= esc($estudiante['carrera'] ?: '-') ?></td>
                                            <td>
                                                <button class="btn btn-sm btn-warning me-1" 
                                                        onclick="editarEstudiante(<?= $estudiante['id'] ?>, '<?= esc($estudiante['nombre']) ?>', '<?= esc($estudiante['email']) ?>', '<?= esc($estudiante['telefono']) ?>', '<?= esc($estudiante['carrera']) ?>')">
                                                    <i class="fas fa-edit"></i> Editar
                                                </button>

                                                
                                                <a href="<?= base_url('estudiantes/eliminar/' . $estudiante['id']) ?>" 
                                                   class="btn btn-sm btn-danger" 
                                                   onclick="return confirm('¿Estás seguro de eliminar este estudiante?')">
                                                    <i class="fas fa-trash"></i> Eliminar
                                                </a>
                                                
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="6" class="text-center text-muted py-4">
                                                <i class="fas fa-users fa-2x mb-2 d-block"></i>
                                                No hay estudiantes registrados
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para agregar/editar estudiante -- cambiamos de estado segun el uso-->
    <div class="modal fade" id="estudianteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitulo">Agregar Estudiante</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="estudianteForm" method="POST" action="<?= base_url('estudiantes/guardar') ?>">
                    <input type="hidden" id="estudianteId" name="id">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre *</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email *</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="telefono" class="form-label">Teléfono</label>
                            <input type="text" class="form-control" id="telefono" name="telefono">
                        </div>
                        <div class="mb-3">
                            <label for="carrera" class="form-label">Carrera</label>
                            <input type="text" class="form-control" id="carrera" name="carrera">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>Guardar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        function limpiarFormulario() {
            document.getElementById('estudianteForm').reset();
            document.getElementById('estudianteId').value = '';
            document.getElementById('modalTitulo').textContent = 'Agregar Estudiante';
            document.getElementById('estudianteForm').action = '<?= base_url('estudiantes/guardar') ?>';
        }

        function editarEstudiante(id, nombre, email, telefono, carrera) {
            document.getElementById('estudianteId').value = id;
            document.getElementById('nombre').value = nombre;
            document.getElementById('email').value = email;
            document.getElementById('telefono').value = telefono;
            document.getElementById('carrera').value = carrera;
            document.getElementById('modalTitulo').textContent = 'Editar Estudiante';
            document.getElementById('estudianteForm').action = '<?= base_url('estudiantes/actualizar/') ?>' + id;
            
            var modal = new bootstrap.Modal(document.getElementById('estudianteModal'));
            modal.show();
        }

        // Cerrar modal
        <?php if (session()->getFlashdata('success')): ?>
            document.addEventListener('DOMContentLoaded', function() {
                var modal = bootstrap.Modal.getInstance(document.getElementById('estudianteModal'));
                if (modal) {
                    modal.hide();
                }
            });
        <?php endif; ?>
    </script>
</body>
</html>