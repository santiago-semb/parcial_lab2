<?php

// Controlador para manejar todas las operaciones del todo list
class todoController extends Controller {
    
    // Título específico para este controlador
    protected $title = 'Lista de Tareas';
    
    /**
     * Página principal - mostrar todas las tareas
     */
    function index() {
        // Obtener todas las tareas con detalles
        $todos = todoModel::getAllWithDetails();
        
        // Datos para la vista
        $data = [
            'todos' => $todos,
            'page_title' => 'Mi Lista de Tareas'
        ];
        
        // Renderizar vista directamente sin pasar por to_Object
        View::render('todolist', $data);
    }
    
    /**
     * Mostrar formulario para agregar nueva tarea
     */
    function add() {
        $categories = categoryModel::getAll();

        $data = [
            'page_title' => 'Agregar Nueva Tarea',
            'categories' => $categories
        ];
        // Renderizar vista directamente sin pasar por to_Object
        View::render('addTodo', $data);
    }
    
    /**
     * Mostrar formulario para editar tarea existente
     */
    function edit() {
        if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
            $this->redirectWithMessage('todo', 'ID de tarea inválido', 'danger');
            return;
        }
        
        $id = $_GET['id'];
        $todo = todoModel::find($id);
        
        if (!$todo) {
            $this->redirectWithMessage('todo', 'Tarea no encontrada', 'danger');
            return;
        }
        
        $categories = categoryModel::getAll();
        $data = [
            'page_title' => 'Editar Tarea',
            'todo' => $todo,
            'categories' => $categories
        ];
        
        View::render('editTodo', $data);
    }
    
    /**
     * Procesar formulario de nueva tarea
     */
    function store() {
        // Validar datos requeridos
        if (!$this->validatePost(['task'])) {
            $this->redirectWithMessage('todo/add', 'Debe ingresar una tarea', 'warning');
            return;
        }
        
        $idCategory = $_POST['category'];
        // Preparar datos
        $todoData = [
            'task' => trim($_POST['task']),
            'description' => trim($_POST['description'] ?? ''),
            'priority' => $_POST['priority'] ?? 'medium',
            'completed' => 0,
            'category_id' => $idCategory
        ];
        
        // Incremento contador de la categoría
        $category = categoryModel::find($idCategory);
        if($category)
        {
            categoryModel::incrementarContador($idCategory);
        }

        // Crear tarea
        todoModel::create($todoData);
        
        // Redireccionar con mensaje de éxito
        $this->redirectWithMessage('todo', 'Tarea agregada exitosamente', 'success');
    }
    
    /**
     * Procesar formulario de edición de tarea
     */
    function update() {
        if (!isset($_POST['id']) || !is_numeric($_POST['id'])) {
            $this->redirectWithMessage('todo', 'ID de tarea inválido', 'danger');
            return;
        }
        
        if (!$this->validatePost(['task'])) {
            $this->redirectWithMessage('todo/edit?id=' . $_POST['id'], 'Debe ingresar una tarea', 'warning');
            return;
        }
        
        $id = $_POST['id'];
        
        // Verificar que la tarea existe
        $todo = todoModel::find($id);
        if (!$todo) {
            $this->redirectWithMessage('todo', 'Tarea no encontrada', 'danger');
            return;
        }
        
        $idNewCategory = $_POST['category'];
        $idOldCategory = $todo['category_id'];
        $newCategory = categoryModel::find($idNewCategory);
        $oldCategory = categoryModel::find($idOldCategory);
        if(!$newCategory && $idNewCategory != 0)
        {
            $this->redirectWithMessage('todo', 'Categoría inválida.', 'danger');
            return;
        }

        // Preparar datos
        $todoData = [
            'task' => trim($_POST['task']),
            'description' => trim($_POST['description'] ?? ''),
            'priority' => $_POST['priority'] ?? 'medium',
            'category_id' => $_POST['category'] ?? 0,
        ];
        
        // Actualizar tarea
        todoModel::update($id, $todoData);

        // Incremento contador de la nueva categoría
        if($newCategory)
        {
            categoryModel::incrementarContador($idNewCategory);
        }
        if($oldCategory)
        {
            // Decremento contador de la vieja categoría
            categoryModel::decrementarContador($idOldCategory);
        }
        
        
        // Redireccionar con mensaje de éxito
        $this->redirectWithMessage('todo', 'Tarea actualizada exitosamente', 'success');
    }
    
    /**
     * Cambiar estado de una tarea (completada/pendiente)
     */
    function toggle() {
        if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
            $this->redirectWithMessage('todo', 'ID de tarea inválido', 'danger');
            return;
        }
        
        $id = $_GET['id'];
        
        // Verificar que la tarea existe
        $todo = todoModel::find($id);
        if (!$todo) {
            $this->redirectWithMessage('todo', 'Tarea no encontrada', 'danger');
            return;
        }
        
        // Cambiar estado
        Todo::toggleStatus($id);
        
        // Mensaje según el nuevo estado
        $newStatus = $todo['completed'] ? 'pendiente' : 'completada';
        $this->redirectWithMessage('todo', "Tarea marcada como {$newStatus}", 'info');
    }
    
    /**
     * Eliminar una tarea
     */
    function delete() {
        if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
            $this->redirectWithMessage('todo', 'ID de tarea inválido', 'danger');
            return;
        }
        
        $id = $_GET['id'];
        
        // Verificar que la tarea existe
        $todo = todoModel::find($id);
        if (!$todo) {
            $this->redirectWithMessage('todo', 'Tarea no encontrada', 'danger');
            return;
        }
        
        // Eliminar tarea
        todoModel::delete($id);

        $idCategory = $todo['category_id'];
        $category = categoryModel::find($idCategory);
        if($category)
        {
            categoryModel::decrementarContador($idCategory);
        }
        
        $this->redirectWithMessage('todo', 'Tarea eliminada exitosamente', 'info');
    }
    
    /**
     * Buscar tareas
     */
    function search() {
        $search = $_GET['q'] ?? '';
        
        if (empty($search)) {
            $this->redirectWithMessage('todo', 'Debe ingresar un término de búsqueda', 'warning');
            return;
        }
        
        $todos = todoModel::search($search);
        
        $data = [
            'todos' => $todos,
            'search_term' => $search,
            'page_title' => "Resultados para: {$search}"
        ];
        
        // Renderizar vista directamente sin pasar por to_Object
        View::render('todolist', $data);
    }

    /**
     * Agregar a favoritos
     */
    function fav() {
        if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
            $this->redirectWithMessage('todo', 'ID de tarea inválido', 'danger');
            return;
        }
        
        $id = $_GET['id'];
        
        // Verificar que la tarea existe
        $todo = todoModel::find($id);
        if (!$todo) {
            $this->redirectWithMessage('todo', 'Tarea no encontrada', 'danger');
            return;
        }
        
        // Cambiar estado
        Todo::fav($id);
        
        // Mensaje según el nuevo estado
        $this->redirectWithMessage('todo', "Tarea marcada como favorita", 'info');
    }
}
?>
