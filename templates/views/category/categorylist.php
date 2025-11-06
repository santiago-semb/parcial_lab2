<?php require_once INCLUDES . 'inc_header.php'; ?>

<!-- Mostrar notificaciones toast -->
<?= Toast::flash() ?>

<div class="row">
    <div class="col-md-8">
        <h1 class="mb-4">
            <?= $data['page_title'] ?? 'Mi Lista de Categorías' ?>
        </h1>
        
        <!-- Barra de búsqueda -->
        <div class="mb-4">
            <form method="GET" action="<?= URL ?>category/search" class="d-flex">
                <input type="text" class="form-control me-2" name="q" 
                       placeholder="Buscar categorías..." value="<?= $data['search_term'] ?? '' ?>">
                <button type="submit" class="btn btn-outline-secondary">Buscar</button>
            </form>
        </div>
        
        <!-- Lista de tareas -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Categorías</h5>
            </div>
            <div class="card-body p-0">
                <?php if (!empty($data['categories'])): ?>
                    <?php foreach ($data['categories'] as $category): ?>
                        <div class="todo-item p-3 border-bottom">
                            <div class="d-flex align-items-start">
                                
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center mb-2">
                                        <h6 class="mb-0 me-2">
                                            <?= htmlspecialchars($category['name']) ?>
                                        </h6>
                                        <span class="bg-warning px-1 rounded">
                                            <?= htmlspecialchars($category['total_todos']) ?>
                                            <?= ($category['total_todos'] == 1) ? "tarea" : "tareas" ?>
                                        </span>
                                    </div>
                                    
                                    <?php if ($category['description']): ?>
                                        <p class="text-muted mb-2 small">
                                            <?= htmlspecialchars($category['description']) ?>
                                        </p>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="d-flex gap-2">
                                    <a href="<?= URL ?>category/edit?id=<?= $category['id'] ?>" 
                                       class="btn btn-sm btn-outline-primary">
                                        Editar
                                    </a>
                                    <a href="#" 
                                       class="btn-eliminar-tarea btn btn-sm btn-outline-danger"
                                       data-bs-toggle="modal" data-bs-target="#exampleModal"
                                       data-href="<?= URL ?>category/delete?id=<?= $category['id'] ?>"
                                       >
                                        Eliminar
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center text-muted py-5">
                        <i class="fas fa-clipboard-list fa-3x mb-3"></i>
                        <h5>No hay categorías</h5>
                        <p>
                            <?php if (isset($data['search_term'])): ?>
                                No se encontraron categorías para "<?= htmlspecialchars($data['search_term']) ?>"
                            <?php else: ?>
                                ¡Agrega tu primera categoría!
                            <?php endif; ?>
                        </p>
                        <a href="<?= URL ?>todo/add" class="btn btn-primary">
                            Nueva categoría
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Panel lateral -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <a href="<?= URL ?>category/add" class="btn btn-primary w-100">
                    Nueva Categoría
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Lo cargo acá para que reconozca el id del botón en archivo: "inc_modal_eliminar.php" -->
<?php require_once INCLUDES . 'inc_modal_eliminar.php'; ?>

<?php require_once INCLUDES . 'inc_footer.php'; ?>